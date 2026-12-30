<?php

use common\rbac\AuthItem;
use yii\bootstrap5\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Perfil $model */

$this->title = $model->user ? $model->user->username : $model->getNombreCompleto();
$this->params['breadcrumbs'][] = ['label' => 'Perfiles del Equipo', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$user = Yii::$app->user;
$canViewUsers = $user->can(AuthItem::PERM_VIEW_USERS);
?>
<div class="perfil-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if ($user->can(AuthItem::PERM_MANAGE_PERFILES)): ?>
            <?= Html::a('Actualizar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Eliminar', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => '¿Eliminar el perfil de "' . ($model->user ? $model->user->username : $model->getNombreCompleto()) . '"? Esta acción no se puede deshacer.',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'attribute' => 'user',
                'label' => 'Usuario',
                'format' => ['userLink', $canViewUsers],
            ],
            'nombre',
            'apellido',
            'fecha_nacimiento:date',
            'generoNombre:text:Género',
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>

</div>
