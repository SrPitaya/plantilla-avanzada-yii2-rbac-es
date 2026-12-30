<?php

namespace common\i18n;

use common\models\User;
use yii\bootstrap5\Html;

/**
 * Formatter nativo extendido de `yii\i18n\Formatter`.
 * Permite usar formatos declarativos como `'status:userStatus'`,
 * `['usageCount', 'usuario', 'usuarios']` o `['badgeList', 'Sin permisos']`
 * directamente en `GridView` y `DetailView` sin cierres ni helpers manuales.
 */
class Formatter extends \yii\i18n\Formatter
{
    /**
     * Formatea el estado de un `User` como badge de Bootstrap 5 (`status:userStatus`).
     */
    public function asUserStatus($value): string
    {
        if ($value === null) {
            return $this->nullDisplay;
        }

        $status = (int) $value;
        $label = User::getStatusList()[$status] ?? 'Desconocido';

        $class = match ($status) {
            User::STATUS_ACTIVE => 'badge bg-success',
            User::STATUS_INACTIVE => 'badge bg-warning text-dark',
            User::STATUS_DELETED => 'badge bg-danger',
            default => 'badge bg-secondary',
        };

        return Html::tag('span', Html::encode($label), ['class' => $class]);
    }

    /**
     * Formatea un contador de relaciones como badge (`['usageCount', 'perfil', 'perfiles']`).
     */
    public function asUsageCount($value, string $singular = 'uso', string $plural = 'usos'): string
    {
        if ($value === null) {
            return $this->nullDisplay;
        }

        $count = (int) $value;
        if ($count <= 0) {
            return Html::tag('span', 'Sin asignar', ['class' => 'badge bg-light text-muted border']);
        }

        $word = $count === 1 ? $singular : $plural;
        return Html::tag('span', Html::encode("{$count} {$word}"), ['class' => 'badge bg-info text-dark']);
    }

    /**
     * Formatea un arreglo de etiquetas como lista inline de badges usando `Html::ul()` nativo.
     *
     * @param array<int, string>|null $value
     */
    public function asBadgeList($value, string $emptyText = 'Sin elementos'): string
    {
        if (empty($value) || !is_array($value)) {
            return Html::tag('span', Html::encode($emptyText), ['class' => 'text-muted']);
        }

        return Html::ul($value, [
            'class' => 'list-inline mb-0',
            'itemOptions' => ['class' => 'list-inline-item badge bg-light text-dark border mb-1'],
        ]);
    }
}
