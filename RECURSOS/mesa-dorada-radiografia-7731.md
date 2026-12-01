# MESA DORADA · Radiografía completa de la plataforma

Documento de referencia total: qué hace la plataforma, cómo se entra, qué hay en cada pantalla (zona por zona y columna por columna), qué datos maneja, cómo se conectan cliente, mesero y administrador, y cómo se ve. Está escrito a partir del código real del tema.

---

## PARTE 0 · La plataforma en una página

**Qué es:** una carta digital por QR más un sistema de sala en tiempo real para un restaurante mediterráneo de mariscos. Todo vive en **una sola página web** con tres caras.

```
                    ┌─────────────────────────┐
   QR de la mesa ──►│  CLIENTE (carta)        │── start / cart / order / call ──┐
                    └─────────────────────────┘                                 │
                                                                                ▼
                    ┌─────────────────────────┐                      ┌────────────────────┐
   PIN mesero ─────►│  MESERO (sala)          │◄──── estado vivo ────│  CANAL EN VIVO     │
                    │                         │── served/assign/free─►│  (eventos)         │
                    └─────────────────────────┘                      └────────────────────┘
                                                                                ▲
                    ┌─────────────────────────┐                                 │
   PIN admin ──────►│  ADMINISTRADOR (panel)  │── todo lo del mesero + reset ───┘
                    │  + configuración local  │   resume / newday / settings / kick
                    └─────────────────────────┘
```

- **El cliente** produce los avisos: inicia la mesa, arma su pedido, envía, llama y pide la cuenta.
- **El mesero** los atiende: atiende, se asigna, abre o libera mesas y toma reservas.
- **El administrador** supervisa y decide: métricas, equipo, cierre del día y configuración de toda la plataforma.
- **El canal en vivo** reparte cada acción a todas las pantallas. En la tienda es ntfy.sh; en el archivo sin internet son las pestañas del mismo navegador.

---

## PARTE 1 · Las entradas de la app

### 1.1 Puertas de entrada (direcciones)

| Puerta | Dirección en la tienda | En el archivo HTML | Qué abre |
|---|---|---|---|
| Carta general | `/` | `archivo.html` | Portada con campo para escribir la mesa |
| QR de mesa | `/?mesa=A2` | `archivo.html?mesa=A2` | Portada con la mesa A2 ya puesta |
| Meseros | `/?view=meseros` o `#meseros` | `archivo.html?view=meseros#meseros` | Entrada "¿Quién eres?" y luego la sala |
| Administrador | `/?view=admin` o `#admin` | `archivo.html?view=admin#admin` | Entrada del administrador y luego el panel |

**Reglas del enrutador (`staff-router`):**
- `?mesa=` siempre gana: abre la carta del cliente aunque haya `#admin`.
- `#meseros` o `#admin` esconde la carta, inserta la vista del personal y arranca sus piezas: entrada con PIN, sonido, calendario, configuración y QR.
- Pasar de una vista a otra recarga la página para empezar limpio.
- En vistas del personal se oculta el menú, el pie y el carrito de la tienda (`html[data-staff]`).

**Accesos visibles:**
- Al final de la carta, la fila **"Acceso del personal: Modo mesero · Modo administrador"**.
- En el mesero, el botón **Administrador**.
- En el administrador, el botón **Vista de meseros**.
- En el archivo sin internet, además, el botón **🎬 Demo** arriba a la izquierda.

### 1.2 Pantalla de entrada (`<staff-login>`)

Tarjeta blanca centrada:
- ancho máximo `max-w-sm`, radio 28 px, sombra suave azulada, borde de 1 px;
- arriba la etiqueta "MESA DORADA · PERSONAL" en mayúsculas espaciadas, color interactivo.

**Paso 1 · Elegir persona (`data-step="pick"`)**
- Título: "¿Quién eres?" (meseros) o "Entrada del administrador".
- Texto: "Toca tu nombre y escribe tu PIN."
- Rejilla de **3 columnas** (`grid-cols-3`) con un círculo de color con iniciales y el nombre debajo:
  - en meseros aparecen todos los perfiles activos (Carlos, Lucía, Mateo, Valentina y Administrador);
  - en el administrador solo los de rol administrador.
- Si no hay perfiles: "No hay perfiles activos. Pide al administrador que te cree uno."

**Paso 2 · PIN (`data-step="pin"`)**
- Fila con el círculo, el nombre y el enlace **Cambiar**.
- "Escribe tu PIN" y **6 puntos**. Cada punto se rellena al escribir y se pone rojo `#B4441C` si el PIN es incorrecto.
- Pista con el PIN de prueba (píldora `accent-tint`).
- **Teclado de 3 columnas × 4 filas:**
  ```
  [ 1 ] [ 2 ] [ 3 ]
  [ 4 ] [ 5 ] [ 6 ]
  [ 7 ] [ 8 ] [ 9 ]
  [ ⌫ ] [ 0 ] [Entrar]
  ```
  - botones redondos de 56 px de alto;
  - **Entrar** en color interactivo;
  - al tocar se encogen levemente (`active:scale-95`).
- Error: "PIN incorrecto. Inténtalo de nuevo." Los puntos quedan rojos 0,9 s y se borran.
- Abajo: **Volver a la carta**.

**Qué pasa al entrar:**
- Se guarda la sesión `{id, at}` en `mesa-dorada:auth:waiter` o `:auth:admin`. Dura el día (se pierde al cambiar de fecha).
- **Mesero:**
  - se marca como "mesero actual" del equipo;
  - publica `hello` (canal del equipo) y empieza a enviar `ping` (canal de pulso): cada 10 min, y al volver a la app como mucho cada 3 min;
  - al tocar **Salir** publica `bye`.
