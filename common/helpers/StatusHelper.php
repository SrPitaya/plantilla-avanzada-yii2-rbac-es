<?php

namespace common\helpers;

use common\models\User;
use yii\bootstrap5\Html;

/**
 * Helper global de presentación para badges de estado y uso en Bootstrap 5.
 * Mantiene el HTML de etiquetas fuera de los modelos ActiveRecord y evita repetir lógica en vistas.
 */
final class StatusHelper
{
    public static function userBadge(int $status): string
    {
        $label = User::getStatusList()[$status] ?? 'Desconocido';

        $class = match ($status) {
            User::STATUS_ACTIVE => 'badge bg-success',
            User::STATUS_INACTIVE => 'badge bg-warning text-dark',
            User::STATUS_DELETED => 'badge bg-danger',
            default => 'badge bg-secondary',
        };

        return Html::tag('span', Html::encode($label), ['class' => $class]);
    }

    public static function usageBadge(int $count, string $singular = 'uso', string $plural = 'usos'): string
    {
        if ($count <= 0) {
            return Html::tag('span', 'Sin asignar', ['class' => 'badge bg-light text-muted border']);
        }

        $word = $count === 1 ? $singular : $plural;
        return Html::tag('span', Html::encode("{$count} {$word}"), ['class' => 'badge bg-info text-dark']);
    }
}
