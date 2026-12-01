# MESA DORADA · Guía de navegación del HTML: mesero y administrador (con ejemplos)

Esta guía explica cómo moverse por todo el archivo `mesa-dorada-offline-v2.html` sin internet: la carta del cliente, la vista del mesero y la del administrador, con ejemplos paso a paso.

---

## 1. Cómo abrir cada vista

### 1.1 Lo que se corrigió en esta versión
En la versión anterior, los botones **Modo mesero** y **Modo administrador** (abajo de la carta, en "Acceso del personal") apuntaban a `/?view=meseros`. En un archivo local, el navegador interpretaba eso como la raíz del disco (`file:///C:/?view=meseros#meseros`) y no encontraba nada.

Ahora todos los enlaces internos apuntan al **mismo archivo**:

| Botón | Antes | Ahora |
|---|---|---|
| Modo mesero | `/?view=meseros#meseros` | `?view=meseros#meseros` |
| Modo administrador | `/?view=admin#admin` | `?view=admin#admin` |
| Vista de meseros (desde el administrador) | `/?view=meseros` | `?view=meseros#meseros` |
| Volver a la carta / Ver la carta | `/` | `?` (la carta del mismo archivo) |

### 1.2 Las direcciones de cada vista
Supongamos que guardaste el archivo en `C:\MesaDorada\mesa-dorada-offline-v2.html`.

| Quiero ver | Escribe en la barra del navegador |
|---|---|
| Carta del cliente | `file:///C:/MesaDorada/mesa-dorada-offline-v2.html` |
| Carta de la mesa A2 (como si escaneara el QR) | `file:///C:/MesaDorada/mesa-dorada-offline-v2.html?mesa=A2` |
| Vista de meseros | `file:///C:/MesaDorada/mesa-dorada-offline-v2.html?view=meseros#meseros` |
| Vista del administrador | `file:///C:/MesaDorada/mesa-dorada-offline-v2.html?view=admin#admin` |

También basta con agregar `#meseros` o `#admin` al final de la dirección del archivo.

**Consejo:** la forma más fácil es abrir el archivo con doble clic, bajar al final de la carta y tocar **Modo mesero** o **Modo administrador**.

### 1.3 Regla importante para que todo se conecte
- Usa **el mismo navegador** (por ejemplo, todo en Chrome) y **pestañas o ventanas de ese navegador**.
- Las pestañas se hablan entre sí dentro del mismo computador. Un celular y un computador **no** se conectan en la versión sin internet; eso lo hace la versión en la tienda.
- No uses ventanas de incógnito mezcladas con normales: no comparten datos.
- Recomendación para presentar: tres ventanas lado a lado (cliente, mesero, administrador). Así se ve cómo un toque en una cambia las otras al instante.

### 1.4 Cómo volver
- Desde el mesero o el administrador: **Salir** cierra la sesión, y **Volver a la carta** abre la carta.
- Desde el administrador: el botón **Vista de meseros** abre la vista del mesero.
- La vista del mesero tiene el botón **Administrador** para ir al panel (pide el PIN del administrador).

---

## 2. Datos de prueba

| Perfil | PIN | Color |
|---|---|---|
| Carlos (mesero) | 2468 | Naranja |
| Lucía (mesera) | 1357 | Azul |
| Mateo (mesero) | 8024 | Café |
| Valentina (mesera) | 5791 | Vino |
| Administrador | 9090 | — |

| Zona | Mesas |
|---|---|
| Terraza | A1, A2, A3 |
| Salón | B1, B2 |
| Barra | C1, C2 |

En la pantalla de PIN aparece una pista con el PIN de prueba.

---

## 3. Vista del MESERO

### 3.1 Entrar
1. Abre **Modo mesero**.
2. Aparece **"¿Quién eres?"** con los meseros activos (círculos de color con iniciales).
3. Toca tu nombre, por ejemplo **Carlos**.
4. Escribe tu PIN (**2468**) con el teclado numérico y toca **Entrar**. Si te equivocas: "PIN incorrecto. Inténtalo de nuevo". Con **Borrar** corriges un número y con **Cambiar** eliges otra persona.

Al entrar, el administrador ve a Carlos "en línea" en **Equipo conectado**.

