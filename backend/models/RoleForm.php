<?php

namespace backend\models;

use common\rbac\AuthItem;
use common\services\RbacService;
use Yii;
use yii\base\Model;
use yii\rbac\Role;

/**
 * Form Model delgado para crear y editar Roles con checkboxes.
 * Valida la entrada y delega toda la gestión de `DbManager` en `RbacService`.
 */
class RoleForm extends Model
{
    public const SCENARIO_CREATE = 'create';
    public const SCENARIO_UPDATE = 'update';

    public $label;
    public $description;
    public $permissions = [];

    private ?Role $_role = null;
    private RbacService $_rbacService;

    public function __construct(?Role $role = null, ?RbacService $rbacService = null, array $config = [])
    {
        $this->_role = $role;
        $this->_rbacService = $rbacService ?? new RbacService();

        if ($role === null) {
            $this->scenario = self::SCENARIO_CREATE;
            $this->permissions = [AuthItem::PERM_ACCESS_BACKEND];
        } else {
            $this->scenario = self::SCENARIO_UPDATE;
            $this->label = AuthItem::getRoleLabel($role->name);
            $this->description = (string) $role->description;
            $current = array_keys(Yii::$app->authManager->getPermissionsByRole($role->name));
            $this->permissions = array_values(array_intersect($current, array_keys(AuthItem::assignablePermissions())));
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

        try {
            $this->_role = $this->_rbacService->saveRole(
                $this->_role,
                (string) $this->label,
                (string) $this->description,
                (array) $this->permissions
            );

            return true;
        } catch (\DomainException $e) {
            $this->addError('label', $e->getMessage());
            return false;
        }
    }
}
