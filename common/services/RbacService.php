<?php

namespace common\services;

use common\rbac\AuthItem;
use Yii;
use yii\helpers\Inflector;
use yii\rbac\ManagerInterface;
use yii\rbac\Role;

/**
 * Servicio de orquestación para el RBAC universal sobre `yii\rbac\DbManager`.
 * Centraliza lectura, creación, actualización, borrado seguro y filtrado de roles asignables.
 */
class RbacService
{
    private ManagerInterface $auth;

    public function __construct(?ManagerInterface $auth = null)
    {
        $this->auth = $auth ?? Yii::$app->authManager;
    }

    /**
     * Resumen estructurado de roles para listados en UI (incluye conteo de usuarios y protección).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRolesOverview(): array
    {
        $assignableLabels = AuthItem::assignablePermissions();
        $orderedNames = array_keys(AuthItem::getDynamicRoleList());
        $overview = [];

        foreach ($orderedNames as $roleName) {
            $role = $this->auth->getRole($roleName);
            if ($role === null) {
                continue;
            }

            $rolePerms = array_keys($this->auth->getPermissionsByRole($role->name));
            $humanPerms = [];
            foreach ($rolePerms as $pName) {
                if (isset($assignableLabels[$pName])) {
                    $humanPerms[] = $assignableLabels[$pName];
                }
            }

            $usersCount = count($this->auth->getUserIdsByRole($role->name));
            $isProtected = in_array($role->name, AuthItem::protectedRoles(), true);

            $overview[] = [
                'name' => $role->name,
                'label' => AuthItem::getRoleLabel($role->name),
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

        $filtered = [];
        foreach ($all as $roleName => $label) {
            if ($roleName === AuthItem::ROLE_SUPER_ADMIN) {
                continue;
            }
            $perms = $this->auth->getPermissionsByRole($roleName);
            if (isset($perms[AuthItem::PERM_MANAGE_ROLES])) {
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
