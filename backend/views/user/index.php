<?php

use common\models\User;
use common\rbac\AuthItem;
use yii\bootstrap5\Html;
use yii\bootstrap5\LinkPager;
use yii\grid\ActionColumn;
use yii\grid\GridView;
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
        <p>
            <?= Html::a('Crear Usuario', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'pager' => ['class' => LinkPager::class],
        'tableOptions' => ['class' => 'table table-striped table-bordered table-hover'],
        'columns' => [
            'id',
            [
                'attribute' => 'username',
                'format' => 'raw',
                'value' => static fn (User $model) => Html::a(Html::encode($model->username), ['view', 'id' => $model->id]),
            ],
            'email:email',
            [
                'attribute' => 'role',
                'label' => 'Rol / Puesto',
                'filter' => AuthItem::getDynamicRoleList(),
                'filterInputOptions' => ['class' => 'form-select', 'prompt' => 'Todos'],
                'value' => static fn (User $model) => $model->getPrimaryRoleLabel(),
            ],
            [
                'attribute' => 'status',
                'filter' => User::getStatusList(),
                'filterInputOptions' => ['class' => 'form-select', 'prompt' => 'Todos'],
                'value' => static fn (User $model) => $model->getStatusLabel(),
            ],
            [
                'label' => 'Perfil',
                'format' => 'raw',
                'value' => static function (User $model): string {
                    if (!$model->perfil) {
                        return Html::tag('span', 'Sin perfil', ['class' => 'text-muted']);
                    }
                    if (Yii::$app->user->can(AuthItem::PERM_VIEW_PERFILES)) {
                        return Html::a(Html::encode($model->perfil->getNombreCompleto()), ['/perfil/view', 'id' => $model->perfil->id]);
                    }
                    return Html::encode($model->perfil->getNombreCompleto());
                },
            ],
            'created_at:datetime',
            [
                'class' => ActionColumn::class,
                'visibleButtons' => [
                    'update' => static fn () => Yii::$app->user->can(AuthItem::PERM_UPDATE_USERS),
                    'delete' => static fn (User $model) => Yii::$app->user->can(AuthItem::PERM_DELETE_USERS)
                        && (int) $model->id !== (int) Yii::$app->user->id,
                ],
            ],
        ],
    ]); ?>

    <?php Pjax::end(); ?>

</div>