- **Mensajes al ser sacado:**
  - "El administrador cerró tu sesión. Vuelve a entrar con tu PIN." (botón Sacar);
  - "Se cerró el día y tu sesión terminó…" (cierre del día).

| Perfil | PIN | Rol | Color |
|---|---|---|---|
| Carlos | 2468 | mesero | `#E2582B` |
| Lucía | 1357 | mesero | `#2F6F8F` |
| Mateo | 8024 | mesero | `#8A5A12` |
| Valentina | 5791 | mesero | `#7A3B5C` |
| Administrador | 9090 | admin | `#16343D` |

---

## PARTE 2 · Radiografía del CLIENTE

### 2.1 Pantalla 1 · Portada / iniciar mesa (`<table-gate>`)

| Zona | Contenido | Estilo |
|---|---|---|
| Fondo | Foto de la terraza frente al mar | Pantalla completa, degradado `ink-deep` de abajo (opaco) hacia arriba (transparente) |
| Marca | Logo, nombre y frase (si se configuraron) | Texto blanco |
| Saludo | "Bienvenidos a la mesa" y el texto de instrucciones | Etiqueta pequeña en mayúsculas y título grande blanco |
| Formulario | Campo **Mesa** (ya lleno si vino por QR) y selector de **comensales** | Campos blancos redondeados de 48 px |
| Acción | Botón **Iniciar** | Píldora en color interactivo, ancho completo |

- Al tocar Iniciar se valida la mesa ("Escribe tu mesa, por ejemplo A1."), se guarda `mesa-dorada:session` y se publica `start {table, guests}`.
- La portada desaparece y aparece la carta (`html[data-started]`); también se oculta el pie de la tienda.
- Enlace **Cambiar mesa** para corregir.

### 2.2 Pantalla 2 · La carta (`#carta`)

**Estructura vertical:**
1. **Encabezado:** "Carta" y una frase corta.
2. **Barra de categorías** pegajosa (sticky):
   - píldoras: Sugerencias · Entradas · Ceviches · Del mar · Carnes · Bebidas · Vinos;
   - la activa en fondo oscuro con letra blanca;
   - se desliza de lado sin barra visible;
   - fondo `surface` al 95 % con desenfoque.
3. **Lista de platos de la categoría:**
   - **celular:** 1 columna;
   - **escritorio:** 2 columnas;
   - separadores de línea fina.
4. **Fila "Acceso del personal"** al final.
5. **Barra inferior fija de pedido.**

**Columnas de cada renglón de plato:**

```
┌─────────────────────────────────────────────┬──────────┐
│ ★ Recomendado                               │  [foto]  │
│ Pulpo a la parrilla                         │   96px   │
│ Pulpo tierno al carbón con pimentón…        │    (+)   │
│ 🐙                         $480             │          │
└─────────────────────────────────────────────┴──────────┘
   columna de texto (flexible)                 columna foto
```

- **Columna de texto:**
  - etiqueta "★ Recomendado" (11 px, color interactivo, si aplica);
  - nombre (15 px seminegrita);
  - descripción (13 px, 2 líneas como máximo, 65 % de opacidad);
  - íconos de alérgenos;
  - precio ("Desde" si tiene opciones).
- **Columna de foto:** foto cuadrada con radio 14 px y botón circular **+** encima.

**Barra inferior fija** (rejilla de 3 columnas: `1fr · 1fr · 1.35fr`):

| Columna 1 | Columna 2 | Columna 3 (más ancha) |
|---|---|---|
| 🙋 **Mesero** (llamar). Cambia a "En camino" tras llamar | 🧾 **Pedir cuenta** | 🛒 **Mi pedido** con el número de platos |

Tarjeta blanca al 95 %, radio 18 px, sombra; ancho máximo `max-w-md`, centrada.

### 2.3 Pantalla 3 · Ficha del plato (modal `dish-sheet`)

| | Celular | Escritorio |
|---|---|---|
| Forma | Hoja que sube desde abajo, alto máximo 92 %, radio superior 28 px | Modal centrado de ancho máximo 4xl y alto 620 px, radio 28 px |
| Columnas | 1 columna: foto arriba y contenido abajo (filas `auto · 1fr`) | **2 columnas iguales**: galería a la izquierda y contenido a la derecha |
| Fondo detrás | `ink-deep` al 65 % con desenfoque | Igual |

**Contenido, de arriba a abajo:**
1. Galería deslizable (2 fotos), con puntos y flechas.
2. Nombre, precio y descripción.
3. **Opciones** (radio): Copa / Botella, Vaso / Jarra o término de la carne. Cambian el precio.
4. **Aderezos** (casillas).
5. **Alérgenos** en chips con ícono y nombre, más la nota de alérgenos.
6. **Combina con:** 2 tarjetas con foto, nombre, precio y **+**.
7. Pie fijo: cantidad **− 1 +** y el botón **Agregar · $total**.

Si el plato ya está en la lista, sale el modal pequeño **"¿Modificar o agregar otro?"** (centrado, 26 rem, radio 26 px): modificar el existente (con sus aderezos ya marcados) o agregar uno nuevo.

### 2.4 Pantalla 4 · Mi pedido (modal `#order-dialog`)

Hoja inferior en celular, modal de ancho máximo xl en escritorio. Radio 28 px. Fondo `ink-deep` al 65 % con desenfoque.

