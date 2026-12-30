<?php

namespace backend\tests\functional;

use backend\tests\FunctionalTester;
use common\fixtures\UserFixture;
use common\models\Genero;
use common\models\Perfil;
use common\models\TipoUsuario;
use common\models\User;
use common\rbac\AuthItem;
use Yii;

class CrudCest
{
    public function _fixtures(): array
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'login_data.php',
            ],
        ];
    }

    private function loginAsRole(FunctionalTester $I, string $roleName): User
    {
        $user = User::findOne(['username' => 'erau']);
        $auth = Yii::$app->authManager;
        $auth->revokeAll($user->id);
        $auth->assign($auth->getRole($roleName), $user->id);
        $I->amLoggedInAs($user);

        return $user;
    }

    public function superAdminFullUserPerfilTipoUsuarioAndRbacCrud(FunctionalTester $I): void
    {
        $superAdmin = $this->loginAsRole($I, AuthItem::ROLE_SUPER_ADMIN);

        // 1. RBAC audit page
        $I->amOnRoute('/rbac/index');
        $I->see('RBAC (Roles, Permisos y Reglas)', 'h1');
        $I->see('superAdmin');
        $I->see('isOwner');
        $I->see('isPaidUser');

        // 2. User Create
        $I->amOnRoute('/user/create');
        $I->submitForm('main form', [
            'UserForm[username]' => 'crud_tester',
            'UserForm[email]' => 'crud_tester@example.com',
            'UserForm[password]' => 'SecretPass123!',
            'UserForm[role]' => AuthItem::ROLE_USUARIO,
            'UserForm[status]' => (string) User::STATUS_ACTIVE,
            'UserForm[tipo_usuario_id]' => (string) TipoUsuario::getDefaultId(),
        ]);
        $I->see('Usuario creado correctamente.');
        $createdUser = User::findOne(['username' => 'crud_tester']);
        verify($createdUser)->notNull();

        // 3. User Update with blank password (regression check for SCENARIO_UPDATE)
        $I->amOnRoute('/user/update', ['id' => $createdUser->id]);
        $I->submitForm('main form', [
            'UserForm[username]' => 'crud_tester',
            'UserForm[email]' => 'crud_tester_updated@example.com',
            'UserForm[password]' => '',
            'UserForm[role]' => AuthItem::ROLE_USUARIO,
            'UserForm[status]' => (string) User::STATUS_ACTIVE,
            'UserForm[tipo_usuario_id]' => (string) TipoUsuario::getDefaultId(),
        ]);
        $I->see('Usuario actualizado correctamente.');
        $I->see('crud_tester_updated@example.com');

        // 4. Perfil Create & Update
        $genero = Genero::find()->one();
        $I->amOnRoute('/perfil/create');
        $I->submitForm('main form', [
            'Perfil[user_id]' => (string) $createdUser->id,
            'Perfil[nombre]' => 'Lucia',
            'Perfil[apellido]' => 'Vega',
            'Perfil[fecha_nacimiento]' => '1994-07-12',
            'Perfil[genero_id]' => (string) $genero->id,
        ]);
        $I->see('Perfil creado correctamente.');
        $perfil = Perfil::findOne(['user_id' => $createdUser->id]);
        verify($perfil)->notNull();

        $I->amOnRoute('/perfil/update', ['id' => $perfil->id]);
        $I->submitForm('main form', [
            'Perfil[nombre]' => 'Lucia Elena',
            'Perfil[apellido]' => 'Vega',
            'Perfil[fecha_nacimiento]' => '1994-07-12',
            'Perfil[genero_id]' => (string) $genero->id,
        ]);
        $I->see('Perfil actualizado correctamente.');
        $I->see('Lucia Elena');

        // 5. TipoUsuario Create & Update
        $I->amOnRoute('/tipo-usuario/create');
        $I->submitForm('main form', [
            'TipoUsuario[codigo]' => 'empresarial',
            'TipoUsuario[nombre]' => 'Empresarial',
        ]);
        $I->see('Tipo de usuario creado correctamente.');
        $tipo = TipoUsuario::findOne(['codigo' => 'empresarial']);
        verify($tipo)->notNull();

        $I->amOnRoute('/tipo-usuario/update', ['id' => $tipo->id]);
        $I->submitForm('main form', [
            'TipoUsuario[codigo]' => 'empresarial',
            'TipoUsuario[nombre]' => 'Empresarial Plus',
        ]);
        $I->see('Tipo de usuario actualizado correctamente.');

        // 6. Self-protection check: superAdmin cannot deactivate own account
        $I->amOnRoute('/user/update', ['id' => $superAdmin->id]);
        $I->submitForm('main form', [
            'UserForm[username]' => $superAdmin->username,
            'UserForm[email]' => $superAdmin->email,
            'UserForm[password]' => '',
            'UserForm[role]' => AuthItem::ROLE_SUPER_ADMIN,
            'UserForm[status]' => (string) User::STATUS_INACTIVE,
            'UserForm[tipo_usuario_id]' => (string) $superAdmin->tipo_usuario_id,
        ]);
        $I->see('No puedes desactivar o eliminar tu propia cuenta activa.');
    }

    public function adminCannotAccessSuperAdminRoutes(FunctionalTester $I): void
    {
        $admin = $this->loginAsRole($I, AuthItem::ROLE_ADMIN);

        $I->amOnRoute('/user/index');
        $I->seeResponseCodeIs(200);

        $I->amOnRoute('/user/update', ['id' => $admin->id]);
        $I->seeResponseCodeIs(403);

        $I->amOnRoute('/rbac/index');
        $I->seeResponseCodeIs(403);

        $I->amOnRoute('/tipo-usuario/create');
        $I->seeResponseCodeIs(403);
    }
}
