<?php

use common\rbac\AuthItem;
use common\rbac\OwnerRule;
use common\rbac\PaidUserRule;
use yii\db\Migration;

/**
 * Inicializa la estructura RBAC nativa (reglas, permisos y jerarquía de roles)
 * usando `Yii::$app->authManager` (`yii\rbac\DbManager`).
 *
 * Siguiendo la guía oficial de Yii 2, esta migración NO asigna roles a IDs de
 * usuario hardcodeados; las asignaciones se realizan vía CLI (`php yii user/create-admin`)
 * o desde el panel de administración.
 */
class m261229_000005_init_rbac extends Migration
{
    public function safeUp()
    {
        $auth = Yii::$app->authManager;

        // 1. Reglas nativas
        $ownerRule = new OwnerRule();
        $auth->add($ownerRule);

        $paidUserRule = new PaidUserRule();
        $auth->add($paidUserRule);

        // 2. Permisos de Frontend (perfil propio y membresía de pago)
        $manageOwnPerfil = $auth->createPermission(AuthItem::PERM_MANAGE_OWN_PERFIL);
        $manageOwnPerfil->description = 'Ver y gestionar el perfil propio';
        $manageOwnPerfil->ruleName = $ownerRule->name;
        $auth->add($manageOwnPerfil);

        $updateOwnPerfil = $auth->createPermission(AuthItem::PERM_UPDATE_OWN_PERFIL);
        $updateOwnPerfil->description = 'Actualizar el perfil propio (requiere membresía de pago)';
        $updateOwnPerfil->ruleName = $paidUserRule->name;
        $auth->add($updateOwnPerfil);

        // 3. Permisos de Backend (Administración)
        $accessBackend = $auth->createPermission(AuthItem::PERM_ACCESS_BACKEND);
        $accessBackend->description = 'Acceder al panel de administración';
        $auth->add($accessBackend);

        $manageUsers = $auth->createPermission(AuthItem::PERM_MANAGE_USERS);
        $manageUsers->description = 'Listar, ver y crear usuarios';
        $auth->add($manageUsers);

        $updateUsers = $auth->createPermission(AuthItem::PERM_UPDATE_USERS);
        $updateUsers->description = 'Editar y eliminar usuarios';
        $auth->add($updateUsers);

        $managePerfiles = $auth->createPermission(AuthItem::PERM_MANAGE_PERFILES);
        $managePerfiles->description = 'Listar, ver y crear perfiles en backend';
        $auth->add($managePerfiles);

        $updatePerfiles = $auth->createPermission(AuthItem::PERM_UPDATE_PERFILES);
        $updatePerfiles->description = 'Editar y eliminar cualquier perfil';
        $auth->add($updatePerfiles);

        $manageCatalogos = $auth->createPermission(AuthItem::PERM_MANAGE_CATALOGOS);
        $manageCatalogos->description = 'Administrar catálogos (tipos de usuario)';
        $auth->add($manageCatalogos);

        $assignRoles = $auth->createPermission(AuthItem::PERM_ASSIGN_ROLES);
        $assignRoles->description = 'Asignar roles administrativos y ver RBAC';
        $auth->add($assignRoles);

        // 4. Roles jerárquicos: superAdmin -> admin -> usuario
        $usuario = $auth->createRole(AuthItem::ROLE_USUARIO);
        $usuario->description = 'Usuario estándar registrado';
        $auth->add($usuario);
        $auth->addChild($usuario, $manageOwnPerfil);
        $auth->addChild($usuario, $updateOwnPerfil);

        $admin = $auth->createRole(AuthItem::ROLE_ADMIN);
        $admin->description = 'Administrador del panel de control';
        $auth->add($admin);
        $auth->addChild($admin, $usuario);
        $auth->addChild($admin, $accessBackend);
        $auth->addChild($admin, $manageUsers);
        $auth->addChild($admin, $managePerfiles);

        $superAdmin = $auth->createRole(AuthItem::ROLE_SUPER_ADMIN);
        $superAdmin->description = 'Super Administrador con control total';
        $auth->add($superAdmin);
        $auth->addChild($superAdmin, $admin);
        $auth->addChild($superAdmin, $updateUsers);
        $auth->addChild($superAdmin, $updatePerfiles);
        $auth->addChild($superAdmin, $manageCatalogos);
        $auth->addChild($superAdmin, $assignRoles);
    }

    public function safeDown()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();
    }
}
