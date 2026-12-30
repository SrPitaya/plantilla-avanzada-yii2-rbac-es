<?php

namespace common\rbac;

use common\models\TipoUsuario;
use common\models\User;
use yii\rbac\Rule;

/**
 * Regla RBAC nativa que verifica que el usuario tenga membresía de pago
 * (y, si se proporciona `$params['model']`, que además sea su propietario).
 */
class PaidUserRule extends Rule
{
    public $name = 'isPaidUser';

    /**
     * {@inheritdoc}
     */
    public function execute($user, $item, $params)
    {
        if (empty($user)) {
            return false;
        }

        if (isset($params['model'], $params['model']->user_id) && (int) $params['model']->user_id !== (int) $user) {
            return false;
        }

        $identity = User::find()
            ->with('tipoUsuario')
            ->where(['id' => $user, 'status' => User::STATUS_ACTIVE])
            ->one();

        if ($identity === null || $identity->tipoUsuario === null) {
            return false;
        }

        return $identity->tipoUsuario->codigo === TipoUsuario::CODIGO_PAGO;
    }
}
