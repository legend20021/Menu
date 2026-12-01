# Despliegue de MENU en Render con TiDB Cloud

Esta guía cubre únicamente **TiDB Cloud como base de datos** y **Render como servidor PHP**. La aplicación usa PDO MySQL, `utf8mb4` y TLS verificado. No subas contraseñas, archivos `.env` ni certificados al repositorio.

## Antes de empezar

- Rota la contraseña de TiDB que se compartió anteriormente. No la vuelvas a pegar en el chat ni la guardes en el código.
- Ten acceso al proyecto de Render y al clúster TiDB Cloud.
- El repositorio debe incluir el `Dockerfile` de MENU.
- Decide una contraseña fuerte para el superadministrador inicial.

> Conectar MENU a TiDB y desplegarlo en Render no activa por sí solo el modo multiempresa. El aislamiento compartido por `tenant_id` aún requiere implementación y pruebas de autorización; no uses esta base para varias empresas hasta que esa fase esté terminada.

## 1. Preparar TiDB Cloud

1. En TiDB Cloud, abre el clúster y selecciona la rama `main`.
2. Comprueba que exista la base de datos `menu`. Si no existe, créala desde el panel o el SQL Editor:

   ```sql
   CREATE DATABASE IF NOT EXISTS menu CHARACTER SET utf8mb4;
   ```

3. En **Connect**, copia el host y el usuario de la conexión pública MySQL. Confirma el puerto; para el endpoint público indicado para este clúster es `4000`.
4. Genera una contraseña nueva y guárdala para añadirla directamente como secreto en Render.
5. Descarga el certificado CA desde TiDB Cloud. El archivo debe ser el certificado indicado por TiDB para validar TLS; no lo subas a Cloudflare ni lo agregues a Git.
6. El usuario de aplicación necesita permisos sobre `menu`. Durante la instalación y las migraciones, también necesita crear y alterar tablas e índices.

## 2. Crear el servicio web en Render

1. En Render, crea un **Web Service** conectado al repositorio de MENU.
2. Selecciona **Docker** como entorno y `Dockerfile` como la ruta del archivo Docker.
3. El `Dockerfile` configura Apache para escuchar en el puerto `10000`; conserva esa configuración.
4. Elige una región cercana a la región de TiDB para reducir la latencia.
5. No configures una base de datos Render: la base de datos de MENU será TiDB Cloud.

## 3. Configurar secretos y conexión TLS

En el servicio de Render, abre **Environment** y agrega estas variables. Copia el host y el usuario desde TiDB; no uses aquí valores de ejemplo:

| Variable | Valor |
| --- | --- |
| `DB_DRIVER` | `mysql` |
| `DB_HOST` | Host público copiado de TiDB Cloud |
| `DB_PORT` | `4000` |
| `DB_NAME` | `menu` |
| `DB_USER` | Usuario copiado de TiDB Cloud |
| `DB_PASSWORD` | Contraseña nueva de TiDB; mantener como secreto |
| `DB_SSL_MODE` | `REQUIRED` |
| `DB_SSL_CA` | `/etc/secrets/tidb-ca.pem` |
| `MD_SUPERADMIN_EMAIL` | Correo para la cuenta inicial (opcional; de no indicarlo se usa el valor predeterminado de la aplicación) |
| `MD_SUPERADMIN_PASSWORD` | Contraseña fuerte para la cuenta inicial del superadministrador |

Después, en **Environment → Secret Files**, crea `tidb-ca.pem` y pega el contenido del certificado descargado de TiDB. Render lo expone en `/etc/secrets/tidb-ca.pem`.

Guarda y despliega. `config.php` valida el CA y no permite completar una conexión TiDB Cloud si falta el certificado. No uses `DB_URL` para esta instalación: las variables anteriores dejan explícitos el puerto, la base y la ruta del CA.

## 4. Permitir la conexión de Render en TiDB

TiDB puede limitar el acceso por IP. En Render abre el servicio y selecciona **Connect → Outbound** para consultar los rangos CIDR de salida de la región. Añade esos rangos a la lista permitida de TiDB Cloud.

No agregues `0.0.0.0/0` como solución permanente. Si tu plan usa IP de salida dedicadas, permite esas IP en lugar de rangos compartidos.

## 5. Probar la conexión e instalar el esquema

Cuando el primer despliegue esté disponible, abre la **Shell** del servicio en Render y ejecuta:

```sh
php -r "require '/var/www/html/config.php'; db(); echo 'Conexión PDO/TLS a TiDB correcta', PHP_EOL;"
```

