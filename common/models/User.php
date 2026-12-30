<?php

namespace common\models;

use common\rbac\AuthItem;
use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * Modelo User siguiendo el estándar oficial de `yiisoft/yii2-app-advanced`.
 *
 * @property int $id
 * @property string $username
 * @property string $password_hash
 * @property string|null $password_reset_token
 * @property string|null $verification_token
 * @property string $email
 * @property string $auth_key
 * @property int $status
 * @property int $tipo_usuario_id
 * @property int $created_at
 * @property int $updated_at
 *
 * @property TipoUsuario $tipoUsuario
 * @property Perfil|null $perfil
 */
class User extends ActiveRecord implements IdentityInterface
{
    public const STATUS_DELETED = 0;
    public const STATUS_INACTIVE = 9;
    public const STATUS_ACTIVE = 10;

    public static function tableName(): string
    {
        return '{{%user}}';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            ['status', 'default', 'value' => self::STATUS_INACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE, self::STATUS_DELETED]],

            ['tipo_usuario_id', 'default', 'value' => fn () => TipoUsuario::getDefaultId()],
            ['tipo_usuario_id', 'integer'],
            ['tipo_usuario_id', 'exist', 'skipOnError' => true, 'targetClass' => TipoUsuario::class, 'targetAttribute' => ['tipo_usuario_id' => 'id']],

            ['username', 'trim'],
            ['username', 'required'],
            ['username', 'unique'],
            ['username', 'string', 'min' => 2, 'max' => 255],

            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'username' => Yii::t('app', 'Usuario'),
            'email' => Yii::t('app', 'Correo Electrónico'),
            'status' => Yii::t('app', 'Estado'),
            'tipo_usuario_id' => Yii::t('app', 'Tipo de Usuario'),
            'created_at' => Yii::t('app', 'Fecha de Creación'),
            'updated_at' => Yii::t('app', 'Última Actualización'),
        ];
    }

    /**
     * Lista de estados nativos para dropdowns y filtros.
     *
     * @return array<int, string>
     */
    public static function getStatusList(): array
    {
        return [
            self::STATUS_ACTIVE => Yii::t('app', 'Activo'),
            self::STATUS_INACTIVE => Yii::t('app', 'Inactivo / Pendiente'),
            self::STATUS_DELETED => Yii::t('app', 'Eliminado'),
        ];
    }

    public function getStatusLabel(): string
    {
        return static::getStatusList()[$this->status] ?? Yii::t('app', 'Desconocido');
    }

    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        throw new NotSupportedException('"findIdentityByAccessToken" is not implemented.');
    }

    public static function findByUsername(string $username): ?self
    {
        return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findByPasswordResetToken(string $token): ?self
    {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }

        return static::findOne([
            'password_reset_token' => $token,
            'status' => self::STATUS_ACTIVE,
        ]);
    }

    public static function findByVerificationToken(string $token): ?self
    {
        return static::findOne([
            'verification_token' => $token,
            'status' => self::STATUS_INACTIVE,
        ]);
    }

    public static function isPasswordResetTokenValid(?string $token): bool
    {
        if (empty($token)) {
            return false;
        }

        $timestamp = (int) substr($token, strrpos($token, '_') + 1);
        $expire = Yii::$app->params['user.passwordResetTokenExpire'];

        return $timestamp + $expire >= time();
    }

    public function getId()
    {
        return $this->getPrimaryKey();
    }

    public function getAuthKey(): ?string
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey): bool
    {
        return $this->getAuthKey() === $authKey;
    }

    public function validatePassword(string $password): bool
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function setPassword(string $password): void
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey(): void
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    public function generatePasswordResetToken(): void
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    public function generateEmailVerificationToken(): void
    {
        $this->verification_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    public function removePasswordResetToken(): void
    {
        $this->password_reset_token = null;
    }

    public function getTipoUsuario(): ActiveQuery
    {
        return $this->hasOne(TipoUsuario::class, ['id' => 'tipo_usuario_id']);
    }

    public function getTipoUsuarioNombre(): string
    {
        return $this->tipoUsuario ? $this->tipoUsuario->nombre : Yii::t('app', 'Sin tipo');
    }

    public function getPerfil(): ActiveQuery
    {
        return $this->hasOne(Perfil::class, ['user_id' => 'id']);
    }

    /**
     * Obtiene el rol RBAC principal asignado al usuario vía `authManager`.
     */
    public function getPrimaryRoleName(): ?string
    {
        if ($this->id === null || Yii::$app->authManager === null) {
            return null;
        }

        $roles = Yii::$app->authManager->getRolesByUser($this->id);
        if (empty($roles)) {
            return null;
        }

        foreach ([AuthItem::ROLE_SUPER_ADMIN, AuthItem::ROLE_ADMIN, AuthItem::ROLE_USUARIO] as $priority) {
            if (isset($roles[$priority])) {
                return $priority;
            }
        }

        return array_key_first($roles);
    }

    public function getPrimaryRoleLabel(): string
    {
        $role = $this->getPrimaryRoleName();
        if ($role === null) {
            return Yii::t('app', 'Sin rol');
        }

        return AuthItem::roleLabels()[$role] ?? $role;
    }
}
