<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var common\models\Perfil $model */

$this->title = $model->isNewRecord ? 'Completar Mi Perfil' : 'Editar Mi Perfil';
$this->params['breadcrumbs'][] = ['label' => 'Mi Perfil', 'url' => ['mi-perfil']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="perfil-editar-mi-perfil">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php $form = ActiveForm::begin(); ?>

    <?= $this->render('_fields', ['form' => $form, 'model' => $model]) ?>

    <div class="form-group mt-3">
        <?= Html::submitButton(
            $model->isNewRecord ? 'Guardar Mi Perfil' : 'Actualizar Mi Perfil',
            ['class' => 'btn btn-primary']
        ) ?>
        <?php if (!$model->isNewRecord): ?>
            <?= Html::a('Cancelar', ['mi-perfil'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
        <?php endif; ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
