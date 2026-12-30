<?php

use common\rbac\AuthItem;
use yii\bootstrap5\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Perfil $model */

$this->title = 'Perfil de ' . ($model->user ? $model->user->username : $model->getNombreCompleto());
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="perfil-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can(AuthItem::PERM_MANAGE_OWN_PERFIL, ['model' => $model])): ?>
            <?= Html::a('Actualizar', ['update'], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>

        <?php if (Yii::$app->user->can(AuthItem::PERM_UPDATE_PERFILES)): ?>
            <?= Html::a('Eliminar', ['delete'], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => '¿Estás seguro de eliminar tu perfil?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'attribute' => 'user_id',
                'label' => 'Usuario',
                'value' => $model->user ? $model->user->username : null,
            ],
            'nombre',
            'apellido',
            'fecha_nacimiento:date',
            [
                'attribute' => 'genero_id',
                'value' => $model->getGeneroNombre(),
            ],
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>

</div>
