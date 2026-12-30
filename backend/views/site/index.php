<?php

/** @var yii\web\View $this */

use common\rbac\AuthItem;
use yii\bootstrap5\Html;

$this->title = 'Panel de Administración';
?>
<div class="site-index">
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-4 text-center">
            <h1 class="display-5 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="fs-5 fw-light">
                Administración de usuarios, perfiles, tipos de usuario y control de acceso basado en roles (RBAC nativo de Yii 2).
            </p>
            <?php if (Yii::$app->user->can(AuthItem::PERM_MANAGE_USERS)): ?>
                <?= Html::a('Administrar Usuarios', ['/user/index'], ['class' => 'btn btn-primary btn-lg']) ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="body-content">
        <div class="row g-4">
            <?php if (Yii::$app->user->can(AuthItem::PERM_MANAGE_USERS)): ?>
                <div class="col-lg-4">
                    <h2>Usuarios</h2>
                    <p>Gestiona cuentas, estados nativos, tipos de membresía y asignación de roles RBAC.</p>
                    <p><?= Html::a('Ir a Usuarios &raquo;', ['/user/index'], ['class' => 'btn btn-outline-secondary']) ?></p>
                </div>
            <?php endif; ?>

            <?php if (Yii::$app->user->can(AuthItem::PERM_MANAGE_PERFILES)): ?>
                <div class="col-lg-4">
                    <h2>Perfiles</h2>
                    <p>Consulta y administra los perfiles asociados a cada usuario registrado en el sistema.</p>
                    <p><?= Html::a('Ir a Perfiles &raquo;', ['/perfil/index'], ['class' => 'btn btn-outline-secondary']) ?></p>
                </div>
            <?php endif; ?>

            <?php if (Yii::$app->user->can(AuthItem::PERM_ASSIGN_ROLES)): ?>
                <div class="col-lg-4">
                    <h2>RBAC (Roles y Permisos)</h2>
                    <p>Audita la jerarquía de roles, permisos y reglas activas en <code>yii\rbac\DbManager</code>.</p>
                    <p><?= Html::a('Ver RBAC &raquo;', ['/rbac/index'], ['class' => 'btn btn-outline-secondary']) ?></p>
                </div>
            <?php endif; ?>

            <div class="col-lg-4">
                <h2>Tipos de Usuario</h2>
                <p>Administra los planes o categorías de membresía (Gratuito, Pago, etc.).</p>
                <p><?= Html::a('Ir a Tipos de Usuario &raquo;', ['/tipo-usuario/index'], ['class' => 'btn btn-outline-secondary']) ?></p>
            </div>

            <div class="col-lg-4">
                <h2>Frontend</h2>
                <p>Accede a la aplicación pública usando el componente oficial <code>urlManagerFrontend</code>.</p>
                <p>
                    <?= Html::a(
                        'Abrir Frontend &raquo;',
                        Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/site/index']),
                        ['class' => 'btn btn-outline-secondary', 'target' => '_blank', 'rel' => 'noopener']
                    ) ?>
                </p>
            </div>
        </div>
    </div>
</div>
