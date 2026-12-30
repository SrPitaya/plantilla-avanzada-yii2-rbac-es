<?php

namespace backend\services;

use common\rbac\AuthItem;
use Yii;
use yii\web\User as WebUser;

/**
 * Construye los accesos directos autorizados del dashboard interno (`backend/views/site/index`).
 */
class DashboardService
{
    /**
     * Devuelve solo las tarjetas visibles según los permisos RBAC del usuario autenticado.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getVisibleCards(?WebUser $user = null): array
    {
        $user ??= Yii::$app->user;
        $frontendUrl = Yii::$app->urlManagerFrontend->createAbsoluteUrl(['/site/index']);

        $allCards = [
            [
                'title' => 'Mi perfil',
                'body' => 'Consulta y edita tus datos personales. Solo tú puedes modificar tu perfil.',
                'label' => 'Ir a mi perfil',
                'url' => ['/perfil/mi-perfil'],
                'visible' => true,
            ],
            [
                'title' => 'Usuarios',
                'body' => 'Crea, edita y administra las cuentas del equipo y sus roles.',
                'label' => 'Ir a usuarios',
                'url' => ['/user/index'],
                'visible' => $user->can(AuthItem::PERM_VIEW_USERS),
            ],
            [
                'title' => 'Perfiles',
                'body' => 'Consulta y edita los perfiles del equipo y el catálogo de géneros.',
                'label' => 'Ir a perfiles',
                'url' => ['/perfil/index'],
                'visible' => $user->can(AuthItem::PERM_VIEW_PERFILES),
            ],
            [
                'title' => 'Roles y permisos',
                'body' => 'Crea roles personalizados y define sus permisos con casillas.',
                'label' => 'Gestionar roles',
                'url' => ['/rbac/index'],
                'visible' => $user->can(AuthItem::PERM_MANAGE_ROLES),
            ],
            [
                'title' => 'Sitio público',
                'body' => 'Abre el sitio público en una pestaña nueva.',
                'label' => 'Abrir sitio público',
                'url' => $frontendUrl,
                'options' => ['target' => '_blank', 'rel' => 'noopener'],
                'visible' => true,
            ],
        ];

        return array_values(array_filter(
            $allCards,
            static fn (array $card): bool => (bool) $card['visible']
        ));
    }
}
