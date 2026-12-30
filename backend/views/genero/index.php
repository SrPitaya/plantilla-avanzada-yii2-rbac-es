<?php

use common\helpers\GridHelper;
use common\helpers\StatusHelper;
use common\models\Genero;
use yii\bootstrap5\Html;
use yii\grid\ActionColumn;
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

    <?= GridHelper::render([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            'nombre',
            [
                'label' => 'Perfiles Asociados',
                'format' => 'raw',
                'contentOptions' => ['class' => 'text-center'],
                'value' => static fn (Genero $model): string => StatusHelper::usageBadge((int) $model->perfilesCount, 'perfil', 'perfiles'),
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
