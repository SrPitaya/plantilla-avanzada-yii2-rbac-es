<?php

namespace backend\widgets;

use Yii;
use yii\base\Widget;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;

/**
 * Barra superior minimalista usando solo clases nativas de Bootstrap 5 (sin CSS propio).
 * Separa la cuenta personal (`Mi Perfil`, `Ver Sitio Público`, `Cerrar sesión`)
 * en un Dropdown a la derecha, lejos de los módulos operativos.
 */
class AdminNavbar extends Widget
{
    public string $brandLabel = 'Yii2 Panel';
    public string $sidebarId = 'admin-sidebar';

    public function run(): string
    {
        $toggleButton = Html::button(
            Html::tag('span', '', ['class' => 'navbar-toggler-icon']),
            [
                'type' => 'button',
                'class' => 'navbar-toggler d-lg-none me-2',
                'data-bs-toggle' => 'offcanvas',
                'data-bs-target' => '#' . $this->sidebarId,
                'aria-controls' => $this->sidebarId,
                'aria-label' => 'Abrir menú de navegación',
            ]
        );

        $brand = Html::a(Html::encode($this->brandLabel), Yii::$app->homeUrl, ['class' => 'navbar-brand mb-0 me-auto']);

        $accountNav = Nav::widget([
            'options' => ['class' => 'navbar-nav ms-auto'],
            'items' => $this->buildAccountItems(Yii::$app->user->isGuest),
        ]);

        return Html::tag(
            'nav',
            Html::tag('div', $toggleButton . $brand . $accountNav, ['class' => 'container-fluid']),
            ['class' => 'navbar navbar-expand navbar-light bg-light border-bottom sticky-top']
        );
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildAccountItems(bool $isGuest): array
    {
        if ($isGuest) {
            return [
                ['label' => 'Iniciar Sesión', 'url' => ['/site/login']],
            ];
        }

        $username = (string) Yii::$app->user->identity->username;
        $frontendUrl = Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/site/index']);

        return [
            [
                'label' => $username,
                'dropdownOptions' => ['class' => 'dropdown-menu dropdown-menu-end'],
                'items' => [
                    ['label' => 'Mi Perfil', 'url' => ['/perfil/mi-perfil']],
                    '-',
                    [
                        'label' => 'Ver Sitio Público',
                        'url' => $frontendUrl,
                        'linkOptions' => ['target' => '_blank', 'rel' => 'noopener'],
                    ],
                    '-',
                    [
                        'label' => 'Cerrar sesión',
                        'url' => ['/site/logout'],
                        'linkOptions' => ['data-method' => 'post', 'class' => 'dropdown-item text-danger'],
                    ],
                ],
            ],
        ];
    }
}
