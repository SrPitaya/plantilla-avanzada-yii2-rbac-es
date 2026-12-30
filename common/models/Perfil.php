<?php

namespace common\models;

use common\models\query\PerfilQuery;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Modelo ActiveRecord para la tabla `{{%perfil}}`.
 * Vive en `common\models` para ser compartido entre frontend y backend sin acoplamiento.
 *
 * @property int $id
 * @property int $user_id
 * @property string $nombre
 * @property string $apellido
 * @property string $fecha_nacimiento
 * @property int $genero_id
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Genero $genero
 * @property User $user
 */
class Perfil extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%perfil}}';
    }

    public static function find(): PerfilQuery
    {
        return new PerfilQuery(static::class);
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
            [['nombre', 'apellido'], 'trim'],
            [['user_id', 'nombre', 'apellido', 'fecha_nacimiento', 'genero_id'], 'required'],
            [['user_id', 'genero_id'], 'integer'],
            [['user_id'], 'unique'],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            [['genero_id'], 'exist', 'skipOnError' => true, 'targetClass' => Genero::class, 'targetAttribute' => ['genero_id' => 'id']],
            [['nombre', 'apellido'], 'string', 'max' => 60],
            [['fecha_nacimiento'], 'date', 'format' => 'php:Y-m-d'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'user_id' => Yii::t('app', 'Usuario'),
            'nombre' => Yii::t('app', 'Nombre'),
            'apellido' => Yii::t('app', 'Apellido'),
            'fecha_nacimiento' => Yii::t('app', 'Fecha de Nacimiento'),
            'genero_id' => Yii::t('app', 'Género'),
            'created_at' => Yii::t('app', 'Fecha de Creación'),
            'updated_at' => Yii::t('app', 'Última Actualización'),
        ];
    }

    public function getGenero(): ActiveQuery
    {
        return $this->hasOne(Genero::class, ['id' => 'genero_id']);
    }

    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getNombreCompleto(): string
    {
        return trim($this->nombre . ' ' . $this->apellido);
    }

    public function getGeneroNombre(): string
    {
        return $this->genero ? $this->genero->nombre : Yii::t('app', 'Sin género');
    }
}
