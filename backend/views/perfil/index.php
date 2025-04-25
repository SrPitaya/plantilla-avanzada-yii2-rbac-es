<?php

use frontend\models\Perfil;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\search\PerfilSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Perfiles';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="perfil-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <!-- <p>
        <?= Html::a('Crear perfil', ['create'], ['class' => 'btn btn-success']) ?>
    </p> -->

    <div class="accordion mb-4" id="accordionSearch">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSearch">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSearch" aria-expanded="false" aria-controls="collapseSearch">
                    Buscar Perfil
                </button>
            </h2>
            <div id="collapseSearch" class="accordion-collapse collapse" aria-labelledby="headingSearch" data-bs-parent="#accordionSearch">
                <div class="accordion-body">
                    <?= $this->render('_search', ['model' => $searchModel]) ?>
                </div>
            </div>
        </div>
    </div>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => null,
        'columns' => [
            // ['class' => 'yii\grid\SerialColumn'],

            [
            'attribute' => 'id',
            'label' => 'ID',
            ],
            // 'user_id',
            [
            'attribute' => 'perfilIdLink',
            'label' => 'Perfil ID',
            'format' => 'raw',
            ],
            [
            'attribute' => 'userLink',
            'label' => 'Usuario',
            'format' => 'raw',
            ],
            [
            'attribute' => 'nombre',
            'label' => 'Nombre',
            ],
            [
            'attribute' => 'apellido',
            'label' => 'Apellido',
            ],
            [
            'attribute' => 'fecha_nacimiento',
            'label' => 'Fecha de Nacimiento',
            ],
            [
            'attribute' => 'generoNombre',
            'label' => 'Género',
            ],
            // 'created_at',
            // 'updated_at',
            [
                'class' => ActionColumn::class,
                'urlCreator' => function ($action, Perfil $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>


</div>