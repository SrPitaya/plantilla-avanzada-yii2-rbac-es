<?php

namespace backend\controllers;

use backend\models\search\UserSearch;
use backend\models\UserForm;
use common\models\User;
use common\rbac\AuthItem;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Gestión CRUD de usuarios/trabajadores del backend con permisos granulares RBAC.
 */
class UserController extends BaseAdminController
{
    protected function accessRules(): array
    {
        return [
            [
                'actions' => ['index', 'view'],
                'allow' => true,
                'roles' => [AuthItem::PERM_VIEW_USERS],
            ],
            [
                'actions' => ['create'],
                'allow' => true,
                'roles' => [AuthItem::PERM_CREATE_USERS],
            ],
            [
                'actions' => ['update'],
                'allow' => true,
                'roles' => [AuthItem::PERM_UPDATE_USERS],
            ],
            [
                'actions' => ['delete'],
                'allow' => true,
                'roles' => [AuthItem::PERM_DELETE_USERS],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView(int $id): string
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $form = new UserForm();

        if ($this->request->isPost && $form->load($this->request->post()) && $form->save()) {
            Yii::$app->session->setFlash('success', 'Usuario creado correctamente.');
            return $this->redirect(['view', 'id' => $form->getUser()->id]);
        }

        return $this->render('create', [
            'model' => $form,
        ]);
    }

    public function actionUpdate(int $id)
    {
        $user = $this->findModel($id);
        $form = new UserForm($user);

        if ($this->request->isPost && $form->load($this->request->post()) && $form->save()) {
            Yii::$app->session->setFlash('success', 'Usuario actualizado correctamente.');
            return $this->redirect(['view', 'id' => $user->id]);
        }

        return $this->render('update', [
            'model' => $form,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        if ($id === (int) Yii::$app->user->id) {
            Yii::$app->session->setFlash('error', 'No puedes eliminar tu propia cuenta mientras tienes sesión iniciada.');
            return $this->redirect(['index']);
        }

        $user = $this->findModel($id);
        Yii::$app->authManager->revokeAll($user->id);
        $user->delete();

        Yii::$app->session->setFlash('success', 'Usuario eliminado correctamente.');
        return $this->redirect(['index']);
    }

    protected function findModel(int $id): User
    {
        if (($model = User::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
