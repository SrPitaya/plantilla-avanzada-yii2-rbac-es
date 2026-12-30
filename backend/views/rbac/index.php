<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\Tabs;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ArrayDataProvider $rolesProvider */
/** @var yii\data\ArrayDataProvider $permissionsProvider */
/** @var yii\data\ArrayDataProvider $rulesProvider */

$this->title = 'RBAC (Roles, Permisos y Reglas)';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rbac-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p class="text-muted">
        Estructura administrada de forma nativa por <code>yii\rbac\DbManager</code> (migración <code>m261229_000005_init_rbac</code>).
    </p>

    <?= Tabs::widget([
        'items' => [
            [
                'label' => 'Roles',
                'active' => true,
                'content' => Html::tag('div', GridView::widget([
                    'dataProvider' => $rolesProvider,
                    'tableOptions' => ['class' => 'table table-striped table-bordered mt-3'],
                    'columns' => [
                        ['attribute' => 'name', 'label' => 'Rol'],
                        ['attribute' => 'description', 'label' => 'Descripción'],
                        ['attribute' => 'children', 'label' => 'Roles / Permisos Heredados'],
                        ['attribute' => 'usersCount', 'label' => 'Usuarios Asignados'],
                    ],
                ])),
            ],
            [
                'label' => 'Permisos',
                'content' => Html::tag('div', GridView::widget([
                    'dataProvider' => $permissionsProvider,
                    'tableOptions' => ['class' => 'table table-striped table-bordered mt-3'],
                    'columns' => [
                        ['attribute' => 'name', 'label' => 'Permiso'],
                        ['attribute' => 'description', 'label' => 'Descripción'],
                        ['attribute' => 'ruleName', 'label' => 'Regla Asociada'],
                    ],
                ])),
            ],
            [
                'label' => 'Reglas',
                'content' => Html::tag('div', GridView::widget([
                    'dataProvider' => $rulesProvider,
                    'tableOptions' => ['class' => 'table table-striped table-bordered mt-3'],
                    'columns' => [
                        ['attribute' => 'name', 'label' => 'Nombre'],
                        ['attribute' => 'class', 'label' => 'Clase PHP'],
                    ],
                ])),
            ],
        ],
    ]) ?>

</div>
