<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\models\TipoUsuario $model */

$this->title = 'Actualizar Tipo de Usuario: ' . $model->tipo_usuario_nombre;
$this->params['breadcrumbs'][] = ['label' => 'Tipo de Usuario', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->tipo_usuario_nombre, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Actualizar';
?>
<div class="tipo-usuario-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
