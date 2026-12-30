<?php

use common\rbac\AuthItem;
use common\rbac\OwnerRule;
use yii\db\Migration;

/**
 * Inicializa la estructura RBAC universal y amigable sobre `yii\rbac\DbManager`.
 *
 * - Registra la regla nativa `OwnerRule` para que cada trabajador pueda ver/editar su propio perfil.
 * - Registra los permisos granulares agrupados por módulo definidos en `AuthItem::assignablePermissions()`.
 * - Crea 3 roles base editables desde `/rbac`:
 *   - `superAdmin` (control total, protegido contra borrado)
 *   - `admin` (administrador operativo)
 *   - `operador` (trabajador estándar con acceso al panel y a su propio perfil)
 */
class m261229_000004_init_rbac extends Migration
{
    public function safeUp()
    {
        $auth = Yii::$app->authManager;

        // 1. Regla nativa de propiedad (para "Mi Perfil")
        $ownerRule = new OwnerRule();
        $auth->add($ownerRule);

        $manageOwnPerfil = $auth->createPermission(AuthItem::PERM_MANAGE_OWN_PERFIL);
        $manageOwnPerfil->description = 'Ver y editar únicamente su propio perfil';
        $manageOwnPerfil->ruleName = $ownerRule->name;
        $auth->add($manageOwnPerfil);

        // 2. Permisos granulares asignables por checkboxes
        $permissions = [];
        foreach (AuthItem::assignablePermissions() as $permName => $description) {
            $perm = $auth->createPermission($permName);
            $perm->description = $description;
            $auth->add($perm);
            $permissions[$permName] = $perm;
        }

        // Todo permiso de acceso al backend incluye gestionar su propio perfil (OwnerRule)
        $auth->addChild($permissions[AuthItem::PERM_ACCESS_BACKEND], $manageOwnPerfil);

        // 3. Roles base (sin herencia rígida entre roles personalizados para que el cliente
        //    pueda marcar/desmarcar cualquier checkbox libremente)
        $operador = $auth->createRole(AuthItem::ROLE_OPERADOR);
        $operador->description = 'Trabajador con acceso al panel interno y edición de su propio perfil';
        $operador->data = ['label' => 'Operador / Trabajador'];
        $auth->add($operador);
        $auth->addChild($operador, $permissions[AuthItem::PERM_ACCESS_BACKEND]);

        $admin = $auth->createRole(AuthItem::ROLE_ADMIN);
        $admin->description = 'Administrador operativo: gestiona usuarios y perfiles sin modificar roles de seguridad';
        $admin->data = ['label' => 'Administrador'];
        $auth->add($admin);
        foreach ([
            AuthItem::PERM_ACCESS_BACKEND,
            AuthItem::PERM_VIEW_USERS,
            AuthItem::PERM_CREATE_USERS,
            AuthItem::PERM_UPDATE_USERS,
            AuthItem::PERM_VIEW_PERFILES,
            AuthItem::PERM_MANAGE_PERFILES,
            AuthItem::PERM_MANAGE_GENEROS,
        ] as $p) {
            $auth->addChild($admin, $permissions[$p]);
        }

        $superAdmin = $auth->createRole(AuthItem::ROLE_SUPER_ADMIN);
        $superAdmin->description = 'Control total del sistema, usuarios, perfiles y configuración de roles';
        $superAdmin->data = ['label' => 'Super Administrador'];
        $auth->add($superAdmin);
        foreach ($permissions as $perm) {
            $auth->addChild($superAdmin, $perm);
        }
    }

    public function safeDown()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();
    }
}
