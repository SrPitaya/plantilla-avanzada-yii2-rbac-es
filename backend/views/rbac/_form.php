<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var backend\models\RoleForm $model */
?>
<div class="role-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-5">
            <?= $form->field($model, 'label')->textInput([
                'maxlength' => true,
                'placeholder' => 'Ej. Cajero, Almacenista, Soporte',
            ]) ?>
        </div>
        <div class="col-md-7">
            <?= $form->field($model, 'description')->textInput([
                'maxlength' => true,
                'placeholder' => 'Breve descripción de lo que hace este puesto',
            ]) ?>
        </div>
    </div>

    <?= $this->render('_permissions', ['model' => $model]) ?>

    <div class="form-group mt-4">
        <?= Html::submitButton(
            $model->isNewRecord() ? 'Crear Rol' : 'Guardar Cambios',
            ['class' => $model->isNewRecord() ? 'btn btn-success' : 'btn btn-primary']
        ) ?>
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
