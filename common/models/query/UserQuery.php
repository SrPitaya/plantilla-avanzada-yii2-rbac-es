<?php

namespace common\models\query;

use common\models\AuthAssignment;
use common\models\Perfil;
use common\models\User;
use yii\db\ActiveQuery;

/**
 * ActiveQuery personalizado para `common\models\User` con scopes expresivos del ORM.
 *
 * @see User
 */
class UserQuery extends ActiveQuery
{
    public function active(): self
    {
        return $this->andWhere(['user.status' => User::STATUS_ACTIVE]);
    }

    public function inactive(): self
    {
        return $this->andWhere(['user.status' => User::STATUS_INACTIVE]);
    }

    /**
     * Filtra usuarios que poseen asignado un rol RBAC específico.
     */
    public function withRole(string $roleName): self
    {
        $userIds = AuthAssignment::find()
            ->select('user_id')
            ->where(['item_name' => $roleName]);

        return $this->andWhere(['in', 'user.id', $userIds]);
    }

    /**
     * Filtra usuarios que todavía no tienen un registro en `perfil`.
     */
    public function withoutPerfil(): self
    {
        $usedUserIds = Perfil::find()->select('user_id');

        return $this->andWhere(['not in', 'user.id', $usedUserIds]);
    }

    /**
     * Precarga relaciones para listados sin consultas N+1.
     */
    public function withListingRelations(): self
    {
        return $this->with(['perfil', 'authAssignments']);
    }
}
