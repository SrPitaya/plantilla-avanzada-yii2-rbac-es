<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\search\EstadoSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="estado-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id')->label('ID') ?>

    <?= $form->field($model, 'estado_nombre')->label('Nombre del Estado') ?>

    <?= $form->field($model, 'estado_valor')->label('Valor del Estado') ?>

    <div class="form-group mt-3">
        <?= Html::submitButton('Buscar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reiniciar filtro', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
