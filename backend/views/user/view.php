<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\PermisosHelpers;

/** @var yii\web\View $this */
/** @var common\models\User $model */

$this->title = $model->username;
$mostrar_esta_nav = PermisosHelpers::requerirMinimoRol('SuperUsuario');

$this->params['breadcrumbs'][] = ['label' => 'Usuarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="user-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (!Yii::$app->user->isGuest && $mostrar_esta_nav) {
            echo Html::a(
                'Actualizar',
                ['update', 'id' => $model->id],
                ['class' => 'btn btn-primary']
            );
        } ?>

        <?php if (!Yii::$app->user->isGuest && $mostrar_esta_nav) {
            echo Html::a('Eliminar', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => Yii::t('app', 'Estas seguro de eliminar este Usuario?'),
                    'method' => 'post',
                ],
            ]);
        } ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            // 'username',
            // 'auth_key',
            // 'password_hash',
            // 'password_reset_token',
            [
                'attribute' => 'email',
                'label' => 'Correo Electrónico',
                'format' => 'email',
            ],
            [
                'attribute' => 'rolNombre',
                'label' => 'Rol',
            ],
            [
                'attribute' => 'estadoNombre',
                'label' => 'Estado',
            ],
            [
                'attribute' => 'tipoUsuarioNombre',
                'label' => 'Tipo de Usuario',
            ],
            [
                'attribute' => 'created_at',
                'label' => 'Fecha de Creación',
            ],
            [
                'attribute' => 'updated_at',
                'label' => 'Última Actualización',
            ],
            // 'verification_token',
            [
                'attribute' => 'id',
                'label' => 'ID de Usuario',
            ],
        ],
    ]) ?>

</div>