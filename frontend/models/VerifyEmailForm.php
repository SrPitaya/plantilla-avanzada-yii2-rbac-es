<?php

namespace frontend\models;

use common\models\User;
use yii\base\InvalidArgumentException;
use yii\base\Model;

class VerifyEmailForm extends Model
{
    public string $token;

    private ?User $_user = null;

    public function __construct($token, array $config = [])
    {
        if (empty($token) || !is_string($token)) {
            throw new InvalidArgumentException('El token de verificación no puede estar vacío.');
        }

        $this->_user = User::findByVerificationToken($token);
        if (!$this->_user) {
            throw new InvalidArgumentException('El token de verificación es inválido.');
        }

        $this->token = $token;
        parent::__construct($config);
    }

    public function verifyEmail(): ?User
    {
        $user = $this->_user;
        $user->status = User::STATUS_ACTIVE;
        $user->verification_token = null;

        return $user->save(false) ? $user : null;
    }
}
