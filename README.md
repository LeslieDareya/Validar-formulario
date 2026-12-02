# AgendaWeb

Aplicación web de agenda personal para organizar y administrar eventos y actividades diarias de forma sencilla. Está pensada para usuarios que necesitan registrar sus eventos, consultarlos rápidamente, filtrarlos por título, descripción o categoría, editarlos o eliminarlos, y consultar sus datos en formato JSON.

## Funcionalidades principales

- **Autenticación de usuarios:** registro de nuevas cuentas (`registro.php` / `registrar.php`), inicio de sesión (`login.php`) y cierre de sesión (`logout.php`).
- **Gestión de eventos (CRUD):** crear, listar, editar (`editar.php`) y borrar (`borrar.php`) eventos asociados a la cuenta del usuario.
- **Búsqueda y filtrado:** búsqueda de eventos por texto (título o descripción) y filtro por categoría.
- **Exportación / consulta de datos JSON:** endpoint en `api.php` para obtener los eventos en formato JSON.

## Tecnologías

- **Backend:** PHP
- **Base de datos:** MySQL
- **Frontend:** HTML5, CSS3 (`estilos.css`)
- **Despliegue:** DomCloud

## Cómo correrla

1. **Crear la base de datos con el script SQL:**
   Importa el script principal de la base de datos (`db.sql`) en tu instancia de MySQL (y, si aplica en tu entorno, revisa los scripts correspondientes en el repositorio).

2. **Configurar `conexion.php` (no se versiona):**
   Crea o configura el archivo `conexion.php` con los datos de conexión a tu base de datos MySQL (host, nombre de la base de datos, usuario y contraseña). Este archivo está excluido en `.gitignore` para no subir credenciales al repositorio.

3. **Abrir la URL pública:**
   Sube el proyecto al servidor o despliega en DomCloud y abre la URL pública en el navegador para registrarte, iniciar sesión y comenzar a usar la aplicación.
