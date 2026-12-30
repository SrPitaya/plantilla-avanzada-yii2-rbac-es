<?php

namespace backend\controllers;

use backend\models\RoleForm;
use common\rbac\AuthItem;
use common\services\RbacService;
use Yii;
use yii\data\ArrayDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Controlador delgado del gestor de Roles y Permisos: orquesta vistas delegando en `RbacService`.
 */
class RbacController extends BaseAdminController
{
    private RbacService $rbacService;

    public function __construct($id, $module, ?RbacService $rbacService = null, $config = [])
    {
        $this->rbacService = $rbacService ?? new RbacService();
        parent::__construct($id, $module, $config);
    }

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
        return $this->render('index', [
            'rolesProvider' => new ArrayDataProvider([
                'allModels' => $this->rbacService->getRolesOverview(),
                'key' => 'name',
                'pagination' => false,
            ]),
        ]);
    }

    public function actionCreate()
    {
        $model = new RoleForm(null, $this->rbacService);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Rol "' . $model->label . '" creado correctamente.');
            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(string $name)
    {
        $role = $this->findRole($name);
        if (in_array($role->name, AuthItem::protectedRoles(), true)) {
            Yii::$app->session->setFlash('warning', 'El rol de Super Administrador está protegido para mantener la seguridad del sistema.');
            return $this->redirect(['index']);
        }

        $model = new RoleForm($role, $this->rbacService);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Permisos del rol "' . $model->label . '" actualizados correctamente.');
            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(string $name): Response
    {
        $role = $this->findRole($name);
        $label = AuthItem::getRoleLabel($role->name);

        try {
            $this->rbacService->deleteRole($role);
            Yii::$app->session->setFlash('success', 'Rol "' . $label . '" eliminado correctamente.');
        } catch (\DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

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
