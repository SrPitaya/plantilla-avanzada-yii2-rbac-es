<?php

namespace frontend\controllers;

use common\models\Perfil;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;

/**
 * Pantalla informativa cuando un usuario gratuito intenta usar una función de pago.
 */
class UpgradeController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $persona = Perfil::findOne(['user_id' => Yii::$app->user->id]);

        return $this->render('index', [
            'persona' => $persona,
        ]);
    }
}