| Zona | Contenido |
|---|---|
| Encabezado | "Mi pedido", subtítulo "Revisa tu lista y envíala…", chip **Código de mesa A2**, número de platos y ✕ |
| Renglones | Por plato: foto · nombre, opción y aderezos · **Cambiar** · cantidad − n + |
| Acompáñalo con | Carrusel de sugerencias según lo pedido |
| Acción principal | **Enviar pedido al mesero (n)** |
| Acciones secundarias | **Solicitar mesero** · **Pedir cuenta** · **Vaciar lista** |
| Vacío | "Aún no has agregado platos. Toca cualquier plato de la carta para empezar." |

- **Lo que el cliente NO ve:** precios en la lista, total, tiempo en la mesa ni notas para cocina.
- **Precarrito:** cada cambio en la lista se publica 1,2 s después como `cart {items}`. El personal lo ve en vivo.
- **Enviar:** publica `order {items (texto), total (centavos)}`. La lista se vacía y sale "¡Pedido enviado! Tu mesero ya lo recibió."
- **Llamar:** publica `call {reason: 'mesero'}`. Sale la confirmación "¡Tu mesero ya va por ti!".
- **Cuenta:** publica `call {reason: 'cuenta'}`. Sale "Tu cuenta va en camino".
- Si el servicio de avisos está saturado (solo en la tienda): "El sistema de avisos está saturado por hoy…".

### 2.5 La carta: 14 platos de muestra (columnas del dato)

Cada plato se define con 9 columnas separadas por `|`:

| Col. | Campo | Ejemplo (Pulpo) |
|---|---|---|
| 1 | categorías | `sug mar` |
| 2 | nombre | Pulpo a la parrilla |
| 3 | descripción | Pulpo tierno al carbón con pimentón ahumado… |
| 4 | precio en centavos | 48000 → $480 |
| 5 | fotos | mar-pulpo-parrilla.png, mar-terraza-la-paz.png |
| 6 | aderezos | Alioli de ajo, Chimichurri, Limón asado, Aceite de chile de árbol |
| 7 | opciones (`nombre:precio;…`) | (vacío). Ejemplo vino: `Copa:14000;Botella:62000` |
| 8 | alérgenos | moluscos |
| 9 | combina con (n.º de plato) | 14, 13 (Vino tinto, Vino blanco) |

| # | Plato | Cat. | Precio | Opciones |
|---|---|---|---|---|
| 1 | Pulpo a la parrilla | Sug., Del mar | $480 | — |
| 2 | Pesca del día entera | Sug., Del mar | $520 | — |
| 3 | Mezze mediterráneo | Entradas | $260 | — |
| 4 | Ensalada griega | Entradas | $220 | — |
| 5 | Camarones al ajillo | Entradas, Sug. | $320 | — |
| 6 | Ceviche de la bahía | Ceviches | $290 | — |
| 7 | Crudo de callo de hacha | Ceviches | $340 | — |
| 8 | Paella marinera | Del mar | $680 | — |
| 9 | Rib eye al carbón | Carnes | $620 | Término medio / Tres cuartos / Bien cocido |
| 10 | Chuletas de cordero | Carnes | $580 | — |
| 11 | Limonada de hierbabuena | Bebidas | $75 | Vaso $75 / Jarra $220 |
| 12 | Spritz mediterráneo | Bebidas | $160 | — |
| 13 | Vino blanco de la casa | Vinos | $140 | Copa $140 / Botella $620 |
| 14 | Vino tinto de la casa | Vinos | $150 | Copa $150 / Botella $680 |

Alérgenos (14): Gluten 🌾, Pescado 🐟, Huevo 🥚, Soya 🫘, Lácteos 🥛, Moluscos 🐙, Crustáceos 🦐, Sésamo ⚪, Frutos secos 🌰, Cacahuate 🥜, Apio 🥬, Mostaza 🟡, Sulfitos 🍷, Altramuces 🌼.

---

## PARTE 3 · Radiografía del MESERO (`<waiter-app>`)

### 3.1 Distribución general

```
┌───────────────────────────────────────────────────────────────────────────┐
│ ENCABEZADO  ▲ marca · "Mesas"          [📅 Reservas] [Colores] [Administrador]│
├───────────────────────────────────────────────────────────────────────────┤
│ TIRA DE MESAS  ● 2 libres  ‹ [A1 114' C] [A2 159' C] [A3 11:25] [B1…] [C2] ›│
│                ● 5 ocupadas                                                 │
├──────────────────────────────────────────────┬────────────────────────────┤
│ COLUMNA PRINCIPAL (flexible)                 │ COLUMNA LATERAL 22–24 rem  │
│ [Todas] [Mis mesas (5)] [A·Terraza] [B·Salón]│ (CA) Soy Carlos   [Salir]  │
│ Ⓐ Terraza                     2/3 ocupadas   │ Por atender (avisos)       │
│ [A1][A2][A3]                                 │ Sonido · volumen · Probar  │
│ Ⓑ Salón                       2/2 ocupadas   │ Mis mesas                  │
│ [B1][B2]                                     │                            │
│ Ⓒ Barra                       1/2 ocupadas   │                            │
└──────────────────────────────────────────────┴────────────────────────────┘
                                                        [⊞ Ver todo / Solo mesas]
```

