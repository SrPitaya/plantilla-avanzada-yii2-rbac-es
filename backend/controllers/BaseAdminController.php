<?php

namespace backend\controllers;

use common\rbac\AuthItem;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;

/**
 * Controlador base para el panel de administración.
 * Centraliza `AccessControl` con permisos RBAC nativos y `VerbFilter`,
 * eliminando la duplicación de `behaviors()` en cada CRUD del backend.
 */
abstract class BaseAdminController extends Controller
{
    /**
     * Reglas de acceso específicas del controlador hijo.
     * Por defecto exige el permiso RBAC `accessBackend`.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function accessRules(): array
    {
        return [
            [
                'allow' => true,
                'roles' => [AuthItem::PERM_ACCESS_BACKEND],
            ],
        ];
    }

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => $this->accessRules(),
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }
}
