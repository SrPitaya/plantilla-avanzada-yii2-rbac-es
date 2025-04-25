<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\PermisosHelpers;

/** @var yii\web\View $this */
/** @var frontend\models\Perfil $model */

$this->title = $model->user->username;

$mostrar_esta_nav = PermisosHelpers::requerirMinimoRol('SuperUsuario');

$this->params['breadcrumbs'][] = ['label' => 'Perfiles', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="perfil-view">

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
                    'confirm' => Yii::t('app', 'Estas seguro de eliminar este Perfil?'),
                    'method' => 'post',
                ],
            ]);
        } ?>

        </p>


        <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            ['attribute' => 'userLink', 'format' => 'raw', 'label' => 'Usuario'],
            ['attribute' => 'nombre', 'label' => 'Nombre'],
            ['attribute' => 'apellido', 'label' => 'Apellido'],
            ['attribute' => 'fecha_nacimiento', 'label' => 'Fecha de Nacimiento'],
            ['attribute' => 'genero.genero_nombre', 'label' => 'Género'],
            ['attribute' => 'created_at', 'label' => 'Fecha de Creación'],
            ['attribute' => 'updated_at', 'label' => 'Fecha de Actualización'],
            ['attribute' => 'id', 'label' => 'ID'],
        ],
    ])?>


</div>