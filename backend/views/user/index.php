<?php

use common\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\search\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Usuarios';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Crear usuario', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <div class="accordion mb-3" id="accordionSearch">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSearch">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSearch" aria-expanded="false" aria-controls="collapseSearch">
                    Buscar Usuario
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
            //'id',
            ['attribute' => 'userIdLink', 'format' => 'raw', 'label' => 'ID Usuario'],
            ['attribute' => 'userLink', 'format' => 'raw', 'label' => 'Usuario'],
            ['attribute' => 'perfilLink', 'format' => 'raw', 'label' => 'Perfil'],
            'email:email:Correo Electrónico',
            ['attribute' => 'rolNombre', 'label' => 'Rol'],
            ['attribute' => 'estadoNombre', 'label' => 'Estado'],
            ['attribute' => 'tipoUsuarioNombre', 'label' => 'Tipo de Usuario'],
            ['attribute' => 'created_at', 'label' => 'Fecha de Creación'],
            //'username',
            //'auth_key',
            //'password_hash',
            //'password_reset_token',
            //'updated_at',
            //'verification_token',
            [
                'class' => ActionColumn::class,
                'urlCreator' => function ($action, User $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>


</div>