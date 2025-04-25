<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\PermisosHelpers;

/** @var yii\web\View $this */
/** @var frontend\models\Perfil $model */

$this->title = "Perfil de " . $model->user->username; //$model->id;
$this->params['breadcrumbs'][] = ['label' => 'Perfil', 'url' => ['index']]; //Perfils
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="perfil-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php
        if (PermisosHelpers::userDebeSerPropietario('perfil', $model->id)) {
            echo Html::a('Actualizar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']);
        }
        ?>

        <?php
        if (PermisosHelpers::requerirMinimoRol('SuperUsuario')) {
            echo Html::a('Eliminar', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Estas seguro de eliminar tu Perfil?'),
                'method' => 'post',
            ],
            ]);
        }
        ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            //'id',
            [
            'attribute' => 'user.username',
            'label' => 'Usuario',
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
            'attribute' => 'genero.genero_nombre',
            'label' => 'Género',
            ],
            [
            'attribute' => 'created_at',
            'label' => 'Creado el',
            ],
            [
            'attribute' => 'updated_at',
            'label' => 'Actualizado el',
            ],
            //'user_id',
        ],
    ]) ?>

</div>
