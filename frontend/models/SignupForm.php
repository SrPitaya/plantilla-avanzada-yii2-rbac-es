<?php

namespace frontend\models;

use common\models\TipoUsuario;
use common\models\User;
use common\rbac\AuthItem;
use Yii;
use yii\base\Model;

/**
 * Formulario de registro de usuarios en frontend.
 */
class SignupForm extends Model
{
    public $username;
    public $email;
    public $password;

    public function rules(): array
    {
        return [
            ['username', 'trim'],
            ['username', 'required'],
            ['username', 'unique', 'targetClass' => User::class, 'message' => 'Este nombre de usuario ya está en uso.'],
            ['username', 'string', 'min' => 2, 'max' => 255],

            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => User::class, 'message' => 'Este correo electrónico ya está registrado.'],

            ['password', 'required'],
            ['password', 'string', 'min' => Yii::$app->params['user.passwordMinLength']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'username' => Yii::t('app', 'Usuario'),
            'email' => Yii::t('app', 'Correo Electrónico'),
            'password' => Yii::t('app', 'Contraseña'),
        ];
    }

    /**
     * Registra al usuario en estado `STATUS_INACTIVE`, le asigna el rol `usuario`
     * en RBAC dentro de una transacción y envía el correo de verificación.
     */
    public function signup(): ?bool
    {
        if (!$this->validate()) {
            return null;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $user = new User();
            $user->username = $this->username;
            $user->email = $this->email;
            $user->status = User::STATUS_INACTIVE;
            $user->tipo_usuario_id = TipoUsuario::getDefaultId();
            $user->setPassword($this->password);
            $user->generateAuthKey();
            $user->generateEmailVerificationToken();

            if (!$user->save()) {
                $transaction->rollBack();
                return false;
            }

            $auth = Yii::$app->authManager;
            if ($auth !== null && ($role = $auth->getRole(AuthItem::ROLE_USUARIO)) !== null) {
                $auth->revokeAll($user->id);
                $auth->assign($role, $user->id);
            }

            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage(), __METHOD__);
            return false;
        }

        return $this->sendEmail($user);
    }

    protected function sendEmail(User $user): bool
    {
        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
                ['user' => $user]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($this->email)
            ->setSubject('Registro de cuenta en ' . Yii::$app->name)
            ->send();
    }
}
