<?php

namespace backend\i18n;

use common\i18n\Formatter;
use common\models\Perfil;
use common\models\User;
use yii\bootstrap5\Html;

/**
 * Formatter específico del panel administrativo (`backend`).
 *
 * Extiende `common\i18n\Formatter` manteniendo las rutas administrativas (`/user/view`,
 * `/perfil/view`) y etiquetas del panel aisladas del módulo compartido `common`.
 */
class AdminFormatter extends Formatter
{
    /**
     * Formatea un `User` como enlace seguro a `/user/view` si `$asLink` es verdadero,
     * o como texto codificado si el actor no tiene permiso `viewUsers`.
     */
    public function asUserLink(?User $user, bool $asLink = false): string
    {
        if ($user === null) {
            return $this->nullDisplay;
        }

        $username = Html::encode($user->username);

        return $asLink ? Html::a($username, ['/user/view', 'id' => $user->id]) : $username;
    }

    /**
     * Formatea un `Perfil` como enlace seguro a `/perfil/view` si `$asLink` es verdadero,
     * o como texto codificado si el actor no tiene permiso `viewPerfiles`.
     */
    public function asPerfilLink(?Perfil $perfil, bool $asLink = false): string
    {
        if ($perfil === null) {
            return $this->nullDisplay;
        }

        $fullName = Html::encode($perfil->getNombreCompleto());

        return $asLink ? Html::a($fullName, ['/perfil/view', 'id' => $perfil->id]) : $fullName;
    }

    /**
     * Formatea el título de un rol en el listado RBAC con insignia "Sistema" si está protegido.
     *
     * @param array{label?: string, isProtected?: bool}|string|null $value
     */
    public function asRoleTitle($value): string
    {
        if ($value === null || $value === '') {
            return $this->nullDisplay;
        }

        if (is_array($value)) {
            $label = (string) ($value['label'] ?? '');
            $isProtected = !empty($value['isProtected']);
        } else {
            $label = (string) $value;
            $isProtected = false;
        }

        $html = Html::tag('strong', Html::encode($label));
        if ($isProtected) {
            $html .= ' ' . Html::tag('span', 'Sistema', ['class' => 'badge bg-secondary ms-1']);
        }

        return $html;
    }
}
