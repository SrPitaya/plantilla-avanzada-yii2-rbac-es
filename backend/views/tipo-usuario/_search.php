<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\search\TipoUsuarioSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="tipo-usuario-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id')->label('ID') ?>

    <?= $form->field($model, 'tipo_usuario_nombre')->label('Nombre del Tipo de Usuario') ?>

    <?= $form->field($model, 'tipo_usuario_valor')->label('Valor del Tipo de Usuario') ?>

    <div class="form-group">
        <?= Html::submitButton('Buscar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reiniciar filtro', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
