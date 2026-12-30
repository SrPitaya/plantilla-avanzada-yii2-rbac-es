<?php

namespace backend\controllers;

use common\rbac\AuthItem;
use Yii;
use yii\data\ArrayDataProvider;

/**
 * Vista de auditoría de roles, permisos y reglas del RBAC nativo (`yii\rbac\DbManager`).
 * Reemplaza al antiguo `RolController` sin permitir que ediciones manuales rompan la seguridad.
 */
class RbacController extends BaseAdminController
{
    protected function accessRules(): array
    {
        return [
            [
                'actions' => ['index'],
                'allow' => true,
                'roles' => [AuthItem::PERM_ASSIGN_ROLES],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $auth = Yii::$app->authManager;

        $rolesData = [];
        foreach ($auth->getRoles() as $role) {
            $children = array_keys($auth->getChildren($role->name));
            $rolesData[] = [
                'name' => $role->name,
                'description' => $role->description,
                'children' => implode(', ', $children),
                'usersCount' => count($auth->getUserIdsByRole($role->name)),
            ];
        }

        $permissionsData = [];
        foreach ($auth->getPermissions() as $perm) {
            $permissionsData[] = [
                'name' => $perm->name,
                'description' => $perm->description,
                'ruleName' => $perm->ruleName,
            ];
        }

        $rulesData = [];
        foreach ($auth->getRules() as $rule) {
            $rulesData[] = [
                'name' => $rule->name,
                'class' => get_class($rule),
            ];
        }

        return $this->render('index', [
            'rolesProvider' => new ArrayDataProvider(['allModels' => $rolesData, 'pagination' => false]),
            'permissionsProvider' => new ArrayDataProvider(['allModels' => $permissionsData, 'pagination' => false]),
            'rulesProvider' => new ArrayDataProvider(['allModels' => $rulesData, 'pagination' => false]),
        ]);
    }
}
