<?php

use common\helpers\GridHelper;
use common\models\Genero;
use common\models\Perfil;
use common\rbac\AuthItem;
use yii\bootstrap5\Html;
use yii\grid\ActionColumn;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var backend\models\search\PerfilSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var bool $hayUsuariosDisponibles */

$this->title = 'Perfiles del Equipo';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="perfil-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <?php if (Yii::$app->user->can(AuthItem::PERM_MANAGE_PERFILES)): ?>
            <?php if ($hayUsuariosDisponibles): ?>
                <?= Html::a('Crear Perfil', ['create'], ['class' => 'btn btn-success']) ?>
            <?php else: ?>
                <span class="badge bg-light text-muted border py-2 px-3">Todos los usuarios ya tienen perfil</span>
            <?php endif; ?>
        <?php endif; ?>
        <?php if (Yii::$app->user->can(AuthItem::PERM_MANAGE_GENEROS)): ?>
            <?= Html::a('Catálogo de Géneros', ['/genero/index'], ['class' => 'btn btn-outline-secondary']) ?>
        <?php endif; ?>
    </div>

    <?php Pjax::begin(); ?>

    <?= GridHelper::render([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            'id',
            [
                'attribute' => 'username',
                'label' => 'Usuario',
                'format' => 'raw',
                'value' => static fn (Perfil $model): ?string => $model->user
                    ? Html::a(Html::encode($model->user->username), ['/user/view', 'id' => $model->user_id])
                    : null,
            ],
            'nombre',
            'apellido',
            'fecha_nacimiento:date',
            [
                'attribute' => 'genero_id',
                'filter' => Genero::getLista(),
                'filterInputOptions' => GridHelper::selectFilterOptions(),
                'value' => static fn (Perfil $model): string => $model->getGeneroNombre(),
            ],
            [
                'class' => ActionColumn::class,
                'visibleButtons' => [
                    'update' => Yii::$app->user->can(AuthItem::PERM_MANAGE_PERFILES),
                    'delete' => Yii::$app->user->can(AuthItem::PERM_MANAGE_PERFILES),
                ],
            ],
        ],
    ]) ?>

    <?php Pjax::end(); ?>

</div>
