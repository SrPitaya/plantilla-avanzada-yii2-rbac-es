<?php

use common\models\TipoUsuario;
use common\rbac\AuthItem;
use yii\bootstrap5\Html;
use yii\bootstrap5\LinkPager;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var backend\models\search\TipoUsuarioSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Tipos de Usuario';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tipo-usuario-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (Yii::$app->user->can(AuthItem::PERM_MANAGE_CATALOGOS)): ?>
        <p>
            <?= Html::a('Crear Tipo de Usuario', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pager' => ['class' => LinkPager::class],
        'tableOptions' => ['class' => 'table table-striped table-bordered table-hover'],
        'columns' => [
            'id',
            'codigo',
            'nombre',
            [
                'class' => ActionColumn::class,
                'visibleButtons' => [
                    'update' => static fn () => Yii::$app->user->can(AuthItem::PERM_MANAGE_CATALOGOS),
                    'delete' => static fn (TipoUsuario $model) => Yii::$app->user->can(AuthItem::PERM_MANAGE_CATALOGOS)
                        && !in_array($model->codigo, [TipoUsuario::CODIGO_GRATUITO, TipoUsuario::CODIGO_PAGO], true),
                ],
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
