<?php

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var common\models\Perfil $model */

$this->title = 'Actualizar Mi Perfil';
$this->params['breadcrumbs'][] = ['label' => 'Mi Perfil', 'url' => ['view']];
$this->params['breadcrumbs'][] = 'Actualizar';
?>
<div class="perfil-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
