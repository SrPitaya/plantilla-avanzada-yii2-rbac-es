<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * Modelo de solo lectura sobre la tabla nativa `{{%auth_assignment}}`
 * para precargar roles con `with('authAssignments')` y evitar consultas N+1 en GridView.
 *
 * @property string $item_name
 * @property string $user_id
 * @property int|null $created_at
 */
class AuthAssignment extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%auth_assignment}}';
    }
}
