<?php

use common\rbac\AuthItem;
use yii\bootstrap5\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\User $model */

$this->title = $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Usuarios / Trabajadores', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$user = Yii::$app->user;
$canViewPerfiles = $user->can(AuthItem::PERM_VIEW_PERFILES);
?>
<div class="user-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if ($user->can(AuthItem::PERM_UPDATE_USERS)): ?>
            <?= Html::a('Actualizar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
        <?php if ($user->can(AuthItem::PERM_DELETE_USERS) && (int) $model->id !== (int) $user->id): ?>
            <?= Html::a('Eliminar', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => '¿Eliminar a "' . $model->username . '"? Perderá acceso al panel. Esta acción no se puede deshacer.',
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
            'primaryRoleLabel:text:Rol / Puesto',
            'status:userStatus',
            [
                'attribute' => 'perfil',
                'label' => 'Perfil',
                'format' => ['perfilLink', $canViewPerfiles],
            ],
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>

</div>
