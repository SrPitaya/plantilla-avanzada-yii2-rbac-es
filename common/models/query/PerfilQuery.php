<?php

namespace common\models\query;

use common\models\Perfil;
use yii\db\ActiveQuery;

/**
 * ActiveQuery personalizado para `common\models\Perfil`.
 *
 * @see Perfil
 */
class PerfilQuery extends ActiveQuery
{
    public function byUser(int $userId): self
    {
        return $this->andWhere(['perfil.user_id' => $userId]);
    }
}
