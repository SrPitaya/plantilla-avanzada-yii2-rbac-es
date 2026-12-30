<?php

namespace common\services;

use common\models\User;
use common\rbac\AuthItem;
use Yii;

/**
 * Servicio de orquestación para operaciones transaccionales sobre `User` y sus roles RBAC.
 * Reutilizado por Backend (Web), Consola (CLI) y futuras APIs sin duplicar transacciones.
 */
class UserService
{
    private RbacService $rbacService;

    public function __construct(?RbacService $rbacService = null)
    {
        $this->rbacService = $rbacService ?? new RbacService();
    }

    /**
     * Guarda (crea o actualiza) un usuario y sincroniza su rol RBAC en una sola transacción.
     *
     * @throws \DomainException si falla validación o rol inválido
     */
    public function saveWithRole(
        User $user,
        string $username,
        string $email,
        int $status,
        ?string $password,
        ?string $roleName
    ): User {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $user->username = $username;
            $user->email = $email;
            $user->status = $status;

            if ($user->isNewRecord) {
                $user->generateAuthKey();
            }
            if ($password !== null && $password !== '') {
                $user->setPassword($password);
            }

            if (!$user->save()) {
                $transaction->rollBack();
                throw new \DomainException('Error de validación al guardar usuario.');
            }

            $this->rbacService->syncUserRole((int) $user->id, $roleName);
            $transaction->commit();

            return $user;
        } catch (\Throwable $e) {
            if ($transaction->getIsActive()) {
                $transaction->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Crea un Super Administrador activo (usado por CLI `php yii user/create-admin`).
     */
    public function createSuperAdmin(string $username, string $email, string $password): User
    {
        return $this->saveWithRole(
            new User(),
            $username,
            $email,
            User::STATUS_ACTIVE,
            $password,
            AuthItem::ROLE_SUPER_ADMIN
        );
    }

    /**
     * Elimina un usuario y limpia sus asignaciones RBAC en una transacción,
     * bloqueando la auto-eliminación.
     */
    public function deleteUser(User $user, ?int $actingUserId = null): void
    {
        if ($actingUserId !== null && (int) $user->id === $actingUserId) {
            throw new \DomainException('No puedes eliminar tu propia cuenta mientras tienes sesión iniciada.');
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $this->rbacService->syncUserRole((int) $user->id, null);
            $user->delete();
            $transaction->commit();
        } catch (\Throwable $e) {
            if ($transaction->getIsActive()) {
                $transaction->rollBack();
            }
            throw $e;
        }
    }
}
