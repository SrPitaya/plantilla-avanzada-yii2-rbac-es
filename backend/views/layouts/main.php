<?php

/** @var \yii\web\View $this */
/** @var string $content */

use backend\assets\AppAsset;
use common\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use common\models\PermisosHelpers;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header>
    <?php
    // Verificar si el usuario es administrador
    $es_admin = !Yii::$app->user->isGuest ? PermisosHelpers::requerirMinimoRol('Administrador') : false;
    
    NavBar::begin([
        'brandLabel' => 'Plantilla Avanzada Yii2 ES' . ($es_admin ? ' <i class="fa fa-cog"></i> Administrador' : ''),
        'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            'class' => 'navbar navbar-expand-md navbar-dark bg-dark fixed-top',
        ],
    ]);
    
    // =============================================
    // Elementos del menú que se mostrarán a la IZQUIERDA
    // =============================================
    $leftItems = [
        ['label' => 'Inicio', 'url' => ['/site/index']],
    ];
    
    // Agregar elementos de administración si es admin
    if ($es_admin) {
        $leftItems[] = ['label' => 'Usuarios', 'url' => ['/user/index']];
        $leftItems[] = ['label' => 'Perfiles', 'url' => ['/perfil/index']];
        $leftItems[] = ['label' => 'Roles', 'url' => ['/rol/index']];
        $leftItems[] = ['label' => 'Tipos de Usuario', 'url' => ['/tipo-usuario/index']];
        $leftItems[] = ['label' => 'Estados', 'url' => ['/estado/index']];
    }
    
    // =============================================
    // Elementos del menú que se mostrarán a la DERECHA
    // =============================================
    $rightItems = [];
    if (Yii::$app->user->isGuest) {
        $rightItems[] = ['label' => 'Login', 'url' => ['/site/login']];
    } else {
        $rightItems[] = [
            'label' => 'Logout (' . Yii::$app->user->identity->username . ')',
            'url' => ['/site/logout'],
            'linkOptions' => ['data-method' => 'post']
        ];
    }
    
    // Primer menú (izquierda)
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav'],
        'items' => $leftItems,
    ]);
    
    // Segundo menú (derecha) - ms-auto empuja a la derecha
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav ms-auto'],
        'items' => $rightItems,
    ]);
    
    NavBar::end();
    ?>
</header>

<main role="main" class="flex-shrink-0">
    <div class="container">
        <?= Breadcrumbs::widget([
            'links' => $this->params['breadcrumbs'] ?? [],
        ]) ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer class="footer mt-auto py-3 text-muted">
    <div class="container">
        <p class="float-start">&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></p>
        <p class="float-end">Powered by Yii Framework</p>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();