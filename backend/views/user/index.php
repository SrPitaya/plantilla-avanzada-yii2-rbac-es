<?php

use common\helpers\GridHelper;
use common\helpers\StatusHelper;
use common\models\User;
use common\rbac\AuthItem;
use yii\bootstrap5\Html;
use yii\grid\ActionColumn;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var backend\models\search\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Usuarios / Trabajadores';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (Yii::$app->user->can(AuthItem::PERM_CREATE_USERS)): ?>
        <p><?= Html::a('Crear Usuario', ['create'], ['class' => 'btn btn-success']) ?></p>
    <?php endif; ?>

    <?php Pjax::begin(); ?>

    <?= GridHelper::render([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            [
                'attribute' => 'username',
                'format' => 'raw',
                'value' => static fn (User $model): string => Html::a(Html::encode($model->username), ['view', 'id' => $model->id]),
            ],
            'email:email',
            [
                'attribute' => 'role',
                'label' => 'Rol / Puesto',
                'filter' => AuthItem::getDynamicRoleList(),
                'filterInputOptions' => GridHelper::selectFilterOptions(),
                'value' => static fn (User $model): string => $model->getPrimaryRoleLabel(),
            ],
            [
                'attribute' => 'status',
                'format' => 'raw',
                'filter' => User::getStatusList(),
                'filterInputOptions' => GridHelper::selectFilterOptions(),
                'value' => static fn (User $model): string => StatusHelper::userBadge((int) $model->status),
            ],
            [
                'label' => 'Perfil',
                'format' => 'raw',
                'value' => static function (User $model): string {
                    if (!$model->perfil) {
                        return Html::tag('span', 'Sin perfil', ['class' => 'text-muted']);
                    }
                    $name = Html::encode($model->perfil->getNombreCompleto());
                    return Yii::$app->user->can(AuthItem::PERM_VIEW_PERFILES)
                        ? Html::a($name, ['/perfil/view', 'id' => $model->perfil->id])
                        : $name;
                },
            ],
            'created_at:datetime',
            [
                'class' => ActionColumn::class,
                'visibleButtons' => [
                    'update' => Yii::$app->user->can(AuthItem::PERM_UPDATE_USERS),
                    'delete' => static fn (User $model): bool => Yii::$app->user->can(AuthItem::PERM_DELETE_USERS)
                        && (int) $model->id !== (int) Yii::$app->user->id,
                ],
            ],
        ],
    ]) ?>

    <?php Pjax::end(); ?>

</div>
