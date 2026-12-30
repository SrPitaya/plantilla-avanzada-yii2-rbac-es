<?php

namespace console\controllers;

use common\models\TipoUsuario;
use common\models\User;
use common\rbac\AuthItem;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\helpers\Console;

/**
 * Comandos de consola para administración inicial de usuarios y roles RBAC.
 */
class UserController extends Controller
{
    /**
     * Crea un usuario Super Administrador activo con plan Pago sin tocar PHPMyAdmin.
     *
     * Uso: php yii user/create-admin <username> <email> <password>
     */
    public function actionCreateAdmin(string $username, string $email, string $password): int
    {
        if (User::find()->where(['username' => $username])->orWhere(['email' => $email])->exists()) {
            $this->stderr("Ya existe un usuario con ese nombre de usuario o correo.\n", Console::FG_RED);
            return ExitCode::DATAERR;
        }

        $tipoPago = TipoUsuario::findOne(['codigo' => TipoUsuario::CODIGO_PAGO]);
        if ($tipoPago === null) {
            $this->stderr("No existe el tipo de usuario 'pago'. Ejecuta `php yii migrate` primero.\n", Console::FG_RED);
            return ExitCode::CONFIG;
        }

        $auth = Yii::$app->authManager;
        $role = $auth->getRole(AuthItem::ROLE_SUPER_ADMIN);
        if ($role === null) {
            $this->stderr("No existe el rol '" . AuthItem::ROLE_SUPER_ADMIN . "'. Ejecuta `php yii migrate` primero.\n", Console::FG_RED);
            return ExitCode::CONFIG;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $user = new User();
            $user->username = $username;
            $user->email = $email;
            $user->status = User::STATUS_ACTIVE;
            $user->tipo_usuario_id = $tipoPago->id;
            $user->setPassword($password);
            $user->generateAuthKey();

            if (!$user->save()) {
                $transaction->rollBack();
                $this->stderr("Error de validación:\n" . print_r($user->errors, true), Console::FG_RED);
                return ExitCode::DATAERR;
            }

            $auth->assign($role, $user->id);
            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();
            $this->stderr("Error creando Super Administrador: {$e->getMessage()}\n", Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $this->stdout("Super Administrador '{$user->username}' creado correctamente (ID: {$user->id}).\n", Console::FG_GREEN);
        return ExitCode::OK;
    }

    /**
     * Reemplaza el rol RBAC de un usuario existente.
     *
     * Uso: php yii user/assign-role <username> <usuario|admin|superAdmin>
     */
    public function actionAssignRole(string $username, string $roleName): int
    {
        $user = User::findOne(['username' => $username]);
        if ($user === null) {
            $this->stderr("Usuario '{$username}' no encontrado.\n", Console::FG_RED);
            return ExitCode::DATAERR;
        }

        $auth = Yii::$app->authManager;
        $role = $auth->getRole($roleName);
        if ($role === null) {
            $this->stderr("Rol '{$roleName}' no existe en RBAC.\n", Console::FG_RED);
            return ExitCode::DATAERR;
        }

        $auth->revokeAll($user->id);
        $auth->assign($role, $user->id);

        $this->stdout("Rol '{$roleName}' asignado a '{$username}'.\n", Console::FG_GREEN);
        return ExitCode::OK;
    }
}
