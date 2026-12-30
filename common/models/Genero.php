<?php

namespace common\models;

use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/**
 * Modelo ActiveRecord para la tabla `{{%genero}}`.
 *
 * @property int $id
 * @property string $nombre
 *
 * @property Perfil[] $perfiles
 */
class Genero extends ActiveRecord
{
    /** @var int Conteo virtual precargado en listados para UX preventiva */
    public $perfilesCount = 0;

    public static function tableName(): string
    {
        return '{{%genero}}';
    }

    public function rules(): array
    {
        return [
            [['nombre'], 'trim'],
            [['nombre'], 'required'],
            [['nombre'], 'string', 'max' => 45],
            [['nombre'], 'unique'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'nombre' => Yii::t('app', 'Género'),
        ];
    }

    public function getPerfiles(): ActiveQuery
    {
        return $this->hasMany(Perfil::class, ['genero_id' => 'id']);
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
}
