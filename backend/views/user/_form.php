<?php

use common\models\TipoUsuario;
use common\models\User;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var backend\models\UserForm $model */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="user-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email')->input('email', ['maxlength' => true]) ?>

    <?= $form->field($model, 'password')->passwordInput([
        'autocomplete' => 'new-password',
        'placeholder' => $model->isNewRecord() ? 'Mínimo 8 caracteres' : 'Dejar vacío para conservar la contraseña actual',
    ]) ?>

    <?= $form->field($model, 'role')->dropDownList($model->getAssignableRoles()) ?>

    <?= $form->field($model, 'status')->dropDownList(User::getStatusList()) ?>

    <?= $form->field($model, 'tipo_usuario_id')->dropDownList(TipoUsuario::getLista()) ?>

    <div class="form-group mt-3">
        <?= Html::submitButton(
            $model->isNewRecord() ? 'Crear' : 'Actualizar',
            ['class' => $model->isNewRecord() ? 'btn btn-success' : 'btn btn-primary']
        ) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
