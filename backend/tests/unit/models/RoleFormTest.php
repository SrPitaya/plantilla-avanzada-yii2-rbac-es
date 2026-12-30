<?php

namespace backend\tests\unit\models;

use backend\models\RoleForm;
use common\rbac\AuthItem;
use Yii;

class RoleFormTest extends \Codeception\Test\Unit
{
    public function testCreateAndUpdateCustomRoleWithCheckboxes(): void
    {
        $form = new RoleForm();
        $form->label = 'Cajero Prueba';
        $form->description = 'Solo atiende caja y consulta su perfil';
        $form->permissions = [AuthItem::PERM_ACCESS_BACKEND, AuthItem::PERM_VIEW_USERS];

        verify($form->save())->true();
        $role = $form->getRole();
        verify($role)->notNull();
        verify(AuthItem::getDynamicRoleList())->arrayHasKey($role->name);
        verify(AuthItem::getRoleLabel($role->name))->equals('Cajero Prueba');

        $perms = array_keys(Yii::$app->authManager->getPermissionsByRole($role->name));
        verify($perms)->arrayContains(AuthItem::PERM_ACCESS_BACKEND);
        verify($perms)->arrayContains(AuthItem::PERM_VIEW_USERS);
        verify($perms)->arrayContains(AuthItem::PERM_MANAGE_OWN_PERFIL);

        // Actualizar checkboxes del rol
        $edit = new RoleForm($role);
        $edit->label = 'Cajero Senior';
        $edit->permissions = [AuthItem::PERM_ACCESS_BACKEND, AuthItem::PERM_VIEW_PERFILES];
        verify($edit->save())->true();

        $updatedPerms = array_keys(Yii::$app->authManager->getPermissionsByRole($role->name));
        verify($updatedPerms)->arrayContains(AuthItem::PERM_VIEW_PERFILES);
        verify($updatedPerms)->arrayNotContains(AuthItem::PERM_VIEW_USERS);

        // Limpiar rol de prueba
        Yii::$app->authManager->remove($role);
    }

    public function testProtectedSuperAdminRoleCannotBeModified(): void
    {
        $superAdmin = Yii::$app->authManager->getRole(AuthItem::ROLE_SUPER_ADMIN);
        $form = new RoleForm($superAdmin);
        $form->permissions = [AuthItem::PERM_ACCESS_BACKEND];

        verify($form->save())->false();
        verify($form->errors)->arrayHasKey('label');
    }
}
