<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\helpers\Console;

/**
 * Inspección rápida del estado de RBAC (`yii\rbac\DbManager`) desde consola.
 */
class RbacController extends Controller
{
    /**
     * Muestra roles, permisos y reglas registrados en authManager.
     *
     * Uso: php yii rbac/summary
     */
    public function actionSummary(): int
    {
        $auth = Yii::$app->authManager;

        $this->stdout("=== ROLES ===\n", Console::BOLD, Console::FG_CYAN);
        foreach ($auth->getRoles() as $role) {
            $children = array_keys($auth->getChildren($role->name));
            $this->stdout(" - {$role->name}: {$role->description}\n", Console::FG_GREEN);
            if ($children) {
                $this->stdout("   Hijos: " . implode(', ', $children) . "\n");
            }
        }

        $this->stdout("\n=== PERMISOS ===\n", Console::BOLD, Console::FG_CYAN);
        foreach ($auth->getPermissions() as $perm) {
            $rule = $perm->ruleName ? " [Regla: {$perm->ruleName}]" : '';
            $this->stdout(" - {$perm->name}{$rule}: {$perm->description}\n");
        }

        $this->stdout("\n=== REGLAS ===\n", Console::BOLD, Console::FG_CYAN);
        foreach ($auth->getRules() as $rule) {
            $this->stdout(" - {$rule->name} (" . get_class($rule) . ")\n");
        }

        return ExitCode::OK;
    }
}
