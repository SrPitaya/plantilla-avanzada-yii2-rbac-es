# Plantilla Avanzada Yii2 RBAC ES

Plantilla base construida sobre **[Yii 2 Advanced Project Template](https://www.yiiframework.com/)** (Yii 2.0.56, Bootstrap 5) con control de acceso basado en roles (**RBAC**) nativo de Yii 2, interfaz de gestión en español y arquitectura desacoplada lista para proyectos administrativos.

## Arquitectura

La aplicación respeta la separación oficial de capas de Yii 2 Advanced:

| Directorio | Responsabilidad |
| --- | --- |
| `frontend/` | Portal público (landing, catálogo o sitio informativo). El registro público crea cuentas inactivas sin permisos internos. |
| `backend/` | Panel operativo interno para el personal de la organización. Incluye gestión de usuarios, roles, perfiles, catálogo de géneros y la vista **Mi Perfil**. |
| `common/` | Núcleo compartido: modelos (`User`, `Perfil`, `Genero`, `AuthAssignment`), consultas (`ActiveQuery`), servicios (`UserService`, `RbacService`, `PerfilService`), catálogo RBAC (`AuthItem`, `OwnerRule`), formateador (`Formatter`) y caché compartida (`@common/runtime/cache`). |
| `console/` | Migraciones unificadas (`@console/migrations` y `@yii/rbac/migrations`) y comandos CLI de administración. |

En `backend/` se alojan los componentes exclusivos del panel: `AdminFormatter`, `DataColumn` (Bootstrap 5), `AdminNavbar` y `DashboardService`.

## Sistema RBAC

- **Motor nativo:** utiliza `yii\rbac\DbManager` con sus cuatro tablas oficiales (`auth_rule`, `auth_item`, `auth_item_child`, `auth_assignment`) y caché compartida entre aplicaciones.
- **Gestión visual (`/rbac`):** permite crear, editar y eliminar roles personalizados mediante casillas agrupadas por módulo. El rol `superAdmin` está protegido contra modificación y eliminación, y no se permite eliminar roles con usuarios asignados.
- **Propiedad de datos:** la regla `common\rbac\OwnerRule` restringe el permiso `manageOwnPerfil` para que cada usuario administre únicamente su propio perfil.
- **Roles base:** `superAdmin`, `admin` y `operador` (creados en la migración `m261229_000004_init_rbac`).
- **Extensibilidad:** para incorporar un nuevo módulo de negocio, basta con declarar sus permisos en `common\rbac\AuthItem::permissionGroups()` y registrarlos mediante migración. Aparecerán automáticamente en el formulario de `/rbac`.

## Esquema de Base de Datos

El proyecto incluye **7 tablas**:

- `user` (estado estándar `0` eliminado, `9` inactivo, `10` activo y timestamps UNIX)
- `genero` (catálogo)
- `perfil` (relación 1:1 con `user` y N:1 con `genero`)
- `auth_rule`, `auth_item`, `auth_item_child`, `auth_assignment` (oficiales de Yii 2 RBAC)

## Requisitos

- PHP **8.0 – 8.4**
- Composer **2.x**
- MySQL **8.0 / 8.4** (o MariaDB equivalente)

## Instalación Local

```bash
git clone https://github.com/SrPitaya/plantilla-avanzada-yii2-rbac-es.git
cd plantilla-avanzada-yii2-rbac-es
composer install
php init --env=Development --overwrite=All
```

Configura las credenciales de base de datos (`utf8mb4_unicode_ci`) en `common/config/main-local.php` y ejecuta:

```bash
# Ejecuta las migraciones de la aplicación y de Yii 2 RBAC
php yii migrate

# Crea el usuario Super Administrador inicial
php yii user/create-admin superadmin superadmin@example.com Password123!
```

Para iniciar ambos entornos en desarrollo:

```bash
# Sitio público (http://127.0.0.1:8080)
php yii serve 127.0.0.1:8080 --docroot=@frontend/web

# Panel interno (http://127.0.0.1:8081)
php yii serve 127.0.0.1:8081 --docroot=@backend/web
```

## Comandos CLI Disponibles

| Comando | Descripción |
| --- | --- |
| `php yii user/create-admin <usuario> <correo> <contraseña>` | Crea un usuario activo con rol `superAdmin`. |
| `php yii user/assign-role <usuario> <rol>` | Reemplaza el rol RBAC de un usuario existente. |
| `php yii rbac/summary` | Lista los roles, permisos y reglas registrados en `authManager`. |

## Pruebas Automatizadas

Configura la base de datos de pruebas en `common/config/test-local.php` y ejecuta:

```bash
php yii_test migrate --interactive=0
php vendor/bin/codecept run
```

La suite cubre pruebas unitarias y funcionales en `common/`, `backend/` y `frontend/`.

## Licencia

BSD-3-Clause — Basado en [Yii 2 Advanced Project Template](https://www.yiiframework.com/).
