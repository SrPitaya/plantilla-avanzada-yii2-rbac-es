<?php

use common\rbac\AuthItem;
use yii\bootstrap5\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Perfil $model */

$this->title = 'Mi Perfil';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="perfil-mi-perfil">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (Yii::$app->user->can(AuthItem::PERM_MANAGE_OWN_PERFIL, ['model' => $model])): ?>
            <?= Html::a('Editar Mi Perfil', ['editar-mi-perfil'], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'user.username:text:Usuario',
            'user.primaryRoleLabel:text:Rol',
            'nombre',
            'apellido',
            'fecha_nacimiento:date',
            'generoNombre:text:Género',
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>

</div>
