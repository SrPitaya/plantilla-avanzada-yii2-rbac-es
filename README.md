# Plantilla Avanzada Yii2 RBAC ES

Base moderna para aplicaciones web construidas sobre **[Yii 2 Advanced Project Template](https://www.yiiframework.com/)** en español, modernizada siguiendo la documentación oficial de Yii 2.

---

## Características Principales

- **RBAC Nativo de Yii 2 (`yii\rbac\DbManager`):**
  - Usa las 4 tablas oficiales (`auth_rule`, `auth_item`, `auth_item_child`, `auth_assignment`) con caché habilitada.
  - Jerarquía de roles: `superAdmin` → `admin` → `usuario`.
  - Reglas nativas `yii\rbac\Rule`:
    - `common\rbac\OwnerRule`: valida propiedad del recurso (`$model->user_id === $user`).
    - `common\rbac\PaidUserRule`: valida membresía de pago (`tipo_usuario.codigo = 'pago'`) + propiedad.
- **Arquitectura de Capas Limpia (`yii2-app-advanced`):**
  - `common\models`: `User`, `Perfil`, `Genero`, `TipoUsuario`, `LoginForm` (sin dependencias hacia `frontend` o `backend`, sin HTML en modelos).
  - `backend\models\UserForm`: Form Model dedicado con creación segura de contraseñas y protección contra escalación de privilegios.
  - `backend\controllers\BaseAdminController`: `AccessControl` y `VerbFilter` centralizados sin duplicación.
- **Vistas 100% Nativas de Yii 2 (`yiisoft/yii2-bootstrap5`):**
  - `ActiveForm`, `NavBar`, `Nav`, `Breadcrumbs`, `Alert`, `Tabs`, `LinkPager`, `GridView` con filtros inline y `Pjax`, `DetailView` y selector de fecha HTML5 nativo (`input('date')`, sin `yii2-jui`).
- **Flujo Completo de Autenticación:**
  - Registro (`STATUS_INACTIVE`) → verificación de correo (`VerifyEmailForm` + `ResendVerificationEmailForm`) → activación (`STATUS_ACTIVE`) + asignación automática del rol `usuario`.
- **Comandos de Consola Oficiales (sin editar PHPMyAdmin a mano):**
  - `php yii user/create-admin <username> <email> <password>`
  - `php yii user/assign-role <username> <usuario|admin|superAdmin>`
  - `php yii rbac/summary`

---

## Requisitos

- PHP **8.0 – 8.4**
- Composer **2.x**
- MySQL **8.0 / 8.4** (o MariaDB equivalente)

---

## Instalación Local Paso a Paso

### 1. Clonar e instalar dependencias

```bash
git clone https://github.com/SrPitaya/plantilla-avanzada-yii2-rbac-es.git
cd plantilla-avanzada-yii2-rbac-es
composer install
```

### 2. Inicializar el entorno

```bash
php init --env=Development --overwrite=All
```

### 3. Crear la base de datos y configurar `common/config/main-local.php`

Crea la base de datos `yiirbaces` (con `utf8mb4_unicode_ci`) y configura la conexión en `common/config/main-local.php`:

```php
'db' => [
    'class' => \yii\db\Connection::class,
    'dsn' => 'mysql:host=127.0.0.1;dbname=yiirbaces',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
],
```

### 4. Ejecutar migraciones (incluye tablas oficiales de RBAC)

`console/config/main.php` integra automáticamente `@yii/rbac/migrations`, así que un solo comando crea tanto las tablas RBAC oficiales como las de la aplicación e inicializa los roles y permisos:

```bash
php yii migrate
```

### 5. Crear el primer Super Administrador desde consola

```bash
php yii user/create-admin superadmin superadmin@example.com Password123!
```

Puedes auditar la jerarquía RBAC en cualquier momento con:

```bash
php yii rbac/summary
```

### 6. Ejecutar en local

En dos terminales:

```bash
# Frontend (http://127.0.0.1:8080)
php yii serve --docroot=@frontend/web --port=8080

# Backend (http://127.0.0.1:8081)
php yii serve --docroot=@backend/web --port=8081
```

*(Si despliegas en otro dominio o puerto, configura `frontendHostInfo` y `backendHostInfo` en `common/config/params-local.php` para que `urlManagerFrontend` y `urlManagerBackend` generen los enlaces automáticamente.)*

---

## Pruebas Automatizadas (Codeception)

1. Crea la base de datos `yiirbaces_test` y configúrala en `common/config/test-local.php`.
2. Ejecuta las migraciones en el entorno de pruebas:
   ```bash
   php yii_test migrate --interactive=0
   ```
3. Corre la suite completa:
   ```bash
   vendor/bin/codecept run
   ```

---

## Licencia

BSD-3-Clause — Basado en [Yii 2 Advanced Project Template](https://github.com/yiisoft/yii2-app-advanced).
