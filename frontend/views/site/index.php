<?php

/** @var yii\web\View $this */

use common\rbac\AuthItem;
use yii\bootstrap5\Html;

$this->title = Yii::$app->name;
?>
<div class="site-index">
    <div class="p-5 mb-4 bg-transparent rounded-3">
        <div class="container-fluid py-5 text-center">
            <h1 class="display-4"><?= Html::encode($this->title) ?></h1>
            <p class="fs-5 fw-light">
                Plantilla Avanzada de Yii 2 con RBAC nativo (<code>DbManager</code>), Bootstrap 5 y arquitectura limpia.
            </p>
            <p>
                <?php if (Yii::$app->user->isGuest): ?>
                    <?= Html::a('Registrarse', ['/site/signup'], ['class' => 'btn btn-lg btn-success me-2']) ?>
                    <?= Html::a('Iniciar Sesión', ['/site/login'], ['class' => 'btn btn-lg btn-outline-primary']) ?>
                <?php else: ?>
                    <?= Html::a('Ver Mi Perfil', ['/perfil/view'], ['class' => 'btn btn-lg btn-primary me-2']) ?>
                    <?php if (Yii::$app->user->can(AuthItem::PERM_ACCESS_BACKEND)): ?>
                        <?= Html::a(
                            'Ir al Panel de Administración',
                            Yii::$app->urlManagerBackend->createAbsoluteUrl(['/site/index']),
                            ['class' => 'btn btn-lg btn-success', 'target' => '_blank', 'rel' => 'noopener']
                        ) ?>
                    <?php endif; ?>
                <?php endif; ?>
            </p>
        </div>
    </div>

    <div class="body-content">
        <div class="row">
            <div class="col-lg-4">
                <h2>RBAC Nativo</h2>
                <p>Roles, permisos y reglas (<code>OwnerRule</code>, <code>PaidUserRule</code>) gestionados mediante <code>yii\rbac\DbManager</code> con caché.</p>
                <p><a class="btn btn-outline-secondary" href="https://www.yiiframework.com/doc/guide/2.0/es/security-authorization" target="_blank" rel="noopener">Guía RBAC Yii2 &raquo;</a></p>
            </div>
            <div class="col-lg-4">
                <h2>Bootstrap 5 Nativo</h2>
                <p>Formularios, navegación, alertas y paginación construidos con los widgets oficiales de <code>yiisoft/yii2-bootstrap5</code> y <code>Pjax</code>.</p>
                <p><a class="btn btn-outline-secondary" href="https://www.yiiframework.com/extension/yiisoft/yii2-bootstrap5" target="_blank" rel="noopener">Docs Bootstrap 5 &raquo;</a></p>
            </div>
            <div class="col-lg-4">
                <h2>Arquitectura Limpia</h2>
                <p>Separación estricta entre <code>common</code>, <code>frontend</code>, <code>backend</code> y <code>console</code>, con comandos CLI y pruebas automatizadas.</p>
                <p><a class="btn btn-outline-secondary" href="https://www.yiiframework.com/doc/guide/2.0/es" target="_blank" rel="noopener">Documentación Yii2 &raquo;</a></p>
            </div>
        </div>
    </div>
</div>