Si la prueba falla, revisa `DB_HOST`, `DB_USER`, la contraseña nueva, el puerto, el CA y la lista permitida de TiDB. No copies valores secretos a los registros ni a comandos.

Cuando la conexión funcione, instala el esquema y los datos iniciales **una sola vez**:

```sh
php /var/www/html/setup.php
```

`setup.php` importa el esquema MySQL compatible con TiDB, carga el seed de ejemplo y crea el superadministrador si aún no existe. El Dockerfile bloquea el acceso web a `setup.php`; ejecútalo desde la Shell, no desde el navegador. No habilites usuarios de demostración con PIN fijo en producción.

## 6. Verificar el esquema y los datos

En el SQL Editor de TiDB, selecciona `menu` y ejecuta:

```sql
SELECT DATABASE();
SHOW TABLES;

SELECT COUNT(*) AS categories FROM categories;
SELECT COUNT(*) AS dishes FROM dishes;
SELECT COUNT(*) AS restaurant_tables FROM restaurant_tables;
SELECT COUNT(*) AS users FROM users;

SELECT name, price_cents
FROM dishes
ORDER BY sort_order, id
LIMIT 10;

SELECT email, role, active
FROM users
WHERE role = 'superadmin';
```

Confirma que las tablas existen y que el seed incluye categorías, platos, mesas y la cuenta superadministradora. Los precios se almacenan en centavos: `48000` equivale a `480.00`; revisa el formato de moneda antes de publicar la carta.

## 7. Probar la aplicación publicada

1. Abre la URL `onrender.com` del servicio.
2. Ingresa con el correo del superadministrador configurado por la instalación y la contraseña de `MD_SUPERADMIN_PASSWORD`.
3. Guarda esa contraseña en un gestor seguro y crea perfiles de administrador y mesero con PIN desde la aplicación.
4. Verifica la carta, la selección de mesa, el inicio de servicio y un pedido de prueba.
5. Revisa los logs de Render si aparece un error. No publiques los logs si incluyen datos sensibles.

## 8. Preparar fotos y logos subidos

### Cargar fotos desde la aplicación

El administrador del restaurante puede iniciar sesión, abrir **Carta y configuración → Platos** y elegir **Nuevo plato** o **Editar**. En **Fotos del plato**, pulsa **Agregar fotos**, selecciona una imagen de portada y guarda el plato. Se admiten JPG, PNG y WebP; hasta 8 MB por imagen, 15 MB por carga y cinco fotos por plato. Solo los roles de administrador y superadministrador pueden guardar fotos; el cliente que escanea el QR consulta la carta, pero no sube imágenes.

### Persistencia necesaria para producción

La aplicación guarda el archivo en `imagenes/platos/catalogo/` y TiDB conserva su ruta. El sistema de archivos de Render es efímero por defecto, así que las fotos y logos subidos al contenedor pueden desaparecer al reiniciar o desplegar de nuevo. **No uses la carga de fotos con datos reales de un restaurante hasta configurar almacenamiento persistente.**

Hay que adaptar y probar la aplicación con un disco persistente de Render o almacenamiento de objetos compatible con S3. No montes un disco directamente sobre toda la carpeta `imagenes/`: puede ocultar las imágenes incluidas con la aplicación. La alternativa y su configuración deben elegirse según el plan de Render y el proveedor disponible; TiDB no almacena los archivos.

## Ejemplos de sugerencias

En la vista de administrador, abre la pestaña **Carta y configuración** y elige **Sugerencias**:

1. Selecciona un plato visible de la carta.
2. Usa un ejemplo rápido —**Postre**, **Bebida** o **Recomendación**— o escribe tu propio mensaje.
3. Revisa la vista previa; es local al administrador y no envía nada.
4. Guarda la sugerencia. Desde una mesa con servicio activo, el personal puede enviarla al cliente.

Los ejemplos sustituyen `{dish}` automáticamente por el nombre del plato seleccionado:

- Postre: «¿Les gustaría probar {dish} para cerrar con algo dulce?»
- Bebida: «¿Quieren acompañar su comida con {dish}?»
- Recomendación: «Les compartimos {dish} por si se les antoja. ¿Lo agregamos?»

El cliente ve el nombre, la foto disponible, el precio y el mensaje; puede abrir el plato para pedirlo, llamar al mesero o cerrar el aviso. Envía la sugerencia manualmente y solo cuando la mesa esté activa.
