<?php

namespace frontend\tests\functional;

use common\fixtures\UserFixture;
use common\models\Genero;
use common\models\Perfil;
use common\models\TipoUsuario;
use common\models\User;
use common\rbac\AuthItem;
use frontend\tests\FunctionalTester;
use Yii;

class PerfilCest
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

    public function guestIsRedirectedToLogin(FunctionalTester $I): void
    {
        $I->amOnRoute('/perfil/view');
        $I->see('Login', 'h1');
    }

    public function freeUserCreatesPerfilAndIsBlockedFromUpdating(FunctionalTester $I): void
    {
        $gratuito = TipoUsuario::findOne(['codigo' => TipoUsuario::CODIGO_GRATUITO]);
        $user = User::findOne(['username' => 'erau']);
        $user->tipo_usuario_id = $gratuito->id;
        $user->save(false);

        $auth = Yii::$app->authManager;
        $auth->revokeAll($user->id);
        $auth->assign($auth->getRole(AuthItem::ROLE_USUARIO), $user->id);
        $I->amLoggedInAs($user);

        // Sin perfil aún -> redirige a create
        $I->amOnRoute('/perfil/view');
        $I->see('Crear Mi Perfil', 'h1');

        $genero = Genero::find()->one();
        $I->submitForm('main form', [
            'Perfil[nombre]' => 'Mario',
            'Perfil[apellido]' => 'Ruiz',
            'Perfil[fecha_nacimiento]' => '1997-04-10',
            'Perfil[genero_id]' => (string) $genero->id,
        ]);
        $I->see('Perfil creado correctamente.');
        $I->see('Mario');

        // Usuario gratuito intentando editar -> redirige a upgrade/index (sin bypass)
        $I->amOnRoute('/perfil/update');
        $I->see('Actualizar Membresía');
        $I->see('Hola Mario');
        $I->see('membresía de pago');
    }

    public function paidUserCanUpdateOwnPerfil(FunctionalTester $I): void
    {
        $pago = TipoUsuario::findOne(['codigo' => TipoUsuario::CODIGO_PAGO]);
        $genero = Genero::find()->one();

        $user = User::findOne(['username' => 'erau']);
        $user->tipo_usuario_id = $pago->id;
        $user->save(false);

        $auth = Yii::$app->authManager;
        $auth->revokeAll($user->id);
        $auth->assign($auth->getRole(AuthItem::ROLE_USUARIO), $user->id);

        $perfil = new Perfil([
            'user_id' => $user->id,
            'nombre' => 'Sofia',
            'apellido' => 'Cruz',
            'fecha_nacimiento' => '1992-09-01',
            'genero_id' => $genero->id,
        ]);
        $perfil->save(false);

        $I->amLoggedInAs($user);
        $I->amOnRoute('/perfil/update');
        $I->see('Actualizar Mi Perfil', 'h1');

        $I->submitForm('main form', [
            'Perfil[nombre]' => 'Sofia',
            'Perfil[apellido]' => 'Cruz Mendez',
            'Perfil[fecha_nacimiento]' => '1992-09-01',
            'Perfil[genero_id]' => (string) $genero->id,
        ]);
        $I->see('Perfil actualizado correctamente.');
        $I->see('Cruz Mendez');
    }
}
