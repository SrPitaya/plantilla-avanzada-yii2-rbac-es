<?php

namespace backend\models\search;

use common\models\User;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Query;

/**
 * Modelo de búsqueda para `common\models\User` compatible con los filtros nativos de `GridView`.
 */
class UserSearch extends User
{
    public $role;

    public function rules(): array
    {
        return [
            [['id', 'status', 'tipo_usuario_id'], 'integer'],
            [['username', 'email', 'role'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = User::find()->joinWith(['tipoUsuario', 'perfil']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
                'attributes' => [
                    'id',
                    'username',
                    'email',
                    'status',
                    'created_at',
                    'tipo_usuario_id' => [
                        'asc' => ['tipo_usuario.nombre' => SORT_ASC],
                        'desc' => ['tipo_usuario.nombre' => SORT_DESC],
                    ],
                ],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'user.id' => $this->id,
            'user.status' => $this->status,
            'user.tipo_usuario_id' => $this->tipo_usuario_id,
        ]);

        $query->andFilterWhere(['like', 'user.username', $this->username])
            ->andFilterWhere(['like', 'user.email', $this->email]);

        if (!empty($this->role)) {
            $subQuery = (new Query())
                ->select('user_id')
                ->from('{{%auth_assignment}}')
                ->where(['item_name' => $this->role]);
            $query->andWhere(['in', 'user.id', $subQuery]);
        }

        return $dataProvider;
    }
}
