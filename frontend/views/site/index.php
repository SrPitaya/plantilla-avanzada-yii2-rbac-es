<?php

/** @var yii\web\View $this */

use yii\bootstrap5\Html;

$this->title = Yii::$app->name;
?>
<div class="site-index">
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5 text-center">
            <h1 class="display-4 fw-bold"><?= Html::encode($this->title) ?></h1>
            <p class="fs-5 fw-light">
                Sitio público / exhibición listo para tu landing, catálogo o portal de clientes.
                Toda la operación interna del negocio vive en el panel protegido con RBAC por checkboxes.
            </p>
            <p class="mb-0">
                <?= Html::a(
                    'Acceso a Trabajadores (Panel Interno)',
                    Yii::$app->urlManagerBackend->createAbsoluteUrl(['/site/login']),
                    ['class' => 'btn btn-lg btn-primary me-2']
                ) ?>
                <?= Html::a('Contacto', ['/site/contact'], ['class' => 'btn btn-lg btn-outline-secondary']) ?>
            </p>
        </div>
    </div>

    <div class="body-content">
        <div class="row g-4">
            <div class="col-lg-4">
                <h2>Frontend Público</h2>
                <p>Espacio libre para mostrar tu catálogo, servicios, sucursales o landing sin obligar registros ni perfiles innecesarios.</p>
                <p><?= Html::a('Acerca de &raquo;', ['/site/about'], ['class' => 'btn btn-outline-secondary']) ?></p>
            </div>
            <div class="col-lg-4">
                <h2>Backend Operativo</h2>
                <p>Un solo lugar para todo tu equipo (Dueño, Gerente, Cajero, Almacenista…), donde cada trabajador ve únicamente sus módulos y su propio perfil.</p>
                <p>
                    <?= Html::a(
                        'Ir al Panel Interno &raquo;',
                        Yii::$app->urlManagerBackend->createAbsoluteUrl(['/site/index']),
                        ['class' => 'btn btn-outline-secondary']
                    ) ?>
                </p>
            </div>
            <div class="col-lg-4">
                <h2>RBAC Universal con Checkboxes</h2>
                <p>Basado en <code>yii\rbac\DbManager</code> nativo con interfaz amigable para crear puestos y asignar permisos en español sin tocar código.</p>
                <p><?= Html::a(
                    'Guía RBAC Yii2 &raquo;',
                    'https://www.yiiframework.com/doc/guide/2.0/es/security-authorization',
                    ['class' => 'btn btn-outline-secondary', 'target' => '_blank', 'rel' => 'noopener']
                ) ?></p>
            </div>
        </div>
    </div>
</div>
