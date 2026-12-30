<?php

use yii\bootstrap5\Html;

/** @var yii\web\View $this */
/** @var string $username */
/** @var string $roleLabel */
/** @var bool $canManageRoles */
/** @var array<int, array<string, mixed>> $cards */

$this->title = 'Panel Interno';
?>
<div class="site-index">
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-3 text-center">
            <h1 class="display-5 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="fs-5 fw-light">
                Bienvenido, <strong><?= Html::encode($username) ?></strong>
                (<?= Html::encode($roleLabel) ?>). Solo verás los módulos autorizados para tu rol.
            </p>
            <p class="mb-0">
                <?= Html::a('Ver Mi Perfil', ['/perfil/mi-perfil'], ['class' => 'btn btn-primary me-2']) ?>
                <?php if ($canManageRoles): ?>
                    <?= Html::a('Configurar Roles y Permisos', ['/rbac/index'], ['class' => 'btn btn-outline-primary']) ?>
                <?php endif; ?>
            </p>
        </div>
    </div>

    <div class="body-content">
        <div class="row g-4">
            <?php foreach ($cards as $card): ?>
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
