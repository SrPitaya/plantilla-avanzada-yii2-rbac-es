<?php

namespace common\services;

use common\models\Perfil;
use common\models\User;

/**
 * Servicio de dominio para consultas y persistencia de perfiles (propio y del equipo).
 */
class PerfilService
{
    public function findByUser(int $userId): ?Perfil
    {
        return Perfil::find()->byUser($userId)->one();
    }

    /**
     * Devuelve el perfil del usuario o una nueva instancia preparada para él.
     */
    public function findOrNewForUser(int $userId): Perfil
    {
        return $this->findByUser($userId) ?? new Perfil(['user_id' => $userId]);
    }

    /**
     * Carga datos del formulario y guarda garantizando que el propietario no pueda alterarse.
     *
     * @param array<string, mixed> $postData
     */
    public function saveOwn(Perfil $perfil, int $ownerUserId, array $postData): bool
    {
        if (!$perfil->load($postData)) {
            return false;
        }

        $perfil->user_id = $ownerUserId;

        return $perfil->save();
    }

    /**
     * Lista [id => username] de usuarios que todavía no tienen perfil asignado.
     *
     * @return array<int, string>
     */
    public function getUsersWithoutPerfil(): array
    {
        return User::find()
            ->withoutPerfil()
            ->select(['user.username'])
            ->indexBy('id')
            ->orderBy(['user.username' => SORT_ASC])
            ->column();
    }

    /**
     * Indica si existen usuarios pendientes de perfil (para UX preventiva en botones).
     */
    public function hasUsersWithoutPerfil(): bool
    {
        return User::find()->withoutPerfil()->exists();
    }
}