### 3.2 Qué hay en la pantalla (de arriba hacia abajo)
1. **Encabezado:**
   - marca y nombre del mesero;
   - **📅 Reservas**: abre el calendario;
   - **Colores**: qué significa cada color;
   - **🔔 Sonido**: activa las alarmas en este equipo;
   - **Solo mesas / Ver todo** (el ojito): esconde lo demás y deja solo el plano;
   - **Administrador** y **Salir**.
2. **Por atender:** avisos de los clientes, el más antiguo primero, con el botón **Atender mesa**.
3. **Contadores:** Ocupadas, Libres, Comensales en sala, Pedidos, Llamados.
4. **Plano de mesas** por zona (Terraza, Salón, Barra), con filtro **Todas** o por zona.
5. **Riel lateral:** tus mesas.

Lo primero que conviene tocar es **Activar alarmas en este equipo**. El navegador solo deja sonar audio después de un toque.

### 3.3 Leer una tarjeta de mesa
Ejemplo de tarjeta **A2** en azul:

```
 A2                     12 min
 Pedido nuevo · 3 pers.
 💰 $1.100       🛒      (C)
```

- **A2:** la mesa. **12 min:** tiempo en mesa (solo lo ve el personal).
- **Pedido nuevo:** el estado, que también se ve por el color (azul).
- **3 pers.:** comensales.
- **💰 $1.100:** lo que lleva la mesa (aproximado).
- **🛒:** el cliente está armando un pedido en este momento.
- **(C):** círculo naranja de Carlos, el mesero asignado. Si hay varios, se ve "+1".

### 3.4 Ejemplo 1 · Un cliente se sienta y pide
1. **Cliente (otra pestaña):** abre `…html?mesa=A2`, elige 3 comensales y toca **Iniciar**.
   - **Mesero:** suena "Mesa iniciada" y A2 pasa a **Ocupada** (azul petróleo oscuro).
2. **Cliente:** toca **Pulpo a la parrilla**, marca **Alioli de ajo** y toca **Agregar**. Luego agrega **Vino blanco de la casa · Botella**.
   - **Mesero:** aparece 🛒 en A2. Al tocar A2 se ve en **precarrito en vivo**: "1 x Pulpo a la parrilla · Alioli de ajo — $480" y "1 x Vino blanco de la casa (Botella) — $620", con su total.
3. **Cliente:** abre **Mi pedido** y toca **Enviar pedido al mesero**.
   - **Mesero:** suena "Pedido nuevo", A2 se pone **azul** y aparece arriba en **Por atender**. En la ficha: **Pedidos enviados #1** con la hora, y **💰 Lleva aprox. $1.100 · $367 por persona**.
4. **Mesero:** toca **Atender mesa**. El aviso desaparece y la mesa vuelve a **Ocupada**. El administrador registra el tiempo de respuesta.

### 3.5 Ejemplo 2 · Llamar al mesero y pedir la cuenta
1. **Cliente:** toca **Solicitar mesero**.
   - **Mesero:** suena una alarma, A2 se pone **roja** con "Llama al mesero" y aparece arriba con "esperando 0 min". El cliente ve "¡Tu mesero ya va por ti!".
2. **Mesero:** toca **Atender mesa**.
3. **Cliente:** toca **Pedir cuenta**.
   - **Mesero:** A2 se pone **ámbar** con "Pide la cuenta".
4. **Mesero:** lleva la cuenta (puede guiarse por **Lleva aprox.**), toca **Atender mesa** y, cuando se van, **Liberar mesa**.
   - A2 vuelve a **verde (Libre)** y la estancia queda guardada en las métricas.

### 3.6 Ejemplo 3 · Abrir una mesa a mano (cliente sin celular)
1. Toca **B1** (verde, Libre).
2. En la ficha escribe **Comensales: 2** y, opcional, **Nombre de la mesa: "Familia Ruiz"**.
3. Toca **Iniciar mesa**. B1 pasa a **Ocupada**.
4. Con **Ver la carta de esta mesa** se abre la carta de B1 en otra pestaña, por ejemplo para tomar el pedido en el celular del mesero.

