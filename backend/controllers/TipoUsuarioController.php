<?php

namespace backend\controllers;

use backend\models\search\TipoUsuarioSearch;
use common\models\TipoUsuario;
use common\rbac\AuthItem;
use Yii;
use yii\db\IntegrityException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Gestión CRUD del catálogo `TipoUsuario`.
 */
class TipoUsuarioController extends BaseAdminController
{
    protected function accessRules(): array
    {
        return [
            [
                'actions' => ['index', 'view'],
                'allow' => true,
                'roles' => [AuthItem::PERM_ACCESS_BACKEND],
            ],
            [
                'actions' => ['create', 'update', 'delete'],
                'allow' => true,
                'roles' => [AuthItem::PERM_MANAGE_CATALOGOS],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $searchModel = new TipoUsuarioSearch();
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
        $model = new TipoUsuario();

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Tipo de usuario creado correctamente.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Tipo de usuario actualizado correctamente.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);
        if (in_array($model->codigo, [TipoUsuario::CODIGO_GRATUITO, TipoUsuario::CODIGO_PAGO], true)) {
            Yii::$app->session->setFlash('error', 'No se pueden eliminar los tipos de usuario base del sistema.');
            return $this->redirect(['index']);
        }

        try {
            $model->delete();
            Yii::$app->session->setFlash('success', 'Tipo de usuario eliminado correctamente.');
        } catch (IntegrityException $e) {
            Yii::$app->session->setFlash('error', 'No se puede eliminar este tipo porque tiene usuarios asociados.');
        }

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): TipoUsuario
    {
        if (($model = TipoUsuario::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
