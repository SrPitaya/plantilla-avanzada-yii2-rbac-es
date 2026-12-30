<?php

namespace common\rbac;

/**
 * Constantes centralizadas para los roles y permisos del sistema RBAC nativo de Yii 2.
 */
final class AuthItem
{
    // Roles
    public const ROLE_USUARIO = 'usuario';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_SUPER_ADMIN = 'superAdmin';

    // Permisos de Frontend
    public const PERM_MANAGE_OWN_PERFIL = 'manageOwnPerfil';
    public const PERM_UPDATE_OWN_PERFIL = 'updateOwnPerfil';

    // Permisos de Backend
    public const PERM_ACCESS_BACKEND = 'accessBackend';
    public const PERM_MANAGE_USERS = 'manageUsers';
    public const PERM_UPDATE_USERS = 'updateUsers';
    public const PERM_MANAGE_PERFILES = 'managePerfiles';
    public const PERM_UPDATE_PERFILES = 'updatePerfiles';
    public const PERM_MANAGE_CATALOGOS = 'manageCatalogos';
    public const PERM_ASSIGN_ROLES = 'assignRoles';

    /**
     * Etiquetas legibles para los roles del sistema.
     *
     * @return array<string, string>
     */
    public static function roleLabels(): array
    {
        return [
            self::ROLE_USUARIO => 'Usuario',
            self::ROLE_ADMIN => 'Administrador',
            self::ROLE_SUPER_ADMIN => 'Super Administrador',
        ];
    }
}
