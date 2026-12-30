<?php

namespace backend\models\search;

use common\models\TipoUsuario;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Modelo de búsqueda para `common\models\TipoUsuario`.
 */
class TipoUsuarioSearch extends TipoUsuario
{
    public function rules(): array
    {
        return [
            [['id'], 'integer'],
            [['codigo', 'nombre'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = TipoUsuario::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_ASC]],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['id' => $this->id])
            ->andFilterWhere(['like', 'codigo', $this->codigo])
            ->andFilterWhere(['like', 'nombre', $this->nombre]);

        return $dataProvider;
    }
}