- **Rejilla principal:** 1 columna en celular. Desde `lg` (1024 px): `[flexible | 22 rem]`, y desde `xl` (1280 px): `[flexible | 24 rem]`.
- **Encabezado:** etiqueta con la marca, título "Mesas" y botones en píldora: **📅 Reservas** (violeta claro), **Colores** (leyenda) y **Administrador** (oscuro).
- **Tira de mesas** (`staff-bubbles`):
  - a la izquierda, contadores con punto verde (libres) y punto oscuro (ocupadas);
  - después, una píldora por mesa con código, minutos (114′) o la hora de la reserva (11:25) y la inicial del mesero;
  - flechas ‹ › para desplazar;
  - tocar una píldora abre la ficha de esa mesa.
- **Filtros:** **Todas**, **Mis mesas (n)** y una píldora por zona (A · Terraza, B · Salón, C · Barra).
- **Plano:** un bloque por zona con el círculo de la letra, el nombre y "x/y ocupadas".
  - Columnas de la rejilla de tarjetas:

    | Ancho de pantalla | Columnas |
    |---|---|
    | Celular | 3 |
    | ≥ 480 px | 4 |
    | ≥ 640 px (`sm`) | 5 |
    | ≥ 1280 px (`xl`) | 6 |

- **Columna lateral:**
  - tarjeta **"(CA) Soy Carlos · Salir"**;
  - **Por atender** (alertas, la más antigua primero);
  - control de **Sonido** (activar, volumen, **Probar**, **Repetir**);
  - **Mis mesas**.
- **Botón flotante "Ver todo / Solo mesas"** (abajo a la derecha): esconde todo menos el plano. El ajuste se recuerda en el equipo.

### 3.2 Tarjeta de mesa (columnas internas)

```
┌──────────────────────┐
│ A2              159' │  ← fila 1: código (grande) · minutos
│                      │
│ Ocupada        (CA)  │  ← fila 2: estado · círculo del mesero
│ 4 pers.  💰 $1.100 🛒│  ← fila 3: personas · lleva aprox. · precarrito
└──────────────────────┘
```

- Alto de unos 100 px, radio 16 px.
- El color de fondo depende del estado (ver la tabla 3.3).
- **Borde dorado:** la mesa lleva más de 90 minutos.
- Con reserva: muestra la hora (11:25) en lugar de los minutos y, abajo, el nombre de quien reservó.

### 3.3 Estados (columna de color)

| Estado | Texto en la tarjeta | Fondo | Disparado por |
|---|---|---|---|
| Libre | Libre | Verde claro `#E6F2EA` / texto `#2E7D4F` | Sin mesa abierta, o `free` |
| Ocupada | Ocupada | Tinta `#16343D` | `start` o `served` |
| Pedido nuevo | Pedido nuevo | Azul `#2F6F8F` | `order` |
| Llama al mesero | Llama al mesero | Rojo `#B4441C` | `call` con motivo mesero |
| Pide la cuenta | Pide la cuenta | Ámbar `#E9A23B` | `call` con motivo cuenta |
| Reserva más tarde | 📅 hora | Libre con etiqueta | Reserva de hoy, todavía lejos |
| Reservada (bloqueada) | Reservada | Violeta `#EFE9FB` / `#7C5CC4` | Faltan 15 min o menos |
| ¡Llega la reserva! | ¡Llega la reserva! | Violeta fuerte `#6D4BA3` | Llegó la hora |
| Reserva atrasada | Reserva atrasada | Vino `#9F1239` | Pasó la hora (tolerancia de 30 min) |
| No llegó | No llegó | Vino `#9F1239` | `noshow` |

Prioridad: llama al mesero / pide la cuenta > pedido nuevo > ocupada. **Atender mesa** (`served`) deja la mesa en Ocupada.

### 3.4 Ficha de la mesa (modal `staff-table-sheet`)

Hoja inferior con asa (barra de 48 × 6 px) en celular y modal centrado en escritorio.

| Bloque | Contenido |
|---|---|
| Cabecera | Código y zona, estado, "desde HH:MM", minutos en mesa |
| 💰 Lleva aprox. | Suma de los pedidos enviados y **Por persona: $x** |
| Botón principal | **Atender mesa** (limpia los avisos pendientes) |
| Meseros de la mesa | Círculos tocables para sumar o quitar ("Una mesa grande puede tener varios meseros") y **Asignarme** |
| Precarrito | "Lo que la mesa está eligiendo y aún no ha enviado": renglones con cantidad, plato, opción, aderezos y precio; **Total estimado**; "act. hace X" |
| Pedidos enviados | Lista numerada con hora, renglones y subtotal de cada pedido ("Todavía no hay pedidos.") |
| Reserva | Si tiene: hora, nombre, personas, teléfono y quién la tomó, con **Llegó la reserva** / **No llegó** / **Quitar** |
| Reservar esta mesa | Formulario: fecha (Hoy / Mañana / …), hora, nombre, teléfono, personas → **Guardar reserva** |
| Abrir mesa (si está libre) | Comensales y Nombre de la mesa → **Iniciar mesa**. Si la mesa está reservada, primero pide confirmación con una alerta roja |
| Pie | **Liberar mesa** · **Ver la carta de esta mesa** (abre `?mesa=X` en otra pestaña) |

### 3.5 Avisos y sonido

| Aviso | Sonido / texto | Dónde aparece |
|---|---|---|
| Mesa iniciada | "Mesa iniciada" | Aviso emergente y la tarjeta cambia de color |
| Pedido nuevo | Tono de pedido | Por atender, tarjeta azul, título de la pestaña |
| Llama al mesero | Alarma | Por atender (con minutos de espera), tarjeta roja |
| Pide la cuenta | Tono de cuenta | Por atender, tarjeta ámbar |

