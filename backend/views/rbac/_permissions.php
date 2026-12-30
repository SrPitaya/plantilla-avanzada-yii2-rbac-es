<?php

use common\rbac\AuthItem;
use yii\bootstrap5\Html;

/**
 * Parcial local de `/rbac`: matriz de checkboxes agrupados por módulo en español
 * usando `yii\bootstrap5\Html::activeCheckboxList()` nativo.
 *
 * @var yii\web\View $this
 * @var backend\models\RoleForm $model
 */
?>

<h5 class="mt-3 mb-2">Selecciona los permisos de este rol</h5>
<p class="text-muted small">
    Nota: Todo trabajador con acceso al panel podrá ver y editar automáticamente su propio perfil desde <strong>Mi Perfil</strong>.
</p>

<?= Html::activeHiddenInput($model, 'permissions', ['value' => '', 'id' => false]) ?>

<div class="row g-3">
    <?php foreach (AuthItem::permissionGroups() as $groupTitle => $permissions): ?>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header fw-semibold">
                    <?= Html::encode($groupTitle) ?>
                </div>
                <div class="card-body">
                    <?= Html::activeCheckboxList($model, 'permissions', $permissions, [
                        'unselect' => null,
                        'tag' => false,
                        'strict' => true,
                    ]) ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if ($model->hasErrors('permissions')): ?>
    <?= Html::error($model, 'permissions', ['class' => 'invalid-feedback d-block mt-2']) ?>
<?php endif; ?>
