<?php

use common\rbac\AuthItem;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var backend\models\RoleForm $model */
/** @var yii\bootstrap5\ActiveForm $form */

$groups = AuthItem::permissionGroups();
?>

<div class="role-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-5">
            <?= $form->field($model, 'label')->textInput([
                'maxlength' => true,
                'placeholder' => 'Ej. Cajero, Almacenista, Soporte',
            ]) ?>
        </div>
        <div class="col-md-7">
            <?= $form->field($model, 'description')->textInput([
                'maxlength' => true,
                'placeholder' => 'Breve descripción de lo que hace este puesto',
            ]) ?>
        </div>
    </div>

    <h5 class="mt-3 mb-2">Selecciona los permisos de este rol</h5>
    <p class="text-muted small">
        Nota: Todo trabajador con acceso al panel podrá ver y editar automáticamente su propio perfil desde <strong>Mi Perfil</strong>.
    </p>

    <?= Html::hiddenInput(Html::getInputName($model, 'permissions'), '') ?>

    <div class="row g-3">
        <?php foreach ($groups as $groupTitle => $permissions): ?>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header fw-semibold">
                        <?= Html::encode($groupTitle) ?>
                    </div>
                    <div class="card-body">
                        <?php foreach ($permissions as $permName => $permLabel): ?>
                            <?php $checked = in_array($permName, (array) $model->permissions, true); ?>
                            <div class="form-check mb-2">
                                <?= Html::checkbox(
                                    Html::getInputName($model, 'permissions') . '[]',
                                    $checked,
                                    [
                                        'value' => $permName,
                                        'id' => 'perm-' . $permName,
                                        'class' => 'form-check-input',
                                    ]
                                ) ?>
                                <?= Html::label(Html::encode($permLabel), 'perm-' . $permName, ['class' => 'form-check-label']) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($model->hasErrors('permissions')): ?>
        <div class="text-danger small mt-2"><?= Html::encode($model->getFirstError('permissions')) ?></div>
    <?php endif; ?>

    <div class="form-group mt-4">
        <?= Html::submitButton(
            $model->isNewRecord() ? 'Crear Rol' : 'Guardar Cambios',
            ['class' => $model->isNewRecord() ? 'btn btn-success' : 'btn btn-primary']
        ) ?>
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
