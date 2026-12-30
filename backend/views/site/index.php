<?php

/** @var yii\web\View $this */

use common\rbac\AuthItem;
use yii\bootstrap5\Html;

$this->title = 'Panel Interno';
$user = Yii::$app->user;
$roleLabel = $user->identity ? $user->identity->getPrimaryRoleLabel() : '';
$frontendUrl = Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/site/index']);

$cards = [
    [
        'title' => 'Mi Perfil',
        'body' => 'Consulta y actualiza tus propios datos personales. Solo tú puedes modificar tu perfil (OwnerRule).',
        'label' => 'Ir a Mi Perfil »',
        'url' => ['/perfil/mi-perfil'],
        'visible' => true,
    ],
    [
        'title' => 'Usuarios / Trabajadores',
        'body' => 'Administra las cuentas del equipo, su estado y el rol/puesto asignado a cada trabajador.',
        'label' => 'Ir a Usuarios »',
        'url' => ['/user/index'],
        'visible' => $user->can(AuthItem::PERM_VIEW_USERS),
    ],
    [
        'title' => 'Perfiles del Equipo',
        'body' => 'Consulta y gestiona los perfiles de los integrantes de la organización y el catálogo de géneros.',
        'label' => 'Ir a Perfiles »',
        'url' => ['/perfil/index'],
        'visible' => $user->can(AuthItem::PERM_VIEW_PERFILES),
    ],
    [
        'title' => 'Roles y Permisos',
        'body' => 'Crea puestos personalizados (Cajero, Almacenista, Soporte…) y marca con casillas qué puede hacer cada rol.',
        'label' => 'Gestionar Roles »',
        'url' => ['/rbac/index'],
        'visible' => $user->can(AuthItem::PERM_MANAGE_ROLES),
    ],
    [
        'title' => 'Sitio Público',
        'body' => 'Abre la exhibición pública (frontend) usando el componente oficial urlManagerFrontend.',
        'label' => 'Abrir Sitio Público »',
        'url' => $frontendUrl,
        'options' => ['target' => '_blank', 'rel' => 'noopener'],
        'visible' => true,
    ],
];
?>
<div class="site-index">
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-3 text-center">
            <h1 class="display-5 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="fs-5 fw-light">
                Bienvenido, <strong><?= Html::encode($user->identity->username) ?></strong>
                (<?= Html::encode($roleLabel) ?>). Solo verás los módulos autorizados para tu rol.
            </p>
            <p class="mb-0">
                <?= Html::a('Ver Mi Perfil', ['/perfil/mi-perfil'], ['class' => 'btn btn-primary me-2']) ?>
                <?php if ($user->can(AuthItem::PERM_MANAGE_ROLES)): ?>
                    <?= Html::a('Configurar Roles y Permisos', ['/rbac/index'], ['class' => 'btn btn-outline-primary']) ?>
                <?php endif; ?>
            </p>
        </div>
    </div>

    <div class="body-content">
        <div class="row g-4">
            <?php foreach ($cards as $card): ?>
                <?php if (!$card['visible']) { continue; } ?>
                <div class="col-lg-4">
                    <h2><?= Html::encode($card['title']) ?></h2>
                    <p><?= Html::encode($card['body']) ?></p>
                    <p>
                        <?= Html::a(
                            Html::encode($card['label']),
                            $card['url'],
                            array_merge(['class' => 'btn btn-outline-secondary'], $card['options'] ?? [])
                        ) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
