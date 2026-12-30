<?php

namespace console\controllers;

use common\models\User;
use common\services\RbacService;
use common\services\UserService;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\helpers\Console;

/**
 * Comandos CLI delegando la lógica transaccional en `UserService` y `RbacService`.
 */
class UserController extends Controller
{
    private UserService $userService;
    private RbacService $rbacService;

    public function __construct($id, $module, ?UserService $userService = null, ?RbacService $rbacService = null, $config = [])
    {
        $this->rbacService = $rbacService ?? new RbacService();
        $this->userService = $userService ?? new UserService($this->rbacService);
        parent::__construct($id, $module, $config);
    }

    /**
     * Crea un usuario Super Administrador activo desde terminal.
     *
     * Uso: php yii user/create-admin <username> <email> <password>
     */
    public function actionCreateAdmin(string $username, string $email, string $password): int
    {
        try {
            $user = $this->userService->createSuperAdmin($username, $email, $password);
            $this->stdout("Super Administrador '{$user->username}' creado correctamente (ID: {$user->id}).\n", Console::FG_GREEN);
            return ExitCode::OK;
        } catch (\Throwable $e) {
            $this->stderr("Error creando Super Administrador: {$e->getMessage()}\n", Console::FG_RED);
            return ExitCode::DATAERR;
        }
    }

    /**
     * Reemplaza el rol RBAC de un usuario existente.
     *
     * Uso: php yii user/assign-role <username> <roleName>
     */
    public function actionAssignRole(string $username, string $roleName): int
    {
        $user = User::findOne(['username' => $username]);
        if ($user === null) {
            $this->stderr("Usuario '{$username}' no encontrado.\n", Console::FG_RED);
            return ExitCode::DATAERR;
        }

        try {
            $this->rbacService->syncUserRole((int) $user->id, $roleName);
            $this->stdout("Rol '{$roleName}' asignado a '{$username}'.\n", Console::FG_GREEN);
            return ExitCode::OK;
        } catch (\DomainException $e) {
            $this->stderr($e->getMessage() . "\n", Console::FG_RED);
            return ExitCode::DATAERR;
        }
    }
}
