<?php

namespace backend\models;

use common\models\User;
use common\rbac\AuthItem;
use Yii;
use yii\base\Model;

/**
 * Form Model dedicado para crear y editar usuarios/trabajadores en el backend.
 * Lee dinámicamente TODOS los roles de `Yii::$app->authManager` (incluyendo los creados en `/rbac`)
 * e impide escalación de privilegios o bloqueo accidental del propio superAdmin.
 */
class UserForm extends Model
{
    public const SCENARIO_CREATE = 'create';
    public const SCENARIO_UPDATE = 'update';

    public $username;
    public $email;
    public $password;
    public $status = User::STATUS_ACTIVE;
    public $role = AuthItem::ROLE_OPERADOR;

    private User $_user;
    private bool $_canManageRoles;

    public function __construct(?User $user = null, ?bool $canManageRoles = null, array $config = [])
    {
        $this->_user = $user ?? new User();
        $this->_canManageRoles = $canManageRoles ?? (
            Yii::$app->has('user', true) && Yii::$app->user->can(AuthItem::PERM_MANAGE_ROLES)
        );

        if ($this->_user->isNewRecord) {
            $this->scenario = self::SCENARIO_CREATE;
            $this->status = User::STATUS_ACTIVE;
            $this->role = AuthItem::ROLE_OPERADOR;
        } else {
            $this->scenario = self::SCENARIO_UPDATE;
            $this->username = $this->_user->username;
            $this->email = $this->_user->email;
            $this->status = $this->_user->status;
            $this->role = $this->_user->getPrimaryRoleName() ?? '';
        }

        parent::__construct($config);
    }

    public function scenarios(): array
    {
        $scenarios = parent::scenarios();
        $attributes = ['username', 'email', 'password', 'status', 'role'];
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
     * Quien no tenga `manageRoles` no puede asignar `superAdmin` ni roles con `manageRoles`.
     *
     * @return array<string, string>
     */
    public function getAssignableRoles(): array
    {
        $all = AuthItem::getDynamicRoleList();
        if ($this->_canManageRoles) {
            return $all;
        }

        $auth = Yii::$app->authManager;
        $filtered = [];
        foreach ($all as $roleName => $label) {
            if ($roleName === AuthItem::ROLE_SUPER_ADMIN) {
                continue;
            }
            $perms = $auth ? $auth->getPermissionsByRole($roleName) : [];
            if (isset($perms[AuthItem::PERM_MANAGE_ROLES])) {
                continue;
            }
            $filtered[$roleName] = $label;
        }

        return $filtered;
    }

    public function rules(): array
    {
        $userId = $this->_user->id;

        return [
            [['username', 'email'], 'trim'],
            [['username', 'email', 'status'], 'required'],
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
            ['role', 'default', 'value' => ''],
            ['role', 'in', 'range' => array_keys($this->getAssignableRoles()), 'skipOnEmpty' => true, 'message' => 'No tienes permisos para asignar ese rol.'],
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
            'role' => Yii::t('app', 'Rol / Puesto'),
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
                $auth->revokeAll($user->id);
                if (!empty($this->role)) {
                    $roleObj = $auth->getRole((string) $this->role);
                    if ($roleObj === null) {
                        $this->addError('role', 'El rol seleccionado no existe en RBAC.');
                        $transaction->rollBack();
                        return false;
                    }
                    $auth->assign($roleObj, $user->id);
                }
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
