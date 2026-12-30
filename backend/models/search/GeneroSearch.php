<?php

namespace backend\models\search;

use common\models\Genero;
use common\models\Perfil;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Búsqueda de `Genero` con conteo precargado de perfiles en 1 sola consulta (cero N+1)
 * para habilitar UX preventiva en el botón Eliminar.
 */
class GeneroSearch extends Genero
{
    public function rules(): array
    {
        return [
            [['id'], 'integer'],
            [['nombre'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $subCount = Perfil::find()
            ->select('COUNT(*)')
            ->where('perfil.genero_id = genero.id');

        $query = Genero::find()
            ->select(['genero.*', 'perfilesCount' => $subCount]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_ASC]],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['genero.id' => $this->id])
            ->andFilterWhere(['like', 'genero.nombre', $this->nombre]);

        return $dataProvider;
    }
}
