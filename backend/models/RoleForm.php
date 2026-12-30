<?php

namespace backend\models;

use common\rbac\AuthItem;
use Yii;
use yii\base\Model;
use yii\helpers\Inflector;
use yii\rbac\Role;

/**
 * Form Model amigable para crear y editar Roles con checkboxes sobre `yii\rbac\DbManager`.
 * El cliente escribe un nombre legible (ej. "Cajero") y marca permisos en español;
 * internamente el slug y las relaciones en `auth_item` / `auth_item_child` se gestionan solos.
 */
class RoleForm extends Model
{
    public const SCENARIO_CREATE = 'create';
    public const SCENARIO_UPDATE = 'update';

    public $label;
    public $description;
    public $permissions = [];

    private ?Role $_role = null;

    public function __construct(?Role $role = null, array $config = [])
    {
        $this->_role = $role;

        if ($role === null) {
            $this->scenario = self::SCENARIO_CREATE;
            $this->permissions = [AuthItem::PERM_ACCESS_BACKEND];
        } else {
            $this->scenario = self::SCENARIO_UPDATE;
            $this->label = is_array($role->data) && !empty($role->data['label'])
                ? (string) $role->data['label']
                : $role->name;
            $this->description = (string) $role->description;
            $this->permissions = array_keys(Yii::$app->authManager->getPermissionsByRole($role->name));
            // Conservar solo permisos asignables en checkboxes (excluir permisos internos como manageOwnPerfil)
            $allowed = array_keys(AuthItem::assignablePermissions());
            $this->permissions = array_values(array_intersect($this->permissions, $allowed));
        }

        parent::__construct($config);
    }

    public function scenarios(): array
    {
        $scenarios = parent::scenarios();
        $attrs = ['label', 'description', 'permissions'];
        $scenarios[self::SCENARIO_CREATE] = $attrs;
        $scenarios[self::SCENARIO_UPDATE] = $attrs;

        return $scenarios;
    }

    public function isNewRecord(): bool
    {
        return $this->_role === null;
    }

    public function getRole(): ?Role
    {
        return $this->_role;
    }

    public function rules(): array
    {
        return [
            [['label', 'description'], 'trim'],
            [['label'], 'required'],
            [['label'], 'string', 'min' => 2, 'max' => 60],
            [['description'], 'string', 'max' => 255],
            [['permissions'], 'default', 'value' => []],
            [['permissions'], 'validatePermissions'],
        ];
    }

    public function validatePermissions(string $attribute): void
    {
        if (!is_array($this->permissions)) {
            $this->addError($attribute, 'Formato de permisos inválido.');
            return;
        }

        $valid = array_keys(AuthItem::assignablePermissions());
        foreach ($this->permissions as $perm) {
            if (!in_array($perm, $valid, true)) {
                $this->addError($attribute, 'Se seleccionó un permiso no válido.');
                return;
            }
        }
    }

    public function attributeLabels(): array
    {
        return [
            'label' => Yii::t('app', 'Nombre del Rol'),
            'description' => Yii::t('app', 'Descripción'),
            'permissions' => Yii::t('app', 'Permisos del Rol'),
        ];
    }

    public function save(): bool
    {
        if (!$this->validate()) {
            return false;
        }

        $auth = Yii::$app->authManager;

        if ($this->_role !== null && in_array($this->_role->name, AuthItem::protectedRoles(), true)) {
            $this->addError('label', 'El rol de Super Administrador está protegido y no puede modificarse.');
            return false;
        }

        // Si marca algún permiso administrativo, garantizar acceso al panel
        $selected = array_values(array_unique((array) $this->permissions));
        if (!empty($selected) && !in_array(AuthItem::PERM_ACCESS_BACKEND, $selected, true)) {
            $selected[] = AuthItem::PERM_ACCESS_BACKEND;
        }

        if ($this->_role === null) {
            $slug = $this->generateUniqueSlug((string) $this->label);
            $role = $auth->createRole($slug);
            $role->description = (string) $this->description;
            $role->data = ['label' => (string) $this->label];
            $auth->add($role);
            $this->_role = $role;
        } else {
            $role = $this->_role;
            $role->description = (string) $this->description;
            $role->data = ['label' => (string) $this->label];
            $auth->update($role->name, $role);
            $auth->removeChildren($role);
        }

        foreach ($selected as $permName) {
            $perm = $auth->getPermission($permName);
            if ($perm !== null) {
                $auth->addChild($this->_role, $perm);
            }
        }

        return true;
    }

    private function generateUniqueSlug(string $label): string
    {
        $base = Inflector::slug($label, '_');
        if ($base === '') {
            $base = 'rol';
        }
        $base = substr($base, 0, 50);

        $auth = Yii::$app->authManager;
        $candidate = $base;
        $i = 2;
        while ($auth->getRole($candidate) !== null || $auth->getPermission($candidate) !== null) {
            $candidate = $base . '_' . $i;
            $i++;
        }

        return $candidate;
    }
}
