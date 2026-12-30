<?php

namespace backend\controllers;

use backend\models\RoleForm;
use common\rbac\AuthItem;
use Yii;
use yii\data\ArrayDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Gestor visual y amigable de Roles y Permisos sobre `yii\rbac\DbManager`.
 * Permite crear, editar permisos por checkboxes y eliminar roles sin tocar código PHP.
 */
class RbacController extends BaseAdminController
{
    protected function accessRules(): array
    {
        return [
            [
                'actions' => ['index', 'create', 'update', 'delete'],
                'allow' => true,
                'roles' => [AuthItem::PERM_MANAGE_ROLES],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $auth = Yii::$app->authManager;
        $assignableLabels = AuthItem::assignablePermissions();
        $orderedNames = array_keys(AuthItem::getDynamicRoleList());

        $rolesData = [];
        foreach ($orderedNames as $roleName) {
            $role = $auth->getRole($roleName);
            if ($role === null) {
                continue;
            }
            $rolePerms = array_keys($auth->getPermissionsByRole($role->name));
            $humanPerms = [];
            foreach ($rolePerms as $pName) {
                if (isset($assignableLabels[$pName])) {
                    $humanPerms[] = $assignableLabels[$pName];
                }
            }

            $rolesData[] = [
                'name' => $role->name,
                'label' => AuthItem::getRoleLabel($role->name),
                'description' => $role->description,
                'permissions' => $humanPerms,
                'permissionsCount' => count($humanPerms),
                'usersCount' => count($auth->getUserIdsByRole($role->name)),
                'isProtected' => in_array($role->name, AuthItem::protectedRoles(), true),
            ];
        }

        return $this->render('index', [
            'rolesProvider' => new ArrayDataProvider([
                'allModels' => $rolesData,
                'key' => 'name',
                'pagination' => false,
            ]),
        ]);
    }

    public function actionCreate()
    {
        $model = new RoleForm();

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Rol "' . $model->label . '" creado correctamente.');
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate(string $name)
    {
        $role = $this->findRole($name);
        if (in_array($role->name, AuthItem::protectedRoles(), true)) {
            Yii::$app->session->setFlash('warning', 'El rol de Super Administrador está protegido para mantener la seguridad del sistema.');
            return $this->redirect(['index']);
        }

        $model = new RoleForm($role);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Permisos del rol "' . $model->label . '" actualizados correctamente.');
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete(string $name): Response
    {
        $role = $this->findRole($name);
        if (in_array($role->name, AuthItem::protectedRoles(), true)) {
            Yii::$app->session->setFlash('error', 'No se puede eliminar un rol base protegido.');
            return $this->redirect(['index']);
        }

        $auth = Yii::$app->authManager;
        $assignedUsers = $auth->getUserIdsByRole($role->name);
        if (!empty($assignedUsers)) {
            Yii::$app->session->setFlash(
                'error',
                'No se puede eliminar este rol porque tiene ' . count($assignedUsers) . ' usuario(s) asignado(s). Reasigna esos usuarios primero.'
            );
            return $this->redirect(['index']);
        }

        $label = AuthItem::getRoleLabel($role->name);
        $auth->remove($role);
        Yii::$app->session->setFlash('success', 'Rol "' . $label . '" eliminado correctamente.');

        return $this->redirect(['index']);
    }

    protected function findRole(string $name)
    {
        $role = Yii::$app->authManager->getRole($name);
        if ($role === null) {
            throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
        }

        return $role;
    }
}
