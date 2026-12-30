<?php

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var common\models\TipoUsuario $model */

$this->title = 'Crear Tipo de Usuario';
$this->params['breadcrumbs'][] = ['label' => 'Tipos de Usuario', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tipo-usuario-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
