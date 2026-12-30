<?php

namespace backend\controllers;

use backend\models\search\PerfilSearch;
use common\models\Perfil;
use common\models\User;
use common\rbac\AuthItem;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Gestión de perfiles en backend:
 * - `mi-perfil` y `editar-mi-perfil`: cualquier trabajador con `accessBackend` puede gestionar
 *   ÚNICAMENTE su propio perfil (verificado por la regla RBAC `OwnerRule`).
 * - `index`/`view`: requiere permiso `viewPerfiles`.
 * - `create`/`update`/`delete`: requiere permiso `managePerfiles`.
 */
class PerfilController extends BaseAdminController
{
    protected function accessRules(): array
    {
        return [
            [
                'actions' => ['mi-perfil', 'editar-mi-perfil'],
                'allow' => true,
                'roles' => [AuthItem::PERM_ACCESS_BACKEND],
            ],
            [
                'actions' => ['index', 'view'],
                'allow' => true,
                'roles' => [AuthItem::PERM_VIEW_PERFILES],
            ],
            [
                'actions' => ['create', 'update', 'delete'],
                'allow' => true,
                'roles' => [AuthItem::PERM_MANAGE_PERFILES],
            ],
        ];
    }

    /**
     * Muestra el perfil del trabajador autenticado (o lo lleva a crearlo si aún no tiene).
     */
    public function actionMiPerfil()
    {
        $model = Perfil::findOne(['user_id' => Yii::$app->user->id]);
        if ($model === null) {
            return $this->redirect(['editar-mi-perfil']);
        }

        if (!Yii::$app->user->can(AuthItem::PERM_MANAGE_OWN_PERFIL, ['model' => $model])) {
            throw new ForbiddenHttpException('No tienes permiso para ver este perfil.');
        }

        return $this->render('mi-perfil', [
            'model' => $model,
        ]);
    }

    /**
     * Crea o actualiza ÚNICAMENTE el perfil del trabajador autenticado (`OwnerRule`).
     */
    public function actionEditarMiPerfil()
    {
        $model = Perfil::findOne(['user_id' => Yii::$app->user->id]);
        $isNew = $model === null;

        if ($isNew) {
            $model = new Perfil();
            $model->user_id = (int) Yii::$app->user->id;
        } elseif (!Yii::$app->user->can(AuthItem::PERM_MANAGE_OWN_PERFIL, ['model' => $model])) {
            throw new ForbiddenHttpException('Solo el propietario del perfil puede editarlo.');
        }

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->user_id = (int) Yii::$app->user->id;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', $isNew ? 'Tu perfil se creó correctamente.' : 'Tu perfil se actualizó correctamente.');
                return $this->redirect(['mi-perfil']);
            }
        }

        return $this->render('editar-mi-perfil', [
            'model' => $model,
        ]);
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
