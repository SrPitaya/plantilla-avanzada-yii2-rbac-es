<?php

use yii\bootstrap5\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;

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

    <?= GridView::widget([
        'dataProvider' => $rolesProvider,
        'columns' => [
            [
                'attribute' => 'label',
                'label' => 'Rol',
                'format' => 'roleTitle',
                'value' => static fn (array $row): array => $row,
            ],
            ['attribute' => 'description', 'label' => 'Descripción'],
            [
                'attribute' => 'permissions',
                'label' => 'Permisos Activos',
                'format' => ['badgeList', 'Sin permisos asignados'],
            ],
            [
                'attribute' => 'usersCount',
                'label' => 'Usuarios',
                'format' => ['usageCount', 'usuario', 'usuarios'],
                'contentOptions' => ['class' => 'text-center'],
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
