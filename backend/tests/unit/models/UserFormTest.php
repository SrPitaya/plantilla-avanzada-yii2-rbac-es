<?php

namespace backend\tests\unit\models;

use backend\models\UserForm;
use common\models\TipoUsuario;
use common\models\User;
use common\rbac\AuthItem;
use Yii;

class UserFormTest extends \Codeception\Test\Unit
{
    public function testCreateUserGeneratesPasswordHashAndAssignsRole(): void
    {
        $form = new UserForm(null, true);
        $form->username = 'new_admin_' . uniqid();
        $form->email = 'new_admin_' . uniqid() . '@example.com';
        $form->password = 'Password123!';
        $form->status = User::STATUS_ACTIVE;
        $form->tipo_usuario_id = TipoUsuario::getDefaultId();
        $form->role = AuthItem::ROLE_ADMIN;

        verify($form->save())->true();

        $user = $form->getUser();
        verify($user->id)->notNull();
        verify($user->auth_key)->notEmpty();
        verify($user->validatePassword('Password123!'))->true();
        verify(Yii::$app->authManager->checkAccess($user->id, AuthItem::PERM_ACCESS_BACKEND))->true();
        verify(Yii::$app->authManager->checkAccess($user->id, AuthItem::PERM_ASSIGN_ROLES))->false();
    }

    public function testAdminWithoutAssignRolesCannotEscalateToSuperAdmin(): void
    {
        $form = new UserForm(null, false);
        $form->username = 'escalation_' . uniqid();
        $form->email = 'escalation_' . uniqid() . '@example.com';
        $form->password = 'Password123!';
        $form->status = User::STATUS_ACTIVE;
        $form->tipo_usuario_id = TipoUsuario::getDefaultId();
        $form->role = AuthItem::ROLE_SUPER_ADMIN;

        verify($form->save())->false();
        verify($form->errors)->arrayHasKey('role');
    }
}
