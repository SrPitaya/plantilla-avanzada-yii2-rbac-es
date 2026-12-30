<?php

use common\models\Genero;

/**
 * Parcial local de campos comunes de `Perfil` (compartido por `_form.php` y `editar-mi-perfil.php`).
 *
 * @var yii\bootstrap5\ActiveForm $form
 * @var common\models\Perfil $model
 */
?>

<?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'apellido')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'fecha_nacimiento')->input('date') ?>

<?= $form->field($model, 'genero_id')->dropDownList(
    Genero::getLista(),
    ['prompt' => 'Selecciona un género...']
) ?>
