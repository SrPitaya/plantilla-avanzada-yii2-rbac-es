<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use frontend\models\Perfil;
use yii\jui\DatePicker;

/** @var yii\web\View $this */
/** @var backend\models\search\PerfilSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="perfil-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php // echo $form->field($model, 'id'); ?>

    <?php // echo $form->field($model, 'user_id'); ?>

    <?= $form->field($model, 'nombre') ?>

    <?= $form->field($model, 'apellido') ?>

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

    <?php // echo $form->field($model, 'created_at') 
    ?>

    <?php // echo $form->field($model, 'updated_at') 
    ?>

    <div class="form-group mt-3">
        <?= Html::submitButton('Buscar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reiniciar filtro', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>