<?php

/** @var \yii\web\View $this */
/** @var string $content */

use backend\assets\AppAsset;
use common\rbac\AuthItem;
use common\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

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
    NavBar::begin([
        'brandLabel' => 'Yii2 Admin',
        'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            'class' => 'navbar navbar-expand-lg navbar-dark bg-dark fixed-top',
        ],
    ]);

    $menuItems = [
        ['label' => 'Inicio', 'url' => ['/site/index']],
    ];

    if (Yii::$app->user->can(AuthItem::PERM_MANAGE_USERS)) {
        $menuItems[] = ['label' => 'Usuarios', 'url' => ['/user/index']];
    }
    if (Yii::$app->user->can(AuthItem::PERM_MANAGE_PERFILES)) {
        $menuItems[] = ['label' => 'Perfiles', 'url' => ['/perfil/index']];
    }
    if (Yii::$app->user->can(AuthItem::PERM_ACCESS_BACKEND)) {
        $menuItems[] = ['label' => 'Tipos de Usuario', 'url' => ['/tipo-usuario/index']];
    }
    if (Yii::$app->user->can(AuthItem::PERM_ASSIGN_ROLES)) {
        $menuItems[] = ['label' => 'RBAC', 'url' => ['/rbac/index']];
    }
    $menuItems[] = [
        'label' => 'Ir al Frontend',
        'url' => Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/site/index']),
        'linkOptions' => ['target' => '_blank', 'rel' => 'noopener'],
    ];

    echo Nav::widget([
        'options' => ['class' => 'navbar-nav me-auto mb-2 mb-md-0'],
        'items' => $menuItems,
    ]);

    if (Yii::$app->user->isGuest) {
        echo Html::tag(
            'div',
            Html::a('Iniciar Sesión', ['/site/login'], ['class' => 'btn btn-link text-decoration-none text-light']),
            ['class' => 'd-flex']
        );
    } else {
        echo Html::beginForm(['/site/logout'], 'post', ['class' => 'd-flex'])
            . Html::submitButton(
                'Cerrar sesión (' . Html::encode(Yii::$app->user->identity->username) . ')',
                ['class' => 'btn btn-link logout text-decoration-none text-light text-nowrap']
            )
            . Html::endForm();
    }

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
        <p class="float-end"><?= Yii::powered() ?></p>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();