### 3.7 Ejemplo 4 · Asignarse mesas y trabajar con varios meseros
1. Carlos toca A2 y elige **asignarse**. Aparece su círculo naranja (C) en la tarjeta.
2. Lucía entra en otra pestaña (PIN 1357), toca A2 y también se asigna. La tarjeta muestra "C +1".
3. Las mesas de cada uno aparecen en su riel lateral. El administrador ve en **Equipo conectado** cuántas mesas tiene cada uno.

### 3.8 Ejemplo 5 · Tomar una reserva desde la mesa
1. Toca **C1** y abre la sección de reserva **Reservar esta mesa**.
2. Completa: Fecha **Hoy**, Hora **8:30 p. m.**, Nombre **Andrea Gómez**, Teléfono **612 123 4567**, Personas **4**.
3. Toca **Guardar reserva**. Aparece "Reserva guardada ✓".
   - C1 muestra 📅 **8:30 p. m.**, y el administrador ve "Tomó: Carlos".
4. **Qué pasa con el tiempo:**
   - desde las **8:15** (15 min antes), C1 queda **Reservada / Mesa bloqueada** (violeta). Si alguien intenta sentar a otras personas, sale una alerta pidiendo confirmación;
   - a las **8:30**: **¡Llega la reserva!** (violeta fuerte);
   - después de las 8:30 y hasta las **9:00**: **Reserva atrasada** (vino), con "⚠️ Pasó la hora hace 10 min. Marca si llegó o no.".
5. Cuando llegan, toca **Llegó la reserva**: la mesa se abre a nombre de Andrea Gómez. Si no llegan, toca **No llegó**.
6. Al liberarla, sale un aviso verde: "Andrea Gómez estuvo 1 h 20 min".

### 3.9 Ejemplo 6 · El calendario de reservas
1. Toca **📅 Reservas**.
   - En el computador: calendario del mes a la izquierda (el número naranja indica cuántas reservas hay ese día) e información a la derecha.
   - En el celular: calendario arriba e información abajo.
2. Toca un día para ver sus reservas, o elige **Todas** para ver todas agrupadas por día.
3. Las cajas **Pendientes / Llegaron / No llegaron / Canceladas** también sirven como filtro.
4. **＋ Nueva reserva** abre el formulario en el lado derecho, con dos bloques: **¿Cuándo y dónde?** y **¿Quién reserva?**. **✕ Cerrar** vuelve a la lista.
5. Cada tarjeta tiene **✓ Llegó**, **✕ No llegó**, **✏️ Editar** y **Quitar**. El teléfono se puede tocar para llamar.
6. **Resueltas** (se abre y cierra) muestra cuántos llegaron, cuántos se fueron y cuánto estuvieron.

### 3.10 Cuando el administrador te saca
- Si el administrador toca **Expulsar**, verás: "El administrador cerró tu sesión. Vuelve a entrar con tu PIN."
- Si cierra el día: "Se cerró el día y tu sesión terminó. Vuelve a entrar con tu PIN en el próximo turno."

---

## 4. Vista del ADMINISTRADOR

### 4.1 Entrar
1. Toca **Modo administrador**.
2. Aparece **Entrada del administrador**.
3. Escribe **9090** y toca **Entrar**.

### 4.2 Cómo está organizado el panel
- **Encabezado:**
  - marca y título **Administración**;
  - **📅 Reservas**, **Colores**, **🌙 Cerrar día**, **Sonido**, **Salir**;
  - **Ir a una sección**: menú para saltar directo a cualquier parte.
- **Accesos rápidos** (píldoras) a cuatro grupos:
  1. **Sala en vivo:** Mesas, Por atender, Ahora.
  2. **Equipo y tiempos:** Equipo conectado, Tiempos por mesa.
  3. **Cierre del día:** Hoy, Cierre de operación, Días anteriores, Horario.
  4. **Herramientas:** Plano de mesas, Códigos QR, Accesos rápidos, Carta y configuración.