- Las alarmas se activan por equipo ("Activar alarmas en este equipo"), porque el navegador solo deja sonar audio después de un toque.
- **Repetir:** vuelve a sonar mientras haya avisos sin atender.
- Si no hay avisos: "✓ Todo al día: no hay mesas esperando."

---

## PARTE 4 · Radiografía del ADMINISTRADOR (`<admin-panel>`)

### 4.1 Distribución general

```
┌───────────────────────────────────────────────────────────────────────────────┐
│ ▲ marca · "Administración"  [📅 Reservas][🌙 Cerrar día][Colores][Vista de meseros][Salir]│
│ [1 Sala en vivo] [2 Equipo y tiempos] [3 Cierre del día] [4 Herramientas]       │
│ (tarjeta 🌙 Día cerrado · ↩ Reanudar · ☀️ Nuevo día — solo tras cerrar)          │
│ TIRA DE MESAS  ● libres / ● ocupadas  ‹ píldoras ›                              │
├───────────────────────────────────────────────────────────────────────────────┤
│ ① SALA EN VIVO                                                                │
│ ┌─────────────────────────────────────────┬─────────────────────────┐        │
│ │ Mesas (plano por zonas)  "Toca una mesa"│ Por atender + Sonido     │        │
│ │                                         │ Ahora (4 indicadores)    │        │
│ └─────────────────────────────────────────┴─────────────────────────┘        │
│ ② EQUIPO Y TIEMPOS   (tarjetas del equipo · tiempos por mesa)                  │
│ ③ CIERRE DEL DÍA     (Hoy · Cierre de operación · Horario · Días anteriores)   │
│ ④ HERRAMIENTAS       (acordeones: Plano · QR · Accesos · Carta y configuración)│
└───────────────────────────────────────────────────────────────────────────────┘
```

- **Rejilla de cada sección:** igual que la del mesero, 1 columna en celular y `[flexible | 22 rem]` (`lg`) o `[flexible | 24 rem]` (`xl`).
- **Píldoras numeradas 1-4:** saltan a cada sección. El selector "Ir a una sección" hace lo mismo.
- **Botones del encabezado:**
  - **📅 Reservas**: abre el calendario;
  - **🌙 Cerrar día** (oscuro): abre la confirmación del cierre;
  - **Colores**: leyenda;
  - **Vista de meseros** (gris oscuro): abre la vista del mesero;
  - **Salir**.

### 4.2 Sección ① Sala en vivo

- **Columna izquierda · Mesas:** el mismo plano y la misma ficha de mesa del mesero. El administrador puede atender, abrir, liberar, asignar cualquier mesero y reservar.
- **Columna derecha:**
  - **Por atender:** avisos, sonido, volumen, Probar y Repetir;
  - **Ahora:** rejilla de indicadores (2 columnas en celular, 4 en `sm`, 2 en `lg`):

    | Indicador | Qué mide |
    |---|---|
    | Mesas ocupadas | Mesas abiertas ahora |
    | Comensales | Personas sentadas ahora |
    | Por atender | Avisos sin atender |
    | Tiempo en mesa (prom.) | Promedio de minutos de las mesas abiertas |

### 4.3 Sección ② Equipo y tiempos

**A) Equipo de meseros:** lista de tarjetas en 1 columna (celular), 2 (`sm`) o 3 (`2xl`). Cada tarjeta tiene:

| Zona | Contenido |
|---|---|
| Cabecera | Círculo de color, nombre, punto de presencia y texto de estado |
| Estado de presencia | "Viendo la app · entró HH:MM" / "En segundo plano · entró HH:MM" / "Cerró la app a las HH:MM" / "Cerró sesión a las HH:MM" / "Lo sacaste a las HH:MM" / "No ha entrado hoy" |
| Indicadores (4 columnas) | **Mesas hoy · Comensales · Avisos atendidos · Resp. prom.** |
| Botones | **Mesas** (abre "Mesas de {nombre}"; toca una para abrirla) · **Sacar** (confirma "¿Cerrar la sesión de {nombre}?") |
| Conexiones | "Última: …" y el historial: Entró / Cerró sesión / Cerró la app / Volvió a abrir / Lo sacaste / Cierre del día |

Arriba van los contadores **Viendo la app · Salieron · Sin entrar**.

**B) Tiempos por mesa** ("Hoy, con datos reales del servicio"):
- **Tres destacados:** Mesa que más llama (n llamados), Primer plato más pedido (n veces) y Estancia promedio.
- **Una tarjeta por mesa:** 1, 2 o 3 columnas según el ancho. Cada tarjeta tiene una rejilla de indicadores de 4 columnas:

  | Columna | Significado |
  |---|---|
  | Ahora | Minutos que lleva la mesa abierta ahora |
  | Estancia prom. | Promedio de visitas terminadas (de abrir a liberar) |
  | Respuesta prom. | Del aviso del cliente a **Atender mesa** |
  | Llamados | Veces que llamó al mesero o pidió la cuenta |
  | Visitas | Grupos que se sentaron hoy |
  | Primer plato | El primer plato que pidió la visita ("Aún no ha pedido") |

- "Todo en minutos. Las mesas con más de 90 minutos se marcan en dorado."

### 4.4 Sección ③ Cierre del día

**A) Hoy:** rejilla de indicadores en 4 columnas (2 filas):

| Respuesta prom. | Respuesta máx. | Estancia prom. | Avisos atendidos |
|---|---|---|---|
| **Mesas atendidas** | **Comensales** | **Pedidos** | **Llamados** |

