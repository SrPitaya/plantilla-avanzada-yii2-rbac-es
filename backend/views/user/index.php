<?php

use common\models\User;
use common\rbac\AuthItem;
use yii\bootstrap5\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var backend\models\search\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Usuarios / Trabajadores';
$this->params['breadcrumbs'][] = $this->title;

$user = Yii::$app->user;
$canViewPerfiles = $user->can(AuthItem::PERM_VIEW_PERFILES);
$canDeleteUsers = $user->can(AuthItem::PERM_DELETE_USERS);
$currentUserId = (int) $user->id;
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($user->can(AuthItem::PERM_CREATE_USERS)): ?>
        <p><?= Html::a('Crear Usuario', ['create'], ['class' => 'btn btn-success']) ?></p>
    <?php endif; ?>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            [
                'attribute' => 'username',
                'format' => ['userLink', true],
                'value' => static fn (User $model): User => $model,
            ],
            'email:email',
            [
                'attribute' => 'role',
                'label' => 'Rol / Puesto',
                'filter' => AuthItem::getDynamicRoleList(),
                'value' => 'primaryRoleLabel',
            ],
            [
                'attribute' => 'status',
                'format' => 'userStatus',
                'filter' => User::getStatusList(),
            ],
            [
                'attribute' => 'perfil',
                'label' => 'Perfil',
                'format' => ['perfilLink', $canViewPerfiles],
            ],
            'created_at:datetime',
            [
                'class' => ActionColumn::class,
                'visibleButtons' => [
                    'update' => $user->can(AuthItem::PERM_UPDATE_USERS),
                    'delete' => static fn (User $model): bool => $canDeleteUsers && (int) $model->id !== $currentUserId,
                ],
            ],
        ],
    ]) ?>

    <?php Pjax::end(); ?>

</div>
