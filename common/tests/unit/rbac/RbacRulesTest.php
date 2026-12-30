<?php

namespace common\tests\unit\rbac;

use common\models\Perfil;
use common\rbac\AuthItem;
use common\rbac\OwnerRule;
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

    public function testUniversalRbacBaseRolesAndPermissionsExist(): void
    {
        $auth = Yii::$app->authManager;
        verify($auth->getRole(AuthItem::ROLE_SUPER_ADMIN))->notNull();
        verify($auth->getRole(AuthItem::ROLE_ADMIN))->notNull();
        verify($auth->getRole(AuthItem::ROLE_OPERADOR))->notNull();

        foreach (array_keys(AuthItem::assignablePermissions()) as $perm) {
            verify($auth->getPermission($perm))->notNull();
        }
        verify($auth->getPermission(AuthItem::PERM_MANAGE_OWN_PERFIL))->notNull();
    }
}
