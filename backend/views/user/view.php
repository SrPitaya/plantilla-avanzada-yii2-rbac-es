<?php

use common\rbac\AuthItem;
use yii\bootstrap5\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\User $model */

$this->title = $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Usuarios / Trabajadores', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can(AuthItem::PERM_UPDATE_USERS)): ?>
            <?= Html::a('Actualizar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
        <?php if (Yii::$app->user->can(AuthItem::PERM_DELETE_USERS) && (int) $model->id !== (int) Yii::$app->user->id): ?>
            <?= Html::a('Eliminar', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => '¿Estás seguro de eliminar este usuario?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'username',
            'email:email',
            [
                'label' => 'Rol / Puesto',
                'value' => $model->getPrimaryRoleLabel(),
            ],
            [
                'attribute' => 'status',
                'value' => $model->getStatusLabel(),
            ],
            [
                'label' => 'Perfil',
                'format' => 'raw',
                'value' => $model->perfil
                    ? (Yii::$app->user->can(AuthItem::PERM_VIEW_PERFILES)
                        ? Html::a(Html::encode($model->perfil->getNombreCompleto()), ['/perfil/view', 'id' => $model->perfil->id])
                        : Html::encode($model->perfil->getNombreCompleto()))
                    : null,
            ],
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>

</div>
