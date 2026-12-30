<?php

namespace backend\controllers;

use backend\models\search\PerfilSearch;
use common\models\Perfil;
use common\rbac\AuthItem;
use common\services\PerfilService;
use Yii;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Controlador delgado de perfiles: orquesta `Mi Perfil` (`OwnerRule`) y la gestión del equipo
 * delegando consultas de dominio en `PerfilService` y `PerfilQuery`.
 */
class PerfilController extends BaseAdminController
{
    private PerfilService $perfilService;

    public function __construct($id, $module, ?PerfilService $perfilService = null, $config = [])
    {
        $this->perfilService = $perfilService ?? new PerfilService();
        parent::__construct($id, $module, $config);
    }

    protected function accessRules(): array
    {
        return [
            ['actions' => ['mi-perfil', 'editar-mi-perfil'], 'allow' => true, 'roles' => [AuthItem::PERM_ACCESS_BACKEND]],
            ['actions' => ['index', 'view'], 'allow' => true, 'roles' => [AuthItem::PERM_VIEW_PERFILES]],
            ['actions' => ['create', 'update', 'delete'], 'allow' => true, 'roles' => [AuthItem::PERM_MANAGE_PERFILES]],
        ];
    }

    public function actionMiPerfil()
    {
        $model = Perfil::find()->byUser((int) Yii::$app->user->id)->one();
        if ($model === null) {
            return $this->redirect(['editar-mi-perfil']);
        }

        if (!Yii::$app->user->can(AuthItem::PERM_MANAGE_OWN_PERFIL, ['model' => $model])) {
            throw new ForbiddenHttpException('No tienes permiso para ver este perfil.');
        }

        return $this->render('mi-perfil', ['model' => $model]);
    }

    public function actionEditarMiPerfil()
    {
        $userId = (int) Yii::$app->user->id;
        $model = Perfil::find()->byUser($userId)->one();
        $isNew = $model === null;

        if ($isNew) {
            $model = new Perfil(['user_id' => $userId]);
        } elseif (!Yii::$app->user->can(AuthItem::PERM_MANAGE_OWN_PERFIL, ['model' => $model])) {
            throw new ForbiddenHttpException('Solo el propietario del perfil puede editarlo.');
        }

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->user_id = $userId;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', $isNew ? 'Tu perfil se creó correctamente.' : 'Tu perfil se actualizó correctamente.');
                return $this->redirect(['mi-perfil']);
            }
        }

        return $this->render('editar-mi-perfil', ['model' => $model]);
    }

    public function actionIndex(): string
    {
        $searchModel = new PerfilSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'hayUsuariosDisponibles' => $this->perfilService->hasUsersWithoutPerfil(),
        ]);
    }

    public function actionView(int $id): string
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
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
            'usuariosDisponibles' => $this->perfilService->getUsersWithoutPerfil(),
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
}
