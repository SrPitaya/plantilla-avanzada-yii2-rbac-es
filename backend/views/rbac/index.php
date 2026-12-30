<?php

use common\helpers\GridHelper;
use common\helpers\StatusHelper;
use yii\bootstrap5\Html;
use yii\grid\ActionColumn;

/** @var yii\web\View $this */
/** @var yii\data\ArrayDataProvider $rolesProvider */

$this->title = 'Roles y Permisos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rbac-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p class="text-muted">
        Crea puestos de trabajo (por ejemplo <em>Cajero</em>, <em>Almacenista</em> o <em>Soporte</em>) y elige con casillas qué módulos puede usar cada uno. Solo se pueden eliminar roles sin usuarios asignados.
    </p>

    <p><?= Html::a('Crear Nuevo Rol', ['create'], ['class' => 'btn btn-success']) ?></p>

    <?= GridHelper::render([
        'dataProvider' => $rolesProvider,
        'columns' => [
            [
                'attribute' => 'label',
                'label' => 'Rol',
                'format' => 'raw',
                'value' => static fn (array $row): string => Html::tag('strong', Html::encode($row['label']))
                    . ($row['isProtected'] ? ' ' . Html::tag('span', 'Sistema', ['class' => 'badge bg-secondary ms-1']) : ''),
            ],
            ['attribute' => 'description', 'label' => 'Descripción'],
            [
                'label' => 'Permisos Activos',
                'format' => 'raw',
                'value' => static fn (array $row): string => empty($row['permissions'])
                    ? Html::tag('span', 'Sin permisos asignados', ['class' => 'text-muted'])
                    : implode('', array_map(
                        static fn (string $label) => Html::tag('span', Html::encode($label), ['class' => 'badge bg-light text-dark border me-1 mb-1']),
                        $row['permissions']
                    )),
            ],
            [
                'attribute' => 'usersCount',
                'label' => 'Usuarios',
                'format' => 'raw',
                'contentOptions' => ['class' => 'text-center'],
                'value' => static fn (array $row): string => StatusHelper::usageBadge((int) $row['usersCount'], 'usuario', 'usuarios'),
            ],
            [
                'class' => ActionColumn::class,
                'template' => '{update} {delete}',
                'urlCreator' => static fn (string $action, array $row) => [$action, 'name' => $row['name']],
                'visibleButtons' => [
                    'update' => static fn (array $row): bool => (bool) $row['canEdit'],
                    'delete' => static fn (array $row): bool => (bool) $row['canDelete'],
                ],
            ],
        ],
    ]) ?>

</div>
