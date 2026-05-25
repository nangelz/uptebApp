# UPTEB App

## ¿Qué es este proyecto?
UPTEB App es una aplicación web hecha con PHP y MySQL que permite:
- Registrar usuarios nuevos.
- Iniciar sesión con usuario y contraseña.
- Mostrar panel de administrador con lista de usuarios.
- Mostrar panel de usuario común con información personal.
- Administrar estados de usuarios (activo/inactivo).
- Guardar preguntas de seguridad para cada usuario.

Esta aplicación está diseñada para trabajar en un servidor local o en un servidor compartido compatible con PHP y MySQL.

## Estructura principal del proyecto

- `index.php`: Página principal donde las personas pueden iniciar sesión o registrarse.
- `autoload.php`: Carga automática de configuraciones, clases y funciones necesarias.
- `header.php`: Parte del sitio que muestra estilos y enlaces comunes para páginas públicas.
- `headeriu.php`: Encabezado para usuarios registrados que evita el acceso directo sin inicio de sesión.
- `admin/header.php`: Encabezado y menú lateral para usuarios con rol de administrador.
- `controller/`: Carpeta con archivos que procesan formularios y acciones del usuario.
- `class/`: Carpeta con clases PHP que manejan la base de datos, sesiones y seguridad.
- `functions/`: Funciones auxiliares como cerrar sesión o actualizar estado de usuario.
- `db/`: Archivos de conexión a la base de datos y respaldo/importación de SQL.
- `assets/`: Archivos de estilo CSS, imágenes y JavaScript.

## Cómo funciona la aplicación

1. El visitante llega a `index.php`.
2. Puede iniciar sesión o registrarse.
3. Si inicia sesión como administrador, va a `admin/dashboard.php`.
4. Si inicia sesión como usuario normal, va a `user/iu.php`.
5. El administrador puede ver todos los usuarios y cambiar su estado.
6. El usuario puede ver su perfil y configurar preguntas de seguridad.

## Configuración necesaria

1. Copia la carpeta del proyecto a tu servidor PHP.
2. Crea una base de datos MySQL llamada `uptebapp`.
3. Revisa el archivo `db/config.php` y ajusta los valores si tu servidor usa otro usuario o contraseña:
   - `DB_HOST`: dirección del servidor MySQL.
   - `DB_NAME`: nombre de la base de datos.
   - `DB_USER`: usuario de MySQL.
   - `DB_PASSWORD`: contraseña de MySQL.
   - `DB_CHARSET`: juego de caracteres (por defecto `utf8mb4`).
4. Importa la estructura de la base de datos si tienes un archivo SQL de respaldo.

## Uso básico

- Para registrar un usuario nuevo, llena el formulario de la sección "Registrar" en `index.php`.
- Para iniciar sesión, usa el formulario de la sección "Iniciar sesión".
- Si se inicia sesión con un usuario administrador, se mostrará el panel de administración.
- Si se inicia sesión con un usuario normal, se mostrará el panel de usuario.

## Detalle de roles

- `Administrador` (rol 1): puede ver y editar usuarios, cambiar estados y administrar la base de datos.
- `Usuario` (rol 2): puede ver su propio perfil y preguntas de seguridad.

## Estilos y CSS

- `assets/css/style.css`: estilos para la página de inicio de sesión y registro.
- `assets/css/style2.css`: estilos generales del panel, la barra lateral y el contenido principal.
- `assets/css/dashboard.css`: estilos de navegación y sidebar del administrador.
- `assets/css/perfil.css`: estilos de la tarjeta de perfil de usuario.
- `assets/css/switch.css`: estilos para los interruptores tipo toggle.

## JavaScript

- `assets/js/change.js`: controla el cambio entre los formularios de inicio de sesión y registro.
- `assets/js/script.js`: controla el menú lateral, el modo oscuro y el comportamiento responsivo.
- `assets/js/stast.js`: genera un gráfico de ejemplo para la página de estadísticas.

## Archivos más importantes para entender la lógica

- `db/conect.php`: Crea la conexión con la base de datos.
- `functions/security.php`: Tiene funciones para limpiar texto y encriptar contraseñas.
- `class/User.php`: Crea, actualiza y borra usuarios.
- `class/security.php`: Valida inicio de sesión, controla intentos y estado de usuarios.
- `controller/register_user.php`: Recibe datos de registro y guarda el usuario.
- `controller/verify.php`: Recibe datos de inicio de sesión y valida el acceso.
- `functions/logout.php`: Cierra la sesión del usuario.
- `functions/process_status_user.php`: Cambia el estado activo/inactivo de un usuario.
- `db/importar.php`: Importa un archivo `.sql` para crear o restaurar la base de datos.
- `db/respaldo.php`: Crea un archivo de respaldo `.sql` con la estructura y los datos actuales.
- `db/delete.php`: Borra la base de datos definida en `db/config.php`.
- `functions/pdf.php`: Genera un PDF de ejemplo para descargar.
- `functions/select.php`: Construye una tabla HTML con la lista de usuarios desde la base de datos.
- `assets/js/change.js`: Controla la animación entre los formularios de inicio de sesión y registro.
- `assets/js/script.js`: Controla el menú lateral, el modo oscuro y el comportamiento responsivo.
- `assets/js/stast.js`: Dibuja un gráfico de ejemplo en las páginas de estadísticas.
- `class/forgot-pass.php`: Clase de recuperación de contraseña con lógica heredada.

## Cómo saber si la aplicación está funcionando

- Abre el proyecto en tu navegador.
- Ve a `index.php`.
- Si muestra los formularios de registro e inicio de sesión, el sitio está funcionando.
- Si puedes iniciar sesión y te redirige a un panel, el flujo principal está correcto.

## Recomendaciones para futuras mejoras

- Usar `composer` para cargar dependencias si se agregan librerías.
- Separar la lógica de presentación y la lógica de negocio en diferentes archivos.
- Añadir mensajes de error más claros para el usuario.
- Añadir protección contra CSRF en los formularios.
- Usar plantillas o un micro-framework si se desea escalar el proyecto.

## Cobertura de la documentación

- Se agregaron comentarios explicativos a los archivos PHP principales del proyecto.
- Se documentaron los estilos CSS usados en la aplicación.
- Se explicaron los scripts JavaScript clave.
- Se documentaron herramientas de base de datos como respaldo, importación y borrado.
- No se documentaron línea por línea los archivos de librerías externas (`functions/fpdf/`) porque son dependencias externas.

## Notas para personas sin conocimiento en programación

- PHP es el lenguaje que ejecuta el sitio en el servidor.
- MySQL es la base de datos que guarda los usuarios.
- HTML y CSS son los lenguajes que muestran las páginas en el navegador.
- El archivo `autoload.php` carga todo lo necesario antes de mostrar cada página.
- Las carpetas separan lo que hace cada parte de la aplicación.

---