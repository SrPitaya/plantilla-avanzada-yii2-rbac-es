<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var backend\models\TipoUsuario $model */

$this->title = $model->tipo_usuario_nombre;
$this->params['breadcrumbs'][] = ['label' => 'Tipo Usuarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="tipo-usuario-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Actualizar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Eliminar', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Estas seguro de Eliminar este Tipo de Usuario?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
            'attribute' => 'id',
            'label' => 'ID',
            ],
            [
            'attribute' => 'tipo_usuario_nombre',
            'label' => 'Nombre del Tipo de Usuario',
            ],
            [
            'attribute' => 'tipo_usuario_valor',
            'label' => 'Valor del Tipo de Usuario',
            ],
        ],
    ]) ?>

</div>
