<?php

use common\models\Genero;
use common\rbac\AuthItem;
use yii\bootstrap5\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var backend\models\search\PerfilSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var bool $hayUsuariosDisponibles */

$this->title = 'Perfiles del Equipo';
$this->params['breadcrumbs'][] = $this->title;

$user = Yii::$app->user;
$canViewUsers = $user->can(AuthItem::PERM_VIEW_USERS);
$canManagePerfiles = $user->can(AuthItem::PERM_MANAGE_PERFILES);
?>
<div class="perfil-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <?php if ($canManagePerfiles): ?>
            <?php if ($hayUsuariosDisponibles): ?>
                <?= Html::a('Crear Perfil', ['create'], ['class' => 'btn btn-success']) ?>
            <?php else: ?>
                <span class="badge bg-light text-muted border py-2 px-3">Todos los usuarios ya tienen perfil</span>
            <?php endif; ?>
        <?php endif; ?>
        <?php if ($user->can(AuthItem::PERM_MANAGE_GENEROS)): ?>
            <?= Html::a('Catálogo de Géneros', ['/genero/index'], ['class' => 'btn btn-outline-secondary']) ?>
        <?php endif; ?>
    </div>

    <?php Pjax::begin(); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            [
                'attribute' => 'username',
                'label' => 'Usuario',
                'value' => 'user',
                'format' => ['userLink', $canViewUsers],
            ],
            'nombre',
            'apellido',
            'fecha_nacimiento:date',
            [
                'attribute' => 'genero_id',
                'filter' => Genero::getLista(),
                'value' => 'generoNombre',
            ],
            [
                'class' => ActionColumn::class,
                'visibleButtons' => [
                    'update' => $canManagePerfiles,
                    'delete' => $canManagePerfiles,
                ],
            ],
        ],
    ]) ?>

    <?php Pjax::end(); ?>

</div>
