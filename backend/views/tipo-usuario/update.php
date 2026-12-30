<?php

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var common\models\TipoUsuario $model */

$this->title = 'Actualizar Tipo de Usuario: ' . $model->nombre;
$this->params['breadcrumbs'][] = ['label' => 'Tipos de Usuario', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->nombre, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Actualizar';
?>
<div class="tipo-usuario-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
