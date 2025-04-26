<?php

use yii\helpers\Html;
use yii\bootstrap5\Alert;
use common\models\PermisosHelpers;

/**
 * @var yii\web\View $this
 */
$this->title = 'Panel de Administración';
$es_admin = PermisosHelpers::requerirMinimoRol('Administrador');

?>
<div class="site-index">

    <!-- Hero Section -->
    <div class="jumbotron bg-dark text-white rounded-3 p-5 mb-4">
        <div class="container-fluid py-5 text-center">
            <h1 class="display-4 fw-bold">¡Bienvenido al Panel de Control!</h1>
            <p class="lead fs-4">
                Gestión completa de usuarios, roles y configuración del sistema
            </p>


            
            <?php if (!Yii::$app->user->isGuest && $es_admin): ?>
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center mt-4">
                    <?= Html::a('<i class="bi bi-people-fill me-2"></i> Administrar Usuarios', ['user/index'], [
                        'class' => 'btn btn-success btn-lg px-4 gap-3'
                    ]) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Stats Cards
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-start border-success border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Usuarios Activos</h6>
                            <h4 class="mb-0">1,234</h4>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-people-fill text-success fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card border-start border-info border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Roles Definidos</h6>
                            <h4 class="mb-0">5</h4>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="bi bi-shield-lock text-info fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card border-start border-warning border-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Perfiles Completos</h6>
                            <h4 class="mb-0">876</h4>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="bi bi-person-badge text-warning fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Features Section -->
    <div class="row g-4">
        <!-- Users Card -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-people-fill me-2"></i> Usuarios
                </div>
                <div class="card-body">
                    <p class="card-text">
                        Gestión completa de usuarios del sistema. Puede editar estados, roles y 
                        permisos desde esta sección.
                    </p>
                    <?php if (!Yii::$app->user->isGuest && $es_admin): ?>
                        <?= Html::a('Administrar Usuarios <i class="bi bi-arrow-right ms-1"></i>', 
                            ['user/index'], 
                            ['class' => 'btn btn-outline-primary stretched-link']
                        ) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Roles Card -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-shield-lock me-2"></i> Roles
                </div>
                <div class="card-body">
                    <p class="card-text">
                        Administración de roles y permisos. Defina quién es administrador y 
                        configure los niveles de acceso.
                    </p>
                    <?php if (!Yii::$app->user->isGuest && $es_admin): ?>
                        <?= Html::a('Administrar Roles <i class="bi bi-arrow-right ms-1"></i>', 
                            ['rol/index'], 
                            ['class' => 'btn btn-outline-success stretched-link']
                        ) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Profiles Card -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-info text-white">
                    <i class="bi bi-person-badge me-2"></i> Perfiles
                </div>
                <div class="card-body">
                    <p class="card-text">
                        Gestión de perfiles de usuario. Revise y edite la información adicional 
                        de los usuarios del sistema.
                    </p>
                    <?php if (!Yii::$app->user->isGuest && $es_admin): ?>
                        <?= Html::a('Administrar Perfiles <i class="bi bi-arrow-right ms-1"></i>', 
                            ['perfil/index'], 
                            ['class' => 'btn btn-outline-info stretched-link']
                        ) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- User Types Card -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <i class="bi bi-tags me-2"></i> Tipos de Usuario
                </div>
                <div class="card-body">
                    <p class="card-text">
                        Clasificación de usuarios por tipos. Configure diferentes categorías 
                        para segmentar a los usuarios.
                    </p>
                    <?php if (!Yii::$app->user->isGuest && $es_admin): ?>
                        <?= Html::a('Administrar Tipos <i class="bi bi-arrow-right ms-1"></i>', 
                            ['tipo-usuario/index'], 
                            ['class' => 'btn btn-outline-warning stretched-link']
                        ) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- States Card -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-danger text-white">
                    <i class="bi bi-list-check me-2"></i> Estados
                </div>
                <div class="card-body">
                    <p class="card-text">
                        Administre los diferentes estados del sistema (activo, inactivo, pendiente, etc.) 
                        para usuarios y otros elementos.
                    </p>
                    <?php if (!Yii::$app->user->isGuest && $es_admin): ?>
                        <?= Html::a('Administrar Estados <i class="bi bi-arrow-right ms-1"></i>', 
                            ['estado/index'], 
                            ['class' => 'btn btn-outline-danger stretched-link']
                        ) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Logs Card -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <i class="bi bi-activity me-2"></i> Frontend
                </div>
                <div class="card-body">
                    <p class="card-text">
                        Acceda al frontend de la aplicación para ver la interfaz de usuario. 
                        Aquí podrá interactuar con las funcionalidades del sistema.
                    </p>
                    <?php if (!Yii::$app->user->isGuest && $es_admin): ?>
                        <?= Html::a('Ir al Frontend <i class="bi bi-arrow-right ms-1"></i>', 
                            'http://localhost/plantilla-avanzada-yii2-rbac-es/frontend/web/index.php?r=site/index', 
                            ['class' => 'btn btn-outline-secondary stretched-link']
                        ) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Section
    <div class="row mt-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <i class="bi bi-clock-history me-2"></i> Actividad Reciente
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">Nuevo usuario registrado</h6>
                                <small class="text-muted">Hace 15 minutos</small>
                            </div>
                            <p class="mb-1">Juan Pérez se ha registrado en el sistema</p>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">Rol actualizado</h6>
                                <small class="text-muted">Hace 1 hora</small>
                            </div>
                            <p class="mb-1">El administrador actualizó los permisos del rol "Editor"</p>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">Perfil modificado</h6>
                                <small class="text-muted">Hace 2 horas</small>
                            </div>
                            <p class="mb-1">María García actualizó su información de perfil</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
</div>