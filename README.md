# MENU

Aplicación web para carta QR, pedidos, mesas, reservas y operación del restaurante.

## Inicio rápido

- [Guía compacta de despliegue y operación](docs/despliegue.md)
- [Brief del producto](PRODUCT.md)
- [Referencias históricas](docs/referencia/)
- `database/`: esquema inicial de MySQL/MariaDB.
- `archive/`: prototipos y material histórico, conservados pero fuera del despliegue.
- `imagenes/`: imágenes base y carpeta de carga persistente.
- Los PHP/JS de la aplicación principal permanecen en la raíz porque las rutas públicas y las inclusiones actuales dependen de esa ubicación.

El proyecto usa MySQL/MariaDB como único motor de base de datos soportado y ofrece un stack Docker con MariaDB y HTTPS automático para una instalación independiente por restaurante. La instancia online necesita sus propias credenciales y almacenamiento persistente en el servidor; el Docker local es solo una opción de desarrollo.

Los archivos de secretos locales van en `.env` o `config.local.php` (ambos ignorados por Git); certificados locales pueden guardarse en `local-only/`. No agregues contraseñas ni claves privadas al repositorio.

## Desarrollo local con Docker

1. Copia `.env.example` como `.env` y cambia todas las contraseñas de ejemplo.
2. Inicia la aplicación y la base de datos: `docker compose up -d --build db app`.
3. Inicializa el esquema y el administrador: `docker compose --profile setup run --build --rm setup`.
4. Abre <http://localhost:10000>.

Los volúmenes de Docker conservan la base de datos, fotos y marca entre reinicios. No ejecutes `docker compose down -v` si quieres conservar esos datos.
