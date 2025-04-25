<?php

namespace backend\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\User;

/**
 * UserSearch representa el modelo detrás del formulario de búsqueda de `common\models\User`.
 */
class UserSearch extends User
{
    /**
     * Atributos personalizados para búsqueda
     * @var mixed
     */
    public $rolNombre;
    public $tipoUsuarioNombre;
    public $tipo_usuario_nombre;
    public $tipo_usuario_id;
    public $estadoNombre;
    public $perfilId;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'rol_id', 'estado_id', 'tipo_usuario_id'], 'integer'],
            [[
                'username',
                'email',
                'created_at',
                'updated_at',
                'rolNombre',
                'estadoNombre',
                'tipoUsuarioNombre',
                'perfilId',
                'tipo_usuario_nombre'
            ], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Crea una instancia del proveedor de datos con la consulta de búsqueda aplicada
     *
     * @param array $params
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = User::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        /**
         * Configuración de atributos para ordenamiento
         * Nota: Esto se configura antes del $this->load($params)
         */
        $dataProvider->setSort([
            'attributes' => [
                'id',
                'userIdLink' => [
                    'asc' => ['user.id' => SORT_ASC],
                    'desc' => ['user.id' => SORT_DESC],
                    'label' => 'Usuario'
                ],
                'userLink' => [
                    'asc' => ['user.username' => SORT_ASC],
                    'desc' => ['user.username' => SORT_DESC],
                    'label' => 'Usuario'
                ],
                'perfilLink' => [
                    'asc' => ['perfil.id' => SORT_ASC],
                    'desc' => ['perfil.id' => SORT_DESC],
                    'label' => 'Perfil'
                ],
                'rolNombre' => [
                    'asc' => ['rol.rol_nombre' => SORT_ASC],
                    'desc' => ['rol.rol_nombre' => SORT_DESC],
                    'label' => 'Rol'
                ],
                'estadoNombre' => [
                    'asc' => ['estado.estado_nombre' => SORT_ASC],
                    'desc' => ['estado.estado_nombre' => SORT_DESC],
                    'label' => 'Estado'
                ],
                'tipoUsuarioNombre' => [
                    'asc' => ['tipo_usuario.tipo_usuario_nombre' => SORT_ASC],
                    'desc' => ['tipo_usuario.tipo_usuario_nombre' => SORT_DESC],
                    'label' => 'Tipo Usuario'
                ],
                'created_at' => [
                    'asc' => ['created_at' => SORT_ASC],
                    'desc' => ['created_at' => SORT_DESC],
                    'label' => 'Fecha Creación'
                ],
                'email' => [
                    'asc' => ['email' => SORT_ASC],
                    'desc' => ['email' => SORT_DESC],
                    'label' => 'Email'
                ],
            ]
        ]);

        if (!($this->load($params) && $this->validate())) {
            // Carga las relaciones por defecto
            $query->joinWith(['rol'])
                ->joinWith(['estado'])
                ->joinWith(['perfil'])
                ->joinWith(['tipoUsuario']);

            return $dataProvider;
        }

        // Aplica los filtros de búsqueda
        $this->addSearchParameter($query, 'id');
        $this->addSearchParameter($query, 'username', true);
        $this->addSearchParameter($query, 'email', true);
        $this->addSearchParameter($query, 'rol_id');
        $this->addSearchParameter($query, 'estado_id');
        $this->addSearchParameter($query, 'tipo_usuario_id');
        $this->addSearchParameter($query, 'created_at');
        $this->addSearchParameter($query, 'updated_at');

        // Filtro por rol
        $query->joinWith(['rol' => function ($q) {
            $q->andFilterWhere(['=', 'rol.rol_nombre', $this->rolNombre]);
        }])

            // Filtro por estado
            ->joinWith(['estado' => function ($q) {
                $q->andFilterWhere(['=', 'estado.estado_nombre', $this->estadoNombre]);
            }])

            // Filtro por tipo de usuario
            ->joinWith(['tipoUsuario' => function ($q) {
                $q->andFilterWhere(['=', 'tipo_usuario.tipo_usuario_nombre', $this->tipoUsuarioNombre]);
            }])

            // Filtro por perfil
            ->joinWith(['perfil' => function ($q) {
                $q->andFilterWhere(['=', 'perfil.id', $this->perfilId]);
            }]);

        return $dataProvider;
    }

    /**
     * Método auxiliar para agregar parámetros de búsqueda
     * 
     * @param \yii\db\ActiveQuery $query
     * @param string $attribute
     * @param bool $partialMatch
     */
    protected function addSearchParameter($query, $attribute, $partialMatch = false)
    {
        if (($pos = strrpos($attribute, '.')) !== false) {
            $modelAttribute = substr($attribute, $pos + 1);
        } else {
            $modelAttribute = $attribute;
        }

        $value = $this->$modelAttribute;

        // Verificación más robusta para valores null o vacíos
        if ($value === null || $value === '') {
            return;
        }

        // Para uniones correctas de columnas
        $attribute = "user.$attribute";

        if ($partialMatch) {
            $query->andWhere(['like', $attribute, $value]);
        } else {
            $query->andWhere([$attribute => $value]);
        }
    }
}
