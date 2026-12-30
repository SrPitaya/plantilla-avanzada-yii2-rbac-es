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

    public function testUpdateUserWithBlankPasswordKeepsExistingHash(): void
    {
        $create = new UserForm(null, true);
        $create->username = 'upd_user_' . uniqid();
        $create->email = 'upd_user_' . uniqid() . '@example.com';
        $create->password = 'InitialPassword1!';
        $create->status = User::STATUS_ACTIVE;
        $create->tipo_usuario_id = TipoUsuario::getDefaultId();
        $create->role = AuthItem::ROLE_USUARIO;
        verify($create->save())->true();

        $user = $create->getUser();
        $originalHash = $user->password_hash;

        $update = new UserForm($user, true);
        verify($update->scenario)->equals(UserForm::SCENARIO_UPDATE);
        $update->password = '';
        $update->email = 'updated_' . uniqid() . '@example.com';
        $update->role = AuthItem::ROLE_ADMIN;

        verify($update->save())->true();

        $user->refresh();
        verify($user->password_hash)->equals($originalHash);
        verify($user->validatePassword('InitialPassword1!'))->true();
        verify($user->getPrimaryRoleName())->equals(AuthItem::ROLE_ADMIN);
    }

    public function testUpdateUserWithNewPasswordChangesHash(): void
    {
        $create = new UserForm(null, true);
        $create->username = 'pwd_user_' . uniqid();
        $create->email = 'pwd_user_' . uniqid() . '@example.com';
        $create->password = 'OldPassword1!';
        $create->status = User::STATUS_ACTIVE;
        $create->tipo_usuario_id = TipoUsuario::getDefaultId();
        $create->role = AuthItem::ROLE_USUARIO;
        verify($create->save())->true();

        $user = $create->getUser();
        $update = new UserForm($user, true);
        $update->password = 'NewPassword99!';
        verify($update->save())->true();

        $user->refresh();
        verify($user->validatePassword('NewPassword99!'))->true();
        verify($user->validatePassword('OldPassword1!'))->false();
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
