<?php

/** @var yii\web\View $this */

use common\rbac\AuthItem;
use yii\bootstrap5\Html;

$this->title = 'Panel Interno';
$roleLabel = Yii::$app->user->identity ? Yii::$app->user->identity->getPrimaryRoleLabel() : '';
?>
<div class="site-index">
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-3 text-center">
            <h1 class="display-5 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="fs-5 fw-light">
                Bienvenido, <strong><?= Html::encode(Yii::$app->user->identity->username) ?></strong>
                (<?= Html::encode($roleLabel) ?>). Solo verás los módulos autorizados para tu rol.
            </p>
            <p class="mb-0">
                <?= Html::a('Ver Mi Perfil', ['/perfil/mi-perfil'], ['class' => 'btn btn-primary me-2']) ?>
                <?php if (Yii::$app->user->can(AuthItem::PERM_MANAGE_ROLES)): ?>
                    <?= Html::a('Configurar Roles y Permisos', ['/rbac/index'], ['class' => 'btn btn-outline-primary']) ?>
                <?php endif; ?>
            </p>
        </div>
    </div>

    <div class="body-content">
        <div class="row g-4">
            <div class="col-lg-4">
                <h2>Mi Perfil</h2>
                <p>Consulta y actualiza tus propios datos personales. Solo tú puedes modificar tu perfil (<code>OwnerRule</code>).</p>
                <p><?= Html::a('Ir a Mi Perfil &raquo;', ['/perfil/mi-perfil'], ['class' => 'btn btn-outline-secondary']) ?></p>
            </div>

            <?php if (Yii::$app->user->can(AuthItem::PERM_VIEW_USERS)): ?>
                <div class="col-lg-4">
                    <h2>Usuarios / Trabajadores</h2>
                    <p>Administra las cuentas del equipo, su estado y el rol/puesto asignado a cada trabajador.</p>
                    <p><?= Html::a('Ir a Usuarios &raquo;', ['/user/index'], ['class' => 'btn btn-outline-secondary']) ?></p>
                </div>
            <?php endif; ?>

            <?php if (Yii::$app->user->can(AuthItem::PERM_VIEW_PERFILES)): ?>
                <div class="col-lg-4">
                    <h2>Perfiles del Equipo</h2>
                    <p>Consulta y gestiona los perfiles de los integrantes de la organización y el catálogo de géneros.</p>
                    <p><?= Html::a('Ir a Perfiles &raquo;', ['/perfil/index'], ['class' => 'btn btn-outline-secondary']) ?></p>
                </div>
            <?php endif; ?>

            <?php if (Yii::$app->user->can(AuthItem::PERM_MANAGE_ROLES)): ?>
                <div class="col-lg-4">
                    <h2>Roles y Permisos</h2>
                    <p>Crea puestos personalizados (Cajero, Almacenista, Soporte…) y marca con casillas qué puede hacer cada rol.</p>
                    <p><?= Html::a('Gestionar Roles &raquo;', ['/rbac/index'], ['class' => 'btn btn-outline-secondary']) ?></p>
                </div>
            <?php endif; ?>

            <div class="col-lg-4">
                <h2>Sitio Público</h2>
                <p>Abre la exhibición pública (<code>frontend</code>) usando el componente oficial <code>urlManagerFrontend</code>.</p>
                <p>
                    <?= Html::a(
                        'Abrir Sitio Público &raquo;',
                        Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/site/index']),
                        ['class' => 'btn btn-outline-secondary', 'target' => '_blank', 'rel' => 'noopener']
                    ) ?>
                </p>
            </div>
        </div>
    </div>
</div>
