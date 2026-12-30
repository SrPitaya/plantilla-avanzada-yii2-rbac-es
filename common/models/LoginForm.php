<?php

namespace common\models;

use common\rbac\AuthItem;
use Yii;
use yii\base\Model;

/**
 * Formulario de inicio de sesión compartido (frontend y backend).
 */
class LoginForm extends Model
{
    public $username;
    public $password;
    public $rememberMe = true;

    private ?User $_user = null;
    private bool $_userLoaded = false;

    public function rules(): array
    {
        return [
            [['username', 'password'], 'required'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'username' => Yii::t('app', 'Usuario'),
            'password' => Yii::t('app', 'Contraseña'),
            'rememberMe' => Yii::t('app', 'Recordarme'),
        ];
    }

    public function validatePassword(string $attribute): void
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();
            if (!$user || !$user->validatePassword((string) $this->password)) {
                $this->addError($attribute, 'Usuario o contraseña incorrectos. Verifica tus datos e intenta de nuevo.');
            }
        }
    }

    public function login(): bool
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600 * 24 * 30 : 0);
        }

        return false;
    }

    /**
     * Inicia sesión en el panel de administración validando el permiso RBAC nativo `accessBackend`.
     */
    public function loginAdmin(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        $user = $this->getUser();
        if ($user === null || !Yii::$app->authManager->checkAccess($user->id, AuthItem::PERM_ACCESS_BACKEND)) {
            $this->addError('username', Yii::t('app', 'No tienes permisos para acceder al panel de administración.'));
            return false;
        }

        return Yii::$app->user->login($user, $this->rememberMe ? 3600 * 24 * 30 : 0);
    }

    protected function getUser(): ?User
    {
        if (!$this->_userLoaded) {
            $this->_user = User::findByUsername((string) $this->username);
            $this->_userLoaded = true;
        }

        return $this->_user;
    }
}
