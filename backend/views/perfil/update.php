<?php

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var common\models\Perfil $model */
/** @var array<int, string> $usuariosDisponibles */

$this->title = 'Actualizar Perfil: ' . $model->getNombreCompleto();
$this->params['breadcrumbs'][] = ['label' => 'Perfiles', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->getNombreCompleto(), 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Actualizar';
?>
<div class="perfil-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'usuariosDisponibles' => $usuariosDisponibles,
    ]) ?>

</div>
