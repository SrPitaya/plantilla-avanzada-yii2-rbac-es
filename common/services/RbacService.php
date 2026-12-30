<?php

namespace common\services;

use common\rbac\AuthItem;
use Yii;
use yii\db\Query;
use yii\helpers\Inflector;
use yii\rbac\DbManager;
use yii\rbac\ManagerInterface;
use yii\rbac\Role;

/**
 * Servicio de orquestación para el RBAC universal sobre `yii\rbac\DbManager`.
 * Centraliza lectura (optimizada sin queries en bucle), creación, actualización y borrado seguro.
 */
class RbacService
{
    private ManagerInterface $auth;

    public function __construct(?ManagerInterface $auth = null)
    {
        $this->auth = $auth ?? Yii::$app->authManager;
    }

    /**
     * Resumen estructurado de roles en O(1) consultas SQL (sin queries dentro del foreach).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRolesOverview(): array
    {
        $assignableLabels = AuthItem::assignablePermissions();
        $roles = $this->auth->getRoles();

        $assignmentTable = $this->auth instanceof DbManager ? $this->auth->assignmentTable : '{{%auth_assignment}}';
        $itemChildTable = $this->auth instanceof DbManager ? $this->auth->itemChildTable : '{{%auth_item_child}}';

        // 1 sola consulta GROUP BY para conteo de usuarios por rol
        $userCounts = (new Query())
            ->select(['cnt' => 'COUNT(*)'])
            ->from($assignmentTable)
            ->groupBy('item_name')
            ->indexBy('item_name')
            ->column();

        // 1 sola consulta para todos los hijos (permisos por rol)
        $childRows = (new Query())
            ->select(['parent', 'child'])
            ->from($itemChildTable)
            ->all();

        $childrenByParent = [];
        foreach ($childRows as $row) {
            $childrenByParent[$row['parent']][] = $row['child'];
        }

        // Ordenar: roles base primero, personalizados alfabéticamente
        $priority = [AuthItem::ROLE_SUPER_ADMIN, AuthItem::ROLE_ADMIN, AuthItem::ROLE_OPERADOR];
        $labels = [];
        foreach ($roles as $role) {
            $labels[$role->name] = is_array($role->data) && !empty($role->data['label'])
                ? (string) $role->data['label']
                : $role->name;
        }

        uksort($roles, static function (string $a, string $b) use ($priority, $labels): int {
            $pa = array_search($a, $priority, true);
            $pb = array_search($b, $priority, true);
            if ($pa !== false && $pb !== false) {
                return $pa <=> $pb;
            }
            if ($pa !== false) {
                return -1;
            }
            if ($pb !== false) {
                return 1;
            }
            return strcasecmp($labels[$a], $labels[$b]);
        });

        $overview = [];
        foreach ($roles as $role) {
            $directChildren = $childrenByParent[$role->name] ?? [];
            $humanPerms = [];
            foreach ($directChildren as $childName) {
                if (isset($assignableLabels[$childName])) {
                    $humanPerms[] = $assignableLabels[$childName];
                }
            }

            $usersCount = (int) ($userCounts[$role->name] ?? 0);
            $isProtected = in_array($role->name, AuthItem::protectedRoles(), true);

            $overview[] = [
                'name' => $role->name,
                'label' => $labels[$role->name],
                'description' => (string) $role->description,
                'permissions' => $humanPerms,
                'permissionsCount' => count($humanPerms),
                'usersCount' => $usersCount,
                'isProtected' => $isProtected,
                'canEdit' => !$isProtected,
                'canDelete' => !$isProtected && $usersCount === 0,
            ];
        }

        return $overview;
    }

    /**
     * Roles que un actor puede asignar según si posee `manageRoles` (evita escalación de privilegios).
     *
     * @return array<string, string>
     */
    public function getAssignableRoles(bool $canManageRoles): array
    {
        $all = AuthItem::getDynamicRoleList();
        if ($canManageRoles) {
            return $all;
        }

        $itemChildTable = $this->auth instanceof DbManager ? $this->auth->itemChildTable : '{{%auth_item_child}}';
        $rolesWithManage = (new Query())
            ->select('parent')
            ->from($itemChildTable)
            ->where(['child' => AuthItem::PERM_MANAGE_ROLES])
            ->column();
        $blocked = array_flip($rolesWithManage);

        $filtered = [];
        foreach ($all as $roleName => $label) {
            if ($roleName === AuthItem::ROLE_SUPER_ADMIN || isset($blocked[$roleName])) {
                continue;
            }
            $filtered[$roleName] = $label;
        }

        return $filtered;
    }

    /**
     * Crea o actualiza un rol y sincroniza sus permisos seleccionados.
     *
     * @param string[] $permissions
     */
    public function saveRole(?Role $existingRole, string $label, string $description, array $permissions): Role
    {
        if ($existingRole !== null && in_array($existingRole->name, AuthItem::protectedRoles(), true)) {
            throw new \DomainException('El rol de Super Administrador está protegido y no puede modificarse.');
        }

        $selected = array_values(array_unique($permissions));
        if (!empty($selected) && !in_array(AuthItem::PERM_ACCESS_BACKEND, $selected, true)) {
            $selected[] = AuthItem::PERM_ACCESS_BACKEND;
        }

        if ($existingRole === null) {
            $slug = $this->generateUniqueSlug($label);
            $role = $this->auth->createRole($slug);
            $role->description = $description;
            $role->data = ['label' => $label];
            $this->auth->add($role);
        } else {
            $role = $existingRole;
            $role->description = $description;
            $role->data = ['label' => $label];
            $this->auth->update($role->name, $role);
            $this->auth->removeChildren($role);
        }

        foreach ($selected as $permName) {
            $perm = $this->auth->getPermission($permName);
            if ($perm !== null) {
                $this->auth->addChild($role, $perm);
            }
        }

        AuthItem::clearRoleListCache();

        return $role;
    }

    /**
     * Elimina un rol verificando protección y que no tenga usuarios asignados.
     */
    public function deleteRole(Role $role): void
    {
        if (in_array($role->name, AuthItem::protectedRoles(), true)) {
            throw new \DomainException('No se puede eliminar un rol base protegido.');
        }

        $assignedUsers = $this->auth->getUserIdsByRole($role->name);
        if (!empty($assignedUsers)) {
            throw new \DomainException(
                'No se puede eliminar este rol porque tiene ' . count($assignedUsers) . ' usuario(s) asignado(s). Reasigna esos usuarios primero.'
            );
        }

        $this->auth->remove($role);
        AuthItem::clearRoleListCache();
    }

    /**
     * Reemplaza el rol de un usuario por el indicado (o revoca todos si es vacío).
     */
    public function syncUserRole(int $userId, ?string $roleName): void
    {
        $this->auth->revokeAll($userId);

        if (empty($roleName)) {
            return;
        }

        $role = $this->auth->getRole($roleName);
        if ($role === null) {
            throw new \DomainException("El rol '{$roleName}' no existe en RBAC.");
        }

        $this->auth->assign($role, $userId);
    }

    private function generateUniqueSlug(string $label): string
    {
        $base = Inflector::slug($label, '_');
        if ($base === '') {
            $base = 'rol';
        }
        $base = substr($base, 0, 50);

        $candidate = $base;
        $i = 2;
        while ($this->auth->getRole($candidate) !== null || $this->auth->getPermission($candidate) !== null) {
            $candidate = $base . '_' . $i;
            $i++;
        }

        return $candidate;
    }
}
