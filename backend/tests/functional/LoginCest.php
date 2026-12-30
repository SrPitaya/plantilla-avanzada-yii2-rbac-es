<?php

namespace backend\tests\functional;

use backend\tests\FunctionalTester;
use common\fixtures\UserFixture;
use common\models\User;
use common\rbac\AuthItem;
use Yii;

class LoginCest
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

    public function loginNonAdminIsDenied(FunctionalTester $I): void
    {
        $user = User::findOne(['username' => 'erau']);
        Yii::$app->authManager->revokeAll($user->id);

        $I->amOnRoute('/site/login');
        $I->fillField('Usuario', 'erau');
        $I->fillField('Contraseña', 'password_0');
        $I->click('login-button');

        $I->see('No tienes permisos para acceder al panel de administración.');
    }

    public function loginAdminUser(FunctionalTester $I): void
    {
        $user = User::findOne(['username' => 'erau']);
        $auth = Yii::$app->authManager;
        $auth->revokeAll($user->id);
        $auth->assign($auth->getRole(AuthItem::ROLE_ADMIN), $user->id);

        $I->amOnRoute('/site/login');
        $I->fillField('Usuario', 'erau');
        $I->fillField('Contraseña', 'password_0');
        $I->click('login-button');

        $I->see('erau', 'nav.navbar');
        $I->seeLink('Mi Perfil');
        $I->seeLink('Ver Sitio Público');
        $I->seeLink('Cerrar sesión');
        $I->dontSeeLink('Iniciar Sesión');
    }
}
