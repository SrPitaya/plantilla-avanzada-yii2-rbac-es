<?php

namespace common\services;

use common\models\User;

/**
 * Servicio auxiliar para consultas de dominio sobre perfiles.
 */
class PerfilService
{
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
