<?php

namespace backend\controllers;

use backend\services\DashboardService;
use common\models\LoginForm;
use common\rbac\AuthItem;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\Response;

/**
 * Controlador principal del backend.
 */
class SiteController extends Controller
{
    public function __construct($id, $module, private readonly DashboardService $dashboardService, $config = [])
    {
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['index'],
                        'allow' => true,
                        'roles' => [AuthItem::PERM_ACCESS_BACKEND],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['POST'],
                ],
            ],
        ];
    }

    public function actions(): array
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
        ];
    }

    public function actionIndex(): string
    {
        $user = Yii::$app->user;

        return $this->render('index', [
            'username' => (string) $user->identity->username,
            'roleLabel' => $user->identity->getPrimaryRoleLabel(),
            'canManageRoles' => $user->can(AuthItem::PERM_MANAGE_ROLES),
            'cards' => $this->dashboardService->getVisibleCards($user),
        ]);
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new LoginForm();
        if ($model->load($this->request->post()) && $model->loginAdmin()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', ['model' => $model]);
    }

    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
