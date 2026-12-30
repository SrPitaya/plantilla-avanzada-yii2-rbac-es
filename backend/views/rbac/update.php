<?php

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var backend\models\RoleForm $model */

$this->title = 'Editar Rol: ' . $model->label;
$this->params['breadcrumbs'][] = ['label' => 'Roles y Permisos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rbac-update">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
