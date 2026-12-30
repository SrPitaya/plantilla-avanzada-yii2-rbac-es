<?php

namespace backend\models\search;

use common\models\Perfil;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Modelo de búsqueda para `common\models\Perfil`.
 */
class PerfilSearch extends Perfil
{
    public $username;

    public function rules(): array
    {
        return [
            [['id', 'user_id', 'genero_id'], 'integer'],
            [['nombre', 'apellido', 'fecha_nacimiento', 'username'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Perfil::find()->joinWith(['genero', 'user']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
                'attributes' => [
                    'id',
                    'nombre',
                    'apellido',
                    'fecha_nacimiento',
                    'created_at',
                    'username' => [
                        'asc' => ['user.username' => SORT_ASC],
                        'desc' => ['user.username' => SORT_DESC],
                    ],
                    'genero_id' => [
                        'asc' => ['genero.nombre' => SORT_ASC],
                        'desc' => ['genero.nombre' => SORT_DESC],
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
            'perfil.id' => $this->id,
            'perfil.user_id' => $this->user_id,
            'perfil.genero_id' => $this->genero_id,
            'perfil.fecha_nacimiento' => $this->fecha_nacimiento,
        ]);

        $query->andFilterWhere(['like', 'perfil.nombre', $this->nombre])
            ->andFilterWhere(['like', 'perfil.apellido', $this->apellido])
            ->andFilterWhere(['like', 'user.username', $this->username]);

        return $dataProvider;
    }
}