**B) Cierre de operación:**
- Texto: "El cierre guarda las métricas del día, libera todas las mesas en todos los equipos y deja todo en cero… Nada se cierra solo: tú lo apruebas."
- Botón **Hacer cierre del día**, que abre el modal **Cerrar día**:
  - "Aún hay mesas abiertas; al cerrar se liberan: A1, A2…";
  - "Si te equivocas, podrás reanudar el día durante 12 horas";
  - **Confirmar cierre** / **Todavía no**.
- **Al confirmar:**
  1. Se calcula y guarda el registro del día.
  2. Se publica `reset {summary}`.
  3. Se publica `kick` a todos los meseros.
  4. Se guarda la copia para Reanudar.
- Después aparece la tarjeta **🌙 Día cerrado a las HH:MM** con **↩ Reanudar día** (`resume`) y **☀️ Nuevo día** (`newday`).

**C) Horario:** Abre / Cierra → **Guardar horario**.
- Cuando pasa la hora de cierre aparece "Ya pasó la hora de cierre · ¿Hacemos el cierre de hoy?", con **Hacer cierre** / **Más tarde**.
- Si cierran pasada la medianoche, el aviso llega a esa hora.

**D) Días anteriores** (modal de historial): un renglón por día cerrado (se guardan 31 días) con fecha, mesas atendidas, comensales, pedidos, respuesta y estancia. Botón **Descargar** para el CSV.

**Columnas del CSV** (`mesa-dorada-dias-AAAA-MM-DD.csv`, UTF-8, se abre en Excel):

| # | Columna | Origen |
|---|---|---|
| 1 | Fecha | Día de inicio (AAAA-MM-DD) |
| 2 | Inicio | Primer evento del día (fecha y hora ISO) |
| 3 | Cierre | Momento del cierre |
| 4 | Mesas atendidas | Visitas |
| 5 | Comensales | Suma de personas |
| 6 | Pedidos | Pedidos enviados |
| 7 | Llamados | Llamar mesero y pedir cuenta |
| 8 | Avisos atendidos | Veces que se tocó Atender |
| 9 | Respuesta prom. (min) | Promedio de respuesta |
| 10 | Respuesta máx. (min) | Respuesta más lenta |
| 11 | Mesa resp. máx. | Mesa de la respuesta más lenta |
| 12 | Estancia prom. (min) | Promedio de estancia |

Además, cada día guarda por mesa: código, visitas, pedidos, llamados, estancia promedio, respuesta promedio y respuesta máxima.

### 4.5 Sección ④ Herramientas (acordeones, uno abierto a la vez)

**Plano de mesas:**
- Un renglón por zona con las columnas **Letra · Zona · Mesas · Quitar zona**.
- Botones **Agregar zona** y **Guardar plano**.
- Ejemplo: "A · Terraza · 6" crea A1 a A6.

**Códigos QR por mesa:**
- Rejilla de tarjetas: 2 columnas en celular, 3 en `sm`, 4 en `md`; al imprimir, 3 columnas sin separación.
- Opciones para mostrar u ocultar: logo, nombre, frase, código, zona, texto y detalles.
- Colores: tarjeta (blanco), QR y texto (`#16343D`).
- Texto por defecto: "Escanea para ver la carta y pedir".
- Cada QR apunta a `…/?mesa=A1`. Botón **Imprimir QR**.

**Accesos rápidos:** Platos y precios · Categorías · Ver la carta · Vista de meseros.

**Carta y configuración** (pestañas):

| Pestaña | Distribución | Campos |
|---|---|---|
| Platos | Lista de tarjetas en 1, 2 o 3 columnas; el editor se abre en un modal | Nombre, descripción, precio, foto (subir / volver a la original), Recomendado, alérgenos, combina con, ocultar |
| Alérgenos | Lista en 1, 2 o 3 columnas | Nombre, ícono, descripción |
| Meseros | Formulario de alta en 5 columnas: **Nombre (flexible) · Color (4 rem) · PIN (7 rem) · Rol (9 rem) · Agregar**, y la lista del equipo | Nombre, color, PIN de 4 a 6 números, rol (Mesero / Administrador), activo |
| Paleta | Rejilla de 2, 3 o 4 columnas de muestras | Mar de Cortés · Olivo · Buganvilia · Coral · Terracota |
| Marca | Formulario | Logo (se reduce a 320 px), nombre y frase |
| Reservas | Contadores − / + | Días máximos (2), minutos de bloqueo (15), tolerancia (30) |

### 4.6 Calendario de reservas (modal compartido con el mesero)

- **Tamaño:** 95 % del alto en celular; en escritorio, 72 rem × 90 %.
- **Escritorio, 2 paneles:**
  - **izquierda:** mes de lunes a domingo, con flechas ‹ ›, hoy con anillo, el día elegido en violeta y el número de reservas del día en naranja;
  - **derecha:** información.
- **Celular:** calendario arriba e información abajo.
- **Panel derecho:**
  - título del día, selector **Día / Todas** y **＋ Nueva reserva**;
  - **4 cajas-filtro en 4 columnas:** Pendientes (violeta) · Llegaron (verde) · No llegaron (vino) · Canceladas (gris);
  - **Por llegar:** tarjetas con borde izquierdo de color;
    - columna de hora: hora, a.m./p.m. y mesa;
    - columna de datos: NOMBRE, estado, personas, 📞 teléfono, "Tomó: …" y el detalle de tiempo ("⏳ Faltan 25 min", "🔒 Mesa bloqueada · faltan 10 min", "⏰ Es la hora · tolerancia hasta las 9:00", "⚠️ Pasó la hora hace 10 min");
    - acciones: ✓ Llegó · ✕ No llegó · ✏️ Editar · Quitar;
  - **Resueltas** (se abre y cierra): "Llegaron X · se fueron Y · estuvieron Z".
