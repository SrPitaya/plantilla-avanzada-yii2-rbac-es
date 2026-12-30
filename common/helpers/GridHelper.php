<?php

namespace common\helpers;

use yii\bootstrap5\LinkPager;
use yii\grid\GridView;

/**
 * Helper global que estandariza la configuración Bootstrap 5 de `GridView` en todo el proyecto,
 * manteniendo las vistas cortas y enfocadas únicamente en orquestar columnas.
 */
final class GridHelper
{
    /**
     * Renderiza un `GridView` con estilos y paginador nativos de Bootstrap 5.
     *
     * @param array<string, mixed> $config
     */
    public static function render(array $config): string
    {
        $defaults = [
            'pager' => ['class' => LinkPager::class],
            'tableOptions' => ['class' => 'table table-striped table-bordered table-hover align-middle'],
            'layout' => "{summary}\n<div class=\"table-responsive\">{items}</div>\n{pager}",
        ];

        return GridView::widget(array_merge($defaults, $config));
    }

    /**
     * Opciones estándar de filtro `<select>` compatible con Bootstrap 5.
     *
     * @return array<string, string>
     */
    public static function selectFilterOptions(string $prompt = 'Todos'): array
    {
        return [
            'class' => 'form-select form-select-sm',
            'prompt' => $prompt,
        ];
    }
}
