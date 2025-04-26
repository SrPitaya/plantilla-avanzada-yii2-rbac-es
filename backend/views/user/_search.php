<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\User;

/** @var yii\web\View $this */
/** @var backend\models\search\UserSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="user-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id')->label('ID') ?>

    <?= $form->field($model, 'username')->label('Nombre de Usuario') ?>

    <?php //echo $form->field($model, 'auth_key') ?>

    <?php //echo $form->field($model, 'password_hash') ?>

    <?php //echo $form->field($model, 'password_reset_token') ?> 

    <?= $form->field($model, 'email')->label('Correo Electrónico') ?>

    <?= $form->field($model, 'rol_id')->dropDownList(
        User::getRolLista(),
        ['prompt' => 'Por Favor Elija Uno']
    )->label('Rol'); ?>

    <?= $form->field($model, 'estado_id')->dropDownList(
        $model->estadoLista,
        ['prompt' => 'Por Favor Elija Uno']
    )->label('Estado'); ?>

    <?= $form->field($model, 'tipo_usuario_id')
        ->dropDownList(
            User::getTipoUsuarioLista(),
            ['prompt' => 'Por Favor Elija Uno']
        )->label('Tipo de Usuario'); ?>

    <?php // echo $form->field($model, 'created_at') 
    ?>

    <?php // echo $form->field($model, 'updated_at') 
    ?>

    <?php // echo $form->field($model, 'verification_token') 
    ?>

    <div class="form-group mt-3">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>