<?php

namespace backend\controllers;

use backend\models\search\GeneroSearch;
use common\models\Genero;
use common\rbac\AuthItem;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Administración del catálogo `Genero`.
 */
class GeneroController extends BaseAdminController
{
    protected function accessRules(): array
    {
        return [
            [
                'actions' => ['index', 'create', 'update', 'delete'],
                'allow' => true,
                'roles' => [AuthItem::PERM_MANAGE_GENEROS],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $searchModel = new GeneroSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate()
    {
        $model = new Genero();

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Género creado correctamente.');
            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Género actualizado correctamente.');
            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);
        if ($model->getPerfiles()->exists()) {
            Yii::$app->session->setFlash('error', 'No se puede eliminar este género porque está en uso en uno o más perfiles. Reasigna esos perfiles primero.');
            return $this->redirect(['index']);
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Género eliminado correctamente.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Genero
    {
        if (($model = Genero::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('La página solicitada no existe.');
    }
}
