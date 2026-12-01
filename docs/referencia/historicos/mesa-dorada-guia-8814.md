# Mesa Dorada · Prototipo sin internet

Un solo archivo (`mesa-dorada-offline.html`) con toda la plataforma: carta del cliente, vista de meseros y vista del administrador. Lleva dentro los estilos, la paleta, la letra Figtree, las 15 fotos, los 14 platos de muestra y toda la lógica. No necesita internet.

## Cómo abrirlo

1. Guarda el archivo en la computadora y ábrelo con doble clic (Chrome o Edge recomendados).
2. Abre **varias pestañas del mismo navegador** con el mismo archivo. Los avisos viajan entre pestañas sin internet.

| Vista | Cómo entrar |
| --- | --- |
| Carta del cliente | `mesa-dorada-offline.html` (pide el código de mesa) |
| Carta de una mesa | agrega `?mesa=A2` al final de la dirección |
| Meseros | agrega `#meseros` al final de la dirección |
| Administrador | agrega `#admin` al final de la dirección |

**PINs de prueba:** Carlos 2468 · Lucía 1357 · Mateo 8024 · Valentina 5791 · Administrador 9090.

**Demo sugerida:** pestaña 1 `#admin`, pestaña 2 `#meseros`, pestaña 3 `?mesa=A2`. El cliente inicia la mesa y envía un pedido, y el mesero y el administrador lo ven al instante con sonido.

## Funciones incluidas

- **Carta del cliente:** inicio por mesa y número de comensales, categorías, ficha de cada plato con fotos, opciones, aderezos, alérgenos y "Combina con", Mi pedido (sin precios para el cliente), llamar al mesero y pedir la cuenta.
- **Meseros:** entrada con PIN, plano de mesas por áreas, colores por estado, precarrito en vivo, pedidos, "Lleva aprox." por mesa, asignación de meseros, reservas y leyenda de colores.
- **Administrador:**
  - todo lo del mesero;
  - equipo conectado y expulsar;
  - métricas del día;
  - cierre del día con Reanudar o Nuevo día, historial de 1 mes y CSV;
  - calendario de reservas;
  - configuración de platos, alérgenos, meseros y PIN;
  - paletas de color, marca (logo, nombre y frase);
  - tarjetas QR para imprimir.

## Estructura de datos

Todo se guarda en el navegador, en `localStorage`.

| Clave | Contenido |
| --- | --- |
| `md-offline-bus:<canal>` | Avisos en vivo de las últimas 12 h (reemplaza al servicio de avisos por internet) |
| `mesa-dorada:config` | Equipo y PIN, platos (cambios de nombre, precio y foto), alérgenos, paleta, marca y diseño de QR |
| `mesa-dorada:day-log` | Eventos del día en curso |
| `mesa-dorada:history` | Cierres de día con métricas (31 días) |
| `mesa-dorada:closed` | Copia del último cierre para "Reanudar día" (12 h) |
| `mesa-dorada:book` | Reservas (30 días) |
| `mesa-dorada:res-settings` | Días máximos para reservar, minutos de bloqueo y tolerancia |
| `mesa-dorada:hours` | Horario de cierre sugerido |
| `mesa-dorada:list` | Pedido en preparación del cliente |
| `mesa-dorada:session`, `:auth:*` | Mesa del cliente y sesión del personal |

**Eventos en vivo** (cada uno con la hora `at`):

| Evento | Uso |
| --- | --- |
| `start` | Abrir la mesa: comensales, nombre, mesero, reserva |
| `cart` | Precarrito del cliente |
| `order` | Pedido enviado, con `total` solo para el personal |
| `call` | Llamar al mesero o pedir la cuenta |
| `served` | Atendido |
| `assign` | Asignar meseros |
| `free` | Liberar la mesa |
| `reset` | Cierre del día, con resumen |
| `resume` | Reanudar el día |
| `newday` | Empezar un nuevo día |
| `reserve`, `unreserve`, `noshow` | Reservas |
| `settings` | Ajustes de reservas |
| `hello`, `bye`, `kick`, `ping` | Presencia del equipo |

## Diferencias con la versión en Shopify

- Los avisos funcionan entre pestañas del **mismo navegador y equipo**. En la tienda real viajan por internet entre celulares.
- Los códigos QR se generan dentro del archivo y apuntan al link real de la tienda (`zfpt41-bw.myshopify.com/?mesa=…`).
- No incluye el menú, el carrito ni el pie de la tienda Shopify. Es solo la plataforma del restaurante.
