# Despliegue de MENU

## Decisión actual

La primera entrega debe ser **una instalación y una base de datos por restaurante**. El código todavía no implementa aislamiento multiempresa; no compartas una misma instalación entre clientes. Cada instancia tiene sus propios usuarios, pedidos, carta, fotos, dominio, claves y copias de seguridad. Para empezar, usa un VPS por cliente; el Compose de producción publica Caddy en los puertos 80/443 y no está pensado para ejecutar varias instalaciones de producción en el mismo servidor.

El stack incluido usa Docker Compose, MariaDB y Caddy para HTTPS. La aplicación usa exclusivamente el controlador PDO MySQL, compatible con MySQL y MariaDB; la configuración y el esquema de producción están preparados para MariaDB.

## Orden recomendado

1. **Prueba gratis:** usa Docker local con datos ficticios. Si necesitas compartir una URL, elige un plan gratuito que admita Docker, base de datos y almacenamiento persistentes; puede dormir, limitar recursos o borrar datos. Si no garantiza persistencia, no subas fotos reales ni lo uses para operar el restaurante.
2. **Contrata un VPS pequeño** con disco persistente y una región cercana a los usuarios. Ejecuta la aplicación y MariaDB en el mismo servidor; así evitas viajes lentos entre regiones. No abras el puerto de la base de datos a Internet.
3. **Prepara dominio y firewall:** apunta un registro DNS `A` al servidor y permite los puertos 80/443. Restringe SSH; no publiques el puerto 3306.
4. **Configura secretos:** en el servidor copia `.env.example` a `.env`, establece un `COMPOSE_PROJECT_NAME` único y reemplaza el dominio, usuario, correo y las tres contraseñas por valores únicos. No subas `.env` a Git ni lo envíes por chat.
5. **Levanta la aplicación y la base de datos**, instala el esquema una sola vez y activa el proxy HTTPS:

   ```sh
   docker compose up -d --build db app
   docker compose --profile setup run --build --rm setup
   docker compose --profile production up -d
   ```

   El servicio `setup` es de un solo uso; así la clave inicial del superadministrador no queda dentro del contenedor web. Caddy obtiene y renueva TLS automáticamente cuando el dominio ya resuelve al servidor y los puertos 80/443 son accesibles. Para revisar el inicio: `docker compose logs --tail=100 app db caddy`.
6. **Prueba antes de entregar:** inicia sesión, cambia la contraseña inicial, crea una mesa de prueba, agrega y elimina un plato, sube fotos, envía un pedido de prueba, reinicia los contenedores y confirma que datos y fotos sigan allí.
7. **Respalda y ensaya la restauración:** en el panel superadministrador abre **Respaldo y restauración** y descarga el `.tar.gz` completo: incluye SQL e imágenes; el `.sql` solo no conserva fotos. Guarda copias cifradas fuera del VPS y restaura una copia en una instancia de prueba antes de entregar. Añade snapshots de los volúmenes de Docker para recuperación del servidor.
8. **Entrega:** comparte el dominio, las cuentas individuales y el proceso de soporte en un gestor seguro. No entregues claves compartidas por este repositorio.

Para una demostración local basta con los pasos 1–2 y abrir `http://localhost:10000`; no arranques el perfil `production` sin un dominio público configurado.

## Base de datos MariaDB/MySQL

- Configura `DB_DRIVER=mysql`, `DB_HOST`, `DB_PORT` (3306), `DB_NAME`, `DB_USER` y `DB_PASSWORD` con los datos que entrega el proveedor.
- También se admite `DATABASE_URL` (o `MD_DB_URL`) con esquema `mysql://` o `mariadb://`.
- Para conexiones MariaDB que requieran TLS, configura `DB_SSL_MODE=REQUIRED` y la ruta legible del certificado en `DB_SSL_CA`.
- Usa un usuario de aplicación limitado a su propia base de datos; reserva la cuenta root para tareas administrativas.

No se usan valores por defecto como `root`, contraseña vacía ni una base de datos local: la aplicación falla con un mensaje claro si faltan las credenciales del servidor.

## Imágenes por restaurante

