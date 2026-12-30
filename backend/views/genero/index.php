<?php

use common\models\Genero;
use yii\bootstrap5\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var backend\models\search\GeneroSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Catálogo de Géneros';
$this->params['breadcrumbs'][] = ['label' => 'Perfiles del Equipo', 'url' => ['/perfil/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="genero-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p><?= Html::a('Agregar Género', ['create'], ['class' => 'btn btn-success']) ?></p>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'nombre',
            [
                'attribute' => 'perfilesCount',
                'label' => 'Perfiles Asociados',
                'format' => ['usageCount', 'perfil', 'perfiles'],
                'contentOptions' => ['class' => 'text-center'],
            ],
            [
                'class' => ActionColumn::class,
                'template' => '{update} {delete}',
                'visibleButtons' => [
                    'delete' => static fn (Genero $model): bool => (int) $model->perfilesCount === 0,
                ],
            ],
        ],
    ]) ?>

    <?php Pjax::end(); ?>

</div>
