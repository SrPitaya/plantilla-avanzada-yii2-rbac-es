<?php

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var common\models\Perfil $model */

$this->title = 'Crear Mi Perfil';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="perfil-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
