<?php

/** @var yii\web\View $this */
/** @var common\models\Perfil|null $persona */

use yii\bootstrap5\Alert;
use yii\bootstrap5\Html;

$this->title = 'Actualizar Membresía';
$this->params['breadcrumbs'][] = ['label' => 'Mi Perfil', 'url' => ['perfil/view']];
$this->params['breadcrumbs'][] = $this->title;

$saludoNombre = $persona !== null
    ? $persona->nombre
    : (Yii::$app->user->identity ? Yii::$app->user->identity->username : 'Usuario');
?>
<div class="upgrade-index mt-4">
    <?= Alert::widget([
        'options' => ['class' => 'alert-warning text-center'],
        'closeButton' => false,
        'body' => Html::tag('h4', Html::encode($this->title), ['class' => 'alert-heading fw-bold'])
            . Html::tag(
                'p',
                'Hola ' . Html::tag('strong', Html::encode($saludoNombre))
                . ', para actualizar tu perfil necesitas contar con una '
                . Html::tag('strong', 'membresía de pago') . '.',
                ['class' => 'mb-0']
            ),
    ]) ?>
</div>
