<p align="center" style="animation: fadeIn 2s;">
    <a href="https://github.com/yiisoft" target="_blank">
        <img src="https://avatars0.githubusercontent.com/u/993323" height="100px" style="animation: bounce 2s infinite;">
    </a>
    <h1 align="center" style="animation: slideIn 1.5s;">🌱 Plantilla Avanzada Yii2 RBAC ES 🚀</h1>
    <br>
</p>

<style>s
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}
@keyframes slideIn {
    from { transform: translateX(-100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
</style>

# 📖 Descripción

Se usó como base **La Plantilla Avanzada de Proyecto Yii2** — un esqueleto potente para aplicaciones web complejas de múltiples niveles [Yii2 Framework](https://www.yiiframework.com/).

[![Última versión estable](https://img.shields.io/packagist/v/yiisoft/yii2-app-advanced.svg)](https://packagist.org/packages/yiisoft/yii2-app-advanced)
[![Total de descargas](https://img.shields.io/packagist/dt/yiisoft/yii2-app-advanced.svg)](https://packagist.org/packages/yiisoft/yii2-app-advanced)
[![Build Status](https://github.com/yiisoft/yii2-app-advanced/workflows/build/badge.svg)](https://github.com/yiisoft/yii2-app-advanced/actions?query=workflow%3Abuild)

Pero esta version está personalizada por **SrPitaya** incluye un sistema de **Control de Acceso basado en Roles (RBAC)**, inspirado sino es que copiado del libro  **["Yii2 Para Principiantes"](https://leanpub.com/yii2paraprincipiantes)** — traducción al español realizada por **Víctor Hugo García** del original de **Bill Keck**. ¡Muchas gracias a ellos 2! 🙌

# 🗂️ Estructura del Proyecto

El proyecto está organizado en tres secciones principales:

- **Frontend** 🌐: Carita bonita del sitio web (lo que ve el usuario).
- **Backend** 🔧: Área secreta de administración (donde pasa la magia de verdad).
- **Consola** 🖥️: Aplicaciones de línea de comandos (las migraciones iniciales viven aquí).

# ✨ Características Principales

- 🔐 Sistema RBAC para gestionar usuarios, roles y permisos.
- 🤝 Ideal para entornos de desarrollo en equipo

# 📚 Documentación de la Plantilla Avanzada Base

Consulta la guía oficial en [docs/guide/README.md](docs/guide/README.md).  
(La verdad yo no la leí pero tu si deberias 😜)

# 🔧 Herramientas Usadas (¡y que te recomiendo usar!)

- PHP **8.3.14** 🐘
- MySQL **9.1.0** 🐬
- Composer **2.8.6** 📦
- Base de datos con **utf8mb4_unicode_ci**
- Wampserver **3.3.7**

> *Puedes usar otras versiones o herramientas... pero no me hago responsable si no te funciona nada jajaja*

# 🚀 Instalación Local Paso a Paso

**Si usas Wampserver**, abre tu terminal favorita (Git Bash recomendado 💻) o entra directo desde tu Explorador de Archivos:

```bash
cd /c/wamp64/www
```

Clona este proyecto:

```bash
git clone https://github.com/tu-usuario/tu-repositorio.git
```

Una vez clonado, mete este comando:

```bash
composer install
```

✅ **Crea tu base de datos** (de preferencia llámala `yiirbaces`)  
✅ **Usa la collation** `utf8mb4_unicode_ci` (la misma que yo usé, no inventes).

Ya con la DB y el proyecto en su sitio, **inicializa la aplicación**:

```bash
php init
```

Selecciona `0` ➡️ "Desarrollo" cuando te pregunte el entorno.

Ahora, configura tu conexión a la base de datos en el archivo `common/config/main-local.php`, así:

```php
'db' => [
    'class' => \yii\db\Connection::class,
    'dsn' => 'mysql:host=localhost;dbname=yiirbaces',
    'username' => 'tuusername',
    'password' => 'tupassword',
    'charset' => 'utf8mb4',
],
```

🛠️ Luego viene el momento de la verdad: ejecuta las migraciones:

```bash
php yii migrate
```

# 🌐 Acceso en el Navegador

Si todo ha salido bien (y **encendiste Wampserver**, ¡no olvides prenderlo, por favor!), ahora puedes acceder a tu aplicación en el navegador:

- **Frontend**:
    ```bash
    http://localhost/yiirbac258B/frontend/web/index.php
    ```

- **Backend**:
    ```bash
    http://localhost/yiirbac258B/backend/web/index.php
    ```

### 🔑 Configuración de Usuarios

Una vez dentro, **Registra usuarios** directo del sistema y modifica directamente sus roles, estados y tipos directamente desde tu administrador de base de datos (en **HeidiSQL**, **Workbench**, **PHPMyAdmin** o donde quieras te otorgo el libre albedrio).

#### Ejemplo:
- Crea un usuario **root** con el siguiente setup:
  - **Rol**: SuperUsuario
  - **Estado**: Activo
  - **Tipo Usuario**:  Pago

Con este usuario, podrás acceder a todas las áreas y hacer pruebas sin restricciones

### 💡 ¡Ahora, a Testear!

Con esto listo, prueba diferentes configuraciones y verifica que todo funcione como esperas.

# ✍️ Nota Final 

Recuerda: este proyecto puedes **destruirlo, modificarlo y adaptarlo** a tu estilo, pero seguirá siendo **una base sólida** para continuar con tu modelo de negocios y generar...

<div style="text-align: center; font-size: 34px; font-weight: bold; color: #27ae60; margin: 40px 0; animation: pulse 2s infinite;">
  💸 ¡CASH! 💸<br>
  🤑🤑🤑🤑🤑🤑
</div>

<style>
@keyframes pulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.1); }
  100% { transform: scale(1); }
}
</style>

Si te sirvió, ¡déja una estrella ⭐ y compartelo!


<p align="center" style="font-size: 20px; font-weight: bold; color:rgb(255, 255, 255);">
  Hecho con ❤️ y dedicación para la comunidad Yii2 en español
</p>