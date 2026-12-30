<?php

namespace frontend\controllers;

use common\models\Perfil;
use common\rbac\AuthItem;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Gestión del perfil propio en frontend usando relaciones nativas y reglas RBAC.
 */
class PerfilController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        return $this->actionView();
    }

    public function actionView()
    {
        $model = $this->findOwnPerfil();
        if ($model === null) {
            return $this->redirect(['create']);
        }

        if (!Yii::$app->user->can(AuthItem::PERM_MANAGE_OWN_PERFIL, ['model' => $model])) {
            throw new ForbiddenHttpException('No tienes permiso para ver este perfil.');
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionCreate()
    {
        if ($this->findOwnPerfil() !== null) {
            return $this->redirect(['view']);
        }

        $model = new Perfil();
        $model->user_id = (int) Yii::$app->user->id;

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->user_id = (int) Yii::$app->user->id;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Perfil creado correctamente.');
                return $this->redirect(['view']);
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate()
    {
        $model = $this->findOwnPerfil();
        if ($model === null) {
            throw new NotFoundHttpException('No existe un perfil para tu usuario.');
        }

        // Evalúa PaidUserRule mediante RBAC nativo y detiene ejecución con `return`
        if (!Yii::$app->user->can(AuthItem::PERM_UPDATE_OWN_PERFIL, ['model' => $model])) {
            return $this->redirect(['upgrade/index']);
        }

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->user_id = (int) Yii::$app->user->id;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Perfil actualizado correctamente.');
                return $this->redirect(['view']);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete(): Response
    {
        if (!Yii::$app->user->can(AuthItem::PERM_UPDATE_PERFILES)) {
            throw new ForbiddenHttpException('No tienes permiso para eliminar tu perfil.');
        }

        $model = $this->findOwnPerfil();
        if ($model === null) {
            throw new NotFoundHttpException('No existe un perfil para eliminar.');
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Perfil eliminado correctamente.');

        return $this->redirect(['site/index']);
    }

    protected function findOwnPerfil(): ?Perfil
    {
        return Perfil::findOne(['user_id' => Yii::$app->user->id]);
    }
}
