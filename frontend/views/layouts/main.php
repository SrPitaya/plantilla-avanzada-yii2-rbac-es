<?php
/** 
 * Layout principal de la aplicación (frontend)
 * 
 * @var \yii\web\View $this
 * @var string $content Contenido renderizado de la vista
 */

use common\widgets\Alert;
use frontend\assets\AppAsset;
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
            'brandLabel' => 'Plantilla Avanzada Yii2 ES',
            'brandUrl' => Yii::$app->homeUrl,
            'options' => [
                'class' => 'navbar navbar-expand-md navbar-dark bg-dark fixed-top',
            ],
        ]);

        // =============================================
        // Elementos del menú que se mostrarán a la IZQUIERDA
        // =============================================
        $leftItems = [
            ['label' => 'Home', 'url' => ['/site/index']],
            ['label' => 'About', 'url' => ['/site/about']],
            ['label' => 'Contact', 'url' => ['/site/contact']],
        ];

        // =============================================
        // Elementos del menú que se mostrarán a la DERECHA
        // (autenticación/perfil) usando ms-auto de Bootstrap 5
        // =============================================
        $rightItems = [];
        if (Yii::$app->user->isGuest) {
            $rightItems[] = ['label' => 'Signup', 'url' => ['/site/signup']];
            $rightItems[] = ['label' => 'Login', 'url' => ['/site/login']];
        } else {
            $rightItems[] = ['label' => 'Perfil', 'url' => ['/perfil/view']];
            $rightItems[] = [
                'label' => 'Logout (' . Yii::$app->user->identity->username . ')',
                'url' => ['/site/logout'],
                'linkOptions' => ['data-method' => 'post'] // Important: Para el método POST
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
<?php $this->endPage() ?>