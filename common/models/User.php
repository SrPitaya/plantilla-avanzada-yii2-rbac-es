<?php

namespace common\models;

use common\models\query\UserQuery;
use common\rbac\AuthItem;
use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\AttributeBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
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
 * @property int $created_at
 * @property int $updated_at
 *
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

    public static function find(): UserQuery
    {
        return new UserQuery(static::class);
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
            [
                'class' => AttributeBehavior::class,
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => 'auth_key',
                ],
                'value' => static fn (): string => Yii::$app->security->generateRandomString(),
                'preserveNonEmptyValues' => true,
            ],
        ];
    }

    public function rules(): array
    {
        return [
            ['status', 'default', 'value' => self::STATUS_INACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE, self::STATUS_DELETED]],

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
            'created_at' => Yii::t('app', 'Fecha de Creación'),
            'updated_at' => Yii::t('app', 'Última Actualización'),
        ];
    }

    /**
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

    public function getPerfil(): ActiveQuery
    {
        return $this->hasOne(Perfil::class, ['user_id' => 'id']);
    }

    public function getAuthAssignments(): ActiveQuery
    {
        return $this->hasMany(AuthAssignment::class, ['user_id' => 'id']);
    }

    /**
     * Obtiene el rol principal aprovechando la relación precargada `authAssignments`
     * para evitar consultas N+1 en GridView; cae a `authManager` solo si no fue precargada.
     */
    public function getPrimaryRoleName(): ?string
    {
        if ($this->id === null) {
            return null;
        }

        if ($this->isRelationPopulated('authAssignments')) {
            $roleNames = ArrayHelper::getColumn($this->authAssignments, 'item_name');
        } elseif (Yii::$app->authManager !== null) {
            $roleNames = array_keys(Yii::$app->authManager->getRolesByUser($this->id));
        } else {
            return null;
        }

        if (empty($roleNames)) {
            return null;
        }

        foreach ([AuthItem::ROLE_SUPER_ADMIN, AuthItem::ROLE_ADMIN, AuthItem::ROLE_OPERADOR] as $priority) {
            if (in_array($priority, $roleNames, true)) {
                return $priority;
            }
        }

        return $roleNames[0];
    }

    public function getPrimaryRoleLabel(): string
    {
        return AuthItem::getRoleLabel($this->getPrimaryRoleName());
    }
}
