<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\TipoUsuario $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="tipo-usuario-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'tipo_usuario_nombre')->textInput(['maxlength' => true])->label('Nombre del Tipo de Usuario') ?>

    <?= $form->field($model, 'tipo_usuario_valor')->textInput()->label('Valor del Tipo de Usuario') ?>

    <div class="form-group mt-3">
        <?= Html::submitButton(
            $model->isNewRecord ? 'Crear' : 'Actualizar',
            ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
        ) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
