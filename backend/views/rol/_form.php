<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\Rol $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="rol-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'rol_nombre', ['labelOptions' => ['label' => 'Nombre del Rol']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'rol_valor', ['labelOptions' => ['label' => 'Valor del Rol']])->textInput() ?>

    <div class="form-group mt-3">
        <?= Html::submitButton(
            $model->isNewRecord ? 'Crear' : 'Actualizar',
            ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
        ) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
