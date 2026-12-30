<?php

use common\models\User;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var backend\models\UserForm $model */

$editingSelf = $model->isEditingSelf();
?>

<div class="user-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email')->input('email', ['maxlength' => true]) ?>

    <?= $form->field($model, 'password')->passwordInput([
        'autocomplete' => 'new-password',
        'placeholder' => $model->isNewRecord() ? 'Mínimo 8 caracteres' : 'Dejar vacío para conservar la contraseña actual',
    ]) ?>

    <?php if ($editingSelf): ?>
        <?= Html::activeHiddenInput($model, 'role') ?>
        <?= Html::activeHiddenInput($model, 'status') ?>
    <?php endif; ?>

    <?= $form->field($model, 'role')->dropDownList(
        $model->getAssignableRoles(),
        [
            'prompt' => 'Sin rol interno (solo acceso público)',
            'disabled' => $editingSelf,
        ]
    )->hint($editingSelf ? 'Por seguridad, no puedes cambiar tu propio rol.' : '') ?>

    <?= $form->field($model, 'status')->dropDownList(
        User::getStatusList(),
        ['disabled' => $editingSelf]
    )->hint($editingSelf ? 'Por seguridad, no puedes desactivar tu propia cuenta.' : '') ?>

    <div class="form-group mt-3">
        <?= Html::submitButton(
            $model->isNewRecord() ? 'Crear usuario' : 'Guardar cambios',
            ['class' => $model->isNewRecord() ? 'btn btn-success' : 'btn btn-primary']
        ) ?>
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
