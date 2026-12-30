<?php

namespace common\rbac;

use yii\rbac\Rule;

/**
 * Regla RBAC nativa de Yii 2 que verifica que el usuario autenticado
 * sea el propietario del modelo pasado en `$params['model']`.
 */
class OwnerRule extends Rule
{
    public $name = 'isOwner';

    /**
     * {@inheritdoc}
     */
    public function execute($user, $item, $params)
    {
        if (!isset($params['model']) || !isset($params['model']->user_id)) {
            return false;
        }

        return (int) $params['model']->user_id === (int) $user;
    }
}
