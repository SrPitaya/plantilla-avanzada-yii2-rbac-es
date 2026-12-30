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
        Crea puestos de trabajo (por ejemplo <em>Cajero</em>, <em>Almacenista</em> o <em>Soporte</em>) y elige con casillas qué módulos puede usar cada uno. Los cambios se aplican al instante en el formulario de Usuarios.
    </p>

    <p>
        <?= Html::a('Crear Nuevo Rol', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $rolesProvider,
        'tableOptions' => ['class' => 'table table-striped table-bordered table-hover align-middle'],
        'columns' => [
            [
                'attribute' => 'label',
                'label' => 'Rol',
                'format' => 'raw',
                'value' => static function (array $row): string {
                    $badge = $row['isProtected']
                        ? ' ' . Html::tag('span', 'Sistema', ['class' => 'badge bg-secondary ms-1'])
                        : '';
                    return Html::tag('strong', Html::encode($row['label'])) . $badge;
                },
            ],
            [
                'attribute' => 'description',
                'label' => 'Descripción',
            ],
            [
                'label' => 'Permisos Activos',
                'format' => 'raw',
                'value' => static function (array $row): string {
                    if (empty($row['permissions'])) {
                        return Html::tag('span', 'Sin permisos asignados', ['class' => 'text-muted']);
                    }
                    $items = array_map(
                        static fn (string $label) => Html::tag('span', Html::encode($label), ['class' => 'badge bg-light text-dark border me-1 mb-1']),
                        $row['permissions']
                    );
                    return implode('', $items);
                },
            ],
            [
                'attribute' => 'usersCount',
                'label' => 'Usuarios',
                'contentOptions' => ['class' => 'text-center'],
            ],
            [
                'class' => ActionColumn::class,
                'template' => '{update} {delete}',
                'urlCreator' => static fn (string $action, array $model) => [$action, 'name' => $model['name']],
                'visibleButtons' => [
                    'update' => static fn (array $model) => !$model['isProtected'],
                    'delete' => static fn (array $model) => !$model['isProtected'],
                ],
            ],
        ],
    ]) ?>

</div>
