<?php

namespace common\models;

use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/**
 * Modelo ActiveRecord para la tabla `{{%tipo_usuario}}`.
 *
 * @property int $id
 * @property string $codigo
 * @property string $nombre
 *
 * @property User[] $users
 */
class TipoUsuario extends ActiveRecord
{
    public const CODIGO_GRATUITO = 'gratuito';
    public const CODIGO_PAGO = 'pago';

    public static function tableName(): string
    {
        return '{{%tipo_usuario}}';
    }

    public function rules(): array
    {
        return [
            [['codigo', 'nombre'], 'trim'],
            [['codigo', 'nombre'], 'required'],
            [['codigo'], 'string', 'max' => 32],
            [['codigo'], 'match', 'pattern' => '/^[a-z0-9_-]+$/', 'message' => 'El código solo puede contener minúsculas, números, guiones y guion bajo.'],
            [['nombre'], 'string', 'max' => 45],
            [['codigo'], 'unique'],
            [['nombre'], 'unique'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'codigo' => Yii::t('app', 'Código'),
            'nombre' => Yii::t('app', 'Nombre'),
        ];
    }

    public function getUsers(): ActiveQuery
    {
        return $this->hasMany(User::class, ['tipo_usuario_id' => 'id']);
    }

    /**
     * Lista [id => nombre] para dropdowns y filtros de GridView.
     *
     * @return array<int, string>
     */
    public static function getLista(): array
    {
        $rows = static::find()
            ->select(['id', 'nombre'])
            ->orderBy(['id' => SORT_ASC])
            ->asArray()
            ->all();

        return ArrayHelper::map($rows, 'id', 'nombre');
    }

    /**
     * Devuelve el ID del plan por defecto ('gratuito').
     */
    public static function getDefaultId(): int
    {
        $id = static::find()
            ->select('id')
            ->where(['codigo' => self::CODIGO_GRATUITO])
            ->scalar();

        return $id !== false ? (int) $id : 1;
    }
}
