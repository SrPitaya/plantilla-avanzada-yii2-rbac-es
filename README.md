# Plantilla Avanzada Yii2 RBAC Universal ES

Plantilla moderna, limpia y **universal** sobre **[Yii 2 Advanced Project Template](https://www.yiiframework.com/)**, diseñada para adaptarse a cualquier negocio real (Punto de Venta, Clínica, Inventario, Agencia o Portal Web):

- **`frontend/` (Cara Pública):** Landing, catálogo o exhibición abierta al público, sin perfiles ni planes de suscripción forzados.
- **`backend/` (Operación Interna de la Empresa):** Todos los trabajadores del negocio (Dueño, Administrador, Operador, Cajero, Almacenista, etc.) entran aquí y ven **únicamente** los módulos autorizados para su rol, además de su propio **Mi Perfil**.
- **`common/` (Núcleo Compartido):** Entidades compartidas (`User`, `Perfil`, `Genero`), reglas RBAC (`OwnerRule`) y caché RBAC compartida (`@common/runtime/cache`).
- **`console/` (CLI):** Migraciones unificadas (`@console/migrations` + `@yii/rbac/migrations`) y comandos para crear el Super Administrador inicial sin tocar PHPMyAdmin.

---

## RBAC Universal y Amigable (Motor Nativo + Checkboxes en Español)

Por debajo corre el **`yii\rbac\DbManager`** oficial de Yii 2 (4 tablas `auth_*`, con caché compartida y cero reinventar la rueda), y por encima ofrece una pantalla **`/rbac`** pensada para cualquier cliente final:

- Crea, edita y elimina puestos personalizados (ej. *Cajero*, *Almacenista*, *Soporte*) desde la web **marcando casillas (checkboxes) agrupadas por módulo**.
- Los roles nuevos aparecen **al instante** en el formulario de **Usuarios** y aplican sus permisos reales de inmediato.
- Todo trabajador con acceso al panel puede gestionar **únicamente su propio perfil** desde **Mi Perfil** (`/perfil/mi-perfil`), protegido con la regla nativa `common\rbac\OwnerRule`.
- Para añadir un nuevo módulo de negocio en el futuro (ej. *Ventas / POS*), basta con agregar sus permisos en `common\rbac\AuthItem::permissionGroups()` y registrarlos por migración: aparecen automáticamente en los checkboxes de `/rbac`.

---

## Requisitos

- PHP **8.0 – 8.4**
- Composer **2.x**
- MySQL **8.0 / 8.4** (o MariaDB equivalente)

---

## Instalación Local Paso a Paso

```bash
git clone https://github.com/SrPitaya/plantilla-avanzada-yii2-rbac-es.git
cd plantilla-avanzada-yii2-rbac-es
composer install
php init --env=Development --overwrite=All
```

Configura tu conexión a la base de datos `yiirbaces` (`utf8mb4_unicode_ci`) en `common/config/main-local.php` y ejecuta:

```bash
# Crea las 4 tablas oficiales de RBAC + user, genero, perfil + roles y permisos base
php yii migrate

# Crea tu Super Administrador inicial desde terminal
php yii user/create-admin superadmin superadmin@example.com Password123!

# (Opcional) Audita roles, permisos y reglas desde CLI
php yii rbac/summary
```

Levanta Frontend y Backend en dos terminales:

```bash
# Frontend — Sitio Público (http://127.0.0.1:8080)
php yii serve 127.0.0.1:8080 --docroot=@frontend/web

# Backend — Panel Interno (http://127.0.0.1:8081)
php yii serve 127.0.0.1:8081 --docroot=@backend/web
```

---

## Pruebas Automatizadas (Codeception)

```bash
php yii_test migrate --interactive=0
php vendor/bin/codecept run
```

---

## Licencia

BSD-3-Clause — Basado en [Yii 2 Advanced Project Template](https://www.yiiframework.com/).