- Un administrador o superadministrador entra a **Carta y configuración → Platos → Nuevo plato/Editar → Agregar fotos**. El cliente final consulta la carta, no carga imágenes.
- Al seleccionar archivos, el navegador reduce las fotos grandes a un máximo de 1600 px y WebP cuando es compatible, antes de subirlas. El servidor admite JPG, PNG y WebP; límite actual: 8 MB por archivo, 15 MB por carga y cinco fotos por plato.
- Los archivos cargados se guardan en los volúmenes persistentes `catalog-uploads` y `brand-uploads`; la base de datos conserva las rutas, no los bytes. El respaldo completo de la aplicación incluye las imágenes, hasta el límite actual de 100 MB de archivos multimedia por respaldo.
- En la instalación separada, los volúmenes pertenecen solo a ese restaurante. Inclúyelos en los respaldos y no los reemplaces al actualizar el código.
- Si MENU evoluciona a SaaS multiempresa, las imágenes deben pasar a almacenamiento de objetos privado con rutas por tenant, permisos comprobados en servidor y URLs firmadas/CDN. El código actual no implementa tenant isolation ni esa arquitectura.

En un hosting PHP compartido, usa el disco persistente de la cuenta en `imagenes/platos/catalogo/` y `imagenes/brand/`; PHP necesita permiso de escritura ahí. La base de datos guarda rutas relativas como `imagenes/platos/catalogo/<nombre>.webp`, no `localhost` ni una URL temporal, y el navegador las carga desde el dominio publicado. No uses enlaces temporales de Drive ni guardes las imágenes como blobs en la base de datos. Incluye esas carpetas en los respaldos. Un CDN o almacenamiento de objetos solo hace falta si el hosting no ofrece disco persistente o el tráfico/volumen lo justifica.

## Hosting compartido con PHP y MariaDB

- Crea la base de datos y el usuario desde el panel del proveedor. Configura la aplicación con el host interno que indique el proveedor; no uses una IP pública si ofrece conexión local.
- Asegúrate de tener PHP 8.2 o superior y las extensiones `pdo_mysql`, `fileinfo` y `mbstring`; configura `upload_max_filesize` en al menos 8 MB y `post_max_size` en al menos 16 MB.
- Mantén PHP y MariaDB en el mismo proveedor y centro de datos. Si el panel permite variables de entorno, úsalas; de lo contrario, configura las credenciales en `config.local.php`, que está excluido de Git y protegido por `.htaccess`.
- En ese archivo privado del servidor puedes definir `DB_DRIVER` como `mysql`, `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` y `DB_PASS` con los datos del proveedor. Define también `SUPERADMIN_EMAIL` y `SUPERADMIN_PASSWORD` para la primera ejecución de `setup.php`; luego elimina la contraseña inicial del archivo y cámbiala desde la plataforma.

Ejemplo con valores ficticios; crea este archivo directamente en el servidor y reemplaza cada marcador:

```php
<?php
define('DB_DRIVER', 'mysql');
define('DB_HOST', 'HOST_DE_MARIADB_DEL_PROVEEDOR');
define('DB_PORT', 3306);
define('DB_NAME', 'NOMBRE_DE_LA_BASE');
define('DB_USER', 'USUARIO_DE_LA_BASE');
define('DB_PASS', 'CONTRASENA_DE_LA_BASE');
define('SUPERADMIN_EMAIL', 'admin@tu-dominio.com');
define('SUPERADMIN_PASSWORD', 'CLAVE_INICIAL_TEMPORAL');
```

- Sube los archivos de la aplicación activa y `imagenes/`. Para una instalación nueva, incluye temporalmente `setup.php` y `database/`: el instalador lee ahí el esquema y se debe ejecutar solo por terminal, nunca desde el navegador. Luego puedes retirarlos del servidor y conservarlos en tu copia de trabajo para futuras tareas de mantenimiento. No publiques `.git/`, `.env`, `local-only/`, `archive/`, `docs/`, los archivos Docker ni el ejemplo de configuración.
- Si el plan no permite PHP CLI, consulta al proveedor cómo ejecutar la instalación inicial de forma segura antes de abrir el sitio. No dejes un instalador accesible públicamente.
- Verifica que las carpetas de fotos sobrevivan a actualizaciones, que PHP pueda escribir en ellas sin permisos `777` y que el respaldo incluya tanto MariaDB como `imagenes/`.

## Actualizar sin perder datos

Haz respaldo, actualiza el código, construye y recrea el contenedor `app`, revisa logs y ejecuta la prueba de humo. Mantén `database-data`, `catalog-uploads` y `brand-uploads`. **No uses `docker compose down -v` ni borres volúmenes** durante despliegues.
