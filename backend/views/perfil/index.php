<?php

use common\models\Genero;
use common\models\Perfil;
use common\rbac\AuthItem;
use yii\bootstrap5\Html;
use yii\bootstrap5\LinkPager;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var backend\models\search\PerfilSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Perfiles del Equipo';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="perfil-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can(AuthItem::PERM_MANAGE_PERFILES)): ?>
            <?= Html::a('Crear Perfil', ['create'], ['class' => 'btn btn-success me-2']) ?>
        <?php endif; ?>
        <?php if (Yii::$app->user->can(AuthItem::PERM_MANAGE_GENEROS)): ?>
            <?= Html::a('Catálogo de Géneros', ['/genero/index'], ['class' => 'btn btn-outline-secondary']) ?>
        <?php endif; ?>
    </p>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pager' => ['class' => LinkPager::class],
        'tableOptions' => ['class' => 'table table-striped table-bordered table-hover'],
        'columns' => [
            'id',
            [
                'attribute' => 'username',
                'label' => 'Usuario',
                'format' => 'raw',
                'value' => static fn (Perfil $model) => $model->user
                    ? Html::a(Html::encode($model->user->username), ['/user/view', 'id' => $model->user_id])
                    : null,
            ],
            'nombre',
            'apellido',
            'fecha_nacimiento:date',
            [
                'attribute' => 'genero_id',
                'filter' => Genero::getLista(),
                'filterInputOptions' => ['class' => 'form-select', 'prompt' => 'Todos'],
                'value' => static fn (Perfil $model) => $model->getGeneroNombre(),
            ],
            [
                'class' => ActionColumn::class,
                'visibleButtons' => [
                    'update' => static fn () => Yii::$app->user->can(AuthItem::PERM_MANAGE_PERFILES),
                    'delete' => static fn () => Yii::$app->user->can(AuthItem::PERM_MANAGE_PERFILES),
                ],
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
