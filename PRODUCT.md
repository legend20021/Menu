# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

PHP 8.2 con PDO; compatible con MySQL/MariaDB y PostgreSQL. XAMPP se usa para desarrollo local con MySQL/MariaDB.

## Users

- Clientes que consultan la carta, eligen mesa y envían pedidos.
- Meseros que atienden mesas, reservas y llamadas.
- Administradores que administran la operación y la configuración.
- Un superadministrador que administra todas las cuentas.

## Product Purpose

Convertir el prototipo “Mesa Dorada” en una plataforma real e interconectada para carta digital, sala de mesas, pedidos, reservas, equipo y cierre de operación.

## Positioning

Conserva una sola experiencia visual y operativa entre cliente, mesero y administrador, con datos persistentes en MySQL/MariaDB o PostgreSQL y roles separados.

## Operating Context

- Mesa por código QR.
- Varias sesiones simultáneas: clientes, meseros y administradores.
- Gestión táctil en móvil y operación amplia en escritorio.
- Datos sensibles protegidos por sesiones y contraseñas hash.

## Capabilities and Constraints

- Carta pública responsive con categorías, fotos, opciones y pedidos.
- Entrada con sesión para mesero y administrador.
- Estado de mesas, reservas, asignaciones y eventos.
- CRUD de platos, categorías, alérgenos, meseros y marca.
- Sugerencias configurables de platos enviadas manualmente a una mesa activa.
- Umbral configurable de permanencia prolongada con indicador rojo y promedio diario de estancias cerradas.
- Historial y cierre de jornada.
- Superusuario inicial: Jonathan2014@gmail.com.
- Las credenciales se almacenan mediante `password_hash()` y no en texto plano.

## Brand Commitments

- Nombre: Mesa Dorada.
- Paleta base: arena `#F6F1E9`, petróleo `#16343D`, coral `#E2582B`, acento `#B8431C`.
- Tipografía y componentes visuales heredados del prototipo existente.
- Mobile-first, modales inferiores en celular y modales centrados en escritorio.

## Evidence on Hand

- [mesa-dorada-offline-v4-55128.html](RECURSOS/mesa-dorada-offline-v4-55128.html)
- [mesa-dorada-radiografia-7731.md](RECURSOS/mesa-dorada-radiografia-7731.md)
- [mesa-dorada-guia-meseros-admin-4417.md](RECURSOS/mesa-dorada-guia-meseros-admin-4417.md)
- [mesa-dorada-guia-8814.md](RECURSOS/mesa-dorada-guia-8814.md)

## Product Principles

- Mantener la experiencia visual del prototipo.
- Mantener el cliente libre de información interna de cocina y cobranza.
- Priorizar controles táctiles y estados claros.
- Persistir toda la operación antes de mostrar acciones locales.
- Separar claramente los permisos por rol.
