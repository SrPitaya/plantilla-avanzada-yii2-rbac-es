<?php

namespace common\tests\unit\rbac;

use common\models\Perfil;
use common\models\TipoUsuario;
use common\models\User;
use common\rbac\AuthItem;
use common\rbac\OwnerRule;
use common\rbac\PaidUserRule;
use Yii;

class RbacRulesTest extends \Codeception\Test\Unit
{
    public function testOwnerRuleChecksUserId(): void
    {
        $rule = new OwnerRule();
        $item = Yii::$app->authManager->getPermission(AuthItem::PERM_MANAGE_OWN_PERFIL);

        $perfil = new Perfil(['user_id' => 42]);

        verify($rule->execute(42, $item, ['model' => $perfil]))->true();
        verify($rule->execute(99, $item, ['model' => $perfil]))->false();
        verify($rule->execute(42, $item, []))->false();
    }

    public function testPaidUserRuleRequiresPaidPlanAndOwnership(): void
    {
        $gratuito = TipoUsuario::findOne(['codigo' => TipoUsuario::CODIGO_GRATUITO]);
        $pago = TipoUsuario::findOne(['codigo' => TipoUsuario::CODIGO_PAGO]);

        $freeUser = new User([
            'username' => 'free_tester_' . uniqid(),
            'email' => 'free_' . uniqid() . '@example.com',
            'status' => User::STATUS_ACTIVE,
            'tipo_usuario_id' => $gratuito->id,
        ]);
        $freeUser->setPassword('Password123!');
        $freeUser->generateAuthKey();
        verify($freeUser->save())->true();

        $paidUser = new User([
            'username' => 'paid_tester_' . uniqid(),
            'email' => 'paid_' . uniqid() . '@example.com',
            'status' => User::STATUS_ACTIVE,
            'tipo_usuario_id' => $pago->id,
        ]);
        $paidUser->setPassword('Password123!');
        $paidUser->generateAuthKey();
        verify($paidUser->save())->true();

        $rule = new PaidUserRule();
        $item = Yii::$app->authManager->getPermission(AuthItem::PERM_UPDATE_OWN_PERFIL);

        $freePerfil = new Perfil(['user_id' => $freeUser->id]);
        $paidPerfil = new Perfil(['user_id' => $paidUser->id]);

        verify($rule->execute($freeUser->id, $item, ['model' => $freePerfil]))->false();
        verify($rule->execute($paidUser->id, $item, ['model' => $paidPerfil]))->true();
        verify($rule->execute($paidUser->id, $item, ['model' => $freePerfil]))->false();
    }

    public function testRbacRoleHierarchy(): void
    {
        $auth = Yii::$app->authManager;
        verify($auth->getRole(AuthItem::ROLE_USUARIO))->notNull();
        verify($auth->getRole(AuthItem::ROLE_ADMIN))->notNull();
        verify($auth->getRole(AuthItem::ROLE_SUPER_ADMIN))->notNull();
        verify($auth->getPermission(AuthItem::PERM_ACCESS_BACKEND))->notNull();
        verify($auth->getPermission(AuthItem::PERM_ASSIGN_ROLES))->notNull();
    }
}
