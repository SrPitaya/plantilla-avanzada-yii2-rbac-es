<?php

namespace backend\widgets;

use common\rbac\AuthItem;
use Yii;
use yii\base\Widget;
use yii\bootstrap5\BootstrapPluginAsset;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;

/**
 * Sidebar responsivo nativo de Bootstrap 5 (`offcanvas-lg offcanvas-start` + `col-lg-3 col-xl-2`),
 * sin CSS personalizado. Fijo en escritorio (`>= lg`) y menú deslizable en móvil.
 * Muestra únicamente módulos operativos agrupados según los permisos RBAC del usuario.
 */
class AdminSidebar extends Widget
{
    public string $sidebarId = 'admin-sidebar';

    public function run(): string
    {
        BootstrapPluginAsset::register($this->getView());

        $bodyContent = [];
        foreach ($this->buildSections() as $section) {
            $visibleItems = array_filter(
                $section['items'],
                static fn (array $item): bool => (bool) ($item['visible'] ?? true)
            );
            if (empty($visibleItems)) {
                continue;
            }

            if (!empty($section['heading'])) {
                $bodyContent[] = Html::tag(
                    'div',
                    Html::encode($section['heading']),
                    ['class' => 'text-uppercase text-muted small fw-semibold px-3 mt-3 mb-1']
                );
            }

            $bodyContent[] = Nav::widget([
                'options' => ['class' => 'nav flex-column nav-pills gap-1'],
                'items' => array_values($visibleItems),
            ]);
        }

        $header = Html::tag(
            'div',
            Html::tag('h5', 'Navegación', ['class' => 'offcanvas-title', 'id' => $this->sidebarId . '-label'])
                . Html::button('', [
                    'type' => 'button',
                    'class' => 'btn-close',
                    'data-bs-dismiss' => 'offcanvas',
                    'data-bs-target' => '#' . $this->sidebarId,
                    'aria-label' => 'Cerrar',
                ]),
            ['class' => 'offcanvas-header d-lg-none border-bottom']
        );

        $body = Html::tag('div', implode("\n", $bodyContent), ['class' => 'offcanvas-body flex-column p-3']);

        return Html::tag(
            'aside',
            $header . $body,
            [
                'id' => $this->sidebarId,
                'class' => 'offcanvas-lg offcanvas-start col-lg-3 col-xl-2 bg-light border-end',
                'tabindex' => '-1',
                'aria-labelledby' => $this->sidebarId . '-label',
            ]
        );
    }

    /**
     * @return array<int, array{heading: string|null, items: array<int, array<string, mixed>>}>
     */
    private function buildSections(): array
    {
        $user = Yii::$app->user;

        return [
            [
                'heading' => null,
                'items' => [
                    ['label' => 'Inicio', 'url' => ['/site/index']],
                ],
            ],
            [
                'heading' => 'Equipo',
                'items' => [
                    ['label' => 'Usuarios', 'url' => ['/user/index'], 'visible' => $user->can(AuthItem::PERM_VIEW_USERS)],
                    ['label' => 'Perfiles', 'url' => ['/perfil/index'], 'visible' => $user->can(AuthItem::PERM_VIEW_PERFILES)],
                ],
            ],
            [
                'heading' => 'Seguridad',
                'items' => [
                    ['label' => 'Roles y Permisos', 'url' => ['/rbac/index'], 'visible' => $user->can(AuthItem::PERM_MANAGE_ROLES)],
                ],
            ],
        ];
    }
}
