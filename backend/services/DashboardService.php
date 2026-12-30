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
                'title' => 'Mi Perfil',
                'body' => 'Consulta y actualiza tus propios datos personales. Solo tú puedes modificar tu perfil (OwnerRule).',
                'label' => 'Ir a Mi Perfil »',
                'url' => ['/perfil/mi-perfil'],
                'visible' => true,
            ],
            [
                'title' => 'Usuarios / Trabajadores',
                'body' => 'Administra las cuentas del equipo, su estado y el rol/puesto asignado a cada trabajador.',
                'label' => 'Ir a Usuarios »',
                'url' => ['/user/index'],
                'visible' => $user->can(AuthItem::PERM_VIEW_USERS),
            ],
            [
                'title' => 'Perfiles del Equipo',
                'body' => 'Consulta y gestiona los perfiles de los integrantes de la organización y el catálogo de géneros.',
                'label' => 'Ir a Perfiles »',
                'url' => ['/perfil/index'],
                'visible' => $user->can(AuthItem::PERM_VIEW_PERFILES),
            ],
            [
                'title' => 'Roles y Permisos',
                'body' => 'Crea puestos personalizados (Cajero, Almacenista, Soporte…) y marca con casillas qué puede hacer cada rol.',
                'label' => 'Gestionar Roles »',
                'url' => ['/rbac/index'],
                'visible' => $user->can(AuthItem::PERM_MANAGE_ROLES),
            ],
            [
                'title' => 'Sitio Público',
                'body' => 'Abre la exhibición pública (frontend) usando el componente oficial urlManagerFrontend.',
                'label' => 'Abrir Sitio Público »',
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
