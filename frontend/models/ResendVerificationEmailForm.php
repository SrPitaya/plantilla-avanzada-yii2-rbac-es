<?php

namespace frontend\models;

use common\models\User;
use Yii;
use yii\base\Model;

class ResendVerificationEmailForm extends Model
{
    public $email;

    public function rules(): array
    {
        return [
            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            [
                'email',
                'exist',
                'targetClass' => User::class,
                'filter' => ['status' => User::STATUS_INACTIVE],
                'message' => 'No existe un usuario pendiente de verificación con este correo electrónico.',
            ],
        ];
    }

    public function sendEmail(): bool
    {
        $user = User::findOne([
            'email' => $this->email,
            'status' => User::STATUS_INACTIVE,
        ]);

        if ($user === null) {
            return false;
        }

        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
                ['user' => $user]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($this->email)
            ->setSubject('Verificación de cuenta en ' . Yii::$app->name)
            ->send();
    }
}
