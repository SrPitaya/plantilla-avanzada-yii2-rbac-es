<?php

namespace common\rbac;

use Yii;
use yii\helpers\ArrayHelper;
use yii\rbac\Role;

/**
 * Catálogo centralizado del RBAC universal (roles base y permisos agrupados por módulo).
 *
 * Para agregar un nuevo módulo de negocio (ej. Ventas/POS, Inventario, Citas),
 * basta con añadir sus permisos en `permissionGroups()` y registrarlos vía migración:
 * aparecerán automáticamente como checkboxes en el gestor visual `/rbac`.
 */
final class AuthItem
{
    // Roles base del sistema
    public const ROLE_SUPER_ADMIN = 'superAdmin';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_OPERADOR = 'operador';

    // Acceso general y perfil propio
    public const PERM_ACCESS_BACKEND = 'accessBackend';
    public const PERM_MANAGE_OWN_PERFIL = 'manageOwnPerfil';

    // Módulo: Usuarios / Trabajadores
    public const PERM_VIEW_USERS = 'viewUsers';
    public const PERM_CREATE_USERS = 'createUsers';
    public const PERM_UPDATE_USERS = 'updateUsers';
    public const PERM_DELETE_USERS = 'deleteUsers';

    // Módulo: Perfiles y Catálogo de Géneros
    public const PERM_VIEW_PERFILES = 'viewPerfiles';
    public const PERM_MANAGE_PERFILES = 'managePerfiles';
    public const PERM_MANAGE_GENEROS = 'manageGeneros';

    // Módulo: Seguridad (Roles y Permisos)
    public const PERM_MANAGE_ROLES = 'manageRoles';

    /**
     * Roles protegidos que no pueden eliminarse desde la interfaz.
     *
     * @return string[]
     */
    public static function protectedRoles(): array
    {
        return [
            self::ROLE_SUPER_ADMIN,
        ];
    }

    public static function isProtectedRole(string $roleName): bool
    {
        return in_array($roleName, self::protectedRoles(), true);
    }

    /**
     * Catálogo de permisos asignables desde la interfaz de checkboxes,
     * agrupados por módulo en lenguaje natural en español.
     *
     * @return array<string, array<string, string>>
     */
    public static function permissionGroups(): array
    {
        return [
            'Acceso al Sistema' => [
                self::PERM_ACCESS_BACKEND => 'Entrar al sistema interno (Panel / Backend)',
            ],
            'Usuarios / Trabajadores' => [
                self::PERM_VIEW_USERS => 'Ver lista y detalle de usuarios',
                self::PERM_CREATE_USERS => 'Crear nuevos usuarios',
                self::PERM_UPDATE_USERS => 'Editar usuarios existentes',
                self::PERM_DELETE_USERS => 'Eliminar usuarios',
            ],
            'Perfiles y Catálogos' => [
                self::PERM_VIEW_PERFILES => 'Ver perfiles de todos los trabajadores',
                self::PERM_MANAGE_PERFILES => 'Crear, editar y eliminar perfiles de cualquier trabajador',
                self::PERM_MANAGE_GENEROS => 'Administrar catálogo de géneros',
            ],
            'Seguridad (Roles y Permisos)' => [
                self::PERM_MANAGE_ROLES => 'Crear, editar y eliminar roles y asignar permisos',
            ],
        ];
    }

    /**
     * Mapa plano [permiso => etiqueta humana] de todos los permisos asignables en checkboxes.
     *
     * @return array<string, string>
     */
    public static function assignablePermissions(): array
    {
        return array_merge(...array_values(self::permissionGroups()));
    }

    /**
     * Extrae la etiqueta legible almacenada en `$role->data['label']` con fallback al slug.
     */
    public static function extractRoleLabel(Role $role): string
    {
        $label = is_array($role->data) ? ArrayHelper::getValue($role->data, 'label') : null;

        return !empty($label) ? (string) $label : $role->name;
    }

    /**
     * Ordena roles usando `ArrayHelper::multisort()` nativo:
     * primero los roles base por prioridad y después los personalizados alfabéticamente.
     *
     * @param Role[] $roles
     * @return Role[]
     */
    public static function sortRoles(array $roles): array
    {
        $priority = array_flip([self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN, self::ROLE_OPERADOR]);
        $sorted = array_values($roles);

        ArrayHelper::multisort(
            $sorted,
            [
                static fn (Role $role): int => $priority[$role->name] ?? PHP_INT_MAX,
                static fn (Role $role): string => mb_strtolower(self::extractRoleLabel($role)),
            ],
            [SORT_ASC, SORT_ASC],
            [SORT_NUMERIC, SORT_STRING]
        );

        return $sorted;
    }

    /** @var array<string, string>|null Memoización en memoria por petición para evitar N+1 en GridView */
    private static ?array $roleListCache = null;

    /**
     * Limpia la memoización en memoria tras crear/editar/eliminar un rol en el mismo request.
     */
    public static function clearRoleListCache(): void
    {
        self::$roleListCache = null;
    }

    /**
     * Devuelve dinámicamente todos los roles registrados en `Yii::$app->authManager`
     * en formato [name => etiqueta legible], incluyendo roles creados por el cliente.
     *
     * @return array<string, string>
     */
    public static function getDynamicRoleList(): array
    {
        if (self::$roleListCache !== null) {
            return self::$roleListCache;
        }

        $auth = Yii::$app->authManager;
        if ($auth === null) {
            return [];
        }

        $sorted = self::sortRoles($auth->getRoles());

        return self::$roleListCache = ArrayHelper::map(
            $sorted,
            'name',
            static fn (Role $role): string => self::extractRoleLabel($role)
        );
    }

    /**
     * Etiqueta legible para un rol dado.
     */
    public static function getRoleLabel(?string $roleName): string
    {
        if (empty($roleName)) {
            return Yii::t('app', 'Sin rol');
        }

        return ArrayHelper::getValue(self::getDynamicRoleList(), $roleName, $roleName);
    }
}
