<?php

namespace backend\models;

use common\models\User;
use common\rbac\AuthItem;
use common\services\RbacService;
use common\services\UserService;
use Yii;
use yii\base\Model;

/**
 * Form Model delgado para crear y editar usuarios desde el backend.
 * Valida reglas de entrada/seguridad y delega la persistencia transaccional en `UserService`.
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
    private UserService $_userService;
    private RbacService $_rbacService;

    public function __construct(
        ?User $user = null,
        ?bool $canManageRoles = null,
        ?UserService $userService = null,
        ?RbacService $rbacService = null,
        array $config = []
    ) {
        $this->_user = $user ?? new User();
        $this->_rbacService = $rbacService ?? new RbacService();
        $this->_userService = $userService ?? new UserService($this->_rbacService);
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
     * Indica si el usuario autenticado está editando su propia cuenta (UX preventiva en vista).
     */
    public function isEditingSelf(): bool
    {
        return !$this->_user->isNewRecord
            && Yii::$app->has('user', true)
            && !Yii::$app->user->isGuest
            && (int) $this->_user->id === (int) Yii::$app->user->id;
    }

    /**
     * @return array<string, string>
     */
    public function getAssignableRoles(): array
    {
        return $this->_rbacService->getAssignableRoles($this->_canManageRoles);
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
        if ($this->isEditingSelf() && (int) $this->status !== User::STATUS_ACTIVE) {
            $this->addError($attribute, 'No puedes desactivar o eliminar tu propia cuenta activa.');
        }
    }

    public function validateSelfRoleProtection(string $attribute): void
    {
        if (
            $this->isEditingSelf()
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

        try {
            $this->_userService->saveWithRole(
                $this->_user,
                (string) $this->username,
                (string) $this->email,
                (int) $this->status,
                $this->password !== null ? (string) $this->password : null,
                $this->role !== '' ? (string) $this->role : null
            );

            return true;
        } catch (\DomainException $e) {
            if ($this->_user->hasErrors()) {
                $this->addErrors($this->_user->errors);
            } else {
                $this->addError('role', $e->getMessage());
            }
            return false;
        } catch (\Throwable $e) {
            Yii::error($e->getMessage(), __METHOD__);
            $this->addError('username', 'Ocurrió un error guardando el usuario.');
            return false;
        }
    }
}
