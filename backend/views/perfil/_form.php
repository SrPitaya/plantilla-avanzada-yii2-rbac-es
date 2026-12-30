<?php

use common\models\Genero;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Alert;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var common\models\Perfil $model */
/** @var array<int, string> $usuariosDisponibles */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="perfil-form">

    <?php if ($model->isNewRecord && empty($usuariosDisponibles)): ?>
        <?= Alert::widget([
            'options' => ['class' => 'alert-info'],
            'closeButton' => false,
            'body' => 'Todos los usuarios registrados ya cuentan con un perfil asignado. '
                . Html::a('Crear un nuevo usuario', ['/user/create'], ['class' => 'alert-link']) . '.',
        ]) ?>
    <?php else: ?>
        <?php $form = ActiveForm::begin(); ?>

        <?php if ($model->isNewRecord): ?>
            <?= $form->field($model, 'user_id')->dropDownList(
                $usuariosDisponibles,
                ['prompt' => 'Selecciona un usuario...']
            ) ?>
        <?php endif; ?>

        <?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'apellido')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'fecha_nacimiento')->input('date') ?>

        <?= $form->field($model, 'genero_id')->dropDownList(
            Genero::getLista(),
            ['prompt' => 'Selecciona un género...']
        ) ?>

        <div class="form-group mt-3">
            <?= Html::submitButton(
                $model->isNewRecord ? 'Crear' : 'Actualizar',
                ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
            ) ?>
        </div>

        <?php ActiveForm::end(); ?>
    <?php endif; ?>

</div>