### 4.3 Ejemplo 1 · Mirar la sala en vivo
Con el ejemplo del mesero en marcha (A2 con pedido y B1 abierta a mano):
- **Mesas:** el mismo plano del mesero. Al tocar A2 se ve la misma ficha (precarrito, pedidos, Lleva aprox.). El administrador también puede atender, liberar y asignar meseros.
- **Por atender:** los mismos avisos del mesero.
- **Ahora:** por ejemplo "Mesas ocupadas 2 · Comensales 5 · Tiempo en mesa (prom.) 14 min · Por atender 1 · Más de 90 min 0".

### 4.4 Ejemplo 2 · Controlar al equipo
1. En **Equipo conectado** hay una tarjeta por mesero:
   - **Carlos:** punto verde "en línea" desde las 7:02 p. m., con un botón **Mesas 2** que muestra A2 y C1;
   - **Lucía:** "en segundo plano" (cambió de pestaña);
   - **Mateo:** "sin entrar hoy".
2. Arriba aparecen contadores: en línea, entraron hoy, sin entrar.
3. **Expulsar** a Carlos cierra su sesión al instante en su pestaña, y tiene que volver a poner el PIN.
4. El historial de conexiones registra quién entró y salió, y a qué hora.

### 4.5 Ejemplo 3 · Tiempos por mesa
Tabla en minutos:

| Mesa | Estancia | Resp. | Máx. | Visitas |
|---|---|---|---|---|
| A2 | 48 | 2 | 4 | 1 |
| B1 | 35 | 1 | 1 | 1 |

- **Estancia:** de que la mesa se abre a que se libera.
- **Resp. (respuesta):** del aviso del cliente a que alguien toca **Atender mesa**.
- **Máx.:** la respuesta más lenta.

### 4.6 Ejemplo 4 · Cierre del día (y cómo deshacerlo)
1. **Horario:** en **Horario** pon Abre **1:00 p. m.** y Cierra **11:00 p. m.**, y toca **Guardar horario**. A las 11:00 p. m. aparece "Ya pasó la hora de cierre. ¿Hacemos el cierre de hoy?", con **Hacer cierre** o **Más tarde**. Nunca se cierra solo.
2. **Hoy:** pedidos, comensales, mesas atendidas, llamados, avisos atendidos, respuesta promedio y máxima, estancia promedio y mesa más lenta.
3. Toca **🌙 Cerrar día**. El aviso de confirmación dice: "Aún hay mesas abiertas; al cerrar se liberan: A2, B1", y "Si te equivocas, podrás reanudar el día durante 12 horas". Elige **Confirmar cierre** o **Todavía no**.
4. **Al confirmar:**
   - se guarda el día en **Días anteriores**;
   - todas las mesas quedan libres en todas las pestañas;
   - los meseros quedan fuera.
5. Arriba aparece la tarjeta oscura **🌙 Día cerrado a las 11:04 p. m.**:
   - **↩ Reanudar día**: todo vuelve como estaba (mesas, pedidos, métricas). Sirve si se cerró por error;
   - **☀️ Nuevo día**: el cierre queda definitivo.
6. **Días anteriores:** lista de días cerrados (se guardan 31). Toca uno para ver el detalle, o **Descargar** para bajar el CSV y abrirlo en Excel.

### 4.7 Ejemplo 5 · Cambiar el plano de mesas
1. Ve a **Herramientas → Plano de mesas**.
2. Toca **Agregar zona** y escribe Letra **D**, Zona **Jardín**, Mesas **4**.
3. Toca **Guardar plano**. Aparecen D1 a D4 en el plano de todos y en los QR.
4. Con **Quitar zona** se elimina una zona.

### 4.8 Ejemplo 6 · Imprimir los QR
1. Ve a **Herramientas → Códigos QR por mesa**.
2. Elige qué mostrar en cada tarjeta: logo, nombre, frase, código, zona, texto ("Escanea para ver la carta y pedir") y detalles (por ejemplo "Wi-Fi: MesaDorada").
3. Elige los colores de la tarjeta, del QR y del texto.
4. Toca **Imprimir QR**. Sale una tarjeta por mesa con línea de corte ✂.
5. Cada QR lleva a la tienda real con la mesa ya elegida (`https://zfpt41-bw.myshopify.com/?mesa=A1`). Mientras la tienda tenga contraseña, al escanearlo pedirá la contraseña.

