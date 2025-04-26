<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use frontend\models\Perfil;
use yii\jui\DatePicker;

/** @var yii\web\View $this */
/** @var frontend\models\Perfil $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="perfil-form">

    <?php $form = ActiveForm::begin(); ?>

    <?php // echo $form->field($model, 'user_id')->textInput() ?>

    <?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'apellido')->textInput(['maxlength' => true]) ?>

    <?php echo $form->field($model, 'fecha_nacimiento', ['labelOptions' => ['label' => 'Fecha de Nacimiento']])->widget(DatePicker::class, [
            'dateFormat' => 'yyyy-MM-dd',
            'options' => ['class' => 'form-control datepicker-centered', 'placeholder' => 'Seleccione una fecha'],
            'clientOptions' => [
                'yearRange' => '-115:+0',
                'changeYear' => true
            ]
        ]) ?>

    <?= $form->field($model, 'genero_id', ['labelOptions' => ['label' => 'Género']])->dropDownList(
        Perfil::getGeneroLista(),
        ['prompt' => 'Por Favor Elija Uno']
    ) ?>

    <?php //echo $form->field($model, 'created_at')->textInput() ?>

    <?php //echo $form->field($model, 'updated_at')->textInput() ?>

    <div class="form-group mt-3">
        <?= Html::submitButton(
            $model->isNewRecord ? 'Crear' : 'Actualizar',
            ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
        ) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
