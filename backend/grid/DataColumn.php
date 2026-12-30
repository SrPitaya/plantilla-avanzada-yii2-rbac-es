<?php

namespace backend\grid;

/**
 * Columna de datos adaptada a Bootstrap 5 para `yii\grid\GridView`.
 *
 * Aplica automáticamente `form-select form-select-sm` + `prompt => 'Todos'`
 * cuando `$filter` es un arreglo (dropdown), y `form-control form-control-sm`
 * en filtros de texto, evitando repetir `filterInputOptions` en cada vista.
 */
class DataColumn extends \yii\grid\DataColumn
{
    private const DEFAULT_TEXT_FILTER = ['class' => 'form-control form-control-sm', 'id' => null];

    public $filterInputOptions = self::DEFAULT_TEXT_FILTER;

    /**
     * Opciones por defecto aplicadas automáticamente cuando `$filter` es un arreglo o booleano.
     *
     * @var array<string, mixed>
     */
    public array $selectFilterInputOptions = [
        'class' => 'form-select form-select-sm',
        'prompt' => 'Todos',
        'id' => null,
    ];

    protected function renderFilterCellContent()
    {
        if ((is_array($this->filter) || $this->format === 'boolean') && $this->filterInputOptions === self::DEFAULT_TEXT_FILTER) {
            $this->filterInputOptions = $this->selectFilterInputOptions;
        }

        return parent::renderFilterCellContent();
    }
}
