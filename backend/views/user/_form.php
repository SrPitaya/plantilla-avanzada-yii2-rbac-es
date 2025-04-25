<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\User $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="user-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'username')->textInput(['maxlength' => true])->label('Nombre de Usuario') ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true])->label('Correo Electrónico') ?>

    <?= $form->field($model, 'rol_id')->dropDownList(
        $model->rolLista,
        ['prompt' => 'Por Favor Elija Uno']
    )->label('Rol'); ?>

    <?= $form->field($model, 'estado_id')->dropDownList(
        $model->estadoLista,
        ['prompt' => 'Por Favor Elija Uno']
    )->label('Estado'); ?>

    <?= $form->field($model, 'tipo_usuario_id')->dropDownList(
        $model->tipoUsuarioLista,
        ['prompt' => 'Por Favor Elija Uno']
    )->label('Tipo de Usuario'); ?>

    <div class="form-group mt-3">
        <?= Html::submitButton(
            $model->isNewRecord ? 'Crear' : 'Actualizar',
            ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
        ) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div