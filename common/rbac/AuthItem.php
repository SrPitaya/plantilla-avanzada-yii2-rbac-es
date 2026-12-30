<?php

namespace common\rbac;

use Yii;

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
        $flat = [];
        foreach (self::permissionGroups() as $perms) {
            foreach ($perms as $name => $label) {
                $flat[$name] = $label;
            }
        }

        return $flat;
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

        $roles = $auth->getRoles();
        $list = [];
        foreach ($roles as $role) {
            $label = is_array($role->data) && !empty($role->data['label'])
                ? (string) $role->data['label']
                : $role->name;
            $list[$role->name] = $label;
        }

        // Ordenar poniendo roles base primero y personalizados alfabéticamente
        $priority = [self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN, self::ROLE_OPERADOR];
        uksort($list, static function (string $a, string $b) use ($priority, $list): int {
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
            return strcasecmp($list[$a], $list[$b]);
        });

        self::$roleListCache = $list;

        return $list;
    }

    /**
     * Etiqueta legible para un rol dado.
     */
    public static function getRoleLabel(?string $roleName): string
    {
        if (empty($roleName)) {
            return Yii::t('app', 'Sin rol');
        }

        $list = self::getDynamicRoleList();
        return $list[$roleName] ?? $roleName;
    }
}
