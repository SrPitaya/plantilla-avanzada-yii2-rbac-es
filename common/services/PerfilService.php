<?php

namespace common\services;

use common\models\User;
use yii\helpers\ArrayHelper;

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
        $rows = User::find()
            ->withoutPerfil()
            ->select(['user.id', 'user.username'])
            ->orderBy(['user.username' => SORT_ASC])
            ->asArray()
            ->all();

        return ArrayHelper::map($rows, 'id', 'username');
    }

    /**
     * Indica si existen usuarios pendientes de perfil (para UX preventiva en botones).
     */
    public function hasUsersWithoutPerfil(): bool
    {
        return User::find()->withoutPerfil()->exists();
    }
}