### 4.9 Ejemplo 7 · Carta y configuración
En **Herramientas → Carta y configuración**:

| Pestaña | Ejemplo |
|---|---|
| **Platos** | Toca **Ceviche de la bahía** → cambia el precio a **$310**, marca **Recomendado**, sube una foto nueva → **Guardar**. La carta del cliente cambia al recargar, con la estrella ★ Recomendado. También puedes **ocultar** un plato (por ejemplo, si se acabó el pulpo) o volver a la foto original. |
| **Alérgenos** | Edita **Sulfitos** → descripción "Vino y espumosos". |
| **Meseros** | Agrega **Sofía**, color verde, PIN **4321**, rol Mesero, activa. Ya puede entrar en Modo mesero. Si desactivas a Mateo, deja de aparecer en "¿Quién eres?". |
| **Paleta** | Elige **Olivo**: toda la plataforma cambia a fondo crema, texto verde oliva y acento mostaza. Para volver, elige **Mar de Cortés**. |
| **Marca** | Sube el logo y escribe nombre **Mesa Dorada** y frase **Cocina del mar · La Paz**. Aparecen en la portada del cliente, en los encabezados del personal y en los QR. |
| **Reservas** | Días máximos **2 → 7**, bloqueo **15 → 20 min**, tolerancia **30 → 15 min**. Aplica para todos. |

Todo se guarda en el navegador de ese computador. Los platos de muestra nunca se borran.

---

## 5. Guion de presentación completo (10 minutos)

Prepara tres ventanas del mismo navegador: **Cliente** (`?mesa=A2`), **Mesero** (`#meseros`) y **Administrador** (`#admin`).

1. **Administrador:** entra con 9090 y muestra el panel vacío ("Aún no hay mesas con clientes hoy").
2. **Mesero:** entra como Carlos (2468) y toca **Activar alarmas**. En el administrador, Carlos aparece en línea.
3. **Cliente:** 3 comensales → **Iniciar**. La carta muestra pestañas, fotos, alérgenos y ★ Recomendado.
   - En el mesero suena el aviso y A2 queda Ocupada.
4. **Cliente:** abre **Pulpo a la parrilla** (galería, aderezos, "Combina con") y agrégalo; luego agrega **Vino blanco · Botella**.
   - El mesero ve 🛒 y el precarrito en vivo.
5. **Cliente:** **Enviar pedido al mesero**.
   - En el mesero: azul, Pedido nuevo y **Lleva aprox. $1.100**. El cliente no ve el total.
6. **Mesero:** **Atender mesa**. En el administrador baja "Por atender" y aparece la respuesta.
7. **Cliente:** **Solicitar mesero** (rojo) y luego **Pedir cuenta** (ámbar). El mesero atiende y libera.
8. **Mesero:** reserva C1 para hoy, en 20 minutos. Se ve la etiqueta 📅 y luego "Mesa bloqueada".
9. **Administrador:** abre 📅 Reservas para mostrar el calendario, luego Tiempos por mesa y Hoy.
10. **Administrador:** **🌙 Cerrar día → Confirmar**. Todo queda libre y el mesero queda fuera. Toca **↩ Reanudar día**: todo vuelve. Para terminar, **☀️ Nuevo día** y **Días anteriores → Descargar**.
11. **Extra:** **Paleta → Olivo** para mostrar cómo cambia la marca en segundos.

---

## 6. Si algo no funciona

| Pasa esto | Solución |
|---|---|
| El botón Modo mesero abre `file:///C:/…` vacío | Usa esta versión v2, que ya lo corrige |
| Las pestañas no se ven entre sí | Que todas sean del mismo navegador y no estén en incógnito |
| No suena | Toca **Activar alarmas en este equipo** en cada pestaña del personal |
| Quedaron datos de pruebas anteriores | Administrador → **🌙 Cerrar día → ☀️ Nuevo día** para empezar en cero |
| Quiero empezar totalmente de cero | En el navegador, borra los datos del sitio (el almacenamiento local de ese archivo) |
| El QR pide contraseña | Es normal: apunta a la tienda real, que aún tiene contraseña |
| Celular y computador no se conectan | Es así en la versión sin internet. La conexión entre equipos es de la versión en la tienda |
