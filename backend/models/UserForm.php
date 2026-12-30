<?php

namespace backend\models;

use common\models\TipoUsuario;
use common\models\User;
use common\rbac\AuthItem;
use Yii;
use yii\base\Model;

/**
 * Form Model dedicado para crear y actualizar usuarios desde el backend.
 *
 * - Declara explícitamente sus escenarios (`create` y `update`) como exige `yii\base\Model::scenarios()`.
 * - Gestiona el hash de contraseña y auth_key correctamente.
 * - Asigna el rol RBAC dentro de una transacción con `Yii::$app->authManager`.
 * - Impide escalación de privilegios y bloqueo accidental de la propia cuenta administradora.
 */
class UserForm extends Model
{
    public const SCENARIO_CREATE = 'create';
    public const SCENARIO_UPDATE = 'update';

    public $username;
    public $email;
    public $password;
    public $status = User::STATUS_ACTIVE;
    public $tipo_usuario_id;
    public $role = AuthItem::ROLE_USUARIO;

    private User $_user;
    private bool $_canAssignAdminRoles;

    public function __construct(?User $user = null, ?bool $canAssignAdminRoles = null, array $config = [])
    {
        $this->_user = $user ?? new User();
        $this->_canAssignAdminRoles = $canAssignAdminRoles ?? (
            Yii::$app->has('user', true) && Yii::$app->user->can(AuthItem::PERM_ASSIGN_ROLES)
        );

        if ($this->_user->isNewRecord) {
            $this->scenario = self::SCENARIO_CREATE;
            $this->tipo_usuario_id = TipoUsuario::getDefaultId();
            $this->status = User::STATUS_ACTIVE;
            $this->role = AuthItem::ROLE_USUARIO;
        } else {
            $this->scenario = self::SCENARIO_UPDATE;
            $this->username = $this->_user->username;
            $this->email = $this->_user->email;
            $this->status = $this->_user->status;
            $this->tipo_usuario_id = $this->_user->tipo_usuario_id;
            $this->role = $this->_user->getPrimaryRoleName() ?? AuthItem::ROLE_USUARIO;
        }

        parent::__construct($config);
    }

    public function scenarios(): array
    {
        $scenarios = parent::scenarios();
        $attributes = ['username', 'email', 'password', 'status', 'tipo_usuario_id', 'role'];
        $scenarios[self::SCENARIO_CREATE] = $attributes;
        $scenarios[self::SCENARIO_UPDATE] = $attributes;

        return $scenarios;
    }

    public function getUser(): User
    {
        return $this->_user;
    }

    public function isNewRecord(): bool
    {
        return $this->_user->isNewRecord;
    }

    /**
     * Roles que el usuario autenticado tiene permitido asignar.
     *
     * @return array<string, string>
     */
    public function getAssignableRoles(): array
    {
        $all = AuthItem::roleLabels();
        if ($this->_canAssignAdminRoles) {
            return $all;
        }

        return [
            AuthItem::ROLE_USUARIO => $all[AuthItem::ROLE_USUARIO],
        ];
    }

    public function rules(): array
    {
        $userId = $this->_user->id;

        return [
            [['username', 'email'], 'trim'],
            [['username', 'email', 'status', 'tipo_usuario_id', 'role'], 'required'],
            ['username', 'string', 'min' => 2, 'max' => 255],
            [
                'username',
                'unique',
                'targetClass' => User::class,
                'filter' => $userId ? ['<>', 'id', $userId] : null,
                'message' => 'Este nombre de usuario ya está en uso.',
            ],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            [
                'email',
                'unique',
                'targetClass' => User::class,
                'filter' => $userId ? ['<>', 'id', $userId] : null,
                'message' => 'Este correo electrónico ya está registrado.',
            ],
            ['password', 'required', 'on' => self::SCENARIO_CREATE],
            ['password', 'string', 'min' => Yii::$app->params['user.passwordMinLength'] ?? 8, 'skipOnEmpty' => true],
            ['status', 'in', 'range' => array_keys(User::getStatusList())],
            ['status', 'validateSelfProtection', 'on' => self::SCENARIO_UPDATE],
            ['tipo_usuario_id', 'integer'],
            ['tipo_usuario_id', 'exist', 'targetClass' => TipoUsuario::class, 'targetAttribute' => ['tipo_usuario_id' => 'id']],
            ['role', 'in', 'range' => array_keys($this->getAssignableRoles()), 'message' => 'No tienes permisos para asignar ese rol.'],
            ['role', 'validateSelfRoleProtection', 'on' => self::SCENARIO_UPDATE],
        ];
    }

    public function validateSelfProtection(string $attribute): void
    {
        if (
            !$this->_user->isNewRecord
            && Yii::$app->has('user', true)
            && !Yii::$app->user->isGuest
            && (int) $this->_user->id === (int) Yii::$app->user->id
            && (int) $this->status !== User::STATUS_ACTIVE
        ) {
            $this->addError($attribute, 'No puedes desactivar o eliminar tu propia cuenta activa.');
        }
    }

    public function validateSelfRoleProtection(string $attribute): void
    {
        if (
            !$this->_user->isNewRecord
            && Yii::$app->has('user', true)
            && !Yii::$app->user->isGuest
            && (int) $this->_user->id === (int) Yii::$app->user->id
            && $this->_user->getPrimaryRoleName() === AuthItem::ROLE_SUPER_ADMIN
            && $this->role !== AuthItem::ROLE_SUPER_ADMIN
        ) {
            $this->addError($attribute, 'No puedes degradar tu propio rol de Super Administrador.');
        }
    }

    public function attributeLabels(): array
    {
        return [
            'username' => Yii::t('app', 'Nombre de Usuario'),
            'email' => Yii::t('app', 'Correo Electrónico'),
            'password' => Yii::t('app', 'Contraseña'),
            'status' => Yii::t('app', 'Estado'),
            'tipo_usuario_id' => Yii::t('app', 'Tipo de Usuario'),
            'role' => Yii::t('app', 'Rol RBAC'),
        ];
    }

    public function save(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $user = $this->_user;
            $user->username = $this->username;
            $user->email = $this->email;
            $user->status = (int) $this->status;
            $user->tipo_usuario_id = (int) $this->tipo_usuario_id;

            if ($user->isNewRecord) {
                $user->generateAuthKey();
            }
            if (!empty($this->password)) {
                $user->setPassword((string) $this->password);
            }

            if (!$user->save()) {
                $this->addErrors($user->errors);
                $transaction->rollBack();
                return false;
            }

            $auth = Yii::$app->authManager;
            if ($auth !== null) {
                $roleObj = $auth->getRole($this->role);
                if ($roleObj === null) {
                    $this->addError('role', 'El rol seleccionado no existe en RBAC.');
                    $transaction->rollBack();
                    return false;
                }
                $auth->revokeAll($user->id);
                $auth->assign($roleObj, $user->id);
            }

            $transaction->commit();
            return true;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage(), __METHOD__);
            $this->addError('username', 'Ocurrió un error guardando el usuario.');
            return false;
        }
    }
}
