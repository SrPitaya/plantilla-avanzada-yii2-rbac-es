<?php
/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Upgrade';
$this->params['breadcrumbs'][] = ['label' => 'Perfil', 'url' => ['perfil/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="upgrade-index container mt-5">

    <div class="alert alert-warning text-center" role="alert">
        <h4 class="alert-heading"><strong><?= Html::encode($this->title) ?></strong></h4>
        <p>Hola <strong><?php echo $persona->nombre; ?></strong>, para acceder a esta sección, necesitas tener una <strong>membresía de pago</strong>.</p>
    </div>

</div>
