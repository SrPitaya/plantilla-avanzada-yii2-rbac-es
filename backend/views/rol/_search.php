<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\search\RolSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="rol-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'rol_nombre', ['labelOptions' => ['label' => 'Nombre del Rol']]) ?>

    <?= $form->field($model, 'rol_valor', ['labelOptions' => ['label' => 'Valor del Rol']]) ?>

    <div class="form-group mt-3">
        <?= Html::submitButton('Buscar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reiniciar filtro', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