- **Formulario** (reemplaza el panel derecho):
  - **¿Cuándo y dónde?** (fecha, hora, mesa) y **¿Quién reserva?** (nombre, teléfono, personas);
  - 1 columna en celular, 3 en pantallas medianas;
  - **Guardar reserva** / **Guardar cambios**, y **✕ Cerrar**.

### 4.7 Leyenda "Colores"
Modal (hoja inferior en celular, ancho máximo lg en escritorio) con una muestra de cada color de estado y su significado. Está en ambas vistas del personal.

---

## PARTE 5 · Relaciones: quién hace qué y a quién afecta

### 5.1 Matriz de acciones

| Acción | Quién la hace | Evento | Qué ve el cliente | Qué ve el mesero | Qué ve el administrador |
|---|---|---|---|---|---|
| Iniciar mesa | Cliente (o mesero con **Iniciar mesa**) | `start` | Se abre la carta | Mesa Ocupada, aviso "Mesa iniciada" | Igual, y suma a Ahora y Visitas |
| Armar pedido | Cliente | `cart` | Su lista | 🛒 y precarrito en la ficha | Igual |
| Enviar pedido | Cliente | `order` | "¡Pedido enviado!" | Azul, sonido, Por atender, Lleva aprox. | Igual, y suma a Pedidos y Primer plato |
| Llamar mesero | Cliente | `call` (mesero) | "¡Tu mesero ya va por ti!" | Rojo, alarma | Igual, y suma a Llamados |
| Pedir cuenta | Cliente | `call` (cuenta) | "Tu cuenta va en camino" | Ámbar | Igual |
| Atender mesa | Mesero o admin | `served` | (confirmación del llamado) | Vuelve a Ocupada; si nadie la tenía, queda asignada a quien atiende | Mide la Respuesta, suma a Avisos atendidos |
| Asignarse | Mesero o admin | `assign` | — | Círculo del mesero, Mis mesas | Mesas hoy del mesero |
| Liberar mesa | Mesero o admin | `free` | — | Verde (Libre) | Cierra la visita y mide la Estancia |
| Reservar | Mesero o admin | `reserve` | — | 📅 en la tarjeta, calendario | "Tomó: …" |
| Llegó la reserva | Mesero o admin | `start` (reservada) | — | Mesa abierta a su nombre | Reserva en Llegaron |
| No llegó | Mesero o admin | `noshow` | — | Vino, "No llegó" | No llegaron |
| Quitar reserva | Mesero o admin | `unreserve` | — | Se quita el 📅 | Canceladas |
| Ajustes de reserva | Admin | `settings` | — | Nuevos tiempos de bloqueo | — |
| Entrar / salir | Mesero | `hello` / `bye` / `ping` | — | — | Presencia y conexiones |
| Sacar | Admin | `kick` | — | Sesión cerrada | "Lo sacaste a las…" |
| Cerrar día | Admin | `reset` + `kick` a todos | (sesión de mesa reiniciada) | Todo libre, sesión cerrada | Tarjeta "Día cerrado", Días anteriores |
| Reanudar | Admin | `resume` | — | Todo vuelve | Se quita el día del historial |
| Nuevo día | Admin | `newday` | — | — | Cierre definitivo |

### 5.2 Línea de tiempo de una mesa (ejemplo real)

```
19:00  Cliente A2 escanea el QR → 4 comensales → Iniciar         start      → A2 Ocupada (tinta)
19:04  Agrega Paella x2 y Limonada jarra (sin enviar)            cart       → 🛒 en A2, precarrito $1.580
19:05  Envía el pedido                                           order      → A2 azul · Lleva aprox. $1.580 · $395 c/u
19:07  Lucía toca Atender mesa                                   served     → A2 Ocupada · respuesta 2 min
19:07  Lucía se asigna; Valentina se suma                        assign ×2  → "LU +1"
20:10  Cliente toca Solicitar mesero                             call       → A2 rojo · alarma
20:11  Lucía atiende                                             served     → respuesta 1 min
20:30  Cliente pide la cuenta                                    call       → A2 ámbar
20:32  Lucía atiende y cobra                                     served
20:40  Lucía libera la mesa                                      free       → A2 verde · estancia 100 min
23:05  Admin: Cerrar día → Confirmar                             reset+kick → todo en cero, día en historial
```

### 5.3 Cómo se calcula todo (motor)

- **`reduce(eventos)`:** recorre los eventos del día desde el último cierre (salvo los cierres anulados con Reanudar) y arma por mesa:
  - estado, comensales, nombre, hora de apertura;
  - avisos pendientes, llamados, pedidos (con total), `spent` (lleva aprox.);
  - precarrito y meseros.
  - También arma el libro de reservas y los ajustes.
- **`metrics(eventos)`:** calcula visitas, comensales, pedidos, llamados, avisos atendidos, respuesta promedio y máxima, estancia promedio, por mesa (incluido el primer plato) y por mesero.
- **`allTables()`:** une plano + estado vivo + reservas, y con eso se pinta cada tarjeta y cada píldora.

---

## PARTE 6 · Columnas de los datos

### 6.1 Evento (lo que viaja por el canal)

