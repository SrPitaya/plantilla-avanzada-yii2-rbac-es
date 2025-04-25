<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\jui\DatePicker;

/* @var $this yii\web\View */
/* @var $model frontend\models\Perfil */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="perfil-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'nombre')->textInput(['maxlength' => 60]) ?>

    <?= $form->field($model, 'apellido')->textInput(['maxlength' => 60]) ?>

    <?php echo $form->field($model, 'fecha_nacimiento', ['labelOptions' => ['label' => 'Fecha de Nacimiento']])->widget(DatePicker::class, [
            'dateFormat' => 'yyyy-MM-dd',
            'options' => ['class' => 'form-control datepicker-centered', 'placeholder' => 'Seleccione una fecha'],
            'clientOptions' => [
                'yearRange' => '-115:+0',
                'changeYear' => true
            ]
        ]) ?>

    <?= $form->field($model, 'genero_id',['labelOptions' => ['label' => 'Género']])->dropDownList($model->generoLista, ['prompt' => 'Por favor Seleccione Uno']); ?>

    <div class="form-group mt-3">
        <?= Html::submitButton($model->isNewRecord ? 'Crear' : 'Actualizar', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>