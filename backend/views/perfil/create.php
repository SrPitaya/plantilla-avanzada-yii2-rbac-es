<?php

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var common\models\Perfil $model */
/** @var array<int, string> $usuariosDisponibles */

$this->title = 'Crear Perfil';
$this->params['breadcrumbs'][] = ['label' => 'Perfiles', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="perfil-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'usuariosDisponibles' => $usuariosDisponibles,
    ]) ?>

</div>
