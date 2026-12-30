<?php

namespace common\tests\unit\services;

use common\models\User;
use common\rbac\AuthItem;
use common\services\PerfilService;
use common\services\RbacService;
use common\services\UserService;

class ServicesTest extends \Codeception\Test\Unit
{
    public function testUserServiceAndRbacServiceFullLifecycleAndZeroNPlusOne(): void
    {
        $rbacService = new RbacService();
        $userService = new UserService($rbacService);

        // 1. Crear rol temporal vía RbacService
        $role = $rbacService->saveRole(
            null,
            'Auditor Servicio',
            'Rol temporal de prueba',
            [AuthItem::PERM_ACCESS_BACKEND, AuthItem::PERM_VIEW_USERS]
        );
        verify($role)->notNull();

        // 2. Crear usuario con ese rol vía UserService (transaccional)
        $user = $userService->saveWithRole(
            new User(),
            'svc_user_' . uniqid(),
            'svc_' . uniqid() . '@example.com',
            User::STATUS_ACTIVE,
            'SecretPass123!',
            $role->name
        );
        verify($user->id)->notNull();

        // 3. Verificar ORM sin N+1: withListingRelations() precarga authAssignments
        $loaded = User::find()->withListingRelations()->where(['user.id' => $user->id])->one();
        verify($loaded)->notNull();
        verify($loaded->isRelationPopulated('authAssignments'))->true();
        verify($loaded->getPrimaryRoleName())->equals($role->name);
        verify($loaded->getPrimaryRoleLabel())->equals('Auditor Servicio');

        // 4. Verificar UX preventiva en RbacService: canDelete = false mientras tenga usuarios
        $overview = $rbacService->getRolesOverview();
        $found = null;
        foreach ($overview as $row) {
            if ($row['name'] === $role->name) {
                $found = $row;
                break;
            }
        }
        verify($found)->notNull();
        verify($found['usersCount'])->equals(1);
        verify($found['canDelete'])->false();

        // 5. Intentar borrar rol con usuarios asignados lanza DomainException
        $thrown = false;
        try {
            $rbacService->deleteRole($role);
        } catch (\DomainException $e) {
            $thrown = true;
        }
        verify($thrown)->true();

        // 6. Auto-eliminación bloqueada
        $selfDeleteBlocked = false;
        try {
            $userService->deleteUser($user, (int) $user->id);
        } catch (\DomainException $e) {
            $selfDeleteBlocked = true;
        }
        verify($selfDeleteBlocked)->true();

        // 7. Eliminar usuario (revoca rol) y ahora sí eliminar rol limpiamente
        $userService->deleteUser($user, 999999);
        $rbacService->deleteRole($role);
        verify(\Yii::$app->authManager->getRole($role->name))->null();
    }

    public function testPerfilServiceWithoutPerfilScope(): void
    {
        $perfilService = new PerfilService();
        $list = $perfilService->getUsersWithoutPerfil();
        verify($list)->isArray();
    }
}
