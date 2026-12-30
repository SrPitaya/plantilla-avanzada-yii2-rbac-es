<?php

namespace backend\widgets;

use common\rbac\AuthItem;
use Yii;
use yii\base\Widget;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

/**
 * Widget nativo de navegación del panel administrativo.
 * Separa la lógica de menú y permisos RBAC fuera del layout HTML `backend/views/layouts/main.php`.
 */
class AdminNavbar extends Widget
{
    public string $brandLabel = 'Yii2 Panel';

    public function run(): string
    {
        ob_start();

        NavBar::begin([
            'brandLabel' => $this->brandLabel,
            'brandUrl' => Yii::$app->homeUrl,
            'options' => [
                'class' => 'navbar navbar-expand-lg navbar-dark bg-dark fixed-top',
            ],
        ]);

        echo Nav::widget([
            'options' => ['class' => 'navbar-nav me-auto mb-2 mb-lg-0'],
            'items' => $this->buildMenuItems(),
        ]);

        echo $this->renderSessionControl();

        NavBar::end();

        return (string) ob_get_clean();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildMenuItems(): array
    {
        $user = Yii::$app->user;

        return [
            ['label' => 'Inicio', 'url' => ['/site/index']],
            ['label' => 'Usuarios', 'url' => ['/user/index'], 'visible' => $user->can(AuthItem::PERM_VIEW_USERS)],
            ['label' => 'Perfiles', 'url' => ['/perfil/index'], 'visible' => $user->can(AuthItem::PERM_VIEW_PERFILES)],
            ['label' => 'Roles y Permisos', 'url' => ['/rbac/index'], 'visible' => $user->can(AuthItem::PERM_MANAGE_ROLES)],
            ['label' => 'Mi Perfil', 'url' => ['/perfil/mi-perfil'], 'visible' => !$user->isGuest],
            [
                'label' => 'Sitio Público',
                'url' => Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/site/index']),
                'linkOptions' => ['target' => '_blank', 'rel' => 'noopener'],
            ],
        ];
    }

    private function renderSessionControl(): string
    {
        $user = Yii::$app->user;

        if ($user->isGuest) {
            return Html::tag(
                'div',
                Html::a('Iniciar Sesión', ['/site/login'], ['class' => 'btn btn-link text-decoration-none text-light text-nowrap']),
                ['class' => 'd-flex']
            );
        }

        return Html::beginForm(['/site/logout'], 'post', ['class' => 'd-flex'])
            . Html::submitButton(
                'Cerrar sesión (' . Html::encode($user->identity->username) . ')',
                ['class' => 'btn btn-link logout text-decoration-none text-light text-nowrap']
            )
            . Html::endForm();
    }
}