| Campo | Tipo | Aparece en |
|---|---|---|
| `t` | texto | Siempre: start, cart, order, call, served, assign, free, reset, resume, newday, reserve, unreserve, noshow, settings |
| `at` | fecha y hora ISO | Siempre |
| `table` | texto (A1) | Eventos de mesa |
| `guests`, `name` | número, texto | start, served |
| `waiter` | id de mesero | start, served, assign, reserve |
| `on` | sí / no | assign (sumar o quitar) |
| `items` | lista | cart (objetos: `key, title, qty, option, aderezos, price`) · order (textos "2 x Paella marinera + Alioli") |
| `total` | centavos | order |
| `reason` | `mesero` / `cuenta` | call |
| `rid, phone, time, by, edited, resync` | | reserve |
| `summary`, `resetAt` | | reset, resume |
| `resMaxDays, leadMin, graceMin` | números | settings |

### 6.2 Mesa (estado calculado)

`status · guests · name · openedAt · calls[] · orders[{items, at, total}] · pending[{kind, at}] · spent · cart{items, at} · waiter · waiters[] · rid`

### 6.3 Reserva

`rid · table · name · phone · guests · time · by · status (pendiente | llego | noshow | cancelada) · arrivedAt · createdAt · updatedAt`

### 6.4 Día cerrado (historial)

`id · startedAt · closedAt · visits · guests · orders · calls · served · avgResponse · maxResponse{minutes, table} · avgStay · tables[{code, visits, orders, calls, avgStay, avgResponse, maxResponse}]`

### 6.5 Mesero (configuración)

`id · name · color · pin · role (mesero | admin) · active`

### 6.6 Plato (configuración)

`id (s1…s14) · name · desc · price · photo · cats · options · allergens[] · pairs[] · recomendado · oculto`

### 6.7 Almacenamiento en cada equipo

| Clave | Contenido | Duración |
|---|---|---|
| `mesa-dorada:session` | Mesa y comensales del cliente | Hasta cambiar de mesa |
| `mesa-dorada:list` | Mi pedido en preparación | Hasta enviar |
| `mesa-dorada:auth:waiter` / `:auth:admin` | Sesión `{id, at}` | El día |
| `mesa-dorada:config` | Equipo, platos, alérgenos, paleta, marca, QR | Permanente |
| `mesa-dorada:layout:v3` | Zonas y mesas | Permanente |
| `mesa-dorada:day-log` | Eventos del día (máx. 4000) | Hasta el cierre |
| `mesa-dorada:history` | Días cerrados | 31 días |
| `mesa-dorada:closed` | Copia para Reanudar | 12 h |
| `mesa-dorada:hours` | Horario | Permanente |
| `mesa-dorada:book` / `:res-settings` | Reservas y ajustes | 30 días |
| `mesa-dorada:connections` | Historial de conexiones | — |
| `mesa-dorada:me`, `:rail`, `:focus:*`, `:sound` | Preferencias | Permanente |
| `md-offline-bus:*` | Canal local (solo en el archivo HTML) | 12 h |

### 6.8 En la tienda Shopify

| Dato | Dónde |
|---|---|
| Meseros | Metaobjeto `mesero` (nombre, color, activo, pin, rol) |
| Alérgenos | Metaobjeto `alergeno` (nombre, icono, descripcion) |
| Platos reales (futuro) | Productos con metacampos `alergenos`, `recomendado`, `combina_con`, `aderezos` |
| Categorías (futuro) | Colecciones sugerencias-del-dia, entradas, ceviches, del-mar, carnes, bebidas, vinos |

---

## PARTE 7 · Estilo visual (resumen técnico)

- **Base:** Tailwind CSS v4 con tokens de color; solo clases utilitarias.
- **Letra:** Figtree 400-700; tamaño base 106,25 %; interlineado 1,55; números tabulares.
- **Regla 60-30-10:**
  - fondo arena `#F6F1E9` (60);
  - tinta petróleo `#16343D` (30);
  - acento atardecer `#E2582B` (10);
  - interactivo `#B8431C`.
  - Derivados automáticos: `accent-soft`, `accent-tint`, `accent-deep`, `ink-deep`, `support`.
- **Formas:**
  - botones en píldora;
  - tarjetas de mesa 16 px; tarjetas de pedido y reserva 18-22 px; fotos 14 px;
  - campos 12 px y 48 px de alto;
  - modales 28 px;
  - área táctil mínima de 44 px.
- **Modales:** `<dialog>` nativo.
  - Celular: hoja inferior a ancho completo con asa.
  - Escritorio: centrado con todas las esquinas redondeadas.
  - Fondo `ink-deep` al 60-70 % (con desenfoque del lado del cliente).
  - Animación de fundido y deslizamiento de 0,3 s.
  - Bloquea el scroll de la página detrás.
  - Encabezado fijo con ✕ de 44 px y cuerpo con scroll propio.
- **Puntos de quiebre:** 480 px (más columnas de mesas), 640 `sm`, 768 `md`, 1024 `lg` (aparece la columna lateral), 1280 `xl`.
- **Reglas fijas:**
  - sin scroll horizontal;
  - alertas arriba;
  - el cliente nunca ve tiempos ni sumas;
  - el cierre nunca es automático;
  - los colores de estado no cambian con la paleta.

---

## PARTE 8 · Qué falta para la versión real

1. **Servicio de avisos con más capacidad:** el gratuito permite 250 mensajes al día por red.
2. **Guardar en la tienda** lo que hoy vive en cada equipo: configuración, PINs, historial y reservas.
3. **Cargar los platos reales** como productos y colecciones.
4. **Totales del día:** total vendido aproximado y por mesero en el cierre.
