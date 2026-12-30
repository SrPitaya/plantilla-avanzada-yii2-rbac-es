<?php

namespace backend\tests\functional;

use backend\tests\FunctionalTester;
use common\fixtures\UserFixture;
use common\models\Genero;
use common\models\Perfil;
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

    public function superAdminManagesCustomRolesUsersPerfilesAndGeneros(FunctionalTester $I): void
    {
        $superAdmin = $this->loginAsRole($I, AuthItem::ROLE_SUPER_ADMIN);

        // 1. Crear rol personalizado con checkboxes desde /rbac/create
        $I->amOnRoute('/rbac/create');
        $I->see('Crear Nuevo Rol', 'h1');
        $I->submitForm('main form', [
            'RoleForm[label]' => 'Soporte QA',
            'RoleForm[description]' => 'Solo consulta usuarios y edita su propio perfil',
            'RoleForm[permissions]' => [AuthItem::PERM_ACCESS_BACKEND, AuthItem::PERM_VIEW_USERS],
        ]);
        $I->see('Rol "Soporte QA" creado correctamente.');

        // 2. Crear trabajador asignándole el rol recién creado
        $I->amOnRoute('/user/create');
        $I->see('Soporte QA');
        $I->submitForm('main form', [
            'UserForm[username]' => 'soporte_user',
            'UserForm[email]' => 'soporte@example.com',
            'UserForm[password]' => 'SecretPass123!',
            'UserForm[role]' => 'soporte_qa',
            'UserForm[status]' => (string) User::STATUS_ACTIVE,
        ]);
        $I->see('Usuario creado correctamente.');
        $createdUser = User::findOne(['username' => 'soporte_user']);
        verify($createdUser)->notNull();

        // 3. Actualizar usuario con contraseña en blanco
        $I->amOnRoute('/user/update', ['id' => $createdUser->id]);
        $I->submitForm('main form', [
            'UserForm[username]' => 'soporte_user',
            'UserForm[email]' => 'soporte_updated@example.com',
            'UserForm[password]' => '',
            'UserForm[role]' => 'soporte_qa',
            'UserForm[status]' => (string) User::STATUS_ACTIVE,
        ]);
        $I->see('Usuario actualizado correctamente.');

        // 4. Catálogo de Géneros CRUD
        $I->amOnRoute('/genero/create');
        $I->submitForm('main form', [
            'Genero[nombre]' => 'Otro QA',
        ]);
        $I->see('Género creado correctamente.');

        // 5. Auto-protección del superAdmin
        $I->amOnRoute('/user/update', ['id' => $superAdmin->id]);
        $I->submitForm('main form', [
            'UserForm[username]' => $superAdmin->username,
            'UserForm[email]' => $superAdmin->email,
            'UserForm[password]' => '',
            'UserForm[role]' => AuthItem::ROLE_SUPER_ADMIN,
            'UserForm[status]' => (string) User::STATUS_INACTIVE,
        ]);
        $I->see('No puedes desactivar o eliminar tu propia cuenta activa.');

        // Limpiar rol temporal creado en auth_item
        $auth = Yii::$app->authManager;
        $auth->revokeAll($createdUser->id);
        if (($r = $auth->getRole('soporte_qa')) !== null) {
            $auth->remove($r);
        }
    }

    public function operadorCanEditOwnPerfilButCannotAccessAdminModules(FunctionalTester $I): void
    {
        $operador = $this->loginAsRole($I, AuthItem::ROLE_OPERADOR);
        $genero = Genero::find()->one();

        // Puede entrar a Mi Perfil y crearlo
        $I->amOnRoute('/perfil/mi-perfil');
        $I->see('Completar Mi Perfil', 'h1');
        $I->submitForm('main form', [
            'Perfil[nombre]' => 'Carlos',
            'Perfil[apellido]' => 'Mendez',
            'Perfil[fecha_nacimiento]' => '1996-08-14',
            'Perfil[genero_id]' => (string) $genero->id,
        ]);
        $I->see('Tu perfil se creó correctamente.');
        $I->see('Carlos');

        // Puede editar su propio perfil (OwnerRule)
        $I->amOnRoute('/perfil/editar-mi-perfil');
        $I->submitForm('main form', [
            'Perfil[nombre]' => 'Carlos Alberto',
            'Perfil[apellido]' => 'Mendez',
            'Perfil[fecha_nacimiento]' => '1996-08-14',
            'Perfil[genero_id]' => (string) $genero->id,
        ]);
        $I->see('Tu perfil se actualizó correctamente.');
        $I->see('Carlos Alberto');

        // NO puede ver otros perfiles ni usuarios ni RBAC ni géneros (403)
        $I->amOnRoute('/user/index');
        $I->seeResponseCodeIs(403);

        $I->amOnRoute('/perfil/index');
        $I->seeResponseCodeIs(403);

        $I->amOnRoute('/rbac/index');
        $I->seeResponseCodeIs(403);

        $I->amOnRoute('/genero/index');
        $I->seeResponseCodeIs(403);
    }
}
