<?php

namespace backend\controllers;

use backend\models\search\PerfilSearch;
use common\models\Perfil;
use common\models\User;
use common\rbac\AuthItem;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Gestión CRUD de perfiles en el backend.
 */
class PerfilController extends BaseAdminController
{
    protected function accessRules(): array
    {
        return [
            [
                'actions' => ['index', 'view', 'create'],
                'allow' => true,
                'roles' => [AuthItem::PERM_MANAGE_PERFILES],
            ],
            [
                'actions' => ['update', 'delete'],
                'allow' => true,
                'roles' => [AuthItem::PERM_UPDATE_PERFILES],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $searchModel = new PerfilSearch();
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
        $model = new Perfil();

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Perfil creado correctamente.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'usuariosDisponibles' => $this->getUsuariosSinPerfil(),
        ]);
    }

    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Perfil actualizado correctamente.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'usuariosDisponibles' => [],
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Perfil eliminado correctamente.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Perfil
    {
        if (($model = Perfil::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    /**
     * Lista de usuarios que aún no tienen perfil asignado.
     *
     * @return array<int, string>
     */
    protected function getUsuariosSinPerfil(): array
    {
        $usados = Perfil::find()->select('user_id');
        $rows = User::find()
            ->select(['id', 'username'])
            ->where(['not in', 'id', $usados])
            ->orderBy(['username' => SORT_ASC])
            ->asArray()
            ->all();

        return ArrayHelper::map($rows, 'id', 'username');
    }
}
