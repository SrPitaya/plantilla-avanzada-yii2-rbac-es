<?php

namespace common\services;

use common\models\User;
use common\rbac\AuthItem;
use Yii;

/**
 * Servicio de orquestación para operaciones transaccionales sobre `User` y sus roles RBAC.
 * Usa `Connection::transaction()` nativo de Yii 2 y es reutilizado por Backend (Web) y Consola (CLI).
 */
class UserService
{
    private RbacService $rbacService;

    public function __construct(?RbacService $rbacService = null)
    {
        $this->rbacService = $rbacService ?? new RbacService();
    }

    /**
     * Guarda (crea o actualiza) un usuario y sincroniza su rol RBAC en una sola transacción nativa.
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
        return Yii::$app->db->transaction(function () use ($user, $username, $email, $status, $password, $roleName): User {
            $user->username = $username;
            $user->email = $email;
            $user->status = $status;

            if ($password !== null && $password !== '') {
                $user->setPassword($password);
            }

            if (!$user->save()) {
                throw new \DomainException('No se pudo guardar el usuario. Revisa los datos marcados.');
            }

            $this->rbacService->syncUserRole((int) $user->id, $roleName);

            return $user;
        });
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
     * Elimina un usuario y limpia sus asignaciones RBAC en una transacción nativa,
     * bloqueando la auto-eliminación.
     */
    public function deleteUser(User $user, ?int $actingUserId = null): void
    {
        if ($actingUserId !== null && (int) $user->id === $actingUserId) {
            throw new \DomainException('No puedes eliminar tu propia cuenta mientras estás conectado.');
        }

        Yii::$app->db->transaction(function () use ($user): void {
            $this->rbacService->syncUserRole((int) $user->id, null);
            $user->delete();
        });
    }
}
