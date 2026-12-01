<!doctype html>
<html lang="es" dir="ltr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#16343D">
<link rel="icon" href="data:,">
<link rel="icon" type="image/png" href="favicon.png">
<link rel="shortcut icon" type="image/png" href="favicon.png">
<title>MENU · Carta digital</title>
<link rel="stylesheet" href="mesa-dorada.css?v=<?= filemtime(__DIR__ . '/mesa-dorada.css') ?>">



</head>
<body class="flex flex-col min-h-svh bg-surface text-on-surface font-body antialiased">
<main class="flex-1" id="main-content" tabindex="-1" data-template="index">
<h1 class="sr-only">MENU</h1>

<staff-router hidden class="block">
  <template data-view="meseros" data-title="Mesas" data-modules="__ASSET__s-dialog.js __ASSET__sound-controls.js __ASSET__waiter-app.js">
<staff-login
  id="waiter-login"
  data-role="waiter"
  data-locked="true"
  data-topic="mesa-dorada-250y0c4c5h29083z"
  data-label-kicked="El administrador cerró tu sesión. Vuelve a entrar con tu PIN."
  data-label-closed="Se cerró el día y tu sesión terminó. Vuelve a entrar con tu PIN en el próximo turno."
  class="fixed inset-0 z-[70] flex overflow-y-auto bg-surface p-4 text-on-surface data-[locked=false]:hidden print:hidden"
>
  <div class="m-auto flex w-full max-w-sm flex-col gap-5 rounded-[28px] bg-white p-6 shadow-[0_24px_60px_-28px_rgba(22,52,61,0.45)] ring-1 ring-on-surface/10">
    <div class="flex flex-col gap-1 text-center">
      <p class="text-[0.6875rem] font-bold uppercase tracking-[0.18em] text-interactive">MENU · Personal</p>
      <h2 class="font-heading text-2xl font-bold leading-tight">¿Quién eres?</h2>
      <p data-login-msg hidden class="mt-2 rounded-[14px] bg-[#B4441C]/10 px-3 py-2 text-sm font-semibold text-[#8F2E10]" role="status"></p>
    </div>

    <div data-step="pick" class="flex flex-col gap-3">
      <p class="text-center text-sm text-on-surface/70">Toca tu nombre y escribe tu PIN.</p>
      <ul role="list" data-people class="grid grid-cols-3 gap-1"></ul>
      <p data-people-empty hidden class="rounded-[14px] bg-on-surface/[0.04] p-3 text-center text-sm text-on-surface/70">No hay perfiles activos. Pide al administrador que te cree uno.</p>
    </div>

    <div data-step="pin" hidden class="flex flex-col items-center gap-4">
      <div class="flex items-center gap-2.5">
        <span data-pin-badge class="inline-flex size-10 items-center justify-center rounded-full text-sm font-bold text-white"></span>
        <span data-pin-name class="text-lg font-bold"></span>
        <button type="button" commandfor="waiter-login" command="--back" class="ms-1 rounded-full px-2.5 py-1 text-sm font-semibold text-support underline underline-offset-4">Cambiar</button>
      </div>
      <p class="text-sm text-on-surface/70">Escribe tu PIN</p>
      <div data-dots data-wrong="false" class="group/dots flex min-h-6 items-center justify-center gap-4" aria-hidden="true"><span data-dot data-filled="false" class="block size-4 rounded-full border-2 border-on-surface/35 transition-colors data-[filled=true]:border-on-surface data-[filled=true]:bg-on-surface group-data-[wrong=true]/dots:border-[#B4441C] group-data-[wrong=true]/dots:data-[filled=true]:bg-[#B4441C]"></span><span data-dot data-filled="false" class="block size-4 rounded-full border-2 border-on-surface/35 transition-colors data-[filled=true]:border-on-surface data-[filled=true]:bg-on-surface group-data-[wrong=true]/dots:border-[#B4441C] group-data-[wrong=true]/dots:data-[filled=true]:bg-[#B4441C]"></span><span data-dot data-filled="false" class="block size-4 rounded-full border-2 border-on-surface/35 transition-colors data-[filled=true]:border-on-surface data-[filled=true]:bg-on-surface group-data-[wrong=true]/dots:border-[#B4441C] group-data-[wrong=true]/dots:data-[filled=true]:bg-[#B4441C]"></span><span data-dot data-filled="false" class="block size-4 rounded-full border-2 border-on-surface/35 transition-colors data-[filled=true]:border-on-surface data-[filled=true]:bg-on-surface group-data-[wrong=true]/dots:border-[#B4441C] group-data-[wrong=true]/dots:data-[filled=true]:bg-[#B4441C]"></span><span data-dot data-filled="false" class="block size-4 rounded-full border-2 border-on-surface/35 transition-colors data-[filled=true]:border-on-surface data-[filled=true]:bg-on-surface group-data-[wrong=true]/dots:border-[#B4441C] group-data-[wrong=true]/dots:data-[filled=true]:bg-[#B4441C]"></span><span data-dot data-filled="false" class="block size-4 rounded-full border-2 border-on-surface/35 transition-colors data-[filled=true]:border-on-surface data-[filled=true]:bg-on-surface group-data-[wrong=true]/dots:border-[#B4441C] group-data-[wrong=true]/dots:data-[filled=true]:bg-[#B4441C]"></span></div>
      <p data-error hidden class="text-sm font-semibold text-[#B4441C]" role="alert">PIN incorrecto. Inténtalo de nuevo.</p>
      <div class="grid w-full max-w-[16rem] grid-cols-3 gap-2.5"><button type="button" commandfor="waiter-login" command="--key" data-key="1" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">1</button><button type="button" commandfor="waiter-login" command="--key" data-key="2" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">2</button><button type="button" commandfor="waiter-login" command="--key" data-key="3" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">3</button><button type="button" commandfor="waiter-login" command="--key" data-key="4" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">4</button><button type="button" commandfor="waiter-login" command="--key" data-key="5" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">5</button><button type="button" commandfor="waiter-login" command="--key" data-key="6" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">6</button><button type="button" commandfor="waiter-login" command="--key" data-key="7" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">7</button><button type="button" commandfor="waiter-login" command="--key" data-key="8" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">8</button><button type="button" commandfor="waiter-login" command="--key" data-key="9" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">9</button><button type="button" commandfor="waiter-login" command="--key" data-key="del" class="inline-flex h-14 items-center justify-center rounded-full text-xl text-on-surface/70 hover:bg-on-surface/5" aria-label="Borrar">⌫</button><button type="button" commandfor="waiter-login" command="--key" data-key="0" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">0</button><button type="button" commandfor="waiter-login" command="--enter" class="inline-flex h-14 items-center justify-center rounded-full bg-interactive text-base font-bold text-white hover:opacity-90 active:scale-95">Entrar</button></div>
    </div>

    <a href="?" class="text-center text-sm font-medium text-on-surface/60 underline underline-offset-4">Volver a la carta</a>
  </div>
</staff-login>
<script type="offline/module" data-asset="staff-login.js"></script>

<waiter-app
  id="waiter-app"
  class="mx-auto flex min-h-[80svh] w-full max-w-page min-w-0 flex-col gap-3 px-margin pb-24 pt-2 [&>*]:min-w-0 text-on-surface md:gap-5 md:pt-6"
  
data-topic="mesa-dorada-250y0c4c5h29083z" data-money-format="${{amount_with_comma_separator}}" data-label-table="Mesa" data-label-libre="Libre" data-stay-text="✓ La reserva de {name} estuvo {time} en la mesa (llegó a las {arrived})." data-label-proxima="Reserva más tarde" data-label-noshow="No llegó" data-label-reservada="Reservada" data-label-reservaya="¡Llega la reserva!" data-label-vencida="Reserva atrasada" data-label-ocupada="Ocupada" data-label-pedido="Pedido nuevo" data-label-atencion="Llama al mesero" data-label-cuenta="Pide la cuenta" data-label-start="Nuevos comensales" data-label-waiting="Esperando {m} min" data-label-title="MENU" data-brand-title data-alarm-waiter="Llama al mesero" data-alarm-bill="Pide la cuenta" data-alarm-order="Pedido nuevo" data-alarm-start="Llegaron nuevos comensales" data-toast-start="La mesa ya está activa. El equipo recibió el aviso y pronto te atenderá." data-toast-now="Ahora mismo" data-toast-dishes="{count} platos"

  data-label-all="Todas"
  data-label-guests="pers."
  data-label-mine="Mis mesas"
>
  <div class="flex items-center justify-between gap-3">
    <div class="flex flex-col gap-1">
    <p class="flex items-center gap-1.5 text-[0.6875rem] font-bold uppercase tracking-[0.18em] text-interactive"><img data-brand-logo hidden alt="" width="20" height="20" class="size-5 shrink-0 rounded-[6px] bg-white object-contain"><span data-brand-name>MENU · Personal</span></p>
    <h1 class="flex items-center gap-2 font-heading text-2xl leading-none">
      Mesas
      <span data-pending-badge hidden class="inline-flex h-7 min-w-7 items-center justify-center rounded-full bg-[#B4441C] px-2 font-sans text-sm font-bold text-white motion-safe:animate-bounce"></span>
    </h1>
    </div>
    <div class="flex min-w-0 flex-wrap items-center justify-end gap-1.5">
      <a href="?view=admin#admin" class="inline-flex h-9 shrink-0 items-center rounded-full bg-support px-3.5 text-sm font-semibold text-white">Administrador</a>
      <button type="button" data-open-staff-pin-change class="inline-flex h-9 shrink-0 items-center rounded-full bg-on-surface/[0.06] px-3 text-sm font-semibold hover:bg-on-surface/10">Cambiar PIN</button>
      <button type="button" commandfor="waiter-login" command="--logout" class="inline-flex h-9 shrink-0 items-center rounded-full bg-on-surface/[0.06] px-3.5 text-sm font-semibold hover:bg-on-surface/10">Salir</button>
      <a href="index.php" class="inline-flex h-9 shrink-0 items-center rounded-full px-3.5 text-sm font-semibold text-support ring-1 ring-support/25 hover:bg-support/5">Ver carta</a>
      <button type="button" commandfor="waiter-calendar" command="show-modal" class="inline-flex h-9 shrink-0 items-center gap-1.5 rounded-full bg-[#EFE9FB] px-3 text-sm font-semibold text-[#4C2F91] ring-1 ring-[#7C5CC4]/40 hover:bg-[#E3D9F7] print:hidden">📅 Reservas</button>
<dialog id="waiter-calendar" aria-labelledby="waiter-calendar-title" class="m-0 mt-auto h-[95svh] max-h-[95svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/60 md:m-auto md:h-[90svh] md:w-[min(72rem,calc(100%-2rem))] md:rounded-[28px]">
  <res-calendar
    id="waiter-calendar-cal"
    class="flex h-full flex-col"
    data-mode="list"
    data-role="waiter"
    data-topic="mesa-dorada-250y0c4c5h29083z"
    data-label-today="Hoy"
    data-label-tomorrow="Mañana"
    data-label-guests="pers."
    data-label-by="Tomó:"
    data-label-by-admin="Tomó: administrador"
    data-label-saved="Reserva guardada ✓"
    data-label-updated="Reserva actualizada ✓"
    data-label-offline="Sin conexión, intenta de nuevo"
    data-label-cancel-confirm="¿Quitar esta reserva? La mesa vuelve a quedar libre."
    data-label-new="Nueva reserva"
    data-label-edit="Editar reserva de {name}"
    data-label-save-new="Guardar reserva"
    data-label-save-edit="Guardar cambios"
    data-label-all="Todas las reservas"
    data-state-proxima="Pendiente"
    data-state-reservada="Mesa bloqueada"
    data-state-reservaya="Es la hora"
    data-state-vencida="¿Llegó?"
    data-state-noshow="No llegó"
    data-state-llego="Llegó"
    data-state-cancelada="Cancelada"
    data-d-in="⏳ Faltan {time}"
    data-d-locked="🔒 Mesa bloqueada · faltan {time}"
    data-d-now="⏰ Es la hora · tolerancia hasta las {time}"
    data-d-late="⚠️ Pasó la hora hace {time}. Marca si llegó o no."
    data-d-arrived="✓ Llegaron {time}"
    data-d-seated="✓ Llegaron a las {arrived} · en la mesa hace {time}"
    data-d-left="✓ Llegaron {arrived} · se fueron {left} · estuvieron {time}"
    data-d-noshow="✕ No llegaron"
    data-d-cancelled="Reserva quitada"
    data-d-future="📅 Reserva de otro día"
  ><div class="flex shrink-0 items-center justify-between gap-3 border-b border-on-surface/10 px-4 py-3 sm:px-6">
      <h2 id="waiter-calendar-title" class="text-xl font-bold leading-tight sm:text-2xl">📅 Calendario de reservas</h2>
      <button type="button" commandfor="waiter-calendar" command="close" class="inline-flex size-11 shrink-0 items-center justify-center rounded-full hover:bg-on-surface/5" aria-label="Cerrar"><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
    </div>

    <div class="grid min-h-0 flex-1 grid-cols-1 overflow-y-auto md:grid-cols-[22rem_minmax(0,1fr)] md:overflow-hidden"><aside class="flex flex-col gap-3 border-b border-on-surface/10 bg-white/60 p-4 md:overflow-y-auto md:border-b-0 md:border-e md:p-5">
        <div class="flex items-center justify-between gap-2">
          <button type="button" commandfor="waiter-calendar-cal" command="--month" data-delta="-1" class="inline-flex size-10 items-center justify-center rounded-full ring-1 ring-on-surface/15 hover:bg-on-surface/5 disabled:opacity-30" aria-label="Mes anterior">‹</button>
          <p data-cal-month class="text-lg font-bold first-letter:uppercase"></p>
          <button type="button" commandfor="waiter-calendar-cal" command="--month" data-delta="1" class="inline-flex size-10 items-center justify-center rounded-full ring-1 ring-on-surface/15 hover:bg-on-surface/5 disabled:opacity-30" aria-label="Mes siguiente">›</button>
        </div>
        <div class="grid grid-cols-7 gap-1 text-center text-[0.6875rem] font-bold uppercase text-on-surface/55" aria-hidden="true">
          <span>L</span><span>M</span><span>X</span><span>J</span><span>V</span><span>S</span><span>D</span>
        </div>
        <div data-cal-grid class="grid grid-cols-7 gap-1"></div>
        <template data-cal-cell>
          <button type="button" commandfor="waiter-calendar-cal" command="--day" aria-pressed="false" class="relative flex aspect-square min-h-10 flex-col items-center justify-center rounded-[12px] text-base font-semibold tabular-nums hover:bg-on-surface/5 disabled:pointer-events-none disabled:opacity-25 data-[outside=true]:text-on-surface/30 data-[past=true]:text-on-surface/55 data-[today=true]:ring-2 data-[today=true]:ring-on-surface aria-pressed:bg-[#6D4BA3] aria-pressed:text-white aria-pressed:ring-[#6D4BA3]">
            <span data-c-num></span>
            <span data-c-dot hidden class="absolute bottom-1 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-[#E2582B] px-1 text-[0.625rem] font-bold leading-none text-white"></span>
          </button>
        </template>
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-on-surface/65">
          <span class="flex items-center gap-1"><span class="size-3 rounded-[4px] ring-2 ring-on-surface"></span>Hoy</span>
          <span class="flex items-center gap-1"><span class="size-3 rounded-[4px] bg-[#6D4BA3]"></span>Día elegido</span>
          <span class="flex items-center gap-1"><span class="inline-flex h-3.5 min-w-3.5 items-center justify-center rounded-full bg-[#E2582B] text-[0.5rem] font-bold text-white">2</span>Reservas</span>
        </div>
        <p class="text-xs text-on-surface/60">Días máximos hacia adelante (lo decide el administrador): <strong data-cal-max></strong></p>
      </aside><section class="flex min-w-0 flex-col md:min-h-0"><div class="flex min-h-0 flex-1 flex-col in-data-[mode=form]:hidden">
          <div class="flex flex-col gap-3 border-b border-on-surface/10 px-4 pb-3 pt-4 sm:px-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div class="min-w-0">
                <p data-cal-title class="text-xl font-bold leading-tight first-letter:uppercase"></p>
                <div class="mt-1.5 inline-flex rounded-full bg-on-surface/[0.07] p-1" role="group" aria-label="Ver reservas">
                  <button type="button" commandfor="waiter-calendar-cal" command="--scope" data-scope="day" aria-pressed="true" class="h-9 rounded-full px-3.5 text-sm font-semibold text-on-surface/70 aria-pressed:bg-white aria-pressed:text-on-surface aria-pressed:shadow-sm">Día</button>
                  <button type="button" commandfor="waiter-calendar-cal" command="--scope" data-scope="all" aria-pressed="false" class="h-9 rounded-full px-3.5 text-sm font-semibold text-on-surface/70 aria-pressed:bg-white aria-pressed:text-on-surface aria-pressed:shadow-sm">Todas</button>
                </div>
              </div>
              <button type="button" commandfor="waiter-calendar-cal" command="--form-open" class="inline-flex h-12 items-center gap-2 rounded-full bg-[#6D4BA3] px-5 text-base font-bold text-white shadow-sm">＋ Nueva reserva</button>
            </div>
            <div class="grid grid-cols-4 gap-2" role="group" aria-label="Filtrar por estado">
              <button type="button" commandfor="waiter-calendar-cal" command="--filter" data-filter="pending" aria-pressed="false" class="flex flex-col items-center gap-0.5 rounded-[14px] bg-[#EFE9FB] px-1 py-2 text-[#4C2F91] ring-[#4C2F91] aria-pressed:ring-2"><span data-cal-count="pending" class="text-2xl font-bold leading-none tabular-nums">0</span><span class="text-xs font-semibold leading-tight">Pendientes</span></button>
              <button type="button" commandfor="waiter-calendar-cal" command="--filter" data-filter="arrived" aria-pressed="false" class="flex flex-col items-center gap-0.5 rounded-[14px] bg-[#E6F2EA] px-1 py-2 text-[#1F5E3A] ring-[#1F5E3A] aria-pressed:ring-2"><span data-cal-count="arrived" class="text-2xl font-bold leading-none tabular-nums">0</span><span class="text-xs font-semibold leading-tight">Llegaron</span></button>
              <button type="button" commandfor="waiter-calendar-cal" command="--filter" data-filter="missed" aria-pressed="false" class="flex flex-col items-center gap-0.5 rounded-[14px] bg-[#FBE7EC] px-1 py-2 text-[#9F1239] ring-[#9F1239] aria-pressed:ring-2"><span data-cal-count="missed" class="text-2xl font-bold leading-none tabular-nums">0</span><span class="text-xs font-semibold leading-tight">No llegaron</span></button>
              <button type="button" commandfor="waiter-calendar-cal" command="--filter" data-filter="cancelled" aria-pressed="false" class="flex flex-col items-center gap-0.5 rounded-[14px] bg-on-surface/[0.06] px-1 py-2 text-on-surface/75 ring-on-surface/50 aria-pressed:ring-2"><span data-cal-count="cancelled" class="text-2xl font-bold leading-none tabular-nums">0</span><span class="text-xs font-semibold leading-tight">Canceladas</span></button>
            </div>
          </div>
          <div class="flex flex-col gap-4 px-4 py-4 sm:px-6 md:min-h-0 md:flex-1 md:overflow-y-auto">
            <p data-cal-empty class="rounded-[16px] border border-dashed border-on-surface/20 px-4 py-10 text-center text-base text-on-surface/65">No hay reservas para mostrar este día.</p>
            <section data-cal-open-box class="flex flex-col gap-2">
              <h3 class="flex items-center gap-2 text-sm font-bold uppercase tracking-[0.12em] text-on-surface/60">Por llegar <span data-cal-open-count class="rounded-full bg-[#6D4BA3] px-2 py-0.5 text-xs text-white tabular-nums"></span></h3>
              <ul role="list" data-cal-list class="grid grid-cols-1 gap-2 xl:grid-cols-2"></ul>
            </section>
            <details data-cal-done-box class="group/done rounded-[18px] bg-on-surface/[0.03] ring-1 ring-on-surface/10">
              <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-2 px-4 text-sm font-bold uppercase tracking-[0.12em] text-on-surface/60"><span class="flex items-center gap-2">Resueltas <span data-cal-done-count class="rounded-full bg-on-surface/15 px-2 py-0.5 text-xs text-on-surface tabular-nums"></span></span><span class="inline-flex size-5 motion-safe:transition group-open/done:rotate-180" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M6 9l6 6 6-6"/>
</svg>
</span></summary>
              <ul role="list" data-cal-done class="grid grid-cols-1 gap-2 px-2.5 pb-2.5 xl:grid-cols-2"></ul>
            </details>
          </div>
        </div><div data-cal-form class="hidden min-h-0 flex-1 flex-col in-data-[mode=form]:flex">
          <div class="flex items-center justify-between gap-3 border-b border-on-surface/10 px-4 py-3.5 sm:px-6">
            <p data-cal-form-title class="min-w-0 truncate text-xl font-bold"></p>
            <button type="button" commandfor="waiter-calendar-cal" command="--form-close" class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded-full px-4 text-sm font-semibold ring-1 ring-on-surface/20 hover:bg-on-surface/5">✕ Cerrar</button>
          </div>
          <div class="flex flex-col gap-4 px-4 py-4 sm:px-6 md:min-h-0 md:flex-1 md:overflow-y-auto">
            <fieldset class="flex flex-col gap-3 rounded-[18px] bg-white p-4 ring-1 ring-on-surface/10">
              <legend class="float-left mb-1 w-full text-sm font-bold uppercase tracking-[0.12em] text-on-surface/60">¿Cuándo y dónde?</legend>
              <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <label class="flex min-w-0 flex-col gap-1.5 text-sm font-semibold text-on-surface/80">Día<select name="res_date" class="h-12 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-[#6D4BA3]"></select></label>
                <label class="flex min-w-0 flex-col gap-1.5 text-sm font-semibold text-on-surface/80"><span>Hora <span data-cal-ampm class="font-bold text-[#6D4BA3]"></span></span><input name="res_time" type="time" step="60" class="h-12 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-[#6D4BA3] tabular-nums"></label>
                <label class="flex min-w-0 flex-col gap-1.5 text-sm font-semibold text-on-surface/80">Mesa<select name="res_table" class="h-12 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-[#6D4BA3]"></select></label>
              </div>
            </fieldset>
            <fieldset class="flex flex-col gap-3 rounded-[18px] bg-white p-4 ring-1 ring-on-surface/10">
              <legend class="float-left mb-1 w-full text-sm font-bold uppercase tracking-[0.12em] text-on-surface/60">¿Quién reserva?</legend>
              <div class="grid grid-cols-1 gap-3 sm:grid-cols-[minmax(0,2fr)_minmax(0,2fr)_minmax(0,1fr)]">
                <label class="flex min-w-0 flex-col gap-1.5 text-sm font-semibold text-on-surface/80">Nombre de la reserva<input name="res_name" maxlength="40" autocomplete="off" class="h-12 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-[#6D4BA3]"></label>
                <label class="flex min-w-0 flex-col gap-1.5 text-sm font-semibold text-on-surface/80">Teléfono<input name="res_phone" type="tel" inputmode="tel" maxlength="20" autocomplete="off" class="h-12 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-[#6D4BA3]"></label>
                <label class="flex min-w-0 flex-col gap-1.5 text-sm font-semibold text-on-surface/80">Comensales<input name="res_guests" type="number" min="1" max="30" inputmode="numeric" class="h-12 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-[#6D4BA3]"></label>
              </div>
            </fieldset>
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-[minmax(0,1fr)_auto]">
              <button type="button" commandfor="waiter-calendar-cal" command="--cal-reserve" data-cal-save class="h-13 rounded-button bg-[#6D4BA3] text-base font-bold text-white"></button>
              <button type="button" commandfor="waiter-calendar-cal" command="--form-close" class="h-13 rounded-button px-6 text-base font-semibold text-on-surface/75 ring-1 ring-on-surface/20">Cancelar</button>
            </div>
          </div>
        </div>
        <p data-cal-msg role="status" aria-live="polite" class="shrink-0 px-5 py-2 text-center text-sm font-semibold text-[#2E7D4F] empty:hidden"></p>
      </section>
    </div>

    <template data-cal-heading>
      <li class="col-span-full pt-2 text-sm font-bold text-on-surface/70 first-letter:uppercase first:pt-0" data-h-text></li>
    </template>
    <template data-cal-row>
      <li class="flex flex-col gap-2.5 rounded-[18px] border-l-[6px] border-[#B9A6E6] bg-white p-3.5 shadow-[0_1px_2px_rgba(22,52,61,0.06)] ring-1 ring-on-surface/10 data-[state=reservada]:border-[#7C5CC4] data-[state=reservaya]:border-[#6D4BA3] data-[state=reservaya]:bg-[#F4EFFC] data-[state=vencida]:border-[#E9A23B] data-[state=vencida]:bg-[#FFF7EA] data-[state=noshow]:border-[#9F1239] data-[state=llego]:border-[#2E7D4F] data-[state=cancelada]:border-on-surface/25 data-[state=cancelada]:opacity-65">
        <div class="flex items-start gap-3">
          <div class="flex w-[4.25rem] shrink-0 flex-col items-center gap-1 rounded-[14px] bg-on-surface/[0.05] px-1 py-2">
            <span data-r-time class="text-xl font-bold leading-none tabular-nums"></span>
            <span data-r-ampm class="text-[0.6875rem] font-semibold leading-none text-on-surface/60"></span>
            <span data-r-table class="mt-0.5 rounded-full bg-on-surface px-2 py-0.5 text-xs font-bold text-white"></span>
          </div>
          <div class="flex min-w-0 flex-1 flex-col gap-1">
            <div class="flex items-start justify-between gap-2">
              <p data-r-name class="min-w-0 truncate text-lg font-bold uppercase leading-tight"></p>
              <span data-r-state class="shrink-0 rounded-full bg-[#EFE9FB] px-2.5 py-1 text-xs font-bold text-[#4C2F91] in-data-[state=reservada]:bg-[#7C5CC4] in-data-[state=reservada]:text-white in-data-[state=reservaya]:bg-[#6D4BA3] in-data-[state=reservaya]:text-white in-data-[state=vencida]:bg-[#E9A23B] in-data-[state=vencida]:text-on-surface in-data-[state=noshow]:bg-[#9F1239] in-data-[state=noshow]:text-white in-data-[state=llego]:bg-[#2E7D4F] in-data-[state=llego]:text-white in-data-[state=cancelada]:bg-on-surface/10 in-data-[state=cancelada]:text-on-surface/70"></span>
            </div>
            <p class="flex flex-wrap items-center gap-x-3 gap-y-0.5 text-sm text-on-surface/75">
              <span data-r-guests class="font-semibold"></span>
              <a data-r-phone hidden href="#" class="font-semibold text-on-surface underline underline-offset-4 before:content-['📞_']"></a>
              <span data-r-by class="text-xs"></span>
            </p>
            <p data-r-detail class="text-sm font-semibold"></p>
          </div>
        </div>
        <div data-r-actions class="flex flex-wrap gap-1.5">
          <button type="button" commandfor="waiter-calendar-cal" command="--cal-arrived" data-rid class="h-11 flex-1 rounded-full bg-[#2E7D4F] px-3 text-sm font-bold text-white">✓ Llegó</button>
          <button type="button" commandfor="waiter-calendar-cal" command="--cal-noshow" data-rid class="h-11 flex-1 rounded-full bg-[#9F1239] px-3 text-sm font-bold text-white">✕ No llegó</button>
          <button type="button" commandfor="waiter-calendar-cal" command="--cal-edit" data-rid class="h-11 flex-1 rounded-full bg-white px-3 text-sm font-semibold text-[#4C2F91] ring-1 ring-[#7C5CC4]/50">✏️ Editar</button>
          <button type="button" commandfor="waiter-calendar-cal" command="--cal-cancel" data-rid class="h-11 flex-1 rounded-full px-3 text-sm font-semibold text-on-surface/75 ring-1 ring-on-surface/25">Quitar</button>
        </div>
      </li>
    </template>
  </res-calendar>
</dialog>
<script type="offline/module" data-asset="res-calendar.js"></script>

      
<button type="button" commandfor="waiter-legend" command="show-modal" class="inline-flex h-9 shrink-0 items-center gap-1.5 rounded-full bg-white px-3 text-sm font-semibold ring-1 ring-on-surface/15 hover:bg-on-surface/5 print:hidden">
  <span class="flex -space-x-1" aria-hidden="true"><span class="size-3 rounded-full bg-[#2E7D4F] ring-2 ring-white"></span><span class="size-3 rounded-full bg-[#7C5CC4] ring-2 ring-white"></span><span class="size-3 rounded-full bg-[#B4441C] ring-2 ring-white"></span></span>
  Colores
</button>
<dialog id="waiter-legend" aria-labelledby="waiter-legend-title" class="m-0 mt-auto max-h-[90svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/60 md:m-auto md:max-w-lg md:rounded-[28px]">
  <div class="flex max-h-[90svh] flex-col">
    <div class="flex items-center justify-between gap-3 border-b border-on-surface/10 px-5 py-4">
      <h2 id="waiter-legend-title" class="text-xl font-bold">¿Qué significa cada color?</h2>
      <button type="button" commandfor="waiter-legend" command="close" class="inline-flex size-10 items-center justify-center rounded-full hover:bg-on-surface/5" aria-label="Cerrar"><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
    </div>
    <div class="flex min-h-0 flex-col gap-4 overflow-y-auto px-5 py-4">
      <p class="text-sm text-on-surface/70">Así se ven las mesas en el plano y en la franja de arriba. Los colores son los mismos para meseros y administrador.</p>

      <div class="flex flex-col gap-2">
        <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-on-surface/60">Mesas</h3>
        <ul role="list" class="flex flex-col gap-2">
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-[#E6F2EA] text-sm font-bold text-[#1F5E3A] ring-1 ring-[#2E7D4F]/40">A1</span><span class="text-sm"><strong>Libre</strong> · sin clientes, lista para sentar.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-on-surface text-sm font-bold text-white">A1</span><span class="text-sm"><strong>Ocupada</strong> · con clientes, todo en orden.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-support text-sm font-bold text-white">A1</span><span class="text-sm"><strong>Pedido nuevo</strong> · el cliente mandó un pedido; llévalo a cocina.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-[#B4441C] text-sm font-bold text-white ring-4 ring-[#B4441C]/30">A1 !</span><span class="text-sm"><strong>Llama al mesero</strong> · llamaron al mesero; ve cuanto antes.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-[#E9A23B] text-sm font-bold text-on-surface ring-4 ring-[#E9A23B]/35">A1</span><span class="text-sm"><strong>Pide la cuenta</strong> · pidieron la cuenta.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-on-surface text-sm font-bold text-white outline-3 outline-offset-2 outline-[#B4441C]">A1</span><span class="text-sm"><strong>Borde rojo</strong> · la mesa lleva más de <span data-long-stay-label>90</span> minutos.</span></li>
        </ul>
      </div>

      <div class="flex flex-col gap-2">
        <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-on-surface/60">Reservas</h3>
        <ul role="list" class="flex flex-col gap-2">
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 flex-col items-center justify-center rounded-[12px] bg-[#E6F2EA] text-[0.625rem] font-bold leading-tight text-[#1F5E3A] ring-1 ring-[#2E7D4F]/40">A1<span class="rounded-full bg-[#EFE9FB] px-1 text-[#4C2F91]">📅 20:00</span></span><span class="text-sm"><strong>Verde con 📅</strong> · la mesa está libre pero tiene reserva más tarde (se ve la hora).</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-[#EFE9FB] text-sm font-bold text-[#4C2F91] ring-2 ring-[#7C5CC4]">A1</span><span class="text-sm"><strong>Reservada</strong> · faltan pocos minutos para la reserva (los decides en Configuración > Reservas). La mesa queda bloqueada: no sientes a otras personas.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-[#6D4BA3] text-sm font-bold text-white ring-4 ring-[#6D4BA3]/35">A1</span><span class="text-sm"><strong>¡Llega la reserva!</strong> · es la hora de la reserva. Cuando llegue la gente toca "Llegó la reserva".</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-[#9F1239] text-sm font-bold text-white ring-4 ring-[#9F1239]/30">A1</span><span class="text-sm"><strong>Reserva atrasada</strong> · pasó la tolerancia y no llegaron. Márcala "No llegó" o quítala.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-on-surface text-[0.6875rem] font-bold text-white"><span class="rounded-full bg-[#EFE9FB] px-1.5 py-0.5 text-[#4C2F91]">📅</span></span><span class="text-sm"><strong>📅 en mesa ocupada</strong> · la mesa está ocupada pero tiene una reserva a esa hora.</span></li>
        </ul>
      </div>

      <div class="flex flex-col gap-2">
        <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-on-surface/60">Otras marcas</h3>
        <ul role="list" class="flex flex-col gap-2 text-sm">
          <li class="flex items-center gap-3"><span class="inline-flex w-14 shrink-0 justify-center"><span class="inline-flex h-6 min-w-6 items-center justify-center rounded-full bg-[#E2582B] px-1 text-[0.6875rem] font-bold text-white">CA</span></span><span>Círculo con iniciales: mesero a cargo de la mesa.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex w-14 shrink-0 justify-center"><span class="rounded-full bg-accent-soft px-1.5 py-0.5 text-xs font-bold text-on-surface">🛒 2</span></span><span>El cliente está armando su pedido (todavía no lo manda).</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex w-14 shrink-0 justify-center"><span class="size-3 rounded-full bg-[#2E7D4F]"></span></span><span>Mesero viendo la app ahora.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex w-14 shrink-0 justify-center"><span class="size-3 rounded-full bg-[#E9A23B]"></span></span><span>Mesero con la app en segundo plano.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex w-14 shrink-0 justify-center"><span class="size-3 rounded-full bg-on-surface/30"></span></span><span>Mesero que cerró la app o no ha entrado.</span></li>
        </ul>
      </div>
    </div>
  </div>
</dialog>

      <a href="index.php" class="inline-flex h-9 shrink-0 items-center rounded-full bg-on-surface px-3.5 text-sm font-semibold text-white">Ver carta</a>
    </div>
  </div>

  <div class="relative -mx-margin border-b border-on-surface/10 bg-surface px-margin py-2 print:hidden" role="region" aria-label="Mesas de un vistazo">
  <div class="flex items-center gap-2">
    <p class="flex shrink-0 flex-col gap-0.5 text-xs font-semibold leading-none tabular-nums">
      <span class="inline-flex items-center gap-1"><span class="size-2.5 rounded-full bg-[#2E7D4F]" aria-hidden="true"></span><span data-bubbles-free>0</span> libres</span>
      <span class="inline-flex items-center gap-1"><span class="size-2.5 rounded-full bg-on-surface" aria-hidden="true"></span><span data-bubbles-busy>0</span> ocupadas</span>
    </p>
    <button type="button" commandfor="waiter-app" command="--strip" data-dir="-1" class="hidden size-8 shrink-0 items-center justify-center rounded-full bg-white text-lg leading-none ring-1 ring-on-surface/15 hover:bg-surface-secondary md:inline-flex" aria-label="Ver mesas anteriores">‹</button>
    <ul role="list" data-bubbles data-strip class="flex min-w-0 flex-1 snap-x gap-1.5 overflow-x-auto scroll-smooth py-1 [scrollbar-width:none]"></ul>
    <button type="button" commandfor="waiter-app" command="--strip" data-dir="1" class="hidden size-8 shrink-0 items-center justify-center rounded-full bg-white text-lg leading-none ring-1 ring-on-surface/15 hover:bg-surface-secondary md:inline-flex" aria-label="Ver más mesas">›</button>
  </div>
  <template data-bubble-template>
    <li class="shrink-0 snap-start">
      <button type="button" commandfor="waiter-app" command="--open" class="relative inline-flex h-10 items-center gap-1.5 rounded-full bg-[#E6F2EA] ps-3 pe-3 text-[#1F5E3A] ring-1 ring-[#2E7D4F]/40 motion-safe:transition active:scale-95 data-[status=ocupada]:bg-on-surface data-[status=ocupada]:text-white data-[status=ocupada]:ring-transparent data-[status=pedido]:bg-support data-[status=pedido]:text-white data-[status=pedido]:ring-transparent data-[status=atencion]:bg-[#B4441C] data-[status=atencion]:text-white data-[status=atencion]:ring-transparent data-[status=cuenta]:bg-[#E9A23B] data-[status=cuenta]:text-on-surface data-[status=cuenta]:ring-transparent data-[res=reservada]:bg-[#EFE9FB] data-[res=reservada]:text-[#4C2F91] data-[res=reservada]:ring-2 data-[res=reservada]:ring-[#7C5CC4] data-[res=reservaya]:bg-[#6D4BA3] data-[res=reservaya]:text-white data-[res=reservaya]:ring-transparent data-[res=vencida]:bg-[#9F1239] data-[res=vencida]:text-white data-[res=vencida]:ring-transparent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-support">
        <span class="text-[0.9375rem] font-bold leading-none" data-b-code></span>
        <span class="text-xs font-semibold leading-none tabular-nums opacity-85 empty:hidden" data-b-time></span>
        <span data-b-waiter hidden class="inline-flex h-5 min-w-5 items-center justify-center rounded-full px-1 text-[0.625rem] font-bold leading-none text-white ring-2 ring-white/80"></span>
        <span data-b-alert hidden class="inline-flex size-[1.125rem] items-center justify-center rounded-full bg-white text-[0.6875rem] font-bold leading-none text-on-surface motion-safe:animate-pulse" aria-hidden="true">!</span>
      </button>
    </li>
  </template>
</div>
<div class="grid grid-cols-1 gap-3 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start lg:gap-x-6 lg:gap-y-4 xl:grid-cols-[minmax(0,1fr)_24rem]">
    <div class="min-w-0 lg:col-start-2 lg:row-start-1 in-data-[focus=tables]:hidden">
      <div class="flex items-center gap-2 rounded-full bg-white p-1 ps-1.5 ring-1 ring-on-surface/12">
        <span data-me-badge hidden class="inline-flex size-8 shrink-0 items-center justify-center rounded-full text-sm font-bold text-white"></span>
        <span class="shrink-0 text-sm font-semibold text-on-surface/75">Soy</span>
        <span data-me-name class="min-w-0 flex-1 truncate text-[0.9375rem] font-bold"></span>
      </div>
    </div>

    <section class="flex min-w-0 flex-col gap-2.5 lg:col-start-1 lg:row-span-2 lg:row-start-1" aria-labelledby="waiter-floor">
      <h2 id="waiter-floor" class="sr-only">Mesas</h2>
    <div class="-mx-margin px-margin lg:mx-0 lg:px-0">
      <div data-zones data-tour-fixed class="flex gap-2 overflow-x-auto [scrollbar-width:none]"></div>
      <template data-zone-template>
        <button type="button" commandfor="waiter-app" command="--zone" aria-pressed="false" class="h-10 shrink-0 rounded-full bg-white px-3.5 text-sm font-semibold whitespace-nowrap ring-1 ring-on-surface/15 aria-pressed:bg-on-surface aria-pressed:text-white aria-pressed:ring-transparent"></button>
      </template>
    </div>
    <div data-grid data-tour-fixed class="flex flex-col gap-4"></div>
    <p data-mine-empty hidden class="rounded-[16px] bg-white p-4 text-center text-base text-on-surface/75 ring-1 ring-on-surface/10">Todavía no tienes mesas. Abre una mesa y toca "Asignarme".</p>
    </section>

    <div class="min-w-0 lg:sticky lg:top-24 lg:col-start-2 lg:row-start-2">
    <section class="flex flex-col gap-2 in-data-[focus=tables]:hidden" aria-labelledby="waiter-alerts">
      <h2 id="waiter-alerts" class="text-base font-bold">Por atender</h2>
      
<div class="flex flex-col gap-3">
  <sound-controls id="waiter-sound" class="group/sound flex flex-col gap-2">
    <div class="flex flex-wrap items-center gap-2 rounded-[18px] bg-white p-2 ring-1 ring-on-surface/10">
      <button type="button" commandfor="waiter-sound" command="--mute" aria-pressed="false" class="inline-flex h-11 items-center gap-2 rounded-full bg-[#2E7D4F] px-4 text-sm font-semibold text-white aria-pressed:bg-on-surface/10 aria-pressed:text-on-surface">
        <span aria-hidden="true" class="group-data-[muted=true]/sound:hidden">🔊</span><span aria-hidden="true" class="hidden group-data-[muted=true]/sound:inline">🔇</span>
        <span class="group-data-[muted=true]/sound:hidden">Sonido</span><span class="hidden group-data-[muted=true]/sound:inline">Silenciado</span>
      </button>
      <label class="flex min-w-32 flex-1 items-center gap-2 px-1 text-sm font-medium text-on-surface">
        <span class="sr-only">Volumen</span>
        <span aria-hidden="true">🔈</span>
        <input type="range" name="volume" min="0" max="100" step="5" class="h-2 w-full cursor-pointer accent-[#2E7D4F]">
      </label>
      <button type="button" commandfor="waiter-sound" command="--test" class="h-11 rounded-full px-3 text-sm font-semibold text-support underline underline-offset-4">Probar</button>
      <button type="button" commandfor="waiter-sound" command="--remind" aria-pressed="true" class="h-11 rounded-full px-3 text-sm text-on-surface/70 aria-pressed:font-semibold aria-pressed:text-on-surface">
        <span aria-hidden="true">↻</span> Repetir
      </button>
    </div>
  </sound-controls>

  <p class="hidden rounded-[14px] bg-[#B4441C]/10 p-3 text-base font-medium text-accent-deep in-data-[online=false]:block">Sin conexión con los avisos. Revisa el internet de este equipo.</p>

  <ul role="list" data-alerts data-tour-fixed aria-live="polite" class="flex flex-col gap-2.5"></ul>
  <p class="flex items-center justify-center gap-2 rounded-[18px] bg-[#2E7D4F]/10 p-4 text-center text-base font-medium text-[#1F5C39] in-data-[has-alerts=true]:hidden"><span aria-hidden="true">✓</span>Todo al día: no hay mesas esperando.</p>
  <template data-alert-template>
    <li data-a-card class="table-alert-card flex flex-col gap-3 rounded-[20px] p-3.5 shadow-lg motion-safe:animate-[pulse_1.4s_ease-in-out_2]">
      <div class="flex items-center gap-3">
        <span class="inline-flex min-w-16 items-center justify-center rounded-[14px] bg-black/15 px-2 py-1.5 font-heading text-4xl leading-none" data-a-code></span>
        <span class="flex min-w-0 flex-1 flex-col">
          <span class="text-lg font-semibold leading-tight" data-a-status></span>
          <span class="text-sm font-medium" data-a-time></span>
        </span>
        <span data-a-count class="table-alert-count inline-flex size-9 shrink-0 items-center justify-center rounded-full text-base font-bold"></span>
      </div>
      <ul role="list" data-a-items class="flex flex-col gap-1 rounded-[14px] bg-black/15 p-2.5 text-sm font-medium empty:hidden"></ul>
      <button type="button" commandfor="waiter-app" command="--served" class="table-alert-action flex h-13 w-full items-center justify-center gap-2 rounded-[14px] text-base font-bold shadow-sm active:scale-[0.98]">
        <span aria-hidden="true">✓</span>Atender mesa
      </button>
    </li>
  </template>
</div>
<script type="offline/module" data-asset="sound-controls.js"></script>

    </section>
    </div>
  </div>

  <template data-area-template>
  <section class="flex flex-col gap-2">
    <h3 class="flex items-center justify-between gap-2 px-0.5">
      <span class="flex items-center gap-2"><span class="inline-flex size-6 items-center justify-center rounded-full bg-on-surface text-xs font-bold text-white" data-area-letter></span><span class="text-base font-bold" data-area-name></span></span>
      <span class="rounded-full bg-on-surface/[0.06] px-2 py-0.5 text-xs font-semibold text-on-surface/75"><span data-area-count></span> ocupadas</span>
    </h3>
    <ul role="list" data-area-tiles class="grid grid-cols-3 gap-2 min-[480px]:grid-cols-4 sm:grid-cols-5 lg:grid-cols-5 xl:grid-cols-6"></ul>
  </section>
</template>
<template data-tile-template>
  <li>
    <button type="button" commandfor="waiter-app" command="--open" class="relative flex h-[6.25rem] w-full flex-col justify-between rounded-[16px] bg-white p-2.5 text-start shadow-[0_1px_2px_rgba(22,52,61,0.06)] ring-1 ring-on-surface/12 motion-safe:transition active:scale-95 data-[status=ocupada]:bg-on-surface data-[status=ocupada]:text-white data-[status=ocupada]:ring-transparent data-[status=pedido]:bg-support data-[status=pedido]:text-white data-[status=pedido]:ring-transparent data-[status=atencion]:bg-[#B4441C] data-[status=atencion]:text-white data-[status=atencion]:ring-4 data-[status=atencion]:ring-[#B4441C]/30 data-[status=cuenta]:bg-[#E9A23B] data-[status=cuenta]:ring-4 data-[status=cuenta]:ring-[#E9A23B]/35 data-[res=reservada]:bg-[#EFE9FB] data-[res=reservada]:text-[#4C2F91] data-[res=reservada]:ring-2 data-[res=reservada]:ring-[#7C5CC4] data-[res=reservaya]:bg-[#6D4BA3] data-[res=reservaya]:text-white data-[res=reservaya]:ring-4 data-[res=reservaya]:ring-[#6D4BA3]/35 data-[res=vencida]:bg-[#9F1239] data-[res=vencida]:text-white data-[res=vencida]:ring-4 data-[res=vencida]:ring-[#9F1239]/30 data-[long=true]:outline-3 data-[long=true]:outline-offset-2 data-[long=true]:outline-[#B4441C] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-support">
      <span class="flex items-start justify-between gap-1">
        <span class="font-heading text-[1.75rem] font-bold leading-none" data-t-code></span>
        <span class="pt-0.5 text-sm font-bold tabular-nums opacity-90" data-t-time></span>
      </span>
      <span class="flex items-end justify-between gap-1">
        <span class="flex min-w-0 flex-col">
          <span class="line-clamp-2 text-[0.8125rem] font-bold leading-tight" data-t-status></span>
          <span class="text-xs leading-tight opacity-80" data-t-guests></span>
          <span data-t-spent hidden class="mt-0.5 w-fit rounded-full bg-black/15 px-1.5 py-0.5 text-[0.6875rem] font-bold leading-none tabular-nums"></span>
        </span>
        <span class="flex shrink-0 items-center gap-1">
        <span data-t-res hidden class="inline-flex shrink-0 items-center rounded-full bg-[#EFE9FB] px-1.5 py-0.5 text-[0.6875rem] font-bold leading-none text-[#4C2F91]"></span>
        <span data-t-waiter hidden class="inline-flex h-6 min-w-6 items-center justify-center rounded-full px-1 text-[0.6875rem] font-bold leading-none text-white ring-2 ring-white/70"></span>
        <span data-t-unassigned hidden class="inline-flex shrink-0 items-center rounded-full bg-[#FFF1C7] px-1.5 py-0.5 text-[0.6875rem] font-bold leading-none text-[#713F00] ring-1 ring-[#B7791F]/40" title="Mesa ocupada sin mesero asignado">Asignar</span>
        <span data-t-cart hidden class="inline-flex shrink-0 items-center gap-0.5 rounded-full bg-accent-soft px-1.5 py-0.5 text-xs font-bold leading-none text-on-surface" title="Precarrito"><span aria-hidden="true">🛒</span><span data-t-cart-count></span></span>
        </span>
      </span>
    </button>
  </li>
</template>

<div data-keep data-toasts aria-live="assertive" class="pointer-events-none fixed inset-x-0 top-[4.25rem] z-[60] mx-auto flex w-full max-w-md flex-col gap-2 px-3"></div>
<template data-toast-template>
  <div data-toast role="alert" class="group/toast pointer-events-auto flex items-center gap-2.5 rounded-[18px] bg-on-surface p-2 pe-1.5 text-white shadow-[0_14px_36px_-6px_rgba(12,33,39,0.55)] ring-2 ring-white data-[kind=atencion]:bg-[#B4441C] data-[kind=cuenta]:bg-[#E9A23B] data-[kind=cuenta]:text-on-surface data-[kind=pedido]:bg-support">
    <button type="button" commandfor="waiter-app" command="--open" data-code class="flex min-w-0 flex-1 items-center gap-2.5 text-start" aria-label="Ver mesa">
    <span class="inline-flex h-11 min-w-12 items-center justify-center rounded-[12px] bg-white px-2 text-xl font-bold leading-none text-on-surface" data-toast-code></span>
    <span class="flex min-w-0 flex-1 flex-col">
      <span class="text-base font-bold leading-tight" data-toast-title></span>
      <span class="truncate text-sm opacity-90" data-toast-body></span>
    </span>
    </button>
    <button type="button" commandfor="waiter-app" command="--served" data-code class="inline-flex h-11 shrink-0 items-center gap-1 rounded-full bg-white px-4 text-sm font-bold text-[#1F5E3A] shadow-sm active:scale-95">✓ Atender</button>
  </div>
</template>

<button type="button" data-keep commandfor="waiter-app" command="--focus" aria-pressed="false" class="group/eye fixed end-3 z-40 inline-flex h-10 items-center gap-1.5 rounded-full bg-on-surface ps-3 pe-3.5 text-sm font-bold text-white shadow-[0_10px_28px_rgba(12,33,39,0.35)] active:scale-95 aria-pressed:bg-accent-soft aria-pressed:text-on-surface print:hidden bottom-[calc(4.5rem+env(safe-area-inset-bottom))]">
  <svg class="size-[1.125rem] group-aria-pressed/eye:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
  <svg class="hidden size-[1.125rem] group-aria-pressed/eye:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
  <span class="group-aria-pressed/eye:hidden">Solo mesas</span>
  <span class="hidden group-aria-pressed/eye:inline">Ver todo</span>
</button>


  <div class="fixed inset-x-0 bottom-0 z-30 border-t border-on-surface/10 bg-surface/95 px-margin pb-[max(0.75rem,env(safe-area-inset-bottom))] pt-3 backdrop-blur-md in-data-[focus=tables]:hidden">
    <p class="mx-auto flex max-w-page items-center justify-between text-base"><span>Comensales en sala <strong class="text-xl font-bold" data-count-guests>0</strong></span><span class="text-sm font-medium text-on-surface/70" data-me-summary></span></p>
  </div>
  <s-dialog>
  <dialog id="table-sheet" aria-labelledby="table-sheet-title" data-res-cancel-confirm="¿Quitar esta reserva? La mesa vuelve a quedar libre." data-seat-warning="Esta mesa está RESERVADA a las {time} para {name}. ¿Seguro que quieres sentar a otras personas aquí?" data-label-today="Hoy" data-label-tomorrow="Mañana" class="table-sheet-dialog mx-auto mt-auto max-h-[92svh] rounded-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/60 md:m-auto">
    <div class="flex max-h-[92svh] flex-col">
      <div class="mx-auto mt-2.5 h-1.5 w-12 shrink-0 rounded-full bg-on-surface/15 md:hidden" aria-hidden="true"></div>
      <div class="flex shrink-0 items-center justify-between gap-3 px-4 pb-2 pt-2 md:pt-4">
        <div class="flex min-w-0 items-center gap-3">
          <h2 id="table-sheet-title" class="font-heading text-4xl leading-none" data-s-code></h2>
          <div class="min-w-0">
            <p class="truncate text-sm font-semibold"><span data-s-zone></span> · <span data-s-status></span></p>
            <p class="text-sm text-on-surface/75 in-data-[status=libre]:hidden"><strong class="font-bold text-on-surface" data-s-minutes>0</strong> min · desde <span data-s-since></span></p>
          </div>
        </div>
        <button type="button" commandfor="table-sheet" command="close" class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-surface-secondary" aria-label="Cerrar"><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex flex-col gap-3 overflow-y-auto overscroll-contain px-4 pb-[max(1rem,env(safe-area-inset-bottom))] pt-1"><div data-s-spent-box hidden class="flex items-center justify-between gap-3 rounded-[16px] bg-on-surface px-4 py-3 text-white">
          <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-white/70">💰 Lleva aprox.</p>
            <p data-s-spent-guest-row class="text-xs text-white/70">Por persona: <span data-s-spent-guest class="font-bold tabular-nums text-white"></span></p>
          </div>
          <p data-s-spent class="shrink-0 text-2xl font-bold tabular-nums"></p>
        </div>
        <div class="grid grid-cols-2 gap-2 in-data-[status=libre]:hidden">
          <button type="button" commandfor="waiter-app" command="--served" class="h-12 rounded-button bg-[#2E7D4F] text-base font-bold text-white">✓ Atender mesa</button>
          <button type="button" commandfor="waiter-app" command="--free" class="h-12 rounded-button text-base font-semibold ring-2 ring-on-surface/20">Liberar mesa</button>
        </div>

        <div class="flex flex-col gap-2 rounded-[18px] bg-white p-3 ring-1 ring-on-surface/10 in-data-[status=libre]:hidden">
          <div class="flex items-center justify-between gap-2">
            <p class="text-sm font-bold">Meseros de la mesa</p><button type="button" commandfor="waiter-app" command="--assign-me" class="h-8 shrink-0 rounded-full bg-on-surface px-3 text-xs font-bold text-white">Asignarme</button></div>
          <div data-s-waiters data-owner="waiter-app" class="flex flex-wrap gap-1.5" role="group" aria-label="Meseros de la mesa"></div>
          <p class="text-xs text-on-surface/65">Toca para sumar o quitar. Una mesa grande puede tener varios meseros.</p>
        </div>

        <section data-s-cart-box data-empty="true" class="group/cart rounded-[20px] bg-accent-tint p-3.5 ring-2 ring-accent-soft data-[empty=true]:bg-white data-[empty=true]:ring-1 data-[empty=true]:ring-on-surface/10 in-data-[status=libre]:hidden" aria-labelledby="table-sheet-cart-title">
          <div class="flex items-center justify-between gap-2">
            <h3 id="table-sheet-cart-title" class="flex items-center gap-2 text-base font-bold"><span aria-hidden="true">🛒</span>Precarrito <span class="inline-flex h-6 min-w-6 items-center justify-center rounded-full bg-on-surface px-1.5 text-xs font-bold text-white group-data-[empty=true]/cart:hidden" data-s-cart-count>0</span></h3>
            <span class="text-xs font-semibold text-on-surface/70 group-data-[empty=true]/cart:hidden">act. <span data-s-cart-at></span></span>
          </div>
          <p class="mt-0.5 text-sm text-on-surface/75">Lo que la mesa está eligiendo y aún no ha enviado.</p>
          <ul role="list" data-s-cart class="mt-1 divide-y divide-on-surface/10 group-data-[empty=true]/cart:hidden"></ul>
          <p class="mt-2 flex items-center justify-between border-t-2 border-dashed border-on-surface/15 pt-2 text-base font-bold group-data-[empty=true]/cart:hidden"><span>Total estimado</span><span class="tabular-nums" data-s-cart-total></span></p>
          <p class="mt-2 hidden text-sm font-medium text-on-surface/70 group-data-[empty=true]/cart:block">Todavía no han agregado platos.</p>
        </section>

        <section class="in-data-[status=libre]:hidden" aria-labelledby="table-sheet-orders-title">
          <h3 id="table-sheet-orders-title" class="mb-1.5 text-base font-bold">🍽️ Pedidos enviados</h3>
          <ul role="list" data-s-orders class="flex flex-col gap-2"></ul>
          <p data-s-orders-empty class="rounded-[14px] bg-white p-3 text-sm text-on-surface/75 ring-1 ring-on-surface/10">Todavía no hay pedidos.</p>
        </section>
        <section class="flex flex-col gap-2 rounded-[18px] bg-white p-3 ring-1 ring-on-surface/10 in-data-[status=libre]:hidden" aria-label="Sugerir un plato">
          <h3 class="text-base font-bold">Compartir sugerencia</h3>
          <p class="text-sm text-on-surface/70">Envía un aviso breve al menú de esta mesa.</p>
          <div class="grid grid-cols-[minmax(0,1fr)_auto] gap-2">
            <select name="offer" data-offer-select aria-label="Sugerencia para enviar" class="h-11 min-w-0 rounded-[12px] border-0 bg-surface px-3 text-sm ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></select>
            <button type="button" commandfor="waiter-app" command="--send-offer" class="h-11 rounded-full bg-on-surface px-4 text-sm font-bold text-white disabled:opacity-50">Enviar</button>
          </div>
          <p data-offer-status role="status" aria-live="polite" class="min-h-5 text-sm font-semibold text-on-surface/70"></p>
        </section>
        <section class="hidden flex-col gap-2.5 rounded-[18px] bg-[#EFE9FB] p-3.5 text-[#3B2370] ring-2 ring-[#7C5CC4] in-data-[has-res=true]:flex in-data-[res=reservaya]:bg-[#6D4BA3] in-data-[res=reservaya]:text-white in-data-[res=reservaya]:ring-[#6D4BA3]/40 in-data-[res=vencida]:bg-[#9F1239] in-data-[res=vencida]:text-white in-data-[res=vencida]:ring-[#9F1239]/40" aria-live="polite">
          <p class="text-xs font-bold uppercase tracking-[0.14em]">📅 <span data-s-res-state></span></p>
          <p class="text-xl font-bold leading-tight"><span data-s-res-name></span></p>
          <p class="text-base font-semibold">A las <span data-s-res-time class="tabular-nums"></span> · <span data-s-res-guests></span> pers.</p>
          <a data-s-res-phone hidden href="#" class="inline-flex w-fit items-center gap-1.5 text-base font-semibold underline underline-offset-4 before:content-['📞']"></a>
          <div class="grid grid-cols-2 gap-2">
            <button type="button" commandfor="waiter-app" command="--res-arrived" class="hidden h-12 items-center justify-center rounded-button bg-white text-base font-bold text-[#3B2370] in-data-[status=libre]:flex">✓ Llegó la reserva</button>
            <button type="button" commandfor="waiter-app" command="--res-cancel" class="h-12 rounded-button text-base font-semibold ring-2 ring-current/40">Quitar reserva</button>
          </div>
        </section>
        <details data-res-details class="group/res rounded-[18px] bg-white ring-1 ring-on-surface/10 in-data-[has-res=true]:hidden">
          <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-2 px-3.5 text-base font-bold"><span class="flex items-center gap-2"><span class="size-3 rounded-full bg-[#7C5CC4]" aria-hidden="true"></span>📅 Reservar esta mesa</span><span class="inline-flex size-5 motion-safe:transition group-open/res:rotate-180" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M6 9l6 6 6-6"/>
</svg>
</span></summary>
          <div class="flex flex-col gap-2 px-3.5 pb-3.5">
            <div class="grid grid-cols-2 gap-2">
              <label class="flex min-w-0 flex-col gap-1 text-sm font-medium"><span class="text-on-surface/75">Nombre de la reserva</span><input name="res_name" maxlength="40" autocomplete="off" class="h-12 w-full min-w-0 rounded-input border border-on-surface/20 bg-white px-3 text-base"></label>
              <label class="flex min-w-0 flex-col gap-1 text-sm font-medium"><span class="text-on-surface/75">Teléfono</span><input name="res_phone" type="tel" inputmode="tel" maxlength="20" autocomplete="off" class="h-12 w-full min-w-0 rounded-input border border-on-surface/20 bg-white px-3 text-base"></label>
            </div>
            <label class="flex flex-col gap-1 text-sm font-medium"><span class="text-on-surface/75">Día</span><select name="res_date" class="h-12 w-full min-w-0 rounded-input border border-on-surface/20 bg-white px-3 text-base"></select></label>
            <div class="grid grid-cols-2 gap-2">
              <label class="flex min-w-0 flex-col gap-1 text-sm font-medium"><span class="text-on-surface/75">Hora</span><input name="res_time" type="time" step="60" class="h-12 w-full min-w-0 rounded-input border border-on-surface/20 bg-white px-3 text-base tabular-nums"></label>
              <label class="flex min-w-0 flex-col gap-1 text-sm font-medium"><span class="text-on-surface/75">Comensales</span><input name="res_guests" type="number" min="1" max="30" inputmode="numeric" class="h-12 w-full min-w-0 rounded-input border border-on-surface/20 bg-white px-3 text-base"></label>
            </div>
            <button type="button" commandfor="waiter-app" command="--reserve" class="h-12 rounded-button bg-[#6D4BA3] text-base font-bold text-white">📅 Guardar reserva</button>
          </div>
        </details>

        <div class="grid grid-cols-[5rem_minmax(0,1fr)] gap-2">
          <label class="flex min-w-0 flex-col gap-1 text-sm font-medium"><span class="text-on-surface/75">Comensales</span><input name="guests" type="number" min="1" max="30" inputmode="numeric" class="h-12 w-full min-w-0 rounded-input border border-on-surface/20 bg-white px-3 text-base"></label>
          <label class="flex min-w-0 flex-col gap-1 text-sm font-medium"><span class="text-on-surface/75">Nombre de la mesa</span><input name="name" maxlength="30" class="h-12 w-full min-w-0 rounded-input border border-on-surface/20 bg-white px-3 text-base"></label>
        </div>
        <p class="hidden rounded-[12px] bg-[#FBE7EC] px-3 py-2 text-sm font-semibold text-[#9F1239] in-data-[seat-alert=true]:block">⚠️ Mesa reservada: si llegó la reserva, usa "Llegó la reserva". No sientes a otras personas.</p>
        <button type="button" commandfor="waiter-app" command="--seat" class="hidden h-13 items-center justify-center rounded-button bg-support text-base font-bold text-white in-data-[status=libre]:flex">Iniciar mesa</button>
        <a data-s-link href="?" target="_blank" rel="noopener" class="py-1 text-center text-sm font-medium text-on-surface/75 underline underline-offset-4">Ver la carta de esta mesa</a>
      </div>
    </div>
  </dialog>
</s-dialog>

</waiter-app>
</template>
  <template data-view="admin" data-title="Administración" data-modules="__ASSET__s-dialog.js __ASSET__sound-controls.js __ASSET__admin-panel.js">
<staff-login
  id="admin-login"
  data-role="admin"
  data-locked="true"
  data-topic="mesa-dorada-250y0c4c5h29083z"
  data-label-kicked="El administrador cerró tu sesión. Vuelve a entrar con tu PIN."
  data-label-closed="Se cerró el día y tu sesión terminó. Vuelve a entrar con tu PIN en el próximo turno."
  class="fixed inset-0 z-[70] flex overflow-y-auto bg-surface p-4 text-on-surface data-[locked=false]:hidden print:hidden"
>
  <div class="m-auto flex w-full max-w-sm flex-col gap-5 rounded-[28px] bg-white p-6 shadow-[0_24px_60px_-28px_rgba(22,52,61,0.45)] ring-1 ring-on-surface/10">
    <div class="flex flex-col gap-1 text-center">
      <p class="text-[0.6875rem] font-bold uppercase tracking-[0.18em] text-interactive">MENU · Personal</p>
      <h2 class="font-heading text-2xl font-bold leading-tight">Entrada del administrador</h2>
      <p data-login-msg hidden class="mt-2 rounded-[14px] bg-[#B4441C]/10 px-3 py-2 text-sm font-semibold text-[#8F2E10]" role="status"></p>
    </div>

    <div data-step="pick" class="flex flex-col gap-3">
      <p class="text-center text-sm text-on-surface/70">Toca tu nombre y escribe tu PIN.</p>
      <ul role="list" data-people class="grid grid-cols-3 gap-1"></ul>
      <p data-people-empty hidden class="rounded-[14px] bg-on-surface/[0.04] p-3 text-center text-sm text-on-surface/70">No hay perfiles activos. Pide al administrador que te cree uno.</p>
    </div>

    <div data-step="pin" hidden class="flex flex-col items-center gap-4">
      <div class="flex items-center gap-2.5">
        <span data-pin-badge class="inline-flex size-10 items-center justify-center rounded-full text-sm font-bold text-white"></span>
        <span data-pin-name class="text-lg font-bold"></span>
        <button type="button" commandfor="admin-login" command="--back" class="ms-1 rounded-full px-2.5 py-1 text-sm font-semibold text-support underline underline-offset-4">Cambiar</button>
      </div>
      <p class="text-sm text-on-surface/70">Escribe tu PIN</p>
      <div data-dots data-wrong="false" class="group/dots flex min-h-6 items-center justify-center gap-4" aria-hidden="true"><span data-dot data-filled="false" class="block size-4 rounded-full border-2 border-on-surface/35 transition-colors data-[filled=true]:border-on-surface data-[filled=true]:bg-on-surface group-data-[wrong=true]/dots:border-[#B4441C] group-data-[wrong=true]/dots:data-[filled=true]:bg-[#B4441C]"></span><span data-dot data-filled="false" class="block size-4 rounded-full border-2 border-on-surface/35 transition-colors data-[filled=true]:border-on-surface data-[filled=true]:bg-on-surface group-data-[wrong=true]/dots:border-[#B4441C] group-data-[wrong=true]/dots:data-[filled=true]:bg-[#B4441C]"></span><span data-dot data-filled="false" class="block size-4 rounded-full border-2 border-on-surface/35 transition-colors data-[filled=true]:border-on-surface data-[filled=true]:bg-on-surface group-data-[wrong=true]/dots:border-[#B4441C] group-data-[wrong=true]/dots:data-[filled=true]:bg-[#B4441C]"></span><span data-dot data-filled="false" class="block size-4 rounded-full border-2 border-on-surface/35 transition-colors data-[filled=true]:border-on-surface data-[filled=true]:bg-on-surface group-data-[wrong=true]/dots:border-[#B4441C] group-data-[wrong=true]/dots:data-[filled=true]:bg-[#B4441C]"></span><span data-dot data-filled="false" class="block size-4 rounded-full border-2 border-on-surface/35 transition-colors data-[filled=true]:border-on-surface data-[filled=true]:bg-on-surface group-data-[wrong=true]/dots:border-[#B4441C] group-data-[wrong=true]/dots:data-[filled=true]:bg-[#B4441C]"></span><span data-dot data-filled="false" class="block size-4 rounded-full border-2 border-on-surface/35 transition-colors data-[filled=true]:border-on-surface data-[filled=true]:bg-on-surface group-data-[wrong=true]/dots:border-[#B4441C] group-data-[wrong=true]/dots:data-[filled=true]:bg-[#B4441C]"></span></div>
      <p data-error hidden class="text-sm font-semibold text-[#B4441C]" role="alert">PIN incorrecto. Inténtalo de nuevo.</p>
      <div class="grid w-full max-w-[16rem] grid-cols-3 gap-2.5"><button type="button" commandfor="admin-login" command="--key" data-key="1" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">1</button><button type="button" commandfor="admin-login" command="--key" data-key="2" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">2</button><button type="button" commandfor="admin-login" command="--key" data-key="3" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">3</button><button type="button" commandfor="admin-login" command="--key" data-key="4" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">4</button><button type="button" commandfor="admin-login" command="--key" data-key="5" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">5</button><button type="button" commandfor="admin-login" command="--key" data-key="6" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">6</button><button type="button" commandfor="admin-login" command="--key" data-key="7" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">7</button><button type="button" commandfor="admin-login" command="--key" data-key="8" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">8</button><button type="button" commandfor="admin-login" command="--key" data-key="9" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">9</button><button type="button" commandfor="admin-login" command="--key" data-key="del" class="inline-flex h-14 items-center justify-center rounded-full text-xl text-on-surface/70 hover:bg-on-surface/5" aria-label="Borrar">⌫</button><button type="button" commandfor="admin-login" command="--key" data-key="0" class="inline-flex h-14 items-center justify-center rounded-full bg-on-surface/[0.05] text-2xl font-semibold tabular-nums hover:bg-on-surface/10 active:scale-95">0</button><button type="button" commandfor="admin-login" command="--enter" class="inline-flex h-14 items-center justify-center rounded-full bg-interactive text-base font-bold text-white hover:opacity-90 active:scale-95">Entrar</button></div>
    </div>

    <details class="rounded-[18px] bg-surface p-3 ring-1 ring-on-surface/10">
      <summary class="cursor-pointer rounded-full px-2 py-2 text-center text-sm font-semibold text-on-surface">Acceso de superadministrador</summary>
      <form data-superadmin-login class="mt-3 flex flex-col gap-3">
        <label class="flex flex-col gap-1 text-sm font-semibold">Correo
          <input name="email" type="email" autocomplete="username" required class="h-12 rounded-[12px] border border-on-surface/15 bg-white px-3 font-normal">
        </label>
        <label class="flex flex-col gap-1 text-sm font-semibold">Contraseña
          <span class="relative block">
            <input id="superadmin-login-password" name="password" type="password" autocomplete="current-password" required class="h-12 w-full rounded-[12px] border border-on-surface/15 bg-white ps-3 pe-12 font-normal">
            <button type="button" data-toggle-password aria-controls="superadmin-login-password" aria-label="Mostrar contraseña" aria-pressed="false" class="absolute inset-y-0 end-1 inline-flex size-10 items-center justify-center self-center rounded-full text-on-surface/70 hover:bg-on-surface/5 focus-visible:outline-2 focus-visible:outline-accent">
              <svg data-eye-open aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg data-eye-closed hidden aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 4-.8"/></svg>
            </button>
          </span>
        </label>
        <p data-superadmin-error hidden class="text-sm font-semibold text-[#B4441C]" role="alert"></p>
        <button type="submit" class="h-12 rounded-full bg-on-surface text-sm font-bold text-white">Entrar como superadministrador</button>
      </form>
      <form data-superadmin-password-change hidden class="mt-3 flex flex-col gap-3">
        <p class="text-sm text-on-surface/75">Esta contraseña temporal solo sirve una vez. Crea una nueva para continuar.</p>
        <label class="flex flex-col gap-1 text-sm font-semibold">Nueva contraseña
          <span class="relative block">
            <input id="superadmin-new-password" name="password" type="password" minlength="12" maxlength="128" autocomplete="new-password" aria-describedby="superadmin-password-requirement" required class="h-12 rounded-[12px] border border-on-surface/15 bg-white ps-3 pe-12 font-normal">
            <button type="button" data-toggle-password aria-controls="superadmin-new-password" aria-label="Mostrar contraseña" aria-pressed="false" class="absolute inset-y-0 end-1 inline-flex size-10 items-center justify-center self-center rounded-full text-on-surface/70 hover:bg-on-surface/5 focus-visible:outline-2 focus-visible:outline-accent">
              <svg data-eye-open aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg data-eye-closed hidden aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 4-.8"/></svg>
            </button>
          </span>
        </label>
        <p id="superadmin-password-requirement" data-password-requirement data-valid="false" role="status" aria-live="polite" class="flex items-center gap-1.5 text-xs font-semibold text-[#8F2E10]">
          <svg data-requirement-invalid aria-hidden="true" viewBox="0 0 20 20" fill="currentColor" class="size-4 shrink-0"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm2.3-10.3a1 1 0 0 0-1.4-1.4L10 7.2 9.1 6.3a1 1 0 0 0-1.4 1.4l.9.9-.9.9a1 1 0 1 0 1.4 1.4l.9-.9.9.9a1 1 0 0 0 1.4-1.4l-.9-.9.9-.9Z" clip-rule="evenodd"/></svg>
          <svg data-requirement-valid hidden aria-hidden="true" viewBox="0 0 20 20" fill="currentColor" class="size-4 shrink-0"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.7-10.3a1 1 0 0 0-1.4-1.4L9 9.6 7.7 8.3a1 1 0 0 0-1.4 1.4l2 2a1 1 0 0 0 1.4 0l4-4Z" clip-rule="evenodd"/></svg>
          <span data-requirement-text>Debe tener entre 12 y 128 caracteres.</span>
        </p>
        <p data-password-change-error hidden class="text-sm font-semibold text-[#B4441C]" role="alert"></p>
        <button type="submit" class="h-12 rounded-full bg-on-surface text-sm font-bold text-white">Guardar contraseña y entrar</button>
      </form>
    </details>

    <a href="?" class="text-center text-sm font-medium text-on-surface/60 underline underline-offset-4">Volver a la carta</a>
  </div>
</staff-login>
<script type="offline/module" data-asset="staff-login.js"></script>

<admin-panel
  id="admin-panel"
  class="mx-auto flex w-full max-w-page min-w-0 flex-col gap-4 overflow-x-clip px-margin pb-16 pt-2 text-on-surface md:gap-6 md:pt-6 lg:gap-8 [&>*]:min-w-0"
  
data-topic="mesa-dorada-250y0c4c5h29083z" data-money-format="${{amount_with_comma_separator}}" data-label-table="Mesa" data-label-libre="Libre" data-stay-text="✓ La reserva de {name} estuvo {time} en la mesa (llegó a las {arrived})." data-label-proxima="Reserva más tarde" data-label-noshow="No llegó" data-label-reservada="Reservada" data-label-reservaya="¡Llega la reserva!" data-label-vencida="Reserva atrasada" data-label-ocupada="Ocupada" data-label-pedido="Pedido nuevo" data-label-atencion="Llama al mesero" data-label-cuenta="Pide la cuenta" data-label-start="Nuevos comensales" data-label-waiting="Esperando {m} min" data-label-title="MENU" data-brand-title data-alarm-waiter="Llama al mesero" data-alarm-bill="Pide la cuenta" data-alarm-order="Pedido nuevo" data-alarm-start="Llegaron nuevos comensales" data-toast-start="La mesa ya está activa. El equipo recibió el aviso y pronto te atenderá." data-toast-now="Ahora mismo" data-toast-dishes="{count} platos"

  data-saved-label="Plano guardado"
  data-label-calls-count="{n} llamados"
  data-label-times-count="{n} veces"
  data-label-resp-short="Respuesta"
  data-label-no-order="Aún no ha pedido"
  data-label-unassigned="Sin asignar"
  data-closed-label="Día cerrado y guardado"
  data-resume-confirm="Las mesas, pedidos y métricas vuelven como estaban antes del cierre. Los meseros deben volver a entrar con su PIN."
  data-resumed-label="Día reanudado ✓ Todo volvió como estaba."
  data-new-day-confirm="El cierre queda definitivo: ya no se podrá reanudar. Las métricas se conservarán en el historial."
  data-new-day-label="Nuevo día iniciado ☀️"
  data-csv-headers="Fecha|Inicio|Cierre|Mesas atendidas|Comensales|Pedidos|Llamados|Avisos atendidos|Respuesta prom. (min)|Respuesta máx. (min)|Mesa resp. máx.|Estancia prom. (min)|Respuesta máx. por mesero"
  data-label-min="min"
  data-label-guests="pers."
  data-label-p-live="Viendo la app · entró {time}"
  data-label-p-away="En segundo plano · entró {time}"
  data-label-p-closed="Cerró la app a las {time}"
  data-label-p-out="Cerró sesión a las {time}"
  data-label-p-kicked="Lo sacaste a las {time}"
  data-label-p-none="No ha entrado hoy"
  data-label-kick-confirm="¿Cerrar la sesión de {name}? Tendrá que volver a entrar con su PIN."
  data-label-last="Última:"
  data-label-tables-of="Mesas de {name}"
  data-label-never="Sin conexiones"
  data-label-today="hoy"
  data-label-yesterday="ayer"
  data-label-ev-hello="Entró"
  data-label-ev-bye="Cerró sesión"
  data-label-ev-closed="Cerró la app"
  data-label-ev-reopen="Volvió a abrir"
  data-label-ev-kick="Lo sacaste"
  data-label-ev-close="Cierre del día"
>
  <div class="flex min-w-0 items-center justify-between gap-3 print:hidden">
    <div class="flex flex-col gap-1">
      <p class="flex items-center gap-1.5 text-[0.6875rem] font-bold uppercase tracking-[0.18em] text-interactive"><img data-brand-logo hidden alt="" width="20" height="20" class="size-5 shrink-0 rounded-[6px] bg-white object-contain"><span data-brand-name>MENU · Personal</span></p>
      <h1 class="font-heading text-2xl leading-none md:text-3xl">Administración</h1>
    </div>
    <div class="flex min-w-0 flex-wrap items-center justify-end gap-1.5">
      <button type="button" commandfor="menu-tour" command="--start" data-tour-role="admin" data-tour-fixed class="inline-flex h-9 shrink-0 items-center rounded-full px-3 text-sm font-semibold text-support underline underline-offset-4 print:hidden">¿Cómo funciona?</button>
      <button type="button" commandfor="admin-calendar" command="show-modal" class="inline-flex h-9 shrink-0 items-center gap-1.5 rounded-full bg-[#EFE9FB] px-3 text-sm font-semibold text-[#4C2F91] ring-1 ring-[#7C5CC4]/40 hover:bg-[#E3D9F7] print:hidden">📅 Reservas</button>
<dialog id="admin-calendar" aria-labelledby="admin-calendar-title" class="m-0 mt-auto h-[95svh] max-h-[95svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/60 md:m-auto md:h-[90svh] md:w-[min(72rem,calc(100%-2rem))] md:rounded-[28px]">
  <res-calendar
    id="admin-calendar-cal"
    class="flex h-full flex-col"
    data-mode="list"
    data-role="admin"
    data-topic="mesa-dorada-250y0c4c5h29083z"
    data-label-today="Hoy"
    data-label-tomorrow="Mañana"
    data-label-guests="pers."
    data-label-by="Tomó:"
    data-label-by-admin="Tomó: administrador"
    data-label-saved="Reserva guardada ✓"
    data-label-updated="Reserva actualizada ✓"
    data-label-offline="Sin conexión, intenta de nuevo"
    data-label-cancel-confirm="¿Quitar esta reserva? La mesa vuelve a quedar libre."
    data-label-new="Nueva reserva"
    data-label-edit="Editar reserva de {name}"
    data-label-save-new="Guardar reserva"
    data-label-save-edit="Guardar cambios"
    data-label-all="Todas las reservas"
    data-state-proxima="Pendiente"
    data-state-reservada="Mesa bloqueada"
    data-state-reservaya="Es la hora"
    data-state-vencida="¿Llegó?"
    data-state-noshow="No llegó"
    data-state-llego="Llegó"
    data-state-cancelada="Cancelada"
    data-d-in="⏳ Faltan {time}"
    data-d-locked="🔒 Mesa bloqueada · faltan {time}"
    data-d-now="⏰ Es la hora · tolerancia hasta las {time}"
    data-d-late="⚠️ Pasó la hora hace {time}. Marca si llegó o no."
    data-d-arrived="✓ Llegaron {time}"
    data-d-seated="✓ Llegaron a las {arrived} · en la mesa hace {time}"
    data-d-left="✓ Llegaron {arrived} · se fueron {left} · estuvieron {time}"
    data-d-noshow="✕ No llegaron"
    data-d-cancelled="Reserva quitada"
    data-d-future="📅 Reserva de otro día"
  ><div class="flex shrink-0 items-center justify-between gap-3 border-b border-on-surface/10 px-4 py-3 sm:px-6">
      <h2 id="admin-calendar-title" class="text-xl font-bold leading-tight sm:text-2xl">📅 Calendario de reservas</h2>
      <button type="button" commandfor="admin-calendar" command="close" class="inline-flex size-11 shrink-0 items-center justify-center rounded-full hover:bg-on-surface/5" aria-label="Cerrar"><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
    </div>

    <div class="grid min-h-0 flex-1 grid-cols-1 overflow-y-auto md:grid-cols-[22rem_minmax(0,1fr)] md:overflow-hidden"><aside class="flex flex-col gap-3 border-b border-on-surface/10 bg-white/60 p-4 md:overflow-y-auto md:border-b-0 md:border-e md:p-5">
        <div class="flex items-center justify-between gap-2">
          <button type="button" commandfor="admin-calendar-cal" command="--month" data-delta="-1" class="inline-flex size-10 items-center justify-center rounded-full ring-1 ring-on-surface/15 hover:bg-on-surface/5 disabled:opacity-30" aria-label="Mes anterior">‹</button>
          <p data-cal-month class="text-lg font-bold first-letter:uppercase"></p>
          <button type="button" commandfor="admin-calendar-cal" command="--month" data-delta="1" class="inline-flex size-10 items-center justify-center rounded-full ring-1 ring-on-surface/15 hover:bg-on-surface/5 disabled:opacity-30" aria-label="Mes siguiente">›</button>
        </div>
        <div class="grid grid-cols-7 gap-1 text-center text-[0.6875rem] font-bold uppercase text-on-surface/55" aria-hidden="true">
          <span>L</span><span>M</span><span>X</span><span>J</span><span>V</span><span>S</span><span>D</span>
        </div>
        <div data-cal-grid class="grid grid-cols-7 gap-1"></div>
        <template data-cal-cell>
          <button type="button" commandfor="admin-calendar-cal" command="--day" aria-pressed="false" class="relative flex aspect-square min-h-10 flex-col items-center justify-center rounded-[12px] text-base font-semibold tabular-nums hover:bg-on-surface/5 disabled:pointer-events-none disabled:opacity-25 data-[outside=true]:text-on-surface/30 data-[past=true]:text-on-surface/55 data-[today=true]:ring-2 data-[today=true]:ring-on-surface aria-pressed:bg-[#6D4BA3] aria-pressed:text-white aria-pressed:ring-[#6D4BA3]">
            <span data-c-num></span>
            <span data-c-dot hidden class="absolute bottom-1 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-[#E2582B] px-1 text-[0.625rem] font-bold leading-none text-white"></span>
          </button>
        </template>
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-on-surface/65">
          <span class="flex items-center gap-1"><span class="size-3 rounded-[4px] ring-2 ring-on-surface"></span>Hoy</span>
          <span class="flex items-center gap-1"><span class="size-3 rounded-[4px] bg-[#6D4BA3]"></span>Día elegido</span>
          <span class="flex items-center gap-1"><span class="inline-flex h-3.5 min-w-3.5 items-center justify-center rounded-full bg-[#E2582B] text-[0.5rem] font-bold text-white">2</span>Reservas</span>
        </div>
        <p class="text-xs text-on-surface/60">Días máximos hacia adelante (lo decide el administrador): <strong data-cal-max></strong></p>
      </aside><section class="flex min-w-0 flex-col md:min-h-0"><div class="flex min-h-0 flex-1 flex-col in-data-[mode=form]:hidden">
          <div class="flex flex-col gap-3 border-b border-on-surface/10 px-4 pb-3 pt-4 sm:px-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div class="min-w-0">
                <p data-cal-title class="text-xl font-bold leading-tight first-letter:uppercase"></p>
                <div class="mt-1.5 inline-flex rounded-full bg-on-surface/[0.07] p-1" role="group" aria-label="Ver reservas">
                  <button type="button" commandfor="admin-calendar-cal" command="--scope" data-scope="day" aria-pressed="true" class="h-9 rounded-full px-3.5 text-sm font-semibold text-on-surface/70 aria-pressed:bg-white aria-pressed:text-on-surface aria-pressed:shadow-sm">Día</button>
                  <button type="button" commandfor="admin-calendar-cal" command="--scope" data-scope="all" aria-pressed="false" class="h-9 rounded-full px-3.5 text-sm font-semibold text-on-surface/70 aria-pressed:bg-white aria-pressed:text-on-surface aria-pressed:shadow-sm">Todas</button>
                </div>
              </div>
              <button type="button" commandfor="admin-calendar-cal" command="--form-open" class="inline-flex h-12 items-center gap-2 rounded-full bg-[#6D4BA3] px-5 text-base font-bold text-white shadow-sm">＋ Nueva reserva</button>
            </div>
            <div class="grid grid-cols-4 gap-2" role="group" aria-label="Filtrar por estado">
              <button type="button" commandfor="admin-calendar-cal" command="--filter" data-filter="pending" aria-pressed="false" class="flex flex-col items-center gap-0.5 rounded-[14px] bg-[#EFE9FB] px-1 py-2 text-[#4C2F91] ring-[#4C2F91] aria-pressed:ring-2"><span data-cal-count="pending" class="text-2xl font-bold leading-none tabular-nums">0</span><span class="text-xs font-semibold leading-tight">Pendientes</span></button>
              <button type="button" commandfor="admin-calendar-cal" command="--filter" data-filter="arrived" aria-pressed="false" class="flex flex-col items-center gap-0.5 rounded-[14px] bg-[#E6F2EA] px-1 py-2 text-[#1F5E3A] ring-[#1F5E3A] aria-pressed:ring-2"><span data-cal-count="arrived" class="text-2xl font-bold leading-none tabular-nums">0</span><span class="text-xs font-semibold leading-tight">Llegaron</span></button>
              <button type="button" commandfor="admin-calendar-cal" command="--filter" data-filter="missed" aria-pressed="false" class="flex flex-col items-center gap-0.5 rounded-[14px] bg-[#FBE7EC] px-1 py-2 text-[#9F1239] ring-[#9F1239] aria-pressed:ring-2"><span data-cal-count="missed" class="text-2xl font-bold leading-none tabular-nums">0</span><span class="text-xs font-semibold leading-tight">No llegaron</span></button>
              <button type="button" commandfor="admin-calendar-cal" command="--filter" data-filter="cancelled" aria-pressed="false" class="flex flex-col items-center gap-0.5 rounded-[14px] bg-on-surface/[0.06] px-1 py-2 text-on-surface/75 ring-on-surface/50 aria-pressed:ring-2"><span data-cal-count="cancelled" class="text-2xl font-bold leading-none tabular-nums">0</span><span class="text-xs font-semibold leading-tight">Canceladas</span></button>
            </div>
          </div>
          <div class="flex flex-col gap-4 px-4 py-4 sm:px-6 md:min-h-0 md:flex-1 md:overflow-y-auto">
            <p data-cal-empty class="rounded-[16px] border border-dashed border-on-surface/20 px-4 py-10 text-center text-base text-on-surface/65">No hay reservas para mostrar este día.</p>
            <section data-cal-open-box class="flex flex-col gap-2">
              <h3 class="flex items-center gap-2 text-sm font-bold uppercase tracking-[0.12em] text-on-surface/60">Por llegar <span data-cal-open-count class="rounded-full bg-[#6D4BA3] px-2 py-0.5 text-xs text-white tabular-nums"></span></h3>
              <ul role="list" data-cal-list class="grid grid-cols-1 gap-2 xl:grid-cols-2"></ul>
            </section>
            <details data-cal-done-box class="group/done rounded-[18px] bg-on-surface/[0.03] ring-1 ring-on-surface/10">
              <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-2 px-4 text-sm font-bold uppercase tracking-[0.12em] text-on-surface/60"><span class="flex items-center gap-2">Resueltas <span data-cal-done-count class="rounded-full bg-on-surface/15 px-2 py-0.5 text-xs text-on-surface tabular-nums"></span></span><span class="inline-flex size-5 motion-safe:transition group-open/done:rotate-180" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M6 9l6 6 6-6"/>
</svg>
</span></summary>
              <ul role="list" data-cal-done class="grid grid-cols-1 gap-2 px-2.5 pb-2.5 xl:grid-cols-2"></ul>
            </details>
          </div>
        </div><div data-cal-form class="hidden min-h-0 flex-1 flex-col in-data-[mode=form]:flex">
          <div class="flex items-center justify-between gap-3 border-b border-on-surface/10 px-4 py-3.5 sm:px-6">
            <p data-cal-form-title class="min-w-0 truncate text-xl font-bold"></p>
            <button type="button" commandfor="admin-calendar-cal" command="--form-close" class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded-full px-4 text-sm font-semibold ring-1 ring-on-surface/20 hover:bg-on-surface/5">✕ Cerrar</button>
          </div>
          <div class="flex flex-col gap-4 px-4 py-4 sm:px-6 md:min-h-0 md:flex-1 md:overflow-y-auto">
            <fieldset class="flex flex-col gap-3 rounded-[18px] bg-white p-4 ring-1 ring-on-surface/10">
              <legend class="float-left mb-1 w-full text-sm font-bold uppercase tracking-[0.12em] text-on-surface/60">¿Cuándo y dónde?</legend>
              <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <label class="flex min-w-0 flex-col gap-1.5 text-sm font-semibold text-on-surface/80">Día<select name="res_date" class="h-12 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-[#6D4BA3]"></select></label>
                <label class="flex min-w-0 flex-col gap-1.5 text-sm font-semibold text-on-surface/80"><span>Hora <span data-cal-ampm class="font-bold text-[#6D4BA3]"></span></span><input name="res_time" type="time" step="60" class="h-12 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-[#6D4BA3] tabular-nums"></label>
                <label class="flex min-w-0 flex-col gap-1.5 text-sm font-semibold text-on-surface/80">Mesa<select name="res_table" class="h-12 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-[#6D4BA3]"></select></label>
              </div>
            </fieldset>
            <fieldset class="flex flex-col gap-3 rounded-[18px] bg-white p-4 ring-1 ring-on-surface/10">
              <legend class="float-left mb-1 w-full text-sm font-bold uppercase tracking-[0.12em] text-on-surface/60">¿Quién reserva?</legend>
              <div class="grid grid-cols-1 gap-3 sm:grid-cols-[minmax(0,2fr)_minmax(0,2fr)_minmax(0,1fr)]">
                <label class="flex min-w-0 flex-col gap-1.5 text-sm font-semibold text-on-surface/80">Nombre de la reserva<input name="res_name" maxlength="40" autocomplete="off" class="h-12 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-[#6D4BA3]"></label>
                <label class="flex min-w-0 flex-col gap-1.5 text-sm font-semibold text-on-surface/80">Teléfono<input name="res_phone" type="tel" inputmode="tel" maxlength="20" autocomplete="off" class="h-12 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-[#6D4BA3]"></label>
                <label class="flex min-w-0 flex-col gap-1.5 text-sm font-semibold text-on-surface/80">Comensales<input name="res_guests" type="number" min="1" max="30" inputmode="numeric" class="h-12 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-[#6D4BA3]"></label>
              </div>
            </fieldset>
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-[minmax(0,1fr)_auto]">
              <button type="button" commandfor="admin-calendar-cal" command="--cal-reserve" data-cal-save class="h-13 rounded-button bg-[#6D4BA3] text-base font-bold text-white"></button>
              <button type="button" commandfor="admin-calendar-cal" command="--form-close" class="h-13 rounded-button px-6 text-base font-semibold text-on-surface/75 ring-1 ring-on-surface/20">Cancelar</button>
            </div>
          </div>
        </div>
        <p data-cal-msg role="status" aria-live="polite" class="shrink-0 px-5 py-2 text-center text-sm font-semibold text-[#2E7D4F] empty:hidden"></p>
      </section>
    </div>

    <template data-cal-heading>
      <li class="col-span-full pt-2 text-sm font-bold text-on-surface/70 first-letter:uppercase first:pt-0" data-h-text></li>
    </template>
    <template data-cal-row>
      <li class="flex flex-col gap-2.5 rounded-[18px] border-l-[6px] border-[#B9A6E6] bg-white p-3.5 shadow-[0_1px_2px_rgba(22,52,61,0.06)] ring-1 ring-on-surface/10 data-[state=reservada]:border-[#7C5CC4] data-[state=reservaya]:border-[#6D4BA3] data-[state=reservaya]:bg-[#F4EFFC] data-[state=vencida]:border-[#E9A23B] data-[state=vencida]:bg-[#FFF7EA] data-[state=noshow]:border-[#9F1239] data-[state=llego]:border-[#2E7D4F] data-[state=cancelada]:border-on-surface/25 data-[state=cancelada]:opacity-65">
        <div class="flex items-start gap-3">
          <div class="flex w-[4.25rem] shrink-0 flex-col items-center gap-1 rounded-[14px] bg-on-surface/[0.05] px-1 py-2">
            <span data-r-time class="text-xl font-bold leading-none tabular-nums"></span>
            <span data-r-ampm class="text-[0.6875rem] font-semibold leading-none text-on-surface/60"></span>
            <span data-r-table class="mt-0.5 rounded-full bg-on-surface px-2 py-0.5 text-xs font-bold text-white"></span>
          </div>
          <div class="flex min-w-0 flex-1 flex-col gap-1">
            <div class="flex items-start justify-between gap-2">
              <p data-r-name class="min-w-0 truncate text-lg font-bold uppercase leading-tight"></p>
              <span data-r-state class="shrink-0 rounded-full bg-[#EFE9FB] px-2.5 py-1 text-xs font-bold text-[#4C2F91] in-data-[state=reservada]:bg-[#7C5CC4] in-data-[state=reservada]:text-white in-data-[state=reservaya]:bg-[#6D4BA3] in-data-[state=reservaya]:text-white in-data-[state=vencida]:bg-[#E9A23B] in-data-[state=vencida]:text-on-surface in-data-[state=noshow]:bg-[#9F1239] in-data-[state=noshow]:text-white in-data-[state=llego]:bg-[#2E7D4F] in-data-[state=llego]:text-white in-data-[state=cancelada]:bg-on-surface/10 in-data-[state=cancelada]:text-on-surface/70"></span>
            </div>
            <p class="flex flex-wrap items-center gap-x-3 gap-y-0.5 text-sm text-on-surface/75">
              <span data-r-guests class="font-semibold"></span>
              <a data-r-phone hidden href="#" class="font-semibold text-on-surface underline underline-offset-4 before:content-['📞_']"></a>
              <span data-r-by class="text-xs"></span>
            </p>
            <p data-r-detail class="text-sm font-semibold"></p>
          </div>
        </div>
        <div data-r-actions class="flex flex-wrap gap-1.5">
          <button type="button" commandfor="admin-calendar-cal" command="--cal-arrived" data-rid class="h-11 flex-1 rounded-full bg-[#2E7D4F] px-3 text-sm font-bold text-white">✓ Llegó</button>
          <button type="button" commandfor="admin-calendar-cal" command="--cal-noshow" data-rid class="h-11 flex-1 rounded-full bg-[#9F1239] px-3 text-sm font-bold text-white">✕ No llegó</button>
          <button type="button" commandfor="admin-calendar-cal" command="--cal-edit" data-rid class="h-11 flex-1 rounded-full bg-white px-3 text-sm font-semibold text-[#4C2F91] ring-1 ring-[#7C5CC4]/50">✏️ Editar</button>
          <button type="button" commandfor="admin-calendar-cal" command="--cal-cancel" data-rid class="h-11 flex-1 rounded-full px-3 text-sm font-semibold text-on-surface/75 ring-1 ring-on-surface/25">Quitar</button>
        </div>
      </li>
    </template>
  </res-calendar>
</dialog>
<script type="offline/module" data-asset="res-calendar.js"></script>
<button type="button" commandfor="admin-panel" command="--close-open" class="inline-flex h-9 shrink-0 items-center gap-1.5 rounded-full bg-on-surface px-3 text-sm font-semibold text-white print:hidden">🌙 Cerrar día</button>
      
<button type="button" commandfor="admin-legend" command="show-modal" class="inline-flex h-9 shrink-0 items-center gap-1.5 rounded-full bg-white px-3 text-sm font-semibold ring-1 ring-on-surface/15 hover:bg-on-surface/5 print:hidden">
  <span class="flex -space-x-1" aria-hidden="true"><span class="size-3 rounded-full bg-[#2E7D4F] ring-2 ring-white"></span><span class="size-3 rounded-full bg-[#7C5CC4] ring-2 ring-white"></span><span class="size-3 rounded-full bg-[#B4441C] ring-2 ring-white"></span></span>
  Colores
</button>
<dialog id="admin-legend" aria-labelledby="admin-legend-title" class="m-0 mt-auto max-h-[90svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/60 md:m-auto md:max-w-lg md:rounded-[28px]">
  <div class="flex max-h-[90svh] flex-col">
    <div class="flex items-center justify-between gap-3 border-b border-on-surface/10 px-5 py-4">
      <h2 id="admin-legend-title" class="text-xl font-bold">¿Qué significa cada color?</h2>
      <button type="button" commandfor="admin-legend" command="close" class="inline-flex size-10 items-center justify-center rounded-full hover:bg-on-surface/5" aria-label="Cerrar"><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
    </div>
    <div class="flex min-h-0 flex-col gap-4 overflow-y-auto px-5 py-4">
      <p class="text-sm text-on-surface/70">Así se ven las mesas en el plano y en la franja de arriba. Los colores son los mismos para meseros y administrador.</p>

      <div class="flex flex-col gap-2">
        <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-on-surface/60">Mesas</h3>
        <ul role="list" class="flex flex-col gap-2">
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-[#E6F2EA] text-sm font-bold text-[#1F5E3A] ring-1 ring-[#2E7D4F]/40">A1</span><span class="text-sm"><strong>Libre</strong> · sin clientes, lista para sentar.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-on-surface text-sm font-bold text-white">A1</span><span class="text-sm"><strong>Ocupada</strong> · con clientes, todo en orden.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-support text-sm font-bold text-white">A1</span><span class="text-sm"><strong>Pedido nuevo</strong> · el cliente mandó un pedido; llévalo a cocina.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-[#B4441C] text-sm font-bold text-white ring-4 ring-[#B4441C]/30">A1 !</span><span class="text-sm"><strong>Llama al mesero</strong> · llamaron al mesero; ve cuanto antes.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-[#E9A23B] text-sm font-bold text-on-surface ring-4 ring-[#E9A23B]/35">A1</span><span class="text-sm"><strong>Pide la cuenta</strong> · pidieron la cuenta.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-on-surface text-sm font-bold text-white outline-3 outline-offset-2 outline-[#B4441C]">A1</span><span class="text-sm"><strong>Borde rojo</strong> · la mesa lleva más de <span data-long-stay-label>90</span> minutos.</span></li>
        </ul>
      </div>

      <div class="flex flex-col gap-2">
        <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-on-surface/60">Reservas</h3>
        <ul role="list" class="flex flex-col gap-2">
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 flex-col items-center justify-center rounded-[12px] bg-[#E6F2EA] text-[0.625rem] font-bold leading-tight text-[#1F5E3A] ring-1 ring-[#2E7D4F]/40">A1<span class="rounded-full bg-[#EFE9FB] px-1 text-[#4C2F91]">📅 20:00</span></span><span class="text-sm"><strong>Verde con 📅</strong> · la mesa está libre pero tiene reserva más tarde (se ve la hora).</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-[#EFE9FB] text-sm font-bold text-[#4C2F91] ring-2 ring-[#7C5CC4]">A1</span><span class="text-sm"><strong>Reservada</strong> · faltan pocos minutos para la reserva (los decides en Configuración > Reservas). La mesa queda bloqueada: no sientes a otras personas.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-[#6D4BA3] text-sm font-bold text-white ring-4 ring-[#6D4BA3]/35">A1</span><span class="text-sm"><strong>¡Llega la reserva!</strong> · es la hora de la reserva. Cuando llegue la gente toca "Llegó la reserva".</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-[#9F1239] text-sm font-bold text-white ring-4 ring-[#9F1239]/30">A1</span><span class="text-sm"><strong>Reserva atrasada</strong> · pasó la tolerancia y no llegaron. Márcala "No llegó" o quítala.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex h-10 w-14 shrink-0 items-center justify-center rounded-[12px] bg-on-surface text-[0.6875rem] font-bold text-white"><span class="rounded-full bg-[#EFE9FB] px-1.5 py-0.5 text-[#4C2F91]">📅</span></span><span class="text-sm"><strong>📅 en mesa ocupada</strong> · la mesa está ocupada pero tiene una reserva a esa hora.</span></li>
        </ul>
      </div>

      <div class="flex flex-col gap-2">
        <h3 class="text-xs font-bold uppercase tracking-[0.14em] text-on-surface/60">Otras marcas</h3>
        <ul role="list" class="flex flex-col gap-2 text-sm">
          <li class="flex items-center gap-3"><span class="inline-flex w-14 shrink-0 justify-center"><span class="inline-flex h-6 min-w-6 items-center justify-center rounded-full bg-[#E2582B] px-1 text-[0.6875rem] font-bold text-white">CA</span></span><span>Círculo con iniciales: mesero a cargo de la mesa.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex w-14 shrink-0 justify-center"><span class="rounded-full bg-accent-soft px-1.5 py-0.5 text-xs font-bold text-on-surface">🛒 2</span></span><span>El cliente está armando su pedido (todavía no lo manda).</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex w-14 shrink-0 justify-center"><span class="size-3 rounded-full bg-[#2E7D4F]"></span></span><span>Mesero viendo la app ahora.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex w-14 shrink-0 justify-center"><span class="size-3 rounded-full bg-[#E9A23B]"></span></span><span>Mesero con la app en segundo plano.</span></li>
          <li class="flex items-center gap-3"><span class="inline-flex w-14 shrink-0 justify-center"><span class="size-3 rounded-full bg-on-surface/30"></span></span><span>Mesero que cerró la app o no ha entrado.</span></li>
        </ul>
      </div>
    </div>
  </div>
</dialog>

      <a href="?view=meseros#meseros" class="inline-flex h-9 shrink-0 items-center rounded-full bg-support px-3.5 text-sm font-semibold text-white">Meseros</a>
      <a href="index.php" class="inline-flex h-9 shrink-0 items-center rounded-full px-3.5 text-sm font-semibold text-support ring-1 ring-support/25 hover:bg-support/5">Carta</a>
      <button type="button" data-open-staff-pin-change class="inline-flex h-9 shrink-0 items-center rounded-full bg-on-surface/[0.06] px-3 text-sm font-semibold hover:bg-on-surface/10">Cambiar PIN</button>
      <button type="button" data-logout-for="admin-login" commandfor="admin-login" command="--logout" class="sa-logout inline-flex h-9 shrink-0 items-center rounded-full px-3.5 text-sm font-semibold">Salir</button>
    </div>
  </div>
  <nav class="w-full print:hidden in-data-[focus=tables]:hidden" aria-label="Ir a una sección">
    <ul role="list" class="flex min-w-0 flex-wrap gap-1.5">
      <li><a href="#admin-live" class="inline-flex min-h-10 items-center gap-2 rounded-full bg-white px-3 text-sm font-semibold text-on-surface ring-1 ring-on-surface/12 hover:bg-on-surface/5"><span aria-hidden="true" class="inline-flex size-6 items-center justify-center rounded-full bg-on-surface/[0.08] text-xs font-bold text-interactive">1</span>Sala en vivo</a></li>
      <li><a href="#admin-team" class="inline-flex min-h-10 items-center gap-2 rounded-full bg-white px-3 text-sm font-semibold text-on-surface ring-1 ring-on-surface/12 hover:bg-on-surface/5"><span aria-hidden="true" class="inline-flex size-6 items-center justify-center rounded-full bg-on-surface/[0.08] text-xs font-bold text-interactive">2</span>Equipo y tiempos</a></li>
      <li><a href="#admin-day" class="inline-flex min-h-10 items-center gap-2 rounded-full bg-white px-3 text-sm font-semibold text-on-surface ring-1 ring-on-surface/12 hover:bg-on-surface/5"><span aria-hidden="true" class="inline-flex size-6 items-center justify-center rounded-full bg-on-surface/[0.08] text-xs font-bold text-interactive">3</span>Cierre del día</a></li>
      <li><a href="#admin-tools" class="inline-flex min-h-10 items-center gap-2 rounded-full bg-white px-3 text-sm font-semibold text-on-surface ring-1 ring-on-surface/12 hover:bg-on-surface/5"><span aria-hidden="true" class="inline-flex size-6 items-center justify-center rounded-full bg-on-surface/[0.08] text-xs font-bold text-interactive">4</span>Herramientas</a></li>
    </ul>
  </nav>
  <dialog id="day-action-dialog" aria-labelledby="day-action-title" aria-describedby="day-action-message" class="m-auto w-[calc(100%-2rem)] max-w-md overflow-hidden rounded-[24px] border border-on-surface/10 bg-surface p-0 text-on-surface shadow-2xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm">
    <div class="flex flex-col gap-5 p-5 sm:p-6">
      <div class="flex items-start gap-4">
        <span class="inline-flex size-12 shrink-0 items-center justify-center rounded-full bg-accent-soft/30 text-accent" aria-hidden="true">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-6">
            <path d="M3 12a9 9 0 1 0 2.64-6.36L3 8"/>
            <path d="M3 3v5h5"/>
            <path d="M12 7v5l3 2"/>
          </svg>
        </span>
        <div class="flex min-w-0 flex-col gap-2 pt-0.5">
          <h2 id="day-action-title" class="text-xl font-bold leading-tight">¿Reanudar el día?</h2>
          <p id="day-action-message" class="text-sm leading-relaxed text-on-surface/75"></p>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-2">
        <button type="button" commandfor="admin-panel" command="--day-action-cancel" class="min-h-12 rounded-full px-4 text-sm font-semibold ring-1 ring-on-surface/15 hover:bg-on-surface/5">Cancelar</button>
        <button type="button" commandfor="admin-panel" command="--day-action-confirm" data-day-action-confirm class="min-h-12 rounded-full bg-accent-soft px-4 text-sm font-bold text-on-surface hover:bg-accent-soft">Reanudar día</button>
      </div>
    </div>
  </dialog>
  <section class="hidden flex-col gap-3 rounded-[22px] bg-ink-deep p-4 text-white shadow-lg ring-1 ring-white/10 in-data-[day-closed=true]:flex sm:flex-row sm:items-center sm:justify-between print:hidden" role="status">
    <div class="flex min-w-0 items-start gap-3">
      <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-white/10 text-2xl" aria-hidden="true">🌙</span>
      <div class="min-w-0">
        <p class="text-lg font-bold leading-tight">Día cerrado a las <span data-closed-at class="tabular-nums"></span></p>
        <p class="text-sm text-white/75">Las métricas ya quedaron guardadas en el historial (se guardan un mes). Si fue un error, reanuda el día y todo vuelve como estaba. Si no, empieza un nuevo día.</p>
      </div>
    </div>
    <div class="grid shrink-0 grid-cols-2 gap-2 sm:flex">
      <button type="button" commandfor="admin-panel" command="--resume-day" class="h-12 rounded-full bg-white/10 px-4 text-base font-bold text-white ring-1 ring-white/30 hover:bg-white/20">↩ Reanudar día</button>
      <button type="button" commandfor="admin-panel" command="--new-day" class="h-12 rounded-full bg-accent-soft px-4 text-base font-bold text-on-surface">☀️ Nuevo día</button>
    </div>
  </section><section class="in-data-[focus=tables]:hidden hidden flex-col gap-3 rounded-[20px] bg-on-surface p-4 text-white shadow-lg in-data-[close-due=true]:flex print:hidden" role="status">
    <div class="flex items-start gap-3">
      <span class="text-2xl" aria-hidden="true">🌙</span>
      <div class="flex flex-col gap-0.5">
        <p class="text-lg font-bold leading-tight">Ya pasó la hora de cierre <span data-close-at></span></p>
        <p class="text-sm text-white/85">¿Hacemos el cierre de hoy? Se guarda el día y las mesas quedan libres para mañana.</p>
      </div>
    </div>
    <div class="flex gap-2">
      <button type="button" commandfor="admin-panel" command="--close-open" class="h-12 flex-1 rounded-full bg-accent-soft px-4 text-base font-bold text-on-surface">Hacer cierre</button>
      <button type="button" commandfor="admin-panel" command="--close-later" class="h-12 rounded-full px-4 text-sm font-semibold text-white ring-1 ring-white/40">Más tarde</button>
    </div>
  </section>
  <a href="#admin-close" class="in-data-[focus=tables]:hidden hidden items-center gap-3 rounded-[18px] bg-accent-soft/30 p-3.5 text-on-surface ring-1 ring-accent-soft in-data-[hours=unset]:flex print:hidden">
    <span class="text-xl" aria-hidden="true">🕒</span>
    <span class="flex-1 text-base font-semibold leading-snug">¿A qué hora abre y cierra el restaurante? Así te aviso cuando toque hacer el cierre.</span>
    <span class="text-sm font-bold underline underline-offset-4">Configurar</span>
  </a>

  <div class="relative -mx-margin border-b border-on-surface/10 bg-surface px-margin py-2 print:hidden" role="region" aria-label="Mesas de un vistazo">
  <div class="flex items-center gap-2">
    <p class="flex shrink-0 flex-col gap-0.5 text-xs font-semibold leading-none tabular-nums">
      <span class="inline-flex items-center gap-1"><span class="size-2.5 rounded-full bg-[#2E7D4F]" aria-hidden="true"></span><span data-bubbles-free>0</span> libres</span>
      <span class="inline-flex items-center gap-1"><span class="size-2.5 rounded-full bg-on-surface" aria-hidden="true"></span><span data-bubbles-busy>0</span> ocupadas</span>
    </p>
    <button type="button" commandfor="admin-panel" command="--strip" data-dir="-1" class="hidden size-8 shrink-0 items-center justify-center rounded-full bg-white text-lg leading-none ring-1 ring-on-surface/15 hover:bg-surface-secondary md:inline-flex" aria-label="Ver mesas anteriores">‹</button>
    <ul role="list" data-bubbles data-strip class="flex min-w-0 flex-1 snap-x gap-1.5 overflow-x-auto scroll-smooth py-1 [scrollbar-width:none]"></ul>
    <button type="button" commandfor="admin-panel" command="--strip" data-dir="1" class="hidden size-8 shrink-0 items-center justify-center rounded-full bg-white text-lg leading-none ring-1 ring-on-surface/15 hover:bg-surface-secondary md:inline-flex" aria-label="Ver más mesas">›</button>
  </div>
  <template data-bubble-template>
    <li class="shrink-0 snap-start">
      <button type="button" commandfor="admin-panel" command="--open" class="relative inline-flex h-10 items-center gap-1.5 rounded-full bg-[#E6F2EA] ps-3 pe-3 text-[#1F5E3A] ring-1 ring-[#2E7D4F]/40 motion-safe:transition active:scale-95 data-[status=ocupada]:bg-on-surface data-[status=ocupada]:text-white data-[status=ocupada]:ring-transparent data-[status=pedido]:bg-support data-[status=pedido]:text-white data-[status=pedido]:ring-transparent data-[status=atencion]:bg-[#B4441C] data-[status=atencion]:text-white data-[status=atencion]:ring-transparent data-[status=cuenta]:bg-[#E9A23B] data-[status=cuenta]:text-on-surface data-[status=cuenta]:ring-transparent data-[res=reservada]:bg-[#EFE9FB] data-[res=reservada]:text-[#4C2F91] data-[res=reservada]:ring-2 data-[res=reservada]:ring-[#7C5CC4] data-[res=reservaya]:bg-[#6D4BA3] data-[res=reservaya]:text-white data-[res=reservaya]:ring-transparent data-[res=vencida]:bg-[#9F1239] data-[res=vencida]:text-white data-[res=vencida]:ring-transparent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-support">
        <span class="text-[0.9375rem] font-bold leading-none" data-b-code></span>
        <span class="text-xs font-semibold leading-none tabular-nums opacity-85 empty:hidden" data-b-time></span>
        <span data-b-waiter hidden class="inline-flex h-5 min-w-5 items-center justify-center rounded-full px-1 text-[0.625rem] font-bold leading-none text-white ring-2 ring-white/80"></span>
        <span data-b-alert hidden class="inline-flex size-[1.125rem] items-center justify-center rounded-full bg-white text-[0.6875rem] font-bold leading-none text-on-surface motion-safe:animate-pulse" aria-hidden="true">!</span>
      </button>
    </li>
  </template>
</div>
<section data-focus-now class="hidden flex-col gap-2 rounded-[18px] bg-white p-3 ring-1 ring-on-surface/10 print:hidden" aria-labelledby="admin-now-focus-title">
  <h2 id="admin-now-focus-title" class="text-sm font-bold">Ahora</h2>
  <dl class="grid grid-cols-2 gap-2 sm:grid-cols-4">
    <div class="flex min-h-14 flex-col justify-center rounded-[14px] bg-on-surface px-3 py-2 text-white">
      <dt class="text-xs font-medium leading-tight text-white/80">Mesas ocupadas</dt>
      <dd class="mt-1 text-xl font-bold leading-none tabular-nums" data-stat="busy">0/0</dd>
    </div>
    <div class="flex min-h-14 flex-col justify-center rounded-[14px] bg-surface-secondary px-3 py-2">
      <dt class="text-xs font-medium leading-tight text-on-surface/70">Comensales</dt>
      <dd class="mt-1 text-xl font-bold leading-none tabular-nums" data-stat="guests">0</dd>
    </div>
    <div class="flex min-h-14 flex-col justify-center rounded-[14px] bg-[#B4441C] px-3 py-2 text-white">
      <dt class="text-xs font-medium leading-tight text-white/85">Por atender</dt>
      <dd class="mt-1 text-xl font-bold leading-none tabular-nums" data-stat="pending">0</dd>
    </div>
    <div class="flex min-h-14 flex-col justify-center rounded-[14px] bg-surface-secondary px-3 py-2">
      <dt class="text-xs font-medium leading-tight text-on-surface/70">Tiempo en mesa (prom.)</dt>
      <dd class="mt-1 text-xl font-bold leading-none tabular-nums" data-stat="current">0 min</dd>
    </div>
  </dl>
</section>
<div id="admin-live" class="flex scroll-mt-20 flex-col gap-3">
    <div class="flex items-center gap-3 print:hidden in-data-[focus=tables]:hidden">
      <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-on-surface text-sm font-bold text-white" aria-hidden="true">1</span>
      <h2 class="text-xl font-bold leading-tight">Sala en vivo</h2>
      <span class="h-px flex-1 bg-on-surface/12" aria-hidden="true"></span>
    </div>
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start xl:grid-cols-[minmax(0,1fr)_24rem]">
    <section class="flex flex-col gap-2 print:hidden" aria-labelledby="admin-floor">
    <div class="flex flex-wrap items-center justify-between gap-2">
      <h3 id="admin-floor" class="text-base font-bold">Mesas</h3>
      <p class="text-sm font-medium text-on-surface/70">Toca una mesa</p>
    </div>
  <div data-grid data-tour-fixed class="flex flex-col gap-4"></div>

  </section>

      <aside class="flex min-w-0 flex-col gap-4">
  <section class="in-data-[focus=tables]:hidden flex flex-col gap-2 print:hidden" aria-labelledby="admin-alerts">
      <h3 id="admin-alerts" class="text-base font-bold">Por atender</h3>
      
<div class="flex flex-col gap-3">
  <sound-controls id="admin-sound" class="group/sound flex flex-col gap-2">
    <div class="flex flex-wrap items-center gap-2 rounded-[18px] bg-white p-2 ring-1 ring-on-surface/10">
      <button type="button" commandfor="admin-sound" command="--mute" aria-pressed="false" class="inline-flex h-11 items-center gap-2 rounded-full bg-[#2E7D4F] px-4 text-sm font-semibold text-white aria-pressed:bg-on-surface/10 aria-pressed:text-on-surface">
        <span aria-hidden="true" class="group-data-[muted=true]/sound:hidden">🔊</span><span aria-hidden="true" class="hidden group-data-[muted=true]/sound:inline">🔇</span>
        <span class="group-data-[muted=true]/sound:hidden">Sonido</span><span class="hidden group-data-[muted=true]/sound:inline">Silenciado</span>
      </button>
      <label class="flex min-w-32 flex-1 items-center gap-2 px-1 text-sm font-medium text-on-surface">
        <span class="sr-only">Volumen</span>
        <span aria-hidden="true">🔈</span>
        <input type="range" name="volume" min="0" max="100" step="5" class="h-2 w-full cursor-pointer accent-[#2E7D4F]">
      </label>
      <button type="button" commandfor="admin-sound" command="--test" class="h-11 rounded-full px-3 text-sm font-semibold text-support underline underline-offset-4">Probar</button>
      <button type="button" commandfor="admin-sound" command="--remind" aria-pressed="true" class="h-11 rounded-full px-3 text-sm text-on-surface/70 aria-pressed:font-semibold aria-pressed:text-on-surface">
        <span aria-hidden="true">↻</span> Repetir
      </button>
    </div>
  </sound-controls>

  <p class="hidden rounded-[14px] bg-[#B4441C]/10 p-3 text-base font-medium text-accent-deep in-data-[online=false]:block">Sin conexión con los avisos. Revisa el internet de este equipo.</p>

  <ul role="list" data-alerts data-tour-fixed aria-live="polite" class="flex flex-col gap-2.5"></ul>
  <p class="flex items-center justify-center gap-2 rounded-[18px] bg-[#2E7D4F]/10 p-4 text-center text-base font-medium text-[#1F5C39] in-data-[has-alerts=true]:hidden"><span aria-hidden="true">✓</span>Todo al día: no hay mesas esperando.</p>
  <template data-alert-template>
    <li data-a-card class="table-alert-card flex flex-col gap-3 rounded-[20px] p-3.5 shadow-lg motion-safe:animate-[pulse_1.4s_ease-in-out_2]">
      <div class="flex items-center gap-3">
        <span class="inline-flex min-w-16 items-center justify-center rounded-[14px] bg-black/15 px-2 py-1.5 font-heading text-4xl leading-none" data-a-code></span>
        <span class="flex min-w-0 flex-1 flex-col">
          <span class="text-lg font-semibold leading-tight" data-a-status></span>
          <span class="text-sm font-medium" data-a-time></span>
        </span>
        <span data-a-count class="table-alert-count inline-flex size-9 shrink-0 items-center justify-center rounded-full text-base font-bold"></span>
      </div>
      <ul role="list" data-a-items class="flex flex-col gap-1 rounded-[14px] bg-black/15 p-2.5 text-sm font-medium empty:hidden"></ul>
      <button type="button" commandfor="admin-panel" command="--served" class="table-alert-action flex h-13 w-full items-center justify-center gap-2 rounded-[14px] text-base font-bold shadow-sm active:scale-[0.98]">
        <span aria-hidden="true">✓</span>Atender mesa
      </button>
    </li>
  </template>
</div>
<script type="offline/module" data-asset="sound-controls.js"></script>

    </section>
  <section class="in-data-[focus=tables]:hidden flex flex-col gap-2 print:hidden" aria-labelledby="admin-now">
    <h3 id="admin-now" class="text-base font-bold">Ahora</h3>
    <dl class="grid grid-cols-2 gap-2 sm:grid-cols-4 lg:grid-cols-2">
      <div class="rounded-[18px] bg-on-surface p-3.5 text-white"><dt class="text-sm font-medium text-white/85">Mesas ocupadas</dt><dd class="mt-1 text-3xl font-bold" data-stat="busy">0/0</dd></div>
      <div class="rounded-[18px] bg-white p-3.5 ring-1 ring-on-surface/10"><dt class="text-sm font-medium text-on-surface/75">Comensales</dt><dd class="mt-1 text-3xl font-bold" data-stat="guests">0</dd></div>
      <div class="rounded-[18px] bg-[#B4441C] p-3.5 text-white"><dt class="text-sm font-medium text-white/90">Por atender</dt><dd class="mt-1 text-3xl font-bold" data-stat="pending">0</dd></div>
      <div class="rounded-[18px] bg-white p-3.5 ring-1 ring-on-surface/10"><dt class="text-sm font-medium text-on-surface/75">Tiempo en mesa (prom.)</dt><dd class="mt-1 text-3xl font-bold" data-stat="current">0 min</dd></div>
    </dl>
  </section>
      </aside>
    </div>
  </div><div id="admin-team" class="flex scroll-mt-20 flex-col gap-3 in-data-[focus=tables]:hidden">
    <div class="flex items-center gap-3 print:hidden">
      <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-on-surface text-sm font-bold text-white" aria-hidden="true">2</span>
      <h2 class="text-xl font-bold leading-tight">Equipo y tiempos</h2>
      <span class="h-px flex-1 bg-on-surface/12" aria-hidden="true"></span>
    </div>
  <details id="admin-crew" open class="scroll-mt-20 in-data-[focus=tables]:hidden group/crew rounded-[20px] bg-on-surface/[0.04] ring-1 ring-on-surface/10 print:hidden">
    <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-3 px-4 text-base font-bold">
      <span class="flex items-center gap-2">Equipo de meseros <span class="rounded-full bg-white px-2 py-0.5 text-xs font-semibold text-on-surface/75 ring-1 ring-on-surface/10">Atendiendo <span data-crew-working>0/4</span></span></span>
      <span class="inline-flex size-5 motion-safe:transition group-open/crew:rotate-180" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M6 9l6 6 6-6"/>
</svg>
</span>
    </summary>
    <p class="px-4 pb-2 text-sm text-on-surface/70">La actividad se actualiza cuando cada persona entra con su perfil. Cada mesero puede asignarse una mesa desde su dispositivo.</p><ul role="list" class="flex flex-wrap gap-1.5 px-4 pb-2.5 text-xs font-semibold">
      <li class="inline-flex h-7 items-center gap-1.5 rounded-full bg-[#2E7D4F]/12 px-2.5 text-[#1F5A38]"><span class="size-2 rounded-full bg-[#2E7D4F]" aria-hidden="true"></span>Viendo la app <span data-presence-count="live" class="tabular-nums">0</span></li>
      <li class="inline-flex h-7 items-center gap-1.5 rounded-full bg-[#E9A23B]/18 px-2.5 text-[#7A4E0B]"><span class="size-2 rounded-full bg-[#E9A23B]" aria-hidden="true"></span>Salieron <span data-presence-count="today" class="tabular-nums">0</span></li>
      <li class="inline-flex h-7 items-center gap-1.5 rounded-full bg-on-surface/[0.07] px-2.5 text-on-surface/75"><span class="size-2 rounded-full bg-on-surface/35" aria-hidden="true"></span>Sin entrar <span data-presence-count="none" class="tabular-nums">0</span></li>
    </ul>
    <ul role="list" data-crew class="grid grid-cols-1 gap-2 px-2.5 pb-2.5 sm:grid-cols-2 2xl:grid-cols-3"></ul>
    <template data-crew-template>
      <li class="flex flex-col gap-2.5 rounded-[16px] bg-white p-3 ring-1 ring-on-surface/10">
        <div class="flex items-center gap-2.5">
          <span data-c-badge class="inline-flex size-10 shrink-0 items-center justify-center rounded-full text-sm font-bold text-white"></span>
          <div class="flex min-w-0 flex-1 flex-col">
            <span class="truncate text-base font-bold" data-c-name></span>
            <span data-c-state data-busy="false" class="group/state text-xs font-semibold text-on-surface/65 data-[busy=true]:text-[#2E7D4F]"><span class="group-data-[busy=true]/state:hidden">Sin mesas ahora</span><span class="hidden group-data-[busy=true]/state:inline">Atendiendo ahora</span></span>
          </div>
          <button type="button" data-c-tables-btn hidden class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded-full bg-on-surface ps-3.5 pe-1.5 text-sm font-bold text-white hover:opacity-90">
            Mesas
            <span data-c-tables-count class="inline-flex size-7 items-center justify-center rounded-full bg-white text-xs font-bold text-on-surface tabular-nums"></span>
          </button>
        </div>
        <div data-c-pop popover class="m-auto w-[min(22rem,calc(100vw-2rem))] rounded-[24px] border-0 bg-white p-4 text-on-surface shadow-2xl backdrop:bg-ink-deep/45">
          <div class="flex items-center gap-2.5">
            <span data-c-pop-badge class="inline-flex size-9 shrink-0 items-center justify-center rounded-full text-sm font-bold text-white"></span>
            <p data-c-pop-title class="min-w-0 flex-1 truncate text-base font-bold"></p>
            <button type="button" data-c-pop-close popovertargetaction="hide" class="inline-flex size-10 shrink-0 items-center justify-center rounded-full hover:bg-on-surface/5" aria-label="Cerrar"><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
          </div>
          <p class="mt-1 text-sm text-on-surface/65">Toca una mesa para abrirla.</p>
          <div data-c-tables class="mt-3 flex flex-wrap gap-2.5"></div>
        </div>
        <div class="flex items-center gap-2 rounded-[12px] bg-on-surface/[0.03] px-2.5 py-1.5">
          <span data-c-presence data-status="none" class="flex min-w-0 flex-1 items-start gap-1.5 text-xs font-semibold leading-snug text-on-surface/70 data-[status=live]:text-[#1F5A38] data-[status=away]:text-[#7A4E0B] data-[status=closed]:text-on-surface/70">
            <span data-c-dot class="mt-1 size-2.5 shrink-0 rounded-full bg-on-surface/30 in-data-[status=live]:bg-[#2E7D4F] in-data-[status=live]:motion-safe:animate-pulse in-data-[status=away]:bg-[#E9A23B]" aria-hidden="true"></span>
            <span data-c-presence-text class="min-w-0 text-pretty"></span>
          </span>
          <button type="button" data-c-kick hidden commandfor="admin-panel" command="--kick" class="inline-flex h-8 shrink-0 items-center rounded-full bg-[#B4441C]/10 px-3 text-xs font-bold text-[#8F2E10] hover:bg-[#B4441C]/20">Sacar</button>
        </div>
        <details data-c-conn class="group/conn rounded-[12px] bg-on-surface/[0.03] px-2.5 text-xs">
          <summary class="flex min-h-9 cursor-pointer list-none items-center justify-between gap-2 font-semibold">
            <span class="flex items-center gap-1.5">🕘 Conexiones</span>
            <span class="flex items-center gap-1.5 text-on-surface/70"><span data-c-last></span><span class="inline-flex size-4 motion-safe:transition group-open/conn:rotate-180" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M6 9l6 6 6-6"/>
</svg>
</span></span>
          </summary>
          <ol data-c-log class="flex flex-col gap-1 pb-2"></ol>
        </details>
        <dl class="grid grid-cols-2 gap-1 text-center sm:grid-cols-3">
          <div class="rounded-[12px] bg-on-surface/[0.04] px-1 py-1.5"><dd class="text-lg font-bold leading-none tabular-nums" data-c-count>0</dd><dt class="mt-1 text-[0.6875rem] font-medium leading-tight text-on-surface/70">Mesas hoy</dt></div>
          <div class="rounded-[12px] bg-on-surface/[0.04] px-1 py-1.5"><dd class="text-lg font-bold leading-none tabular-nums" data-c-guests>0</dd><dt class="mt-1 text-[0.6875rem] font-medium leading-tight text-on-surface/70">Comensales</dt></div>
          <div class="rounded-[12px] bg-on-surface/[0.04] px-1 py-1.5"><dd class="text-lg font-bold leading-none tabular-nums" data-c-served>0</dd><dt class="mt-1 text-[0.6875rem] font-medium leading-tight text-on-surface/70">Avisos atendidos</dt></div>
          <div class="rounded-[12px] bg-on-surface/[0.04] px-1 py-1.5"><dd class="whitespace-nowrap text-lg font-bold leading-none tabular-nums" data-c-response>—</dd><dt class="mt-1 text-[0.6875rem] font-medium leading-tight text-on-surface/70">Resp. prom.</dt></div>
          <div class="rounded-[12px] bg-on-surface/[0.04] px-1 py-1.5"><dd class="whitespace-nowrap text-lg font-bold leading-none tabular-nums" data-c-max-response>—</dd><dt class="mt-1 text-[0.6875rem] font-medium leading-tight text-on-surface/70">Resp. máx.</dt></div>
        </dl>
      </li>
    </template>
  </details>
    <section class="in-data-[focus=tables]:hidden flex flex-col gap-2.5 print:hidden" aria-labelledby="admin-tables">
      <div class="flex items-baseline justify-between gap-2">
        <h3 id="admin-tables" class="text-base font-bold">Tiempos por mesa</h3>
        <p class="text-xs font-semibold text-on-surface/60">Hoy, con datos reales del servicio</p>
      </div>

      <dl class="grid grid-cols-3 gap-2">
        <div class="flex min-w-0 flex-col gap-0.5 rounded-[16px] bg-[#B4441C]/10 p-2.5"><dt class="text-[0.6875rem] font-semibold leading-tight text-accent-deep">Mesa que más llama</dt><dd class="truncate text-lg font-bold leading-tight text-on-surface" data-sum="caller">—</dd><dd class="text-xs text-on-surface/65" data-sum="caller_count"></dd></div>
        <div class="flex min-w-0 flex-col gap-0.5 rounded-[16px] bg-accent-soft/25 p-2.5"><dt class="text-[0.6875rem] font-semibold leading-tight text-accent-deep">Primer plato más pedido</dt><dd class="line-clamp-2 text-sm font-bold leading-tight text-on-surface" data-sum="first">—</dd><dd class="text-xs text-on-surface/65" data-sum="first_count"></dd></div>
        <div class="flex min-w-0 flex-col gap-0.5 rounded-[16px] bg-support/12 p-2.5"><dt class="text-[0.6875rem] font-semibold leading-tight text-support">Estancia promedio hoy</dt><dd class="text-lg font-bold leading-tight text-on-surface" data-sum="stay">—</dd><dd class="text-xs text-on-surface/65" data-sum="stay_count"></dd></div>
      </dl>

      <ul role="list" data-table-rows class="grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-3"></ul>
      <p data-table-empty class="rounded-[16px] bg-white p-4 text-center text-base text-on-surface/70 ring-1 ring-on-surface/10">Aún no hay mesas con clientes hoy.</p>
      <p class="text-xs text-on-surface/65">Todo en minutos. La estancia promedio usa las visitas cerradas de hoy; las mesas que siguen ocupadas no entran todavía. Respuesta: desde que llaman o piden hasta que alguien toca Atender. El borde rojo indica más de <span data-long-stay-label>90</span> minutos.</p>

      <template data-table-row>
        <li data-r-row class="flex flex-col gap-2.5 rounded-[18px] bg-white p-3 ring-1 ring-on-surface/10 data-[long=true]:ring-2 data-[long=true]:ring-[#B4441C]">
          <div class="flex items-center gap-2.5">
            <button type="button" data-r-open commandfor="admin-panel" command="--open" class="flex min-w-0 flex-1 items-center gap-2.5 text-start">
              <span data-r-status-dot data-status="libre" class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-[#E6F2EA] text-base font-bold text-[#1F5E3A] ring-2 ring-[#2E7D4F]/40 data-[status=ocupada]:bg-on-surface data-[status=ocupada]:text-white data-[status=ocupada]:ring-transparent data-[status=pedido]:bg-support data-[status=pedido]:text-white data-[status=pedido]:ring-transparent data-[status=atencion]:bg-[#B4441C] data-[status=atencion]:text-white data-[status=atencion]:ring-transparent data-[status=cuenta]:bg-[#E9A23B] data-[status=cuenta]:text-on-surface data-[status=cuenta]:ring-transparent" data-r-code></span>
              <span class="flex min-w-0 flex-col">
                <span data-r-status class="text-sm font-bold leading-tight"></span>
                <span data-r-waiters class="truncate text-xs text-on-surface/65"></span>
              </span>
            </button>
            <span class="flex shrink-0 flex-col items-end">
              <span class="text-[0.6875rem] font-semibold text-on-surface/60">Ahora</span>
              <span class="text-xl font-bold leading-none tabular-nums" data-r-now>—</span>
            </span>
          </div>
          <dl class="grid grid-cols-4 gap-1.5">
            <div class="rounded-[12px] bg-on-surface/[0.04] px-1 py-1.5 text-center"><dd class="text-base font-bold leading-none tabular-nums" data-r-stay>—</dd><dt class="mt-1 text-[0.6875rem] font-medium leading-tight text-on-surface/65">Estancia prom.</dt></div>
            <div class="rounded-[12px] bg-on-surface/[0.04] px-1 py-1.5 text-center"><dd class="text-base font-bold leading-none tabular-nums" data-r-response>—</dd><dt class="mt-1 text-[0.6875rem] font-medium leading-tight text-on-surface/65">Respuesta prom.</dt></div>
            <div class="rounded-[12px] bg-on-surface/[0.04] px-1 py-1.5 text-center"><dd class="text-base font-bold leading-none tabular-nums" data-r-calls>—</dd><dt class="mt-1 text-[0.6875rem] font-medium leading-tight text-on-surface/65">Llamados</dt></div>
            <div class="rounded-[12px] bg-on-surface/[0.04] px-1 py-1.5 text-center"><dd class="text-base font-bold leading-none tabular-nums" data-r-visits>—</dd><dt class="mt-1 text-[0.6875rem] font-medium leading-tight text-on-surface/65">Visitas</dt></div>
          </dl>
          <p class="flex items-center gap-1.5 text-sm text-on-surface/80"><span aria-hidden="true">🍽️</span><span class="font-semibold">Primer plato:</span> <span class="truncate" data-r-first>—</span></p>
        </li>
      </template>
    </section>
  </div><div id="admin-day" class="flex scroll-mt-20 flex-col gap-3 in-data-[focus=tables]:hidden">
    <div class="flex items-center gap-3 print:hidden">
      <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-on-surface text-sm font-bold text-white" aria-hidden="true">3</span>
      <h2 class="text-xl font-bold leading-tight">Cierre del día</h2>
      <span class="h-px flex-1 bg-on-surface/12" aria-hidden="true"></span>
    </div>
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:items-start">
  <details open class="in-data-[focus=tables]:hidden group/today rounded-[20px] bg-on-surface/[0.04] ring-1 ring-on-surface/10 print:hidden" aria-labelledby="admin-today">
    <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-3 px-4 text-base font-bold" id="admin-today">Hoy<span class="inline-flex size-5 motion-safe:transition group-open/today:rotate-180" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M6 9l6 6 6-6"/>
</svg>
</span></summary>
    <dl class="grid grid-cols-4 gap-1.5 px-2.5 pb-2.5">
      <div class="rounded-[14px] bg-white px-2.5 py-2 ring-1 ring-on-surface/10"><dt class="min-h-[2.2em] text-[0.6875rem] font-medium leading-tight text-on-surface/70">Respuesta prom.</dt><dd class="text-xl font-bold leading-tight tabular-nums" data-stat="response">—</dd></div>
      <div class="rounded-[14px] bg-white px-2.5 py-2 ring-1 ring-on-surface/10"><dt class="min-h-[2.2em] text-[0.6875rem] font-medium leading-tight text-on-surface/70">Respuesta máx.</dt><dd class="text-xl font-bold leading-tight tabular-nums" data-stat="max_response">—</dd><p class="truncate text-xs text-on-surface/70" data-stat="max_response_table"></p></div>
      <div class="rounded-[14px] bg-white px-2.5 py-2 ring-1 ring-on-surface/10"><dt class="min-h-[2.2em] text-[0.6875rem] font-medium leading-tight text-on-surface/70">Estancia prom.</dt><dd class="text-xl font-bold leading-tight tabular-nums" data-stat="stay">—</dd></div>
      <div class="rounded-[14px] bg-white px-2.5 py-2 ring-1 ring-on-surface/10"><dt class="min-h-[2.2em] text-[0.6875rem] font-medium leading-tight text-on-surface/70">Avisos atendidos</dt><dd class="text-xl font-bold leading-tight tabular-nums" data-stat="served">—</dd></div>
      <div class="rounded-[14px] bg-white px-2.5 py-2 ring-1 ring-on-surface/10"><dt class="min-h-[2.2em] text-[0.6875rem] font-medium leading-tight text-on-surface/70">Mesas atendidas</dt><dd class="text-xl font-bold leading-tight tabular-nums" data-stat="visits">—</dd></div>
      <div class="rounded-[14px] bg-white px-2.5 py-2 ring-1 ring-on-surface/10"><dt class="min-h-[2.2em] text-[0.6875rem] font-medium leading-tight text-on-surface/70">Comensales</dt><dd class="text-xl font-bold leading-tight tabular-nums" data-stat="diners">—</dd></div>
      <div class="rounded-[14px] bg-white px-2.5 py-2 ring-1 ring-on-surface/10"><dt class="min-h-[2.2em] text-[0.6875rem] font-medium leading-tight text-on-surface/70">Pedidos</dt><dd class="text-xl font-bold leading-tight tabular-nums" data-stat="orders">—</dd></div>
      <div class="rounded-[14px] bg-white px-2.5 py-2 ring-1 ring-on-surface/10"><dt class="min-h-[2.2em] text-[0.6875rem] font-medium leading-tight text-on-surface/70">Llamados</dt><dd class="text-xl font-bold leading-tight tabular-nums" data-stat="calls">—</dd></div>
    </dl>
  </details>
  <section id="admin-close" class="in-data-[focus=tables]:hidden flex scroll-mt-4 flex-col gap-3 rounded-[20px] bg-white p-4 ring-1 ring-on-surface/10 print:hidden" aria-labelledby="admin-close-title">
    <h3 id="admin-close-title" class="text-lg font-bold">Cierre de operación</h3>
    <div class="hidden flex-wrap items-center justify-between gap-2 rounded-[14px] bg-on-surface/[0.05] px-3 py-2.5 in-data-[hours=set]:flex">
      <p class="text-base"><span class="text-on-surface/70">Horario:</span> <strong data-hours-text></strong></p>
      <button type="button" commandfor="admin-panel" command="--edit-hours" class="h-10 rounded-full px-3 text-sm font-semibold text-support underline underline-offset-4">Cambiar</button>
    </div>
    <div class="hidden flex-col gap-2 in-data-[hours=unset]:flex">
      <p class="text-sm text-on-surface/80">Si cierran después de medianoche (por ejemplo 3:00 a. m.), el aviso llega a esa hora, no a las 12.</p>
      <div class="grid grid-cols-2 gap-2">
        <label class="flex flex-col gap-1 text-sm font-medium">Abre<input type="time" name="open_time" value="12:00" class="h-12 rounded-[12px] border border-on-surface/20 bg-white px-3 text-base"></label>
        <label class="flex flex-col gap-1 text-sm font-medium">Cierra<input type="time" name="close_time" value="23:00" class="h-12 rounded-[12px] border border-on-surface/20 bg-white px-3 text-base"></label>
      </div>
      <button type="button" commandfor="admin-panel" command="--save-hours" class="h-12 rounded-full bg-support text-base font-semibold text-white">Guardar horario</button>
      <p data-hours-status role="status" aria-live="polite" data-error="false" class="min-h-5 text-sm text-accent data-[error=true]:text-[#8F2E10]"></p>
    </div>
    <button type="button" commandfor="admin-panel" command="--close-open" class="flex h-14 items-center justify-center gap-2 rounded-full bg-on-surface text-base font-bold text-white shadow-md active:scale-[0.98]"><span aria-hidden="true">🌙</span>Hacer cierre del día</button>
    <p class="text-sm text-on-surface/70">El cierre guarda las métricas del día, libera todas las mesas en todos los equipos y deja todo en cero para la siguiente jornada. Nada se cierra solo: tú lo apruebas.</p>

    <div class="mt-1 flex items-center justify-between gap-2">
      <h3 class="text-base font-bold">Días anteriores</h3>
      <button type="button" commandfor="admin-panel" command="--history-csv" class="hidden h-10 rounded-full px-3 text-sm font-semibold text-support underline underline-offset-4 in-data-[has-history=true]:inline-flex in-data-[has-history=true]:items-center">⬇ Descargar</button>
    </div>
    <ul role="list" data-history class="flex flex-col gap-1.5"></ul>
    <p class="rounded-[14px] bg-on-surface/[0.04] p-3 text-center text-sm text-on-surface/70 in-data-[has-history=true]:hidden">Aún no hay días cerrados. Aparecerán aquí después del primer cierre.</p>
    <template data-history-item>
      <li>
        <button type="button" commandfor="admin-panel" command="--history-open" class="flex w-full items-center gap-3 rounded-[14px] bg-on-surface/[0.04] px-3 py-2.5 text-start hover:bg-on-surface/[0.08]">
          <span class="flex min-w-0 flex-1 flex-col">
            <span class="truncate text-base font-semibold first-letter:uppercase" data-h-day></span>
            <span class="text-sm text-on-surface/70" data-h-hours></span>
          </span>
          <span class="flex shrink-0 flex-col items-end text-sm">
            <span><strong data-h-visits></strong> mesas</span>
            <span class="text-on-surface/70">Resp. <span data-h-response></span></span>
          </span>
          <span class="text-lg text-on-surface/50" aria-hidden="true">›</span>
        </button>
      </li>
    </template>
  </section>
    </div>
  </div><div id="admin-tools" class="in-data-[focus=tables]:hidden flex scroll-mt-20 flex-col gap-3">
    <div class="flex items-center gap-3 print:hidden">
      <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-on-surface text-sm font-bold text-white" aria-hidden="true">4</span>
      <h2 class="text-xl font-bold leading-tight">Herramientas</h2>
      <span class="h-px flex-1 bg-on-surface/12" aria-hidden="true"></span>
    </div>
    <div class="flex flex-col gap-2.5"><details name="admin-tools" class="group/tool rounded-[18px] bg-white ring-1 ring-on-surface/10 print:hidden">
  <summary data-tour-catalog class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-3 px-4 text-base font-bold">
    <span class="flex items-center gap-2"><span aria-hidden="true">🍽️</span>Carta y configuración</span>
    <span class="inline-flex size-5 motion-safe:transition group-open/tool:rotate-180" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M6 9l6 6 6-6"/>
</svg>
</span>
  </summary>
  <config-panel
    id="config-panel"
    class="flex flex-col gap-3 px-3 pb-3"
    data-topic="mesa-dorada-250y0c4c5h29083z"
    data-money-format="${{amount_with_comma_separator}}"
    data-label-saved="Guardado ✓"
    data-label-changed="Editado"
    data-label-hidden="Oculto"
    data-label-delete-confirm="¿Eliminar a {name}? Ya no podrá entrar."
    data-label-reset-confirm="¿Volver a los datos de ejemplo? Se perderán los cambios de esta sección."
    data-label-pin-error="El PIN debe tener de 4 a 6 números."
    data-label-role-admin="Administrador"
    data-label-role-waiter="Mesero"
    data-label-theme="Del tema"
    data-label-custom="Mi paleta"
    data-label-photo-too-big="No se pudo guardar la foto. Prueba con una más pequeña."
  >
    <p class="px-1 text-sm text-on-surface/70">Los platos y sus imágenes se guardan en el servidor para que puedas recuperarlos desde cualquier dispositivo autorizado.</p>

    <div role="tablist" aria-label="Carta y configuración" class="flex gap-1 overflow-x-auto rounded-full bg-on-surface/[0.06] p-1 [scrollbar-width:none]">
      <button type="button" role="tab" aria-selected="true" commandfor="config-panel" command="--tab" data-tab="dishes" class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded-full px-3.5 text-sm font-semibold text-on-surface/75 aria-selected:bg-white aria-selected:text-on-surface aria-selected:shadow-sm">🍤 Platos</button>
      <button type="button" role="tab" aria-selected="false" commandfor="config-panel" command="--tab" data-tab="offers" class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded-full px-3.5 text-sm font-semibold text-on-surface/75 aria-selected:bg-white aria-selected:text-on-surface aria-selected:shadow-sm">Sugerencias</button>
      <button type="button" role="tab" aria-selected="false" commandfor="config-panel" command="--tab" data-tab="allergens" class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded-full px-3.5 text-sm font-semibold text-on-surface/75 aria-selected:bg-white aria-selected:text-on-surface aria-selected:shadow-sm">🌾 Alérgenos <span data-count="allergens" class="tabular-nums text-on-surface/55"></span></button>
      <button type="button" role="tab" aria-selected="false" commandfor="config-panel" command="--tab" data-tab="team" class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded-full px-3.5 text-sm font-semibold text-on-surface/75 aria-selected:bg-white aria-selected:text-on-surface aria-selected:shadow-sm">👥 Meseros</button>
      <button type="button" role="tab" aria-selected="false" commandfor="config-panel" command="--tab" data-tab="palette" class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded-full px-3.5 text-sm font-semibold text-on-surface/75 aria-selected:bg-white aria-selected:text-on-surface aria-selected:shadow-sm">🎨 Paleta</button>
      <button type="button" role="tab" aria-selected="false" commandfor="config-panel" command="--tab" data-tab="brand" class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded-full px-3.5 text-sm font-semibold text-on-surface/75 aria-selected:bg-white aria-selected:text-on-surface aria-selected:shadow-sm">🏷️ Marca</button>
      <button type="button" role="tab" aria-selected="false" commandfor="config-panel" command="--tab" data-tab="reservations" class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded-full px-3.5 text-sm font-semibold text-on-surface/75 aria-selected:bg-white aria-selected:text-on-surface aria-selected:shadow-sm">📅 Reservas</button>
    </div>

    <p data-saved-msg role="status" aria-live="polite" class="min-h-5 px-1 text-sm font-semibold text-[#2E7D4F]"></p><div data-pane="dishes" role="tabpanel" class="flex flex-col gap-3">
      <db-menu-manager class="flex flex-col gap-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
          <div class="min-w-0">
            <h3 class="text-lg font-bold">Catálogo del restaurante</h3>
            <p class="max-w-prose text-sm text-on-surface/70">Cada plato, categoría, opción, extra y foto queda guardado en la base de datos.</p>
            <p data-catalog-count class="mt-1 text-sm font-semibold text-on-surface/65"></p>
          </div>
          <button type="button" data-new-dish class="inline-flex h-11 shrink-0 items-center justify-center rounded-full bg-on-surface px-5 text-sm font-bold text-white">Nuevo plato</button>
        </div>
        <p data-catalog-status role="status" aria-live="polite" class="min-h-5 text-sm font-semibold text-[#2E7D4F]"></p>
        <p data-catalog-error hidden role="alert" class="rounded-[14px] bg-[#B4441C]/10 px-3 py-2 text-sm font-semibold text-[#8F2E10]"></p>
        <details class="group rounded-[16px] bg-surface ring-1 ring-on-surface/10">
          <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-3 px-3 text-sm font-bold">
            <span>Administrar categorías</span>
            <span class="flex items-center gap-2">
              <span data-category-count class="rounded-full bg-on-surface/[0.07] px-2 py-0.5 text-xs font-semibold text-on-surface/70"></span>
              <span class="inline-flex size-4 motion-safe:transition group-open:rotate-180" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M6 9l6 6 6-6"/>
</svg>
</span>
            </span>
          </summary>
          <div class="flex flex-col gap-1.5 border-t border-on-surface/10 p-2">
            <form data-category-form data-category-id="0" class="flex gap-2">
              <label class="sr-only" for="new-category-name">Nombre de la nueva categoría</label>
              <input id="new-category-name" name="name" required maxlength="100" placeholder="Nueva categoría" class="h-10 min-w-0 flex-1 rounded-full border-0 bg-white px-3 text-sm ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent">
              <button type="submit" class="h-10 shrink-0 rounded-full bg-on-surface px-4 text-sm font-bold text-white hover:bg-on-surface/90">Agregar</button>
            </form>
            <p data-category-status role="status" aria-live="polite" class="min-h-4 text-xs font-semibold text-[#2E7D4F] data-[error=true]:text-[#8F2E10]"></p>
            <ul data-category-list role="list" aria-label="Categorías de la carta" class="grid grid-cols-1 gap-2 lg:grid-cols-2"></ul>
          </div>
        </details>
        <ul data-catalog-list role="list" class="grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-3"></ul>
        <p data-catalog-empty hidden class="rounded-[16px] bg-surface p-4 text-sm text-on-surface/70">Todavía no hay platos guardados. Crea el primero para publicarlo en la carta.</p>
        <dialog data-catalog-editor aria-labelledby="catalog-editor-title" class="m-0 mt-auto max-h-[94svh] w-full max-w-none overflow-hidden rounded-t-[24px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/60 md:m-auto md:max-w-2xl md:rounded-[24px]">
          <form data-catalog-form class="flex max-h-[94svh] flex-col">
            <div class="flex items-center justify-between gap-3 border-b border-on-surface/10 px-4 py-3">
              <h3 data-editor-title id="catalog-editor-title" class="text-lg font-bold">Nuevo plato</h3>
              <button type="button" data-close-editor class="inline-flex size-10 items-center justify-center rounded-full hover:bg-on-surface/5" aria-label="Cerrar">×</button>
            </div>
            <div class="flex min-h-0 flex-1 flex-col gap-3 overflow-y-auto px-4 py-3">
              <input name="id" type="hidden">
              <section class="flex min-w-0 flex-col gap-2 rounded-[16px] bg-white p-3 ring-1 ring-on-surface/10">
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <div class="min-w-0">
                    <h4 class="text-sm font-bold">Fotos del plato</h4>
                    <p class="text-xs text-on-surface/65">Usa el botón de quitar en cada foto y luego guarda los cambios. Conserva al menos una y elige su portada.</p>
                  </div>
                  <label data-photo-upload-label class="inline-flex h-10 shrink-0 cursor-pointer items-center justify-center rounded-full bg-on-surface px-3.5 text-sm font-bold text-white focus-within:outline-2 focus-within:outline-accent">
                    Agregar fotos<input data-photo-input type="file" accept="image/jpeg,image/png,image/webp" multiple class="sr-only">
                  </label>
                </div>
                <p data-photo-count class="text-xs font-semibold text-on-surface/65">0 de 5 fotos</p>
                <ul data-photo-list aria-label="Fotos del plato" class="grid grid-cols-3 gap-2 sm:grid-cols-4 md:grid-cols-5"></ul>
                <p data-photo-empty class="rounded-[12px] bg-surface px-3 py-2 text-sm text-on-surface/60">Agrega una o varias fotos. La portada será la principal en la carta.</p>
                <p class="text-xs text-on-surface/55">JPG, PNG o WebP · las fotos grandes se optimizan al seleccionarlas · hasta 8 MB por foto · 15 MB por carga · máximo 5.</p>
              </section>
              <label class="flex flex-col gap-1 text-sm font-semibold">Nombre del plato<input name="name" required maxlength="160" class="h-11 w-full rounded-[12px] border-0 bg-white px-3 text-[0.9375rem] ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></label>
              <label class="flex flex-col gap-1 text-sm font-semibold">Descripción<textarea name="description" rows="3" maxlength="2000" class="w-full rounded-[12px] border-0 bg-white px-3 py-2 text-[0.9375rem] ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></textarea></label>
              <label class="flex max-w-xs flex-col gap-1 text-sm font-semibold">Precio base<input name="price" type="number" min="0" step="0.01" inputmode="decimal" required class="h-11 w-full rounded-[12px] border-0 bg-white px-3 text-[0.9375rem] tabular-nums ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"><span class="text-xs font-normal text-on-surface/60">Usa la moneda de tu carta; puedes incluir centavos. Los extras se suman aparte.</span></label>
              <fieldset class="flex flex-col gap-1.5">
                <legend class="text-sm font-semibold">Categorías <span class="font-normal text-on-surface/60">(elige al menos una)</span></legend>
                <div data-category-fields class="flex flex-wrap gap-2"></div>
              </fieldset>
              <fieldset class="flex flex-col gap-1.5">
                <legend class="text-sm font-semibold">Alérgenos</legend>
                <div data-allergen-fields class="flex flex-wrap gap-2"></div>
              </fieldset>
              <fieldset class="flex flex-col gap-1.5">
                <legend class="text-sm font-semibold">Combina con <span class="font-normal text-on-surface/60">(opcional)</span></legend>
                <div data-pair-fields class="flex flex-wrap gap-2"></div>
              </fieldset>
              <section class="flex flex-col gap-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <div><h4 class="text-sm font-semibold">Extras y aderezos</h4><p class="text-xs text-on-surface/60">Agrega los que necesites. Su costo se suma por unidad.</p></div>
                  <button type="button" data-add-addon class="h-9 rounded-full bg-white px-3 text-sm font-semibold ring-1 ring-on-surface/15">Agregar extra</button>
                </div>
                <div data-addon-rows class="flex flex-col gap-2"></div>
              </section>
              <section class="flex flex-col gap-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <div><h4 class="text-sm font-semibold">Opciones de precio <span class="font-normal text-on-surface/60">(opcional)</span></h4><p class="text-xs text-on-surface/60">Por ejemplo: vaso y jarra. Necesitas agregar al menos dos opciones.</p></div>
                  <button type="button" data-add-option class="h-9 rounded-full bg-white px-3 text-sm font-semibold ring-1 ring-on-surface/15">Agregar opción</button>
                </div>
                <div data-option-rows class="flex flex-col gap-2"></div>
              </section>
              <div class="grid grid-cols-2 gap-2">
                <label class="flex items-center gap-2 rounded-[12px] bg-white p-3 text-sm font-semibold ring-1 ring-on-surface/12"><input type="checkbox" name="recommended" class="size-5 accent-[#B8431C]">★ Recomendado</label>
                <label class="flex items-center gap-2 rounded-[12px] bg-white p-3 text-sm font-semibold ring-1 ring-on-surface/12"><input type="checkbox" name="visible" checked class="size-5 accent-[#2E7D4F]">Visible en la carta</label>
              </div>
              <p data-editor-error hidden role="alert" class="rounded-[14px] bg-[#B4441C]/10 px-3 py-2 text-sm font-semibold text-[#8F2E10]"></p>
            </div>
            <div class="flex items-center justify-end gap-2 border-t border-on-surface/10 px-4 pt-3 pb-[max(1rem,env(safe-area-inset-bottom))]">
              <button type="button" data-cancel-editor class="h-11 rounded-full px-4 text-sm font-semibold text-on-surface/70">Cancelar</button>
              <button type="submit" class="h-11 rounded-full bg-interactive px-5 text-sm font-bold text-white">Guardar plato</button>
            </div>
          </form>
        </dialog>
        <dialog data-delete-dialog aria-labelledby="delete-dish-title" class="m-0 mt-auto w-full max-w-none rounded-t-[24px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:max-w-lg md:rounded-[24px]">
          <div class="p-5 sm:p-6">
            <div class="flex items-start gap-3">
              <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-[#B4441C]/10 text-lg font-bold text-[#8F2E10]" aria-hidden="true">!</span>
              <div class="min-w-0">
                <h3 id="delete-dish-title" class="text-lg font-bold">Eliminar plato</h3>
                <p class="mt-1 text-sm leading-relaxed text-on-surface/75">¿Eliminar <strong data-delete-name class="text-on-surface"></strong> de la carta? Esta acción no se puede deshacer.</p>
              </div>
            </div>
            <p data-delete-error hidden role="alert" class="mt-4 rounded-[12px] bg-[#B4441C]/10 px-3 py-2 text-sm font-semibold text-[#8F2E10]"></p>
            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
              <button type="button" data-cancel-delete class="inline-flex h-11 items-center justify-center rounded-full px-4 text-sm font-semibold text-on-surface/75 ring-1 ring-on-surface/15 hover:bg-on-surface/5">Cancelar</button>
              <button type="button" data-confirm-delete class="inline-flex h-11 items-center justify-center rounded-full bg-[#B4441C] px-5 text-sm font-bold text-white hover:opacity-90 disabled:opacity-70">Eliminar plato</button>
            </div>
          </div>
        </dialog>
        <dialog data-category-delete-dialog aria-labelledby="delete-category-title" aria-describedby="delete-category-message" class="m-0 mt-auto w-full max-w-none rounded-t-[24px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:max-w-md md:rounded-[24px]">
          <div class="p-5 sm:p-6">
            <div class="flex items-start gap-3">
              <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-[#B4441C]/10 text-lg font-bold text-[#8F2E10]" aria-hidden="true">!</span>
              <div class="min-w-0">
                <h3 id="delete-category-title" class="text-lg font-bold">Eliminar categoría</h3>
                <p id="delete-category-message" class="mt-1 text-sm leading-relaxed text-on-surface/75">¿Eliminar <strong data-delete-category-name class="text-on-surface"></strong>? Solo se puede eliminar si ningún plato la tiene asignada.</p>
              </div>
            </div>
            <p data-delete-category-error hidden role="alert" class="mt-4 rounded-[12px] bg-[#B4441C]/10 px-3 py-2 text-sm font-semibold text-[#8F2E10]"></p>
            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
              <button type="button" data-cancel-category-delete class="inline-flex h-11 items-center justify-center rounded-full px-4 text-sm font-semibold text-on-surface/75 ring-1 ring-on-surface/15 hover:bg-on-surface/5">Cancelar</button>
              <button type="button" data-confirm-category-delete class="inline-flex h-11 items-center justify-center rounded-full bg-[#B4441C] px-5 text-sm font-bold text-white hover:opacity-90 disabled:opacity-70">Eliminar categoría</button>
            </div>
          </div>
        </dialog>
      </db-menu-manager>
    </div>
    <div data-pane="allergens" role="tabpanel" hidden class="flex flex-col gap-2.5">
      <p class="px-1 text-sm text-on-surface/70">Cambia el ícono o el nombre, agrega nuevos o quita los que no uses. Luego márcalos en cada plato.</p>
      <ul role="list" data-allergen-list class="grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-3"></ul>
      <form data-allergen-add class="grid grid-cols-[3.5rem_minmax(0,1fr)_auto] items-end gap-2 rounded-[16px] bg-surface p-2.5 ring-1 ring-on-surface/10">
        <label class="flex flex-col gap-1 text-xs font-semibold">Ícono<input name="icon" maxlength="4" placeholder="🦀" class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white p-0 text-center text-xl ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></label>
        <label class="flex min-w-0 flex-col gap-1 text-xs font-semibold">Nombre<input name="name" required maxlength="40" class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-[0.9375rem] text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></label>
        <button type="submit" class="inline-flex h-11 shrink-0 items-center rounded-full bg-on-surface px-4 text-sm font-bold text-white">Agregar</button>
      </form>
      <button type="button" commandfor="config-panel" command="--reset-allergens" class="inline-flex h-9 shrink-0 items-center justify-center gap-1 rounded-full px-3 text-sm font-semibold self-start text-support underline underline-offset-4">Restaurar los 14 alérgenos de base</button>
    </div>
    <template data-allergen-row>
      <li class="grid grid-cols-[3rem_minmax(0,1fr)_2.5rem] items-center gap-2 rounded-[16px] bg-white p-2 ring-1 ring-on-surface/10"><input data-a-icon name="icon" maxlength="4" aria-label="Ícono" class="size-12 rounded-[12px] border-0 bg-surface p-0 text-center text-2xl ring-1 ring-on-surface/10 focus:ring-2 focus:ring-accent">
        <input data-a-name name="name" maxlength="40" aria-label="Nombre" class="h-12 w-full min-w-0 rounded-[12px] border-0 bg-transparent px-2.5 text-base font-semibold text-on-surface ring-1 ring-transparent hover:ring-on-surface/15 focus:bg-white focus:ring-2 focus:ring-accent">
        <button type="button" commandfor="config-panel" command="--delete-allergen" class="inline-flex size-10 shrink-0 items-center justify-center rounded-full text-lg text-[#8F2E10] hover:bg-[#B4441C]/10" aria-label="Eliminar">🗑</button>
      </li>
    </template><div data-pane="team" role="tabpanel" hidden class="flex flex-col gap-2.5">
      <p class="px-1 text-sm text-on-surface/70">Administra las cuentas guardadas en el servidor. Administradores y meseros pueden tener acceso; los administradores pueden crear cuentas y restablecer los PIN del equipo.</p>
      <user-manager data-mode="admin"></user-manager>
    </div><div data-pane="palette" role="tabpanel" hidden class="flex flex-col gap-3">
      <p class="px-1 text-sm text-on-surface/70">Los temas listos no se editan. Elige Mi paleta para personalizar colores con la regla 60-30-10; se comparte con la carta y el equipo.</p>
      <ul role="list" data-palette-list class="grid grid-cols-2 gap-2 sm:grid-cols-3 xl:grid-cols-4"></ul>
      <div class="flex flex-col gap-2 rounded-[16px] bg-surface p-3 ring-1 ring-on-surface/10">
        <p class="text-sm font-bold">Mi paleta</p>
        <div class="grid grid-cols-3 gap-2">
          <label class="flex flex-col gap-1 text-xs font-semibold">60 % fondo<input type="color" data-custom="surface" class="h-11 w-full rounded-[12px] border-0 bg-white p-1 ring-1 ring-on-surface/15"></label>
          <label class="flex flex-col gap-1 text-xs font-semibold">30 % texto y botones<input type="color" data-custom="ink" class="h-11 w-full rounded-[12px] border-0 bg-white p-1 ring-1 ring-on-surface/15"></label>
          <label class="flex flex-col gap-1 text-xs font-semibold">10 % acento<input type="color" data-custom="accent" class="h-11 w-full rounded-[12px] border-0 bg-white p-1 ring-1 ring-on-surface/15"></label>
        </div>
        <p class="text-sm font-bold">Así se ve</p>
        <div class="flex h-10 overflow-hidden rounded-[12px] ring-1 ring-on-surface/10" aria-hidden="true">
          <span class="basis-[60%] bg-surface"></span>
          <span class="basis-[30%] bg-on-surface"></span>
          <span class="basis-[10%] bg-accent"></span>
        </div>
      </div>
    </div>    <brand-settings id="brand-settings" class="contents" data-topic="mesa-dorada-250y0c4c5h29083z" data-label-saved="Guardado en la base de datos ✓" data-label-too-big="No se pudo guardar el logo. Prueba con una imagen más pequeña.">
      <form data-pane="brand" data-brand-form role="tabpanel" hidden class="flex flex-col gap-3">
        <p class="px-1 text-sm text-on-surface/70">Configura el logo, el favicon, el nombre y los textos que aparecen en la carta y en la pestaña del navegador.</p>
        <div class="grid gap-3 rounded-[16px] bg-surface p-3 ring-1 ring-on-surface/10 sm:grid-cols-[9rem_minmax(0,1fr)]">
          <div class="flex flex-col items-center gap-2">
            <div class="flex size-32 items-center justify-center overflow-hidden rounded-[18px] bg-white ring-1 ring-on-surface/15">
              <img data-logo-preview hidden alt="" width="128" height="128" class="size-full object-contain p-2">
              <span data-logo-empty class="px-3 text-center text-xs font-semibold text-on-surface/55">Sin logo todavía</span>
            </div>
            <label class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-full bg-on-surface px-4 text-sm font-bold text-white">Subir logo<input name="brand_logo" type="file" accept="image/png,image/jpeg,image/webp" class="sr-only"></label>
            <button type="button" commandfor="brand-settings" command="--remove-logo" hidden class="text-sm font-semibold text-[#8F2E10] underline underline-offset-4">Quitar logo</button>
            <div class="mt-2 flex w-full items-center gap-2 rounded-[12px] bg-white p-2 ring-1 ring-on-surface/10">
              <div class="flex size-11 shrink-0 items-center justify-center overflow-hidden rounded-[10px] bg-surface ring-1 ring-on-surface/10">
                <img data-favicon-preview hidden alt="" width="44" height="44" class="size-full object-contain p-1">
                <span data-favicon-empty class="text-[0.625rem] font-bold text-on-surface/50">MENU</span>
              </div>
              <div class="flex min-w-0 flex-1 flex-col items-start gap-1">
                <span class="text-xs font-semibold">Ícono de la pestaña</span>
                <label class="inline-flex min-h-8 cursor-pointer items-center justify-center rounded-full bg-surface px-3 text-xs font-bold text-on-surface ring-1 ring-on-surface/15">Subir favicon<input name="brand_favicon" type="file" accept=".ico,image/png,image/x-icon,image/vnd.microsoft.icon" class="sr-only"></label>
                <button type="button" commandfor="brand-settings" command="--remove-favicon" hidden class="text-xs font-semibold text-[#8F2E10] underline underline-offset-4">Quitar favicon</button>
              </div>
            </div>
          </div>
          <div class="flex min-w-0 flex-col gap-2.5">
            <label class="flex flex-col gap-1 text-sm font-semibold">Nombre del restaurante<input data-brand-field="name" name="brand_name" maxlength="40" placeholder="Nombre del restaurante" class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></label>
            <label class="flex flex-col gap-1 text-sm font-semibold">Frase corta (opcional)<input data-brand-field="tagline" name="brand_tagline" maxlength="60" placeholder="Ej.: Cocina mediterránea frente al mar" class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></label>
            <label class="flex flex-col gap-1 text-sm font-semibold">Mensaje de bienvenida<input data-brand-field="welcomeMessage" name="brand_welcome_message" maxlength="60" placeholder="Bienvenidos a la mesa" class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></label>
            <label class="flex flex-col gap-1 text-sm font-semibold">Título de entrada<input data-brand-field="welcomeTitle" name="brand_welcome_title" maxlength="100" placeholder="Descubre nuestra carta" class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></label>
            <label class="flex flex-col gap-1 text-sm font-semibold">Texto de entrada<textarea data-brand-field="welcomeDescription" name="brand_welcome_description" maxlength="240" rows="3" placeholder="Texto breve para recibir a tus clientes" class="w-full min-w-0 rounded-[12px] border-0 bg-white px-3 py-2 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></textarea></label>
            <label class="flex flex-col gap-1 text-sm font-semibold">Título de recomendaciones<input data-brand-field="pairTitle" name="brand_pair_title" maxlength="60" placeholder="Acompáñalo con" class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></label>
            <label class="flex flex-col gap-1 text-sm font-semibold">Descripción de recomendaciones<textarea data-brand-field="pairDescription" name="brand_pair_description" maxlength="160" rows="2" placeholder="Lo que mejor marida con tu selección." class="w-full min-w-0 rounded-[12px] border-0 bg-white px-3 py-2 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></textarea></label>
          </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-2">
          <p class="min-w-0 flex-1 text-xs text-on-surface/65">El logo y el favicon se guardan en el servidor para que aparezcan en todos los dispositivos.</p>
          <button type="submit" class="min-h-11 rounded-full bg-on-surface px-5 text-sm font-bold text-white hover:bg-on-surface/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">Guardar marca</button>
        </div>
        <p data-brand-msg role="status" aria-live="polite" class="min-h-5 px-1 text-sm font-semibold"></p>
      </form>

      <div data-pane="reservations" role="tabpanel" hidden class="flex flex-col gap-3">
        <p class="px-1 text-sm text-on-surface/70">Define hasta cuántas horas o días hacia adelante se aceptan reservas. El límite se valida también en el servidor.</p>
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-[16px] bg-surface p-3 ring-1 ring-on-surface/10">
          <div class="min-w-0 flex-1"><p class="text-base font-bold">Anticipación máxima</p><p class="text-xs text-on-surface/65">De 1 hora a 30 días. La hora de hoy comienza en el minuto actual.</p></div>
          <form data-res-window-form class="grid w-full grid-cols-[minmax(4rem,1fr)_minmax(7rem,auto)_auto] items-center gap-2 sm:w-auto">
            <label class="sr-only" for="reservation-max-advance">Cantidad máxima de anticipación</label>
            <input id="reservation-max-advance" data-res-advance-value name="maxAdvance" type="number" min="1" max="30" step="1" required inputmode="numeric" class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-center text-base font-bold tabular-nums ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent">
            <label class="sr-only" for="reservation-max-unit">Unidad del límite</label>
            <select id="reservation-max-unit" data-res-advance-unit name="unit" class="h-11 min-w-0 rounded-[12px] border-0 bg-white px-3 text-sm font-semibold ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent">
              <option value="hours">horas</option>
              <option value="days">días</option>
            </select>
            <button type="submit" class="min-h-11 rounded-full bg-on-surface px-4 text-sm font-bold text-white hover:bg-on-surface/90">Guardar</button>
          </form>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-[16px] bg-surface p-3 ring-1 ring-on-surface/10">
          <div class="min-w-0 flex-1"><p class="text-base font-bold">Bloquear la mesa antes de la reserva</p><p class="text-xs text-on-surface/65">La mesa libre sale "Reservada" y avisa si alguien intenta sentar gente.</p></div>
          <div class="flex items-center gap-2">
            <button type="button" commandfor="brand-settings" command="--res-set" data-key="leadMin" data-delta="-5" class="inline-flex size-11 items-center justify-center rounded-full bg-white text-xl font-bold ring-1 ring-on-surface/15" aria-label="Menos días">−</button>
            <p class="min-w-20 text-center"><span data-res-value="lead" class="text-2xl font-bold tabular-nums"></span> <span class="text-sm text-on-surface/70">min</span></p>
            <button type="button" commandfor="brand-settings" command="--res-set" data-key="leadMin" data-delta="5" class="inline-flex size-11 items-center justify-center rounded-full bg-white text-xl font-bold ring-1 ring-on-surface/15" aria-label="Más días">+</button>
          </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-[16px] bg-surface p-3 ring-1 ring-on-surface/10">
          <div class="min-w-0 flex-1"><p class="text-base font-bold">Tolerancia si se retrasan</p><p class="text-xs text-on-surface/65">Después de este tiempo la reserva pide marcar "No llegó".</p></div>
          <div class="flex items-center gap-2">
            <button type="button" commandfor="brand-settings" command="--res-set" data-key="graceMin" data-delta="-5" class="inline-flex size-11 items-center justify-center rounded-full bg-white text-xl font-bold ring-1 ring-on-surface/15" aria-label="Menos días">−</button>
            <p class="min-w-20 text-center"><span data-res-value="grace" class="text-2xl font-bold tabular-nums"></span> <span class="text-sm text-on-surface/70">min</span></p>
            <button type="button" commandfor="brand-settings" command="--res-set" data-key="graceMin" data-delta="5" class="inline-flex size-11 items-center justify-center rounded-full bg-white text-xl font-bold ring-1 ring-on-surface/15" aria-label="Más días">+</button>
          </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-[16px] bg-surface p-3 ring-1 ring-on-surface/10">
          <div class="min-w-0 flex-1"><p class="text-base font-bold">Mesa ocupada por mucho tiempo</p><p class="text-xs text-on-surface/65">Borde rojo después de esta duración.</p></div>
          <div class="flex items-center gap-2">
            <button type="button" commandfor="brand-settings" command="--res-set" data-key="longStayMin" data-delta="-5" class="inline-flex size-11 items-center justify-center rounded-full bg-white text-xl font-bold ring-1 ring-on-surface/15" aria-label="Menos minutos">−</button>
            <p class="min-w-20 text-center"><span data-res-value="longStay" class="text-2xl font-bold tabular-nums"></span> <span class="text-sm text-on-surface/70">min</span></p>
            <button type="button" commandfor="brand-settings" command="--res-set" data-key="longStayMin" data-delta="5" class="inline-flex size-11 items-center justify-center rounded-full bg-white text-xl font-bold ring-1 ring-on-surface/15" aria-label="Más minutos">+</button>
          </div>
        </div>
        <p data-brand-msg role="status" aria-live="polite" class="min-h-5 px-1 text-sm font-semibold text-[#2E7D4F]"></p>
      </div>
    </brand-settings>
    <div data-pane="offers" role="tabpanel" hidden class="flex flex-col gap-3">
      <p class="px-1 text-sm text-on-surface/70">Prepara mensajes breves para platos visibles de la carta. El personal decide en qué mesa y cuándo enviar cada sugerencia.</p>
      <div class="grid items-start gap-4 lg:grid-cols-[minmax(0,1.05fr)_minmax(17rem,.95fr)]">
        <form data-offer-form class="grid gap-3 rounded-[16px] bg-surface p-3 ring-1 ring-on-surface/10">
          <label class="flex flex-col gap-1 text-sm font-semibold">Plato, bebida o postre
            <select name="dish_id" data-offer-dish required class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></select>
          </label>
          <div class="grid gap-1.5">
            <p class="text-sm font-semibold">Ejemplos rápidos</p>
            <div class="flex flex-wrap gap-2" role="group" aria-label="Insertar un ejemplo de mensaje">
              <button type="button" commandfor="config-panel" command="--offer-example" data-offer-example="postre" class="min-h-10 rounded-full bg-white px-3 text-sm font-semibold text-on-surface ring-1 ring-on-surface/15 hover:bg-surface-secondary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">Postre</button>
              <button type="button" commandfor="config-panel" command="--offer-example" data-offer-example="bebida" class="min-h-10 rounded-full bg-white px-3 text-sm font-semibold text-on-surface ring-1 ring-on-surface/15 hover:bg-surface-secondary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">Bebida</button>
              <button type="button" commandfor="config-panel" command="--offer-example" data-offer-example="recomendacion" class="min-h-10 rounded-full bg-white px-3 text-sm font-semibold text-on-surface ring-1 ring-on-surface/15 hover:bg-surface-secondary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">Recomendación</button>
            </div>
          </div>
          <label class="flex flex-col gap-1 text-sm font-semibold">Mensaje para la mesa
            <textarea name="message" data-offer-message maxlength="160" rows="3" required placeholder="Elige un ejemplo o escribe un mensaje breve." class="w-full min-w-0 rounded-[12px] border-0 bg-white px-3 py-2 text-base text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></textarea>
            <span class="text-end text-xs font-medium text-on-surface/60"><span data-offer-char-count>0</span>/160 caracteres</span>
          </label>
          <button type="submit" class="min-h-11 w-fit rounded-full bg-on-surface px-5 text-sm font-bold text-white hover:bg-on-surface/90 disabled:opacity-50">Guardar sugerencia</button>
        </form>
        <section class="min-w-0" aria-labelledby="offer-preview-heading">
          <div class="mb-2 flex items-center justify-between gap-2">
            <h3 id="offer-preview-heading" class="text-base font-bold">Vista previa para el cliente</h3>
            <span class="rounded-full bg-support/10 px-2.5 py-1 text-xs font-semibold text-support">Solo tú la ves</span>
          </div>
          <article class="mx-auto w-full max-w-[25rem] overflow-hidden rounded-[24px] bg-white p-4 text-on-surface shadow-[0_16px_40px_-24px_rgba(22,52,61,0.5)] ring-1 ring-on-surface/10">
            <div class="flex items-start justify-between gap-3">
              <div class="min-w-0">
                <p class="text-xs font-semibold text-support">Una sugerencia de tu equipo</p>
                <h4 data-offer-preview-title class="mt-1 break-words font-heading text-xl leading-tight">Elige un plato</h4>
              </div>
              <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-surface text-on-surface/45 ring-1 ring-on-surface/10" aria-hidden="true">×</span>
            </div>
            <div class="mt-3 overflow-hidden rounded-[16px] bg-surface">
              <img data-offer-preview-image hidden alt="" width="640" height="420" class="h-36 w-full object-cover">
              <p data-offer-preview-empty class="px-3 py-5 text-center text-sm text-on-surface/65">Elige un plato para ver su foto.</p>
            </div>
            <p data-offer-preview-price hidden class="mt-3 text-sm font-bold text-interactive"></p>
            <p data-offer-preview-message class="mt-2 min-h-10 break-words text-sm leading-relaxed text-on-surface/80">Tu mensaje aparecerá aquí.</p>
            <p class="mt-2 text-xs text-on-surface/60">Puedes ver sus opciones antes de agregarlo a tu pedido.</p>
            <div class="mt-3 grid grid-cols-2 gap-2" aria-hidden="true">
              <span class="inline-flex min-h-10 items-center justify-center rounded-full bg-on-surface px-2 text-center text-xs font-bold text-white">Pedir este plato</span>
              <span class="inline-flex min-h-10 items-center justify-center rounded-full bg-white px-2 text-center text-xs font-semibold text-on-surface ring-1 ring-on-surface/15">Llamar al mesero</span>
            </div>
            <p class="mt-3 text-center text-xs font-medium text-on-surface/60">Ahora no</p>
          </article>
          <p class="mt-2 text-xs text-on-surface/60">La vista previa no envía nada. El aviso se comparte únicamente cuando el personal lo manda desde una mesa activa.</p>
        </section>
      </div>
      <h3 class="text-base font-bold">Sugerencias guardadas <span data-offer-count class="text-sm font-semibold text-on-surface/60"></span></h3>
      <ul role="list" data-offer-list class="flex flex-col gap-2"></ul>
      <p data-offer-empty class="rounded-[14px] bg-white p-3 text-sm text-on-surface/70 ring-1 ring-on-surface/10">Aún no hay sugerencias. Guarda una para que el personal pueda enviarla desde una mesa.</p>
      <p data-offer-stale hidden role="status" class="rounded-[14px] bg-[#FFF2E8] p-3 text-sm font-medium text-[#743015]">Hay sugerencias ligadas a platos que ya no están visibles. Elimínalas antes de guardar otras.</p>
    </div>
    <template data-offer-row>
      <li data-offer-row class="flex items-start justify-between gap-3 rounded-[16px] bg-white p-3 ring-1 ring-on-surface/10">
        <div class="min-w-0">
          <p data-offer-dish-name class="font-semibold"></p>
          <p data-offer-message class="mt-0.5 whitespace-pre-wrap text-sm text-on-surface/70"></p>
        </div>
        <button type="button" commandfor="config-panel" command="--delete-offer" class="inline-flex min-h-10 shrink-0 items-center rounded-full px-3 text-sm font-semibold text-[#8F2E10] ring-1 ring-[#B4441C]/30 hover:bg-[#B4441C]/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">Eliminar</button>
      </li>
    </template>
    <template data-palette-card>
      <li>
        <button type="button" commandfor="config-panel" command="--palette" aria-pressed="false" class="flex w-full flex-col gap-2 rounded-[16px] bg-surface p-2.5 text-start ring-1 ring-on-surface/10 aria-pressed:ring-2 aria-pressed:ring-on-surface">
          <span class="flex h-8 overflow-hidden rounded-[10px] ring-1 ring-on-surface/10" aria-hidden="true"><span data-p-60 class="basis-[60%]"></span><span data-p-30 class="basis-[30%]"></span><span data-p-10 class="basis-[10%]"></span></span>
          <span data-p-name class="text-sm font-bold"></span>
        </button>
      </li>
    </template><dialog id="dish-editor" aria-labelledby="dish-editor-title" class="m-0 mt-auto max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[24px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/60 md:m-auto md:max-w-xl md:rounded-[24px]">
      <form data-dish-form method="dialog" class="flex max-h-[92svh] flex-col">
        <div class="flex items-center justify-between gap-3 border-b border-on-surface/10 px-4 py-3">
          <h3 id="dish-editor-title" class="text-lg font-bold">Editar plato</h3>
          <button type="button" commandfor="dish-editor" command="close" class="inline-flex size-10 items-center justify-center rounded-full hover:bg-on-surface/5" aria-label="Cerrar"><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
        </div>
        <div class="flex min-h-0 flex-1 flex-col gap-3 overflow-y-auto px-4 py-3">
          <div class="flex items-center gap-3">
            <img data-e-photo src="" alt="" width="96" height="96" class="size-24 shrink-0 rounded-[16px] bg-on-surface/10 object-cover">
            <div class="flex flex-col gap-1.5">
              <label class="inline-flex h-10 cursor-pointer items-center justify-center rounded-full bg-on-surface px-4 text-sm font-bold text-white focus-within:outline-2 focus-within:outline-accent">📷 Cambiar foto<input type="file" name="photo" accept="image/*" class="sr-only"></label>
              <button type="button" commandfor="config-panel" command="--photo-original" class="text-start text-sm font-semibold text-support underline underline-offset-4">Usar la foto original</button>
              <p data-e-photo-error hidden class="text-xs font-semibold text-[#B4441C]"></p>
            </div>
          </div>
          <label class="flex flex-col gap-1 text-sm font-semibold">Nombre<input name="name" required maxlength="60" class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-[0.9375rem] text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></label>
          <label class="flex flex-col gap-1 text-sm font-semibold">Descripción<textarea name="desc" rows="3" maxlength="240" class="w-full rounded-[12px] border-0 bg-white px-3 py-2 text-[0.9375rem] ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></textarea></label>
          <label class="flex flex-col gap-1 text-sm font-semibold">Precio<input name="price" type="number" min="0" step="1" inputmode="numeric" required class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-[0.9375rem] text-on-surface ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent tabular-nums"><span data-e-options hidden class="text-xs font-medium text-on-surface/65">Este plato tiene opciones con su propio precio; el precio se toma de cada opción.</span></label>
          <div class="grid grid-cols-2 gap-2">
            <label class="flex items-center gap-2 rounded-[12px] bg-white p-3 text-sm font-semibold ring-1 ring-on-surface/12"><input type="checkbox" name="rec" class="size-5 accent-[#B8431C]">★ Recomendado</label>
            <label class="flex items-center gap-2 rounded-[12px] bg-white p-3 text-sm font-semibold ring-1 ring-on-surface/12"><input type="checkbox" name="visible" class="size-5 accent-[#2E7D4F]">👁 Visible en la carta</label>
          </div>
          <fieldset class="flex flex-col gap-1.5">
            <legend class="mb-1.5 text-sm font-semibold">Alérgenos</legend>
            <div data-e-allergens class="flex flex-wrap gap-1.5"></div>
          </fieldset>
          <fieldset class="flex flex-col gap-1.5">
            <legend class="mb-1.5 text-sm font-semibold">Combina con</legend>
            <div data-e-pairs class="flex flex-wrap gap-1.5"></div>
          </fieldset>
        </div>
        <div class="flex items-center gap-2 border-t border-on-surface/10 px-4 pt-3 pb-[max(1rem,env(safe-area-inset-bottom))]">
          <button type="button" commandfor="config-panel" command="--reset-dish" class="inline-flex h-9 shrink-0 items-center justify-center gap-1 rounded-full px-3 text-sm font-semibold text-support underline underline-offset-4">Restaurar este plato</button>
          <span class="flex-1"></span>
          <button type="submit" class="inline-flex h-11 items-center rounded-full bg-interactive px-5 text-sm font-bold text-white">Guardar</button>
        </div>
      </form>
    </dialog>
    <template data-chip>
      <label class="inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-full bg-white px-3 text-sm font-medium ring-1 ring-on-surface/15 has-checked:bg-on-surface has-checked:text-white has-checked:ring-on-surface">
        <input type="checkbox" class="sr-only"><span data-chip-text></span>
      </label>
    </template>
  </config-panel>
</details>
<script type="offline/module" data-asset="config-panel.js"></script>
<script type="offline/module" data-asset="brand-settings.js"></script>

    <details name="admin-tools" class="group/tool rounded-[18px] bg-white ring-1 ring-on-surface/10 open:p-0 print:ring-0">
      <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-3 px-4 text-base font-semibold print:hidden">Plano de mesas<span class="inline-flex size-5 motion-safe:transition group-open/tool:rotate-180" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M6 9l6 6 6-6"/>
</svg>
</span></summary>
      <div class="px-4 pb-4">
  <section class="flex flex-col gap-4 print:hidden" aria-labelledby="admin-zones">
    <div>
      <h2 id="admin-zones" class="sr-only">Plano de mesas</h2>
      <p class="text-base text-on-surface/75">Define cada zona con su letra y cuántas mesas tiene. Ej.: A · Terraza · 6 crea A1 a A6.</p>
    </div>
    <ul role="list" data-zone-rows class="flex flex-col gap-2.5"></ul>
    <template data-zone-row>
      <li class="grid grid-cols-[3.5rem_minmax(0,1fr)_4.5rem_auto] items-end gap-2 rounded-[18px] bg-surface-secondary/70 p-3">
        <label class="flex min-w-0 flex-col gap-1 text-sm text-on-surface/75">Letra<input data-zone-field="letter" maxlength="2" class="h-11 w-full min-w-0 rounded-input border border-border bg-surface px-2 text-center text-base uppercase text-on-surface"></label>
        <label class="flex min-w-0 flex-col gap-1 text-sm text-on-surface/75">Zona<input data-zone-field="name" maxlength="24" class="h-11 w-full min-w-0 rounded-input border border-border bg-surface px-3 text-base text-on-surface"></label>
        <label class="flex min-w-0 flex-col gap-1 text-sm text-on-surface/75">Mesas<input data-zone-field="count" type="number" min="0" max="60" inputmode="numeric" class="h-11 w-full min-w-0 rounded-input border border-border bg-surface px-2 text-center text-base text-on-surface"></label>
        <button type="button" commandfor="admin-panel" command="--remove-zone" class="inline-flex size-11 items-center justify-center rounded-full hover:bg-border" aria-label="Quitar zona"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </li>
    </template>
    <div class="flex flex-wrap items-center gap-2.5">
      <button type="button" commandfor="admin-panel" command="--add-zone" class="h-12 rounded-button border border-border px-5 text-sm hover:border-on-surface">Agregar zona</button>
      <button type="button" commandfor="admin-panel" command="--save-layout" class="button-primary h-12 rounded-button px-6 text-sm font-medium">Guardar plano</button>
      <p data-flash role="status" class="text-sm text-accent"></p>
    </div>
  </section>

      </div>
    </details>
    <details name="admin-tools" data-qr-details class="group/tool rounded-[18px] bg-white ring-1 ring-on-surface/10 open:p-0 print:ring-0">
      <summary data-tour-qr class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-3 px-4 text-base font-semibold print:hidden">Códigos QR por mesa<span class="inline-flex size-5 motion-safe:transition group-open/tool:rotate-180" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M6 9l6 6 6-6"/>
</svg>
</span></summary>
      <div class="px-4 pb-4">
  <qr-cards id="admin-qr-cards" class="flex flex-col gap-4" data-shop-name="Mesa Dorada" aria-labelledby="admin-qr">
    <div class="flex flex-wrap items-end justify-between gap-3">
      <div>
        <h2 id="admin-qr" class="hidden font-heading text-3xl print:block">Códigos QR por mesa</h2>
        <p class="text-base text-on-surface/75 print:hidden">Elige qué datos y colores lleva cada tarjeta. Al imprimir salen con línea punteada para recortar.</p>
      </div>
      <button type="button" commandfor="admin-panel" command="--print" class="h-12 rounded-button bg-support px-6 text-sm font-medium text-white print:hidden">🖨️ Imprimir QR</button>
    </div><div class="flex flex-col gap-3 rounded-[16px] bg-surface p-3 ring-1 ring-on-surface/10 print:hidden">
      <p class="text-sm font-bold">¿Qué se muestra en la tarjeta?</p>
      <label class="flex flex-col gap-1 text-xs font-semibold">URL base de la carta
        <input name="qr_root_url" type="url" maxlength="500" inputmode="url" autocomplete="url" placeholder="Vacío = usar la dirección actual" class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-[0.9375rem] font-normal ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent">
      </label>
      <p data-qr-root-status role="status" aria-live="polite" class="text-xs text-on-surface/65 data-[error=true]:font-semibold data-[error=true]:text-[#8F2E10]">Vacío: se usa esta dirección. En una red local, usa la IP de la computadora para escanear desde otro dispositivo.</p>
      <div class="flex flex-wrap gap-1.5">
        <label class="flex min-h-10 cursor-pointer items-center gap-2 rounded-full bg-white px-3 text-sm font-semibold ring-1 ring-on-surface/15 has-checked:bg-on-surface has-checked:text-white"><input type="checkbox" data-qr-show="logo" class="size-4 accent-current">Logo</label>
        <label class="flex min-h-10 cursor-pointer items-center gap-2 rounded-full bg-white px-3 text-sm font-semibold ring-1 ring-on-surface/15 has-checked:bg-on-surface has-checked:text-white"><input type="checkbox" data-qr-show="name" class="size-4 accent-current">Nombre</label>
        <label class="flex min-h-10 cursor-pointer items-center gap-2 rounded-full bg-white px-3 text-sm font-semibold ring-1 ring-on-surface/15 has-checked:bg-on-surface has-checked:text-white"><input type="checkbox" data-qr-show="tagline" class="size-4 accent-current">Frase</label>
        <label class="flex min-h-10 cursor-pointer items-center gap-2 rounded-full bg-white px-3 text-sm font-semibold ring-1 ring-on-surface/15 has-checked:bg-on-surface has-checked:text-white"><input type="checkbox" data-qr-show="code" class="size-4 accent-current">Mesa</label>
        <label class="flex min-h-10 cursor-pointer items-center gap-2 rounded-full bg-white px-3 text-sm font-semibold ring-1 ring-on-surface/15 has-checked:bg-on-surface has-checked:text-white"><input type="checkbox" data-qr-show="zone" class="size-4 accent-current">Zona</label>
        <label class="flex min-h-10 cursor-pointer items-center gap-2 rounded-full bg-white px-3 text-sm font-semibold ring-1 ring-on-surface/15 has-checked:bg-on-surface has-checked:text-white"><input type="checkbox" data-qr-show="text" class="size-4 accent-current">Texto</label>
        <label class="flex min-h-10 cursor-pointer items-center gap-2 rounded-full bg-white px-3 text-sm font-semibold ring-1 ring-on-surface/15 has-checked:bg-on-surface has-checked:text-white"><input type="checkbox" data-qr-show="details" class="size-4 accent-current">Detalles</label>
      </div>
      <div class="grid gap-2 sm:grid-cols-2">
        <label class="flex flex-col gap-1 text-xs font-semibold">Texto bajo el QR<input name="qr_text" maxlength="60" class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-[0.9375rem] ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></label>
        <label class="flex flex-col gap-1 text-xs font-semibold">Detalles (abajo de todo)<textarea name="qr_details" rows="2" maxlength="160" placeholder="Ej.: Wi-Fi MesaDorada · clave 1234 · @mesadorada" class="w-full rounded-[12px] border-0 bg-white px-3 py-2 text-[0.9375rem] ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></textarea></label>
      </div>
      <div class="grid grid-cols-3 gap-2">
        <label class="flex min-w-0 flex-col gap-1 text-xs font-semibold">Fondo<input type="color" data-qr-color="card" class="h-11 w-full rounded-[10px] border-0 bg-white p-1 ring-1 ring-on-surface/15"></label>
        <label class="flex min-w-0 flex-col gap-1 text-xs font-semibold">Color del QR<input type="color" data-qr-color="qr" class="h-11 w-full rounded-[10px] border-0 bg-white p-1 ring-1 ring-on-surface/15"></label>
        <label class="flex min-w-0 flex-col gap-1 text-xs font-semibold">Color del texto<input type="color" data-qr-color="ink" class="h-11 w-full rounded-[10px] border-0 bg-white p-1 ring-1 ring-on-surface/15"></label>
      </div>
      <p class="text-xs text-on-surface/60">Consejo: usa un QR oscuro sobre fondo claro para que todos los celulares lo lean.</p>
      <button type="button" commandfor="admin-qr-cards" command="--qr-reset" class="self-start text-sm font-semibold text-support underline underline-offset-4">Volver al diseño original</button>
    </div><ul role="list" data-qr-grid class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 print:grid-cols-3 print:gap-0"></ul>
    <template data-qr-template>
      <li class="relative break-inside-avoid border-2 border-dashed border-on-surface/45 p-2 print:border-black/60">
        <span class="absolute -top-3 left-2 bg-white px-1 text-sm leading-none text-on-surface/60 print:bg-transparent" aria-hidden="true">✂</span>
        <div data-q-card class="flex h-full flex-col items-center gap-1.5 px-3 py-4 text-center">
          <img data-q-logo hidden alt="" width="56" height="56" class="size-14 object-contain">
          <p data-q-name class="text-sm font-bold uppercase leading-tight tracking-[0.14em]"></p>
          <p data-q-tagline class="text-xs leading-snug opacity-80"></p>
          <img data-q-img loading="lazy" width="180" height="180" class="aspect-square w-full max-w-44">
          <p data-q-error hidden class="max-w-44 text-xs font-semibold text-[#8F2E10]"></p>
          <p data-q-code class="font-heading text-3xl font-bold leading-none"></p>
          <p data-q-zone class="text-xs font-semibold uppercase tracking-[0.12em] opacity-80"></p>
          <p data-q-text class="text-sm font-semibold leading-snug"></p>
          <p data-q-details class="whitespace-pre-line border-t border-current/20 pt-1.5 text-xs leading-snug opacity-85"></p>
        </div>
      </li>
    </template>
  </qr-cards>

      </div>
    </details>
    <details name="admin-tools" class="group/tool rounded-[18px] bg-white ring-1 ring-on-surface/10 open:p-0 print:ring-0">
      <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-3 px-4 text-base font-semibold print:hidden">Accesos y cierre del día<span class="inline-flex size-5 motion-safe:transition group-open/tool:rotate-180" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M6 9l6 6 6-6"/>
</svg>
</span></summary>
      <div class="px-4 pb-4">
  <section class="grid gap-4 print:hidden" aria-labelledby="admin-links">
    <div class="flex flex-col gap-3 rounded-[20px] bg-surface-secondary/70 p-5">
      <h2 id="admin-links" class="text-lg font-bold">Accesos rápidos</h2>
      <div class="grid grid-cols-2 gap-2">
        <a href="?" class="flex h-12 items-center justify-center rounded-button bg-surface text-sm ring-1 ring-border hover:ring-on-surface">Ver la carta</a>
        <a href="?view=meseros#meseros" class="flex h-12 items-center justify-center rounded-button bg-surface text-sm ring-1 ring-border hover:ring-on-surface">Cambiar a meseros</a>
      </div>
    </div>
  </section>

      </div>
    </details>
    </div>
  </div>

  <p class="text-sm text-on-surface/70 print:hidden">El plano de zonas se guarda en este equipo. Las mesas, pedidos y avisos se comparten en vivo entre todos los equipos del personal.</p>

  <s-dialog>
  <dialog id="admin-table-sheet" aria-labelledby="admin-table-sheet-title" data-res-cancel-confirm="¿Quitar esta reserva? La mesa vuelve a quedar libre." data-seat-warning="Esta mesa está RESERVADA a las {time} para {name}. ¿Seguro que quieres sentar a otras personas aquí?" data-label-today="Hoy" data-label-tomorrow="Mañana" class="table-sheet-dialog mx-auto mt-auto max-h-[92svh] rounded-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/60 md:m-auto">
    <div class="flex max-h-[92svh] flex-col">
      <div class="mx-auto mt-2.5 h-1.5 w-12 shrink-0 rounded-full bg-on-surface/15 md:hidden" aria-hidden="true"></div>
      <div class="flex shrink-0 items-center justify-between gap-3 px-4 pb-2 pt-2 md:pt-4">
        <div class="flex min-w-0 items-center gap-3">
          <h2 id="admin-table-sheet-title" class="font-heading text-4xl leading-none" data-s-code></h2>
          <div class="min-w-0">
            <p class="truncate text-sm font-semibold"><span data-s-zone></span> · <span data-s-status></span></p>
            <p class="text-sm text-on-surface/75 in-data-[status=libre]:hidden"><strong class="font-bold text-on-surface" data-s-minutes>0</strong> min · desde <span data-s-since></span></p>
          </div>
        </div>
        <button type="button" commandfor="admin-table-sheet" command="close" class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-surface-secondary" aria-label="Cerrar"><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex flex-col gap-3 overflow-y-auto overscroll-contain px-4 pb-[max(1rem,env(safe-area-inset-bottom))] pt-1"><div data-s-spent-box hidden class="flex items-center justify-between gap-3 rounded-[16px] bg-on-surface px-4 py-3 text-white">
          <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-white/70">💰 Lleva aprox.</p>
            <p data-s-spent-guest-row class="text-xs text-white/70">Por persona: <span data-s-spent-guest class="font-bold tabular-nums text-white"></span></p>
          </div>
          <p data-s-spent class="shrink-0 text-2xl font-bold tabular-nums"></p>
        </div>
        <div class="grid grid-cols-2 gap-2 in-data-[status=libre]:hidden">
          <button type="button" commandfor="admin-panel" command="--served" class="h-12 rounded-button bg-[#2E7D4F] text-base font-bold text-white">✓ Atender mesa</button>
          <button type="button" commandfor="admin-panel" command="--free" class="h-12 rounded-button text-base font-semibold ring-2 ring-on-surface/20">Liberar mesa</button>
        </div>

        <div class="flex flex-col gap-2 rounded-[18px] bg-white p-3 ring-1 ring-on-surface/10 in-data-[status=libre]:hidden">
          <div class="flex items-center justify-between gap-2">
            <p class="text-sm font-bold">Meseros de la mesa</p></div>
          <div data-s-waiters data-owner="admin-panel" class="flex flex-wrap gap-1.5" role="group" aria-label="Meseros de la mesa"></div>
          <p class="text-xs text-on-surface/65">Toca para sumar o quitar. Una mesa grande puede tener varios meseros.</p>
        </div>

        <section data-s-cart-box data-empty="true" class="group/cart rounded-[20px] bg-accent-tint p-3.5 ring-2 ring-accent-soft data-[empty=true]:bg-white data-[empty=true]:ring-1 data-[empty=true]:ring-on-surface/10 in-data-[status=libre]:hidden" aria-labelledby="admin-table-sheet-cart-title">
          <div class="flex items-center justify-between gap-2">
            <h3 id="admin-table-sheet-cart-title" class="flex items-center gap-2 text-base font-bold"><span aria-hidden="true">🛒</span>Precarrito <span class="inline-flex h-6 min-w-6 items-center justify-center rounded-full bg-on-surface px-1.5 text-xs font-bold text-white group-data-[empty=true]/cart:hidden" data-s-cart-count>0</span></h3>
            <span class="text-xs font-semibold text-on-surface/70 group-data-[empty=true]/cart:hidden">act. <span data-s-cart-at></span></span>
          </div>
          <p class="mt-0.5 text-sm text-on-surface/75">Lo que la mesa está eligiendo y aún no ha enviado.</p>
          <ul role="list" data-s-cart class="mt-1 divide-y divide-on-surface/10 group-data-[empty=true]/cart:hidden"></ul>
          <p class="mt-2 flex items-center justify-between border-t-2 border-dashed border-on-surface/15 pt-2 text-base font-bold group-data-[empty=true]/cart:hidden"><span>Total estimado</span><span class="tabular-nums" data-s-cart-total></span></p>
          <p class="mt-2 hidden text-sm font-medium text-on-surface/70 group-data-[empty=true]/cart:block">Todavía no han agregado platos.</p>
        </section>

        <section class="in-data-[status=libre]:hidden" aria-labelledby="admin-table-sheet-orders-title">
          <h3 id="admin-table-sheet-orders-title" class="mb-1.5 text-base font-bold">🍽️ Pedidos enviados</h3>
          <ul role="list" data-s-orders class="flex flex-col gap-2"></ul>
          <p data-s-orders-empty class="rounded-[14px] bg-white p-3 text-sm text-on-surface/75 ring-1 ring-on-surface/10">Todavía no hay pedidos.</p>
        </section>
        <section class="flex flex-col gap-2 rounded-[18px] bg-white p-3 ring-1 ring-on-surface/10 in-data-[status=libre]:hidden" aria-label="Sugerir un plato">
          <h3 class="text-base font-bold">Compartir sugerencia</h3>
          <p class="text-sm text-on-surface/70">Envía un aviso breve al menú de esta mesa.</p>
          <div class="grid grid-cols-[minmax(0,1fr)_auto] gap-2">
            <select name="offer" data-offer-select aria-label="Sugerencia para enviar" class="h-11 min-w-0 rounded-[12px] border-0 bg-surface px-3 text-sm ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent"></select>
            <button type="button" commandfor="admin-panel" command="--send-offer" class="h-11 rounded-full bg-on-surface px-4 text-sm font-bold text-white disabled:opacity-50">Enviar</button>
          </div>
          <p data-offer-status role="status" aria-live="polite" class="min-h-5 text-sm font-semibold text-on-surface/70"></p>
        </section>
        <section class="hidden flex-col gap-2.5 rounded-[18px] bg-[#EFE9FB] p-3.5 text-[#3B2370] ring-2 ring-[#7C5CC4] in-data-[has-res=true]:flex in-data-[res=reservaya]:bg-[#6D4BA3] in-data-[res=reservaya]:text-white in-data-[res=reservaya]:ring-[#6D4BA3]/40 in-data-[res=vencida]:bg-[#9F1239] in-data-[res=vencida]:text-white in-data-[res=vencida]:ring-[#9F1239]/40" aria-live="polite">
          <p class="text-xs font-bold uppercase tracking-[0.14em]">📅 <span data-s-res-state></span></p>
          <p class="text-xl font-bold leading-tight"><span data-s-res-name></span></p>
          <p class="text-base font-semibold">A las <span data-s-res-time class="tabular-nums"></span> · <span data-s-res-guests></span> pers.</p>
          <a data-s-res-phone hidden href="#" class="inline-flex w-fit items-center gap-1.5 text-base font-semibold underline underline-offset-4 before:content-['📞']"></a>
          <div class="grid grid-cols-2 gap-2">
            <button type="button" commandfor="admin-panel" command="--res-arrived" class="hidden h-12 items-center justify-center rounded-button bg-white text-base font-bold text-[#3B2370] in-data-[status=libre]:flex">✓ Llegó la reserva</button>
            <button type="button" commandfor="admin-panel" command="--res-cancel" class="h-12 rounded-button text-base font-semibold ring-2 ring-current/40">Quitar reserva</button>
          </div>
        </section>
        <details data-res-details class="group/res rounded-[18px] bg-white ring-1 ring-on-surface/10 in-data-[has-res=true]:hidden">
          <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-2 px-3.5 text-base font-bold"><span class="flex items-center gap-2"><span class="size-3 rounded-full bg-[#7C5CC4]" aria-hidden="true"></span>📅 Reservar esta mesa</span><span class="inline-flex size-5 motion-safe:transition group-open/res:rotate-180" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M6 9l6 6 6-6"/>
</svg>
</span></summary>
          <div class="flex flex-col gap-2 px-3.5 pb-3.5">
            <div class="grid grid-cols-2 gap-2">
              <label class="flex min-w-0 flex-col gap-1 text-sm font-medium"><span class="text-on-surface/75">Nombre de la reserva</span><input name="res_name" maxlength="40" autocomplete="off" class="h-12 w-full min-w-0 rounded-input border border-on-surface/20 bg-white px-3 text-base"></label>
              <label class="flex min-w-0 flex-col gap-1 text-sm font-medium"><span class="text-on-surface/75">Teléfono</span><input name="res_phone" type="tel" inputmode="tel" maxlength="20" autocomplete="off" class="h-12 w-full min-w-0 rounded-input border border-on-surface/20 bg-white px-3 text-base"></label>
            </div>
            <label class="flex flex-col gap-1 text-sm font-medium"><span class="text-on-surface/75">Día</span><select name="res_date" class="h-12 w-full min-w-0 rounded-input border border-on-surface/20 bg-white px-3 text-base"></select></label>
            <div class="grid grid-cols-2 gap-2">
              <label class="flex min-w-0 flex-col gap-1 text-sm font-medium"><span class="text-on-surface/75">Hora</span><input name="res_time" type="time" step="60" class="h-12 w-full min-w-0 rounded-input border border-on-surface/20 bg-white px-3 text-base tabular-nums"></label>
              <label class="flex min-w-0 flex-col gap-1 text-sm font-medium"><span class="text-on-surface/75">Comensales</span><input name="res_guests" type="number" min="1" max="30" inputmode="numeric" class="h-12 w-full min-w-0 rounded-input border border-on-surface/20 bg-white px-3 text-base"></label>
            </div>
            <button type="button" commandfor="admin-panel" command="--reserve" class="h-12 rounded-button bg-[#6D4BA3] text-base font-bold text-white">📅 Guardar reserva</button>
          </div>
        </details>

        <div class="grid grid-cols-[5rem_minmax(0,1fr)] gap-2">
          <label class="flex min-w-0 flex-col gap-1 text-sm font-medium"><span class="text-on-surface/75">Comensales</span><input name="guests" type="number" min="1" max="30" inputmode="numeric" class="h-12 w-full min-w-0 rounded-input border border-on-surface/20 bg-white px-3 text-base"></label>
          <label class="flex min-w-0 flex-col gap-1 text-sm font-medium"><span class="text-on-surface/75">Nombre de la mesa</span><input name="name" maxlength="30" class="h-12 w-full min-w-0 rounded-input border border-on-surface/20 bg-white px-3 text-base"></label>
        </div>
        <p class="hidden rounded-[12px] bg-[#FBE7EC] px-3 py-2 text-sm font-semibold text-[#9F1239] in-data-[seat-alert=true]:block">⚠️ Mesa reservada: si llegó la reserva, usa "Llegó la reserva". No sientes a otras personas.</p>
        <button type="button" commandfor="admin-panel" command="--seat" class="hidden h-13 items-center justify-center rounded-button bg-support text-base font-bold text-white in-data-[status=libre]:flex">Iniciar mesa</button>
        <a data-s-link href="?" target="_blank" rel="noopener" class="py-1 text-center text-sm font-medium text-on-surface/75 underline underline-offset-4">Ver la carta de esta mesa</a>
      </div>
    </div>
  </dialog>
</s-dialog>

  <template data-area-template>
  <section class="flex flex-col gap-2">
    <h3 class="flex items-center justify-between gap-2 px-0.5">
      <span class="flex items-center gap-2"><span class="inline-flex size-6 items-center justify-center rounded-full bg-on-surface text-xs font-bold text-white" data-area-letter></span><span class="text-base font-bold" data-area-name></span></span>
      <span class="rounded-full bg-on-surface/[0.06] px-2 py-0.5 text-xs font-semibold text-on-surface/75"><span data-area-count></span> ocupadas</span>
    </h3>
    <ul role="list" data-area-tiles class="grid grid-cols-3 gap-2 min-[480px]:grid-cols-4 sm:grid-cols-5 lg:grid-cols-5 xl:grid-cols-6"></ul>
  </section>
</template>
<template data-tile-template>
  <li>
    <button type="button" commandfor="admin-panel" command="--open" class="relative flex h-[6.25rem] w-full flex-col justify-between rounded-[16px] bg-white p-2.5 text-start shadow-[0_1px_2px_rgba(22,52,61,0.06)] ring-1 ring-on-surface/12 motion-safe:transition active:scale-95 data-[status=ocupada]:bg-on-surface data-[status=ocupada]:text-white data-[status=ocupada]:ring-transparent data-[status=pedido]:bg-support data-[status=pedido]:text-white data-[status=pedido]:ring-transparent data-[status=atencion]:bg-[#B4441C] data-[status=atencion]:text-white data-[status=atencion]:ring-4 data-[status=atencion]:ring-[#B4441C]/30 data-[status=cuenta]:bg-[#E9A23B] data-[status=cuenta]:ring-4 data-[status=cuenta]:ring-[#E9A23B]/35 data-[res=reservada]:bg-[#EFE9FB] data-[res=reservada]:text-[#4C2F91] data-[res=reservada]:ring-2 data-[res=reservada]:ring-[#7C5CC4] data-[res=reservaya]:bg-[#6D4BA3] data-[res=reservaya]:text-white data-[res=reservaya]:ring-4 data-[res=reservaya]:ring-[#6D4BA3]/35 data-[res=vencida]:bg-[#9F1239] data-[res=vencida]:text-white data-[res=vencida]:ring-4 data-[res=vencida]:ring-[#9F1239]/30 data-[long=true]:outline-3 data-[long=true]:outline-offset-2 data-[long=true]:outline-[#B4441C] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-support">
      <span class="flex items-start justify-between gap-1">
        <span class="font-heading text-[1.75rem] font-bold leading-none" data-t-code></span>
        <span class="pt-0.5 text-sm font-bold tabular-nums opacity-90" data-t-time></span>
      </span>
      <span class="flex items-end justify-between gap-1">
        <span class="flex min-w-0 flex-col">
          <span class="line-clamp-2 text-[0.8125rem] font-bold leading-tight" data-t-status></span>
          <span class="text-xs leading-tight opacity-80" data-t-guests></span>
          <span data-t-spent hidden class="mt-0.5 w-fit rounded-full bg-black/15 px-1.5 py-0.5 text-[0.6875rem] font-bold leading-none tabular-nums"></span>
        </span>
        <span class="flex shrink-0 items-center gap-1">
        <span data-t-res hidden class="inline-flex shrink-0 items-center rounded-full bg-[#EFE9FB] px-1.5 py-0.5 text-[0.6875rem] font-bold leading-none text-[#4C2F91]"></span>
        <span data-t-waiter hidden class="inline-flex h-6 min-w-6 items-center justify-center rounded-full px-1 text-[0.6875rem] font-bold leading-none text-white ring-2 ring-white/70"></span>
        <span data-t-unassigned hidden class="inline-flex shrink-0 items-center rounded-full bg-[#FFF1C7] px-1.5 py-0.5 text-[0.6875rem] font-bold leading-none text-[#713F00] ring-1 ring-[#B7791F]/40" title="Mesa ocupada sin mesero asignado">Asignar</span>
        <span data-t-cart hidden class="inline-flex shrink-0 items-center gap-0.5 rounded-full bg-accent-soft px-1.5 py-0.5 text-xs font-bold leading-none text-on-surface" title="Precarrito"><span aria-hidden="true">🛒</span><span data-t-cart-count></span></span>
        </span>
      </span>
    </button>
  </li>
</template>

<div data-keep data-toasts aria-live="assertive" class="pointer-events-none fixed inset-x-0 top-[4.25rem] z-[60] mx-auto flex w-full max-w-md flex-col gap-2 px-3"></div>
<template data-toast-template>
  <div data-toast role="alert" class="group/toast pointer-events-auto flex items-center gap-2.5 rounded-[18px] bg-on-surface p-2 pe-1.5 text-white shadow-[0_14px_36px_-6px_rgba(12,33,39,0.55)] ring-2 ring-white data-[kind=atencion]:bg-[#B4441C] data-[kind=cuenta]:bg-[#E9A23B] data-[kind=cuenta]:text-on-surface data-[kind=pedido]:bg-support">
    <button type="button" commandfor="admin-panel" command="--open" data-code class="flex min-w-0 flex-1 items-center gap-2.5 text-start" aria-label="Ver mesa">
    <span class="inline-flex h-11 min-w-12 items-center justify-center rounded-[12px] bg-white px-2 text-xl font-bold leading-none text-on-surface" data-toast-code></span>
    <span class="flex min-w-0 flex-1 flex-col">
      <span class="text-base font-bold leading-tight" data-toast-title></span>
      <span class="truncate text-sm opacity-90" data-toast-body></span>
    </span>
    </button>
    <button type="button" commandfor="admin-panel" command="--served" data-code class="inline-flex h-11 shrink-0 items-center gap-1 rounded-full bg-white px-4 text-sm font-bold text-[#1F5E3A] shadow-sm active:scale-95">✓ Atender</button>
  </div>
</template>

<button type="button" data-keep commandfor="admin-panel" command="--focus" aria-pressed="false" class="group/eye fixed end-3 z-40 inline-flex h-10 items-center gap-1.5 rounded-full bg-on-surface ps-3 pe-3.5 text-sm font-bold text-white shadow-[0_10px_28px_rgba(12,33,39,0.35)] active:scale-95 aria-pressed:bg-accent-soft aria-pressed:text-on-surface print:hidden bottom-[max(1.25rem,env(safe-area-inset-bottom))]">
  <svg class="size-[1.125rem] group-aria-pressed/eye:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
  <svg class="hidden size-[1.125rem] group-aria-pressed/eye:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
  <span class="group-aria-pressed/eye:hidden">Solo mesas</span>
  <span class="hidden group-aria-pressed/eye:inline">Ver todo</span>
</button>


  <div data-keep data-rail-box class="hidden">
    <div class="flex flex-col items-center rounded-s-[18px] bg-white/95 shadow-[0_8px_24px_-8px_rgba(12,33,39,0.4)] ring-1 ring-on-surface/10 backdrop-blur-md motion-safe:transition-all in-data-[rail=closed]:bg-on-surface/55 in-data-[rail=closed]:text-white in-data-[rail=closed]:shadow-none in-data-[rail=closed]:ring-0">
      <button type="button" commandfor="admin-panel" command="--rail" aria-expanded="false" class="inline-flex flex-col items-center justify-center gap-0.5 rounded-s-[18px] px-2 py-2 in-data-[rail=open]:w-full in-data-[rail=open]:border-b in-data-[rail=open]:border-on-surface/10" aria-label="Equipo de meseros">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18.5 20a6.5 6.5 0 0 0-3-5.5"/></svg>
        <span class="text-[0.625rem] font-bold leading-none tabular-nums" data-crew-working>0/4</span>
      </button>
      <div class="grid w-[4.5rem] grid-rows-[1fr] opacity-100 motion-safe:transition-[grid-template-rows,width,opacity] motion-safe:duration-300 motion-safe:ease-out in-data-[rail=closed]:w-9 in-data-[rail=closed]:grid-rows-[0fr] in-data-[rail=closed]:opacity-0">
        <ul role="list" data-rail-list class="flex max-h-[14rem] min-h-0 flex-col items-center gap-2.5 overflow-y-auto overscroll-contain px-2 py-2.5 [scrollbar-width:thin] in-data-[rail=closed]:py-0"></ul>
      </div>
    </div>
    <template data-rail-template>
      <li class="flex flex-col items-center gap-0.5">
        <a href="#admin-crew" data-busy="false" class="relative inline-flex size-11 items-center justify-center rounded-full bg-[#B4441C] text-sm font-bold text-white shadow-sm ring-2 ring-white data-[busy=true]:bg-[#2E7D4F]">
          <span data-rail-initials></span>
          <span data-rail-count class="absolute -end-0.5 -top-0.5 inline-flex size-[1.125rem] items-center justify-center rounded-full bg-white text-[0.625rem] font-bold leading-none text-on-surface ring-1 ring-on-surface/20"></span>
        </a>
        <span data-rail-name class="max-w-full truncate text-[0.625rem] font-semibold leading-none text-on-surface/75"></span>
      </li>
    </template>
  </div>

  <s-dialog>
    <dialog id="close-dialog" aria-labelledby="close-dialog-title" class="m-auto w-[min(28rem,calc(100%-2rem))] max-w-none rounded-[26px] bg-surface p-0 text-on-surface shadow-2xl backdrop:bg-ink-deep/70">
      <div class="flex flex-col gap-4 p-5">
        <div>
          <p class="text-sm font-semibold uppercase tracking-[0.12em] text-interactive">Cierre de operación</p>
          <h2 id="close-dialog-title" class="mt-1 font-heading text-2xl leading-tight first-letter:uppercase" data-c-stat="day"></h2>
        </div>
        <dl class="grid grid-cols-3 gap-2">
          <div class="rounded-[14px] bg-on-surface/[0.05] px-3 py-2"><dt class="text-xs font-medium text-on-surface/70">Mesas atendidas</dt><dd class="text-xl font-bold tabular-nums" data-c-stat="visits"></dd></div>
          <div class="rounded-[14px] bg-on-surface/[0.05] px-3 py-2"><dt class="text-xs font-medium text-on-surface/70">Comensales</dt><dd class="text-xl font-bold tabular-nums" data-c-stat="guests"></dd></div>
          <div class="rounded-[14px] bg-on-surface/[0.05] px-3 py-2"><dt class="text-xs font-medium text-on-surface/70">Pedidos</dt><dd class="text-xl font-bold tabular-nums" data-c-stat="orders"></dd></div>
          <div class="rounded-[14px] bg-on-surface/[0.05] px-3 py-2"><dt class="text-xs font-medium text-on-surface/70">Respuesta prom.</dt><dd class="text-xl font-bold tabular-nums" data-c-stat="response"></dd></div>
          <div class="rounded-[14px] bg-on-surface/[0.05] px-3 py-2"><dt class="text-xs font-medium text-on-surface/70">Respuesta máx.</dt><dd class="text-xl font-bold tabular-nums" data-c-stat="max_response"></dd></div>
          <div class="rounded-[14px] bg-on-surface/[0.05] px-3 py-2"><dt class="text-xs font-medium text-on-surface/70">Estancia prom.</dt><dd class="text-xl font-bold tabular-nums" data-c-stat="stay"></dd></div>
        </dl>
        <p class="hidden rounded-[14px] bg-[#E9A23B]/25 p-3 text-sm font-medium in-data-[open=true]:block">Aún hay mesas abiertas; al cerrar se liberan: <strong data-c-stat="open"></strong></p>
        <p class="text-sm text-on-surface/75">Se guardará este día en Días anteriores y las métricas empezarán en cero. Si te equivocas, podrás reanudar el día durante 12 horas.</p>
        <div class="grid gap-2">
          <button type="button" commandfor="admin-panel" command="--close-confirm" class="h-14 rounded-full bg-on-surface text-base font-bold text-white disabled:opacity-60">🌙 Confirmar cierre</button>
          <button type="button" commandfor="close-dialog" command="close" class="h-11 text-sm font-medium text-on-surface/75 hover:underline">Todavía no</button>
        </div>
      </div>
    </dialog>
  </s-dialog>

  <s-dialog>
    <dialog id="history-dialog" aria-labelledby="history-dialog-title" class="m-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-y-auto rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/60 md:m-auto md:max-w-lg md:rounded-[28px]">
      <div class="flex flex-col gap-4 p-5">
        <div class="flex items-start justify-between gap-3">
          <div>
            <h2 id="history-dialog-title" class="font-heading text-2xl leading-tight first-letter:uppercase" data-d-stat="day"></h2>
            <p class="text-sm text-on-surface/70" data-d-stat="hours"></p>
          </div>
          <button type="button" commandfor="history-dialog" command="close" class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-on-surface/[0.06]" aria-label="Cerrar"><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
        </div>
        <dl class="grid grid-cols-3 gap-2">
          <div class="rounded-[14px] bg-on-surface text-white px-3 py-2"><dt class="text-xs font-medium text-white/80">Mesas atendidas</dt><dd class="text-xl font-bold tabular-nums" data-d-stat="visits"></dd></div>
          <div class="rounded-[14px] bg-on-surface/[0.05] px-3 py-2"><dt class="text-xs font-medium text-on-surface/70">Comensales</dt><dd class="text-xl font-bold tabular-nums" data-d-stat="guests"></dd></div>
          <div class="rounded-[14px] bg-on-surface/[0.05] px-3 py-2"><dt class="text-xs font-medium text-on-surface/70">Pedidos</dt><dd class="text-xl font-bold tabular-nums" data-d-stat="orders"></dd></div>
          <div class="rounded-[14px] bg-on-surface/[0.05] px-3 py-2"><dt class="text-xs font-medium text-on-surface/70">Respuesta prom.</dt><dd class="text-xl font-bold tabular-nums" data-d-stat="response"></dd></div>
          <div class="rounded-[14px] bg-on-surface/[0.05] px-3 py-2"><dt class="text-xs font-medium text-on-surface/70">Respuesta máx.</dt><dd class="text-xl font-bold tabular-nums" data-d-stat="max_response"></dd></div>
          <div class="rounded-[14px] bg-on-surface/[0.05] px-3 py-2"><dt class="text-xs font-medium text-on-surface/70">Estancia prom.</dt><dd class="text-xl font-bold tabular-nums" data-d-stat="stay"></dd></div>
          <div class="rounded-[14px] bg-on-surface/[0.05] px-3 py-2"><dt class="text-xs font-medium text-on-surface/70">Llamados</dt><dd class="text-xl font-bold tabular-nums" data-d-stat="calls"></dd></div>
          <div class="rounded-[14px] bg-on-surface/[0.05] px-3 py-2"><dt class="text-xs font-medium text-on-surface/70">Avisos atendidos</dt><dd class="text-xl font-bold tabular-nums" data-d-stat="served"></dd></div>
          <div class="rounded-[14px] bg-on-surface/[0.05] px-3 py-2"><dt class="text-xs font-medium text-on-surface/70">Mesa más lenta</dt><dd class="text-xl font-bold" data-d-stat="max_response_table"></dd></div>
        </dl>
        <table class="w-full table-fixed text-sm">
          <thead class="text-xs text-on-surface/70">
            <tr>
              <th class="py-1.5 text-start font-semibold">Mesa</th>
              <th class="py-1.5 text-end font-semibold">Visitas</th>
              <th class="py-1.5 text-end font-semibold">Estancia prom.</th>
              <th class="py-1.5 text-end font-semibold">Resp. prom.</th>
              <th class="py-1.5 text-end font-semibold">Resp. máx.</th>
            </tr>
          </thead>
          <tbody data-d-rows class="divide-y divide-on-surface/10"></tbody>
        </table>
        <template data-d-row>
          <tr>
            <td class="py-2 font-heading text-lg" data-d-code></td>
            <td class="py-2 text-end tabular-nums" data-d-visits></td>
            <td class="py-2 text-end tabular-nums" data-d-stay></td>
            <td class="py-2 text-end tabular-nums" data-d-response></td>
            <td class="py-2 text-end tabular-nums" data-d-max></td>
          </tr>
        </template>
        <section class="flex flex-col gap-2">
          <h3 class="text-base font-bold">Respuesta por mesero</h3>
          <ul data-d-waiters class="grid grid-cols-1 gap-2 sm:grid-cols-2"></ul>
          <p data-d-waiters-empty class="text-sm text-on-surface/70">No se registraron respuestas por mesero.</p>
        </section>
        <template data-d-waiter-row>
          <li class="grid grid-cols-2 gap-2 rounded-[14px] bg-on-surface/[0.04] p-3">
            <span class="col-span-2 truncate text-sm font-bold" data-d-waiter-name></span>
            <span class="flex flex-col text-xs text-on-surface/70">Promedio<strong class="mt-0.5 text-sm text-on-surface" data-d-waiter-average></strong></span>
            <span class="flex flex-col text-xs text-on-surface/70">Máximo<strong class="mt-0.5 text-sm text-on-surface" data-d-waiter-max></strong></span>
          </li>
        </template>
      </div>
    </dialog>
  </s-dialog>

</admin-panel>

<superadmin-panel hidden class="superadmin-console hidden mx-auto w-full max-w-page min-w-0 flex-col gap-3 px-margin pb-10 pt-2 text-on-surface [&[hidden]]:hidden sm:gap-4 md:gap-5 md:pb-16 md:pt-6">
  <header class="sa-header flex flex-col gap-2 p-3 sm:flex-row sm:items-center sm:justify-between sm:p-4">
    <div class="min-w-0">
      <h1 class="text-xl font-bold leading-tight sm:text-2xl md:text-3xl">Superadministración</h1>
      <p class="sa-description mt-1 max-w-prose text-sm text-on-surface/70">Cuentas, permisos, catálogo y recuperación del sistema.</p>
    </div>
    <div class="flex min-w-0 flex-wrap items-center justify-between gap-x-2 gap-y-1 sm:justify-end sm:gap-3">
      <p class="sa-account min-w-0 flex-1 text-xs font-semibold sm:flex-none sm:text-sm">Cuenta <span data-superadmin-email class="break-all"></span></p>
      <button type="button" data-superadmin-logout aria-label="Salir del superadministrador" title="Salir del superadministrador" class="sa-logout inline-flex h-10 min-w-20 shrink-0 items-center justify-center gap-2 rounded-full px-4 text-sm font-bold">
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4"><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
        Salir
      </button>
    </div>
  </header>
  <nav role="tablist" aria-label="Herramientas globales" class="sa-tabs grid grid-cols-2 gap-1 rounded-[16px] p-1 sm:grid-cols-4">
    <button type="button" role="tab" aria-selected="true" data-superadmin-tab="users" class="sa-tab min-h-11 min-w-0 rounded-[12px] px-2 py-2 text-center text-xs font-semibold leading-tight sm:text-sm">Usuarios y permisos</button>
    <button type="button" role="tab" aria-selected="false" data-superadmin-tab="dishes" class="sa-tab min-h-11 min-w-0 rounded-[12px] px-2 py-2 text-center text-xs font-semibold leading-tight sm:text-sm">Platos</button>
    <button type="button" role="tab" aria-selected="false" data-superadmin-tab="system" class="sa-tab min-h-11 min-w-0 rounded-[12px] px-2 py-2 text-center text-xs font-semibold leading-tight sm:text-sm">Seguridad y reinicio</button>
    <button type="button" role="tab" aria-selected="false" data-superadmin-tab="backup" class="sa-tab min-h-11 min-w-0 rounded-[12px] px-2 py-2 text-center text-xs font-semibold leading-tight sm:text-sm">Respaldo</button>
  </nav>
  <section data-superadmin-pane="users" role="tabpanel" class="flex flex-col gap-3">
    <div>
      <h2 class="text-lg font-bold">Cuentas y permisos</h2>
      <p class="text-sm text-on-surface/70">Por seguridad no se pueden consultar los PIN actuales. Si alguien lo pierde, restablécelo; el PIN nuevo se mostrará una sola vez.</p>
    </div>
    <user-manager data-mode="superadmin"></user-manager>
  </section>
  <section data-superadmin-pane="dishes" role="tabpanel" hidden class="flex flex-col gap-3">
    <div>
      <h2 class="text-lg font-bold">Control del catálogo</h2>
      <p class="text-sm text-on-surface/70">Elimina platos definitivamente. Esta acción no se puede deshacer.</p>
    </div>
    <label class="sr-only" for="superadmin-dish-search">Buscar plato</label>
    <input id="superadmin-dish-search" data-dish-search type="search" placeholder="Buscar plato" class="h-11 w-full rounded-[12px] border-0 bg-white px-3 text-sm ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent">
    <p data-dishes-status role="status" aria-live="polite" class="min-h-5 text-sm font-semibold"></p>
    <ul data-superadmin-dishes role="list" class="grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-3"></ul>
    <p data-dishes-empty hidden class="rounded-[16px] bg-white p-4 text-sm text-on-surface/70">No hay platos que coincidan.</p>
  </section>
  <section data-superadmin-pane="system" role="tabpanel" hidden class="flex flex-col gap-3">
    <section class="flex flex-col gap-3 rounded-[16px] bg-white p-4 ring-1 ring-on-surface/10">
      <div>
        <h2 class="text-base font-bold">Restablecer acceso global</h2>
        <p class="text-sm text-on-surface/70">Genera una contraseña temporal para esta cuenta. Se muestra una sola vez y exige cambiarla al ingresar.</p>
      </div>
      <button type="button" data-reset-password class="min-h-11 self-start rounded-full bg-on-surface px-4 text-sm font-bold text-white">Generar contraseña temporal</button>
      <div data-credentials hidden class="break-words rounded-[12px] bg-surface p-3 text-sm" role="status">
        <p data-credential-email></p>
        <p class="mt-1">Contraseña temporal: <code data-credential-password class="select-all font-bold"></code></p>
      </div>
    </section>
    <form data-reset-platform class="flex flex-col gap-3 rounded-[16px] bg-[#B4441C]/5 p-4 ring-1 ring-[#B4441C]/20">
      <div>
        <h2 class="text-base font-bold text-[#8F2E10]">Reiniciar los datos de MENU</h2>
        <p class="mt-1 text-sm leading-relaxed text-on-surface/75">Elimina platos, categorías, mesas, pedidos, reservas, otros usuarios y configuración. Conserva esta cuenta superadministradora. No se puede deshacer.</p>
      </div>
      <label class="flex flex-col gap-1 text-sm font-semibold">Escribe BORRAR TODO para confirmar
        <input name="confirmation" autocomplete="off" required class="h-11 rounded-[10px] border border-on-surface/15 bg-white px-3 font-normal">
      </label>
      <button type="submit" class="sa-reset-data min-h-11 self-start rounded-full px-4 text-sm font-bold">Borrar todos los datos</button>
    </form>
  </section>
  <section data-superadmin-pane="backup" role="tabpanel" hidden class="flex flex-col gap-4">
    <div>
      <h2 class="text-lg font-bold">Respaldo y restauración</h2>
      <p class="max-w-prose text-sm leading-relaxed text-on-surface/70">El respaldo completo incluye platos, fotos, usuarios, mesas, reservas, alérgenos, marca, paleta, pedidos, reportes y configuración. Los archivos contienen datos privados; guárdalos en un lugar seguro.</p>
    </div>
    <div class="flex flex-col gap-4 rounded-[16px] bg-white p-4 ring-1 ring-on-surface/10">
      <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap">
        <button type="button" data-backup-download="backup_export" class="min-h-11 rounded-full bg-on-surface px-4 text-sm font-bold text-white hover:bg-[#0D252B] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-on-surface disabled:cursor-wait disabled:opacity-60">Descargar respaldo completo</button>
        <button type="button" data-backup-download="backup_export_sql" class="min-h-11 rounded-full bg-white px-4 text-sm font-bold text-on-surface ring-1 ring-on-surface/20 hover:bg-on-surface/5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-on-surface disabled:cursor-wait disabled:opacity-60">Descargar solo SQL</button>
      </div>
      <p class="text-sm leading-relaxed text-on-surface/70">El paquete .tar.gz guarda la estructura, la base de datos y las imágenes para restaurarlo desde aquí. El .sql incluye la estructura y los datos para importarlos en una base MENU desde phpMyAdmin; para restaurarlo aquí, usa un SQL descargado desde esta misma herramienta. El tamaño de carga depende de los límites PHP del servidor.</p>
    </div>
    <form data-backup-restore class="flex flex-col gap-3 rounded-[16px] bg-[#B4441C]/5 p-4 ring-1 ring-[#B4441C]/20">
      <div>
        <h3 class="font-bold text-[#8F2E10]">Restaurar un respaldo</h3>
        <p class="mt-1 text-sm leading-relaxed text-on-surface/75">Reemplazará los datos actuales. Se conservará la cuenta superadministradora con la que ingresaste. Para recuperar las fotos, selecciona el paquete .tar.gz; un .sql restaura la base de datos y la estructura, pero no las imágenes.</p>
      </div>
      <label class="flex flex-col gap-1.5 text-sm font-semibold">Archivo de respaldo
        <input type="file" name="backup" accept=".tar.gz,.sql,application/gzip,application/sql" required class="min-h-11 w-full min-w-0 rounded-[10px] border-0 bg-white px-3 py-2 text-sm font-normal text-on-surface ring-1 ring-on-surface/15 file:mr-3 file:rounded-full file:border-0 file:bg-on-surface file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
      </label>
      <label class="flex flex-col gap-1 text-sm font-semibold">Escribe REEMPLAZAR TODO para confirmar
        <input name="confirmation" autocomplete="off" required class="h-11 rounded-[10px] border border-on-surface/15 bg-white px-3 font-normal focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#8F2E10]">
      </label>
      <button type="submit" class="min-h-11 self-start rounded-full bg-[#8F2E10] px-4 text-sm font-bold text-white hover:bg-[#74230C] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#8F2E10] disabled:cursor-wait disabled:opacity-60">Restaurar y reemplazar datos</button>
    </form>
  </section>
  <p data-tools-status role="status" aria-live="polite" class="min-h-5 text-sm font-semibold data-[error=true]:text-[#8F2E10]"></p>
</superadmin-panel>

<script type="offline/module" data-asset="qr-cards.js"></script>
</template>
</staff-router>
<script type="offline/module" data-asset="staff-router.js"></script>
<dialog id="action-confirm-dialog" aria-labelledby="action-confirm-title" aria-describedby="action-confirm-message" class="sa-confirm-dialog m-auto overflow-hidden rounded-[24px] border border-on-surface/10 bg-surface p-0 text-on-surface shadow-2xl backdrop:bg-ink-deep/65">
  <div class="flex flex-col gap-4 p-4 sm:p-5">
    <div>
      <h2 id="action-confirm-title" data-confirm-title class="text-xl font-bold"></h2>
      <p id="action-confirm-message" data-confirm-message class="mt-2 text-sm leading-relaxed text-on-surface/75"></p>
    </div>
    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
      <button type="button" data-confirm-cancel class="inline-flex min-h-11 items-center justify-center rounded-full px-5 text-sm font-bold text-on-surface ring-1 ring-on-surface/15 hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-on-surface">Cancelar</button>
      <button type="button" data-confirm-accept class="sa-confirm-accept inline-flex min-h-11 items-center justify-center rounded-full px-5 text-sm font-bold focus-visible:outline-2 focus-visible:outline-offset-2">Confirmar</button>
    </div>
  </div>
</dialog>
<staff-pin-change data-staff-overlay>
  <dialog id="staff-pin-change-dialog" aria-labelledby="staff-pin-change-title" class="staff-pin-change-dialog m-auto w-[calc(100%-2rem)] max-w-md overflow-hidden rounded-[24px] border border-on-surface/10 bg-surface p-0 text-on-surface shadow-2xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm">
    <div class="flex flex-col gap-4 p-5 sm:p-6">
      <div class="flex items-start justify-between gap-3">
        <div>
          <h2 id="staff-pin-change-title" class="text-xl font-bold">Cambiar mi PIN</h2>
          <p data-pin-change-description class="mt-1 text-sm text-on-surface/70">Confirma el PIN actual y elige uno nuevo de 4 a 6 dígitos.</p>
        </div>
        <button type="button" data-close-pin-change aria-label="Cerrar" class="inline-flex size-10 shrink-0 items-center justify-center rounded-full bg-on-surface/[0.06] hover:bg-on-surface/10">
          <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="size-5"><path d="m6 6 12 12M18 6 6 18"/></svg>
        </button>
      </div>
      <form data-pin-change-form class="flex flex-col gap-3">
        <label class="flex flex-col gap-1 text-sm font-semibold"><span data-pin-change-old-label>PIN actual</span>
          <span class="relative block">
            <input name="old_pin" type="password" inputmode="numeric" pattern="[0-9]{4,6}" minlength="4" maxlength="6" autocomplete="current-password" required class="h-12 w-full rounded-[12px] border border-on-surface/15 bg-white ps-3 pe-12 font-normal tabular-nums tracking-[0.16em]">
            <button type="button" data-pin-toggle="old_pin" aria-label="Mostrar PIN" aria-pressed="false" class="absolute inset-y-0 end-1 inline-flex size-10 items-center justify-center self-center rounded-full text-on-surface/70 hover:bg-on-surface/5">
              <svg data-eye-open aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg data-eye-closed hidden aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 4-.8"/></svg>
            </button>
          </span>
        </label>
        <label class="flex flex-col gap-1 text-sm font-semibold">PIN nuevo
          <span class="relative block">
            <input name="new_pin" type="password" inputmode="numeric" pattern="[0-9]{4,6}" minlength="4" maxlength="6" autocomplete="new-password" required class="h-12 w-full rounded-[12px] border border-on-surface/15 bg-white ps-3 pe-12 font-normal tabular-nums tracking-[0.16em]">
            <button type="button" data-pin-toggle="new_pin" aria-label="Mostrar PIN" aria-pressed="false" class="absolute inset-y-0 end-1 inline-flex size-10 items-center justify-center self-center rounded-full text-on-surface/70 hover:bg-on-surface/5">
              <svg data-eye-open aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg data-eye-closed hidden aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 4-.8"/></svg>
            </button>
          </span>
        </label>
        <label class="flex flex-col gap-1 text-sm font-semibold">Confirmar PIN nuevo
          <input name="confirm_pin" type="password" inputmode="numeric" pattern="[0-9]{4,6}" minlength="4" maxlength="6" autocomplete="new-password" required class="h-12 w-full rounded-[12px] border border-on-surface/15 bg-white px-3 font-normal tabular-nums tracking-[0.16em]">
        </label>
        <p data-pin-change-status role="status" aria-live="polite" class="min-h-5 text-sm font-semibold data-[error=true]:text-[#8F2E10]"></p>
        <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-full bg-on-surface px-5 text-sm font-bold text-white hover:bg-on-surface/90 disabled:opacity-60">Guardar PIN</button>
      </form>
    </div>
  </dialog>
</staff-pin-change>
<table-gate
  id="table-gate"
  class="relative isolate block overflow-hidden bg-on-surface text-white in-data-[started=true]:hidden"
  data-topic="mesa-dorada-250y0c4c5h29083z"
  data-invalid-label="Selecciona una mesa creada por el administrador."
>
  <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-terraza-la-paz.jpg" loading="eager" fetchpriority="high" sizes="100vw" alt="" class="absolute inset-0 -z-10 size-full object-cover" width="600" height="600">
  <div class="pointer-events-none absolute inset-0 -z-10 bg-linear-to-t from-ink-deep via-ink-deep/60 to-ink-deep/10"></div>
  <div class="mx-auto flex min-h-[calc(100svh-4rem)] w-full max-w-lg flex-col justify-end gap-3 px-margin pb-5 pt-10 sm:gap-4 sm:pb-8 sm:pt-12">
    <div class="flex flex-col gap-2.5"><div data-brand-row hidden class="flex items-center gap-3">
        <img data-brand-logo hidden alt="" width="56" height="56" class="size-14 shrink-0 rounded-[16px] bg-white object-contain p-1 shadow-sm">
        <p data-brand-name class="text-lg font-bold leading-tight text-white"></p>
      </div>
      <p data-brand-welcome="welcomeMessage" class="self-start rounded-full bg-black/45 px-3 py-1 text-sm font-semibold uppercase tracking-[0.16em] text-accent-soft backdrop-blur-sm in-data-[qr=true]:hidden">Bienvenidos a la mesa</p>
      <h2 data-brand-welcome="welcomeTitle" class="font-heading text-3xl font-bold leading-[1.1] tracking-[-0.01em] text-balance in-data-[qr=true]:hidden sm:text-5xl">Mediterráneo frente al Mar de Cortés</h2>
      <p data-brand-welcome="welcomeDescription" class="text-white/85 text-pretty in-data-[qr=true]:hidden">Elige mesa y comensales. Al entrar, se inicia el servicio y se abre la carta.</p>
    </div>
    <p class="hidden items-center justify-center gap-3 rounded-[24px] border border-white/15 bg-black/45 p-4 text-base font-semibold backdrop-blur-md in-data-[checking=true]:flex sm:p-6 sm:text-lg" role="status"><span class="size-5 rounded-full border-2 border-white/30 border-t-accent-soft motion-safe:animate-spin" aria-hidden="true"></span>Conectando con tu mesa…</p>
    <form class="flex flex-col gap-2.5 rounded-[24px] border border-white/15 bg-black/45 p-3 backdrop-blur-md in-data-[checking=true]:hidden sm:gap-3 sm:p-4" novalidate>
      <div class="hidden flex-col items-center gap-1 pb-1 text-center in-data-[qr=true]:flex">
        <p data-brand-welcome="welcomeMessage" class="text-sm font-semibold uppercase tracking-[0.16em] text-accent-soft">Bienvenidos a su mesa</p>
        <p class="font-heading text-5xl leading-none">Mesa <span data-qr-table></span></p>
        <p class="mt-2 text-xl font-semibold">¿Cuántas personas son?</p>
        <p class="text-xs font-medium text-white/90">Al entrar, avisaremos al equipo.</p>
      </div>
      <div class="hidden grid-cols-6 gap-2 in-data-[qr=true]:grid" role="group" aria-label="Comensales"><button type="button" commandfor="table-gate" command="--guests" data-guests="1" aria-pressed="false" class="h-13 rounded-[14px] bg-white/10 font-heading text-2xl text-white ring-1 ring-white/30 aria-pressed:bg-accent-soft aria-pressed:text-on-surface aria-pressed:ring-transparent">1</button><button type="button" commandfor="table-gate" command="--guests" data-guests="2" aria-pressed="true" class="h-13 rounded-[14px] bg-white/10 font-heading text-2xl text-white ring-1 ring-white/30 aria-pressed:bg-accent-soft aria-pressed:text-on-surface aria-pressed:ring-transparent">2</button><button type="button" commandfor="table-gate" command="--guests" data-guests="3" aria-pressed="false" class="h-13 rounded-[14px] bg-white/10 font-heading text-2xl text-white ring-1 ring-white/30 aria-pressed:bg-accent-soft aria-pressed:text-on-surface aria-pressed:ring-transparent">3</button><button type="button" commandfor="table-gate" command="--guests" data-guests="4" aria-pressed="false" class="h-13 rounded-[14px] bg-white/10 font-heading text-2xl text-white ring-1 ring-white/30 aria-pressed:bg-accent-soft aria-pressed:text-on-surface aria-pressed:ring-transparent">4</button><button type="button" commandfor="table-gate" command="--guests" data-guests="5" aria-pressed="false" class="h-13 rounded-[14px] bg-white/10 font-heading text-2xl text-white ring-1 ring-white/30 aria-pressed:bg-accent-soft aria-pressed:text-on-surface aria-pressed:ring-transparent">5</button><button type="button" commandfor="table-gate" command="--guests" data-guests="6" aria-pressed="false" class="h-13 rounded-[14px] bg-white/10 font-heading text-2xl text-white ring-1 ring-white/30 aria-pressed:bg-accent-soft aria-pressed:text-on-surface aria-pressed:ring-transparent">6</button></div>
      <div class="grid grid-cols-2 gap-3 in-data-[qr=true]:grid-cols-1">
        <label class="flex flex-col gap-1.5 text-sm in-data-[qr=true]:hidden">
          <span class="text-white/80">Mesa</span>
          <select name="mesa" autocomplete="off" required disabled class="h-13 w-full appearance-auto rounded-input border border-white/30 bg-white/10 px-4 text-center font-heading text-base text-white focus-visible:outline-2 focus-visible:outline-white">
            <option value="">Cargando…</option>
          </select>
          <span class="text-xs text-white/70">Solo aparecen las mesas creadas por administración.</span>
        </label>
        <div class="flex flex-col gap-1.5 text-sm">
          <label for="gate-guests" class="text-white/80"><span class="in-data-[qr=true]:hidden">Comensales</span><span class="hidden in-data-[qr=true]:inline">¿Son más? Ajusta aquí</span></label>
          <div class="flex h-13 items-center justify-between rounded-input border border-white/30 bg-white/10">
            <button type="button" commandfor="table-gate" command="--less" class="inline-flex size-12 items-center justify-center text-2xl" aria-label="Quitar uno">−</button>
            <input id="gate-guests" name="comensales" type="number" min="1" max="20" value="2" inputmode="numeric" class="w-10 bg-transparent text-center font-heading text-2xl text-white [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
            <button type="button" commandfor="table-gate" command="--more" class="inline-flex size-12 items-center justify-center text-2xl" aria-label="Agregar uno">+</button>
          </div>
        </div>
      </div>
      <button type="submit" disabled class="h-14 rounded-button bg-accent-soft text-lg font-medium text-on-surface shadow-lg hover:bg-accent-soft disabled:cursor-not-allowed disabled:opacity-60 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"><span class="in-data-[qr=true]:hidden">Entrar</span><span class="hidden in-data-[qr=true]:inline">Entrar a la mesa</span></button>
      <p data-status role="status" class="min-h-5 text-center text-sm text-white/80 data-[error=true]:text-[#FFB4A8]"></p>
    </form>
    <nav class="flex flex-wrap items-center justify-center gap-x-1.5 gap-y-1 text-[0.6875rem] text-white/70 in-data-[qr=true]:hidden" aria-label="Acceso del personal">
      <span class="font-medium">Acceso del personal:</span>
      <a href="?view=meseros#meseros" class="rounded-full px-2 py-1.5 font-medium text-white/80 underline underline-offset-2 hover:text-white">Modo mesero</a>
      <span aria-hidden="true">·</span>
      <a href="?view=admin#admin" class="rounded-full px-2 py-1.5 font-medium text-white/80 underline underline-offset-2 hover:text-white">Modo administrador</a>
    </nav>
  </div>
</table-gate>
<div data-entry-notice hidden role="status" aria-live="polite" aria-atomic="true">
  <div>
    <p data-entry-title></p>
    <p data-entry-message></p>
  </div>
</div>
<script type="offline/module" data-asset="table-gate.js"></script><div class="relative hidden overflow-hidden bg-on-surface text-white in-data-[started=true]:block">
  <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-terraza-la-paz.jpg" loading="lazy" sizes="100vw" alt="" class="absolute inset-0 size-full object-cover opacity-40" width="600" height="600">
  <div class="relative mx-auto flex w-full max-w-page items-center justify-between gap-3 px-margin py-2.5">
    <div class="min-w-0">
      <p class="text-[0.6875rem] uppercase tracking-[0.18em] text-accent-soft">Bienvenidos</p>
      <p class="font-heading text-xl leading-tight">Mesa <span data-session-table></span></p>
    </div>
    <div class="flex shrink-0 items-center gap-3">
      <button type="button" commandfor="menu-tour" command="--start" class="text-xs font-semibold text-accent-soft underline underline-offset-4">¿Cómo funciona?</button>
      <button type="button" commandfor="table-gate" command="--change-table" class="h-8 shrink-0 rounded-full border border-white/40 px-3 text-xs font-semibold hover:bg-white/10">Cambiar mesa</button>
    </div>
  </div>
</div><script type="application/json" data-sample-dishes>[{"id":"s1","name":"Pulpo a la parrilla","desc":"Pulpo tierno al carbón con pimentón ahumado, papas confitadas y limón asado.","price":48000,"photo":"__IMG__mar-pulpo-parrilla.jpg","cats":"sug mar","options":false,"allergens":["moluscos"],"pairs":["s14","s13"]},{"id":"s2","name":"Pesca del día entera","desc":"Huachinango de la bahía a la parrilla con alcaparras, tomate cherry y hierbas.","price":52000,"photo":"__IMG__mar-pesca-del-dia.jpg","cats":"sug mar","options":false,"allergens":["pescado"],"pairs":["s13","s11"]},{"id":"s3","name":"Mezze mediterráneo","desc":"Hummus, baba ganoush, aceitunas marinadas y pan pita caliente.","price":26000,"photo":"__IMG__mar-mezze.jpg","cats":"entradas","options":false,"allergens":["gluten","sesamo"],"pairs":["s12","s11"]},{"id":"s4","name":"Ensalada griega","desc":"Tomate, pepino, aceitunas kalamata, cebolla morada y queso feta.","price":22000,"photo":"__IMG__mar-ensalada-griega.jpg","cats":"entradas","options":false,"allergens":["lacteos"],"pairs":["s13","s11"]},{"id":"s5","name":"Camarones al ajillo","desc":"En cazuela de barro con ajo, guindilla, aceite de oliva y pan rústico.","price":32000,"photo":"__IMG__mar-camarones-ajillo.jpg","cats":"entradas sug","options":false,"allergens":["crustaceos","gluten"],"pairs":["s13","s12"]},{"id":"s6","name":"Ceviche de la bahía","desc":"Pescado fresco, limón, cebolla morada, pepino y aguacate, con tostadas.","price":29000,"photo":"__IMG__mar-ceviche.jpg","cats":"ceviches","options":false,"allergens":["pescado"],"pairs":["s13","s11"]},{"id":"s7","name":"Crudo de callo de hacha","desc":"Callo de La Paz en láminas con aceite de oliva, limón y alcaparras.","price":34000,"photo":"__IMG__mar-crudo-callo.jpg","cats":"ceviches","options":false,"allergens":["moluscos"],"pairs":["s13","s12"]},{"id":"s8","name":"Paella marinera","desc":"Arroz al azafrán con camarón, almejas, mejillones y calamar. Para dos personas.","price":68000,"photo":"__IMG__mar-paella-marinera.jpg","cats":"mar","options":false,"allergens":["crustaceos","moluscos","pescado"],"pairs":["s13","s12"]},{"id":"s9","name":"Rib eye al carbón","desc":"400 g de rib eye con romero, sal en escamas y vegetales a la parrilla.","price":62000,"photo":"__IMG__mar-rib-eye.jpg","cats":"carnes","options":true,"allergens":[],"pairs":["s14","s11"]},{"id":"s10","name":"Chuletas de cordero","desc":"Cordero al romero con limón y papas rostizadas.","price":58000,"photo":"__IMG__mar-cordero.jpg","cats":"carnes","options":false,"allergens":["lacteos"],"pairs":["s14","s11"]},{"id":"s11","name":"Limonada de hierbabuena","desc":"Limón fresco, hierbabuena y un toque de miel.","price":7500,"photo":"__IMG__mar-limonada.jpg","cats":"bebidas","options":true,"allergens":[],"pairs":["s6","s3"]},{"id":"s12","name":"Spritz mediterráneo","desc":"Aperitivo de naranja, vino espumoso, soda y aceituna.","price":16000,"photo":"__IMG__mar-spritz.jpg","cats":"bebidas","options":false,"allergens":["sulfitos"],"pairs":["s3","s1"]},{"id":"s13","name":"Vino blanco de la casa","desc":"Valle de Guadalupe, fresco y mineral. Ideal con mariscos y ceviches.","price":14000,"photo":"__IMG__mar-vino-blanco.jpg","cats":"vinos","options":true,"allergens":["sulfitos"],"pairs":["s6","s8"]},{"id":"s14","name":"Vino tinto de la casa","desc":"Valle de Guadalupe, con cuerpo. Para carnes y pulpo a la parrilla.","price":15000,"photo":"__IMG__mar-vino-tinto.jpg","cats":"vinos","options":true,"allergens":["sulfitos"],"pairs":["s9","s1"]}]</script>

<section class="pt-4 pb-4 hidden w-full in-data-[started=true]:block md:pt-6" id="carta" aria-labelledby="home-menu-heading">
  <menu-tabs id="menu-tabs-root" class="mx-auto block w-full max-w-page">
    <div class="flex flex-col gap-1.5 px-margin md:items-center md:text-center">
      <h2 class="font-heading text-6xl text-pretty font-heading text-[1.625rem] font-bold leading-none tracking-[-0.01em] text-on-surface md:text-4xl" id="home-menu-heading">La carta</h2>



      <p class="font-body text-sm text-pretty text-sm leading-relaxed text-on-surface/65 text-pretty">Toca un plato para ver fotos, aderezos y agregarlo a tu pedido.</p>



    </div><div class="sticky top-0 z-30 mt-3 bg-surface/95 backdrop-blur-md">
        <div role="tablist" aria-label="Categorías de la carta" class="flex gap-1.5 overflow-x-auto px-margin py-2 [scrollbar-width:none] md:justify-center"><button type="button" role="tab" id="tab-sug" data-panel="panel-sug" commandfor="menu-tabs-root" command="--show" aria-controls="panel-sug" aria-selected="true" tabindex="0" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium whitespace-nowrap text-on-surface/75 ring-1 ring-on-surface/12 motion-safe:transition-colors hover:text-on-surface hover:ring-on-surface/30 aria-selected:bg-on-surface aria-selected:font-semibold aria-selected:text-white aria-selected:ring-transparent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">Recomendados</button><button type="button" role="tab" id="tab-entradas" data-panel="panel-entradas" commandfor="menu-tabs-root" command="--show" aria-controls="panel-entradas" aria-selected="false" tabindex="-1" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium whitespace-nowrap text-on-surface/75 ring-1 ring-on-surface/12 motion-safe:transition-colors hover:text-on-surface hover:ring-on-surface/30 aria-selected:bg-on-surface aria-selected:font-semibold aria-selected:text-white aria-selected:ring-transparent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">Entradas</button><button type="button" role="tab" id="tab-ceviches" data-panel="panel-ceviches" commandfor="menu-tabs-root" command="--show" aria-controls="panel-ceviches" aria-selected="false" tabindex="-1" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium whitespace-nowrap text-on-surface/75 ring-1 ring-on-surface/12 motion-safe:transition-colors hover:text-on-surface hover:ring-on-surface/30 aria-selected:bg-on-surface aria-selected:font-semibold aria-selected:text-white aria-selected:ring-transparent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">Ceviches y crudos</button><button type="button" role="tab" id="tab-mar" data-panel="panel-mar" commandfor="menu-tabs-root" command="--show" aria-controls="panel-mar" aria-selected="false" tabindex="-1" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium whitespace-nowrap text-on-surface/75 ring-1 ring-on-surface/12 motion-safe:transition-colors hover:text-on-surface hover:ring-on-surface/30 aria-selected:bg-on-surface aria-selected:font-semibold aria-selected:text-white aria-selected:ring-transparent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">Del mar</button><button type="button" role="tab" id="tab-carnes" data-panel="panel-carnes" commandfor="menu-tabs-root" command="--show" aria-controls="panel-carnes" aria-selected="false" tabindex="-1" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium whitespace-nowrap text-on-surface/75 ring-1 ring-on-surface/12 motion-safe:transition-colors hover:text-on-surface hover:ring-on-surface/30 aria-selected:bg-on-surface aria-selected:font-semibold aria-selected:text-white aria-selected:ring-transparent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">Carnes</button><button type="button" role="tab" id="tab-bebidas" data-panel="panel-bebidas" commandfor="menu-tabs-root" command="--show" aria-controls="panel-bebidas" aria-selected="false" tabindex="-1" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium whitespace-nowrap text-on-surface/75 ring-1 ring-on-surface/12 motion-safe:transition-colors hover:text-on-surface hover:ring-on-surface/30 aria-selected:bg-on-surface aria-selected:font-semibold aria-selected:text-white aria-selected:ring-transparent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">Bebidas</button><button type="button" role="tab" id="tab-vinos" data-panel="panel-vinos" commandfor="menu-tabs-root" command="--show" aria-controls="panel-vinos" aria-selected="false" tabindex="-1" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium whitespace-nowrap text-on-surface/75 ring-1 ring-on-surface/12 motion-safe:transition-colors hover:text-on-surface hover:ring-on-surface/30 aria-selected:bg-on-surface aria-selected:font-semibold aria-selected:text-white aria-selected:ring-transparent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">Vinos</button></div>
      </div><div role="tabpanel" id="panel-sug" aria-labelledby="tab-sug" class="mx-auto max-w-5xl px-margin pt-1" >
          <ul role="list" class="grid grid-cols-1 divide-y divide-on-surface/8 md:grid-cols-2 md:gap-x-12 md:divide-y-0"><li data-dish="s1">
                <button type="button" commandfor="dish-s1" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive">★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Pulpo a la parrilla</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">Pulpo tierno al carbón con pimentón ahumado, papas confitadas y limón asado.</span>
                    <span data-allergen-icons class="contents"><span class="mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none" title="Moluscos">
      <span class="sr-only">Alérgenos: Moluscos</span><span aria-hidden="true">🐙</span></span></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span data-dish-price>$480</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-pulpo-parrilla.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li><li data-dish="s2">
                <button type="button" commandfor="dish-s2" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive">★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Pesca del día entera</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">Huachinango de la bahía a la parrilla con alcaparras, tomate cherry y hierbas.</span>
                    <span data-allergen-icons class="contents"><span class="mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none" title="Pescado">
      <span class="sr-only">Alérgenos: Pescado</span><span aria-hidden="true">🐟</span></span></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span data-dish-price>$520</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-pesca-del-dia.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li><li data-dish="s5">
                <button type="button" commandfor="dish-s5" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive">★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Camarones al ajillo</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">En cazuela de barro con ajo, guindilla, aceite de oliva y pan rústico.</span>
                    <span data-allergen-icons class="contents"><span class="mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none" title="Crustáceos, Gluten">
      <span class="sr-only">Alérgenos: Crustáceos, Gluten</span><span aria-hidden="true">🦐</span><span aria-hidden="true">🌾</span></span></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span data-dish-price>$320</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-camarones-ajillo.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li></ul>
        </div><div role="tabpanel" id="panel-entradas" aria-labelledby="tab-entradas" class="mx-auto max-w-5xl px-margin pt-1" hidden>
          <ul role="list" class="grid grid-cols-1 divide-y divide-on-surface/8 md:grid-cols-2 md:gap-x-12 md:divide-y-0"><li data-dish="s3">
                <button type="button" commandfor="dish-s3" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive" hidden>★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Mezze mediterráneo</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">Hummus, baba ganoush, aceitunas marinadas y pan pita caliente.</span>
                    <span data-allergen-icons class="contents"><span class="mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none" title="Gluten, Sésamo">
      <span class="sr-only">Alérgenos: Gluten, Sésamo</span><span aria-hidden="true">🌾</span><span aria-hidden="true">⚪</span></span></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span data-dish-price>$260</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-mezze.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li><li data-dish="s4">
                <button type="button" commandfor="dish-s4" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive" hidden>★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Ensalada griega</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">Tomate, pepino, aceitunas kalamata, cebolla morada y queso feta.</span>
                    <span data-allergen-icons class="contents"><span class="mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none" title="Lácteos">
      <span class="sr-only">Alérgenos: Lácteos</span><span aria-hidden="true">🥛</span></span></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span data-dish-price>$220</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-ensalada-griega.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li><li data-dish="s5">
                <button type="button" commandfor="dish-s5" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive">★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Camarones al ajillo</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">En cazuela de barro con ajo, guindilla, aceite de oliva y pan rústico.</span>
                    <span data-allergen-icons class="contents"><span class="mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none" title="Crustáceos, Gluten">
      <span class="sr-only">Alérgenos: Crustáceos, Gluten</span><span aria-hidden="true">🦐</span><span aria-hidden="true">🌾</span></span></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span data-dish-price>$320</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-camarones-ajillo.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li></ul>
        </div><div role="tabpanel" id="panel-ceviches" aria-labelledby="tab-ceviches" class="mx-auto max-w-5xl px-margin pt-1" hidden>
          <ul role="list" class="grid grid-cols-1 divide-y divide-on-surface/8 md:grid-cols-2 md:gap-x-12 md:divide-y-0"><li data-dish="s6">
                <button type="button" commandfor="dish-s6" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive" hidden>★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Ceviche de la bahía</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">Pescado fresco, limón, cebolla morada, pepino y aguacate, con tostadas.</span>
                    <span data-allergen-icons class="contents"><span class="mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none" title="Pescado">
      <span class="sr-only">Alérgenos: Pescado</span><span aria-hidden="true">🐟</span></span></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span data-dish-price>$290</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-ceviche.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li><li data-dish="s7">
                <button type="button" commandfor="dish-s7" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive" hidden>★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Crudo de callo de hacha</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">Callo de La Paz en láminas con aceite de oliva, limón y alcaparras.</span>
                    <span data-allergen-icons class="contents"><span class="mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none" title="Moluscos">
      <span class="sr-only">Alérgenos: Moluscos</span><span aria-hidden="true">🐙</span></span></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span data-dish-price>$340</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-crudo-callo.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li></ul>
        </div><div role="tabpanel" id="panel-mar" aria-labelledby="tab-mar" class="mx-auto max-w-5xl px-margin pt-1" hidden>
          <ul role="list" class="grid grid-cols-1 divide-y divide-on-surface/8 md:grid-cols-2 md:gap-x-12 md:divide-y-0"><li data-dish="s1">
                <button type="button" commandfor="dish-s1" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive">★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Pulpo a la parrilla</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">Pulpo tierno al carbón con pimentón ahumado, papas confitadas y limón asado.</span>
                    <span data-allergen-icons class="contents"><span class="mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none" title="Moluscos">
      <span class="sr-only">Alérgenos: Moluscos</span><span aria-hidden="true">🐙</span></span></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span data-dish-price>$480</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-pulpo-parrilla.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li><li data-dish="s2">
                <button type="button" commandfor="dish-s2" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive">★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Pesca del día entera</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">Huachinango de la bahía a la parrilla con alcaparras, tomate cherry y hierbas.</span>
                    <span data-allergen-icons class="contents"><span class="mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none" title="Pescado">
      <span class="sr-only">Alérgenos: Pescado</span><span aria-hidden="true">🐟</span></span></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span data-dish-price>$520</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-pesca-del-dia.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li><li data-dish="s8">
                <button type="button" commandfor="dish-s8" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive" hidden>★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Paella marinera</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">Arroz al azafrán con camarón, almejas, mejillones y calamar. Para dos personas.</span>
                    <span data-allergen-icons class="contents"><span class="mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none" title="Crustáceos, Moluscos, Pescado">
      <span class="sr-only">Alérgenos: Crustáceos, Moluscos, Pescado</span><span aria-hidden="true">🦐</span><span aria-hidden="true">🐙</span><span aria-hidden="true">🐟</span></span></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span data-dish-price>$680</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-paella-marinera.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li></ul>
        </div><div role="tabpanel" id="panel-carnes" aria-labelledby="tab-carnes" class="mx-auto max-w-5xl px-margin pt-1" hidden>
          <ul role="list" class="grid grid-cols-1 divide-y divide-on-surface/8 md:grid-cols-2 md:gap-x-12 md:divide-y-0"><li data-dish="s9">
                <button type="button" commandfor="dish-s9" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive" hidden>★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Rib eye al carbón</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">400 g de rib eye con romero, sal en escamas y vegetales a la parrilla.</span>
                    <span data-allergen-icons class="contents"></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span class="text-xs font-normal text-on-surface/60">desde</span> <span data-dish-price>$620</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-rib-eye.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li><li data-dish="s10">
                <button type="button" commandfor="dish-s10" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive" hidden>★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Chuletas de cordero</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">Cordero al romero con limón y papas rostizadas.</span>
                    <span data-allergen-icons class="contents"><span class="mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none" title="Lácteos">
      <span class="sr-only">Alérgenos: Lácteos</span><span aria-hidden="true">🥛</span></span></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span data-dish-price>$580</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-cordero.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li></ul>
        </div><div role="tabpanel" id="panel-bebidas" aria-labelledby="tab-bebidas" class="mx-auto max-w-5xl px-margin pt-1" hidden>
          <ul role="list" class="grid grid-cols-1 divide-y divide-on-surface/8 md:grid-cols-2 md:gap-x-12 md:divide-y-0"><li data-dish="s11">
                <button type="button" commandfor="dish-s11" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive" hidden>★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Limonada de hierbabuena</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">Limón fresco, hierbabuena y un toque de miel.</span>
                    <span data-allergen-icons class="contents"></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span class="text-xs font-normal text-on-surface/60">desde</span> <span data-dish-price>$75</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-limonada.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li><li data-dish="s12">
                <button type="button" commandfor="dish-s12" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive" hidden>★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Spritz mediterráneo</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">Aperitivo de naranja, vino espumoso, soda y aceituna.</span>
                    <span data-allergen-icons class="contents"><span class="mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none" title="Sulfitos">
      <span class="sr-only">Alérgenos: Sulfitos</span><span aria-hidden="true">🍷</span></span></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span data-dish-price>$160</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-spritz.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li></ul>
        </div><div role="tabpanel" id="panel-vinos" aria-labelledby="tab-vinos" class="mx-auto max-w-5xl px-margin pt-1" hidden>
          <ul role="list" class="grid grid-cols-1 divide-y divide-on-surface/8 md:grid-cols-2 md:gap-x-12 md:divide-y-0"><li data-dish="s13">
                <button type="button" commandfor="dish-s13" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive" hidden>★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Vino blanco de la casa</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">Valle de Guadalupe, fresco y mineral. Ideal con mariscos y ceviches.</span>
                    <span data-allergen-icons class="contents"><span class="mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none" title="Sulfitos">
      <span class="sr-only">Alérgenos: Sulfitos</span><span aria-hidden="true">🍷</span></span></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span class="text-xs font-normal text-on-surface/60">desde</span> <span data-dish-price>$140</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-vino-blanco.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li><li data-dish="s14">
                <button type="button" commandfor="dish-s14" command="show-modal" class="group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8">
                  <span class="flex min-w-0 flex-1 flex-col gap-0.5">
                    <span data-dish-rec class="text-[0.6875rem] font-semibold text-interactive" hidden>★ Recomendado</span>
                    <span data-dish-name class="text-[0.9375rem] font-semibold leading-snug text-on-surface">Vino tinto de la casa</span>
                    <span data-dish-desc class="line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65">Valle de Guadalupe, con cuerpo. Para carnes y pulpo a la parrilla.</span>
                    <span data-allergen-icons class="contents"><span class="mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none" title="Sulfitos">
      <span class="sr-only">Alérgenos: Sulfitos</span><span aria-hidden="true">🍷</span></span></span>
                    <span class="mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface"><span class="text-xs font-normal text-on-surface/60">desde</span> <span data-dish-price>$150</span></span>
                  </span>
                  <span class="relative size-[4.75rem] shrink-0 md:size-24">
                    <span class="block size-full overflow-hidden rounded-[14px] bg-surface-secondary">
                      <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-vino-tinto.jpg" loading="lazy" alt="" sizes="(min-width: 768px) 96px, 76px" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover:scale-105" width="600" height="600">
                    </span>
                    <span class="absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white" aria-hidden="true"><span class="inline-flex size-3.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </span>
                </button>
              </li></ul>
        </div><s-dialog>
  <dialog
    id="dish-s1"
    aria-labelledby="dish-s1-title"
    class="m-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:h-[min(620px,86svh)] md:max-h-[86svh] md:max-w-4xl md:rounded-[28px]"
  >
    <dish-sheet
      id="dish-s1-sheet"
      class="grid max-h-[92svh] grid-rows-[auto_minmax(0,1fr)] md:h-full md:max-h-none md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-rows-1"
      data-key="dish-s1"
      data-title="Pulpo a la parrilla"
      data-thumb="__IMG__mar-pulpo-parrilla.jpg"
      data-price="48000"
      data-money-format="${{amount_with_comma_separator}}"
    >
      <div class="relative min-w-0 overflow-hidden bg-on-surface md:h-full">
        <div class="flex w-full min-w-0 snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [scrollbar-width:none] md:h-full" data-gallery><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-pulpo-parrilla.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-terraza-la-paz.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div></div><div class="pointer-events-none absolute inset-x-0 bottom-3 flex justify-center gap-1.5" aria-hidden="true" data-dots><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" data-active="true"></span><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" ></span></div>
          <span class="absolute start-4 top-4 rounded-full bg-black/45 px-2.5 py-1 text-xs text-white backdrop-blur"><span data-photo-index>1</span>/2 fotos</span>
          <button type="button" commandfor="dish-s1-sheet" command="--prev" class="absolute start-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto anterior"><span aria-hidden="true" class="-mt-0.5">‹</span></button>
          <button type="button" commandfor="dish-s1-sheet" command="--next" class="absolute end-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto siguiente"><span aria-hidden="true" class="-mt-0.5">›</span></button><button
          type="button"
          commandfor="dish-s1"
          command="close"
          class="absolute end-3 top-3 inline-flex size-11 items-center justify-center rounded-full bg-white/95 text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
          aria-label="Cerrar"
        ><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex min-h-0 flex-col md:h-full">
        <div class="flex flex-1 flex-col overflow-y-auto overscroll-contain px-5 pt-5 [scrollbar-gutter:stable] md:ps-8 md:pe-6 md:pt-8">
          <p class="mb-3 hidden items-center gap-2 rounded-[14px] bg-[#2E7D4F]/10 px-3 py-2.5 text-sm font-semibold text-[#1F5C39] ring-1 ring-[#2E7D4F]/20 in-data-[mode=edit]:flex"><span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#2E7D4F] text-xs text-white" aria-hidden="true">✎</span>Editando el plato de tu pedido</p>
          <div class="flex items-start justify-between gap-4">
            <h2 id="dish-s1-title" class="font-heading text-[1.75rem] leading-tight text-balance md:text-4xl">Pulpo a la parrilla</h2>
            <p class="shrink-0 pt-1 text-xl font-medium text-accent" data-unit-price>$480</p>
          </div><div data-sheet-desc class="richtext mt-3 text-[0.95rem] text-pretty text-on-surface-secondary"><p>Pulpo tierno al carbón con pimentón ahumado, papas confitadas y limón asado.</p></div><div data-allergen-slot><section class="mt-4 rounded-[16px] bg-surface-secondary/60 p-3" aria-label="Alérgenos">
      <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Alérgenos</p>
      <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">🐙</span>Moluscos</li></ul>
      <p class="mt-2 text-xs text-on-surface/65">Si tienes alguna alergia, avísale a tu mesero antes de pedir.</p>
    </section></div><div data-pairs-slot><section class="mt-4">
              <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Combina con</p>
              <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li><button type="button" commandfor="dish-s14" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Vino tinto de la casa <span class="text-on-surface/60 tabular-nums">$150</span></button></li><li><button type="button" commandfor="dish-s13" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Vino blanco de la casa <span class="text-on-surface/60 tabular-nums">$140</span></button></li></ul>
            </section></div><fieldset class="mt-6">
              <legend class="mb-2.5 text-xs font-medium uppercase tracking-[0.18em]">Elige una opción</legend>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="radio" name="dish-s1-option" value="true" data-option-price="0" class="peer sr-only" checked>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">true <span class="opacity-75">$0,00</span></span>
                  </label></div>
            </fieldset><fieldset class="mt-6">
              <legend class="mb-1 text-xs font-medium uppercase tracking-[0.18em]">Aderezos</legend>
              <p class="mb-2.5 text-sm text-on-surface-secondary">Elige los que quieras, sin costo extra.</p>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="checkbox" value="Alioli de ajo" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Alioli de ajo</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Chimichurri" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Chimichurri</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Limón asado" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Limón asado</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Aceite de chile de árbol" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Aceite de chile de árbol</span>
                  </label></div>
            </fieldset><div class="sticky bottom-0 -mx-5 mt-6 flex items-center gap-3 border-t border-on-surface/10 bg-surface px-5 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-[0_-10px_24px_-18px_rgba(22,52,61,0.35)] md:-ms-8 md:-me-6 md:mt-auto md:ps-8 md:pe-6 md:pt-4 md:pb-7">
            <div class="flex h-14 shrink-0 items-center rounded-full bg-on-surface/[0.06]">
              <button type="button" commandfor="dish-s1-sheet" command="--decrease" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Quitar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14"/>
</svg>
</span></button>
              <input type="number" value="1" min="1" max="20" inputmode="numeric" data-quantity aria-label="Cantidad" class="w-8 bg-transparent text-center text-lg font-bold tabular-nums text-on-surface [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
              <button type="button" commandfor="dish-s1-sheet" command="--increase" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Agregar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></button>
            </div><button type="button" commandfor="dish-s1-sheet" command="--add" class="inline-flex h-14 min-w-0 flex-1 items-center justify-between gap-2 rounded-full bg-on-surface ps-5 pe-2 text-white shadow-[0_6px_18px_rgba(22,52,61,0.25)] hover:bg-on-surface/90 active:scale-[0.98] motion-safe:transition in-data-[mode=edit]:bg-[#2E7D4F] in-data-[mode=edit]:hover:bg-[#256A42]">
                <span class="truncate text-base font-bold">
                  <span class="in-data-[mode=edit]:hidden">Agregar a mi pedido</span>
                  <span class="hidden in-data-[mode=edit]:inline">Guardar cambios</span>
                </span>
                <span class="shrink-0 rounded-full bg-white/15 px-3 py-1.5 text-base font-bold tabular-nums" data-total-price>$480</span>
              </button></div>
        </div>
      </div>
    </dish-sheet>
  </dialog>
</s-dialog>
<s-dialog>
  <dialog
    id="dish-s2"
    aria-labelledby="dish-s2-title"
    class="m-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:h-[min(620px,86svh)] md:max-h-[86svh] md:max-w-4xl md:rounded-[28px]"
  >
    <dish-sheet
      id="dish-s2-sheet"
      class="grid max-h-[92svh] grid-rows-[auto_minmax(0,1fr)] md:h-full md:max-h-none md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-rows-1"
      data-key="dish-s2"
      data-title="Pesca del día entera"
      data-thumb="__IMG__mar-pesca-del-dia.jpg"
      data-price="52000"
      data-money-format="${{amount_with_comma_separator}}"
    >
      <div class="relative min-w-0 overflow-hidden bg-on-surface md:h-full">
        <div class="flex w-full min-w-0 snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [scrollbar-width:none] md:h-full" data-gallery><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-pesca-del-dia.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-terraza-la-paz.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div></div><div class="pointer-events-none absolute inset-x-0 bottom-3 flex justify-center gap-1.5" aria-hidden="true" data-dots><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" data-active="true"></span><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" ></span></div>
          <span class="absolute start-4 top-4 rounded-full bg-black/45 px-2.5 py-1 text-xs text-white backdrop-blur"><span data-photo-index>1</span>/2 fotos</span>
          <button type="button" commandfor="dish-s2-sheet" command="--prev" class="absolute start-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto anterior"><span aria-hidden="true" class="-mt-0.5">‹</span></button>
          <button type="button" commandfor="dish-s2-sheet" command="--next" class="absolute end-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto siguiente"><span aria-hidden="true" class="-mt-0.5">›</span></button><button
          type="button"
          commandfor="dish-s2"
          command="close"
          class="absolute end-3 top-3 inline-flex size-11 items-center justify-center rounded-full bg-white/95 text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
          aria-label="Cerrar"
        ><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex min-h-0 flex-col md:h-full">
        <div class="flex flex-1 flex-col overflow-y-auto overscroll-contain px-5 pt-5 [scrollbar-gutter:stable] md:ps-8 md:pe-6 md:pt-8">
          <p class="mb-3 hidden items-center gap-2 rounded-[14px] bg-[#2E7D4F]/10 px-3 py-2.5 text-sm font-semibold text-[#1F5C39] ring-1 ring-[#2E7D4F]/20 in-data-[mode=edit]:flex"><span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#2E7D4F] text-xs text-white" aria-hidden="true">✎</span>Editando el plato de tu pedido</p>
          <div class="flex items-start justify-between gap-4">
            <h2 id="dish-s2-title" class="font-heading text-[1.75rem] leading-tight text-balance md:text-4xl">Pesca del día entera</h2>
            <p class="shrink-0 pt-1 text-xl font-medium text-accent" data-unit-price>$520</p>
          </div><div data-sheet-desc class="richtext mt-3 text-[0.95rem] text-pretty text-on-surface-secondary"><p>Huachinango de la bahía a la parrilla con alcaparras, tomate cherry y hierbas.</p></div><div data-allergen-slot><section class="mt-4 rounded-[16px] bg-surface-secondary/60 p-3" aria-label="Alérgenos">
      <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Alérgenos</p>
      <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">🐟</span>Pescado</li></ul>
      <p class="mt-2 text-xs text-on-surface/65">Si tienes alguna alergia, avísale a tu mesero antes de pedir.</p>
    </section></div><div data-pairs-slot><section class="mt-4">
              <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Combina con</p>
              <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li><button type="button" commandfor="dish-s13" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Vino blanco de la casa <span class="text-on-surface/60 tabular-nums">$140</span></button></li><li><button type="button" commandfor="dish-s11" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Limonada de hierbabuena <span class="text-on-surface/60 tabular-nums">$75</span></button></li></ul>
            </section></div><fieldset class="mt-6">
              <legend class="mb-2.5 text-xs font-medium uppercase tracking-[0.18em]">Elige una opción</legend>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="radio" name="dish-s2-option" value="true" data-option-price="0" class="peer sr-only" checked>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">true <span class="opacity-75">$0,00</span></span>
                  </label></div>
            </fieldset><fieldset class="mt-6">
              <legend class="mb-1 text-xs font-medium uppercase tracking-[0.18em]">Aderezos</legend>
              <p class="mb-2.5 text-sm text-on-surface-secondary">Elige los que quieras, sin costo extra.</p>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="checkbox" value="Salsa verde" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Salsa verde</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Mantequilla de limón" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Mantequilla de limón</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Alcaparras fritas" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Alcaparras fritas</span>
                  </label></div>
            </fieldset><div class="sticky bottom-0 -mx-5 mt-6 flex items-center gap-3 border-t border-on-surface/10 bg-surface px-5 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-[0_-10px_24px_-18px_rgba(22,52,61,0.35)] md:-ms-8 md:-me-6 md:mt-auto md:ps-8 md:pe-6 md:pt-4 md:pb-7">
            <div class="flex h-14 shrink-0 items-center rounded-full bg-on-surface/[0.06]">
              <button type="button" commandfor="dish-s2-sheet" command="--decrease" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Quitar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14"/>
</svg>
</span></button>
              <input type="number" value="1" min="1" max="20" inputmode="numeric" data-quantity aria-label="Cantidad" class="w-8 bg-transparent text-center text-lg font-bold tabular-nums text-on-surface [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
              <button type="button" commandfor="dish-s2-sheet" command="--increase" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Agregar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></button>
            </div><button type="button" commandfor="dish-s2-sheet" command="--add" class="inline-flex h-14 min-w-0 flex-1 items-center justify-between gap-2 rounded-full bg-on-surface ps-5 pe-2 text-white shadow-[0_6px_18px_rgba(22,52,61,0.25)] hover:bg-on-surface/90 active:scale-[0.98] motion-safe:transition in-data-[mode=edit]:bg-[#2E7D4F] in-data-[mode=edit]:hover:bg-[#256A42]">
                <span class="truncate text-base font-bold">
                  <span class="in-data-[mode=edit]:hidden">Agregar a mi pedido</span>
                  <span class="hidden in-data-[mode=edit]:inline">Guardar cambios</span>
                </span>
                <span class="shrink-0 rounded-full bg-white/15 px-3 py-1.5 text-base font-bold tabular-nums" data-total-price>$520</span>
              </button></div>
        </div>
      </div>
    </dish-sheet>
  </dialog>
</s-dialog>
<s-dialog>
  <dialog
    id="dish-s3"
    aria-labelledby="dish-s3-title"
    class="m-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:h-[min(620px,86svh)] md:max-h-[86svh] md:max-w-4xl md:rounded-[28px]"
  >
    <dish-sheet
      id="dish-s3-sheet"
      class="grid max-h-[92svh] grid-rows-[auto_minmax(0,1fr)] md:h-full md:max-h-none md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-rows-1"
      data-key="dish-s3"
      data-title="Mezze mediterráneo"
      data-thumb="__IMG__mar-mezze.jpg"
      data-price="26000"
      data-money-format="${{amount_with_comma_separator}}"
    >
      <div class="relative min-w-0 overflow-hidden bg-on-surface md:h-full">
        <div class="flex w-full min-w-0 snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [scrollbar-width:none] md:h-full" data-gallery><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-mezze.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-ensalada-griega.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div></div><div class="pointer-events-none absolute inset-x-0 bottom-3 flex justify-center gap-1.5" aria-hidden="true" data-dots><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" data-active="true"></span><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" ></span></div>
          <span class="absolute start-4 top-4 rounded-full bg-black/45 px-2.5 py-1 text-xs text-white backdrop-blur"><span data-photo-index>1</span>/2 fotos</span>
          <button type="button" commandfor="dish-s3-sheet" command="--prev" class="absolute start-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto anterior"><span aria-hidden="true" class="-mt-0.5">‹</span></button>
          <button type="button" commandfor="dish-s3-sheet" command="--next" class="absolute end-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto siguiente"><span aria-hidden="true" class="-mt-0.5">›</span></button><button
          type="button"
          commandfor="dish-s3"
          command="close"
          class="absolute end-3 top-3 inline-flex size-11 items-center justify-center rounded-full bg-white/95 text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
          aria-label="Cerrar"
        ><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex min-h-0 flex-col md:h-full">
        <div class="flex flex-1 flex-col overflow-y-auto overscroll-contain px-5 pt-5 [scrollbar-gutter:stable] md:ps-8 md:pe-6 md:pt-8">
          <p class="mb-3 hidden items-center gap-2 rounded-[14px] bg-[#2E7D4F]/10 px-3 py-2.5 text-sm font-semibold text-[#1F5C39] ring-1 ring-[#2E7D4F]/20 in-data-[mode=edit]:flex"><span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#2E7D4F] text-xs text-white" aria-hidden="true">✎</span>Editando el plato de tu pedido</p>
          <div class="flex items-start justify-between gap-4">
            <h2 id="dish-s3-title" class="font-heading text-[1.75rem] leading-tight text-balance md:text-4xl">Mezze mediterráneo</h2>
            <p class="shrink-0 pt-1 text-xl font-medium text-accent" data-unit-price>$260</p>
          </div><div data-sheet-desc class="richtext mt-3 text-[0.95rem] text-pretty text-on-surface-secondary"><p>Hummus, baba ganoush, aceitunas marinadas y pan pita caliente.</p></div><div data-allergen-slot><section class="mt-4 rounded-[16px] bg-surface-secondary/60 p-3" aria-label="Alérgenos">
      <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Alérgenos</p>
      <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">🌾</span>Gluten</li><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">⚪</span>Sésamo</li></ul>
      <p class="mt-2 text-xs text-on-surface/65">Si tienes alguna alergia, avísale a tu mesero antes de pedir.</p>
    </section></div><div data-pairs-slot><section class="mt-4">
              <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Combina con</p>
              <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li><button type="button" commandfor="dish-s12" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Spritz mediterráneo <span class="text-on-surface/60 tabular-nums">$160</span></button></li><li><button type="button" commandfor="dish-s11" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Limonada de hierbabuena <span class="text-on-surface/60 tabular-nums">$75</span></button></li></ul>
            </section></div><fieldset class="mt-6">
              <legend class="mb-2.5 text-xs font-medium uppercase tracking-[0.18em]">Elige una opción</legend>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="radio" name="dish-s3-option" value="true" data-option-price="0" class="peer sr-only" checked>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">true <span class="opacity-75">$0,00</span></span>
                  </label></div>
            </fieldset><fieldset class="mt-6">
              <legend class="mb-1 text-xs font-medium uppercase tracking-[0.18em]">Aderezos</legend>
              <p class="mb-2.5 text-sm text-on-surface-secondary">Elige los que quieras, sin costo extra.</p>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="checkbox" value="Pan pita extra" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Pan pita extra</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Aceite de oliva extra" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Aceite de oliva extra</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Zaatar" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Zaatar</span>
                  </label></div>
            </fieldset><div class="sticky bottom-0 -mx-5 mt-6 flex items-center gap-3 border-t border-on-surface/10 bg-surface px-5 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-[0_-10px_24px_-18px_rgba(22,52,61,0.35)] md:-ms-8 md:-me-6 md:mt-auto md:ps-8 md:pe-6 md:pt-4 md:pb-7">
            <div class="flex h-14 shrink-0 items-center rounded-full bg-on-surface/[0.06]">
              <button type="button" commandfor="dish-s3-sheet" command="--decrease" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Quitar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14"/>
</svg>
</span></button>
              <input type="number" value="1" min="1" max="20" inputmode="numeric" data-quantity aria-label="Cantidad" class="w-8 bg-transparent text-center text-lg font-bold tabular-nums text-on-surface [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
              <button type="button" commandfor="dish-s3-sheet" command="--increase" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Agregar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></button>
            </div><button type="button" commandfor="dish-s3-sheet" command="--add" class="inline-flex h-14 min-w-0 flex-1 items-center justify-between gap-2 rounded-full bg-on-surface ps-5 pe-2 text-white shadow-[0_6px_18px_rgba(22,52,61,0.25)] hover:bg-on-surface/90 active:scale-[0.98] motion-safe:transition in-data-[mode=edit]:bg-[#2E7D4F] in-data-[mode=edit]:hover:bg-[#256A42]">
                <span class="truncate text-base font-bold">
                  <span class="in-data-[mode=edit]:hidden">Agregar a mi pedido</span>
                  <span class="hidden in-data-[mode=edit]:inline">Guardar cambios</span>
                </span>
                <span class="shrink-0 rounded-full bg-white/15 px-3 py-1.5 text-base font-bold tabular-nums" data-total-price>$260</span>
              </button></div>
        </div>
      </div>
    </dish-sheet>
  </dialog>
</s-dialog>
<s-dialog>
  <dialog
    id="dish-s4"
    aria-labelledby="dish-s4-title"
    class="m-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:h-[min(620px,86svh)] md:max-h-[86svh] md:max-w-4xl md:rounded-[28px]"
  >
    <dish-sheet
      id="dish-s4-sheet"
      class="grid max-h-[92svh] grid-rows-[auto_minmax(0,1fr)] md:h-full md:max-h-none md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-rows-1"
      data-key="dish-s4"
      data-title="Ensalada griega"
      data-thumb="__IMG__mar-ensalada-griega.jpg"
      data-price="22000"
      data-money-format="${{amount_with_comma_separator}}"
    >
      <div class="relative min-w-0 overflow-hidden bg-on-surface md:h-full">
        <div class="flex w-full min-w-0 snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [scrollbar-width:none] md:h-full" data-gallery><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-ensalada-griega.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-mezze.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div></div><div class="pointer-events-none absolute inset-x-0 bottom-3 flex justify-center gap-1.5" aria-hidden="true" data-dots><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" data-active="true"></span><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" ></span></div>
          <span class="absolute start-4 top-4 rounded-full bg-black/45 px-2.5 py-1 text-xs text-white backdrop-blur"><span data-photo-index>1</span>/2 fotos</span>
          <button type="button" commandfor="dish-s4-sheet" command="--prev" class="absolute start-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto anterior"><span aria-hidden="true" class="-mt-0.5">‹</span></button>
          <button type="button" commandfor="dish-s4-sheet" command="--next" class="absolute end-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto siguiente"><span aria-hidden="true" class="-mt-0.5">›</span></button><button
          type="button"
          commandfor="dish-s4"
          command="close"
          class="absolute end-3 top-3 inline-flex size-11 items-center justify-center rounded-full bg-white/95 text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
          aria-label="Cerrar"
        ><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex min-h-0 flex-col md:h-full">
        <div class="flex flex-1 flex-col overflow-y-auto overscroll-contain px-5 pt-5 [scrollbar-gutter:stable] md:ps-8 md:pe-6 md:pt-8">
          <p class="mb-3 hidden items-center gap-2 rounded-[14px] bg-[#2E7D4F]/10 px-3 py-2.5 text-sm font-semibold text-[#1F5C39] ring-1 ring-[#2E7D4F]/20 in-data-[mode=edit]:flex"><span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#2E7D4F] text-xs text-white" aria-hidden="true">✎</span>Editando el plato de tu pedido</p>
          <div class="flex items-start justify-between gap-4">
            <h2 id="dish-s4-title" class="font-heading text-[1.75rem] leading-tight text-balance md:text-4xl">Ensalada griega</h2>
            <p class="shrink-0 pt-1 text-xl font-medium text-accent" data-unit-price>$220</p>
          </div><div data-sheet-desc class="richtext mt-3 text-[0.95rem] text-pretty text-on-surface-secondary"><p>Tomate, pepino, aceitunas kalamata, cebolla morada y queso feta.</p></div><div data-allergen-slot><section class="mt-4 rounded-[16px] bg-surface-secondary/60 p-3" aria-label="Alérgenos">
      <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Alérgenos</p>
      <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">🥛</span>Lácteos</li></ul>
      <p class="mt-2 text-xs text-on-surface/65">Si tienes alguna alergia, avísale a tu mesero antes de pedir.</p>
    </section></div><div data-pairs-slot><section class="mt-4">
              <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Combina con</p>
              <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li><button type="button" commandfor="dish-s13" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Vino blanco de la casa <span class="text-on-surface/60 tabular-nums">$140</span></button></li><li><button type="button" commandfor="dish-s11" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Limonada de hierbabuena <span class="text-on-surface/60 tabular-nums">$75</span></button></li></ul>
            </section></div><fieldset class="mt-6">
              <legend class="mb-2.5 text-xs font-medium uppercase tracking-[0.18em]">Elige una opción</legend>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="radio" name="dish-s4-option" value="true" data-option-price="0" class="peer sr-only" checked>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">true <span class="opacity-75">$0,00</span></span>
                  </label></div>
            </fieldset><fieldset class="mt-6">
              <legend class="mb-1 text-xs font-medium uppercase tracking-[0.18em]">Aderezos</legend>
              <p class="mb-2.5 text-sm text-on-surface-secondary">Elige los que quieras, sin costo extra.</p>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="checkbox" value="Vinagreta de limón" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Vinagreta de limón</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Vinagreta balsámica" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Vinagreta balsámica</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Feta extra" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Feta extra</span>
                  </label></div>
            </fieldset><div class="sticky bottom-0 -mx-5 mt-6 flex items-center gap-3 border-t border-on-surface/10 bg-surface px-5 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-[0_-10px_24px_-18px_rgba(22,52,61,0.35)] md:-ms-8 md:-me-6 md:mt-auto md:ps-8 md:pe-6 md:pt-4 md:pb-7">
            <div class="flex h-14 shrink-0 items-center rounded-full bg-on-surface/[0.06]">
              <button type="button" commandfor="dish-s4-sheet" command="--decrease" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Quitar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14"/>
</svg>
</span></button>
              <input type="number" value="1" min="1" max="20" inputmode="numeric" data-quantity aria-label="Cantidad" class="w-8 bg-transparent text-center text-lg font-bold tabular-nums text-on-surface [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
              <button type="button" commandfor="dish-s4-sheet" command="--increase" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Agregar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></button>
            </div><button type="button" commandfor="dish-s4-sheet" command="--add" class="inline-flex h-14 min-w-0 flex-1 items-center justify-between gap-2 rounded-full bg-on-surface ps-5 pe-2 text-white shadow-[0_6px_18px_rgba(22,52,61,0.25)] hover:bg-on-surface/90 active:scale-[0.98] motion-safe:transition in-data-[mode=edit]:bg-[#2E7D4F] in-data-[mode=edit]:hover:bg-[#256A42]">
                <span class="truncate text-base font-bold">
                  <span class="in-data-[mode=edit]:hidden">Agregar a mi pedido</span>
                  <span class="hidden in-data-[mode=edit]:inline">Guardar cambios</span>
                </span>
                <span class="shrink-0 rounded-full bg-white/15 px-3 py-1.5 text-base font-bold tabular-nums" data-total-price>$220</span>
              </button></div>
        </div>
      </div>
    </dish-sheet>
  </dialog>
</s-dialog>
<s-dialog>
  <dialog
    id="dish-s5"
    aria-labelledby="dish-s5-title"
    class="m-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:h-[min(620px,86svh)] md:max-h-[86svh] md:max-w-4xl md:rounded-[28px]"
  >
    <dish-sheet
      id="dish-s5-sheet"
      class="grid max-h-[92svh] grid-rows-[auto_minmax(0,1fr)] md:h-full md:max-h-none md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-rows-1"
      data-key="dish-s5"
      data-title="Camarones al ajillo"
      data-thumb="__IMG__mar-camarones-ajillo.jpg"
      data-price="32000"
      data-money-format="${{amount_with_comma_separator}}"
    >
      <div class="relative min-w-0 overflow-hidden bg-on-surface md:h-full">
        <div class="flex w-full min-w-0 snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [scrollbar-width:none] md:h-full" data-gallery><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-camarones-ajillo.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-paella-marinera.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div></div><div class="pointer-events-none absolute inset-x-0 bottom-3 flex justify-center gap-1.5" aria-hidden="true" data-dots><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" data-active="true"></span><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" ></span></div>
          <span class="absolute start-4 top-4 rounded-full bg-black/45 px-2.5 py-1 text-xs text-white backdrop-blur"><span data-photo-index>1</span>/2 fotos</span>
          <button type="button" commandfor="dish-s5-sheet" command="--prev" class="absolute start-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto anterior"><span aria-hidden="true" class="-mt-0.5">‹</span></button>
          <button type="button" commandfor="dish-s5-sheet" command="--next" class="absolute end-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto siguiente"><span aria-hidden="true" class="-mt-0.5">›</span></button><button
          type="button"
          commandfor="dish-s5"
          command="close"
          class="absolute end-3 top-3 inline-flex size-11 items-center justify-center rounded-full bg-white/95 text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
          aria-label="Cerrar"
        ><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex min-h-0 flex-col md:h-full">
        <div class="flex flex-1 flex-col overflow-y-auto overscroll-contain px-5 pt-5 [scrollbar-gutter:stable] md:ps-8 md:pe-6 md:pt-8">
          <p class="mb-3 hidden items-center gap-2 rounded-[14px] bg-[#2E7D4F]/10 px-3 py-2.5 text-sm font-semibold text-[#1F5C39] ring-1 ring-[#2E7D4F]/20 in-data-[mode=edit]:flex"><span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#2E7D4F] text-xs text-white" aria-hidden="true">✎</span>Editando el plato de tu pedido</p>
          <div class="flex items-start justify-between gap-4">
            <h2 id="dish-s5-title" class="font-heading text-[1.75rem] leading-tight text-balance md:text-4xl">Camarones al ajillo</h2>
            <p class="shrink-0 pt-1 text-xl font-medium text-accent" data-unit-price>$320</p>
          </div><div data-sheet-desc class="richtext mt-3 text-[0.95rem] text-pretty text-on-surface-secondary"><p>En cazuela de barro con ajo, guindilla, aceite de oliva y pan rústico.</p></div><div data-allergen-slot><section class="mt-4 rounded-[16px] bg-surface-secondary/60 p-3" aria-label="Alérgenos">
      <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Alérgenos</p>
      <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">🦐</span>Crustáceos</li><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">🌾</span>Gluten</li></ul>
      <p class="mt-2 text-xs text-on-surface/65">Si tienes alguna alergia, avísale a tu mesero antes de pedir.</p>
    </section></div><div data-pairs-slot><section class="mt-4">
              <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Combina con</p>
              <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li><button type="button" commandfor="dish-s13" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Vino blanco de la casa <span class="text-on-surface/60 tabular-nums">$140</span></button></li><li><button type="button" commandfor="dish-s12" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Spritz mediterráneo <span class="text-on-surface/60 tabular-nums">$160</span></button></li></ul>
            </section></div><fieldset class="mt-6">
              <legend class="mb-2.5 text-xs font-medium uppercase tracking-[0.18em]">Elige una opción</legend>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="radio" name="dish-s5-option" value="true" data-option-price="0" class="peer sr-only" checked>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">true <span class="opacity-75">$0,00</span></span>
                  </label></div>
            </fieldset><fieldset class="mt-6">
              <legend class="mb-1 text-xs font-medium uppercase tracking-[0.18em]">Aderezos</legend>
              <p class="mb-2.5 text-sm text-on-surface-secondary">Elige los que quieras, sin costo extra.</p>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="checkbox" value="Pan extra" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Pan extra</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Más picante" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Más picante</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Limón" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Limón</span>
                  </label></div>
            </fieldset><div class="sticky bottom-0 -mx-5 mt-6 flex items-center gap-3 border-t border-on-surface/10 bg-surface px-5 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-[0_-10px_24px_-18px_rgba(22,52,61,0.35)] md:-ms-8 md:-me-6 md:mt-auto md:ps-8 md:pe-6 md:pt-4 md:pb-7">
            <div class="flex h-14 shrink-0 items-center rounded-full bg-on-surface/[0.06]">
              <button type="button" commandfor="dish-s5-sheet" command="--decrease" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Quitar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14"/>
</svg>
</span></button>
              <input type="number" value="1" min="1" max="20" inputmode="numeric" data-quantity aria-label="Cantidad" class="w-8 bg-transparent text-center text-lg font-bold tabular-nums text-on-surface [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
              <button type="button" commandfor="dish-s5-sheet" command="--increase" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Agregar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></button>
            </div><button type="button" commandfor="dish-s5-sheet" command="--add" class="inline-flex h-14 min-w-0 flex-1 items-center justify-between gap-2 rounded-full bg-on-surface ps-5 pe-2 text-white shadow-[0_6px_18px_rgba(22,52,61,0.25)] hover:bg-on-surface/90 active:scale-[0.98] motion-safe:transition in-data-[mode=edit]:bg-[#2E7D4F] in-data-[mode=edit]:hover:bg-[#256A42]">
                <span class="truncate text-base font-bold">
                  <span class="in-data-[mode=edit]:hidden">Agregar a mi pedido</span>
                  <span class="hidden in-data-[mode=edit]:inline">Guardar cambios</span>
                </span>
                <span class="shrink-0 rounded-full bg-white/15 px-3 py-1.5 text-base font-bold tabular-nums" data-total-price>$320</span>
              </button></div>
        </div>
      </div>
    </dish-sheet>
  </dialog>
</s-dialog>
<s-dialog>
  <dialog
    id="dish-s6"
    aria-labelledby="dish-s6-title"
    class="m-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:h-[min(620px,86svh)] md:max-h-[86svh] md:max-w-4xl md:rounded-[28px]"
  >
    <dish-sheet
      id="dish-s6-sheet"
      class="grid max-h-[92svh] grid-rows-[auto_minmax(0,1fr)] md:h-full md:max-h-none md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-rows-1"
      data-key="dish-s6"
      data-title="Ceviche de la bahía"
      data-thumb="__IMG__mar-ceviche.jpg"
      data-price="29000"
      data-money-format="${{amount_with_comma_separator}}"
    >
      <div class="relative min-w-0 overflow-hidden bg-on-surface md:h-full">
        <div class="flex w-full min-w-0 snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [scrollbar-width:none] md:h-full" data-gallery><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-ceviche.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-crudo-callo.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div></div><div class="pointer-events-none absolute inset-x-0 bottom-3 flex justify-center gap-1.5" aria-hidden="true" data-dots><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" data-active="true"></span><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" ></span></div>
          <span class="absolute start-4 top-4 rounded-full bg-black/45 px-2.5 py-1 text-xs text-white backdrop-blur"><span data-photo-index>1</span>/2 fotos</span>
          <button type="button" commandfor="dish-s6-sheet" command="--prev" class="absolute start-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto anterior"><span aria-hidden="true" class="-mt-0.5">‹</span></button>
          <button type="button" commandfor="dish-s6-sheet" command="--next" class="absolute end-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto siguiente"><span aria-hidden="true" class="-mt-0.5">›</span></button><button
          type="button"
          commandfor="dish-s6"
          command="close"
          class="absolute end-3 top-3 inline-flex size-11 items-center justify-center rounded-full bg-white/95 text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
          aria-label="Cerrar"
        ><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex min-h-0 flex-col md:h-full">
        <div class="flex flex-1 flex-col overflow-y-auto overscroll-contain px-5 pt-5 [scrollbar-gutter:stable] md:ps-8 md:pe-6 md:pt-8">
          <p class="mb-3 hidden items-center gap-2 rounded-[14px] bg-[#2E7D4F]/10 px-3 py-2.5 text-sm font-semibold text-[#1F5C39] ring-1 ring-[#2E7D4F]/20 in-data-[mode=edit]:flex"><span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#2E7D4F] text-xs text-white" aria-hidden="true">✎</span>Editando el plato de tu pedido</p>
          <div class="flex items-start justify-between gap-4">
            <h2 id="dish-s6-title" class="font-heading text-[1.75rem] leading-tight text-balance md:text-4xl">Ceviche de la bahía</h2>
            <p class="shrink-0 pt-1 text-xl font-medium text-accent" data-unit-price>$290</p>
          </div><div data-sheet-desc class="richtext mt-3 text-[0.95rem] text-pretty text-on-surface-secondary"><p>Pescado fresco, limón, cebolla morada, pepino y aguacate, con tostadas.</p></div><div data-allergen-slot><section class="mt-4 rounded-[16px] bg-surface-secondary/60 p-3" aria-label="Alérgenos">
      <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Alérgenos</p>
      <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">🐟</span>Pescado</li></ul>
      <p class="mt-2 text-xs text-on-surface/65">Si tienes alguna alergia, avísale a tu mesero antes de pedir.</p>
    </section></div><div data-pairs-slot><section class="mt-4">
              <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Combina con</p>
              <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li><button type="button" commandfor="dish-s13" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Vino blanco de la casa <span class="text-on-surface/60 tabular-nums">$140</span></button></li><li><button type="button" commandfor="dish-s11" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Limonada de hierbabuena <span class="text-on-surface/60 tabular-nums">$75</span></button></li></ul>
            </section></div><fieldset class="mt-6">
              <legend class="mb-2.5 text-xs font-medium uppercase tracking-[0.18em]">Elige una opción</legend>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="radio" name="dish-s6-option" value="true" data-option-price="0" class="peer sr-only" checked>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">true <span class="opacity-75">$0,00</span></span>
                  </label></div>
            </fieldset><fieldset class="mt-6">
              <legend class="mb-1 text-xs font-medium uppercase tracking-[0.18em]">Aderezos</legend>
              <p class="mb-2.5 text-sm text-on-surface-secondary">Elige los que quieras, sin costo extra.</p>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="checkbox" value="Aguacate extra" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Aguacate extra</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Chile serrano" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Chile serrano</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Tostadas extra" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Tostadas extra</span>
                  </label></div>
            </fieldset><div class="sticky bottom-0 -mx-5 mt-6 flex items-center gap-3 border-t border-on-surface/10 bg-surface px-5 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-[0_-10px_24px_-18px_rgba(22,52,61,0.35)] md:-ms-8 md:-me-6 md:mt-auto md:ps-8 md:pe-6 md:pt-4 md:pb-7">
            <div class="flex h-14 shrink-0 items-center rounded-full bg-on-surface/[0.06]">
              <button type="button" commandfor="dish-s6-sheet" command="--decrease" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Quitar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14"/>
</svg>
</span></button>
              <input type="number" value="1" min="1" max="20" inputmode="numeric" data-quantity aria-label="Cantidad" class="w-8 bg-transparent text-center text-lg font-bold tabular-nums text-on-surface [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
              <button type="button" commandfor="dish-s6-sheet" command="--increase" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Agregar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></button>
            </div><button type="button" commandfor="dish-s6-sheet" command="--add" class="inline-flex h-14 min-w-0 flex-1 items-center justify-between gap-2 rounded-full bg-on-surface ps-5 pe-2 text-white shadow-[0_6px_18px_rgba(22,52,61,0.25)] hover:bg-on-surface/90 active:scale-[0.98] motion-safe:transition in-data-[mode=edit]:bg-[#2E7D4F] in-data-[mode=edit]:hover:bg-[#256A42]">
                <span class="truncate text-base font-bold">
                  <span class="in-data-[mode=edit]:hidden">Agregar a mi pedido</span>
                  <span class="hidden in-data-[mode=edit]:inline">Guardar cambios</span>
                </span>
                <span class="shrink-0 rounded-full bg-white/15 px-3 py-1.5 text-base font-bold tabular-nums" data-total-price>$290</span>
              </button></div>
        </div>
      </div>
    </dish-sheet>
  </dialog>
</s-dialog>
<s-dialog>
  <dialog
    id="dish-s7"
    aria-labelledby="dish-s7-title"
    class="m-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:h-[min(620px,86svh)] md:max-h-[86svh] md:max-w-4xl md:rounded-[28px]"
  >
    <dish-sheet
      id="dish-s7-sheet"
      class="grid max-h-[92svh] grid-rows-[auto_minmax(0,1fr)] md:h-full md:max-h-none md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-rows-1"
      data-key="dish-s7"
      data-title="Crudo de callo de hacha"
      data-thumb="__IMG__mar-crudo-callo.jpg"
      data-price="34000"
      data-money-format="${{amount_with_comma_separator}}"
    >
      <div class="relative min-w-0 overflow-hidden bg-on-surface md:h-full">
        <div class="flex w-full min-w-0 snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [scrollbar-width:none] md:h-full" data-gallery><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-crudo-callo.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-ceviche.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div></div><div class="pointer-events-none absolute inset-x-0 bottom-3 flex justify-center gap-1.5" aria-hidden="true" data-dots><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" data-active="true"></span><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" ></span></div>
          <span class="absolute start-4 top-4 rounded-full bg-black/45 px-2.5 py-1 text-xs text-white backdrop-blur"><span data-photo-index>1</span>/2 fotos</span>
          <button type="button" commandfor="dish-s7-sheet" command="--prev" class="absolute start-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto anterior"><span aria-hidden="true" class="-mt-0.5">‹</span></button>
          <button type="button" commandfor="dish-s7-sheet" command="--next" class="absolute end-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto siguiente"><span aria-hidden="true" class="-mt-0.5">›</span></button><button
          type="button"
          commandfor="dish-s7"
          command="close"
          class="absolute end-3 top-3 inline-flex size-11 items-center justify-center rounded-full bg-white/95 text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
          aria-label="Cerrar"
        ><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex min-h-0 flex-col md:h-full">
        <div class="flex flex-1 flex-col overflow-y-auto overscroll-contain px-5 pt-5 [scrollbar-gutter:stable] md:ps-8 md:pe-6 md:pt-8">
          <p class="mb-3 hidden items-center gap-2 rounded-[14px] bg-[#2E7D4F]/10 px-3 py-2.5 text-sm font-semibold text-[#1F5C39] ring-1 ring-[#2E7D4F]/20 in-data-[mode=edit]:flex"><span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#2E7D4F] text-xs text-white" aria-hidden="true">✎</span>Editando el plato de tu pedido</p>
          <div class="flex items-start justify-between gap-4">
            <h2 id="dish-s7-title" class="font-heading text-[1.75rem] leading-tight text-balance md:text-4xl">Crudo de callo de hacha</h2>
            <p class="shrink-0 pt-1 text-xl font-medium text-accent" data-unit-price>$340</p>
          </div><div data-sheet-desc class="richtext mt-3 text-[0.95rem] text-pretty text-on-surface-secondary"><p>Callo de La Paz en láminas con aceite de oliva, limón y alcaparras.</p></div><div data-allergen-slot><section class="mt-4 rounded-[16px] bg-surface-secondary/60 p-3" aria-label="Alérgenos">
      <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Alérgenos</p>
      <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">🐙</span>Moluscos</li></ul>
      <p class="mt-2 text-xs text-on-surface/65">Si tienes alguna alergia, avísale a tu mesero antes de pedir.</p>
    </section></div><div data-pairs-slot><section class="mt-4">
              <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Combina con</p>
              <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li><button type="button" commandfor="dish-s13" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Vino blanco de la casa <span class="text-on-surface/60 tabular-nums">$140</span></button></li><li><button type="button" commandfor="dish-s12" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Spritz mediterráneo <span class="text-on-surface/60 tabular-nums">$160</span></button></li></ul>
            </section></div><fieldset class="mt-6">
              <legend class="mb-2.5 text-xs font-medium uppercase tracking-[0.18em]">Elige una opción</legend>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="radio" name="dish-s7-option" value="true" data-option-price="0" class="peer sr-only" checked>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">true <span class="opacity-75">$0,00</span></span>
                  </label></div>
            </fieldset><fieldset class="mt-6">
              <legend class="mb-1 text-xs font-medium uppercase tracking-[0.18em]">Aderezos</legend>
              <p class="mb-2.5 text-sm text-on-surface-secondary">Elige los que quieras, sin costo extra.</p>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="checkbox" value="Aguacate" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Aguacate</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Chile serrano" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Chile serrano</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Pepino" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Pepino</span>
                  </label></div>
            </fieldset><div class="sticky bottom-0 -mx-5 mt-6 flex items-center gap-3 border-t border-on-surface/10 bg-surface px-5 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-[0_-10px_24px_-18px_rgba(22,52,61,0.35)] md:-ms-8 md:-me-6 md:mt-auto md:ps-8 md:pe-6 md:pt-4 md:pb-7">
            <div class="flex h-14 shrink-0 items-center rounded-full bg-on-surface/[0.06]">
              <button type="button" commandfor="dish-s7-sheet" command="--decrease" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Quitar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14"/>
</svg>
</span></button>
              <input type="number" value="1" min="1" max="20" inputmode="numeric" data-quantity aria-label="Cantidad" class="w-8 bg-transparent text-center text-lg font-bold tabular-nums text-on-surface [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
              <button type="button" commandfor="dish-s7-sheet" command="--increase" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Agregar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></button>
            </div><button type="button" commandfor="dish-s7-sheet" command="--add" class="inline-flex h-14 min-w-0 flex-1 items-center justify-between gap-2 rounded-full bg-on-surface ps-5 pe-2 text-white shadow-[0_6px_18px_rgba(22,52,61,0.25)] hover:bg-on-surface/90 active:scale-[0.98] motion-safe:transition in-data-[mode=edit]:bg-[#2E7D4F] in-data-[mode=edit]:hover:bg-[#256A42]">
                <span class="truncate text-base font-bold">
                  <span class="in-data-[mode=edit]:hidden">Agregar a mi pedido</span>
                  <span class="hidden in-data-[mode=edit]:inline">Guardar cambios</span>
                </span>
                <span class="shrink-0 rounded-full bg-white/15 px-3 py-1.5 text-base font-bold tabular-nums" data-total-price>$340</span>
              </button></div>
        </div>
      </div>
    </dish-sheet>
  </dialog>
</s-dialog>
<s-dialog>
  <dialog
    id="dish-s8"
    aria-labelledby="dish-s8-title"
    class="m-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:h-[min(620px,86svh)] md:max-h-[86svh] md:max-w-4xl md:rounded-[28px]"
  >
    <dish-sheet
      id="dish-s8-sheet"
      class="grid max-h-[92svh] grid-rows-[auto_minmax(0,1fr)] md:h-full md:max-h-none md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-rows-1"
      data-key="dish-s8"
      data-title="Paella marinera"
      data-thumb="__IMG__mar-paella-marinera.jpg"
      data-price="68000"
      data-money-format="${{amount_with_comma_separator}}"
    >
      <div class="relative min-w-0 overflow-hidden bg-on-surface md:h-full">
        <div class="flex w-full min-w-0 snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [scrollbar-width:none] md:h-full" data-gallery><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-paella-marinera.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-camarones-ajillo.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div></div><div class="pointer-events-none absolute inset-x-0 bottom-3 flex justify-center gap-1.5" aria-hidden="true" data-dots><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" data-active="true"></span><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" ></span></div>
          <span class="absolute start-4 top-4 rounded-full bg-black/45 px-2.5 py-1 text-xs text-white backdrop-blur"><span data-photo-index>1</span>/2 fotos</span>
          <button type="button" commandfor="dish-s8-sheet" command="--prev" class="absolute start-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto anterior"><span aria-hidden="true" class="-mt-0.5">‹</span></button>
          <button type="button" commandfor="dish-s8-sheet" command="--next" class="absolute end-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto siguiente"><span aria-hidden="true" class="-mt-0.5">›</span></button><button
          type="button"
          commandfor="dish-s8"
          command="close"
          class="absolute end-3 top-3 inline-flex size-11 items-center justify-center rounded-full bg-white/95 text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
          aria-label="Cerrar"
        ><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex min-h-0 flex-col md:h-full">
        <div class="flex flex-1 flex-col overflow-y-auto overscroll-contain px-5 pt-5 [scrollbar-gutter:stable] md:ps-8 md:pe-6 md:pt-8">
          <p class="mb-3 hidden items-center gap-2 rounded-[14px] bg-[#2E7D4F]/10 px-3 py-2.5 text-sm font-semibold text-[#1F5C39] ring-1 ring-[#2E7D4F]/20 in-data-[mode=edit]:flex"><span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#2E7D4F] text-xs text-white" aria-hidden="true">✎</span>Editando el plato de tu pedido</p>
          <div class="flex items-start justify-between gap-4">
            <h2 id="dish-s8-title" class="font-heading text-[1.75rem] leading-tight text-balance md:text-4xl">Paella marinera</h2>
            <p class="shrink-0 pt-1 text-xl font-medium text-accent" data-unit-price>$680</p>
          </div><div data-sheet-desc class="richtext mt-3 text-[0.95rem] text-pretty text-on-surface-secondary"><p>Arroz al azafrán con camarón, almejas, mejillones y calamar. Para dos personas.</p></div><div data-allergen-slot><section class="mt-4 rounded-[16px] bg-surface-secondary/60 p-3" aria-label="Alérgenos">
      <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Alérgenos</p>
      <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">🦐</span>Crustáceos</li><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">🐙</span>Moluscos</li><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">🐟</span>Pescado</li></ul>
      <p class="mt-2 text-xs text-on-surface/65">Si tienes alguna alergia, avísale a tu mesero antes de pedir.</p>
    </section></div><div data-pairs-slot><section class="mt-4">
              <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Combina con</p>
              <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li><button type="button" commandfor="dish-s13" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Vino blanco de la casa <span class="text-on-surface/60 tabular-nums">$140</span></button></li><li><button type="button" commandfor="dish-s12" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Spritz mediterráneo <span class="text-on-surface/60 tabular-nums">$160</span></button></li></ul>
            </section></div><fieldset class="mt-6">
              <legend class="mb-2.5 text-xs font-medium uppercase tracking-[0.18em]">Elige una opción</legend>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="radio" name="dish-s8-option" value="true" data-option-price="0" class="peer sr-only" checked>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">true <span class="opacity-75">$0,00</span></span>
                  </label></div>
            </fieldset><fieldset class="mt-6">
              <legend class="mb-1 text-xs font-medium uppercase tracking-[0.18em]">Aderezos</legend>
              <p class="mb-2.5 text-sm text-on-surface-secondary">Elige los que quieras, sin costo extra.</p>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="checkbox" value="Alioli" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Alioli</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Limón extra" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Limón extra</span>
                  </label></div>
            </fieldset><div class="sticky bottom-0 -mx-5 mt-6 flex items-center gap-3 border-t border-on-surface/10 bg-surface px-5 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-[0_-10px_24px_-18px_rgba(22,52,61,0.35)] md:-ms-8 md:-me-6 md:mt-auto md:ps-8 md:pe-6 md:pt-4 md:pb-7">
            <div class="flex h-14 shrink-0 items-center rounded-full bg-on-surface/[0.06]">
              <button type="button" commandfor="dish-s8-sheet" command="--decrease" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Quitar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14"/>
</svg>
</span></button>
              <input type="number" value="1" min="1" max="20" inputmode="numeric" data-quantity aria-label="Cantidad" class="w-8 bg-transparent text-center text-lg font-bold tabular-nums text-on-surface [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
              <button type="button" commandfor="dish-s8-sheet" command="--increase" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Agregar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></button>
            </div><button type="button" commandfor="dish-s8-sheet" command="--add" class="inline-flex h-14 min-w-0 flex-1 items-center justify-between gap-2 rounded-full bg-on-surface ps-5 pe-2 text-white shadow-[0_6px_18px_rgba(22,52,61,0.25)] hover:bg-on-surface/90 active:scale-[0.98] motion-safe:transition in-data-[mode=edit]:bg-[#2E7D4F] in-data-[mode=edit]:hover:bg-[#256A42]">
                <span class="truncate text-base font-bold">
                  <span class="in-data-[mode=edit]:hidden">Agregar a mi pedido</span>
                  <span class="hidden in-data-[mode=edit]:inline">Guardar cambios</span>
                </span>
                <span class="shrink-0 rounded-full bg-white/15 px-3 py-1.5 text-base font-bold tabular-nums" data-total-price>$680</span>
              </button></div>
        </div>
      </div>
    </dish-sheet>
  </dialog>
</s-dialog>
<s-dialog>
  <dialog
    id="dish-s9"
    aria-labelledby="dish-s9-title"
    class="m-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:h-[min(620px,86svh)] md:max-h-[86svh] md:max-w-4xl md:rounded-[28px]"
  >
    <dish-sheet
      id="dish-s9-sheet"
      class="grid max-h-[92svh] grid-rows-[auto_minmax(0,1fr)] md:h-full md:max-h-none md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-rows-1"
      data-key="dish-s9"
      data-title="Rib eye al carbón"
      data-thumb="__IMG__mar-rib-eye.jpg"
      data-price="62000"
      data-money-format="${{amount_with_comma_separator}}"
    >
      <div class="relative min-w-0 overflow-hidden bg-on-surface md:h-full">
        <div class="flex w-full min-w-0 snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [scrollbar-width:none] md:h-full" data-gallery><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-rib-eye.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-cordero.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div></div><div class="pointer-events-none absolute inset-x-0 bottom-3 flex justify-center gap-1.5" aria-hidden="true" data-dots><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" data-active="true"></span><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" ></span></div>
          <span class="absolute start-4 top-4 rounded-full bg-black/45 px-2.5 py-1 text-xs text-white backdrop-blur"><span data-photo-index>1</span>/2 fotos</span>
          <button type="button" commandfor="dish-s9-sheet" command="--prev" class="absolute start-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto anterior"><span aria-hidden="true" class="-mt-0.5">‹</span></button>
          <button type="button" commandfor="dish-s9-sheet" command="--next" class="absolute end-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto siguiente"><span aria-hidden="true" class="-mt-0.5">›</span></button><button
          type="button"
          commandfor="dish-s9"
          command="close"
          class="absolute end-3 top-3 inline-flex size-11 items-center justify-center rounded-full bg-white/95 text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
          aria-label="Cerrar"
        ><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex min-h-0 flex-col md:h-full">
        <div class="flex flex-1 flex-col overflow-y-auto overscroll-contain px-5 pt-5 [scrollbar-gutter:stable] md:ps-8 md:pe-6 md:pt-8">
          <p class="mb-3 hidden items-center gap-2 rounded-[14px] bg-[#2E7D4F]/10 px-3 py-2.5 text-sm font-semibold text-[#1F5C39] ring-1 ring-[#2E7D4F]/20 in-data-[mode=edit]:flex"><span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#2E7D4F] text-xs text-white" aria-hidden="true">✎</span>Editando el plato de tu pedido</p>
          <div class="flex items-start justify-between gap-4">
            <h2 id="dish-s9-title" class="font-heading text-[1.75rem] leading-tight text-balance md:text-4xl">Rib eye al carbón</h2>
            <p class="shrink-0 pt-1 text-xl font-medium text-accent" data-unit-price>$620</p>
          </div><div data-sheet-desc class="richtext mt-3 text-[0.95rem] text-pretty text-on-surface-secondary"><p>400 g de rib eye con romero, sal en escamas y vegetales a la parrilla.</p></div><div data-allergen-slot></div><div data-pairs-slot><section class="mt-4">
              <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Combina con</p>
              <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li><button type="button" commandfor="dish-s14" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Vino tinto de la casa <span class="text-on-surface/60 tabular-nums">$150</span></button></li><li><button type="button" commandfor="dish-s11" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Limonada de hierbabuena <span class="text-on-surface/60 tabular-nums">$75</span></button></li></ul>
            </section></div><fieldset class="mt-6">
              <legend class="mb-2.5 text-xs font-medium uppercase tracking-[0.18em]">Elige una opción</legend>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="radio" name="dish-s9-option" value="Término medio" data-option-price="62000" class="peer sr-only" checked>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">Término medio <span class="opacity-75">$620,00</span></span>
                  </label><label class="cursor-pointer">
                    <input type="radio" name="dish-s9-option" value="Tres cuartos" data-option-price="62000" class="peer sr-only" >
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">Tres cuartos <span class="opacity-75">$620,00</span></span>
                  </label><label class="cursor-pointer">
                    <input type="radio" name="dish-s9-option" value="Bien cocido" data-option-price="62000" class="peer sr-only" >
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">Bien cocido <span class="opacity-75">$620,00</span></span>
                  </label></div>
            </fieldset><fieldset class="mt-6">
              <legend class="mb-1 text-xs font-medium uppercase tracking-[0.18em]">Aderezos</legend>
              <p class="mb-2.5 text-sm text-on-surface-secondary">Elige los que quieras, sin costo extra.</p>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="checkbox" value="Chimichurri" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Chimichurri</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Salsa de pimienta" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Salsa de pimienta</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Ajo rostizado" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Ajo rostizado</span>
                  </label></div>
            </fieldset><div class="sticky bottom-0 -mx-5 mt-6 flex items-center gap-3 border-t border-on-surface/10 bg-surface px-5 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-[0_-10px_24px_-18px_rgba(22,52,61,0.35)] md:-ms-8 md:-me-6 md:mt-auto md:ps-8 md:pe-6 md:pt-4 md:pb-7">
            <div class="flex h-14 shrink-0 items-center rounded-full bg-on-surface/[0.06]">
              <button type="button" commandfor="dish-s9-sheet" command="--decrease" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Quitar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14"/>
</svg>
</span></button>
              <input type="number" value="1" min="1" max="20" inputmode="numeric" data-quantity aria-label="Cantidad" class="w-8 bg-transparent text-center text-lg font-bold tabular-nums text-on-surface [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
              <button type="button" commandfor="dish-s9-sheet" command="--increase" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Agregar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></button>
            </div><button type="button" commandfor="dish-s9-sheet" command="--add" class="inline-flex h-14 min-w-0 flex-1 items-center justify-between gap-2 rounded-full bg-on-surface ps-5 pe-2 text-white shadow-[0_6px_18px_rgba(22,52,61,0.25)] hover:bg-on-surface/90 active:scale-[0.98] motion-safe:transition in-data-[mode=edit]:bg-[#2E7D4F] in-data-[mode=edit]:hover:bg-[#256A42]">
                <span class="truncate text-base font-bold">
                  <span class="in-data-[mode=edit]:hidden">Agregar a mi pedido</span>
                  <span class="hidden in-data-[mode=edit]:inline">Guardar cambios</span>
                </span>
                <span class="shrink-0 rounded-full bg-white/15 px-3 py-1.5 text-base font-bold tabular-nums" data-total-price>$620</span>
              </button></div>
        </div>
      </div>
    </dish-sheet>
  </dialog>
</s-dialog>
<s-dialog>
  <dialog
    id="dish-s10"
    aria-labelledby="dish-s10-title"
    class="m-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:h-[min(620px,86svh)] md:max-h-[86svh] md:max-w-4xl md:rounded-[28px]"
  >
    <dish-sheet
      id="dish-s10-sheet"
      class="grid max-h-[92svh] grid-rows-[auto_minmax(0,1fr)] md:h-full md:max-h-none md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-rows-1"
      data-key="dish-s10"
      data-title="Chuletas de cordero"
      data-thumb="__IMG__mar-cordero.jpg"
      data-price="58000"
      data-money-format="${{amount_with_comma_separator}}"
    >
      <div class="relative min-w-0 overflow-hidden bg-on-surface md:h-full">
        <div class="flex w-full min-w-0 snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [scrollbar-width:none] md:h-full" data-gallery><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-cordero.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-rib-eye.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div></div><div class="pointer-events-none absolute inset-x-0 bottom-3 flex justify-center gap-1.5" aria-hidden="true" data-dots><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" data-active="true"></span><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" ></span></div>
          <span class="absolute start-4 top-4 rounded-full bg-black/45 px-2.5 py-1 text-xs text-white backdrop-blur"><span data-photo-index>1</span>/2 fotos</span>
          <button type="button" commandfor="dish-s10-sheet" command="--prev" class="absolute start-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto anterior"><span aria-hidden="true" class="-mt-0.5">‹</span></button>
          <button type="button" commandfor="dish-s10-sheet" command="--next" class="absolute end-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto siguiente"><span aria-hidden="true" class="-mt-0.5">›</span></button><button
          type="button"
          commandfor="dish-s10"
          command="close"
          class="absolute end-3 top-3 inline-flex size-11 items-center justify-center rounded-full bg-white/95 text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
          aria-label="Cerrar"
        ><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex min-h-0 flex-col md:h-full">
        <div class="flex flex-1 flex-col overflow-y-auto overscroll-contain px-5 pt-5 [scrollbar-gutter:stable] md:ps-8 md:pe-6 md:pt-8">
          <p class="mb-3 hidden items-center gap-2 rounded-[14px] bg-[#2E7D4F]/10 px-3 py-2.5 text-sm font-semibold text-[#1F5C39] ring-1 ring-[#2E7D4F]/20 in-data-[mode=edit]:flex"><span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#2E7D4F] text-xs text-white" aria-hidden="true">✎</span>Editando el plato de tu pedido</p>
          <div class="flex items-start justify-between gap-4">
            <h2 id="dish-s10-title" class="font-heading text-[1.75rem] leading-tight text-balance md:text-4xl">Chuletas de cordero</h2>
            <p class="shrink-0 pt-1 text-xl font-medium text-accent" data-unit-price>$580</p>
          </div><div data-sheet-desc class="richtext mt-3 text-[0.95rem] text-pretty text-on-surface-secondary"><p>Cordero al romero con limón y papas rostizadas.</p></div><div data-allergen-slot><section class="mt-4 rounded-[16px] bg-surface-secondary/60 p-3" aria-label="Alérgenos">
      <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Alérgenos</p>
      <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">🥛</span>Lácteos</li></ul>
      <p class="mt-2 text-xs text-on-surface/65">Si tienes alguna alergia, avísale a tu mesero antes de pedir.</p>
    </section></div><div data-pairs-slot><section class="mt-4">
              <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Combina con</p>
              <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li><button type="button" commandfor="dish-s14" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Vino tinto de la casa <span class="text-on-surface/60 tabular-nums">$150</span></button></li><li><button type="button" commandfor="dish-s11" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Limonada de hierbabuena <span class="text-on-surface/60 tabular-nums">$75</span></button></li></ul>
            </section></div><fieldset class="mt-6">
              <legend class="mb-2.5 text-xs font-medium uppercase tracking-[0.18em]">Elige una opción</legend>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="radio" name="dish-s10-option" value="true" data-option-price="0" class="peer sr-only" checked>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">true <span class="opacity-75">$0,00</span></span>
                  </label></div>
            </fieldset><fieldset class="mt-6">
              <legend class="mb-1 text-xs font-medium uppercase tracking-[0.18em]">Aderezos</legend>
              <p class="mb-2.5 text-sm text-on-surface-secondary">Elige los que quieras, sin costo extra.</p>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="checkbox" value="Salsa de yogur y menta" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Salsa de yogur y menta</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Chimichurri" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Chimichurri</span>
                  </label></div>
            </fieldset><div class="sticky bottom-0 -mx-5 mt-6 flex items-center gap-3 border-t border-on-surface/10 bg-surface px-5 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-[0_-10px_24px_-18px_rgba(22,52,61,0.35)] md:-ms-8 md:-me-6 md:mt-auto md:ps-8 md:pe-6 md:pt-4 md:pb-7">
            <div class="flex h-14 shrink-0 items-center rounded-full bg-on-surface/[0.06]">
              <button type="button" commandfor="dish-s10-sheet" command="--decrease" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Quitar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14"/>
</svg>
</span></button>
              <input type="number" value="1" min="1" max="20" inputmode="numeric" data-quantity aria-label="Cantidad" class="w-8 bg-transparent text-center text-lg font-bold tabular-nums text-on-surface [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
              <button type="button" commandfor="dish-s10-sheet" command="--increase" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Agregar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></button>
            </div><button type="button" commandfor="dish-s10-sheet" command="--add" class="inline-flex h-14 min-w-0 flex-1 items-center justify-between gap-2 rounded-full bg-on-surface ps-5 pe-2 text-white shadow-[0_6px_18px_rgba(22,52,61,0.25)] hover:bg-on-surface/90 active:scale-[0.98] motion-safe:transition in-data-[mode=edit]:bg-[#2E7D4F] in-data-[mode=edit]:hover:bg-[#256A42]">
                <span class="truncate text-base font-bold">
                  <span class="in-data-[mode=edit]:hidden">Agregar a mi pedido</span>
                  <span class="hidden in-data-[mode=edit]:inline">Guardar cambios</span>
                </span>
                <span class="shrink-0 rounded-full bg-white/15 px-3 py-1.5 text-base font-bold tabular-nums" data-total-price>$580</span>
              </button></div>
        </div>
      </div>
    </dish-sheet>
  </dialog>
</s-dialog>
<s-dialog>
  <dialog
    id="dish-s11"
    aria-labelledby="dish-s11-title"
    class="m-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:h-[min(620px,86svh)] md:max-h-[86svh] md:max-w-4xl md:rounded-[28px]"
  >
    <dish-sheet
      id="dish-s11-sheet"
      class="grid max-h-[92svh] grid-rows-[auto_minmax(0,1fr)] md:h-full md:max-h-none md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-rows-1"
      data-key="dish-s11"
      data-title="Limonada de hierbabuena"
      data-thumb="__IMG__mar-limonada.jpg"
      data-price="7500"
      data-money-format="${{amount_with_comma_separator}}"
    >
      <div class="relative min-w-0 overflow-hidden bg-on-surface md:h-full">
        <div class="flex w-full min-w-0 snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [scrollbar-width:none] md:h-full" data-gallery><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-limonada.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-spritz.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div></div><div class="pointer-events-none absolute inset-x-0 bottom-3 flex justify-center gap-1.5" aria-hidden="true" data-dots><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" data-active="true"></span><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" ></span></div>
          <span class="absolute start-4 top-4 rounded-full bg-black/45 px-2.5 py-1 text-xs text-white backdrop-blur"><span data-photo-index>1</span>/2 fotos</span>
          <button type="button" commandfor="dish-s11-sheet" command="--prev" class="absolute start-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto anterior"><span aria-hidden="true" class="-mt-0.5">‹</span></button>
          <button type="button" commandfor="dish-s11-sheet" command="--next" class="absolute end-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto siguiente"><span aria-hidden="true" class="-mt-0.5">›</span></button><button
          type="button"
          commandfor="dish-s11"
          command="close"
          class="absolute end-3 top-3 inline-flex size-11 items-center justify-center rounded-full bg-white/95 text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
          aria-label="Cerrar"
        ><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex min-h-0 flex-col md:h-full">
        <div class="flex flex-1 flex-col overflow-y-auto overscroll-contain px-5 pt-5 [scrollbar-gutter:stable] md:ps-8 md:pe-6 md:pt-8">
          <p class="mb-3 hidden items-center gap-2 rounded-[14px] bg-[#2E7D4F]/10 px-3 py-2.5 text-sm font-semibold text-[#1F5C39] ring-1 ring-[#2E7D4F]/20 in-data-[mode=edit]:flex"><span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#2E7D4F] text-xs text-white" aria-hidden="true">✎</span>Editando el plato de tu pedido</p>
          <div class="flex items-start justify-between gap-4">
            <h2 id="dish-s11-title" class="font-heading text-[1.75rem] leading-tight text-balance md:text-4xl">Limonada de hierbabuena</h2>
            <p class="shrink-0 pt-1 text-xl font-medium text-accent" data-unit-price>$75</p>
          </div><div data-sheet-desc class="richtext mt-3 text-[0.95rem] text-pretty text-on-surface-secondary"><p>Limón fresco, hierbabuena y un toque de miel.</p></div><div data-allergen-slot></div><div data-pairs-slot><section class="mt-4">
              <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Combina con</p>
              <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li><button type="button" commandfor="dish-s6" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Ceviche de la bahía <span class="text-on-surface/60 tabular-nums">$290</span></button></li><li><button type="button" commandfor="dish-s3" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Mezze mediterráneo <span class="text-on-surface/60 tabular-nums">$260</span></button></li></ul>
            </section></div><fieldset class="mt-6">
              <legend class="mb-2.5 text-xs font-medium uppercase tracking-[0.18em]">Elige una opción</legend>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="radio" name="dish-s11-option" value="Vaso" data-option-price="7500" class="peer sr-only" checked>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">Vaso <span class="opacity-75">$75,00</span></span>
                  </label><label class="cursor-pointer">
                    <input type="radio" name="dish-s11-option" value="Jarra" data-option-price="22000" class="peer sr-only" >
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">Jarra <span class="opacity-75">$220,00</span></span>
                  </label></div>
            </fieldset><fieldset class="mt-6">
              <legend class="mb-1 text-xs font-medium uppercase tracking-[0.18em]">Aderezos</legend>
              <p class="mb-2.5 text-sm text-on-surface-secondary">Elige los que quieras, sin costo extra.</p>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="checkbox" value="Sin azúcar" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Sin azúcar</span>
                  </label><label class="cursor-pointer">
                    <input type="checkbox" value="Con agua mineral" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>Con agua mineral</span>
                  </label></div>
            </fieldset><div class="sticky bottom-0 -mx-5 mt-6 flex items-center gap-3 border-t border-on-surface/10 bg-surface px-5 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-[0_-10px_24px_-18px_rgba(22,52,61,0.35)] md:-ms-8 md:-me-6 md:mt-auto md:ps-8 md:pe-6 md:pt-4 md:pb-7">
            <div class="flex h-14 shrink-0 items-center rounded-full bg-on-surface/[0.06]">
              <button type="button" commandfor="dish-s11-sheet" command="--decrease" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Quitar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14"/>
</svg>
</span></button>
              <input type="number" value="1" min="1" max="20" inputmode="numeric" data-quantity aria-label="Cantidad" class="w-8 bg-transparent text-center text-lg font-bold tabular-nums text-on-surface [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
              <button type="button" commandfor="dish-s11-sheet" command="--increase" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Agregar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></button>
            </div><button type="button" commandfor="dish-s11-sheet" command="--add" class="inline-flex h-14 min-w-0 flex-1 items-center justify-between gap-2 rounded-full bg-on-surface ps-5 pe-2 text-white shadow-[0_6px_18px_rgba(22,52,61,0.25)] hover:bg-on-surface/90 active:scale-[0.98] motion-safe:transition in-data-[mode=edit]:bg-[#2E7D4F] in-data-[mode=edit]:hover:bg-[#256A42]">
                <span class="truncate text-base font-bold">
                  <span class="in-data-[mode=edit]:hidden">Agregar a mi pedido</span>
                  <span class="hidden in-data-[mode=edit]:inline">Guardar cambios</span>
                </span>
                <span class="shrink-0 rounded-full bg-white/15 px-3 py-1.5 text-base font-bold tabular-nums" data-total-price>$75</span>
              </button></div>
        </div>
      </div>
    </dish-sheet>
  </dialog>
</s-dialog>
<s-dialog>
  <dialog
    id="dish-s12"
    aria-labelledby="dish-s12-title"
    class="m-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:h-[min(620px,86svh)] md:max-h-[86svh] md:max-w-4xl md:rounded-[28px]"
  >
    <dish-sheet
      id="dish-s12-sheet"
      class="grid max-h-[92svh] grid-rows-[auto_minmax(0,1fr)] md:h-full md:max-h-none md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-rows-1"
      data-key="dish-s12"
      data-title="Spritz mediterráneo"
      data-thumb="__IMG__mar-spritz.jpg"
      data-price="16000"
      data-money-format="${{amount_with_comma_separator}}"
    >
      <div class="relative min-w-0 overflow-hidden bg-on-surface md:h-full">
        <div class="flex w-full min-w-0 snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [scrollbar-width:none] md:h-full" data-gallery><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-spritz.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-limonada.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div></div><div class="pointer-events-none absolute inset-x-0 bottom-3 flex justify-center gap-1.5" aria-hidden="true" data-dots><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" data-active="true"></span><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" ></span></div>
          <span class="absolute start-4 top-4 rounded-full bg-black/45 px-2.5 py-1 text-xs text-white backdrop-blur"><span data-photo-index>1</span>/2 fotos</span>
          <button type="button" commandfor="dish-s12-sheet" command="--prev" class="absolute start-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto anterior"><span aria-hidden="true" class="-mt-0.5">‹</span></button>
          <button type="button" commandfor="dish-s12-sheet" command="--next" class="absolute end-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto siguiente"><span aria-hidden="true" class="-mt-0.5">›</span></button><button
          type="button"
          commandfor="dish-s12"
          command="close"
          class="absolute end-3 top-3 inline-flex size-11 items-center justify-center rounded-full bg-white/95 text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
          aria-label="Cerrar"
        ><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex min-h-0 flex-col md:h-full">
        <div class="flex flex-1 flex-col overflow-y-auto overscroll-contain px-5 pt-5 [scrollbar-gutter:stable] md:ps-8 md:pe-6 md:pt-8">
          <p class="mb-3 hidden items-center gap-2 rounded-[14px] bg-[#2E7D4F]/10 px-3 py-2.5 text-sm font-semibold text-[#1F5C39] ring-1 ring-[#2E7D4F]/20 in-data-[mode=edit]:flex"><span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#2E7D4F] text-xs text-white" aria-hidden="true">✎</span>Editando el plato de tu pedido</p>
          <div class="flex items-start justify-between gap-4">
            <h2 id="dish-s12-title" class="font-heading text-[1.75rem] leading-tight text-balance md:text-4xl">Spritz mediterráneo</h2>
            <p class="shrink-0 pt-1 text-xl font-medium text-accent" data-unit-price>$160</p>
          </div><div data-sheet-desc class="richtext mt-3 text-[0.95rem] text-pretty text-on-surface-secondary"><p>Aperitivo de naranja, vino espumoso, soda y aceituna.</p></div><div data-allergen-slot><section class="mt-4 rounded-[16px] bg-surface-secondary/60 p-3" aria-label="Alérgenos">
      <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Alérgenos</p>
      <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">🍷</span>Sulfitos</li></ul>
      <p class="mt-2 text-xs text-on-surface/65">Si tienes alguna alergia, avísale a tu mesero antes de pedir.</p>
    </section></div><div data-pairs-slot><section class="mt-4">
              <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Combina con</p>
              <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li><button type="button" commandfor="dish-s3" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Mezze mediterráneo <span class="text-on-surface/60 tabular-nums">$260</span></button></li><li><button type="button" commandfor="dish-s1" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Pulpo a la parrilla <span class="text-on-surface/60 tabular-nums">$480</span></button></li></ul>
            </section></div><fieldset class="mt-6">
              <legend class="mb-2.5 text-xs font-medium uppercase tracking-[0.18em]">Elige una opción</legend>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="radio" name="dish-s12-option" value="true" data-option-price="0" class="peer sr-only" checked>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">true <span class="opacity-75">$0,00</span></span>
                  </label></div>
            </fieldset><fieldset class="mt-6">
              <legend class="mb-1 text-xs font-medium uppercase tracking-[0.18em]">Aderezos</legend>
              <p class="mb-2.5 text-sm text-on-surface-secondary">Elige los que quieras, sin costo extra.</p>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="checkbox" value="true" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>true</span>
                  </label></div>
            </fieldset><div class="sticky bottom-0 -mx-5 mt-6 flex items-center gap-3 border-t border-on-surface/10 bg-surface px-5 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-[0_-10px_24px_-18px_rgba(22,52,61,0.35)] md:-ms-8 md:-me-6 md:mt-auto md:ps-8 md:pe-6 md:pt-4 md:pb-7">
            <div class="flex h-14 shrink-0 items-center rounded-full bg-on-surface/[0.06]">
              <button type="button" commandfor="dish-s12-sheet" command="--decrease" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Quitar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14"/>
</svg>
</span></button>
              <input type="number" value="1" min="1" max="20" inputmode="numeric" data-quantity aria-label="Cantidad" class="w-8 bg-transparent text-center text-lg font-bold tabular-nums text-on-surface [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
              <button type="button" commandfor="dish-s12-sheet" command="--increase" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Agregar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></button>
            </div><button type="button" commandfor="dish-s12-sheet" command="--add" class="inline-flex h-14 min-w-0 flex-1 items-center justify-between gap-2 rounded-full bg-on-surface ps-5 pe-2 text-white shadow-[0_6px_18px_rgba(22,52,61,0.25)] hover:bg-on-surface/90 active:scale-[0.98] motion-safe:transition in-data-[mode=edit]:bg-[#2E7D4F] in-data-[mode=edit]:hover:bg-[#256A42]">
                <span class="truncate text-base font-bold">
                  <span class="in-data-[mode=edit]:hidden">Agregar a mi pedido</span>
                  <span class="hidden in-data-[mode=edit]:inline">Guardar cambios</span>
                </span>
                <span class="shrink-0 rounded-full bg-white/15 px-3 py-1.5 text-base font-bold tabular-nums" data-total-price>$160</span>
              </button></div>
        </div>
      </div>
    </dish-sheet>
  </dialog>
</s-dialog>
<s-dialog>
  <dialog
    id="dish-s13"
    aria-labelledby="dish-s13-title"
    class="m-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:h-[min(620px,86svh)] md:max-h-[86svh] md:max-w-4xl md:rounded-[28px]"
  >
    <dish-sheet
      id="dish-s13-sheet"
      class="grid max-h-[92svh] grid-rows-[auto_minmax(0,1fr)] md:h-full md:max-h-none md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-rows-1"
      data-key="dish-s13"
      data-title="Vino blanco de la casa"
      data-thumb="__IMG__mar-vino-blanco.jpg"
      data-price="14000"
      data-money-format="${{amount_with_comma_separator}}"
    >
      <div class="relative min-w-0 overflow-hidden bg-on-surface md:h-full">
        <div class="flex w-full min-w-0 snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [scrollbar-width:none] md:h-full" data-gallery><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-vino-blanco.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-terraza-la-paz.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div></div><div class="pointer-events-none absolute inset-x-0 bottom-3 flex justify-center gap-1.5" aria-hidden="true" data-dots><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" data-active="true"></span><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" ></span></div>
          <span class="absolute start-4 top-4 rounded-full bg-black/45 px-2.5 py-1 text-xs text-white backdrop-blur"><span data-photo-index>1</span>/2 fotos</span>
          <button type="button" commandfor="dish-s13-sheet" command="--prev" class="absolute start-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto anterior"><span aria-hidden="true" class="-mt-0.5">‹</span></button>
          <button type="button" commandfor="dish-s13-sheet" command="--next" class="absolute end-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto siguiente"><span aria-hidden="true" class="-mt-0.5">›</span></button><button
          type="button"
          commandfor="dish-s13"
          command="close"
          class="absolute end-3 top-3 inline-flex size-11 items-center justify-center rounded-full bg-white/95 text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
          aria-label="Cerrar"
        ><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex min-h-0 flex-col md:h-full">
        <div class="flex flex-1 flex-col overflow-y-auto overscroll-contain px-5 pt-5 [scrollbar-gutter:stable] md:ps-8 md:pe-6 md:pt-8">
          <p class="mb-3 hidden items-center gap-2 rounded-[14px] bg-[#2E7D4F]/10 px-3 py-2.5 text-sm font-semibold text-[#1F5C39] ring-1 ring-[#2E7D4F]/20 in-data-[mode=edit]:flex"><span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#2E7D4F] text-xs text-white" aria-hidden="true">✎</span>Editando el plato de tu pedido</p>
          <div class="flex items-start justify-between gap-4">
            <h2 id="dish-s13-title" class="font-heading text-[1.75rem] leading-tight text-balance md:text-4xl">Vino blanco de la casa</h2>
            <p class="shrink-0 pt-1 text-xl font-medium text-accent" data-unit-price>$140</p>
          </div><div data-sheet-desc class="richtext mt-3 text-[0.95rem] text-pretty text-on-surface-secondary"><p>Valle de Guadalupe, fresco y mineral. Ideal con mariscos y ceviches.</p></div><div data-allergen-slot><section class="mt-4 rounded-[16px] bg-surface-secondary/60 p-3" aria-label="Alérgenos">
      <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Alérgenos</p>
      <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">🍷</span>Sulfitos</li></ul>
      <p class="mt-2 text-xs text-on-surface/65">Si tienes alguna alergia, avísale a tu mesero antes de pedir.</p>
    </section></div><div data-pairs-slot><section class="mt-4">
              <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Combina con</p>
              <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li><button type="button" commandfor="dish-s6" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Ceviche de la bahía <span class="text-on-surface/60 tabular-nums">$290</span></button></li><li><button type="button" commandfor="dish-s8" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Paella marinera <span class="text-on-surface/60 tabular-nums">$680</span></button></li></ul>
            </section></div><fieldset class="mt-6">
              <legend class="mb-2.5 text-xs font-medium uppercase tracking-[0.18em]">Elige una opción</legend>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="radio" name="dish-s13-option" value="Copa" data-option-price="14000" class="peer sr-only" checked>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">Copa <span class="opacity-75">$140,00</span></span>
                  </label><label class="cursor-pointer">
                    <input type="radio" name="dish-s13-option" value="Botella" data-option-price="62000" class="peer sr-only" >
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">Botella <span class="opacity-75">$620,00</span></span>
                  </label></div>
            </fieldset><fieldset class="mt-6">
              <legend class="mb-1 text-xs font-medium uppercase tracking-[0.18em]">Aderezos</legend>
              <p class="mb-2.5 text-sm text-on-surface-secondary">Elige los que quieras, sin costo extra.</p>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="checkbox" value="true" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>true</span>
                  </label></div>
            </fieldset><div class="sticky bottom-0 -mx-5 mt-6 flex items-center gap-3 border-t border-on-surface/10 bg-surface px-5 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-[0_-10px_24px_-18px_rgba(22,52,61,0.35)] md:-ms-8 md:-me-6 md:mt-auto md:ps-8 md:pe-6 md:pt-4 md:pb-7">
            <div class="flex h-14 shrink-0 items-center rounded-full bg-on-surface/[0.06]">
              <button type="button" commandfor="dish-s13-sheet" command="--decrease" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Quitar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14"/>
</svg>
</span></button>
              <input type="number" value="1" min="1" max="20" inputmode="numeric" data-quantity aria-label="Cantidad" class="w-8 bg-transparent text-center text-lg font-bold tabular-nums text-on-surface [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
              <button type="button" commandfor="dish-s13-sheet" command="--increase" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Agregar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></button>
            </div><button type="button" commandfor="dish-s13-sheet" command="--add" class="inline-flex h-14 min-w-0 flex-1 items-center justify-between gap-2 rounded-full bg-on-surface ps-5 pe-2 text-white shadow-[0_6px_18px_rgba(22,52,61,0.25)] hover:bg-on-surface/90 active:scale-[0.98] motion-safe:transition in-data-[mode=edit]:bg-[#2E7D4F] in-data-[mode=edit]:hover:bg-[#256A42]">
                <span class="truncate text-base font-bold">
                  <span class="in-data-[mode=edit]:hidden">Agregar a mi pedido</span>
                  <span class="hidden in-data-[mode=edit]:inline">Guardar cambios</span>
                </span>
                <span class="shrink-0 rounded-full bg-white/15 px-3 py-1.5 text-base font-bold tabular-nums" data-total-price>$140</span>
              </button></div>
        </div>
      </div>
    </dish-sheet>
  </dialog>
</s-dialog>
<s-dialog>
  <dialog
    id="dish-s14"
    aria-labelledby="dish-s14-title"
    class="m-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:h-[min(620px,86svh)] md:max-h-[86svh] md:max-w-4xl md:rounded-[28px]"
  >
    <dish-sheet
      id="dish-s14-sheet"
      class="grid max-h-[92svh] grid-rows-[auto_minmax(0,1fr)] md:h-full md:max-h-none md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-rows-1"
      data-key="dish-s14"
      data-title="Vino tinto de la casa"
      data-thumb="__IMG__mar-vino-tinto.jpg"
      data-price="15000"
      data-money-format="${{amount_with_comma_separator}}"
    >
      <div class="relative min-w-0 overflow-hidden bg-on-surface md:h-full">
        <div class="flex w-full min-w-0 snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [scrollbar-width:none] md:h-full" data-gallery><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-vino-tinto.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div><div class="w-full shrink-0 snap-center md:h-full">
                <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-vino-blanco.jpg" alt="" width="1200" height="1200" loading="lazy" class="aspect-[4/3] size-full object-cover md:aspect-auto md:h-full">
              </div></div><div class="pointer-events-none absolute inset-x-0 bottom-3 flex justify-center gap-1.5" aria-hidden="true" data-dots><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" data-active="true"></span><span class="h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white" ></span></div>
          <span class="absolute start-4 top-4 rounded-full bg-black/45 px-2.5 py-1 text-xs text-white backdrop-blur"><span data-photo-index>1</span>/2 fotos</span>
          <button type="button" commandfor="dish-s14-sheet" command="--prev" class="absolute start-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto anterior"><span aria-hidden="true" class="-mt-0.5">‹</span></button>
          <button type="button" commandfor="dish-s14-sheet" command="--next" class="absolute end-3 top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white" aria-label="Foto siguiente"><span aria-hidden="true" class="-mt-0.5">›</span></button><button
          type="button"
          commandfor="dish-s14"
          command="close"
          class="absolute end-3 top-3 inline-flex size-11 items-center justify-center rounded-full bg-white/95 text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
          aria-label="Cerrar"
        ><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
      </div>

      <div class="flex min-h-0 flex-col md:h-full">
        <div class="flex flex-1 flex-col overflow-y-auto overscroll-contain px-5 pt-5 [scrollbar-gutter:stable] md:ps-8 md:pe-6 md:pt-8">
          <p class="mb-3 hidden items-center gap-2 rounded-[14px] bg-[#2E7D4F]/10 px-3 py-2.5 text-sm font-semibold text-[#1F5C39] ring-1 ring-[#2E7D4F]/20 in-data-[mode=edit]:flex"><span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#2E7D4F] text-xs text-white" aria-hidden="true">✎</span>Editando el plato de tu pedido</p>
          <div class="flex items-start justify-between gap-4">
            <h2 id="dish-s14-title" class="font-heading text-[1.75rem] leading-tight text-balance md:text-4xl">Vino tinto de la casa</h2>
            <p class="shrink-0 pt-1 text-xl font-medium text-accent" data-unit-price>$150</p>
          </div><div data-sheet-desc class="richtext mt-3 text-[0.95rem] text-pretty text-on-surface-secondary"><p>Valle de Guadalupe, con cuerpo. Para carnes y pulpo a la parrilla.</p></div><div data-allergen-slot><section class="mt-4 rounded-[16px] bg-surface-secondary/60 p-3" aria-label="Alérgenos">
      <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Alérgenos</p>
      <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li class="inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10"><span aria-hidden="true">🍷</span>Sulfitos</li></ul>
      <p class="mt-2 text-xs text-on-surface/65">Si tienes alguna alergia, avísale a tu mesero antes de pedir.</p>
    </section></div><div data-pairs-slot><section class="mt-4">
              <p class="text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70">Combina con</p>
              <ul role="list" class="mt-2 flex flex-wrap gap-1.5"><li><button type="button" commandfor="dish-s9" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Rib eye al carbón <span class="text-on-surface/60 tabular-nums">$620</span></button></li><li><button type="button" commandfor="dish-s1" command="show-modal" class="inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40">Pulpo a la parrilla <span class="text-on-surface/60 tabular-nums">$480</span></button></li></ul>
            </section></div><fieldset class="mt-6">
              <legend class="mb-2.5 text-xs font-medium uppercase tracking-[0.18em]">Elige una opción</legend>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="radio" name="dish-s14-option" value="Copa" data-option-price="15000" class="peer sr-only" checked>
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">Copa <span class="opacity-75">$150,00</span></span>
                  </label><label class="cursor-pointer">
                    <input type="radio" name="dish-s14-option" value="Botella" data-option-price="68000" class="peer sr-only" >
                    <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-border px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent">Botella <span class="opacity-75">$680,00</span></span>
                  </label></div>
            </fieldset><fieldset class="mt-6">
              <legend class="mb-1 text-xs font-medium uppercase tracking-[0.18em]">Aderezos</legend>
              <p class="mb-2.5 text-sm text-on-surface-secondary">Elige los que quieras, sin costo extra.</p>
              <div class="flex flex-wrap gap-2"><label class="cursor-pointer">
                    <input type="checkbox" value="true" data-aderezo class="peer sr-only">
                    <span class="inline-flex min-h-11 items-center gap-1.5 rounded-full border-2 border-on-surface/20 bg-white px-4 text-base font-medium peer-checked:border-accent peer-checked:bg-accent peer-checked:text-white peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent [&_.on]:hidden peer-checked:[&_.on]:inline peer-checked:[&_.off]:hidden"><span aria-hidden="true" class="off">+</span><span aria-hidden="true" class="on font-bold">✓</span>true</span>
                  </label></div>
            </fieldset><div class="sticky bottom-0 -mx-5 mt-6 flex items-center gap-3 border-t border-on-surface/10 bg-surface px-5 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-[0_-10px_24px_-18px_rgba(22,52,61,0.35)] md:-ms-8 md:-me-6 md:mt-auto md:ps-8 md:pe-6 md:pt-4 md:pb-7">
            <div class="flex h-14 shrink-0 items-center rounded-full bg-on-surface/[0.06]">
              <button type="button" commandfor="dish-s14-sheet" command="--decrease" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Quitar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14"/>
</svg>
</span></button>
              <input type="number" value="1" min="1" max="20" inputmode="numeric" data-quantity aria-label="Cantidad" class="w-8 bg-transparent text-center text-lg font-bold tabular-nums text-on-surface [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
              <button type="button" commandfor="dish-s14-sheet" command="--increase" class="inline-flex size-12 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10" aria-label="Agregar uno"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></button>
            </div><button type="button" commandfor="dish-s14-sheet" command="--add" class="inline-flex h-14 min-w-0 flex-1 items-center justify-between gap-2 rounded-full bg-on-surface ps-5 pe-2 text-white shadow-[0_6px_18px_rgba(22,52,61,0.25)] hover:bg-on-surface/90 active:scale-[0.98] motion-safe:transition in-data-[mode=edit]:bg-[#2E7D4F] in-data-[mode=edit]:hover:bg-[#256A42]">
                <span class="truncate text-base font-bold">
                  <span class="in-data-[mode=edit]:hidden">Agregar a mi pedido</span>
                  <span class="hidden in-data-[mode=edit]:inline">Guardar cambios</span>
                </span>
                <span class="shrink-0 rounded-full bg-white/15 px-3 py-1.5 text-base font-bold tabular-nums" data-total-price>$150</span>
              </button></div>
        </div>
      </div>
    </dish-sheet>
  </dialog>
</s-dialog>
</menu-tabs>

</section>




<script type="offline/module" data-asset="menu-tabs.js"></script><div class="hidden h-16 in-data-[started=true]:block" aria-hidden="true"></div>
<order-list
  id="order-list"
  data-tour-fixed
  class="fixed inset-x-0 bottom-0 z-40 hidden px-2 pb-[max(0.5rem,env(safe-area-inset-bottom))] in-data-[started=true]:block min-[400px]:px-3"
  data-topic="mesa-dorada-250y0c4c5h29083z"
  data-money-format="${{amount_with_comma_separator}}"
  data-added-label="Agregado: {title}"
  data-sent-label="¡Pedido enviado! Tu mesero ya lo recibió."
  data-waiter-label="Listo, tu mesero viene en camino."
  data-bill-label="Listo, en un momento te traemos la cuenta."
  data-empty-label="Agrega al menos un plato."
  data-no-table-label="Primero inicia tu mesa."
  data-error-label="No pudimos enviar el aviso. Revisa tu conexión e inténtalo otra vez."
  data-limit-label="El sistema de avisos está saturado por hoy. Por favor llama al mesero con la mano 🙋"
  data-confirm-waiter-title="¡Tu mesero ya va por ti!"
  data-confirm-waiter-body="Recibimos tu llamado. En un momento llega a la mesa {table}."
  data-confirm-bill-title="Tu cuenta va en camino"
  data-confirm-bill-body="Avisamos a tu mesero; te la lleva a la mesa {table}."
  data-confirm-start-title="¡Bienvenidos a la mesa!"
  data-confirm-start-body="El equipo ya recibió el aviso. Un mesero pronto te atenderá."
  data-confirm-ack-title="¡Tu mesero ya te vio!"
  data-confirm-ack-body="Va directo a la mesa {table}."
  data-no-extras-label="sin extras"
>
  <p data-toast popover="manual" role="status" class="inset-x-0 top-auto bottom-[max(6.5rem,calc(env(safe-area-inset-bottom)+5.5rem))] m-0 mx-auto w-fit max-w-[calc(100vw-2rem)] rounded-full border-0 bg-on-surface px-4 py-2.5 text-center text-base font-medium text-white shadow-xl md:max-w-md"></p>

  <div data-confirm hidden role="status" aria-live="polite" class="mx-auto mb-2 flex max-w-xl items-center gap-3 rounded-[22px] bg-[#2E7D4F] p-3.5 text-white shadow-2xl ring-1 ring-white/20">
    <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-white text-2xl" aria-hidden="true" data-confirm-icon>🏃</span>
    <span class="flex min-w-0 flex-1 flex-col">
      <strong class="text-lg font-bold leading-tight" data-confirm-title></strong>
      <span class="text-sm font-medium text-white/90" data-confirm-body></span>
    </span>
    <button type="button" commandfor="order-list" command="--dismiss" class="inline-flex size-10 shrink-0 items-center justify-center rounded-full hover:bg-white/15" aria-label="Cerrar"><span class="inline-flex size-4" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
  </div>

  <div data-bar class="mx-auto grid max-w-md grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1.35fr)] items-stretch gap-1 rounded-[18px] bg-white/95 p-1 text-on-surface shadow-[0_12px_32px_-8px_rgb(22_52_61/0.35)] ring-1 ring-on-surface/10 backdrop-blur-md">
    <button type="button" commandfor="order-list" command="--call" data-reason="mesero" data-call-button class="group/waiter inline-flex h-11 min-w-0 flex-col items-center justify-center gap-px rounded-[14px] bg-surface-secondary px-1 text-[0.75rem] leading-none font-semibold motion-safe:transition-colors motion-safe:duration-300 hover:bg-surface-secondary disabled:opacity-60 data-[state=sent]:bg-[#2E7D4F] data-[state=sent]:text-white data-[state=ack]:bg-[#2E7D4F] data-[state=ack]:text-white">
      <span data-bell aria-hidden="true" class="inline-block text-[0.9375rem] leading-none origin-top group-data-[state=sent]/waiter:hidden group-data-[state=ack]/waiter:hidden">🔔</span>
      <span aria-hidden="true" class="hidden text-[0.9375rem] leading-none group-data-[state=sent]/waiter:inline group-data-[state=ack]/waiter:inline">✓</span>
      <span class="truncate group-data-[state=sent]/waiter:hidden group-data-[state=ack]/waiter:hidden">Mesero</span>
      <span class="hidden truncate group-data-[state=sent]/waiter:inline group-data-[state=ack]/waiter:inline">En camino</span>
    </button>
    <button type="button" commandfor="order-list" command="--call" data-reason="cuenta" data-call-button class="group/bill inline-flex h-11 min-w-0 flex-col items-center justify-center gap-px rounded-[14px] bg-surface-secondary px-1 text-[0.75rem] leading-none font-semibold motion-safe:transition-colors hover:bg-surface-secondary disabled:opacity-60 data-[state=sent]:bg-[#2E7D4F] data-[state=sent]:text-white data-[state=ack]:bg-[#2E7D4F] data-[state=ack]:text-white">
      <span aria-hidden="true" class="text-[0.9375rem] leading-none group-data-[state=sent]/bill:hidden group-data-[state=ack]/bill:hidden">🧾</span>
      <span aria-hidden="true" class="hidden text-[0.9375rem] leading-none group-data-[state=sent]/bill:inline group-data-[state=ack]/bill:inline">✓</span>
      <span class="truncate">Pedir cuenta</span>
    </button>
    <button type="button" commandfor="order-dialog" command="show-modal" class="inline-flex h-11 min-w-0 items-center justify-center gap-1.5 rounded-[14px] bg-on-surface px-2 text-[0.875rem] font-semibold text-white hover:bg-on-surface/90">
      <span class="truncate">Mi pedido</span>
      <span class="inline-flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full bg-accent-soft px-1 text-xs font-bold text-on-surface" data-count>0</span>
    </button>
  </div>

  <s-dialog>
    <dialog id="order-dialog" aria-labelledby="order-dialog-title" class="m-0 mt-auto max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:max-w-lg md:rounded-[28px]">
      <div class="flex max-h-[92svh] flex-col">
        <div class="mx-auto mt-2.5 h-1.5 w-12 rounded-full bg-on-surface/15 md:hidden" aria-hidden="true"></div>
        <div class="flex items-center justify-between gap-4 px-5 pb-3 pt-3 md:pt-5">
          <div class="min-w-0">
            <h2 id="order-dialog-title" class="font-heading text-[1.75rem] leading-none">Mi pedido</h2>
            <p class="mt-1.5 flex flex-wrap items-center gap-2 text-sm text-on-surface/75">
              <span class="inline-flex items-center rounded-full bg-on-surface px-2.5 py-0.5 text-sm font-semibold text-white">Código de mesa <span class="ms-1" data-session-table></span></span>
              <span><span data-count>0</span> platos</span>
            </p>
          </div>
          <button type="button" commandfor="order-dialog" command="close" class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-surface-secondary hover:bg-border" aria-label="Cerrar"><span class="inline-flex size-5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M18 6L6 18M6 6l12 12"/>
</svg>
</span></button>
        </div>
        <div class="flex-1 overflow-y-auto overscroll-contain px-4 pb-4">
          <div class="rounded-[22px] bg-white p-6 text-center ring-1 ring-on-surface/10 in-data-[has-items=true]:hidden">
            <p class="text-3xl" aria-hidden="true">🍽️</p>
            <p class="mt-2 text-base font-semibold">Tu pedido está vacío</p>
            <p class="mt-1 text-sm text-on-surface/75">Aún no has agregado platos. Toca cualquier plato de la carta para empezar.</p>
          </div>
          <ul role="list" data-items class="flex flex-col gap-2.5"></ul>
          <template data-item-template>
            <li class="flex gap-3.5 rounded-[22px] bg-white p-3 shadow-[0_1px_2px_rgb(22_52_61/0.05),0_10px_24px_-18px_rgb(22_52_61/0.4)] ring-1 ring-on-surface/6">
              <button type="button" commandfor="order-list" command="--open" class="group/item relative size-[4.75rem] shrink-0 overflow-hidden rounded-[18px] bg-surface-secondary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent" aria-label="Ver o cambiar">
                <img data-item-image alt="" width="160" height="160" loading="lazy" class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 group-hover/item:scale-105">
              </button>
              <div class="flex min-w-0 flex-1 flex-col justify-between gap-2">
                <button type="button" commandfor="order-list" command="--open" class="flex min-w-0 flex-col text-start focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                  <span class="text-base font-semibold leading-snug text-on-surface" data-item-title></span>
                  <span class="mt-0.5 whitespace-normal break-words text-[0.8125rem] leading-snug text-on-surface/65" data-item-meta></span>
                </button>
                <div class="flex items-center justify-between gap-2">
                  <button type="button" commandfor="order-list" command="--open" class="inline-flex h-8 items-center gap-1 rounded-full bg-surface-secondary px-3 text-[0.8125rem] font-semibold text-accent-deep hover:bg-surface-secondary"><span aria-hidden="true">✎</span>Cambiar</button>
                  <div class="inline-flex h-9 items-center rounded-full ring-1 ring-on-surface/15">
                    <button type="button" commandfor="order-list" command="--dec" class="inline-flex size-9 items-center justify-center rounded-full text-on-surface hover:bg-surface-secondary" aria-label="Quitar uno"><span class="inline-flex size-3.5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14"/>
</svg>
</span></button>
                    <span class="min-w-6 text-center text-base font-bold tabular-nums" data-item-qty></span>
                    <button type="button" commandfor="order-list" command="--inc" class="inline-flex size-9 items-center justify-center rounded-full bg-on-surface text-white hover:bg-on-surface/90" aria-label="Agregar uno"><span class="inline-flex size-3.5" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></button>
                  </div>
                </div>
              </div>
            </li>
          </template><section class="mt-5 border-t border-on-surface/10 pt-4" aria-labelledby="pair-title">
              <h3 id="pair-title" data-brand-copy="pairTitle" class="text-base font-semibold leading-tight text-on-surface">Acompáñalo con</h3>
              <p data-brand-copy="pairDescription" class="mt-0.5 text-[0.8125rem] text-on-surface/65">Lo que mejor marida con tu selección.</p>
              <div class="-mx-4 mt-2.5 flex snap-x gap-2 overflow-x-auto px-4 pb-1 [scrollbar-width:none]"><button type="button" data-pair-dish-name="Vino blanco de la casa" commandfor="dish-s13" command="show-modal" class="flex w-[13.5rem] shrink-0 snap-start items-center gap-2.5 rounded-[16px] bg-white p-2 text-start text-on-surface ring-1 ring-on-surface/8 hover:ring-on-surface/25">
                    <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-vino-blanco.jpg" loading="lazy" alt="" sizes="48px" class="size-12 shrink-0 rounded-[12px] object-cover" width="600" height="600">
                    <span class="flex min-w-0 flex-1 flex-col">
                      <span class="truncate text-sm font-semibold leading-snug">Vino blanco de la casa</span>
                      <span class="text-[0.8125rem] tabular-nums text-on-surface/65">$140</span>
                    </span>
                    <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-surface-secondary text-on-surface" aria-hidden="true"><span class="inline-flex size-3"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </button><button type="button" data-pair-dish-name="Vino tinto de la casa" commandfor="dish-s14" command="show-modal" class="flex w-[13.5rem] shrink-0 snap-start items-center gap-2.5 rounded-[16px] bg-white p-2 text-start text-on-surface ring-1 ring-on-surface/8 hover:ring-on-surface/25">
                    <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-vino-tinto.jpg" loading="lazy" alt="" sizes="48px" class="size-12 shrink-0 rounded-[12px] object-cover" width="600" height="600">
                    <span class="flex min-w-0 flex-1 flex-col">
                      <span class="truncate text-sm font-semibold leading-snug">Vino tinto de la casa</span>
                      <span class="text-[0.8125rem] tabular-nums text-on-surface/65">$150</span>
                    </span>
                    <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-surface-secondary text-on-surface" aria-hidden="true"><span class="inline-flex size-3"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </button><button type="button" data-pair-dish-name="Spritz mediterráneo" commandfor="dish-s12" command="show-modal" class="flex w-[13.5rem] shrink-0 snap-start items-center gap-2.5 rounded-[16px] bg-white p-2 text-start text-on-surface ring-1 ring-on-surface/8 hover:ring-on-surface/25">
                    <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-spritz.jpg" loading="lazy" alt="" sizes="48px" class="size-12 shrink-0 rounded-[12px] object-cover" width="600" height="600">
                    <span class="flex min-w-0 flex-1 flex-col">
                      <span class="truncate text-sm font-semibold leading-snug">Spritz mediterráneo</span>
                      <span class="text-[0.8125rem] tabular-nums text-on-surface/65">$160</span>
                    </span>
                    <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-surface-secondary text-on-surface" aria-hidden="true"><span class="inline-flex size-3"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </button><button type="button" data-pair-dish-name="Limonada de hierbabuena" commandfor="dish-s11" command="show-modal" class="flex w-[13.5rem] shrink-0 snap-start items-center gap-2.5 rounded-[16px] bg-white p-2 text-start text-on-surface ring-1 ring-on-surface/8 hover:ring-on-surface/25">
                    <img src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" data-src="__IMG__mar-limonada.jpg" loading="lazy" alt="" sizes="48px" class="size-12 shrink-0 rounded-[12px] object-cover" width="600" height="600">
                    <span class="flex min-w-0 flex-1 flex-col">
                      <span class="truncate text-sm font-semibold leading-snug">Limonada de hierbabuena</span>
                      <span class="text-[0.8125rem] tabular-nums text-on-surface/65">$75</span>
                    </span>
                    <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-surface-secondary text-on-surface" aria-hidden="true"><span class="inline-flex size-3"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-full">
  <path d="M5 12h14M12 5v14"/>
</svg>
</span></span>
                  </button></div>
            </section></div>
        <div class="flex flex-col gap-2 border-t border-on-surface/10 bg-surface px-4 pb-[max(1rem,env(safe-area-inset-bottom))] pt-3">
          <button type="button" commandfor="order-list" command="--send" class="button-primary inline-flex h-13 items-center justify-center gap-2 rounded-button px-5 text-base font-bold disabled:opacity-60">Enviar pedido al mesero <span class="inline-flex h-7 min-w-7 items-center justify-center rounded-full bg-white/20 px-2 text-sm" data-count>0</span></button>
          <div class="flex items-center justify-between gap-2">
            <button type="button" commandfor="order-list" command="--call" data-reason="mesero" class="h-11 rounded-full px-3 text-sm font-semibold text-on-surface ring-1 ring-on-surface/20 hover:bg-surface-secondary">🔔 Solicitar mesero</button>
            <button type="button" commandfor="order-list" command="--clear" class="h-11 px-3 text-sm font-medium text-on-surface/75 underline-offset-4 hover:underline in-data-[has-items=false]:invisible">Vaciar lista</button>
          </div>
        </div>
      </div>
    </dialog>
  </s-dialog>

  <s-dialog>
    <dialog id="dish-choice" aria-labelledby="dish-choice-title" class="m-auto w-[min(26rem,calc(100%-2rem))] max-w-none rounded-[26px] bg-surface p-0 text-on-surface shadow-2xl backdrop:bg-ink-deep/70 backdrop:backdrop-blur-sm">
      <div class="flex flex-col gap-4 p-5">
        <div>
          <p class="text-sm font-semibold uppercase tracking-[0.12em] text-interactive">Ya está en tu pedido</p>
          <h2 id="dish-choice-title" class="mt-1 font-heading text-2xl leading-tight" data-choice-title></h2>
          <p class="mt-1 text-base text-on-surface/80">¿Quieres cambiar ese plato o agregarlo como otro plato aparte?</p>
        </div>
        <dl class="grid gap-2 text-sm">
          <div class="rounded-[14px] bg-surface-secondary p-3"><dt class="font-semibold text-on-surface/70">Lo que ya tienes</dt><dd class="mt-0.5 text-base" data-choice-before></dd></div>
          <div class="rounded-[14px] bg-accent-soft/30 p-3 ring-1 ring-accent-soft"><dt class="font-semibold text-accent-deep">Con los cambios nuevos</dt><dd class="mt-0.5 text-base font-semibold" data-choice-after></dd></div>
        </dl>
        <div class="grid gap-2">
          <button type="button" commandfor="order-list" command="--replace" class="h-14 rounded-full bg-[#2E7D4F] text-base font-bold text-white shadow-[0_6px_18px_rgba(46,125,79,0.3)] hover:bg-[#256A42] active:scale-[0.98]">Modificar mi plato</button>
          <button type="button" commandfor="order-list" command="--add-new" class="h-14 rounded-full bg-white text-base font-semibold text-on-surface ring-2 ring-on-surface/15 hover:bg-surface-secondary active:scale-[0.98]">Es otro plato, agregarlo</button>
          <button type="button" commandfor="dish-choice" command="close" class="h-11 text-sm font-medium text-on-surface/75 underline-offset-4 hover:underline">Cancelar</button>
        </div>
      </div>
    </dialog>
  </s-dialog>
  <s-dialog>
    <dialog id="offer-dialog" aria-labelledby="offer-title" class="m-auto max-h-[90svh] w-[calc(100vw_-_2rem)] max-w-[25rem] overflow-y-auto rounded-[24px] bg-surface p-0 text-on-surface shadow-2xl ring-1 ring-white/60 backdrop:bg-ink-deep/55">
      <div class="flex flex-col gap-3 p-4 sm:p-5">
        <div class="flex items-start justify-between gap-3">
          <div class="min-w-0">
            <p class="text-xs font-semibold text-support">Una sugerencia de tu equipo</p>
            <h2 id="offer-title" data-offer-title class="mt-1 break-words font-heading text-2xl leading-tight"></h2>
          </div>
          <button type="button" commandfor="offer-dialog" command="close" class="inline-flex size-10 shrink-0 items-center justify-center rounded-full bg-white text-on-surface ring-1 ring-on-surface/10" aria-label="Cerrar sugerencia">×</button>
        </div>
        <div data-offer-image hidden class="max-h-[11rem] overflow-hidden rounded-[16px] bg-white"></div>
        <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
          <p data-offer-message class="min-w-0 flex-1 text-sm leading-relaxed text-on-surface/80"></p>
          <p data-offer-price hidden class="shrink-0 text-sm font-bold text-interactive"></p>
        </div>
        <p class="text-xs text-on-surface/60">Puedes ver sus opciones antes de agregarlo a tu pedido.</p>
        <div class="grid grid-cols-2 gap-2">
          <button type="button" commandfor="order-list" command="--offer-order" class="min-h-11 rounded-full bg-on-surface px-3 text-sm font-bold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">Pedir este plato</button>
          <button type="button" commandfor="order-list" command="--call" data-reason="mesero" data-call-button class="min-h-11 rounded-full bg-white px-3 text-sm font-semibold text-on-surface ring-1 ring-on-surface/15 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">Llamar al mesero</button>
        </div>
        <button type="button" commandfor="offer-dialog" command="close" class="min-h-10 text-sm font-medium text-on-surface/65 underline underline-offset-4">Ahora no</button>
      </div>
    </dialog>
  </s-dialog>
</order-list>
<script type="offline/module" data-asset="s-dialog.js"></script>
<script type="offline/module" data-asset="dish-sheet.js"></script>
<script type="offline/module" data-asset="order-list.js"></script><menu-tour id="menu-tour" hidden class="fixed inset-0 z-[70] block [&[hidden]]:hidden" role="dialog" aria-modal="true" aria-labelledby="menu-tour-title">
  <ol class="hidden" data-for="client">
    <li data-step data-target="#carta [role='tablist']" data-title="¡Bienvenidos a la mesa {table}!" data-body="Explora la carta por categorías: entradas, ceviches, del mar, bebidas y más."></li>
    <li data-step data-target="#carta [role='tabpanel']:not([hidden]) li > button" data-title="Toca un plato" data-body="Mira sus fotos, elige aderezos y agrégalo a tu pedido."></li>
    <li data-step data-target="[data-call-button][data-reason='mesero']" data-title="¿Necesitas algo?" data-body="Llama a tu mesero con un toque. Te avisamos cuando va en camino."></li>
    <li data-step data-target="[data-call-button][data-reason='cuenta']" data-title="Pide la cuenta" data-body="Cuando terminen, pide la cuenta desde aquí sin esperar."></li>
    <li data-step data-target="#order-list [commandfor='order-dialog'][command='show-modal']" data-title="Tu pedido" data-body="Revisa, cambia aderezos y envíalo al mesero cuando estén listos."></li>
  </ol>
  <ol class="hidden" data-for="waiter">
    <li data-step data-target="#waiter-app h1" data-title="Tu turno empieza aquí" data-body="Este tablero reúne las mesas de la sala. El botón Sonido activa avisos audibles en este dispositivo; la sesión se cierra con Salir."></li>
    <li data-step data-target="#waiter-app [data-bubbles]" data-title="Lee el estado de la sala" data-body="Los indicadores resumen mesas libres, ocupadas y pendientes. Toca una mesa para consultar comensales, estado y pedido antes de atenderla."></li>
    <li data-step data-target="#waiter-app [data-zones]" data-title="Filtra por zona" data-body="Elige terraza, salón o barra para encontrar una mesa más rápido. Todas vuelve a mostrar el plano completo."></li>
    <li data-step data-target="#waiter-app [data-grid]" data-title="Abre la ficha de una mesa" data-body="Revisa el tiempo, los comensales y lo que han pedido. Usa las acciones de la ficha para actualizar la atención y liberar la mesa cuando el servicio termine."></li>
    <li data-step data-target="#waiter-app [data-alerts]" data-title="Resuelve pedidos y llamados" data-body="Aquí se ordenan los pedidos nuevos, las llamadas al mesero y las solicitudes de cuenta. Después de atender un aviso, márcalo como atendido para quitarlo de pendientes."></li>
    <li data-step data-target="#waiter-app [commandfor='waiter-calendar'][command='show-modal']" data-title="Consulta y registra reservas" data-body="En Reservas revisa quién llega, cuántos son y a qué hora; registra una nueva o actualiza su estado cuando lleguen."></li>
    <li data-step data-target="#waiter-app h1" data-title="Vuelve a este recorrido cuando quieras" data-body="El botón ¿Cómo funciona? lo abre de nuevo. Los permisos de administrador requieren entrar por separado con un perfil autorizado."></li>
  </ol>
  <ol class="hidden" data-for="admin">
    <li data-step data-target="#admin-live h2" data-title="Supervisa la sala en vivo" data-body="Consulta las mesas y sus estados. Abre una ficha para revisar el servicio en curso y detectar rápidamente dónde hace falta apoyo."></li>
    <li data-step data-target="#admin-panel [data-bubbles]" data-title="Interpreta los indicadores" data-body="Los contadores resumen mesas libres y ocupadas. Los filtros y el plano ayudan a localizar una mesa sin recorrer toda la lista."></li>
    <li data-step data-target="#admin-panel [data-alerts]" data-title="Da seguimiento a los avisos" data-body="Pedidos nuevos, llamados y solicitudes de cuenta aparecen en Por atender. Revisa quién los atendió y confirma que no queden pendientes."></li>
    <li data-step data-target="#admin-team h2" data-title="Coordina al personal" data-body="Consulta la actividad y los tiempos de respuesta. En Carta y configuración → Meseros puedes crear perfiles con PIN, asignar un rol o desactivar un acceso."></li>
    <li data-step data-target="#admin-panel [commandfor='admin-calendar'][command='show-modal']" data-title="Gestiona las reservas" data-body="Revisa llegadas, registra reservas y consulta sus estados. La configuración de reservas permite ajustar anticipación y tolerancia."></li>
    <li data-step data-target="#admin-day h2" data-title="Cierra la jornada con control" data-body="Revisa pedidos, mesas atendidas, respuesta y estancia antes de cerrar. El cierre guarda las métricas y libera las mesas para la siguiente jornada."></li>
    <li data-step data-target="[data-tour-catalog]" data-title="Edita todos los platos de la base" data-body="Abre Carta y configuración → Platos. Cada registro tiene Editar para cambiar foto, nombre, precio, categorías, alérgenos, combinaciones, extras y opciones; también puedes ocultarlo o eliminarlo."></li>
    <li data-step data-target="[data-tour-qr]" data-title="Genera e imprime los QR correctos" data-body="Si dejas vacía la URL base, se usa esta misma dirección: local en desarrollo o tu dominio al publicar. Si usas otro dominio, escríbelo aquí; el QR agrega el código de cada mesa y guarda la dirección en la base de datos."></li>
  </ol>
  <div class="absolute inset-0 bg-ink-deep/70 has-[~[data-tour-spot]:not([hidden])]:bg-transparent"></div>
  <div data-tour-spot hidden class="pointer-events-none fixed shadow-[0_0_0_9999px_rgba(12,33,39,0.72)] ring-[3px] ring-accent-soft motion-safe:transition-all motion-safe:duration-300"></div>
  <div data-tour-card class="fixed flex flex-col gap-3 rounded-[22px] bg-white p-4 text-on-surface shadow-2xl motion-safe:transition-[top,bottom,left] motion-safe:duration-300">
    <div class="flex items-center justify-between gap-3">
      <div class="flex items-center gap-1.5" aria-hidden="true"><span data-tour-dot class="h-1.5 w-1.5 rounded-full bg-on-surface/20 data-[active=true]:w-5 data-[active=true]:bg-accent motion-safe:transition-all"></span><span data-tour-dot class="h-1.5 w-1.5 rounded-full bg-on-surface/20 data-[active=true]:w-5 data-[active=true]:bg-accent motion-safe:transition-all"></span><span data-tour-dot class="h-1.5 w-1.5 rounded-full bg-on-surface/20 data-[active=true]:w-5 data-[active=true]:bg-accent motion-safe:transition-all"></span><span data-tour-dot class="h-1.5 w-1.5 rounded-full bg-on-surface/20 data-[active=true]:w-5 data-[active=true]:bg-accent motion-safe:transition-all"></span><span data-tour-dot class="h-1.5 w-1.5 rounded-full bg-on-surface/20 data-[active=true]:w-5 data-[active=true]:bg-accent motion-safe:transition-all"></span><span data-tour-dot class="h-1.5 w-1.5 rounded-full bg-on-surface/20 data-[active=true]:w-5 data-[active=true]:bg-accent motion-safe:transition-all"></span><span data-tour-dot class="h-1.5 w-1.5 rounded-full bg-on-surface/20 data-[active=true]:w-5 data-[active=true]:bg-accent motion-safe:transition-all"></span><span data-tour-dot class="h-1.5 w-1.5 rounded-full bg-on-surface/20 data-[active=true]:w-5 data-[active=true]:bg-accent motion-safe:transition-all"></span></div>
      <span data-tour-count class="text-sm font-semibold text-on-surface/70 tabular-nums"></span>
    </div>
    <h2 id="menu-tour-title" data-tour-title class="font-heading text-2xl leading-tight"></h2>
    <p data-tour-body class="text-base leading-snug text-on-surface/85"></p>
    <div class="flex items-center justify-between gap-2 pt-1">
      <button type="button" commandfor="menu-tour" command="--skip" class="h-11 rounded-full px-3 text-sm font-semibold text-on-surface/70 underline underline-offset-4 in-data-[last=true]:invisible">Saltar</button>
      <div class="flex items-center gap-2">
        <button type="button" commandfor="menu-tour" command="--back" class="inline-flex size-11 items-center justify-center rounded-full bg-on-surface/[0.07] text-xl in-data-[first=true]:hidden" aria-label="Anterior">‹</button>
        <button type="button" data-tour-next commandfor="menu-tour" command="--next" class="h-11 rounded-full bg-on-surface px-5 text-base font-semibold text-white"><span class="in-data-[last=true]:hidden">Siguiente →</span><span data-tour-finish class="hidden in-data-[last=true]:inline">¡Listo, a pedir!</span></button>
      </div>
    </div>
  </div>
</menu-tour>
<script type="offline/module" data-asset="menu-tour.js"></script>

</main>


<div
  aria-live="polite"
  aria-atomic="true"
  class="sr-only"
  id="sr-announcer"
  data-added-message="Agregado al carrito"
  data-removed-message="Artículo eliminado del carrito"
  data-updated-message="Carrito actualizado"
  data-update-error="No se pudo actualizar el carrito. Vuelve a intentarlo."
  data-refresh-error="El carrito se actualizó, pero es posible que la pantalla no esté al día. Actualiza la página para ver el carrito más reciente."
></div>

<s-notification position="bottom-right" duration="5000" class="fixed top-auto inset-s-auto flex-col-reverse z-50 flex gap-3 w-notification-width pointer-events-none inset-be-[max(1.5rem,var(--safe-area-inset-bottom))] inset-e-[max(1.5rem,var(--safe-area-inset-inline-end))]" data-dismiss-label="Descartar"></s-notification>
<script type="offline/module" data-asset="s-notification.js"></script>






<script type="offline/source" data-name="staff-login.js">
import { publish, subscribe } from '@theme/live';
import { setCurrentWaiter, initials } from '@theme/staff-store';

/**
 * Entrada con PIN para el personal.
 * data-role="waiter": solo perfiles de mesero entran a la vista de meseros.
 * data-role="admin": solo perfiles administradores con PIN validado por el servidor.
 * Los meseros avisan su presencia al administrador: "hello" al entrar, "ping" cada 10 minutos, "bye" al salir;
 * si el administrador manda "kick", la sesión se cierra en ese equipo.
 */
const SESSION_HOURS = 16;
// Señal "sigo conectado" cada 10 min; se conserva en MySQL para todos los dispositivos.
const PING_EVERY = 600000;
// Al cambiar de app/pestaña avisa como mucho cada 3 min.
const VISIBILITY_GAP = 180000;
const KICKED_KEY = 'mesa-dorada:kicked';

class StaffLogin extends HTMLElement {
  #ac = null;
  #profiles = [];
  #pick = null;
  #pin = '';
  #session = null;
  #ping = 0;
  #lastPing = 0;
  #closeKick = null;
  #busy = false;

  get #role() { return this.dataset.role === 'admin' ? 'admin' : 'waiter'; }
  get #key() { return `mesa-dorada:auth:${this.#role}`; }
  get #teamTopic() { return `${this.dataset.topic}-equipo`; }
  get #pulseTopic() { return `${this.dataset.topic}-pulso`; }

  connectedCallback() {
    this.#ac = new AbortController();
    const opts = { signal: this.#ac.signal };
    this.addEventListener('command', (event) => this.#onCommand(event), opts);
    this.addEventListener('click', (event) => this.#onPasswordToggle(event), opts);
    this.addEventListener('input', (event) => this.#onPasswordInput(event), opts);
    this.addEventListener('mesa:db-login', () => this.#check(), opts);
    window.addEventListener('mesa:staff-logout', (event) => {
      if (event.detail?.role === this.#role) this.#logout();
    }, opts);
    document.addEventListener('keydown', (event) => this.#onKey(event), opts);
    document.addEventListener('visibilitychange', () => { if (Date.now() - this.#lastPing > VISIBILITY_GAP) this.#sendPing(); }, opts);
    // Al cerrar la pestaña o la app, el administrador lo ve como "Cerró la app" (la sesión sigue para cuando vuelva).
    window.addEventListener('pagehide', () => {
      if (this.#role !== 'waiter' || !this.#session) return;
      publish(this.#teamTopic, { t: 'bye', waiter: this.#session.id, closed: true }, { keepalive: true }).catch(() => {});
    }, opts);
    this.#loadPeople();
    this.#check(true);
  }

  disconnectedCallback() {
    this.#ac?.abort();
    this.#stopPresence();
  }

  /** Personas que pueden entrar en esta vista. */
  #people() {
    return this.#role === 'admin'
      ? this.#profiles.filter((member) => member.role === 'admin')
      : this.#profiles.filter((member) => member.role === 'waiter');
  }

  #readSession() {
    try {
      const session = JSON.parse(window.localStorage.getItem(this.#key) || 'null');
      if (!session?.id || !session.at) return null;
      const legacyDbId = String(session.id).match(/^db-(\d+)$/)?.[1];
      const dbId = Number(session.dbId || legacyDbId);
      if (!session.dbUser || !dbId) return null;
      const started = new Date(session.at);
      const now = new Date();
      if (now - started > SESSION_HOURS * 3600000 || started.toDateString() !== now.toDateString()) return null;
      const allowedRoles = this.#role === 'admin' ? ['admin', 'superadmin'] : ['waiter'];
      if (!allowedRoles.includes(session.role)) return null;
      return { ...session, dbId };
    } catch {
      return null;
    }
  }

  /** Revisa si hay sesión válida; si no, muestra la entrada. */
  async #check(first = false) {
    document.querySelectorAll(`[data-logout-for="${this.id}"]`).forEach((node) => { node.hidden = false; });
    const session = this.#readSession();
    if (!session) {
      this.#lock();
      return;
    }
    try {
      const response = await fetch('api.php?action=me', { credentials: 'same-origin' });
      const result = await response.json();
      const allowedRoles = this.#role === 'admin' ? ['admin', 'superadmin'] : ['waiter'];
      if (!response.ok || !result.user || Number(result.user.id) !== session.dbId || !allowedRoles.includes(result.user.role)) {
        throw new Error('Tu sesión venció. Ingresa de nuevo con tu PIN.');
      }
      const verified = {
        ...session,
        name: result.user.name,
        role: result.user.role,
        color: result.user.color,
        mustChangePin: Boolean(result.user.must_change_pin),
      };
      if (!this.#session || this.#session.dbId !== verified.dbId || this.#session.mustChangePin !== verified.mustChangePin) {
        window.localStorage.setItem(this.#key, JSON.stringify(verified));
        this.#unlock(verified, first);
      }
    } catch (error) {
      window.localStorage.removeItem(this.#key);
      this.#lock(error instanceof Error ? error.message : 'No se pudo validar la sesión. Ingresa de nuevo.');
    }
  }

  #unlock(session, announce) {
    this.#session = session;
    this.dataset.locked = 'false';
    if (session) setCurrentWaiter(session.id);
    if (this.#role === 'waiter' && session) {
      this.#startPresence(session, announce);
    }
    window.dispatchEvent(new CustomEvent('mesa:session', {
      detail: {
        role: this.#role,
        accountRole: session?.role || '',
        id: session?.id || '',
        mustChangePin: Boolean(session?.mustChangePin),
      },
    }));
  }

  async #loadPeople() {
    const message = this.querySelector('[data-login-msg]');
    try {
      const response = await fetch(`api.php?action=staff_profiles&role=${this.#role}`, { credentials: 'same-origin' });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'No se pudieron cargar los perfiles.');
      this.#profiles = Array.isArray(result.profiles) ? result.profiles : [];
      this.#renderPeople();
      if (message) {
        message.textContent = '';
        message.hidden = true;
      }
    } catch (error) {
      this.#profiles = [];
      this.#renderPeople();
      if (message) {
        message.textContent = error instanceof Error ? error.message : 'No se pudieron cargar los perfiles de la base de datos.';
        message.hidden = false;
      }
    }
  }

  #lock(message = '') {
    const wasOpen = this.dataset.locked === 'false';
    this.#stopPresence();
    if (this.#role === 'waiter' || this.#session) setCurrentWaiter('');
    this.#session = null;
    this.#pick = null;
    this.#pin = '';
    this.dataset.locked = 'true';
    const kicked = window.sessionStorage.getItem(KICKED_KEY);
    window.sessionStorage.removeItem(KICKED_KEY);
    const msg = this.querySelector('[data-login-msg]');
    if (msg) {
      msg.textContent = message || (kicked === 'close' ? this.dataset.labelClosed || '' : kicked ? this.dataset.labelKicked || '' : '');
      msg.hidden = !msg.textContent;
    }
    this.#renderPeople();
    this.#showStep('pick');
    if (wasOpen) window.dispatchEvent(new CustomEvent('mesa:session', {
      detail: { role: this.#role, accountRole: '', id: '' },
    }));
  }

  #renderPeople() {
    const list = this.querySelector('[data-people]');
    if (!list) return;
    const people = this.#people();
    list.replaceChildren(...people.map((member) => {
      const li = document.createElement('li');
      const button = document.createElement('button');
      button.type = 'button';
      button.setAttribute('commandfor', this.id);
      button.setAttribute('command', '--pick');
      button.dataset.member = member.id;
      button.className = 'flex w-full flex-col items-center gap-1.5 rounded-[18px] p-2 hover:bg-on-surface/5 focus-visible:outline-2 focus-visible:outline-accent';
      const badge = document.createElement('span');
      badge.className = 'inline-flex size-14 items-center justify-center rounded-full text-lg font-bold text-white shadow-sm';
      badge.style.backgroundColor = member.color || '#16343D';
      badge.textContent = initials(member.name);
      const name = document.createElement('span');
      name.className = 'max-w-full truncate text-sm font-semibold';
      name.textContent = member.name;
      button.append(badge, name);
      li.append(button);
      return li;
    }));
    const empty = this.querySelector('[data-people-empty]');
    if (empty) empty.hidden = people.length > 0;
  }

  #showStep(step) {
    this.querySelectorAll('[data-step]').forEach((node) => { node.hidden = node.dataset.step !== step; });
    this.#paintDots();
  }

  #paintDots(error = false) {
    const pinLength = Number(this.#pick?.pin_length);
    const size = Number.isInteger(pinLength) && pinLength >= 4 && pinLength <= 6 ? pinLength : 6;
    this.querySelectorAll('[data-dot]').forEach((dot, index) => {
      dot.hidden = index >= size;
      dot.dataset.filled = String(index < this.#pin.length);
    });
    const box = this.querySelector('[data-dots]');
    if (box) box.dataset.wrong = String(error);
    const wrong = this.querySelector('p[data-error]');
    if (wrong) wrong.hidden = !error;
  }

  #onKey(event) {
    if (this.dataset.locked !== 'true' || !this.#pick) return;
    if (/^[0-9]$/.test(event.key)) this.#press(event.key);
    else if (event.key === 'Backspace') this.#press('del');
    else if (event.key === 'Enter') this.#submit();
  }

  #press(key) {
    if (this.#busy) return;
    const pinLength = Number(this.#pick?.pin_length);
    if (!Number.isInteger(pinLength) || pinLength < 4 || pinLength > 6) return;
    if (key === 'del') this.#pin = this.#pin.slice(0, -1);
    else if (/^[0-9]$/.test(key) && this.#pin.length < 6) this.#pin += key;
    this.#paintDots();
    // Deja ver el último número antes de comprobar el PIN.
    if (this.#pin.length === pinLength) {
      this.#busy = true;
      window.setTimeout(() => { this.#busy = false; this.#submit(); }, 350);
    }
  }

  async #submit() {
    const member = this.#pick;
    if (!member) return;
    if (!/^\d{4,6}$/.test(this.#pin)) {
      this.#paintDots(true);
      return;
    }
    this.#busy = true;
    try {
      const response = await fetch('api.php?action=login', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ profile_id: member.id, pin: this.#pin, role: this.#role }),
      });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'No se pudo validar el PIN.');
      const session = {
        id: String(result.user.id),
        dbId: Number(result.user.id),
        name: result.user.name,
        role: result.user.role,
        color: result.user.color,
        mustChangePin: Boolean(result.user.must_change_pin),
        dbUser: true,
        at: new Date().toISOString(),
      };
      window.localStorage.setItem(this.#key, JSON.stringify(session));
      this.#unlock(session, true);
    } catch (error) {
      const msg = this.querySelector('[data-login-msg]');
      if (msg) {
        msg.textContent = error instanceof Error ? error.message : 'No se pudo conectar con el servidor.';
        msg.hidden = false;
      }
      this.#pin = '';
      this.#paintDots(true);
      this.#busy = false;
      return;
    }
    this.#busy = false;
  }

  async #onCommand(event) {
    const source = event.source;
    switch (event.command) {
      case '--pick': {
        const member = this.#people().find((profile) => String(profile.id) === String(source?.dataset.member || ''));
        if (!member) return;
        this.#pick = member;
        this.#pin = '';
        const badge = this.querySelector('[data-pin-badge]');
        if (badge) {
          badge.textContent = initials(member.name);
          badge.style.backgroundColor = member.color || '#16343D';
        }
        const name = this.querySelector('[data-pin-name]');
        if (name) name.textContent = member.name;
        this.#showStep('pin');
        const pinLength = Number(member.pin_length);
        if (!Number.isInteger(pinLength) || pinLength < 4 || pinLength > 6) {
          const error = this.querySelector('p[data-error]');
          if (error) {
            error.textContent = 'Este perfil no tiene un PIN válido. Pide al administrador que asigne uno de 4 a 6 dígitos.';
            error.hidden = false;
          }
        }
        break;
      }
      case '--key':
        this.#press(source?.dataset.key || '');
        break;
      case '--enter':
        this.#submit();
        break;
      case '--back':
        this.#pick = null;
        this.#pin = '';
        this.#showStep('pick');
        break;
      case '--logout':
        this.#logout();
        break;
    }
  }

  #onPasswordToggle(event) {
    const toggle = event.target.closest('[data-toggle-password]');
    if (!toggle || !this.contains(toggle)) return;
    const input = document.getElementById(toggle.getAttribute('aria-controls') || '');
    if (!(input instanceof HTMLInputElement) || !this.contains(input)) return;
    const reveal = input.type === 'password';
    input.type = reveal ? 'text' : 'password';
    toggle.setAttribute('aria-pressed', String(reveal));
    toggle.setAttribute('aria-label', reveal ? 'Ocultar contraseña' : 'Mostrar contraseña');
    const openEye = toggle.querySelector('[data-eye-open]');
    const closedEye = toggle.querySelector('[data-eye-closed]');
    if (openEye) openEye.hidden = reveal;
    if (closedEye) closedEye.hidden = !reveal;
  }

  #onPasswordInput(event) {
    const input = event.target;
    if (!(input instanceof HTMLInputElement) || input.id !== 'superadmin-new-password') return;
    const requirement = input.form?.querySelector('[data-password-requirement]');
    if (!requirement) return;
    const valid = input.value.length >= 12 && input.value.length <= 128;
    requirement.dataset.valid = String(valid);
    requirement.classList.toggle('text-[#8F2E10]', !valid);
    requirement.classList.toggle('text-[#2E7D4F]', valid);
    requirement.querySelector('[data-requirement-invalid]').hidden = valid;
    requirement.querySelector('[data-requirement-valid]').hidden = !valid;
    requirement.querySelector('[data-requirement-text]').textContent = valid
      ? 'Contraseña válida: cumple con el mínimo de 12 caracteres.'
      : 'Debe tener entre 12 y 128 caracteres.';
  }

  async #logout(kicked = false) {
    const session = this.#session;
    if (this.#role === 'waiter' && session && !kicked) publish(this.#teamTopic, { t: 'bye', waiter: session.id }).catch(() => {});
    const logoutRequest = session?.dbUser
      ? fetch('api.php?action=logout', { method: 'POST', credentials: 'same-origin' }).then(async (response) => {
        let result;
        try { result = await response.json(); }
        catch { throw new Error('El servidor no confirmó el cierre de sesión.'); }
        if (!response.ok) throw new Error(result.error || 'El servidor no pudo cerrar la sesión.');
      })
      : Promise.resolve();
    window.localStorage.removeItem(this.#key);
    if (kicked) window.sessionStorage.setItem(KICKED_KEY, kicked === 'close' ? 'close' : '1');
    this.#lock();
    try {
      await logoutRequest;
    } catch (error) {
      console.error('MENU: no se pudo cerrar la sesión en el servidor.', error);
      const message = this.querySelector('[data-login-msg]');
      if (message) {
        message.textContent = 'Se cerró en este dispositivo, pero el servidor no confirmó la salida. Comprueba la conexión e inténtalo otra vez.';
        message.hidden = false;
      }
    }
  }

  /** Presencia del mesero para el administrador. */
  #startPresence(session, announce) {
    this.#stopPresence();
    publish(this.#teamTopic, { t: 'hello', waiter: session.id, resume: !announce }).catch(() => {});
    this.#sendPing();
    this.#ping = window.setInterval(() => this.#sendPing(), PING_EVERY);
    const since = Math.floor(Math.max(Date.parse(session.at) || 0, Date.now() - 12 * 3600000) / 1000);
    this.#closeKick = subscribe(this.#teamTopic, (event) => {
      if (event.t === 'kick' && (event.waiter === '*' || event.waiter === this.#session?.id) && Date.parse(event.at) > Date.parse(this.#session?.at || '') ) this.#logout(event.waiter === '*' ? 'close' : true);
    }, () => {}, String(since));
  }

  #stopPresence() {
    window.clearInterval(this.#ping);
    this.#ping = 0;
    this.#closeKick?.();
    this.#closeKick = null;
  }

  #sendPing() {
    if (this.#role !== 'waiter' || !this.#session) return;
    this.#lastPing = Date.now();
    publish(this.#pulseTopic, { t: 'ping', waiter: this.#session.id, visible: document.visibilityState === 'visible' }).catch(() => {});
  }
}

if (!customElements.get('staff-login')) customElements.define('staff-login', StaffLogin);

</script>
<script type="offline/source" data-name="res-calendar.js">
import { loadBook, resSettings, dayKey, entryState, OPEN_STATES, bookableDays } from '@theme/res-store';
import { loadLayout, allTables, readReservationForm, clearReservationForm, fillDaySelect, waiterById, timeLabel, durationLabel } from '@theme/staff-store';
import { publish } from '@theme/live';

/**
 * Gestor de reservas (meseros y administrador).
 * Izquierda (arriba en celular): calendario del mes. Derecha (abajo): reservas del día o "Todas", o el formulario.
 * data-mode="list" | "form" en el elemento cambia lo que se ve a la derecha.
 * - Días: semana pasada hasta el máximo permitido (Configuración > Reservas).
 * - Resumen que filtra: pending (proxima, reservada, reservaya, vencida) · arrived (llego) · missed (noshow) · cancelled.
 * - "Por llegar" (abiertas) arriba y "Resueltas" en un bloque plegable.
 * - Cada reserva: hora (y a. m./p. m.), mesa, nombre, personas, teléfono, quién la tomó, qué pasó
 *   (faltan…, llegaron a las…, estuvieron 1 h 20 min…) y botones Llegó / No llegó / Editar / Quitar.
 * - Formulario para crear o editar; se cierra solo al tocar cualquier cosa de arriba.
 * Comandos: --day, --month (data-delta), --scope (day|all), --filter, --form-open, --form-close,
 *   --cal-reserve, --cal-arrived, --cal-noshow, --cal-edit, --cal-cancel.
 */
class ResCalendar extends HTMLElement {
  #ac = null;
  #day = dayKey(new Date());
  #filter = '';
  #editing = null;
  #scope = 'day';
  #month = (() => { const date = new Date(); return new Date(date.getFullYear(), date.getMonth(), 1); })();

  connectedCallback() {
    this.#ac = new AbortController();
    const opts = { signal: this.#ac.signal };
    this.addEventListener('command', (event) => this.#onCommand(event), opts);
    this.addEventListener('input', (event) => {
      if (event.target?.name !== 'res_time') return;
      event.target.dataset.edited = 'true';
      this.#paintAmPm();
    }, opts);
    this.addEventListener('change', (event) => {
      if (event.target?.name !== 'res_date') return;
      const time = this.querySelector('[name="res_time"]');
      if (event.target.value === dayKey(new Date()) && time?.dataset.edited !== 'true') {
        time.value = this.#currentTime();
        this.#paintAmPm();
      }
    }, opts);
    this.closest('dialog')?.addEventListener('close', () => this.#closeForm(), opts);
    window.addEventListener('mesa:book', () => this.#render(), opts);
    window.addEventListener('staff:layout', () => this.#render(), opts);
    const timer = window.setInterval(() => this.#render(), 60000);
    this.#ac.signal.addEventListener('abort', () => window.clearInterval(timer));
    this.#render();
  }

  disconnectedCallback() {
    this.#ac?.abort();
  }

  get #waiter() {
    return this.dataset.role === 'waiter' ? (window.localStorage.getItem('mesa-dorada:me') || '') : '';
  }

  #send(event) {
    return publish(this.dataset.topic, event);
  }

  /** Rango que se puede ver: 30 días atrás (lo que se guarda) hasta el máximo para reservar. */
  #range() {
    const from = new Date();
    from.setHours(0, 0, 0, 0);
    from.setDate(from.getDate() - 30);
    const to = bookableDays().slice(-1)[0] || new Date();
    to.setHours(23, 59, 59, 999);
    return { from, to, fromKey: dayKey(from), toKey: dayKey(to) };
  }

  #currentTime() {
    const now = new Date(Date.now() + resSettings().leadMin * 60000);
    return `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
  }

  /** "11:25 p. m." para que no haya dudas entre mañana y noche. */
  #ampm(date) {
    return new Date(date).toLocaleTimeString('es-CO', { hour: 'numeric', minute: '2-digit', hour12: true });
  }

  #paintAmPm() {
    const time = this.querySelector('[name="res_time"]');
    const node = this.querySelector('[data-cal-ampm]');
    if (!time || !node) return;
    const match = /^(\d{2}):(\d{2})$/.exec(time.value);
    if (!match) { node.textContent = ''; return; }
    const date = new Date();
    date.setHours(Number(match[1]), Number(match[2]), 0, 0);
    node.textContent = `· ${this.#ampm(date)}`;
  }

  #openForm(entry = null) {
    this.#editing = entry;
    this.dataset.mode = 'form';
    this.#prepareForm();
    this.querySelector('[data-cal-form]')?.scrollIntoView({ block: 'start', behavior: 'smooth' });
  }

  #closeForm() {
    this.dataset.mode = 'list';
    this.#editing = null;
  }

  /** Prepara el formulario: vacío para una nueva reserva o con los datos de la que se edita. */
  #prepareForm() {
    const form = this.querySelector('[data-cal-form]');
    if (!form) return;
    this.#fillSelects(form);
    const field = (name) => form.querySelector(`[name="${name}"]`);
    const entry = this.#editing;
    form.querySelector('[data-cal-form-title]').textContent = entry ? (this.dataset.labelEdit || '').replace('{name}', entry.name) : this.dataset.labelNew || '';
    form.querySelector('[data-cal-save]').textContent = entry ? `✓ ${this.dataset.labelSaveEdit}` : `📅 ${this.dataset.labelSaveNew}`;
    if (entry) {
      field('res_table').value = entry.table;
      const date = dayKey(entry.time);
      const select = field('res_date');
      if (![...select.options].some((option) => option.value === date)) select.append(new Option(date, date));
      select.value = date;
      const when = new Date(entry.time);
      field('res_time').value = `${String(when.getHours()).padStart(2, '0')}:${String(when.getMinutes()).padStart(2, '0')}`;
      field('res_name').value = entry.name;
      field('res_phone').value = entry.phone || '';
      field('res_guests').value = entry.guests ? String(entry.guests) : '';
      field('res_time').dataset.edited = 'true';
    } else {
      clearReservationForm(form);
      if ([...field('res_date').options].some((option) => option.value === this.#day)) field('res_date').value = this.#day;
      const time = field('res_time');
      time.dataset.edited = 'false';
      time.value = field('res_date').value === dayKey(new Date()) ? this.#currentTime() : '20:00';
    }
    this.#paintAmPm();
    window.requestAnimationFrame(() => field(entry ? 'res_time' : 'res_name')?.focus({ preventScroll: true }));
  }

  #fillSelects(form) {
    const select = form.querySelector('[name="res_table"]');
    const codes = allTables(loadLayout(), {}).map((table) => table.code);
    if (select && select.dataset.signature !== codes.join(',')) {
      select.dataset.signature = codes.join(',');
      const current = select.value;
      select.replaceChildren(...codes.map((code) => new Option(code, code)));
      if (codes.includes(current)) select.value = current;
    }
    fillDaySelect(form.querySelector('[name="res_date"]'), { today: this.dataset.labelToday, tomorrow: this.dataset.labelTomorrow });
    const max = this.querySelector('[data-cal-max]');
    if (max) max.textContent = String(resSettings().maxDays);
  }

  #render() {
    const book = Object.values(loadBook());
    const today = dayKey(new Date());
    const range = this.#range();
    if (this.#day < range.fromKey || this.#day > range.toKey) this.#day = today;
    this.#renderMonth(book, today, range);

    const selected = new Date(`${this.#day}T12:00:00`);
    const title = this.querySelector('[data-cal-title]');
    if (title) title.textContent = this.#scope === 'all' ? this.dataset.labelAll || '' : selected.toLocaleDateString('es-CO', { weekday: 'long', day: 'numeric', month: 'long' });
    this.querySelectorAll('[data-scope]').forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.scope === this.#scope)));

    // Reservas del día
    const entries = book
      .filter((entry) => (this.#scope === 'all' ? dayKey(entry.time) >= range.fromKey && dayKey(entry.time) <= range.toKey : dayKey(entry.time) === this.#day))
      .sort((a, b) => Date.parse(a.time) - Date.parse(b.time));
    const groupOf = (state) => (OPEN_STATES.includes(state) ? 'pending' : { llego: 'arrived', noshow: 'missed', cancelada: 'cancelled' }[state]);
    const rows = entries.map((entry) => ({ entry, state: entryState(entry) }));
    const counts = { pending: 0, arrived: 0, missed: 0, cancelled: 0 };
    rows.forEach(({ state }) => { counts[groupOf(state)] += 1; });
    Object.entries(counts).forEach(([key, value]) => {
      const node = this.querySelector(`[data-cal-count="${key}"]`);
      if (node) node.textContent = String(value);
    });
    this.querySelectorAll('[data-filter]').forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.filter === this.#filter)));
    const visible = rows.filter(({ state }) => !this.#filter || groupOf(state) === this.#filter);
    const open = visible.filter(({ state }) => OPEN_STATES.includes(state));
    const done = visible.filter(({ state }) => !OPEN_STATES.includes(state));

    const empty = this.querySelector('[data-cal-empty]');
    if (empty) empty.hidden = visible.length > 0;
    const openBox = this.querySelector('[data-cal-open-box]');
    if (openBox) openBox.hidden = open.length === 0;
    const doneBox = this.querySelector('[data-cal-done-box]');
    if (doneBox) {
      doneBox.hidden = done.length === 0;
      // Con un filtro de resueltas, el bloque se abre solo.
      if (this.#filter && this.#filter !== 'pending') doneBox.open = true;
    }
    const setCount = (selector, value) => { const node = this.querySelector(selector); if (node) node.textContent = String(value); };
    setCount('[data-cal-open-count]', open.length);
    setCount('[data-cal-done-count]', done.length);
    this.querySelector('[data-cal-list]')?.replaceChildren(...this.#withHeadings(open, today));
    // Resueltas: en "Todas" las más recientes primero.
    this.querySelector('[data-cal-done]')?.replaceChildren(...this.#withHeadings(this.#scope === 'all' ? [...done].reverse() : done, today));

    const form = this.querySelector('[data-cal-form]');
    if (form) this.#fillSelects(form);
  }

  /** En "Todas" separa las reservas con el nombre del día. */
  #withHeadings(rows, today) {
    if (this.#scope !== 'all') return rows.map((row) => this.#row(row, today));
    const nodes = [];
    let last = '';
    rows.forEach((row) => {
      const key = dayKey(row.entry.time);
      if (key !== last) {
        last = key;
        const heading = this.querySelector('template[data-cal-heading]').content.cloneNode(true);
        const date = new Date(`${key}T12:00:00`);
        const name = date.toLocaleDateString('es-CO', { weekday: 'long', day: 'numeric', month: 'long' });
        heading.querySelector('[data-h-text]').textContent = key === today ? `${this.dataset.labelToday} · ${name}` : name;
        nodes.push(heading);
      }
      nodes.push(this.#row(row, today));
    });
    return nodes;
  }

  /** Calendario del mes (semana empieza el lunes), con número de reservas por día. */
  #renderMonth(book, today, range) {
    const grid = this.querySelector('[data-cal-grid]');
    const template = this.querySelector('template[data-cal-cell]');
    if (!grid || !template) return;
    const month = this.#month;
    const label = this.querySelector('[data-cal-month]');
    if (label) label.textContent = month.toLocaleDateString('es-CO', { month: 'long', year: 'numeric' });
    const prev = this.querySelector('[command="--month"][data-delta="-1"]');
    const next = this.querySelector('[command="--month"][data-delta="1"]');
    if (prev) prev.disabled = new Date(month.getFullYear(), month.getMonth(), 0) < range.from;
    if (next) next.disabled = new Date(month.getFullYear(), month.getMonth() + 1, 1) > range.to;
    const start = new Date(month);
    start.setDate(1 - ((month.getDay() + 6) % 7));
    const counts = {};
    book.forEach((entry) => { if (entry.status !== 'cancelada') counts[dayKey(entry.time)] = (counts[dayKey(entry.time)] || 0) + 1; });
    const cells = [];
    for (let index = 0; index < 42; index += 1) {
      const date = new Date(start);
      date.setDate(start.getDate() + index);
      if (index >= 35 && date.getMonth() !== month.getMonth()) break;
      const key = dayKey(date);
      const fragment = template.content.cloneNode(true);
      const button = fragment.querySelector('button');
      button.dataset.day = key;
      button.dataset.today = String(key === today);
      button.dataset.past = String(key < today);
      button.dataset.outside = String(date.getMonth() !== month.getMonth());
      button.disabled = key < range.fromKey || key > range.toKey;
      button.setAttribute('aria-pressed', String(this.#scope === 'day' && key === this.#day));
      button.setAttribute('aria-label', date.toLocaleDateString('es-CO', { weekday: 'long', day: 'numeric', month: 'long' }));
      fragment.querySelector('[data-c-num]').textContent = String(date.getDate());
      const dot = fragment.querySelector('[data-c-dot]');
      dot.hidden = !counts[key];
      dot.textContent = String(counts[key] || '');
      cells.push(fragment);
    }
    grid.replaceChildren(...cells);
  }

  #row({ entry, state }, today) {
    const fragment = this.querySelector('template[data-cal-row]').content.cloneNode(true);
    const row = fragment.querySelector('li');
    row.dataset.state = state;
    fragment.querySelector('[data-r-time]').textContent = timeLabel(entry.time);
    fragment.querySelector('[data-r-ampm]').textContent = this.#ampm(entry.time).replace(/^\d{1,2}:\d{2}\s*/, '');
    fragment.querySelector('[data-r-table]').textContent = entry.table;
    fragment.querySelector('[data-r-name]').textContent = entry.name;
    fragment.querySelector('[data-r-guests]').textContent = entry.guests ? `👥 ${entry.guests} ${this.dataset.labelGuests}` : '';
    const phone = fragment.querySelector('[data-r-phone]');
    phone.hidden = !entry.phone;
    phone.textContent = entry.phone || '';
    phone.href = entry.phone ? `tel:${entry.phone.replace(/[^\d+]/g, '')}` : '#';
    const by = waiterById(entry.by);
    fragment.querySelector('[data-r-by]').textContent = by ? `${this.dataset.labelBy} ${by.name}` : this.dataset.labelByAdmin;
    fragment.querySelector('[data-r-state]').textContent = this.dataset[`state${state[0].toUpperCase()}${state.slice(1)}`] || state;
    fragment.querySelector('[data-r-detail]').textContent = this.#detail(entry, state);

    const isOpen = OPEN_STATES.includes(state);
    const passed = Date.now() >= Date.parse(entry.time);
    fragment.querySelectorAll('[data-rid]').forEach((button) => { button.dataset.rid = entry.rid; });
    const show = {
      '--cal-arrived': isOpen && dayKey(entry.time) === today,
      '--cal-noshow': isOpen && passed,
      '--cal-edit': isOpen,
      '--cal-cancel': isOpen,
    };
    Object.entries(show).forEach(([command, visible]) => { fragment.querySelector(`[command="${command}"]`).hidden = !visible; });
    fragment.querySelector('[data-r-actions]').hidden = !isOpen;
    return fragment;
  }

  /** "Faltan 45 min", "Llegaron a las 10:51 · estuvieron 1 h 20 min", "Pasó la hora hace 12 min"… */
  #detail(entry, state) {
    const minutes = Math.round((Date.parse(entry.time) - Date.now()) / 60000);
    const span = (value) => durationLabel(Math.abs(value) * 60000);
    const settings = resSettings();
    const until = timeLabel(new Date(Date.parse(entry.time) + settings.graceMin * 60000).toISOString());
    const fill = (text, values) => Object.entries(values).reduce((out, [key, value]) => out.replace(`{${key}}`, value), text || '');
    const isToday = dayKey(entry.time) === dayKey(new Date());
    switch (state) {
      case 'proxima': return isToday ? fill(this.dataset.dIn, { time: span(minutes) }) : this.dataset.dFuture || '';
      case 'reservada': return fill(this.dataset.dLocked, { time: span(minutes) });
      case 'reservaya': return fill(this.dataset.dNow, { time: until });
      case 'vencida': return fill(this.dataset.dLate, { time: span(minutes) });
      case 'llego': {
        if (!entry.arrivedAt) return fill(this.dataset.dArrived, { time: '' });
        const arrived = timeLabel(entry.arrivedAt);
        if (entry.leftAt) return fill(this.dataset.dLeft, { arrived, left: timeLabel(entry.leftAt), time: durationLabel(Date.parse(entry.leftAt) - Date.parse(entry.arrivedAt)) });
        return fill(this.dataset.dSeated, { arrived, time: durationLabel(Date.now() - Date.parse(entry.arrivedAt)) });
      }
      case 'noshow': return this.dataset.dNoshow || '';
      case 'cancelada': return this.dataset.dCancelled || '';
      default: return '';
    }
  }

  async #onCommand(event) {
    const source = event.source;
    if (event.command === '--day') {
      this.#day = source?.dataset.day || this.#day;
      this.#scope = 'day';
      this.#filter = '';
      // Tocar un día cierra el formulario y muestra sus reservas.
      this.#closeForm();
      this.#render();
      if (window.matchMedia('(max-width: 47.99rem)').matches) this.querySelector('[data-cal-title]')?.scrollIntoView({ block: 'start', behavior: 'smooth' });
      return;
    }
    if (event.command === '--month') {
      const delta = Number(source?.dataset.delta) || 0;
      this.#month = new Date(this.#month.getFullYear(), this.#month.getMonth() + delta, 1);
      this.#render();
      return;
    }
    if (event.command === '--scope') {
      this.#scope = source?.dataset.scope === 'all' ? 'all' : 'day';
      this.#render();
      return;
    }
    if (event.command === '--form-open') {
      this.#openForm(null);
      return;
    }
    if (event.command === '--filter') {
      const filter = source?.dataset.filter || '';
      this.#filter = this.#filter === filter ? '' : filter;
      this.#render();
      return;
    }
    if (event.command === '--form-close') {
      this.#closeForm();
      return;
    }
    if (event.command === '--cal-edit') {
      const entry = loadBook()[source?.dataset.rid];
      const form = this.querySelector('[data-cal-form]');
      if (!entry || !form) return;
      this.#openForm(entry);
      return;
    }
    const message = this.querySelector('[data-cal-msg]');
    try {
      if (event.command === '--cal-reserve') {
        const form = this.querySelector('[data-cal-form]');
        const entry = form && readReservationForm(form);
        if (!entry) return;
        const editing = this.#editing;
        if (editing) {
          await this.#send({ t: 'reserve', ...entry, rid: editing.rid, by: editing.by, createdAt: editing.createdAt, edited: true });
        } else {
          await this.#send({ t: 'reserve', ...entry, waiter: this.#waiter });
        }
        this.#day = dayKey(entry.time);
        const saved = new Date(entry.time);
        this.#month = new Date(saved.getFullYear(), saved.getMonth(), 1);
        this.#scope = 'day';
        this.#closeForm();
        this.#render();
        if (message) message.textContent = editing ? this.dataset.labelUpdated : this.dataset.labelSaved;
      }
      if (event.command === '--cal-arrived') {
        const entry = loadBook()[source?.dataset.rid];
        if (!entry) return;
        await this.#send({ t: 'start', table: entry.table, guests: entry.guests || 2, name: entry.name, reserved: true, rid: entry.rid, waiter: this.#waiter || undefined });
      }
      if (event.command === '--cal-noshow') {
        const entry = loadBook()[source?.dataset.rid];
        if (!entry) return;
        await this.#send({ t: 'noshow', table: entry.table, rid: entry.rid });
      }
      if (event.command === '--cal-cancel') {
        const entry = loadBook()[source?.dataset.rid];
        if (!entry || !window.confirm(this.dataset.labelCancelConfirm)) return;
        await this.#send({ t: 'unreserve', table: entry.table, rid: entry.rid });
      }
    } catch (error) {
      if (message) {
        message.textContent = error instanceof Error && error.message
          ? error.message
          : this.dataset.labelOffline;
      }
    }
    window.setTimeout(() => { if (message) message.textContent = ''; }, 3000);
  }
}

if (!customElements.get('res-calendar')) customElements.define('res-calendar', ResCalendar);

</script>
<script type="offline/source" data-name="sound-controls.js">
/**
 * <sound-controls> — Sonido de avisos para mesero y administrador.
 * Activa el audio con el primer toque en la página, permite silenciar,
 * ajustar volumen, probar el sonido y apagar el recordatorio repetido.
 * Estado en data-ready / data-muted (para estilos con in-data-*).
 * Comandos (commandfor = id): --enable, --mute, --test, --remind.
 */
import { unlockAlarms, alarmsReady, soundSettings, saveSoundSettings, chime } from '@theme/live';

class SoundControls extends HTMLElement {
  #ac;

  connectedCallback() {
    this.#ac = new AbortController();
    const opts = { signal: this.#ac.signal };
    this.addEventListener('command', (event) => this.#onCommand(event), opts);
    this.addEventListener('input', (event) => {
      if (event.target instanceof HTMLInputElement && event.target.name === 'volume') {
        saveSoundSettings({ volume: Number(event.target.value) / 100, muted: false });
      }
    }, opts);
    this.addEventListener('change', (event) => {
      if (event.target instanceof HTMLInputElement && event.target.name === 'volume') chime('soft');
    }, opts);
    // El navegador solo deja sonar el audio después de un toque: se activa con el primero.
    // Se activa solo con cualquier toque o tecla en la pantalla (sin pedir permiso).
    const unlock = () => {
      if (alarmsReady()) return;
      unlockAlarms(false).then(() => this.#render()).catch(() => {});
    };
    ['pointerdown', 'keydown', 'touchstart'].forEach((type) => document.addEventListener(type, unlock, { ...opts, passive: true }));
    unlock();
    window.addEventListener('staff:sound', () => this.#render(), opts);
    this.#render();
  }

  disconnectedCallback() {
    this.#ac?.abort();
  }

  async #onCommand(event) {
    const settings = soundSettings();
    switch (event.command) {
      case '--enable':
        await unlockAlarms(true);
        chime('call');
        break;
      case '--mute':
        saveSoundSettings({ muted: !settings.muted });
        if (settings.muted) { await unlockAlarms(false); chime('soft'); }
        break;
      case '--test':
        await unlockAlarms(false);
        if (soundSettings().muted) saveSoundSettings({ muted: false });
        chime('call');
        break;
      case '--remind':
        saveSoundSettings({ remind: !settings.remind });
        break;
    }
    this.#render();
  }

  #render() {
    const settings = soundSettings();
    this.dataset.ready = String(alarmsReady());
    this.dataset.muted = String(settings.muted);
    const slider = this.querySelector('[name="volume"]');
    if (slider && document.activeElement !== slider) slider.value = String(Math.round(settings.volume * 100));
    this.querySelector('[command="--mute"]')?.setAttribute('aria-pressed', String(settings.muted));
    this.querySelector('[command="--remind"]')?.setAttribute('aria-pressed', String(settings.remind));
  }
}

if (!customElements.get('sound-controls')) customElements.define('sound-controls', SoundControls);

</script>
<script type="offline/source" data-name="config-panel.js">
import { loadConfig, saveConfig, onConfig, applyPalette, sampleDishes, dishWithChanges, PALETTES, DEFAULT_ALLERGENS, defaultTeam, slug } from '@theme/config-store';
import { initials } from '@theme/staff-store';
import { loadOfferData, publish } from '@theme/live';

/**
 * Panel "Carta y configuración": prototipo local de platos, alérgenos y paleta.
 * Platos: nombre, descripción, precio, foto, recomendado, visible, alérgenos y "combina con".
 * Las cuentas reales del equipo se administran en user-manager.js.
 * Los platos de ejemplo nunca se borran: solo se guardan los cambios y se pueden restaurar.
 */
class ConfigPanel extends HTMLElement {
  #ac = null;
  #config = loadConfig();
  #allergens = [];
  #savedPalette = { preset: 'theme' };
  #editing = '';
  #photo = null;
  #savedTimer = 0;
  #offerDishes = [];
  #offerCampaigns = [];

  connectedCallback() {
    this.#ac = new AbortController();
    const opts = { signal: this.#ac.signal };
    this.addEventListener('command', (event) => this.#onCommand(event), opts);
    this.addEventListener('submit', (event) => this.#onSubmit(event), opts);
    this.addEventListener('change', (event) => this.#onChange(event), opts);
    this.addEventListener('input', (event) => this.#onInput(event), opts);
    onConfig(() => {
      this.#config = loadConfig();
      if (!this.contains(document.activeElement)) this.#render();
    }, this.#ac.signal);
    window.addEventListener('mesa:session', (event) => {
      if (!event.detail?.id || !['admin', 'superadmin'].includes(event.detail.accountRole)) return;
      Promise.all([this.#loadAllergens(), this.#loadPalette(), this.#loadOfferData()]).catch((error) => {
        this.#message(error.message || 'No se pudo cargar la configuración desde la base de datos.', true);
      });
    }, opts);
    this.#render();
  }

  disconnectedCallback() {
    this.#ac?.abort();
  }

  #save(message = this.dataset.labelSaved) {
    const ok = saveConfig(this.#config);
    applyPalette(this.#config);
    const node = this.querySelector('[data-saved-msg]');
    if (node) {
      node.textContent = ok ? message || '' : this.dataset.labelPhotoTooBig || '';
      window.clearTimeout(this.#savedTimer);
      this.#savedTimer = window.setTimeout(() => { node.textContent = ''; }, 2500);
    }
    return ok;
  }

  #message(message, error = false) {
    const node = this.querySelector('[data-saved-msg]');
    if (!node) return;
    node.textContent = message || '';
    node.dataset.error = String(error);
    window.clearTimeout(this.#savedTimer);
    this.#savedTimer = window.setTimeout(() => { node.textContent = ''; }, 3500);
  }

  async #loadAllergens() {
    const response = await fetch('api.php?action=allergens', { credentials: 'same-origin', cache: 'no-store' });
    let result;
    try { result = await response.json(); }
    catch { throw new Error('El servidor devolvió una respuesta inválida al cargar los alérgenos.'); }
    if (!response.ok || !Array.isArray(result.allergens)) {
      throw new Error(result.error || 'No se pudieron cargar los alérgenos desde la base de datos.');
    }
    this.#allergens = result.allergens;
    this.#renderAllergens();
    this.querySelectorAll('[data-count="allergens"]').forEach((node) => { node.textContent = String(this.#allergens.length); });
  }

  async #loadPalette() {
    const response = await fetch('api.php?action=setting&key=palette_config', { credentials: 'same-origin', cache: 'no-store' });
    let result;
    try { result = await response.json(); }
    catch { throw new Error('El servidor devolvió una respuesta inválida al cargar la paleta.'); }
    if (!response.ok) throw new Error(result.error || 'No se pudo cargar la paleta desde la base de datos.');
    let palette;
    try { palette = result.value ? JSON.parse(result.value) : { preset: 'theme' }; }
    catch { throw new Error('La paleta guardada en la base de datos no tiene un formato válido.'); }
    if (!palette || typeof palette !== 'object' || typeof palette.preset !== 'string') {
      throw new Error('La paleta guardada en la base de datos no es válida.');
    }
    this.#savedPalette = palette;
    this.#config = loadConfig();
    this.#config.palette = palette;
    applyPalette(this.#config);
    if (!saveConfig(this.#config)) throw new Error('La paleta se cargó desde la base de datos, pero no se pudo actualizar la caché local.');
    this.#renderPalettes();
  }

  async #loadOfferData() {
    const data = await loadOfferData();
    this.#offerDishes = data.dishes;
    this.#offerCampaigns = data.campaigns;
    this.#renderOffers();
  }

  async #saveOfferCampaigns(campaigns) {
    const response = await fetch('api.php?action=save_setting', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify({ key: 'offer_campaigns', value: JSON.stringify(campaigns.map(({ id, dish_id, message }) => ({ id, dish_id, message }))) }),
    });
    let result;
    try { result = await response.json(); }
    catch { throw new Error('El servidor devolvió una respuesta inválida al guardar las sugerencias.'); }
    if (!response.ok || !result.ok) throw new Error(result.error || 'No se pudieron guardar las sugerencias.');
    try { this.#offerCampaigns = JSON.parse(result.value); }
    catch { throw new Error('El servidor guardó las sugerencias, pero devolvió un formato inválido.'); }
    this.#renderOffers();
  }

  #renderOffers() {
    const select = this.querySelector('[data-offer-dish]');
    const selected = select?.value || '';
    if (select) {
      select.replaceChildren(new Option(
        this.#offerDishes.length ? 'Elige un plato' : 'Primero agrega platos visibles a la carta',
        '',
      ));
      this.#offerDishes.forEach((dish) => select.add(new Option(dish.name, String(dish.id))));
      select.value = this.#offerDishes.some((dish) => String(dish.id) === selected) ? selected : '';
      select.disabled = this.#offerDishes.length === 0;
    }
    const list = this.querySelector('[data-offer-list]');
    const template = this.querySelector('template[data-offer-row]');
    if (!list || !template) return;
    list.replaceChildren(...this.#offerCampaigns.map((campaign) => {
      const fragment = template.content.cloneNode(true);
      const row = fragment.querySelector('[data-offer-row]');
      const dish = this.#offerDishes.find((entry) => String(entry.id) === String(campaign.dish_id));
      row.dataset.offer = campaign.id;
      fragment.querySelector('[data-offer-dish-name]').textContent = dish?.name || 'Plato no disponible';
      fragment.querySelector('[data-offer-message]').textContent = campaign.message;
      fragment.querySelector('button').dataset.offer = campaign.id;
      return fragment;
    }));
    const empty = this.querySelector('[data-offer-empty]');
    if (empty) empty.hidden = this.#offerCampaigns.length > 0;
    const hasUnavailableDish = this.#offerCampaigns.some((campaign) =>
      !this.#offerDishes.some((dish) => String(dish.id) === String(campaign.dish_id)));
    const stale = this.querySelector('[data-offer-stale]');
    if (stale) stale.hidden = !hasUnavailableDish;
    const count = this.querySelector('[data-offer-count]');
    if (count) count.textContent = `${this.#offerCampaigns.length}/20`;
    const submit = this.querySelector('[data-offer-form] button[type="submit"]');
    if (submit) submit.disabled = this.#offerCampaigns.length >= 20 || this.#offerDishes.length === 0 || hasUnavailableDish;
    this.#renderOfferPreview();
  }

  #renderOfferPreview() {
    const form = this.querySelector('[data-offer-form]');
    if (!form) return;
    const dishId = form.querySelector('[data-offer-dish]')?.value || '';
    const dish = this.#offerDishes.find((entry) => String(entry.id) === dishId);
    const message = form.querySelector('[data-offer-message]')?.value.trim() || '';
    const title = this.querySelector('[data-offer-preview-title]');
    const previewMessage = this.querySelector('[data-offer-preview-message]');
    const image = this.querySelector('[data-offer-preview-image]');
    const emptyImage = this.querySelector('[data-offer-preview-empty]');
    const price = this.querySelector('[data-offer-preview-price]');
    const count = this.querySelector('[data-offer-char-count]');

    if (title) title.textContent = dish?.name || 'Elige un plato';
    if (previewMessage) previewMessage.textContent = message || 'Tu mensaje aparecerá aquí.';
    if (count) count.textContent = String(form.querySelector('[data-offer-message]')?.value.length || 0);
    if (image instanceof HTMLImageElement && emptyImage instanceof HTMLElement) {
      image.hidden = !dish?.photo;
      emptyImage.hidden = Boolean(dish?.photo);
      emptyImage.textContent = dish ? 'Este plato no tiene foto.' : 'Elige un plato para ver su foto.';
      if (dish?.photo) {
        image.src = dish.photo;
        image.alt = dish.name || '';
      } else {
        image.removeAttribute('src');
        image.alt = '';
      }
    }
    if (price instanceof HTMLElement) {
      price.hidden = !dish || !Number.isFinite(Number(dish.price_cents));
      price.textContent = dish ? this.#money(Number(dish.price_cents)) : '';
    }
  }

  async #savePalette(palette) {
    this.#message('Guardando paleta…');
    const response = await fetch('api.php?action=save_setting', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ key: 'palette_config', value: JSON.stringify(palette) }),
    });
    let result;
    try { result = await response.json(); }
    catch { throw new Error('El servidor devolvió una respuesta inválida al guardar la paleta.'); }
    if (!response.ok) throw new Error(result.error || 'No se pudo guardar la paleta.');
    let saved;
    try { saved = JSON.parse(result.value); }
    catch { throw new Error('El servidor guardó una paleta con un formato inválido.'); }
    this.#savedPalette = saved;
    this.#config = loadConfig();
    this.#config.palette = saved;
    applyPalette(this.#config);
    if (!saveConfig(this.#config)) throw new Error('La paleta se guardó en la base de datos, pero no se pudo actualizar la caché local.');
    this.#renderPalettes();
    this.#message(this.dataset.labelSaved || 'Guardado en la base de datos ✓');
    const topic = this.dataset.topic;
    if (topic) {
      publish(topic, { t: 'palette' }).catch((error) => {
        console.error('MENU: la paleta se guardó, pero no se pudo avisar al resto de dispositivos.', error);
        this.#message('La paleta se guardó; algunos equipos pueden tardar unos segundos en actualizarse.', true);
      });
    }
  }

  async #saveAllergen(id, name, icon) {
    const response = await fetch('api.php?action=save_allergen', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id: Number(id) || 0, name, icon }),
    });
    let result;
    try { result = await response.json(); }
    catch { throw new Error('El servidor devolvió una respuesta inválida al guardar el alérgeno.'); }
    if (!response.ok) throw new Error(result.error || 'No se pudo guardar el alérgeno.');
    await this.#loadAllergens();
    this.#message(this.dataset.labelSaved || 'Guardado en la base de datos ✓');
  }

  #money(cents) {
    const amount = Math.round((Number(cents) || 0) / 100).toLocaleString('es-CO');
    return (this.dataset.moneyFormat || '${{amount}}').replace(/\{\{\s*amount[a-z_]*\s*\}\}/, amount);
  }

  #render() {
    this.#renderDishes();
    this.#renderAllergens();
    this.#renderTeam();
    this.#renderPalettes();
    this.#renderOffers();
    this.querySelectorAll('[data-count="allergens"]').forEach((node) => { node.textContent = String(this.#allergens.length); });
  }

  // ---------- Platos ----------
  #isRec(dish) {
    return dish.rec ?? String(dish.cats || '').split(' ').includes('sug');
  }

  #renderDishes() {
    const list = this.querySelector('[data-dish-list]');
    const template = this.querySelector('template[data-dish-row]');
    if (!list || !template) return;
    const allergens = Object.fromEntries(this.#allergens.map((item) => [item.id, item]));
    list.replaceChildren(...sampleDishes().map((original) => {
      const dish = dishWithChanges(original, this.#config);
      const fragment = template.content.cloneNode(true);
      const button = fragment.querySelector('button');
      button.dataset.dish = dish.id;
      button.dataset.hidden = String(dish.hidden === true);
      const photo = fragment.querySelector('[data-r-photo]');
      if (dish.photo) photo.src = dish.photo;
      fragment.querySelector('[data-r-name]').textContent = dish.name;
      fragment.querySelector('[data-r-price]').textContent = this.#money(dish.price);
      fragment.querySelector('[data-r-rec]').hidden = !this.#isRec(dish);
      fragment.querySelector('[data-r-allergens]').textContent = (dish.allergens || []).map((id) => allergens[id]?.icon || '').join(' ');
      const tags = fragment.querySelector('[data-r-tags]');
      if (dish.changed) tags.append(this.#tag(this.dataset.labelChanged, 'bg-support/15 text-support'));
      if (dish.hidden) tags.append(this.#tag(this.dataset.labelHidden, 'bg-on-surface/10 text-on-surface/70'));
      return fragment;
    }));
  }

  #tag(text, classes) {
    const span = document.createElement('span');
    span.className = `rounded-full px-2 py-0.5 ${classes}`;
    span.textContent = text || '';
    return span;
  }

  #chip(name, value, label, checked) {
    const template = this.querySelector('template[data-chip]');
    const fragment = template.content.cloneNode(true);
    const input = fragment.querySelector('input');
    input.name = name;
    input.value = value;
    input.checked = checked;
    fragment.querySelector('[data-chip-text]').textContent = label;
    return fragment;
  }

  #openDish(id) {
    const original = sampleDishes().find((dish) => dish.id === id);
    const dialog = this.querySelector('#dish-editor');
    const form = this.querySelector('[data-dish-form]');
    if (!original || !dialog || !form) return;
    const dish = dishWithChanges(original, this.#config);
    this.#editing = id;
    this.#photo = null;
    form.reset();
    form.elements.name.value = dish.name;
    form.elements.desc.value = dish.desc;
    form.elements.price.value = String(Math.round((dish.price || 0) / 100));
    form.elements.price.readOnly = dish.options === true;
    form.querySelector('[data-e-options]').hidden = dish.options !== true;
    form.elements.rec.checked = this.#isRec(dish);
    form.elements.visible.checked = dish.hidden !== true;
    form.querySelector('[data-e-photo]').src = dish.photo || '';
    form.querySelector('[data-e-photo-error]').hidden = true;
    form.querySelector('[data-e-allergens]').replaceChildren(...this.#config.allergens.map((item) => this.#chip('allergens', item.id, `${item.icon || ''} ${item.name}`.trim(), (dish.allergens || []).includes(item.id))));
    form.querySelector('[data-e-pairs]').replaceChildren(...sampleDishes().filter((other) => other.id !== id).map((other) => {
      const shown = dishWithChanges(other, this.#config);
      return this.#chip('pairs', other.id, shown.name, (dish.pairs || []).includes(other.id));
    }));
    dialog.showModal();
  }

  #saveDish(form) {
    const original = sampleDishes().find((dish) => dish.id === this.#editing);
    if (!original) return;
    const previous = this.#config.dishes[original.id] || {};
    const checked = (name) => [...form.querySelectorAll(`input[name="${name}"]:checked`)].map((input) => input.value);
    const same = (a, b) => JSON.stringify([...a].sort()) === JSON.stringify([...b].sort());
    const changes = {};
    const name = form.elements.name.value.trim();
    const desc = form.elements.desc.value.trim();
    const price = Math.max(0, Math.round(Number(form.elements.price.value) || 0)) * 100;
    const rec = form.elements.rec.checked;
    if (name && name !== original.name) changes.name = name;
    if (desc !== original.desc) changes.desc = desc;
    if (!original.options && price !== original.price) changes.price = price;
    if (rec !== this.#isRec(original)) changes.rec = rec;
    if (!form.elements.visible.checked) changes.hidden = true;
    const allergens = checked('allergens');
    if (!same(allergens, original.allergens || [])) changes.allergens = allergens;
    const pairs = checked('pairs');
    if (!same(pairs, original.pairs || [])) changes.pairs = pairs;
    if (typeof this.#photo === 'string' && this.#photo.startsWith('data:')) changes.photo = this.#photo;
    else if (this.#photo !== 'original' && previous.photo) changes.photo = previous.photo;
    if (Object.keys(changes).length) this.#config.dishes[original.id] = changes;
    else delete this.#config.dishes[original.id];
    if (!this.#save()) {
      this.#config.dishes[original.id] = previous;
      return;
    }
    this.querySelector('#dish-editor')?.close();
    this.#renderDishes();
  }

  /** Reduce la foto para guardarla en este equipo. */
  async #readPhoto(file) {
    const error = this.querySelector('[data-e-photo-error]');
    try {
      const bitmap = await createImageBitmap(file);
      const scale = Math.min(1, 720 / Math.max(bitmap.width, bitmap.height));
      const canvas = document.createElement('canvas');
      canvas.width = Math.round(bitmap.width * scale);
      canvas.height = Math.round(bitmap.height * scale);
      canvas.getContext('2d').drawImage(bitmap, 0, 0, canvas.width, canvas.height);
      let data = canvas.toDataURL('image/jpeg', 0.78);
      if (data.length > 450000) data = canvas.toDataURL('image/jpeg', 0.55);
      this.#photo = data;
      this.querySelector('[data-e-photo]').src = data;
      if (error) error.hidden = true;
    } catch {
      if (error) {
        error.textContent = this.dataset.labelPhotoTooBig || '';
        error.hidden = false;
      }
    }
  }

  // ---------- Alérgenos ----------
  #renderAllergens() {
    const list = this.querySelector('[data-allergen-list]');
    const template = this.querySelector('template[data-allergen-row]');
    if (!list || !template) return;
    list.replaceChildren(...this.#allergens.map((item) => {
      const fragment = template.content.cloneNode(true);
      fragment.firstElementChild.dataset.allergen = item.id;
      fragment.querySelector('[data-a-icon]').value = item.icon || '';
      fragment.querySelector('[data-a-name]').value = item.name;
      fragment.querySelector('button').dataset.allergen = item.id;
      return fragment;
    }));
  }

  // ---------- Meseros ----------
  #renderTeam() {
    const list = this.querySelector('[data-team-list]');
    const template = this.querySelector('template[data-team-row]');
    if (!list || !template) return;
    list.replaceChildren(...this.#config.team.map((member) => {
      const fragment = template.content.cloneNode(true);
      const row = fragment.firstElementChild;
      row.dataset.member = member.id;
      row.dataset.active = String(member.active !== false);
      this.#paintBadge(fragment.querySelector('[data-t-badge]'), member);
      fragment.querySelector('[data-t-name]').value = member.name;
      fragment.querySelector('[data-t-color]').value = member.color || '#16343D';
      fragment.querySelector('[data-t-pin]').value = member.pin || '';
      fragment.querySelector('[data-t-role]').value = member.role === 'admin' ? 'admin' : 'mesero';
      fragment.querySelector('[data-t-active]').checked = member.active !== false;
      fragment.querySelectorAll('button').forEach((button) => { button.dataset.member = member.id; });
      return fragment;
    }));
  }

  #paintBadge(node, member) {
    if (!node) return;
    node.textContent = initials(member.name || '?');
    node.style.backgroundColor = member.color || '#16343D';
  }

  #uniqueId(base, list) {
    let id = slug(base);
    let n = 2;
    while (list.some((item) => item.id === id)) id = `${slug(base)}-${n++}`;
    return id;
  }

  // ---------- Paleta ----------
  #renderPalettes() {
    const list = this.querySelector('[data-palette-list]');
    const template = this.querySelector('template[data-palette-card]');
    if (!list || !template) return;
    const current = this.#config.palette?.preset || 'theme';
    const custom = this.#customColors();
    const options = [
      { key: 'theme', name: this.dataset.labelTheme, colors: { surface: '#F6F1E9', ink: '#16343D', accent: '#E2582B' } },
      ...Object.entries(PALETTES).map(([key, colors]) => ({ key, name: colors.name, colors })),
      { key: 'custom', name: this.dataset.labelCustom, colors: custom },
    ];
    list.replaceChildren(...options.map((option) => {
      const fragment = template.content.cloneNode(true);
      const button = fragment.querySelector('button');
      button.dataset.palette = option.key;
      button.setAttribute('aria-pressed', String(option.key === current));
      fragment.querySelector('[data-p-60]').style.backgroundColor = option.colors.surface;
      fragment.querySelector('[data-p-30]').style.backgroundColor = option.colors.ink;
      fragment.querySelector('[data-p-10]').style.backgroundColor = option.colors.accent;
      fragment.querySelector('[data-p-name]').textContent = option.name || option.key;
      return fragment;
    }));
    this.querySelectorAll('input[data-custom]').forEach((input) => {
      if (document.activeElement !== input) input.value = custom[input.dataset.custom];
    });
  }

  #customColors() {
    const palette = this.#config.palette || {};
    const base = palette.preset === 'custom' ? palette : (PALETTES[palette.preset] || PALETTES.mar);
    return { surface: base.surface, ink: base.ink, accent: base.accent };
  }

  // ---------- Eventos ----------
  async #onCommand(event) {
    const source = event.source;
    const id = source?.dataset.member || source?.dataset.allergen || source?.dataset.offer || '';
    switch (event.command) {
      case '--tab': {
        const tab = source?.dataset.tab;
        this.querySelectorAll('[role="tab"]').forEach((button) => button.setAttribute('aria-selected', String(button.dataset.tab === tab)));
        this.querySelectorAll('[data-pane]').forEach((pane) => { pane.hidden = pane.dataset.pane !== tab; });
        break;
      }
      case '--edit-dish':
        this.#openDish(source?.dataset.dish || '');
        break;
      case '--photo-original': {
        const original = sampleDishes().find((dish) => dish.id === this.#editing);
        this.#photo = 'original';
        const img = this.querySelector('[data-e-photo]');
        if (img && original) img.src = original.photo || '';
        break;
      }
      case '--reset-dish':
        delete this.#config.dishes[this.#editing];
        this.#save();
        this.querySelector('#dish-editor')?.close();
        this.#renderDishes();
        break;
      case '--reset-dishes':
        if (!window.confirm(this.dataset.labelResetConfirm || '')) return;
        this.#config.dishes = {};
        this.#save();
        this.#render();
        break;
      case '--offer-example': {
        const examples = {
          postre: '¿Les gustaría probar {dish} para cerrar con algo dulce?',
          bebida: '¿Quieren acompañar su comida con {dish}?',
          recomendacion: 'Les compartimos {dish} por si se les antoja. ¿Lo agregamos?',
        };
        const template = examples[source?.dataset.offerExample || ''];
        const form = this.querySelector('[data-offer-form]');
        const message = form?.querySelector('[data-offer-message]');
        if (!template || !(message instanceof HTMLTextAreaElement)) return;
        const dishId = form.querySelector('[data-offer-dish]')?.value || '';
        const dish = this.#offerDishes.find((entry) => String(entry.id) === dishId);
        message.value = template.replace('{dish}', dish?.name || 'este plato');
        this.#renderOfferPreview();
        message.focus();
        break;
      }
      case '--delete-allergen': {
        const allergen = this.#allergens.find((item) => String(item.id) === String(id));
        if (!allergen || !window.confirm(`¿Eliminar el alérgeno ${allergen.name}?`)) return;
        try {
          const response = await fetch('api.php?action=delete_allergen', {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: Number(allergen.id) }),
          });
          const result = await response.json();
          if (!response.ok) throw new Error(result.error || 'No se pudo eliminar el alérgeno.');
          await this.#loadAllergens();
          this.#message(this.dataset.labelSaved || 'Guardado en la base de datos ✓');
        } catch (error) {
          this.#message(error instanceof Error ? error.message : 'No se pudo eliminar el alérgeno.', true);
        }
        break;
      }
      case '--reset-allergens':
        if (!window.confirm('¿Restaurar los 14 alérgenos base? No se eliminarán los alérgenos personalizados.')) return;
        try {
          const response = await fetch('api.php?action=restore_allergens', {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({}),
          });
          const result = await response.json();
          if (!response.ok) throw new Error(result.error || 'No se pudieron restaurar los alérgenos base.');
          await this.#loadAllergens();
          this.#message(this.dataset.labelSaved || 'Guardado en la base de datos ✓');
        } catch (error) {
          this.#message(error instanceof Error ? error.message : 'No se pudieron restaurar los alérgenos base.', true);
        }
        break;
      case '--toggle-pin': {
        const input = source?.closest('li')?.querySelector('[data-t-pin]');
        if (input) input.type = input.type === 'password' ? 'text' : 'password';
        break;
      }
      case '--delete-member': {
        const member = this.#config.team.find((item) => item.id === id);
        if (!member || !window.confirm((this.dataset.labelDeleteConfirm || '{name}').replace('{name}', member.name))) return;
        this.#config.team = this.#config.team.filter((item) => item.id !== id);
        this.#save();
        this.#render();
        break;
      }
      case '--reset-team':
        if (!window.confirm(this.dataset.labelResetConfirm || '')) return;
        this.#config.team = defaultTeam();
        this.#save();
        this.#render();
        break;
      case '--delete-offer': {
        const campaign = this.#offerCampaigns.find((item) => item.id === id);
        const dish = this.#offerDishes.find((item) => String(item.id) === String(campaign?.dish_id));
        if (!campaign || !window.confirm(`¿Eliminar la sugerencia de ${dish?.name || 'este plato'}?`)) return;
        try {
          await this.#saveOfferCampaigns(this.#offerCampaigns.filter((item) => item.id !== id));
          this.#message(this.dataset.labelSaved || 'Guardado en la base de datos ✓');
        } catch (error) {
          this.#message(error instanceof Error ? error.message : 'No se pudo eliminar la sugerencia.', true);
        }
        break;
      }
      case '--palette': {
        const key = source?.dataset.palette || 'theme';
        const palette = key === 'custom' ? { preset: 'custom', ...this.#customColors() } : { preset: key };
        try {
          await this.#savePalette(palette);
        } catch (error) {
          this.#config.palette = this.#savedPalette;
          applyPalette(this.#config);
          this.#renderPalettes();
          this.#message(error instanceof Error ? error.message : 'No se pudo guardar la paleta.', true);
        }
        break;
      }
    }
  }

  async #onSubmit(event) {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;
    if (form.matches('[data-dish-form]')) {
      event.preventDefault();
      this.#saveDish(form);
    } else if (form.matches('[data-allergen-add]')) {
      event.preventDefault();
      const name = form.elements.name.value.trim();
      if (!name) return;
      try {
        await this.#saveAllergen(0, name, form.elements.icon.value.trim() || '•');
        form.reset();
      } catch (error) {
        this.#message(error instanceof Error ? error.message : 'No se pudo agregar el alérgeno.', true);
      }
    } else if (form.matches('[data-offer-form]')) {
      event.preventDefault();
      const formData = new FormData(form);
      const dishId = Number(formData.get('dish_id'));
      const message = String(formData.get('message') || '').trim();
      if (!Number.isInteger(dishId) || dishId < 1 || !message) return;
      if (this.#offerCampaigns.length >= 20) {
        this.#message('Ya tienes el máximo de 20 sugerencias.', true);
        return;
      }
      const id = window.crypto?.randomUUID?.() || `${Date.now()}-${Math.random().toString(36).slice(2, 20)}`;
      try {
        await this.#saveOfferCampaigns([...this.#offerCampaigns, { id, dish_id: dishId, message }]);
        form.reset();
        this.#renderOfferPreview();
        this.#message(this.dataset.labelSaved || 'Guardado en la base de datos ✓');
      } catch (error) {
        this.#message(error instanceof Error ? error.message : 'No se pudo guardar la sugerencia.', true);
      }
    } else if (form.matches('[data-team-add]')) {
      event.preventDefault();
      const name = form.elements.name.value.trim();
      const pin = form.elements.pin.value.trim();
      if (!name || !/^[0-9]{4,6}$/.test(pin)) return;
      this.#config.team.push({
        id: this.#uniqueId(name, this.#config.team),
        name,
        color: form.elements.color.value,
        pin,
        role: form.elements.role.value === 'admin' ? 'admin' : 'mesero',
        active: true,
      });
      form.reset();
      this.#save();
      this.#render();
    }
  }

  async #onChange(event) {
    const field = event.target;
    if (!(field instanceof HTMLInputElement || field instanceof HTMLSelectElement)) return;
    if (field.matches('[data-offer-dish]')) {
      this.#renderOfferPreview();
      return;
    }
    if (field instanceof HTMLInputElement && field.dataset.custom) {
      try {
        await this.#savePalette(this.#config.palette);
      } catch (error) {
        this.#config = loadConfig();
        this.#config.palette = this.#savedPalette;
        applyPalette(this.#config);
        this.#renderPalettes();
        this.#message(error instanceof Error ? error.message : 'No se pudo guardar la paleta.', true);
      }
      return;
    }
    if (field.name === 'photo' && field instanceof HTMLInputElement && field.files?.[0]) {
      this.#readPhoto(field.files[0]);
      return;
    }
    const allergenRow = field.closest('[data-allergen]');
    if (allergenRow && this.contains(allergenRow) && !field.closest('dialog')) {
      const item = this.#allergens.find((entry) => String(entry.id) === allergenRow.dataset.allergen);
      if (!item) return;
      const name = field.name === 'name' ? field.value.trim() : item.name;
      const icon = field.name === 'icon' ? field.value.trim() : item.icon;
      if (!name) {
        field.value = item.name;
        this.#message('El nombre del alérgeno no puede quedar vacío.', true);
        return;
      }
      try {
        await this.#saveAllergen(item.id, name, icon || '•');
      } catch (error) {
        this.#message(error instanceof Error ? error.message : 'No se pudo guardar el alérgeno.', true);
      }
      return;
    }
    const memberRow = field.closest('[data-member]');
    if (memberRow && memberRow.matches('li')) {
      const member = this.#config.team.find((entry) => entry.id === memberRow.dataset.member);
      if (!member) return;
      const error = memberRow.querySelector('[data-t-error]');
      if (error) error.hidden = true;
      if (field.name === 'pin') {
        const pin = field.value.trim();
        if (!/^[0-9]{4,6}$/.test(pin)) {
          if (error) {
            error.textContent = this.dataset.labelPinError || '';
            error.hidden = false;
          }
          return;
        }
        member.pin = pin;
      } else if (field.name === 'name' && field.value.trim()) member.name = field.value.trim();
      else if (field.name === 'color') member.color = field.value;
      else if (field.name === 'role') member.role = field.value === 'admin' ? 'admin' : 'mesero';
      else if (field.name === 'active' && field instanceof HTMLInputElement) {
        member.active = field.checked;
        memberRow.dataset.active = String(field.checked);
      }
      this.#paintBadge(memberRow.querySelector('[data-t-badge]'), member);
      this.#save();
    }
  }

  #onInput(event) {
    const input = event.target;
    if (input instanceof HTMLTextAreaElement && input.matches('[data-offer-message]')) {
      this.#renderOfferPreview();
      return;
    }
    if (!(input instanceof HTMLInputElement) || !input.dataset.custom) return;
    this.#config.palette = { preset: 'custom', ...this.#customColors(), [input.dataset.custom]: input.value };
    applyPalette(this.#config);
    this.#renderPalettes();
    this.querySelectorAll('[data-palette]').forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.palette === 'custom')));
  }
}

if (!customElements.get('config-panel')) customElements.define('config-panel', ConfigPanel);

</script>
<script type="offline/source" data-name="brand-settings.js">
import { DEFAULT_BRAND, loadConfig, saveConfig, applyBrand } from '@theme/config-store';
import { resSettings, saveResSettings, refreshResSettings } from '@theme/res-store';
import { subscribe } from '@theme/live';

/**
 * Marca y reservas (pestañas del panel de configuración del administrador).
 * Marca: logo (se reduce a 320 px), nombre, frase y bienvenida; se comparte en la carta, las vistas y los QR.
 * Reservas: días máximos hacia adelante; se envía al canal para que todos los equipos lo usen.
 * Comandos: --remove-logo, --res-set (data-key, data-delta).
 */
class BrandSettings extends HTMLElement {
  #ac = null;
  #settingsUnsubscribe = null;

  connectedCallback() {
    this.#ac = new AbortController();
    const opts = { signal: this.#ac.signal };
    this.addEventListener('change', (event) => this.#onChange(event), opts);
    this.addEventListener('submit', (event) => this.#onSubmit(event), opts);
    this.addEventListener('command', (event) => this.#onCommand(event), opts);
    window.addEventListener('mesa:config', () => this.#render(), opts);
    window.addEventListener('mesa:book', () => this.#render(), opts);
    this.#settingsUnsubscribe = subscribe(this.dataset.topic, (event, isLive) => {
      if (isLive && event.t === 'settings') {
        refreshResSettings().catch((error) => this.#flash(`No se pudieron actualizar las reglas: ${error.message}`, true));
      }
    });
    this.#render();
    this.#loadBrand();
    refreshResSettings().catch((error) => this.#flash(error.message || 'No se pudieron cargar las reglas de reservas.', true));
  }

  disconnectedCallback() {
    this.#ac?.abort();
    this.#settingsUnsubscribe?.();
    this.#settingsUnsubscribe = null;
  }

  #render() {
    const { brand } = loadConfig();
    const preview = this.querySelector('[data-logo-preview]');
    if (preview) {
      preview.hidden = !brand.logo;
      if (brand.logo) preview.src = brand.logo;
    }
    const empty = this.querySelector('[data-logo-empty]');
    if (empty) empty.hidden = Boolean(brand.logo);
    const remove = this.querySelector('[command="--remove-logo"]');
    if (remove) remove.hidden = !brand.logo;
    const faviconPreview = this.querySelector('[data-favicon-preview]');
    if (faviconPreview) {
      faviconPreview.hidden = !brand.favicon;
      if (brand.favicon) faviconPreview.src = brand.favicon;
      else faviconPreview.removeAttribute('src');
    }
    const faviconEmpty = this.querySelector('[data-favicon-empty]');
    if (faviconEmpty) faviconEmpty.hidden = Boolean(brand.favicon);
    const removeFavicon = this.querySelector('[command="--remove-favicon"]');
    if (removeFavicon) removeFavicon.hidden = !brand.favicon;
    this.querySelectorAll('[data-brand-field]').forEach((input) => {
      if (document.activeElement !== input) input.value = brand[input.dataset.brandField] || '';
    });
    const settings = resSettings();
    const values = { days: settings.maxDays, lead: settings.leadMin, grace: settings.graceMin, longStay: settings.longStayMin };
    this.querySelectorAll('[data-res-value]').forEach((node) => { node.textContent = String(values[node.dataset.resValue]); });
    const advance = this.querySelector('[data-res-advance-value]');
    const unit = this.querySelector('[data-res-advance-unit]');
    if (advance && unit) {
      const inDays = settings.maxAdvanceMinutes % 1440 === 0;
      unit.value = inDays ? 'days' : 'hours';
      advance.max = inDays ? '30' : '720';
      if (document.activeElement !== advance) {
        advance.value = String(inDays ? settings.maxAdvanceMinutes / 1440 : settings.maxAdvanceMinutes / 60);
      }
    }
  }

  #flash(text, error = false) {
    const nodes = this.querySelectorAll('[data-brand-msg]');
    nodes.forEach((node) => {
      node.textContent = text || '';
      node.dataset.error = String(error);
    });
    window.clearTimeout(this.flashTimer);
    this.flashTimer = window.setTimeout(() => { nodes.forEach((node) => { node.textContent = ''; }); }, 2500);
  }

  async #loadBrand() {
    try {
      const response = await fetch('api.php?action=setting&key=brand_config', { credentials: 'same-origin' });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'No se pudo leer la marca guardada.');
      const saved = result.value ? JSON.parse(result.value) : {};
      if (!saved || typeof saved !== 'object' || Array.isArray(saved)) {
        throw new Error('La configuración de marca guardada no tiene un formato válido.');
      }
      const config = loadConfig();
      config.brand = { ...DEFAULT_BRAND, ...saved };
      applyBrand(config);
      if (!saveConfig(config)) throw new Error('La marca se leyó desde la base de datos, pero no se pudo actualizar la caché local.');
    } catch (error) {
      this.#flash(`No se pudo cargar la marca: ${error.message}`, true);
    }
  }

  async #saveBrand() {
    const form = this.querySelector('[data-brand-form]');
    const changes = {};
    form?.querySelectorAll('[data-brand-field]').forEach((input) => {
      changes[input.dataset.brandField] = input.value.trim();
    });
    this.#flash('Guardando…');
    try {
      const response = await fetch('api.php?action=save_setting', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ key: 'brand_config', value: JSON.stringify(changes) }),
      });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'No se pudo guardar la marca.');
      const saved = JSON.parse(result.value);
      const config = loadConfig();
      config.brand = { ...DEFAULT_BRAND, ...saved };
      applyBrand(config);
      if (!saveConfig(config)) throw new Error('La marca se guardó en la base de datos, pero no se pudo actualizar la caché local.');
      this.#flash(this.dataset.labelSaved);
    } catch (error) {
      this.#flash(`No se pudo guardar la marca: ${error.message}`, true);
    }
  }

  async #uploadLogo(body) {
    this.#flash('Guardando logo…');
    try {
      const response = await fetch('api.php?action=save_brand_logo', {
        method: 'POST',
        credentials: 'same-origin',
        body,
      });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'No se pudo guardar el logo.');
      if (!result.brand || typeof result.brand !== 'object') {
        throw new Error('El servidor no devolvió la marca guardada.');
      }
      const config = loadConfig();
      config.brand = { ...DEFAULT_BRAND, ...result.brand };
      applyBrand(config);
      if (!saveConfig(config)) throw new Error('El logo se guardó en la base de datos, pero no se pudo actualizar la caché local.');
      this.#flash(this.dataset.labelSaved);
    } catch (error) {
      this.#flash(`No se pudo guardar el logo: ${error.message}`, true);
    }
  }

  async #uploadFavicon(body) {
    this.#flash('Guardando favicon…');
    try {
      const response = await fetch('api.php?action=save_brand_favicon', {
        method: 'POST',
        credentials: 'same-origin',
        body,
      });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'No se pudo guardar el favicon.');
      if (!result.brand || typeof result.brand !== 'object') {
        throw new Error('El servidor no devolvió la marca guardada.');
      }
      const config = loadConfig();
      config.brand = { ...DEFAULT_BRAND, ...result.brand };
      applyBrand(config);
      if (!saveConfig(config)) throw new Error('El favicon se guardó en la base de datos, pero no se pudo actualizar la caché local.');
      this.#flash(this.dataset.labelSaved);
    } catch (error) {
      this.#flash(`No se pudo guardar el favicon: ${error.message}`, true);
    }
  }

  #onSubmit(event) {
    if (!(event.target instanceof HTMLFormElement)) return;
    if (event.target.matches('[data-res-window-form]')) {
      event.preventDefault();
      this.#saveReservationWindow(event.target);
      return;
    }
    if (!event.target.matches('[data-brand-form]')) return;
    event.preventDefault();
    this.#saveBrand();
  }

  async #onChange(event) {
    const input = event.target;
    if (input.matches?.('[data-res-advance-unit]')) {
      const value = this.querySelector('[data-res-advance-value]');
      if (!value) return;
      const multiplier = input.value === 'days' ? 1440 : 60;
      const settings = resSettings();
      value.max = input.value === 'days' ? '30' : '720';
      value.value = String(Math.max(1, Math.min(Number(value.max), Math.floor(settings.maxAdvanceMinutes / multiplier))));
      return;
    }
    if (!(input instanceof HTMLInputElement) || !input.files?.[0]) return;
    if (input.name === 'brand_favicon') {
      const file = input.files[0];
      input.value = '';
      if (file.size > 1024 * 1024) {
        this.#flash('El favicon debe pesar 1 MB o menos.', true);
        return;
      }
      const body = new FormData();
      body.append('favicon', file, file.name);
      await this.#uploadFavicon(body);
      return;
    }
    if (input.name !== 'brand_logo') return;
    try {
      const image = await shrink(input.files[0], 320);
      const blob = await (await fetch(image)).blob();
      const body = new FormData();
      body.append('logo', blob, 'brand-logo.png');
      await this.#uploadLogo(body);
    } catch (error) {
      this.#flash(`No se pudo preparar el logo: ${error.message}`, true);
    }
    input.value = '';
  }

  async #saveReservationWindow(form) {
    if (!form.reportValidity()) return;
    const amount = Number(form.querySelector('[data-res-advance-value]')?.value);
    const unit = form.querySelector('[data-res-advance-unit]')?.value;
    const multiplier = unit === 'days' ? 1440 : unit === 'hours' ? 60 : 0;
    const maxAdvanceMinutes = amount * multiplier;
    if (!Number.isInteger(maxAdvanceMinutes) || maxAdvanceMinutes < 60 || maxAdvanceMinutes > 43200) {
      this.#flash('Elige un límite de 1 a 720 horas o de 1 a 30 días.', true);
      return;
    }
    try {
      await this.#persistReservationSettings({ ...resSettings(), maxAdvanceMinutes });
      this.#flash(this.dataset.labelSaved);
    } catch (error) {
      this.#flash(error instanceof Error ? error.message : 'No se pudieron guardar las reglas de reservas.', true);
    }
  }

  async #persistReservationSettings(settings) {
    const saved = await saveResSettings(settings);
    try {
      await publish(this.dataset.topic, {
        t: 'settings',
        resMaxDays: saved.maxDays,
        maxAdvanceMinutes: saved.maxAdvanceMinutes,
        leadMin: saved.leadMin,
        graceMin: saved.graceMin,
        longStayMin: saved.longStayMin,
      });
    } catch (error) {
      throw new Error(`Las reglas se guardaron en MySQL, pero no se pudo avisar a las otras pantallas: ${error.message}`);
    }
    return saved;
  }

  async #onCommand(event) {
    if (event.command === '--remove-logo') {
      const body = new FormData();
      body.append('remove', '1');
      await this.#uploadLogo(body);
      return;
    }
    if (event.command === '--remove-favicon') {
      const body = new FormData();
      body.append('remove', '1');
      await this.#uploadFavicon(body);
      return;
    }
    if (event.command === '--res-set') {
      // data-key: leadMin/graceMin (5–120, de 5 en 5)
      const key = event.source?.dataset.key || 'leadMin';
      const delta = Number(event.source?.dataset.delta) || 0;
      const limits = { leadMin: [5, 120], graceMin: [5, 120], longStayMin: [5, 720] }[key];
      if (!limits) return;
      const settings = resSettings();
      settings[key] = Math.min(limits[1], Math.max(limits[0], settings[key] + delta));
      try {
        await this.#persistReservationSettings(settings);
        this.#flash(this.dataset.labelSaved);
      } catch (error) {
        this.#flash(error instanceof Error ? error.message : 'No se pudieron guardar las reglas de reservas.', true);
      }
    }
  }
}

/** Reduce una imagen a máx. `size` px (PNG para conservar transparencia). */
function shrink(file, size) {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onerror = () => reject(new Error('El navegador no pudo leer el logo.'));
    reader.onload = () => {
      const image = new Image();
      image.onerror = () => reject(new Error('El archivo seleccionado no es una imagen válida.'));
      image.onload = () => {
        const scale = Math.min(1, size / Math.max(image.width, image.height));
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(image.width * scale);
        canvas.height = Math.round(image.height * scale);
        const context = canvas.getContext('2d');
        if (!context) {
          reject(new Error('El navegador no pudo preparar el logo.'));
          return;
        }
        context.drawImage(image, 0, 0, canvas.width, canvas.height);
        try {
          resolve(canvas.toDataURL('image/png'));
        } catch (error) {
          reject(error);
        }
      };
      image.src = String(reader.result);
    };
    reader.readAsDataURL(file);
  });
}

if (!customElements.get('brand-settings')) customElements.define('brand-settings', BrandSettings);

</script>
<script type="offline/source" data-name="qr-cards.js">
import { DEFAULT_QR, DEFAULT_BRAND } from '@theme/config-store';
import { loadLayout, allTables, tableLink } from '@theme/staff-store';

/**
 * Tarjetas QR por mesa para imprimir y recortar (esquinas rectas y línea punteada de corte).
 * El administrador elige qué se muestra (logo, nombre, frase, mesa, zona, texto, detalles) y los colores.
 * La configuración se guarda en settings de MySQL y la vista previa se actualiza al editar.
 * Comandos: --qr-reset.
 */
class QrCards extends HTMLElement {
  #ac = null;
  #qr = structuredClone(DEFAULT_QR);
  #brand = { ...DEFAULT_BRAND };
  #rootUrl = '';
  #timer = 0;
  #rootTimer = 0;
  #saveChain = Promise.resolve();

  connectedCallback() {
    this.#ac = new AbortController();
    const opts = { signal: this.#ac.signal };
    this.addEventListener('input', (event) => this.#onField(event), opts);
    this.addEventListener('change', (event) => this.#onField(event), opts);
    this.addEventListener('command', (event) => {
      if (event.command !== '--qr-reset') return;
      this.#qr = structuredClone(DEFAULT_QR);
      this.#queueSaveQr();
      this.render();
    }, opts);
    window.addEventListener('mesa:config', () => this.render(), opts);
    window.addEventListener('staff:layout', () => this.render(), opts);
    this.#loadBrand();
    this.#loadQrConfig();
    this.#loadRootUrl();
    this.render();
  }

  disconnectedCallback() {
    this.#ac?.abort();
  }

  #onField(event) {
    const field = event.target;
    if (!(field instanceof HTMLInputElement || field instanceof HTMLTextAreaElement)) return;
    if (field.name === 'qr_root_url') {
      if (event.type === 'change') {
        const value = field.value.trim();
        if (value && !this.#validRootUrl(value)) {
          this.#setRootStatus('Escribe una dirección completa que empiece con http:// o https://.', true);
          return;
        }
        this.#persistRootUrl(value);
      }
      return;
    }
    if (field.dataset.qrShow) this.#qr.show[field.dataset.qrShow] = /** @type {HTMLInputElement} */ (field).checked;
    else if (field.dataset.qrColor) this.#qr.colors[field.dataset.qrColor] = field.value;
    else if (field.name === 'qr_text') this.#qr.text = field.value;
    else if (field.name === 'qr_details') this.#qr.details = field.value;
    else return;
    this.render();
    window.clearTimeout(this.#timer);
    this.#timer = window.setTimeout(() => this.#saveQrConfig(), event.type === 'input' && field.type !== 'checkbox' ? 300 : 0);
  }

  async #loadBrand() {
    try {
      const response = await fetch('api.php?action=setting&key=brand_config', { credentials: 'same-origin', cache: 'no-store' });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'No se pudo cargar la marca.');
      const brand = result.value ? JSON.parse(result.value) : {};
      if (!brand || typeof brand !== 'object' || Array.isArray(brand)) throw new Error('La marca guardada no tiene un formato válido.');
      this.#brand = { ...DEFAULT_BRAND, ...brand };
      this.render();
    } catch (error) {
      this.#setRootStatus(error instanceof Error ? error.message : 'No se pudo cargar la marca.', true);
    }
  }

  async #loadQrConfig() {
    try {
      const response = await fetch('api.php?action=setting&key=qr_config', { credentials: 'same-origin', cache: 'no-store' });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'No se pudo cargar el diseño de los códigos QR.');
      const saved = result.value ? JSON.parse(result.value) : {};
      if (!saved || typeof saved !== 'object' || Array.isArray(saved)) throw new Error('El diseño guardado no tiene un formato válido.');
      this.#qr = {
        ...structuredClone(DEFAULT_QR),
        ...saved,
        show: { ...DEFAULT_QR.show, ...(saved.show || {}) },
        colors: { ...DEFAULT_QR.colors, ...(saved.colors || {}) },
        rootUrl: this.#rootUrl,
      };
      this.render();
    } catch (error) {
      this.#setRootStatus(error instanceof Error ? error.message : 'No se pudo cargar el diseño de los códigos QR.', true);
    }
  }

  #queueSaveQr() {
    window.clearTimeout(this.#timer);
    this.#timer = window.setTimeout(() => this.#saveQrConfig(), 0);
  }

  #saveQrConfig() {
    const value = JSON.stringify({
      show: this.#qr.show,
      text: this.#qr.text,
      details: this.#qr.details,
      colors: this.#qr.colors,
    });
    const save = async () => {
      const response = await fetch('api.php?action=save_setting', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ key: 'qr_config', value }),
      });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'No se pudo guardar el diseño de los códigos QR.');
      this.#setRootStatus('Diseño guardado en la base de datos.');
    };
    this.#saveChain = this.#saveChain.then(save).catch((error) => {
      this.#setRootStatus(error instanceof Error ? error.message : 'No se pudo guardar el diseño de los códigos QR.', true);
    });
    return this.#saveChain;
  }

  #validRootUrl(value) {
    try {
      const url = new URL(value);
      return ['http:', 'https:'].includes(url.protocol) && Boolean(url.hostname) && !url.username && !url.password;
    } catch {
      return false;
    }
  }

  #setRootStatus(message, error = false) {
    const status = this.querySelector('[data-qr-root-status]');
    if (!status) return;
    status.textContent = message;
    status.dataset.error = String(error);
  }

  async #loadRootUrl() {
    try {
      const response = await fetch('api.php?action=setting&key=qr_root_url', { credentials: 'same-origin' });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'No se pudo cargar la URL de los códigos QR.');
      this.#rootUrl = result.value || '';
      this.render();
      this.#setRootStatus(this.#rootUrl
        ? 'URL de los códigos QR cargada desde la base de datos.'
        : 'Vacío: se usa esta dirección. En una red local, usa la IP de la computadora para escanear desde otro dispositivo.');
    } catch (error) {
      this.#setRootStatus(error instanceof Error ? error.message : 'No se pudo cargar la URL de los códigos QR.', true);
    }
  }

  async #persistRootUrl(value) {
    window.clearTimeout(this.#rootTimer);
    this.#rootTimer = window.setTimeout(async () => {
      try {
        const response = await fetch('api.php?action=save_setting', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ key: 'qr_root_url', value }),
        });
        const result = await response.json();
        if (!response.ok) throw new Error(result.error || 'No se pudo guardar la URL de los códigos QR.');
        this.#rootUrl = result.value || '';
        this.render();
        this.#setRootStatus(result.value
          ? 'URL guardada en la base de datos.'
          : 'URL eliminada. Se usa esta dirección; en una red local, usa la IP de la computadora para escanear desde otro dispositivo.');
      } catch (error) {
        this.#setRootStatus(error instanceof Error ? error.message : 'No se pudo guardar la URL de los códigos QR.', true);
      }
    }, 0);
  }

  #fillForm(qr) {
    this.querySelectorAll('[data-qr-show]').forEach((input) => { input.checked = Boolean(qr.show[input.dataset.qrShow]); });
    this.querySelectorAll('[data-qr-color]').forEach((input) => { input.value = qr.colors[input.dataset.qrColor] || '#000000'; });
    const text = this.querySelector('[name="qr_text"]');
    if (text && document.activeElement !== text) text.value = qr.text;
    const details = this.querySelector('[name="qr_details"]');
    if (details && document.activeElement !== details) details.value = qr.details;
    const rootUrl = this.querySelector('[name="qr_root_url"]');
    if (rootUrl && document.activeElement !== rootUrl) rootUrl.value = this.#rootUrl;
  }

  render() {
    const brand = this.#brand;
    const qr = this.#qr;
    this.#fillForm(qr);
    const grid = this.querySelector('[data-qr-grid]');
    const template = this.querySelector('template[data-qr-template]');
    if (!grid || !template) return;
    const name = brand.name || this.dataset.shopName || '';
    const color = (hex) => String(hex || '').replace('#', '');
    grid.replaceChildren(...allTables(loadLayout(), {}).map((table) => {
      const fragment = template.content.cloneNode(true);
      const card = fragment.querySelector('[data-q-card]');
      card.style.backgroundColor = qr.colors.card;
      card.style.color = qr.colors.ink;
      const logo = fragment.querySelector('[data-q-logo]');
      logo.hidden = !(qr.show.logo && brand.logo);
      if (!logo.hidden) logo.src = brand.logo;
      const show = (selector, visible, text) => {
        const node = fragment.querySelector(selector);
        node.hidden = !visible || !text;
        node.textContent = text || '';
      };
      show('[data-q-name]', qr.show.name, name);
      show('[data-q-tagline]', qr.show.tagline, brand.tagline);
      show('[data-q-code]', qr.show.code, table.code);
      show('[data-q-zone]', qr.show.zone, table.zoneName);
      show('[data-q-text]', qr.show.text, qr.text);
      show('[data-q-details]', qr.show.details, qr.details);
      const image = fragment.querySelector('img[data-q-img]');
      const link = tableLink(this.#rootUrl, table.code);
      image.hidden = !link;
      if (link) image.src = window.__offlineQr(link, color(qr.colors.qr), color(qr.colors.card));
      image.alt = `QR ${table.code}`;
      const error = fragment.querySelector('[data-q-error]');
      if (error) {
        error.hidden = Boolean(link);
        error.textContent = link ? '' : 'Configura una URL http(s) para generar este código QR.';
      }
      return fragment;
    }));
  }
}

if (!customElements.get('qr-cards')) customElements.define('qr-cards', QrCards);

</script>
<script type="offline/source" data-name="staff-router.js">
/**
 * <staff-router>: abre la vista del mesero o del administrador dentro de la portada.
 * Funciona con ?view=meseros / ?view=admin, con #meseros / #admin y con los botones
 * "Modo mesero" / "Modo administrador" (commandfor="staff-router" command="--meseros|--admin"),
 * aunque la tienda no cargue las plantillas alternas.
 */
class StaffRouter extends HTMLElement {
  #current = '';

  connectedCallback() {
    this.addEventListener('command', this);
    window.addEventListener('hashchange', this);
    this.#route();
  }

  disconnectedCallback() {
    this.removeEventListener('command', this);
    window.removeEventListener('hashchange', this);
  }

  /** @param {Event & { command?: string }} event */
  handleEvent(event) {
    if (event.type === 'hashchange') {
      this.#route();
      return;
    }
    const view = String(event.command || '').replace(/^--/, '');
    if (!view) return;
    if (window.location.hash !== `#${view}`) window.location.hash = view;
    else this.#route();
  }

  #route() {
    const params = new URLSearchParams(window.location.search);
    // Un link de mesa (?mesa=A2) siempre abre la carta del comensal.
    const view = params.has('mesa') ? '' : (window.location.hash.replace('#', '') || params.get('view') || '');
    if (view === this.#current) return;
    // Si la plantilla alterna ya trajo la vista, no la duplicamos.
    if (!this.#current && document.querySelector('waiter-app, admin-panel')) return;
    if (this.#current && !view) {
      window.location.reload();
      return;
    }
    const template = this.querySelector(`template[data-view="${CSS.escape(view)}"]`);
    if (!template) return;
    if (this.#current) {
      // Cambiar de vista con todo limpio (conexiones en vivo y sonido).
      window.location.reload();
      return;
    }
    this.#current = view;
    // Vistas del personal: sin el menú ni el pie de la tienda, como una app.
    document.documentElement.dataset.staff = view;

    const container = this.parentElement;
    if (container) {
      Array.from(container.children).forEach((child) => {
        if (child !== this && child instanceof HTMLElement && !(child instanceof HTMLDialogElement) && !child.hasAttribute('data-staff-overlay')) {
          child.style.setProperty('display', 'none', 'important');
        }
      });
    }
    this.hidden = false;
    this.append(template.content.cloneNode(true));
    document.title = `MENU · ${template.dataset.title || 'Personal'}`;
    window.scrollTo({ top: 0 });

    const modules = (template.dataset.modules || '').split(' ').filter(Boolean);
    modules.forEach((src) => { import(window.__offlineAsset ? window.__offlineAsset(src) : src); });
    // Versión sin internet: arrancar también las piezas que trae la vista (entrada con PIN, calendario, configuración, QR).
    this.querySelectorAll('script[type="offline/module"]').forEach((script) => {
      const url = window.__offlineAsset ? window.__offlineAsset(script.dataset.asset) : '';
      if (url && url.startsWith('blob:')) import(url).catch((error) => console.error('Mesa Dorada:', script.dataset.asset, error));
    });
  }
}

if (!customElements.get('staff-router')) customElements.define('staff-router', StaffRouter);

</script>
<script type="offline/source" data-name="table-gate.js">
/**
 * <table-gate> — Inicia o conecta al cliente con el servicio activo de una mesa.
 * La referencia local de la mesa es una caché; el estado real siempre se valida con MySQL.
 * Comandos (commandfor = id): --more, --less, --change (cambiar de mesa).
 */
import { publish, subscribe } from '@theme/live';

const SESSION_KEY = 'mesa-dorada:session';
const CODE = /^[A-Z]{1,3}[0-9]{1,3}$/;

class TableGate extends HTMLElement {
  #ac;
  #tables = new Set();
  #statusTimer;
  #statusCheckBusy = false;
  #statusCheckFailed = false;
  #startBusy = false;
  #noticeTimer = 0;
  #noticeHideTimer = 0;

  connectedCallback() {
    this.#ac = new AbortController();
    const opts = { signal: this.#ac.signal };
    const form = this.querySelector('form');
    const tableInput = this.querySelector('[name="mesa"]');
    const submitButton = form?.querySelector('[type="submit"]');
    const urlTable = (new URL(window.location.href).searchParams.get('mesa') || '').trim().toUpperCase();

    this.#listen();
    this.#statusTimer = window.setInterval(() => this.#verifySession(), 5000);
    document.addEventListener('visibilitychange', () => {
      if (document.visibilityState === 'visible') this.#verifySession();
    }, opts);
    this.#loadTables(tableInput).then(async () => {
      if (!this.#tables.size) throw new Error('El administrador aún no ha creado mesas.');
      let session = this.#session();
      if (session && !this.#tables.has(session.table)) {
        window.sessionStorage.removeItem(SESSION_KEY);
        session = null;
      }

      if (session) {
        tableInput.value = session.table;
        tableInput.disabled = true;
        this.dataset.qr = 'true';
        this.querySelectorAll('[data-qr-table]').forEach((node) => { node.textContent = session.table; });
      } else if (CODE.test(urlTable) && this.#tables.has(urlTable)) {
        tableInput.value = urlTable;
        tableInput.disabled = true;
        this.dataset.qr = 'true';
        this.querySelectorAll('[data-qr-table]').forEach((node) => { node.textContent = urlTable; });
      } else {
        tableInput.disabled = false;
        if (CODE.test(urlTable)) this.#status(`La mesa ${urlTable} no está configurada. Elige una mesa disponible.`, true);
      }
      if (submitButton) submitButton.disabled = !this.dataset.qr && !this.#tables.has(tableInput.value);

      if (session) {
        this.dataset.checking = 'true';
        const active = await this.#activeTable(session.table);
        delete this.dataset.checking;
        if (active?.active) {
          this.#enter({
            ...session,
            guests: active.guests || session.guests,
            startedAt: active.openedAt || session.startedAt,
            recentlyStarted: false,
          });
        } else {
          this.#eject(tableInput, active?.reserved
            ? 'Esta mesa está reservada. Elige otra mesa o consulta al personal.'
            : 'El servicio de esta mesa terminó. Escanea el código para iniciar una nueva visita.');
        }
      } else if (this.dataset.qr) {
        this.dataset.checking = 'true';
        const active = await this.#activeTable(urlTable);
        delete this.dataset.checking;
        if (active?.active) this.#join(urlTable, active);
        else if (active?.reserved) this.#status('Esta mesa está reservada. Consulta al personal para continuar.', true);
      }
    }).catch((reason) => {
      if (this.#session() || CODE.test(urlTable)) {
        this.#eject(tableInput, 'No pudimos confirmar el servicio de esta mesa. Revisa tu conexión y vuelve a escanear el código.');
        return;
      }
      if (tableInput) tableInput.disabled = true;
      if (submitButton) submitButton.disabled = true;
      this.#status(reason instanceof Error ? reason.message : 'No se pudieron cargar las mesas.', true);
    });

    form?.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (this.#startBusy) return;
      const table = String(tableInput?.value || '').trim().toUpperCase();
      if (!CODE.test(table) || !this.#tables.has(table)) {
        this.#status(this.dataset.invalidLabel, true);
        tableInput?.focus();
        return;
      }
      this.#startBusy = true;
      if (submitButton) submitButton.disabled = true;
      let startedByThisRequest = false;
      try {
        let active = await this.#activeTable(table);
        if (active?.active) {
          this.#join(table, active);
          return;
        }
        if (active?.reserved) {
          this.#status('Esta mesa está reservada. Elige otra mesa o consulta al personal.', true);
          return;
        }

        const result = await publish(this.dataset.topic, {
          t: 'start',
          table,
          guests: this.#guests(),
          name: '',
          guest_start: true,
        });
        startedByThisRequest = result.serviceStarted === true;
        active = await this.#activeTable(table);
        if (!active?.active) {
          if (active?.reserved) {
            this.#status('Esta mesa está reservada. Elige otra mesa o consulta al personal.', true);
            return;
          }
          throw new Error('No pudimos confirmar el inicio de la mesa. Revisa tu conexión e inténtalo de nuevo.');
        }
        if (startedByThisRequest) {
          this.#enter({
            ...active,
            table,
            guests: active.guests || this.#guests(),
            startedAt: active.openedAt || new Date().toISOString(),
            recentlyStarted: true,
          });
        } else {
          this.#join(table, active);
        }
      } catch (error) {
        console.error('MENU: no se pudo iniciar o confirmar el servicio de la mesa.', error);
        try {
          const active = await this.#activeTable(table);
          if (active?.active) {
            if (startedByThisRequest) {
              this.#enter({
                ...active,
                table,
                guests: active.guests || this.#guests(),
                startedAt: active.openedAt || new Date().toISOString(),
                recentlyStarted: true,
              });
            } else {
              this.#join(table, active);
            }
            return;
          }
          if (active?.reserved) {
            this.#status('Esta mesa está reservada. Elige otra mesa o consulta al personal.', true);
            return;
          }
        } catch (verificationError) {
          console.error('MENU: no se pudo verificar el estado después del intento de inicio.', verificationError);
        }
        this.#status(error instanceof Error ? error.message : 'No se pudo iniciar el servicio de esta mesa.', true);
      } finally {
        this.#startBusy = false;
        if (submitButton) submitButton.disabled = !this.#tables.has(tableInput.value);
      }
    }, opts);

    tableInput?.addEventListener('change', () => {
      this.#status('');
      if (submitButton && !this.dataset.qr) submitButton.disabled = !this.#tables.has(tableInput.value);
    }, opts);

    this.addEventListener('command', (event) => {
      if (event.command === '--more') this.#setGuests(this.#guests() + 1);
      if (event.command === '--less') this.#setGuests(this.#guests() - 1);
      if (event.command === '--change-table') this.#reset(tableInput);
      if (event.command === '--guests') this.#setGuests(parseInt(event.source?.dataset.guests, 10) || 2);
    }, opts);

  }

  #unsubscribe;

  async #loadTables(tableInput) {
    if (!tableInput) throw new Error('No se encontró el selector de mesas.');
    this.#tables.clear();
    const response = await fetch('api.php?action=public_tables', {
      headers: { Accept: 'application/json' },
      cache: 'no-store',
    });
    let result;
    try {
      result = await response.json();
    } catch {
      throw new Error('No se pudo leer la lista de mesas.');
    }
    if (!response.ok) throw new Error(result?.error || 'No se pudo cargar la lista de mesas.');
    if (!result || !Array.isArray(result.tables)) throw new Error('La lista de mesas recibida no es válida.');

    const placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = 'Elige mesa';
    tableInput.replaceChildren(placeholder);
    const groups = new Map();
    result.tables.forEach((table) => {
      const code = String(table.code || '').trim().toUpperCase();
      if (!CODE.test(code)) return;
      const letter = String(table.zone_letter || code.match(/^[A-Z]+/)?.[0] || '').trim().toUpperCase();
      if (!groups.has(letter)) groups.set(letter, []);
      groups.get(letter).push({ ...table, code });
      this.#tables.add(code);
    });
    [...groups.keys()].sort((a, b) => a.localeCompare(b, 'es', { numeric: true })).forEach((letter) => {
      const tables = groups.get(letter);
      const zone = String(tables[0]?.zone || '').trim();
      const group = document.createElement('optgroup');
      group.label = zone ? `${letter} · ${zone}` : letter;
      tables.sort((a, b) => a.code.localeCompare(b.code, 'es', { numeric: true }));
      tables.forEach((table) => {
        const option = document.createElement('option');
        option.value = table.code;
        option.textContent = table.code;
        group.append(option);
      });
      tableInput.append(group);
    });
  }

  /** Escucha el canal en vivo para saber qué mesas ya tienen servicio. */
  #listen() {
    if (!this.dataset.topic) return;
    this.#unsubscribe = subscribe(this.dataset.topic, (event, isLive) => {
      if (isLive && event.t === 'palette') {
        document.dispatchEvent(new CustomEvent('mesa:catalog-changed'));
      }
      if (isLive && event.t === 'free' && event.table === this.#session()?.table) {
        this.#eject(this.querySelector('[name="mesa"]'), 'El servicio terminó. Escanea el código para iniciar una nueva visita.');
      }
    });
  }

  /** Devuelve la mesa si ya está abierta (alguien la inició o pidió algo), o null. */
  async #activeTable(code) {
    const params = new URLSearchParams({ action: 'table_status', table: code });
    let lastError;
    for (let attempt = 0; attempt < 3; attempt += 1) {
      try {
        const response = await fetch(`api.php?${params}`, {
          credentials: 'same-origin',
          headers: { Accept: 'application/json' },
          cache: 'no-store',
        });
        let result;
        try { result = await response.json(); }
        catch { throw new Error('El servidor devolvió una respuesta inválida al consultar la mesa.'); }
        if (!response.ok) {
          const error = new Error(result?.error || 'No se pudo consultar el estado de la mesa.');
          error.status = response.status;
          throw error;
        }
        if (typeof result?.active !== 'boolean') throw new Error('El estado de la mesa recibido no es válido.');
        if (result.active) {
          return {
            active: true,
            guests: Number(result.guests) || 1,
            openedAt: result.opened_at || new Date().toISOString(),
            recentlyStarted: result.recently_started === true,
          };
        }
        return result.reserved ? { active: false, reserved: true } : null;
      } catch (error) {
        lastError = error;
        if (error?.status && error.status < 500) throw error;
        if (attempt < 2) await new Promise((resolve) => window.setTimeout(resolve, 350 * (attempt + 1)));
      }
    }
    throw lastError || new Error('No se pudo consultar el estado de la mesa.');
  }

  #join(table, active) {
    this.#enter({
      table,
      guests: active.guests || 1,
      startedAt: active.openedAt || new Date().toISOString(),
      recentlyStarted: false,
      joined: true,
    });
    window.scrollTo({ top: 0 });
  }

  disconnectedCallback() {
    this.#unsubscribe?.();
    this.#ac?.abort();
    window.clearInterval(this.#statusTimer);
    window.clearTimeout(this.#noticeTimer);
    window.clearTimeout(this.#noticeHideTimer);
  }

  async #verifySession() {
    const session = this.#session();
    if (!session || this.#statusCheckBusy || this.dataset.checking === 'true' || document.visibilityState !== 'visible') return;
    this.#statusCheckBusy = true;
    try {
      const active = await this.#activeTable(session.table);
      this.#statusCheckFailed = false;
      if (!active?.active && this.#session()?.table === session.table) {
        this.#eject(this.querySelector('[name="mesa"]'), active?.reserved
          ? 'Esta mesa está reservada. Elige otra mesa o consulta al personal.'
          : 'El servicio de esta mesa terminó. Escanea el código para iniciar una nueva visita.');
      }
    } catch (error) {
      if (!this.#statusCheckFailed) {
        console.error('MENU: no se pudo comprobar el estado de la mesa del cliente.', error);
        this.#statusCheckFailed = true;
      }
      if (this.#session()?.table === session.table) {
        this.#eject(this.querySelector('[name="mesa"]'), 'No pudimos confirmar el servicio de esta mesa. Revisa tu conexión y vuelve a escanear el código.');
      }
    } finally {
      this.#statusCheckBusy = false;
    }
  }

  #reset(tableInput, reason = 'changed') {
    const session = this.#session();
    window.clearTimeout(this.#noticeTimer);
    window.clearTimeout(this.#noticeHideTimer);
    const notice = document.querySelector('[data-entry-notice]');
    if (notice) {
      notice.hidden = true;
      delete notice.dataset.state;
    }
    window.sessionStorage.removeItem(SESSION_KEY);
    delete document.documentElement.dataset.started;
    const url = new URL(window.location.href);
    if (url.searchParams.has('mesa')) {
      url.searchParams.delete('mesa');
      window.history.replaceState(window.history.state, '', `${url.pathname}${url.search}${url.hash}`);
    }
    if (session?.table) {
      document.dispatchEvent(new CustomEvent('table-session:change', {
        detail: { table: session.table, joined: false, fresh: false, cleared: true, reason },
      }));
    }
    if (tableInput) {
      tableInput.disabled = false;
      tableInput.value = '';
    }
    const submitButton = this.querySelector('form [type="submit"]');
    if (submitButton) submitButton.disabled = true;
    delete this.dataset.qr;
    this.#status('');
    window.scrollTo({ top: 0 });
  }

  #session() {
    try {
      const session = JSON.parse(window.sessionStorage.getItem(SESSION_KEY) || 'null');
      if (session?.table && CODE.test(String(session.table))) return session;
    } catch { /* sesión inválida */ }
    window.sessionStorage.removeItem(SESSION_KEY);
    return null;
  }

  #eject(tableInput, message) {
    this.#reset(tableInput, 'released');
    this.#status(message, true);
  }

  #guests() {
    const value = parseInt(this.querySelector('[name="comensales"]')?.value, 10);
    return Number.isFinite(value) ? Math.min(20, Math.max(1, value)) : 2;
  }

  #setGuests(value) {
    const input = this.querySelector('[name="comensales"]');
    const guests = Math.min(20, Math.max(1, value));
    if (input) input.value = String(guests);
    this.querySelectorAll('[data-guests]').forEach((chip) => {
      chip.setAttribute('aria-pressed', String(chip.dataset.guests === String(guests)));
    });
  }

  #status(message, isError = false) {
    const node = this.querySelector('[data-status]');
    if (!node) return;
    node.textContent = message || '';
    node.dataset.error = String(isError);
  }

  #enter(session) {
    if (!this.#tables.has(session.table)) {
      this.#status(this.dataset.invalidLabel, true);
      return;
    }
    const { joined, ...stored } = session;
    window.sessionStorage.setItem(SESSION_KEY, JSON.stringify(stored));
    document.documentElement.dataset.started = 'true';
    document.querySelectorAll('[data-session-table]').forEach((node) => { node.textContent = session.table; });
    document.dispatchEvent(new CustomEvent('table-session:change', { detail: { ...session, fresh: false } }));
    this.#showEntryNotice(session.recentlyStarted === true);
  }

  #showEntryNotice(recentlyStarted) {
    const notice = document.querySelector('[data-entry-notice]');
    if (!notice) return;
    const title = notice.querySelector('[data-entry-title]');
    const message = notice.querySelector('[data-entry-message]');
    const configuredWelcome = this.querySelector('[data-brand-welcome="welcomeMessage"]')?.textContent.trim();
    notice.dataset.kind = recentlyStarted ? 'welcome' : 'attending';
    if (title) title.textContent = recentlyStarted ? (configuredWelcome || 'Bienvenidos a la mesa') : 'Esta mesa ya está siendo atendida';
    if (message) {
      message.textContent = recentlyStarted
        ? 'El equipo ya está avisado.'
        : 'Puedes consultar la carta.';
    }
    window.clearTimeout(this.#noticeTimer);
    window.clearTimeout(this.#noticeHideTimer);
    notice.hidden = false;
    notice.dataset.state = 'visible';
    this.#noticeTimer = window.setTimeout(() => {
      notice.dataset.state = 'leaving';
      this.#noticeHideTimer = window.setTimeout(() => {
        notice.hidden = true;
        delete notice.dataset.state;
      }, 260);
    }, 1600);
    if (recentlyStarted && title) this.#loadWelcomeMessage(notice, title);
  }

  async #loadWelcomeMessage(notice, title) {
    try {
      const response = await fetch('api.php?action=setting&key=brand_config', {
        credentials: 'same-origin',
        headers: { Accept: 'application/json' },
        cache: 'no-store',
      });
      let result;
      try { result = await response.json(); }
      catch { throw new Error('No se pudo leer el mensaje de bienvenida guardado.'); }
      if (!response.ok) throw new Error(result.error || 'No se pudo cargar el mensaje de bienvenida.');
      const brand = result.value ? JSON.parse(result.value) : {};
      if (!brand || typeof brand !== 'object' || Array.isArray(brand)) {
        throw new Error('El mensaje de bienvenida guardado no tiene un formato válido.');
      }
      if (!notice.hidden && notice.dataset.kind === 'welcome' && typeof brand.welcomeMessage === 'string' && brand.welcomeMessage.trim()) {
        title.textContent = brand.welcomeMessage.trim();
      }
    } catch (error) {
      console.error('MENU: no se pudo cargar el mensaje de bienvenida desde la base de datos.', error);
    }
  }
}

if (!customElements.get('table-gate')) customElements.define('table-gate', TableGate);

</script>
<script type="offline/source" data-name="menu-config.js">
import { loadConfig, onConfig, applyPalette, sampleDishes, dishWithChanges, applyBrand } from '@theme/config-store';

/**
 * Aplica la configuración local del administrador en toda la portada:
 * paleta de colores y cambios a los platos de ejemplo (nombre, descripción, precio, foto,
 * recomendado, visible, alérgenos y "combina con"). Los datos originales nunca se borran.
 */
class MenuConfig extends HTMLElement {
  connectedCallback() {}

  #money(cents) {
    const amount = Math.round((Number(cents) || 0) / 100);
    const template = this.dataset.moneyFormat || '${{amount}}';
    const formatted = amount.toLocaleString('es-CO');
    return template.replace(/\{\{\s*amount[a-z_]*\s*\}\}/, formatted);
  }

  #apply() {
    const config = loadConfig();
    applyPalette(config);
    applyBrand(config);
    const dishes = sampleDishes();
    if (!dishes.length) return;
    const byId = Object.fromEntries(dishes.map((dish) => [dish.id, dish]));
    const allergens = Object.fromEntries(config.allergens.map((item) => [item.id, item]));
    for (const original of dishes) {
      const dish = dishWithChanges(original, config);
      this.#paintCard(dish, allergens);
      this.#paintSheet(dish, allergens, byId, config);
    }
  }

  #paintCard(dish, allergens) {
    const card = document.querySelector(`[data-dish="${dish.id}"]`);
    if (!card) return;
    card.hidden = dish.hidden === true;
    const set = (selector, text) => { const node = card.querySelector(selector); if (node && node.textContent !== text) node.textContent = text; };
    set('[data-dish-name]', dish.name);
    set('[data-dish-desc]', dish.desc);
    set('[data-dish-price]', this.#money(dish.price));
    const rec = card.querySelector('[data-dish-rec]');
    if (rec) rec.hidden = !(dish.rec ?? String(dish.cats).split(' ').includes('sug'));
    const img = card.querySelector('img');
    if (img && dish.photo && img.getAttribute('src') !== dish.photo) {
      img.removeAttribute('srcset');
      img.src = dish.photo;
    }
    const icons = card.querySelector('[data-allergen-icons]');
    if (icons) {
      const list = (dish.allergens || []).map((id) => allergens[id]).filter(Boolean);
      icons.replaceChildren();
      if (list.length) {
        const row = document.createElement('span');
        row.className = 'mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none';
        row.title = list.map((item) => item.name).join(', ');
        const label = document.createElement('span');
        label.className = 'sr-only';
        label.textContent = `${this.dataset.labelAllergens || ''}: ${row.title}`;
        row.append(label, ...list.map((item) => {
          const icon = document.createElement('span');
          icon.setAttribute('aria-hidden', 'true');
          icon.textContent = item.icon || '•';
          return icon;
        }));
        icons.append(row);
      }
    }
  }

  #paintSheet(dish, allergens, byId, config) {
    const sheet = document.getElementById(`dish-${dish.id}-sheet`);
    const dialog = document.getElementById(`dish-${dish.id}`);
    if (!sheet || !dialog) return;
    sheet.dataset.title = dish.name;
    const title = dialog.querySelector(`#dish-${CSS.escape(dish.id)}-title`);
    if (title && title.firstChild) {
      const textNode = [...title.childNodes].find((node) => node.nodeType === Node.TEXT_NODE && node.textContent.trim());
      if (textNode) textNode.textContent = dish.name;
      else title.textContent = dish.name;
    }
    const desc = dialog.querySelector('[data-sheet-desc]');
    if (desc && desc.textContent.trim() !== dish.desc) desc.textContent = dish.desc;
    if (!dish.options) {
      sheet.dataset.price = String(dish.price);
      dialog.querySelectorAll('[data-unit-price]').forEach((node) => { node.textContent = this.#money(dish.price); });
      const qty = parseInt(dialog.querySelector('[data-quantity]')?.value || '1', 10) || 1;
      dialog.querySelectorAll('[data-total-price]').forEach((node) => { node.textContent = this.#money(dish.price * qty); });
    }
    if (dish.photo) {
      const first = dialog.querySelector('[data-gallery] img');
      if (first && first.getAttribute('src') !== dish.photo) {
        first.removeAttribute('srcset');
        first.src = dish.photo;
      }
      sheet.dataset.thumb = dish.photo;
    }
    if (!dish.changed) return;

    const slot = dialog.querySelector('[data-allergen-slot]');
    if (slot) {
      const list = (dish.allergens || []).map((id) => allergens[id]).filter(Boolean);
      slot.replaceChildren();
      if (list.length) {
        const section = document.createElement('section');
        section.className = 'mt-4 rounded-[16px] bg-surface-secondary/60 p-3';
        const heading = document.createElement('p');
        heading.className = 'text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70';
        heading.textContent = this.dataset.labelAllergens || '';
        const ul = document.createElement('ul');
        ul.setAttribute('role', 'list');
        ul.className = 'mt-2 flex flex-wrap gap-1.5';
        ul.append(...list.map((item) => {
          const li = document.createElement('li');
          li.className = 'inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10';
          const icon = document.createElement('span');
          icon.setAttribute('aria-hidden', 'true');
          icon.textContent = item.icon || '•';
          li.append(icon, item.name);
          return li;
        }));
        const note = document.createElement('p');
        note.className = 'mt-2 text-xs text-on-surface/65';
        note.textContent = this.dataset.labelAllergensNote || '';
        section.append(heading, ul, note);
        slot.append(section);
      }
    }

    const pairsSlot = dialog.querySelector('[data-pairs-slot]');
    if (pairsSlot) {
      const pairs = (dish.pairs || []).map((id) => byId[id]).filter(Boolean).map((pair) => dishWithChanges(pair, config)).filter((pair) => !pair.hidden);
      pairsSlot.replaceChildren();
      if (pairs.length) {
        const section = document.createElement('section');
        section.className = 'mt-4';
        const heading = document.createElement('p');
        heading.className = 'text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70';
        heading.textContent = this.dataset.labelPairs || '';
        const ul = document.createElement('ul');
        ul.setAttribute('role', 'list');
        ul.className = 'mt-2 flex flex-wrap gap-1.5';
        ul.append(...pairs.map((pair) => {
          const li = document.createElement('li');
          const button = document.createElement('button');
          button.type = 'button';
          button.setAttribute('commandfor', `dish-${pair.id}`);
          button.setAttribute('command', 'show-modal');
          button.className = 'inline-flex h-8 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40';
          const price = document.createElement('span');
          price.className = 'text-on-surface/60 tabular-nums';
          price.textContent = this.#money(pair.price);
          button.append(`${pair.name} `, price);
          li.append(button);
          return li;
        }));
        section.append(heading, ul);
        pairsSlot.append(section);
      }
    }
  }
}

if (!customElements.get('menu-config')) customElements.define('menu-config', MenuConfig);

</script>
<script type="offline/source" data-name="menu-tabs.js">
/**
 * <menu-tabs> — Pestañas de categorías de la carta.
 * Botones [role=tab] con command="--show" y data-panel (id del panel).
 */
class MenuTabs extends HTMLElement {
  #ac;

  connectedCallback() {
    this.#ac = new AbortController();
    this.addEventListener('command', (event) => {
      if (event.command !== '--show') return;
      const panelId = event.source?.dataset?.panel;
      if (panelId) this.#select(panelId, event.source);
    }, { signal: this.#ac.signal });
  }

  disconnectedCallback() {
    this.#ac?.abort();
  }

  #select(panelId, tab) {
    this.querySelectorAll('[role="tab"]').forEach((button) => {
      const active = button.dataset.panel === panelId;
      button.setAttribute('aria-selected', String(active));
      button.tabIndex = active ? 0 : -1;
    });
    this.querySelectorAll('[role="tabpanel"]').forEach((panel) => { panel.hidden = panel.id !== panelId; });
    tab.scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'smooth' });
    const top = this.getBoundingClientRect().top + window.scrollY - 8;
    if (window.scrollY > top) window.scrollTo({ top, behavior: 'smooth' });
  }
}

if (!customElements.get('menu-tabs')) customElements.define('menu-tabs', MenuTabs);

</script>
<script type="offline/source" data-name="s-dialog.js">
/**
 * <s-dialog> — Dialog Web Component
 * Handles backdrop-click-to-close for native <dialog> modals.
 * Open/close and password visibility are driven by Invoker Commands.
 *
 * Focus management (WCAG 2.4.3):
 *   Captures the native show-modal command source or the active element for a
 *   programmatic showModal(), then restores the original or same-ID replacement.
 *
 * Attributes:
 *   close-on-navigate — close the dialog when an <a> inside it is clicked
 *                       (useful with client-side navigation)
 *   open-on-connect   — open modally after connection (for server-returned feedback)
 *   reset-on-close    — reset forms, password visibility, and marked error state
 *
 * Commands:
 *   --toggle-password — toggle the password input named by event.source aria-controls
 */
class SDialog extends HTMLElement {
  #dialog;
  #ac;
  #triggerElement = null;
  #triggerElementId = null;
  #originalShowModal = null;

  connectedCallback() {
    this.#dialog = this.querySelector('dialog');
    if (!this.#dialog) return;

    this.#ac = new AbortController();
    const opts = { signal: this.#ac.signal };

    this.#interceptShowModal();

    // CommandEvent does not bubble, so capture its source on the controlled dialog.
    this.#dialog.addEventListener('command', (e) => {
      if (!(e.source instanceof HTMLElement)) return;

      if (e.command === 'show-modal') {
        this.#triggerElement = e.source;
        this.#triggerElementId = e.source.id || null;
        return;
      }

      if (e.command === '--toggle-password') {
        e.preventDefault();
        this.#togglePassword(e.source);
      }
    }, opts);

    this.#dialog.addEventListener('close', () => {
      if (this.hasAttribute('reset-on-close')) this.#resetContent();
      this.#restoreFocus();
    }, opts);

    this.#dialog.addEventListener('click', (e) => {
      if (e.target === this.#dialog) this.#dialog.close();
    }, opts);

    this.#setupBreakpointListener();

    if (this.hasAttribute('close-on-navigate')) {
      this.addEventListener('click', (e) => {
        if (e.target.closest('a')) this.#dialog.close();
      }, opts);
    }

    if (this.hasAttribute('open-on-connect') && !this.#dialog.open) {
      this.#dialog.showModal();
    }
  }

  disconnectedCallback() {
    this.#ac?.abort();
    // Restore original showModal to support reconnect (DOM move)
    if (this.#dialog && this.#originalShowModal) {
      this.#dialog.showModal = this.#originalShowModal;
      this.#originalShowModal = null;
    }
  }

  #interceptShowModal() {
    if (this.#originalShowModal) return;
    this.#originalShowModal = this.#dialog.showModal.bind(this.#dialog);
    this.#dialog.showModal = (...args) => {
      const activeElement = document.activeElement;
      if (
        activeElement instanceof HTMLElement
        && activeElement !== document.body
        && activeElement !== document.documentElement
        && !this.#triggerElement
      ) {
        this.#triggerElement = activeElement;
        this.#triggerElementId = activeElement.id || null;
      }
      return this.#originalShowModal(...args);
    };
  }

  #togglePassword(source) {
    const inputId = source.getAttribute('aria-controls');
    const input = inputId ? document.getElementById(inputId) : null;
    if (!(input instanceof HTMLInputElement) || !this.#dialog.contains(input)) return;
    if (input.type !== 'password' && input.type !== 'text') return;

    const reveal = input.type === 'password';
    const label = reveal ? source.dataset.hideLabel : source.dataset.showLabel;
    input.type = reveal ? 'text' : 'password';
    source.setAttribute('aria-pressed', String(reveal));

    const labelElement = source.querySelector('[data-password-toggle-label]');
    if (label && labelElement) labelElement.textContent = label;
  }

  #resetContent() {
    const form = this.#dialog.closest('form');
    form?.reset();

    for (const source of this.#dialog.querySelectorAll('button[command="--toggle-password"]')) {
      const inputId = source.getAttribute('aria-controls');
      const input = inputId ? document.getElementById(inputId) : null;
      if (input instanceof HTMLInputElement && this.#dialog.contains(input)) input.type = 'password';
      source.setAttribute('aria-pressed', 'false');

      const label = source.dataset.showLabel;
      const labelElement = source.querySelector('[data-password-toggle-label]');
      if (label && labelElement) labelElement.textContent = label;
    }

    const errors = [...this.#dialog.querySelectorAll('[data-dialog-error]')];
    const errorIds = new Set(errors.map((error) => error.id).filter(Boolean));
    for (const error of errors) error.hidden = true;

    for (const control of this.#dialog.querySelectorAll('[aria-invalid="true"]')) {
      control.removeAttribute('aria-invalid');
      const describedBy = (control.getAttribute('aria-describedby') || '')
        .split(/\s+/)
        .filter((id) => id && !errorIds.has(id));
      if (describedBy.length > 0) control.setAttribute('aria-describedby', describedBy.join(' '));
      else control.removeAttribute('aria-describedby');
    }
  }

  #restoreFocus() {
    const trigger = this.#triggerElement;
    const triggerId = this.#triggerElementId;
    this.#triggerElement = null;
    this.#triggerElementId = null;

    if (this.#canRestoreFocus(trigger)) {
      trigger.focus();
      return;
    }

    const replacement = triggerId ? document.getElementById(triggerId) : null;
    if (this.#canRestoreFocus(replacement)) replacement.focus();
  }

  #canRestoreFocus(element) {
    return element instanceof HTMLElement
      && element.isConnected
      && element !== document.body
      && element !== document.documentElement
      && !element.hidden;
  }

  #setupBreakpointListener() {
    const breakpoints = { sm: '40rem', md: '48rem', lg: '64rem', xl: '80rem' };

    for (const [bp, width] of Object.entries(breakpoints)) {
      if (this.#dialog.classList.contains(`${bp}:hidden`)) {
        const mq = window.matchMedia(`(min-width: ${width})`);
        const handler = (e) => { if (e.matches && this.#dialog.open) this.#dialog.close(); };
        mq.addEventListener('change', handler);
        this.#ac.signal.addEventListener('abort', () => mq.removeEventListener('change', handler));
        return;
      }
      if (this.#dialog.classList.contains(`max-${bp}:hidden`)) {
        const mq = window.matchMedia(`(width < ${width})`);
        const handler = (e) => { if (e.matches && this.#dialog.open) this.#dialog.close(); };
        mq.addEventListener('change', handler);
        this.#ac.signal.addEventListener('abort', () => mq.removeEventListener('change', handler));
        return;
      }
    }
  }
}

customElements.define('s-dialog', SDialog);

</script>
<script type="offline/source" data-name="dish-sheet.js">
/**
 * <dish-sheet> — Ficha de plato.
 * Comandos: --increase / --decrease (cantidad), --add (agrega a "Mi pedido").
 * Las opciones (radio con data-option-price) actualizan el precio mostrado.
 * --add emite `order-list:add` en document con { key, title, option, qty, aderezos }.
 */
class DishSheet extends HTMLElement {
  #ac;

  connectedCallback() {
    this.#ac = new AbortController();
    const opts = { signal: this.#ac.signal };

    this.addEventListener('command', (event) => {
      if (event.command === '--increase') this.#step(1);
      if (event.command === '--decrease') this.#step(-1);
      if (event.command === '--add') this.#add();
      if (event.command === '--prev') this.#slide(-1);
      if (event.command === '--next') this.#slide(1);
    }, opts);

    this.addEventListener('change', (event) => {
      const target = event.target;
      if (target instanceof HTMLInputElement && target.matches('[data-quantity]')) this.#renderPrice();
      if (target instanceof HTMLInputElement && target.dataset.optionPrice) {
        this.dataset.price = target.dataset.optionPrice;
        this.#renderPrice();
      }
      if (target instanceof HTMLInputElement && target.matches('[data-aderezo]')) this.#renderPrice();
    }, opts);

    // Al cerrar, la ficha vuelve a quedar limpia (sin aderezos marcados ni modo edición).
    this.closest('dialog')?.addEventListener('close', () => this.#reset(), opts);

    const gallery = this.querySelector('[data-gallery]');
    const dots = [...this.querySelectorAll('[data-dots] > span')];
    if (gallery && dots.length) {
      gallery.addEventListener('scroll', () => {
        const index = Math.round(Math.abs(gallery.scrollLeft) / Math.max(1, gallery.clientWidth));
        dots.forEach((dot, i) => { dot.dataset.active = String(i === index); });
        const counter = this.querySelector('[data-photo-index]');
        if (counter) counter.textContent = String(index + 1);
      }, { ...opts, passive: true });
    }
  }

  disconnectedCallback() {
    this.#ac?.abort();
  }

  #quantityInput() {
    return this.querySelector('[data-quantity]');
  }

  #quantity() {
    const value = parseInt(this.#quantityInput()?.value, 10);
    return Number.isFinite(value) ? Math.min(20, Math.max(1, value)) : 1;
  }

  #step(delta) {
    const input = this.#quantityInput();
    if (input) input.value = String(Math.min(20, Math.max(1, this.#quantity() + delta)));
    this.#renderPrice();
  }

  /**
   * Abre la ficha con lo que ya tiene ese plato en "Mi pedido" (desde "Ver plato").
   * @param {{ line: string, option?: string, aderezos?: string[], qty?: number }} item
   */
  prefill(item) {
    const chosen = new Set(item.aderezos || []);
    this.querySelectorAll('[data-aderezo]').forEach((box) => { box.checked = chosen.has(box.value); });
    const option = [...this.querySelectorAll('input[data-option-price]')].find((input) => input.value === item.option);
    if (option) {
      option.checked = true;
      this.dataset.price = option.dataset.optionPrice;
      this.#renderPrice();
    }
    const quantity = this.#quantityInput();
    if (quantity) quantity.value = String(Math.max(1, item.qty || 1));
    this.dataset.editLine = item.line;
    this.dataset.mode = 'edit';
    this.#renderPrice();
  }

  #reset() {
    this.querySelectorAll('[data-aderezo]:checked').forEach((box) => { box.checked = false; });
    const quantity = this.#quantityInput();
    if (quantity) quantity.value = '1';
    delete this.dataset.editLine;
    delete this.dataset.mode;
    this.#renderPrice();
  }

  #add() {
    const option = this.querySelector('input[data-option-price]:checked');
    const detail = {
      key: this.dataset.key,
      variantId: option?.dataset.variantId || '',
      title: this.dataset.title,
      image: this.dataset.thumb || '',
      option: option ? option.value : '',
      price: this.#unitPrice(),
      qty: this.#quantity(),
      aderezos: [...this.querySelectorAll('[data-aderezo]:checked')].map((box) => box.value),
      editLine: this.dataset.editLine || '',
    };
    this.closest('dialog')?.close();
    document.dispatchEvent(new CustomEvent('order-list:add', { detail }));
  }

  #slide(direction) {
    const gallery = this.querySelector('[data-gallery]');
    if (!gallery) return;
    const width = gallery.clientWidth || 1;
    const count = gallery.children.length;
    const rtl = getComputedStyle(gallery).direction === 'rtl' ? -1 : 1;
    const current = Math.round(Math.abs(gallery.scrollLeft) / width);
    const next = (current + direction + count) % count;
    gallery.scrollTo({ left: next * width * rtl, behavior: 'smooth' });
  }

  #renderPrice() {
    const unitPrice = this.#unitPrice();
    const node = this.querySelector('[data-unit-price]');
    if (node) node.textContent = this.#format(unitPrice);
    const total = this.querySelector('[data-total-price]');
    if (total) total.textContent = this.#format(unitPrice * this.#quantity());
  }

  #unitPrice() {
    const option = this.querySelector('[data-option-price]:checked');
    const base = option ? (parseInt(option.dataset.optionPrice, 10) || 0) : (parseInt(this.dataset.price, 10) || 0);
    const extras = [...this.querySelectorAll('[data-aderezo]:checked')]
      .reduce((sum, box) => sum + (parseInt(box.dataset.addonPrice, 10) || 0), 0);
    return base + extras;
  }

  #format(cents) {
    const template = this.dataset.moneyFormat || '{{amount}}';
    const match = template.match(/\{\{\s*(\w+)\s*\}\}/);
    const kind = match ? match[1] : 'amount';
    const fixed = (decimals, thousands, decimal) => {
      const [whole, fraction] = (cents / 100).toFixed(decimals).split('.');
      const grouped = whole.replace(/\B(?=(\d{3})+(?!\d))/g, thousands);
      return fraction ? grouped + decimal + fraction : grouped;
    };
    const formats = {
      amount: () => fixed(2, ',', '.'),
      amount_no_decimals: () => fixed(0, ',', '.'),
      amount_with_comma_separator: () => fixed(2, '.', ','),
      amount_no_decimals_with_comma_separator: () => fixed(0, '.', ','),
      amount_with_apostrophe_separator: () => fixed(2, "'", '.'),
      amount_with_space_separator: () => fixed(2, ' ', ','),
    };
    // Sin ,00 al final, igual que en la carta.
    return template.replace(/\{\{\s*\w+\s*\}\}/, (formats[kind] || formats.amount)()).replace(/[.,]00(?=\D*$)/, '');
  }
}

if (!customElements.get('dish-sheet')) customElements.define('dish-sheet', DishSheet);

</script>
<script type="offline/source" data-name="order-list.js">
/**
 * <order-list> — "Mi pedido" del comensal (sin precios) y botones rápidos.
 * Guarda la lista en el dispositivo y la envía en vivo al mesero y al
 * administrador junto con la mesa. "Solicitar mesero" y "Pedir la cuenta" se
 * envían con un toque, sin pedir correo.
 * Comandos (commandfor="order-list"): --inc, --dec (data-key), --clear, --send,
 * --call (data-reason="mesero" | "cuenta").
 * Eventos escuchados: order-list:add, table-session:change.
 */
import { publish, subscribe } from '@theme/live';
import { formatMoney } from '@theme/staff-store';

const SESSION_KEY = 'mesa-dorada:session';
const TABLE_CODE = /^[A-Z]{1,3}[0-9]{1,3}$/;
// Identifica esta carga, no guarda el carrito ni coordina dispositivos de forma local.
const DEVICE = window.crypto?.randomUUID?.() || Math.random().toString(36).slice(2, 12);
const COOLDOWN = 30000;
const GREEN_FOR = 4 * 60 * 1000;
// Cuando el mesero atiende, "En camino" se ve unos segundos y el botón vuelve a su estado normal.
const ACK_FOR = 5000;

class OrderList extends HTMLElement {
  #ac;
  #items = [];
  #latest = {};
  #toastTimer;
  #confirmTimer;
  #resetTimers = {};
  #lastCall = {};
  #pendingCalls = {};
  #unsubscribe;
  #pending = null;
  #pendingOrderEvent = null;
  #cartTimer;
  #cartSyncFailed = false;
  #visibleDishes = null;
  #promotionDishId = '';

  connectedCallback() {
    this.#ac = new AbortController();
    const opts = { signal: this.#ac.signal };
    this.#items = this.#load();
    document.addEventListener('order-list:add', (event) => this.#add(event.detail), opts);
    window.addEventListener('mesa:catalog-ready', (event) => this.#catalogChanged(event.detail), opts);
    document.addEventListener('table-session:change', (event) => {
      if (event.detail?.cleared) {
        if (event.detail.table) delete this.#latest[event.detail.table];
        this.#items = [];
        this.#render();
        return;
      }
      if (event.detail?.joined) {
        // Se une a una mesa con servicio: empieza con el pedido compartido de esa mesa.
        this.#items = [];
      }
      this.#render();
      const latest = this.#latest[event.detail?.table];
      if (latest) this.#shared(latest);
      // Solo quien inicia la mesa publica; quien se une recibe el pedido compartido de la mesa.
      if (event.detail?.fresh) {
        this.#confirm('start');
        this.#syncCart(400);
      }
    }, opts);
    this.addEventListener('command', (event) => this.#onCommand(event), opts);
    // Escucha cuando el mesero toca "Atender mesa" para confirmar al cliente que va en camino.
    if (this.dataset.topic) {
      this.#unsubscribe = subscribe(this.dataset.topic, (event, isLive) => {
        if (isLive && event.t === 'served' && event.table && event.table === this.#table()) this.#acknowledged();
        if (isLive && event.t === 'promotion' && event.table === this.#table()) this.#showPromotion(event);
        this.#shared(event);
      }, () => {}, '30d');
    }
    this.#render();
  }

  /**
   * Pedido compartido de la mesa: todos los celulares de la misma mesa ven el mismo "Mi pedido".
   * Se aplica el cambio más reciente de otro celular; si alguien envía el pedido, se vacía en todos.
   */
  #catalogChanged(data) {
    if (!Array.isArray(data?.dishes)) return;
    this.#visibleDishes = new Set(data.dishes.map((dish) => String(dish.id)));
    const dishesByName = new Map(data.dishes.map((dish) => [String(dish.name || '').trim().toLocaleLowerCase(), dish]));
    this.querySelectorAll('[data-pair-dish-name]').forEach((button) => {
      const dish = dishesByName.get(button.dataset.pairDishName.trim().toLocaleLowerCase());
      button.hidden = !dish;
      if (dish) button.setAttribute('commandfor', `dish-${dish.id}`);
    });
    const visibleItems = this.#filterVisible(this.#items);
    if (visibleItems.length !== this.#items.length) {
      this.#items = visibleItems;
      this.#save();
    }
  }

  #filterVisible(items) {
    return this.#visibleDishes
      ? items.filter((item) => this.#visibleDishes.has(String(item.key)))
      : items;
  }

  #shared(event) {
    if (event.t === 'free' && event.table === this.#table()) {
      delete this.#latest[event.table];
      this.#items = [];
      this.#render();
      return;
    }
    if ((event.t === 'cart' || event.t === 'order') && event.table) {
      const previous = this.#latest[event.table];
      if (!previous || Date.parse(event.at) >= Date.parse(previous.at)) this.#latest[event.table] = event;
    }
    const table = this.#table();
    if (!table || event.table !== table || event.from === DEVICE) return;
    if (event.t !== 'cart' && event.t !== 'order') return;
    if (event.t === 'order') {
      this.#items = [];
    } else {
      const items = Array.isArray(event.items) ? event.items : [];
      this.#items = this.#filterVisible(items.filter((item) => item?.title)).map((item) => {
        const thumb = item.key ? document.querySelector(`dish-sheet[data-key="${CSS.escape(item.key)}"]`)?.dataset.thumb : '';
        return this.#makeLine({ ...item, image: thumb || '' });
      });
    }
    this.#render();
  }

  #showPromotion(event) {
    const dish = event.dish;
    if (!dish || (this.#visibleDishes && !this.#visibleDishes.has(String(dish.id)))) return;
    const dialog = this.querySelector('#offer-dialog');
    const title = dialog?.querySelector('[data-offer-title]');
    const message = dialog?.querySelector('[data-offer-message]');
    const imageBox = dialog?.querySelector('[data-offer-image]');
    const price = dialog?.querySelector('[data-offer-price]');
    if (!(dialog instanceof HTMLDialogElement) || !title || !message || !imageBox) return;
    this.#promotionDishId = String(dish.id);
    title.textContent = dish.name || '';
    message.textContent = event.message || '';
    if (price instanceof HTMLElement) {
      const cents = Number(dish.price_cents);
      price.hidden = !Number.isSafeInteger(cents) || cents < 0;
      price.textContent = price.hidden ? '' : formatMoney(cents, this.dataset.moneyFormat || '${{amount}}');
    }
    imageBox.replaceChildren();
    imageBox.hidden = !dish.photo;
    if (dish.photo) {
      const image = document.createElement('img');
      image.src = dish.photo;
      image.alt = dish.name || '';
      image.width = 640;
      image.height = 420;
      image.className = 'h-40 w-full object-cover sm:h-44';
      imageBox.append(image);
    }
    if (!dialog.open) dialog.showModal();
  }

  disconnectedCallback() {
    this.#ac?.abort();
    this.#unsubscribe?.();
    window.clearTimeout(this.#toastTimer);
    window.clearTimeout(this.#confirmTimer);
    Object.values(this.#resetTimers).forEach((timer) => window.clearTimeout(timer));
  }

  #buttons(reason) {
    return [...this.querySelectorAll(`[data-call-button][data-reason="${reason}"]`)];
  }

  #setState(reason, state) {
    window.clearTimeout(this.#resetTimers[reason]);
    this.#buttons(reason).forEach((button) => {
      if (state) button.dataset.state = state;
      else delete button.dataset.state;
    });
    if (state) this.#resetTimers[reason] = window.setTimeout(() => this.#setState(reason, ''), state === 'ack' ? ACK_FOR : GREEN_FOR);
  }

  #ringBell() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    this.querySelectorAll('[data-call-button][data-reason="mesero"]').forEach((button) => {
      button.animate?.([
        { transform: 'rotate(0)' }, { transform: 'rotate(-6deg)' }, { transform: 'rotate(6deg)' },
        { transform: 'rotate(-4deg)' }, { transform: 'rotate(3deg)' }, { transform: 'rotate(0)' },
      ], { duration: 650, easing: 'ease-in-out' });
      button.animate?.([{ transform: 'scale(1)' }, { transform: 'scale(1.08)' }, { transform: 'scale(1)' }], { duration: 650, composite: 'add' });
    });
  }

  #confirm(kind) {
    const node = this.querySelector('[data-confirm]');
    if (!node) return;
    const table = this.#table();
    const key = kind[0].toUpperCase() + kind.slice(1);
    node.querySelector('[data-confirm-title]').textContent = this.dataset[`confirm${key}Title`] || '';
    node.querySelector('[data-confirm-body]').textContent = (this.dataset[`confirm${key}Body`] || '').replace('{table}', table);
    node.querySelector('[data-confirm-icon]').textContent = { waiter: '🏃', bill: '🧾', start: '🍽️', ack: '🙌' }[kind];
    node.hidden = false;
    node.animate?.([{ opacity: 0, transform: 'translateY(10px)' }, { opacity: 1, transform: 'none' }], { duration: 280, easing: 'ease-out' });
    window.clearTimeout(this.#confirmTimer);
    this.#confirmTimer = window.setTimeout(() => { node.hidden = true; }, 9000);
  }

  #acknowledged() {
    const waiting = ['mesero', 'cuenta'].filter((reason) => this.#buttons(reason).some((button) => button.dataset.state === 'sent'));
    if (!waiting.length) return;
    waiting.forEach((reason) => this.#setState(reason, 'ack'));
    navigator.vibrate?.(150);
    this.#confirm('ack');
  }

  #load() {
    return [];
  }

  #table() {
    const displayedTable = document.documentElement.dataset.started === 'true'
      ? document.querySelector('[data-session-table]')?.textContent.trim().toUpperCase() || ''
      : '';
    if (TABLE_CODE.test(displayedTable)) return displayedTable;
    try {
      const storedTable = String(JSON.parse(window.sessionStorage.getItem(SESSION_KEY) || 'null')?.table || '').trim().toUpperCase();
      return TABLE_CODE.test(storedTable) ? storedTable : '';
    } catch {
      return '';
    }
  }

  #save() {
    this.#pendingOrderEvent = null;
    this.#render();
    this.#syncCart();
  }

  /** Precarrito en vivo: el mesero y el administrador ven lo que la mesa va armando. */
  #syncCart(delay = 1200) {
    window.clearTimeout(this.#cartTimer);
    this.#cartTimer = window.setTimeout(() => {
      const table = this.#table();
      if (!table || !this.dataset.topic) return;
      const items = this.#items.map(({ key, title, qty, option, aderezos, price }) => ({ key, title, qty, option, aderezos, price: price || 0 }));
      publish(this.dataset.topic, { t: 'cart', table, items, from: DEVICE }).then(() => {
        this.#cartSyncFailed = false;
        this.dataset.syncError = 'false';
      }).catch((error) => {
        this.dataset.syncError = 'true';
        console.error('MENU: no se pudo guardar el pre-carrito en la base de datos.', error);
        if (!this.#cartSyncFailed) this.#toast(this.dataset.errorLabel || 'No se pudo guardar el pre-carrito. Revisa la conexión e inténtalo de nuevo.', 7000);
        this.#cartSyncFailed = true;
      });
    }, delay);
  }

  async #onCommand(event) {
    const source = event.source;
    switch (event.command) {
      case '--inc': this.#change(source?.dataset.key, 1); break;
      case '--dec': this.#change(source?.dataset.key, -1); break;
      case '--clear': this.#items = []; this.#save(); break;
      case '--send': await this.#send(source); break;
      case '--call':
        if (source?.closest('#offer-dialog')) this.querySelector('#offer-dialog')?.close();
        await this.#call(source);
        break;
      case '--open': this.#openDish(source?.dataset.key); break;
      case '--offer-order': this.#openPromotionDish(); break;
      case '--replace': this.#resolve('replace'); break;
      case '--add-new': this.#resolve('add'); break;
      case '--dismiss': {
        const node = this.querySelector('[data-confirm]');
        if (node) node.hidden = true;
        break;
      }
    }
  }

  #add(detail) {
    if (!detail?.title) return;
    const line = this.#makeLine(detail);
    const editing = detail.editLine ? this.#items.find((item) => item.line === detail.editLine) : null;
    if (editing) {
      // Abierto desde "Ver plato": sin cambios no hace nada; con cambios pregunta.
      if (editing.line === line.line && editing.qty === line.qty) return;
      this.#ask(line, editing);
      return;
    }
    const exact = this.#items.find((item) => item.line === line.line);
    const sameDish = this.#items.filter((item) => item.key === line.key);
    if (!exact && sameDish.length) {
      this.#ask(line, sameDish[sameDish.length - 1]);
      return;
    }
    this.#merge(line);
  }

  #makeLine(detail) {
    const aderezos = Array.isArray(detail.aderezos)
      ? detail.aderezos.filter((extra) => typeof extra === 'string' && extra.trim()).map((extra) => extra.trim())
      : typeof detail.aderezos === 'string' && detail.aderezos.trim()
        ? [detail.aderezos.trim()]
        : [];
    const line = {
      key: detail.key,
      title: detail.title,
      image: detail.image || '',
      option: detail.option || '',
      price: detail.price || 0,
      aderezos,
      qty: Math.max(1, detail.qty || 1),
    };
    line.line = [line.key, line.option, line.aderezos.join('|')].join('::');
    return line;
  }

  #merge(line, index = -1) {
    const existing = this.#items.find((item) => item.line === line.line);
    if (existing) existing.qty = Math.min(50, existing.qty + line.qty);
    else if (index >= 0) this.#items.splice(index, 0, line);
    else this.#items.push(line);
    this.#save();
    this.#toast((this.dataset.addedLabel || '{title}').replace('{title}', line.title));
    this.querySelector('[data-bar]')?.animate?.([{ transform: 'scale(1)' }, { transform: 'scale(1.04)' }, { transform: 'scale(1)' }], { duration: 320 });
  }

  /** "¿Quieres modificar este plato o es otro plato?" */
  #ask(line, target) {
    const dialog = this.querySelector('#dish-choice');
    if (!(dialog instanceof HTMLDialogElement)) {
      this.#merge(line);
      return;
    }
    this.#pending = { line, target: target.line };
    dialog.querySelector('[data-choice-title]').textContent = target.title;
    const describe = (item) => [item.option, ...(item.aderezos || [])].filter(Boolean).join(' · ') || (this.dataset.noExtrasLabel || '');
    dialog.querySelector('[data-choice-before]').textContent = `${target.qty} × ${describe(target)}`;
    dialog.querySelector('[data-choice-after]').textContent = `${line.qty} × ${describe(line)}`;
    window.requestAnimationFrame(() => { if (!dialog.open) dialog.showModal(); });
  }

  #resolve(mode) {
    const pending = this.#pending;
    this.#pending = null;
    this.querySelector('#dish-choice')?.close();
    if (!pending) return;
    if (mode === 'replace') {
      const index = this.#items.findIndex((item) => item.line === pending.target);
      if (index >= 0) this.#items.splice(index, 1);
      this.#merge(pending.line, index);
      return;
    }
    this.#merge(pending.line);
  }

  #change(line, delta) {
    const item = this.#items.find((entry) => entry.line === line);
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) this.#items = this.#items.filter((entry) => entry !== item);
    this.#save();
  }

  #lines() {
    return this.#items.map((item) => {
      let text = `${item.qty} x ${item.title}`;
      if (item.option) text += ` (${item.option})`;
      if (item.aderezos?.length) text += ` + ${item.aderezos.join(', ')}`;
      return text;
    });
  }

  async #send(button) {
    const table = this.#table();
    if (!table) return this.#toast(this.dataset.noTableLabel);
    if (!this.#items.length) return this.#toast(this.dataset.emptyLabel);
    if (button) button.disabled = true;
    try {
      // total (en centavos) es solo para el personal: el cliente nunca ve precios ni sumas.
      const total = this.#items.reduce((sum, item) => sum + (item.price || 0) * (item.qty || 1), 0);
      if (!this.#pendingOrderEvent) {
        this.#pendingOrderEvent = { t: 'order', table, items: this.#lines(), total, from: DEVICE };
      }
      await publish(this.dataset.topic, this.#pendingOrderEvent);
      this.#pendingOrderEvent = null;
      this.#items = [];
      this.#save();
      this.querySelector('#order-dialog')?.close();
      this.#toast(this.dataset.sentLabel, 5000);
    } catch (error) {
      this.#toast(error?.status === 429 ? this.dataset.limitLabel : this.dataset.errorLabel, 7000);
    } finally {
      if (button) button.disabled = false;
    }
  }

  async #call(button) {
    const table = this.#table();
    const reason = button?.dataset.reason === 'cuenta' ? 'cuenta' : 'mesero';
    if (!table) return this.#toast(this.dataset.noTableLabel);
    const kind = reason === 'cuenta' ? 'bill' : 'waiter';
    if (reason === 'mesero') this.#ringBell();
    if (Date.now() - (this.#lastCall[reason] || 0) < COOLDOWN) {
      this.#confirm(kind);
      return;
    }
    if (button) button.disabled = true;
    try {
      const pending = this.#pendingCalls[reason];
      if (!pending || pending.table !== table) this.#pendingCalls[reason] = { table, event: { t: 'call', table, reason } };
      await publish(this.dataset.topic, this.#pendingCalls[reason].event);
      this.#pendingCalls[reason] = null;
      this.#lastCall[reason] = Date.now();
      this.#setState(reason, 'sent');
      this.querySelector('#order-dialog')?.close();
      this.#confirm(kind);
    } catch (error) {
      this.#toast(error?.status === 429 ? this.dataset.limitLabel : this.dataset.errorLabel, 7000);
    } finally {
      if (button) button.disabled = false;
    }
  }

  #render() {
    const count = this.#items.reduce((sum, item) => sum + item.qty, 0);
    this.querySelectorAll('[data-count]').forEach((node) => { node.textContent = String(count); });
    this.dataset.hasItems = String(count > 0);
    const list = this.querySelector('[data-items]');
    const template = this.querySelector('template[data-item-template]');
    if (!list || !template) return;
    list.replaceChildren(...this.#items.map((item) => {
      const fragment = template.content.cloneNode(true);
      fragment.querySelector('[data-item-title]').textContent = item.title;
      const image = fragment.querySelector('[data-item-image]');
      const src = this.#image(item);
      if (image && src) image.src = src;
      else image?.remove();
      const meta = [
        item.option ? `Opción: ${item.option}` : '',
        item.aderezos?.length
          ? `${item.aderezos.length === 1 ? 'Aderezo' : 'Aderezos'}: ${item.aderezos.join(', ')}`
          : '',
      ].filter(Boolean).join(' · ');
      const metaNode = fragment.querySelector('[data-item-meta]');
      metaNode.textContent = meta;
      metaNode.hidden = !meta;
      fragment.querySelector('[data-item-qty]').textContent = String(item.qty);
      fragment.querySelectorAll('button[command]').forEach((button) => { button.dataset.key = item.line; });
      return fragment;
    }));
  }

  /** Foto del plato: la guardada al agregarlo o, para platos agregados antes, la de su ficha. */
  #image(item) {
    if (item.image) return item.image;
    const sheet = item.key ? document.getElementById(`${item.key}-sheet`) : null;
    if (sheet?.dataset.thumb) return sheet.dataset.thumb;
    return sheet?.querySelector('[data-gallery] img')?.getAttribute('src') || '';
  }

  /** Cierra "Mi pedido" y vuelve a abrir la ficha del plato. */
  #openDish(line) {
    const item = this.#items.find((entry) => entry.line === line);
    const dialog = item?.key ? document.getElementById(item.key) : null;
    if (!(dialog instanceof HTMLDialogElement)) return;
    this.querySelector('#order-dialog')?.close();
    // La ficha abre con los aderezos, opción y cantidad que ya tiene este plato.
    document.getElementById(`${item.key}-sheet`)?.prefill?.(item);
    window.requestAnimationFrame(() => { if (!dialog.open) dialog.showModal(); });
  }

  #openPromotionDish() {
    const dialog = document.getElementById(`dish-${this.#promotionDishId}`);
    this.querySelector('#offer-dialog')?.close();
    if (!(dialog instanceof HTMLDialogElement)) {
      this.#toast('Este plato ya no está disponible en la carta. Actualiza la página e inténtalo de nuevo.', 7000);
      return;
    }
    window.requestAnimationFrame(() => { if (!dialog.open) dialog.showModal(); });
  }

  #toast(message, duration = 2600) {
    const node = this.querySelector('[data-toast]');
    if (!node || !message) return;
    node.textContent = message;
    // Capa superior: se ve por encima de la ficha del plato y de cualquier ventana abierta.
    if (node.matches(':popover-open')) node.hidePopover();
    node.showPopover();
    window.clearTimeout(this.#toastTimer);
    this.#toastTimer = window.setTimeout(() => { if (node.matches(':popover-open')) node.hidePopover(); }, duration);
  }
}

if (!customElements.get('order-list')) customElements.define('order-list', OrderList);

</script>
<script type="offline/source" data-name="menu-tour.js">
/**
 * <menu-tour> — Recorrido rápido (4-5 pasos) la primera vez que el comensal inicia su mesa.
 * Resalta cada botón y muestra un mensaje flotante con "Siguiente".
 * Pasos: <li data-step data-target="selector" data-title="…" data-body="…"> dentro del elemento.
 * Comandos (commandfor = id): --start, --next, --back, --skip.
 */
const DONE_KEY = 'mesa-dorada:tour-done';
const seenRecently = () => window.localStorage.getItem(DONE_KEY) === '1';
const tourDoneKey = (role) => role === 'client' ? DONE_KEY : `mesa-dorada:tour-done:${role}`;

class MenuTour extends HTMLElement {
  #ac;
  #index = 0;
  #steps = [];
  #raf = 0;
  #role = 'client';

  connectedCallback() {
    this.#ac = new AbortController();
    const opts = { signal: this.#ac.signal };
    const adminLogin = document.querySelector('#admin-login');
    adminLogin?.querySelector('[data-superadmin-login]')?.addEventListener('submit', (event) => {
      event.preventDefault();
      this.#loginSuperadmin(adminLogin);
    }, opts);
    adminLogin?.querySelector('[data-superadmin-password-change]')?.addEventListener('submit', (event) => {
      event.preventDefault();
      this.#changeSuperadminPassword(adminLogin);
    }, opts);
    this.addEventListener('command', (event) => {
      if (event.command === '--start') this.start(event.source?.dataset.tourRole || 'client');
      if (event.command === '--next') this.#go(this.#index + 1);
      if (event.command === '--back') this.#go(this.#index - 1);
      if (event.command === '--skip') this.#finish();
    }, opts);
    // Primera vez que se inicia una mesa en este celular.
    document.addEventListener('table-session:change', (event) => {
      if (event.detail?.table && !seenRecently()) window.setTimeout(() => { if (!seenRecently()) this.start(); }, 700);
    }, opts);
    window.addEventListener('mesa:session', (event) => {
      const role = event.detail?.role;
      if (!event.detail?.id || !['waiter','admin'].includes(role) || window.localStorage.getItem(tourDoneKey(role)) === '1') return;
      window.setTimeout(() => {
        if (window.localStorage.getItem(tourDoneKey(role)) !== '1') this.start(role);
      }, 700);
    }, opts);
    window.addEventListener('resize', () => this.#place(), opts);
    window.addEventListener('scroll', () => this.#place(), { ...opts, passive: true });
    document.addEventListener('keydown', (event) => {
      if (this.hidden) return;
      if (event.key === 'Escape') this.#finish();
      if (event.key === 'ArrowRight') this.#go(this.#index + 1);
      if (event.key === 'ArrowLeft') this.#go(this.#index - 1);
    }, opts);
  }

  disconnectedCallback() {
    this.#ac?.abort();
    window.cancelAnimationFrame(this.#raf);
  }

  start(role = 'client') {
    this.#role = role;
    this.#steps = [...this.querySelectorAll(`ol[data-for="${role}"] [data-step]`)];
    if (!this.#steps.length) return;
    document.querySelectorAll('dialog[open]').forEach((dialog) => dialog.close());
    this.hidden = false;
    this.style.display = 'block';
    window.localStorage.setItem(tourDoneKey(role), '1');
    const finish = this.querySelector('[data-tour-finish]');
    if (finish) finish.textContent = role === 'client' ? '¡Listo, a pedir!' : '¡Entendido!';
    this.#go(0);
  }

  async #loginSuperadmin(login) {
    const form = login.querySelector('[data-superadmin-login]');
    const error = form.querySelector('[data-superadmin-error]');
    const button = form.querySelector('button[type="submit"]');
    const fields = Object.fromEntries(new FormData(form));
    button.disabled = true;
    error.hidden = true;
    try {
      const response = await fetch('api.php?action=login', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(fields),
      });
      const result = await response.json();
      if (!response.ok || result.user?.role !== 'superadmin') {
        throw new Error(result.error || 'Esta cuenta no tiene permisos de superadministrador.');
      }
      if (result.password_change_required) {
        const changeForm = login.querySelector('[data-superadmin-password-change]');
        if (!changeForm) throw new Error('No se encontró el formulario para cambiar la contraseña.');
        form.hidden = true;
        changeForm.hidden = false;
        changeForm.querySelector('input[name="password"]')?.focus();
        return;
      }
      this.#completeSuperadminLogin(login, result.user);
    } catch (reason) {
      error.textContent = reason instanceof Error ? reason.message : 'No se pudo iniciar sesión. Inténtalo de nuevo.';
      error.hidden = false;
    } finally {
      button.disabled = false;
    }
  }

  async #changeSuperadminPassword(login) {
    const form = login.querySelector('[data-superadmin-password-change]');
    const error = form.querySelector('[data-password-change-error]');
    const button = form.querySelector('button[type="submit"]');
    const password = new FormData(form).get('password');
    button.disabled = true;
    error.hidden = true;
    try {
      const response = await fetch('api.php?action=change_superadmin_password', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ password }),
      });
      const result = await response.json();
      if (!response.ok || result.user?.role !== 'superadmin') {
        throw new Error(result.error || 'No se pudo guardar la nueva contraseña.');
      }
      form.hidden = true;
      form.reset();
      login.querySelector('[data-superadmin-login]').hidden = false;
      this.#completeSuperadminLogin(login, result.user);
    } catch (reason) {
      error.textContent = reason instanceof Error ? reason.message : 'No se pudo guardar la nueva contraseña.';
      error.hidden = false;
    } finally {
      button.disabled = false;
    }
  }

  #completeSuperadminLogin(login, user) {
    window.localStorage.setItem('mesa-dorada:auth:admin', JSON.stringify({
      id: `db-${user.id}`,
      dbId: Number(user.id),
      name: user.name,
      role: user.role,
      color: user.color,
      dbUser: true,
      at: new Date().toISOString(),
    }));
    login.querySelector('[data-superadmin-login]')?.reset();
    login.dispatchEvent(new Event('mesa:db-login'));
  }

  #target(step) {
    const selector = step?.dataset.target;
    if (!selector) return null;
    return [...document.querySelectorAll(selector)].find((node) => node.getClientRects().length > 0) || null;
  }

  #go(index) {
    if (index < 0) return;
    if (index >= this.#steps.length) {
      this.#finish();
      return;
    }
    this.#index = index;
    const step = this.#steps[index];
    const target = this.#target(step);
    const table = document.querySelector('[data-session-table]')?.textContent?.trim() || '';
    this.querySelector('[data-tour-title]').textContent = (step.dataset.title || '').replace('{table}', table);
    this.querySelector('[data-tour-body]').textContent = step.dataset.body || '';
    this.querySelector('[data-tour-count]').textContent = `${index + 1}/${this.#steps.length}`;
    this.querySelectorAll('[data-tour-dot]').forEach((dot, i) => {
      dot.hidden = i >= this.#steps.length;
      dot.dataset.active = String(i === index);
    });
    this.dataset.last = String(index === this.#steps.length - 1);
    this.dataset.first = String(index === 0);
    // Elementos de la carta: los centramos; los botones de la barra fija ya están a la vista.
    if (target && !target.closest('[data-tour-fixed]')) {
      target.scrollIntoView({ block: 'center', behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    }
    this.#place();
    window.setTimeout(() => this.#place(), 350);
    this.querySelector('[data-tour-next]')?.focus({ preventScroll: true });
  }

  #place() {
    if (this.hidden) return;
    window.cancelAnimationFrame(this.#raf);
    this.#raf = window.requestAnimationFrame(() => {
      const spot = this.querySelector('[data-tour-spot]');
      const card = this.querySelector('[data-tour-card]');
      const target = this.#target(this.#steps[this.#index]);
      const vw = window.innerWidth;
      const vh = window.innerHeight;
      const width = Math.min(340, vw - 24);
      card.style.width = `${width}px`;
      card.style.maxHeight = `${Math.max(0, vh - 24)}px`;
      card.style.overflowY = 'auto';
      if (!target) {
        spot.hidden = true;
        card.style.left = `${(vw - width) / 2}px`;
        card.style.top = `${Math.max(16, vh / 2 - card.offsetHeight / 2)}px`;
        card.style.bottom = '';
        return;
      }
      const rect = target.getBoundingClientRect();
      const pad = 6;
      spot.hidden = false;
      Object.assign(spot.style, {
        left: `${rect.left - pad}px`,
        top: `${rect.top - pad}px`,
        width: `${rect.width + pad * 2}px`,
        height: `${rect.height + pad * 2}px`,
        borderRadius: getComputedStyle(target).borderRadius || '16px',
      });
      const left = Math.min(Math.max(12, rect.left + rect.width / 2 - width / 2), vw - width - 12);
      card.style.left = `${left}px`;
      const cardHeight = card.offsetHeight;
      const below = rect.bottom + 14;
      const above = rect.top - cardHeight - 14;
      const top = below + cardHeight <= vh - 12
        ? below
        : above >= 12
          ? above
          : Math.max(12, (vh - cardHeight) / 2);
      card.style.bottom = '';
      card.style.top = `${Math.min(top, vh - cardHeight - 12)}px`;
    });
  }

  #finish() {
    this.hidden = true;
    this.style.display = 'none';
    window.localStorage.setItem(tourDoneKey(this.#role), '1');
  }
}

if (!customElements.get('menu-tour')) customElements.define('menu-tour', MenuTour);

</script>
<script type="offline/source" data-name="s-notification.js">
/**
 * <s-notification> — Notification/Toast Web Component
 * Manages toast creation, stacking, auto-dismiss, and pause-on-hover.
 * Listen for `s-notification:add` events on `document` to create toasts.
 *
 * Accessibility:
 * - Each toast includes a visible close button with aria-label="Dismiss"
 * - Pressing Escape dismisses the most recent toast
 * - Each toast is its sole live-region owner: status for info/success/warning, alert for error
 * - Active-modal toasts use a nested popover portal so their controls are not inert
 * - Focus is not stolen from the user's current action
 */
class SNotification extends HTMLElement {
  #toasts = new Map();
  #modalStack = [];
  #isPaused = false;
  #ac;
  #dialogObserver;
  #portal;

  connectedCallback() {
    const pos = this.getAttribute('position') || 'bottom-right';
    this.dataset.position = pos;
    // The host is only a queue/positioning container; generated toasts own announcements.
    this.removeAttribute('role');
    this.removeAttribute('aria-live');

    this.#ac = new AbortController();
    const opts = { signal: this.#ac.signal };
    this.#portal = document.createElement('div');
    this.#portal.className = 'contents';
    this.#portal.dataset.notificationPortal = '';
    this.appendChild(this.#portal);

    document.addEventListener('s-notification:add', (e) => {
      const { message, variant = 'info', duration } = e.detail || {};
      if (!message) return;
      this.#createToast(message, variant, duration);
    }, opts);

    document.addEventListener('s-cart:opened', (event) => {
      const dialog = event.target instanceof HTMLDialogElement
        ? event.target
        : document.getElementById(event.detail?.dialogId);
      this.#promoteModal(dialog);
      this.#placePortal(dialog);
    }, opts);

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && this.#toasts.size > 0) {
        const toasts = [...this.#toasts.keys()];
        this.#dismiss(toasts[toasts.length - 1]);
      }
    }, opts);

    for (const surface of [this, this.#portal]) {
      surface.addEventListener('mouseenter', () => this.#pauseAll(), opts);
      surface.addEventListener('mouseleave', (event) => {
        if (!this.#ownsNode(event.relatedTarget)) this.#resumeAll();
      }, opts);
      surface.addEventListener('focusin', () => this.#pauseAll(), opts);
      surface.addEventListener('focusout', (event) => {
        if (!this.#ownsNode(event.relatedTarget)) this.#resumeAll();
      }, opts);
    }

    this.#dialogObserver = new MutationObserver((records) => {
      for (const { target } of records) {
        if (!(target instanceof HTMLDialogElement)) continue;
        if (this.#isActiveModal(target)) {
          this.#promoteModal(target);
        } else {
          this.#modalStack = this.#modalStack.filter((dialog) => dialog !== target);
        }
      }
      this.#placePortal();
    });
    this.#dialogObserver.observe(document.documentElement, {
      attributes: true,
      attributeFilter: ['open'],
      subtree: true,
    });

    for (const dialog of document.querySelectorAll('dialog[open]')) this.#promoteModal(dialog);
  }

  disconnectedCallback() {
    this.#ac?.abort();
    this.#dialogObserver?.disconnect();
    this.#dialogObserver = null;
    for (const [toast, state] of this.#toasts) {
      clearTimeout(state.timeoutId);
      toast.remove();
    }
    this.#toasts.clear();
    this.#hidePortal();
    this.#portal?.remove();
    this.#portal = null;
    this.#modalStack = [];
    this.#isPaused = false;
  }

  get #defaultDuration() {
    return parseInt(this.getAttribute('duration'), 10) || 5000;
  }

  #createToast(message, variant, duration) {
    const requestedDuration = Number(duration ?? this.#defaultDuration);
    const dur = Number.isFinite(requestedDuration)
      ? Math.max(0, requestedDuration)
      : this.#defaultDuration;
    const variantClasses = {
      error: 'bg-critical text-interactive-text',
      info: 'bg-info text-interactive-text',
      success: 'bg-success text-interactive-text',
      warning: 'bg-warning text-warning-text',
    };
    const toast = document.createElement('div');
    // Keep transform (not individual translate) aligned with the WAAPI dismiss pose.
    toast.className = `pointer-events-auto flex items-start gap-2 px-4 py-3 rounded text-sm leading-normal shadow-lg opacity-100 [transform:translateY(0)] [transition:opacity_0.2s_var(--ease-ui),transform_0.25s_var(--ease-ui),display_0.25s_allow-discrete] cursor-pointer starting:opacity-0 starting:[transform:translateY(100%)] ${variantClasses[variant] || variantClasses.info}`;
    toast.setAttribute('role', variant === 'error' ? 'alert' : 'status');
    toast.setAttribute('aria-atomic', 'true');

    const text = document.createElement('span');
    text.className = 'flex-auto min-w-0';
    text.textContent = message;

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'flex-none inline-flex items-center justify-center size-6 min-w-touch-target min-h-touch-target p-0 border-none rounded bg-transparent text-inherit text-sm leading-none cursor-pointer opacity-70 motion-safe:transition-[opacity,transform] motion-safe:duration-150 motion-safe:ease-ui hover:opacity-100 active:transform-[scale(0.90)] focus-visible:opacity-100 focus-visible:outline-2 focus-visible:outline-current focus-visible:outline-offset-2';
    closeBtn.setAttribute('aria-label', this.dataset.dismissLabel || 'Dismiss');
    closeBtn.textContent = '\u2715'; // × (multiplication sign used as close icon)
    closeBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      this.#dismiss(toast);
    }, { signal: this.#ac.signal });

    toast.append(text, closeBtn);
    toast.addEventListener('click', () => this.#dismiss(toast), { signal: this.#ac.signal });
    this.#portal?.appendChild(toast);

    const state = {
      persistent: dur === 0,
      remainingTime: dur,
      timeoutId: null,
      startTime: Date.now(),
    };
    if (!state.persistent && !this.#isPaused) {
      state.timeoutId = setTimeout(() => this.#dismiss(toast), dur);
    }
    this.#toasts.set(toast, state);
    this.#placePortal();
  }

  async #dismiss(toast) {
    const state = this.#toasts.get(toast);
    if (!state) return;
    clearTimeout(state.timeoutId);
    this.#toasts.delete(toast);

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      try {
        await toast.animate(
          [{ opacity: 1, transform: 'translateY(0)' }, { opacity: 0, transform: 'translateY(8px)' }],
          { duration: 150, easing: this.#uiEasing() }
        ).finished;
      } catch (error) {
        if (error.name !== 'AbortError') throw error;
      }
    }
    toast.remove();
    if (this.#toasts.size === 0) this.#placePortal();
  }

  #uiEasing() {
    return getComputedStyle(this).getPropertyValue('--ease-ui').trim() || 'cubic-bezier(0.16, 1, 0.3, 1)';
  }

  #ownsNode(node) {
    return node instanceof Node && (this.contains(node) || this.#portal?.contains(node));
  }

  #isActiveModal(dialog) {
    if (!(dialog instanceof HTMLDialogElement) || !dialog.open) return false;

    try {
      return dialog.matches(':modal');
    } catch {
      return true;
    }
  }

  #promoteModal(dialog) {
    if (!this.#isActiveModal(dialog)) return;
    this.#modalStack = this.#modalStack.filter((candidate) => candidate !== dialog);
    this.#modalStack.push(dialog);
  }

  #activeModal() {
    const focusedDialog = document.activeElement?.closest?.('dialog[open]');
    if (this.#isActiveModal(focusedDialog)) return focusedDialog;

    this.#modalStack = this.#modalStack.filter((dialog) => this.#isActiveModal(dialog));
    return this.#modalStack.at(-1) || null;
  }

  #hidePortal() {
    try {
      this.#portal?.hidePopover?.();
    } catch {
      // A portal that is not currently shown has nothing to hide.
    }
  }

  #isPortalOpen() {
    try {
      return this.#portal?.matches(':popover-open') || false;
    } catch {
      return false;
    }
  }

  #placePortal(preferredDialog = null) {
    if (!this.#portal) return;
    const dialog = this.#toasts.size > 0 && this.#isActiveModal(preferredDialog)
      ? preferredDialog
      : this.#toasts.size > 0 ? this.#activeModal() : null;

    if (!dialog && this.#portal.parentElement === this && !this.#portal.hasAttribute('popover')) {
      this.#portal.className = 'contents';
      return;
    }
    if (dialog && this.#portal.parentElement === dialog && this.#isPortalOpen()) {
      return;
    }

    this.#hidePortal();

    if (!dialog) {
      this.#portal.removeAttribute('popover');
      this.#portal.className = 'contents';
      if (this.#portal.parentElement !== this) this.appendChild(this.#portal);
      return;
    }

    this.#portal.setAttribute('popover', 'manual');
    this.#portal.className = this.className;
    if (this.#portal.parentElement !== dialog) dialog.appendChild(this.#portal);

    try {
      this.#portal.showPopover?.();
    } catch {
      // Without an open popover, nesting still keeps the portal operable inside the modal.
      this.#portal.removeAttribute('popover');
    }
  }

  #pauseAll() {
    if (this.#isPaused) return;
    this.#isPaused = true;
    for (const [, state] of this.#toasts) {
      if (state.timeoutId) {
        clearTimeout(state.timeoutId);
        state.timeoutId = null;
        state.remainingTime = Math.max(0, state.remainingTime - (Date.now() - state.startTime));
      }
    }
  }

  #resumeAll() {
    if (!this.#isPaused) return;
    this.#isPaused = false;
    for (const [toast, state] of this.#toasts) {
      if (state.persistent) continue;
      if (state.remainingTime <= 0) {
        this.#dismiss(toast);
      } else if (!state.timeoutId) {
        state.startTime = Date.now();
        state.timeoutId = setTimeout(() => this.#dismiss(toast), state.remainingTime);
      }
    }
  }
}

customElements.define('s-notification', SNotification);

</script>
<script type="offline/source" data-name="waiter-app.js">
/**
 * <waiter-app> — Página del mesero (/?view=meseros).
 * Recibe en vivo los avisos de las mesas (mesa iniciada, pedido, llamar mesero,
 * pedir la cuenta), suena una alarma y muestra el plano con tiempo en mesa.
 * Comandos (commandfor="waiter-app"): --zone (data-zone), --open (data-code),
 * --seat, --served (data-code opcional), --free.
 */
import { connectStaff, loadOfferData } from '@theme/live';
import { wireStrip, renderBubbles, allTables, loadLayout, renderAlerts, renderFloor, fillTableSheet, showToast, alertKind, applyFocus, currentWaiter, setCurrentWaiter, fillWaiterSelect, paintWaiterBadge, reservationCommand, confirmSeatOnReserved, confirmedReservationEvent, reservationStayText, showNotice } from '@theme/staff-store';


class WaiterApp extends HTMLElement {
  #ac;
  #timer;
  #live;
  #state = {};
  #offerCampaigns = [];
  #zone = 'all';
  #code = '';

  connectedCallback() {
    this.#ac = new AbortController();
    const opts = { signal: this.#ac.signal };
    this.addEventListener('command', (event) => this.#onCommand(event), opts);
    this.addEventListener('change', (event) => this.#onChange(event), opts);
    wireStrip(this, this.#ac.signal);
    window.addEventListener('staff:layout', () => this.#render(), opts);
    window.addEventListener('mesa:session', () => this.#render(), opts);
    this.#live = connectStaff(this.dataset.topic, {
      onChange: (state, lastEvent) => {
        this.#state = state;
        this.#render();
        const sheet = this.querySelector('#table-sheet');
        if (lastEvent?.t === 'free' && lastEvent.table === this.#code) sheet?.close();
        else if (sheet?.open) this.#fillSheet();
      },
      onStatus: (online) => { this.dataset.online = String(online); },
      alarmText: (event) => this.#alarmText(event),
    });
    this.#render();
    applyFocus(this);
    this.#timer = window.setInterval(() => this.#render(), 30000);
  }

  disconnectedCallback() {
    this.#ac?.abort();
    this.#live?.close();
    window.clearInterval(this.#timer);
  }

  #label(status) {
    return this.dataset[`label${status[0].toUpperCase()}${status.slice(1)}`] || status;
  }

  #alarmText(event) {
    if (event.t === 'assign') {
      const me = currentWaiter();
      if (!me || String(event.waiter) !== me.id || event.on === false) return null;
      this.#toast(event);
      return [`Mesa ${event.table} asignada`, 'Te asignaron esta mesa.'];
    }
    const key = { call: event.reason === 'cuenta' ? 'alarmBill' : 'alarmWaiter', order: 'alarmOrder', start: 'alarmStart' }[event.t];
    if (!key) return null;
    this.#toast(event);
    return [`${this.dataset.labelTable || ''} ${event.table}`, this.dataset[key] || ''];
  }

  /** Notificación flotante con botón "Ver" que abre la mesa. */
  #toast(event) {
    const kind = event.t === 'assign' ? 'asignada' : alertKind(event);
    if (!kind || !event.table) return;
    const count = (event.items || []).reduce((sum, item) => sum + (item.qty || 1), 0);
    const body = event.t === 'start'
      ? (this.dataset.toastStart || '')
      : event.t === 'assign'
        ? 'Te asignaron esta mesa.'
      : kind === 'pedido' && count ? (this.dataset.toastDishes || '{count}').replace('{count}', String(count)) : (this.dataset.toastNow || '');
    const title = kind === 'asignada' ? 'Mesa asignada' : this.#label(kind);
    showToast(this, { code: event.table, kind, title, body });
  }

  /** Perfil del mesero (desplegable de arriba) y mesero asignado desde la ficha de la mesa. */
  async #onChange(event) {
    const field = event.target;
    if (!(field instanceof HTMLSelectElement)) return;
    if (field.name === 'me') {
      setCurrentWaiter(field.value);
      if (!field.value && this.#zone === 'mine') this.#zone = 'all';
      this.#render();
    } else if (field.name === 'offer') {
      this.#renderOfferSelect();
    } else if (field.name === 'waiter' && this.#code) {
      await this.#send({ t: 'assign', table: this.#code, waiter: field.value });
    }
  }

  async #send(payload) {
    try {
      await this.#live.send(payload);
      return true;
    } catch (error) {
      this.dataset.online = 'false';
      showNotice(error instanceof Error ? error.message : 'No se pudo guardar el cambio. Revisa la conexión.');
      return false;
    }
  }

  async #onCommand(event) {
    const source = event.source;
    switch (event.command) {
      case '--focus':
        applyFocus(this, true);
        break;
      case '--zone':
        this.#zone = source?.dataset.zone || 'all';
        this.#render();
        break;
      case '--open':
        this.#code = source?.dataset.code || '';
        this.#fillSheet();
        this.querySelector('#table-sheet')?.showModal();
        this.#loadOfferCampaigns().catch((error) => showNotice(error instanceof Error ? error.message : 'No se pudieron cargar las sugerencias.'));
        break;
      case '--send-offer':
        await this.#sendOffer(source);
        break;
      case '--assign-me': {
        const me = currentWaiter();
        if (!me) {
          this.querySelector('#table-sheet')?.close();
          this.querySelector('select[name="me"]')?.focus();
          return;
        }
        if (this.#code) await this.#send({ t: 'assign', table: this.#code, waiter: me.id, on: true });
        break;
      }
      case '--toggle-waiter': {
        const id = source?.dataset.waiter;
        if (this.#code && id) await this.#send({ t: 'assign', table: this.#code, waiter: id, on: source.getAttribute('aria-pressed') !== 'true' });
        break;
      }
      case '--reserve':
      case '--res-arrived':
      case '--res-cancel': {
        const sheet = this.querySelector('#table-sheet');
        try {
          const done = await reservationCommand(event.command, this.#code, sheet, (payload) => this.#live.send(payload), currentWaiter()?.id || '');
          if (done === 'close') sheet?.close();
        } catch (error) {
          this.dataset.online = 'false';
          showNotice(error instanceof Error ? error.message : 'No se pudo actualizar la reserva. Revisa la conexión.');
        }
        return;
      }
      case '--seat':
      case '--served':
      case '--free': {
        const code = source?.dataset.code || this.#code;
        if (!code) return;
        const sheet = this.querySelector('#table-sheet');
        const fromSheet = !source?.dataset.code;
        const guests = fromSheet ? Math.max(1, parseInt(sheet?.querySelector('[name="guests"]')?.value, 10) || 1) : undefined;
        const name = fromSheet ? String(sheet?.querySelector('[name="name"]')?.value || '').trim() : undefined;
        const type = { '--seat': 'start', '--served': 'served', '--free': 'free' }[event.command];
        if (type === 'free' && !await window.menuConfirm({
          heading: `¿Liberar la mesa ${code}?`,
          detail: 'Se cerrará el servicio, el tiempo volverá a cero y los comensales deberán elegir mesa otra vez.',
          confirmLabel: 'Sí, liberar mesa',
          danger: true,
          dark: true,
        })) return;
        // Mesa reservada pronto: avisar antes de sentar a otras personas.
        if (type === 'start' && fromSheet && !confirmSeatOnReserved(sheet)) return;
        // Mesa que vino por reserva: al liberarla se avisa cuánto tiempo estuvo.
        const stay = type === 'free' ? reservationStayText(this.#state, code, this.dataset.stayText) : '';
        const button = source instanceof HTMLButtonElement ? source : null;
        if (button) {
          button.disabled = true;
          button.setAttribute('aria-busy', 'true');
        }
        try {
          const reservation = type === 'start' && fromSheet
            ? confirmedReservationEvent(sheet)
            : { reserved: false, rid: '' };
          await this.#live.send({ t: type, table: code, guests, name, waiter: type === 'free' ? undefined : currentWaiter()?.id, ...reservation });
          if (fromSheet) sheet?.close();
          showNotice(stay);
        } catch (error) {
          this.dataset.online = 'false';
          console.error('MENU: no se pudo actualizar la reserva.', error);
          showNotice(error instanceof Error ? error.message : 'No se pudo actualizar la reserva. Revisa la conexión.');
        } finally {
          if (button) {
            button.disabled = false;
            button.removeAttribute('aria-busy');
          }
        }
        break;
      }
    }
  }

  #fillSheet() {
    const table = allTables(loadLayout(), this.#state).find((entry) => entry.code === this.#code);
    fillTableSheet(this.querySelector('#table-sheet'), table, {
      label: (status) => this.#label(status),
      rootUrl: this.dataset.rootUrl,
      moneyFormat: this.dataset.moneyFormat,
    });
    this.#renderOfferSelect();
  }

  async #loadOfferCampaigns() {
    const data = await loadOfferData();
    this.#offerCampaigns = data.campaigns.filter((campaign) => campaign.available);
    this.#renderOfferSelect();
  }

  #renderOfferSelect() {
    const sheet = this.querySelector('#table-sheet');
    const select = sheet?.querySelector('[data-offer-select]');
    const button = sheet?.querySelector('[command="--send-offer"]');
    if (!select) return;
    const selected = select.value;
    select.replaceChildren(new Option(this.#offerCampaigns.length ? 'Elige una sugerencia' : 'No hay sugerencias guardadas', ''));
    this.#offerCampaigns.forEach((campaign) => select.add(new Option(campaign.dish_name, campaign.id)));
    select.value = this.#offerCampaigns.some((campaign) => campaign.id === selected) ? selected : '';
    const active = sheet.dataset.status !== 'libre';
    select.disabled = !active || this.#offerCampaigns.length === 0;
    if (button) button.disabled = !active || this.#offerCampaigns.length === 0 || !select.value;
    const status = sheet.querySelector('[data-offer-status]');
    if (status && !this.#offerCampaigns.length) status.textContent = 'El administrador puede guardarlas en Configuración → Sugerencias.';
    else if (status?.textContent.startsWith('El administrador')) status.textContent = '';
  }

  async #sendOffer(source) {
    const sheet = this.querySelector('#table-sheet');
    const campaignId = sheet?.querySelector('[data-offer-select]')?.value || '';
    const campaign = this.#offerCampaigns.find((entry) => entry.id === campaignId);
    if (!campaign || !this.#code) {
      showNotice('Elige una sugerencia guardada para esta mesa.');
      return;
    }
    const button = source instanceof HTMLButtonElement ? source : null;
    if (button) button.disabled = true;
    try {
      await this.#live.send({ t: 'promotion', table: this.#code, campaign_id: campaign.id });
      const status = sheet?.querySelector('[data-offer-status]');
      if (status) status.textContent = `Sugerencia enviada a la mesa ${this.#code}.`;
    } catch (error) {
      this.dataset.online = 'false';
      showNotice(error instanceof Error ? error.message : 'No se pudo enviar la sugerencia.');
    } finally {
      this.#renderOfferSelect();
    }
  }

  #render() {
    const allList = allTables(loadLayout(), this.#state);
    const me = currentWaiter();
    // Perfil: desplegable y saludo
    const meSelect = this.querySelector('select[name="me"]');
    if (meSelect && document.activeElement !== meSelect) fillWaiterSelect(meSelect, me?.id || '', meSelect.dataset.emptyLabel || '');
    paintWaiterBadge(this.querySelector('[data-me-badge]'), me?.id || '');
    const meName = this.querySelector('[data-me-name]');
    if (meName) meName.textContent = me?.name || '';
    this.dataset.hasProfile = String(Boolean(me));
    const mine = me ? allList.filter((table) => table.waiters.includes(me.id)) : [];
    this.querySelectorAll('[data-mine-count]').forEach((node) => { node.textContent = String(mine.length); });
    const summary = this.querySelector('[data-me-summary]');
    if (summary) summary.textContent = me ? `${me.name} · ${this.dataset.labelMine || ''} ${mine.filter((table) => table.status !== 'libre').length}`.trim() : '';
    const tables = allList;
    const counts = {};
    tables.forEach((table) => { counts[table.status] = (counts[table.status] || 0) + 1; });
    this.querySelectorAll('[data-count-status]').forEach((node) => {
      node.textContent = String(node.dataset.countStatus.split(',').reduce((sum, key) => sum + (counts[key] || 0), 0));
    });
    const guests = tables.reduce((sum, table) => sum + (table.status === 'libre' ? 0 : table.guests), 0);
    this.querySelectorAll('[data-count-guests]').forEach((node) => { node.textContent = String(guests); });

    // Avisos acumulados sin atender
    const alerts = renderAlerts(this, tables, (status) => this.#label(status), this.dataset);
    const badge = this.querySelector('[data-pending-badge]');
    if (badge) {
      badge.textContent = String(alerts.length);
      badge.hidden = alerts.length === 0;
    }
    const title = this.dataset.labelTitle || '';
    if (title) document.title = alerts.length ? `(${alerts.length}) ${title}` : title;

    // Zonas
    const zoneBar = this.querySelector('[data-zones]');
    const zoneTemplate = this.querySelector('template[data-zone-template]');
    if (zoneBar && zoneTemplate) {
      const zones = [{ letter: 'all', name: this.dataset.labelAll || '' }];
      if (me) zones.push({ letter: 'mine', name: `${this.dataset.labelMine || ''} (${mine.length})` });
      tables.forEach((table) => {
        if (!zones.some((zone) => zone.letter === table.zone)) zones.push({ letter: table.zone, name: `${table.zone} · ${table.zoneName}` });
      });
      zoneBar.replaceChildren(...zones.map((zone) => {
        const fragment = zoneTemplate.content.cloneNode(true);
        const button = fragment.querySelector('button');
        button.dataset.zone = zone.letter;
        button.textContent = zone.name;
        button.setAttribute('aria-pressed', String(zone.letter === this.#zone));
        return fragment;
      }));
    }

    // Plano agrupado por áreas (Terraza, Salón, Barra…)
    renderBubbles(this, tables, (status) => this.#label(status));
    const showMine = this.#zone === 'mine' && me;
    renderFloor(this, showMine ? mine : tables, { label: (status) => this.#label(status), guests: this.dataset.labelGuests || '', zone: showMine ? 'all' : this.#zone });
    const mineEmpty = this.querySelector('[data-mine-empty]');
    if (mineEmpty) mineEmpty.hidden = !(showMine && mine.length === 0);
  }
}

if (!customElements.get('waiter-app')) customElements.define('waiter-app', WaiterApp);

</script>
<script type="offline/source" data-name="admin-panel.js">
/**
 * <admin-panel> — Página del administrador (/?view=admin).
 * Métricas en vivo y del día (respuesta promedio, estancia promedio, visitas, pedidos, llamados),
 * avisos acumulados con sonido y "Atender mesa", tiempos por mesa, plano de zonas, QR y cierre del día.
 * Comandos (commandfor="admin-panel"): --served (data-code), --add-zone,
 * --remove-zone (data-index), --save-layout, --print, --reset-day.
 */
import { connectStaff, loadOfferData, metrics, subscribe, publish } from '@theme/live';
import { mergeDayLog, clearDayLog, closingDue, loadHistory, replaceHistory, dayRecord, historyCsv } from '@theme/day-store';
import { wireStrip, renderBubbles, WAITERS, initials, showToast, alertKind, applyFocus, allTables, loadLayout, saveLayout, minutesSince, tableLink, renderAlerts, renderFloor, fillTableSheet, reservationCommand, confirmSeatOnReserved, confirmedReservationEvent, reservationStayText, showNotice } from '@theme/staff-store';

class AdminPanel extends HTMLElement {
  #ac;
  #timer;
  #live;
  #state = {};
  #offerCampaigns = [];
  #events = [];
  #snoozeUntil = 0;
  #editingHours = false;
  #hours = null;
  #hoursRevision = 0;
  #code = '';
  #layout = loadLayout();

  /** Presencia del equipo: { [mesero]: { loginAt, lastPing, visible, out, outAt, kicked } } (solo hoy). */
  #presence = {};
  #connections = {};
  #closePresence = [];
  #presenceTimer = 0;
  #remoteClosed = null;
  #dayReportsLoaded = false;

  connectedCallback() {
    this.#ac = new AbortController();
    const opts = { signal: this.#ac.signal };
    // Herramientas: solo una sección abierta a la vez (name="admin-tools") y tocar fuera las cierra todas.
    document.addEventListener('click', (event) => {
      const target = event.target instanceof Element ? event.target : null;
      if (!target || target.closest('details[name="admin-tools"], dialog, [popover]')) return;
      this.querySelectorAll('details[name="admin-tools"][open]').forEach((details) => { details.open = false; });
    }, opts);

    window.addEventListener('staff:layout', () => {
      this.#layout = loadLayout();
      this.#renderLive();
      if (this.querySelector('#admin-table-sheet')?.open) this.#fillSheet();
    }, opts);
    this.addEventListener('toggle', (event) => {
      const node = event.target;
      if (!(node instanceof HTMLDetailsElement) || !node.matches('[data-c-conn]') || !node.dataset.waiter) return;
      if (node.open) this.#connOpen.add(node.dataset.waiter);
      else this.#connOpen.delete(node.dataset.waiter);
    }, { ...opts, capture: true });
    const topic = this.dataset.topic;
    this.#closePresence = [
      subscribe(`${topic}-equipo`, (event) => this.#onPresence(event), () => {}, '24h'),
      subscribe(`${topic}-pulso`, (event) => this.#onPresence(event), () => {}, '25m'),
    ];
    this.#presenceTimer = window.setInterval(() => this.#paintPresence(), 20000);
    window.addEventListener('mesa:session', (event) => {
      if (event.detail?.id && ['admin', 'superadmin'].includes(event.detail.accountRole)) {
        this.#loadDayReports().catch((error) => this.#flash(error.message || 'No se pudo cargar el historial de cierres.', true));
        this.#loadConnectionHistory().catch((error) => this.#flash(error.message || 'No se pudo cargar el historial de conexiones.', true));
      }
    }, opts);
    this.addEventListener('command', (event) => this.#onCommand(event), opts);
    this.addEventListener('input', (event) => this.#onInput(event), opts);
    wireStrip(this, this.#ac.signal);
    this.#rail();
    // Tocar fuera de los meseros flotantes los guarda.
    document.addEventListener('pointerdown', (event) => {
      if (this.dataset.rail !== 'open') return;
      const box = this.querySelector('[data-rail-box]');
      if (box && event.target instanceof Node && !box.contains(event.target)) this.#rail(false, false);
    }, opts);
    this.addEventListener('change', (event) => {
      const field = event.target;
      if (!(field instanceof HTMLSelectElement)) return;
      if (field.name === 'offer') this.#renderOfferSelect();
      else if (field.name === 'waiter' && this.#code) {
        this.#live.send({ t: 'assign', table: this.#code, waiter: field.value }).catch(() => { this.dataset.online = 'false'; });
      }
    }, opts);
    this.#live = connectStaff(this.dataset.topic, {
      onChange: (state, lastEvent, _live, events) => {
        this.#state = state;
        this.#events = mergeDayLog(events);
        if (lastEvent?.t === 'reset' || lastEvent?.t === 'resume' || lastEvent?.t === 'newday') {
          this.#loadDayReports().catch((error) => this.#flash(error.message || 'No se pudo actualizar el historial de cierres.', true));
        }
        this.#renderClosed();
        this.#renderLive();
        const sheet = this.querySelector('#admin-table-sheet');
        if (lastEvent?.t === 'free' && lastEvent.table === this.#code) sheet?.close();
        else if (sheet?.open) this.#fillSheet();
      },
      onStatus: (online) => { this.dataset.online = String(online); },
      alarmText: (event) => {
        const key = { call: event.reason === 'cuenta' ? 'alarmBill' : 'alarmWaiter', order: 'alarmOrder', start: 'alarmStart' }[event.t];
        if (!key) return null;
        const kind = alertKind(event);
        const count = (event.items || []).reduce((sum, item) => sum + (item.qty || 1), 0);
        const body = event.t === 'start'
          ? (this.dataset.toastStart || '')
          : kind === 'pedido' && count ? (this.dataset.toastDishes || '{count}').replace('{count}', String(count)) : (this.dataset.toastNow || '');
        showToast(this, { code: event.table, kind, title: this.#label(kind), body });
        return [`${this.dataset.labelTable || ''} ${event.table}`, this.dataset[key] || ''];
      },
    });
    this.#renderZones();
    this.#renderQr();
    this.#renderLive();
    applyFocus(this);
    this.#events = mergeDayLog([]);
    this.#renderHistory();
    this.#renderClosed();
    this.#renderLive();
    this.#loadHoursFromDatabase().catch((error) => {
      this.#setHoursStatus(error instanceof Error ? error.message : 'No se pudo cargar el horario del restaurante.', true);
    });
    this.#timer = window.setInterval(() => this.#renderLive(), 30000);
  }

  disconnectedCallback() {
    this.#closePresence.forEach((close) => close());
    window.clearInterval(this.#presenceTimer);
    this.#ac?.abort();
    this.#live?.close();
    window.clearInterval(this.#timer);
  }

  #label(status) {
    return this.dataset[`label${status[0].toUpperCase()}${status.slice(1)}`] || status;
  }

  #min(value) {
    return value === null || value === undefined ? '—' : `${value} ${this.dataset.labelMin || 'min'}`;
  }

  #num(value) {
    return value === null || value === undefined ? '—' : String(value);
  }

  #connOpen = new Set();

  #logConnection(event) {
    const id = event.waiter;
    const at = Date.parse(event.at);
    if (!id || !at) return;
    const ids = id === '*' ? Object.keys(this.#connections).concat(WAITERS.map((w) => w.id)) : [id];
    for (const who of new Set(ids)) {
      const entry = this.#connections[who] || (this.#connections[who] = { last: 0, log: [] });
      if (event.t === 'ping' || event.t === 'hello') entry.last = Math.max(entry.last || 0, at);
      if (event.t === 'hello' && event.resume && entry.log[0]?.t !== 'closed') continue;
      if (['hello', 'bye', 'kick'].includes(event.t)) {
        let t = event.t === 'kick' && id === '*' ? 'close' : event.t;
        if (event.t === 'bye' && event.closed) t = 'closed';
        if (event.t === 'hello' && event.resume) t = 'reopen';
        if (!entry.log.some((item) => item.at === at && item.t === t)) {
          entry.log.push({ t, at });
          entry.log.sort((a, b) => b.at - a.at);
          const limit = Date.now() - 30 * 86400000;
          entry.log = entry.log.filter((item) => item.at > limit).slice(0, 40);
        }
      }
    }
  }

  async #loadConnectionHistory() {
    const params = new URLSearchParams({ action: 'presence_history', topic: this.dataset.topic || '' });
    const response = await fetch(`api.php?${params}`, {
      credentials: 'same-origin',
      headers: { Accept: 'application/json' },
      cache: 'no-store',
    });
    let result;
    try { result = await response.json(); }
    catch { throw new Error('El servidor devolvió una respuesta inválida al cargar las conexiones.'); }
    if (!response.ok || !Array.isArray(result.events)) {
      throw new Error(result.error || 'No se pudo cargar el historial de conexiones desde la base de datos.');
    }
    result.events.forEach((event) => this.#logConnection(event));
    this.#paintPresence();
  }

  #when(ms) {
    if (!ms) return this.dataset.labelNever || '';
    const date = new Date(ms);
    const today = new Date();
    const yesterday = new Date(today.getTime() - 86400000);
    const time = date.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
    if (date.toDateString() === today.toDateString()) return `${this.dataset.labelToday || ''} ${time}`;
    if (date.toDateString() === yesterday.toDateString()) return `${this.dataset.labelYesterday || ''} ${time}`;
    return `${date.toLocaleDateString([], { day: 'numeric', month: 'short' })} ${time}`;
  }

  #onPresence(event) {
    this.#logConnection(event);
    if (event.t === 'kick' && event.waiter === '*') {
      Object.keys(this.#presence).forEach((id) => this.#onPresence({ ...event, waiter: id }));
      return;
    }
    if (!event.waiter || new Date(event.at).toDateString() !== new Date().toDateString()) return;
    const entry = this.#presence[event.waiter] || (this.#presence[event.waiter] = {});
    const at = Date.parse(event.at);
    if (event.t === 'hello' && at >= (entry.loginAt || 0)) {
      entry.loginAt = at;
      if (at >= (entry.outAt || 0)) entry.out = false;
    } else if ((event.t === 'bye' || event.t === 'kick') && at >= (entry.outAt || 0)) {
      entry.outAt = at;
      entry.kicked = event.t === 'kick';
      entry.closed = event.t === 'bye' && event.closed === true;
      entry.out = at >= (entry.loginAt || 0);
    } else if (event.t === 'ping' && at >= (entry.lastPing || 0)) {
      entry.lastPing = at;
      entry.visible = event.visible !== false;
      if (!entry.loginAt) entry.loginAt = at;
      if (at > (entry.outAt || 0) + 5000) entry.out = false;
    }
    window.clearTimeout(this.#presencePaint);
    this.#presencePaint = window.setTimeout(() => this.#paintPresence(), 120);
  }

  #presencePaint = 0;

  #presenceStatus(id) {
    const entry = this.#presence[id];
    if (!entry || (!entry.loginAt && !entry.lastPing)) return { status: 'none' };
    if (entry.out) return { status: entry.kicked ? 'kicked' : entry.closed ? 'closed' : 'out', at: entry.outAt };
    const fresh = entry.lastPing && Date.now() - entry.lastPing < 1500000;
    if (fresh) return { status: entry.visible ? 'live' : 'away', at: entry.loginAt };
    // Sin señal (ni en segundo plano): cuenta como app cerrada desde su última señal.
    return { status: 'closed', at: entry.lastPing || entry.loginAt };
  }

  #hhmm(ms) {
    return ms ? new Date(ms).toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' }) : '';
  }

  /** Punto y texto de presencia en cada mesero, más los contadores de arriba. */
  #paintPresence() {
    const counts = { live: 0, today: 0, none: 0 };
    this.querySelectorAll('[data-crew] [data-c-id]').forEach((card) => {
      const id = card.dataset.cId;
      const info = this.#presenceStatus(id);
      const key = { live: 'pLive', away: 'pAway', closed: 'pClosed', out: 'pOut', kicked: 'pKicked', none: 'pNone' }[info.status];
      const box = card.querySelector('[data-c-presence]');
      if (box) box.dataset.status = info.status;
      const text = card.querySelector('[data-c-presence-text]');
      if (text) text.textContent = (this.dataset[`label${key[0].toUpperCase()}${key.slice(1)}`] || '').replace('{time}', this.#hhmm(info.at));
      const kick = card.querySelector('[data-c-kick]');
      if (kick) {
        kick.hidden = !['live', 'away', 'closed'].includes(info.status);
        kick.dataset.waiter = id;
      }
      const conn = this.#connections[id] || { last: 0, log: [] };
      const last = card.querySelector('[data-c-last]');
      if (last) last.textContent = `${this.dataset.labelLast || ''} ${this.#when(conn.last)}`.trim();
      const details = card.querySelector('[data-c-conn]');
      if (details) {
        details.dataset.waiter = id;
        if (this.#connOpen.has(id)) details.open = true;
      }
      const log = card.querySelector('[data-c-log]');
      if (log) {
        const icons = { hello: '🟢', reopen: '🟢', bye: '⚪', closed: '📴', kick: '⛔', close: '🔒' };
        const labels = { hello: 'labelEvHello', reopen: 'labelEvReopen', bye: 'labelEvBye', closed: 'labelEvClosed', kick: 'labelEvKick', close: 'labelEvClose' };
        const items = conn.log.slice(0, 12).map((item) => {
          const li = document.createElement('li');
          li.className = 'flex items-center justify-between gap-2 rounded-[8px] bg-white px-2 py-1.5 ring-1 ring-on-surface/8';
          const what = document.createElement('span');
          what.className = 'font-semibold';
          what.textContent = `${icons[item.t] || '•'} ${this.dataset[labels[item.t]] || item.t}`;
          const when = document.createElement('span');
          when.className = 'tabular-nums text-on-surface/65';
          when.textContent = this.#when(item.at);
          li.append(what, when);
          return li;
        });
        if (!items.length) {
          const li = document.createElement('li');
          li.className = 'px-1 py-1 text-on-surface/60';
          li.textContent = this.dataset.labelNever || '';
          items.push(li);
        }
        log.replaceChildren(...items);
      }
      if (info.status === 'live' || info.status === 'away') counts.live += 1;
      else if (info.status === 'none') counts.none += 1;
      else counts.today += 1;
    });
    Object.entries(counts).forEach(([key, value]) => {
      this.querySelectorAll(`[data-presence-count="${key}"]`).forEach((node) => { node.textContent = String(value); });
    });
  }

  async #onCommand(event) {
    switch (event.command) {
      case '--kick': {
        const id = event.source?.dataset.waiter;
        const waiter = WAITERS.find((entry) => entry.id === id);
        if (!id || !window.confirm((this.dataset.labelKickConfirm || '{name}').replace('{name}', waiter?.name || id))) return;
        const entry = this.#presence[id] || (this.#presence[id] = {});
        Object.assign(entry, { out: true, kicked: true, outAt: Date.now() });
        this.#paintPresence();
        publish(`${this.dataset.topic}-equipo`, { t: 'kick', waiter: id }).catch(() => { this.dataset.online = 'false'; });
        return;
      }
      case '--focus':
        applyFocus(this, true);
        break;
      case '--rail':
        this.#rail(true);
        break;
      case '--toggle-waiter': {
        const id = event.source?.dataset.waiter;
        if (this.#code && id) {
          this.#live.send({ t: 'assign', table: this.#code, waiter: id, on: event.source.getAttribute('aria-pressed') !== 'true' }).catch(() => { this.dataset.online = 'false'; });
        }
        break;
      }
      case '--open':
        this.querySelectorAll('[data-c-pop]:popover-open').forEach((pop) => pop.hidePopover());
        this.#code = event.source?.dataset.code || '';
        this.#fillSheet();
        this.querySelector('#admin-table-sheet')?.showModal();
        this.#loadOfferCampaigns().catch((error) => showNotice(error instanceof Error ? error.message : 'No se pudieron cargar las sugerencias.'));
        break;
      case '--send-offer':
        await this.#sendOffer(event.source);
        break;
      case '--reserve':
      case '--res-arrived':
      case '--res-cancel': {
        const sheet = this.querySelector('#admin-table-sheet');
        try {
          const done = await reservationCommand(event.command, this.#code, sheet, (payload) => this.#live.send(payload), '');
          if (done === 'close') sheet?.close();
        } catch (error) {
          this.dataset.online = 'false';
          console.error('MENU: no se pudo completar la acción de la mesa.', error);
          showNotice(error instanceof Error ? error.message : 'No se pudo completar la acción de la mesa. Revisa la conexión.');
        }
        break;
      }
      case '--seat':
      case '--served':
      case '--free': {
        const code = event.source?.dataset.code || this.#code;
        if (!code) break;
        const sheet = this.querySelector('#admin-table-sheet');
        const fromSheet = !event.source?.dataset.code;
        const guests = fromSheet ? Math.max(1, parseInt(sheet?.querySelector('[name="guests"]')?.value, 10) || 1) : undefined;
        const name = fromSheet ? String(sheet?.querySelector('[name="name"]')?.value || '').trim() : undefined;
        const type = { '--seat': 'start', '--served': 'served', '--free': 'free' }[event.command];
        if (type === 'free' && !await window.menuConfirm({
          heading: `¿Liberar la mesa ${code}?`,
          detail: 'Se cerrará el servicio, el tiempo volverá a cero y los comensales deberán elegir mesa otra vez.',
          confirmLabel: 'Sí, liberar mesa',
          danger: true,
          dark: true,
        })) break;
        // Mesa reservada pronto: avisar antes de sentar a otras personas.
        if (type === 'start' && fromSheet && !confirmSeatOnReserved(sheet)) break;
        // Mesa que vino por reserva: al liberarla se avisa cuánto tiempo estuvo.
        const stay = type === 'free' ? reservationStayText(this.#state, code, this.dataset.stayText) : '';
        const button = event.source instanceof HTMLButtonElement ? event.source : null;
        if (button) {
          button.disabled = true;
          button.setAttribute('aria-busy', 'true');
        }
        try {
          const reservation = type === 'start' && fromSheet
            ? confirmedReservationEvent(sheet)
            : { reserved: false, rid: '' };
          await this.#live.send({ t: type, table: code, guests, name, ...reservation });
          if (fromSheet) sheet?.close();
          showNotice(stay);
        } catch (error) {
          this.dataset.online = 'false';
          console.error('MENU: no se pudo completar la acción de la mesa.', error);
          showNotice(error instanceof Error ? error.message : 'No se pudo completar la acción de la mesa. Revisa la conexión.');
        } finally {
          if (button) {
            button.disabled = false;
            button.removeAttribute('aria-busy');
          }
        }
        break;
      }
      case '--add-zone': {
        const used = new Set(this.#layout.zones.map((zone) => zone.letter));
        const letter = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('').find((char) => !used.has(char)) || 'Z';
        this.#layout.zones.push({ letter, name: '', count: 4 });
        this.#renderZones();
        break;
      }
      case '--remove-zone':
        this.#layout.zones.splice(parseInt(event.source?.dataset.index, 10), 1);
        this.#renderZones();
        break;
      case '--save-layout':
        this.#layout.zones = this.#layout.zones.filter((zone) => /^[A-Z]{1,2}$/.test(zone.letter) && zone.count > 0);
        try {
          this.#layout = await saveLayout(this.#layout);
          this.#renderZones();
          this.#renderQr();
          this.#renderLive();
          this.#flash(this.dataset.savedLabel);
        } catch (error) {
          this.#flash(error instanceof Error ? error.message : 'No se pudo guardar el plano de mesas.', true);
        }
        break;
      case '--print': {
        const details = this.querySelector('[data-qr-details]');
        if (details) details.open = true;
        window.print();
        break;
      }
      case '--reset-day':
      case '--close-open':
        this.#fillClose();
        this.querySelector('#close-dialog')?.showModal();
        break;
      case '--close-confirm':
        await this.#closeDay(event.source);
        break;
      case '--resume-day': {
        if (!this.#remoteClosed) break;
        const dialog = this.querySelector('#day-action-dialog');
        const title = dialog?.querySelector('#day-action-title');
        const message = dialog?.querySelector('#day-action-message');
        const confirm = dialog?.querySelector('[data-day-action-confirm]');
        if (!(dialog instanceof HTMLDialogElement) || !title || !message || !confirm) break;
        dialog.dataset.action = 'resume';
        title.textContent = '¿Reanudar el día?';
        message.textContent = this.dataset.resumeConfirm || '';
        confirm.textContent = 'Reanudar día';
        dialog.showModal();
        break;
      }
      case '--new-day': {
        const dialog = this.querySelector('#day-action-dialog');
        const title = dialog?.querySelector('#day-action-title');
        const message = dialog?.querySelector('#day-action-message');
        const confirm = dialog?.querySelector('[data-day-action-confirm]');
        if (!(dialog instanceof HTMLDialogElement) || !title || !message || !confirm) break;
        dialog.dataset.action = 'new-day';
        title.textContent = '¿Empezar un nuevo día?';
        message.textContent = this.dataset.newDayConfirm || '';
        confirm.textContent = 'Iniciar nuevo día';
        dialog.showModal();
        break;
      }
      case '--day-action-cancel': {
        const dialog = this.querySelector('#day-action-dialog');
        if (dialog instanceof HTMLDialogElement) dialog.close();
        break;
      }
      case '--day-action-confirm': {
        const dialog = this.querySelector('#day-action-dialog');
        if (!(dialog instanceof HTMLDialogElement)) break;
        const action = dialog.dataset.action;
        dialog.close();
        if (action === 'resume') {
          // Reanudar: anula el cierre en todos los equipos y quita ese día del historial.
          const closed = this.#remoteClosed;
          if (!closed) break;
          try {
            await this.#live.send({ t: 'resume', resetAt: closed.at });
            this.#remoteClosed = null;
            await this.#loadDayReports();
            this.#renderLive();
            this.#renderClosed();
            this.#flash(this.dataset.resumedLabel);
          } catch {
            this.dataset.online = 'false';
          }
        } else if (action === 'new-day') {
          // Nuevo día: el cierre queda definitivo (las métricas ya están guardadas en el historial).
          try {
            await this.#live.send({ t: 'newday' });
            this.#remoteClosed = null;
            await this.#loadDayReports();
            this.#renderClosed();
            this.#flash(this.dataset.newDayLabel);
          } catch (error) {
            this.dataset.online = 'false';
            this.#flash(error instanceof Error ? error.message : 'No se pudo iniciar un nuevo día.', true);
          }
        }
        break;
      }
      case '--close-later':
        // "Más tarde": vuelve a sugerirlo en 30 minutos.
        this.#snoozeUntil = Date.now() + 30 * 60 * 1000;
        this.#renderClosing();
        break;
      case '--save-hours': {
        const open = this.querySelector('[name="open_time"]')?.value || '';
        const close = this.querySelector('[name="close_time"]')?.value || '';
        const hours = { open, close };
        if (!this.#validHours(hours)) {
          this.#setHoursStatus('Indica una hora de cierre válida y, si aplica, una hora de apertura válida.', true);
          break;
        }
        this.#persistHours(hours).catch((error) => {
          this.#setHoursStatus(error instanceof Error ? error.message : 'No se pudo guardar el horario en la base de datos.', true);
        });
        break;
      }
      case '--edit-hours':
        this.#editingHours = true;
        this.dataset.hours = 'unset';
        this.querySelector('[name="close_time"]')?.focus();
        break;
      case '--history-open':
        this.#fillHistory(event.source?.dataset.id);
        this.querySelector('#history-dialog')?.showModal();
        break;
      case '--history-csv':
        this.#downloadCsv();
        break;
    }
  }

  #onInput(event) {
    const input = event.target;
    if (!(input instanceof HTMLInputElement) || !input.dataset.zoneField) return;
    const zone = this.#layout.zones[parseInt(input.dataset.index, 10)];
    if (!zone) return;
    if (input.dataset.zoneField === 'letter') zone.letter = input.value.trim().toUpperCase();
    if (input.dataset.zoneField === 'name') zone.name = input.value;
    if (input.dataset.zoneField === 'count') zone.count = Math.min(60, Math.max(0, parseInt(input.value, 10) || 0));
  }

  #flash(message, error = false) {
    const node = this.querySelector('[data-flash]');
    if (!node || !message) return;
    node.textContent = message;
    node.dataset.error = String(error);
    window.setTimeout(() => { node.textContent = ''; }, 2500);
  }

  #setHoursStatus(message, error = false) {
    const node = this.querySelector('[data-hours-status]');
    if (!node) return;
    node.textContent = message;
    node.dataset.error = String(error);
  }

  #validHours(hours) {
    const validTime = (value) => typeof value === 'string' && /^(?:[01]\d|2[0-3]):[0-5]\d$/.test(value);
    return Boolean(hours && (hours.open === '' || validTime(hours.open)) && validTime(hours.close));
  }

  #normaliseHours(hours) {
    return { open: hours.open || '', close: hours.close };
  }

  async #loadHoursFromDatabase() {
    const revision = this.#hoursRevision;
    const response = await fetch('api.php?action=setting&key=business_hours', { credentials: 'same-origin' });
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'No se pudo cargar el horario del restaurante.');
    if (revision !== this.#hoursRevision) return;

    if (result.value) {
      let hours;
      try {
        hours = JSON.parse(result.value);
      } catch {
        throw new Error('El horario guardado en la base de datos no tiene un formato válido.');
      }
      if (!this.#validHours(hours)) throw new Error('El horario guardado en la base de datos no es válido.');
      this.#hours = this.#normaliseHours(hours);
      this.#renderClosing();
      return;
    }

    this.#hours = null;
    this.#renderClosing();
  }

  async #persistHours(hours, notify = true) {
    this.#hoursRevision += 1;
    const response = await fetch('api.php?action=save_setting', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ key: 'business_hours', value: JSON.stringify(hours) }),
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'No se pudo guardar el horario en la base de datos.');
    let saved;
    try {
      saved = JSON.parse(result.value);
    } catch {
      throw new Error('El servidor devolvió un horario inválido.');
    }
    if (!this.#validHours(saved)) throw new Error('El servidor devolvió un horario inválido.');
    this.#hours = this.#normaliseHours(saved);
    this.#editingHours = false;
    this.#renderClosing();
    if (notify) this.#setHoursStatus(this.dataset.savedLabel);
  }

  #renderZones() {
    const list = this.querySelector('[data-zone-rows]');
    const template = this.querySelector('template[data-zone-row]');
    if (!list || !template) return;
    list.replaceChildren(...this.#layout.zones.map((zone, index) => {
      const fragment = template.content.cloneNode(true);
      fragment.querySelectorAll('[data-zone-field]').forEach((input) => {
        input.dataset.index = String(index);
        input.value = String(zone[input.dataset.zoneField] ?? '');
      });
      fragment.querySelector('button[command="--remove-zone"]').dataset.index = String(index);
      return fragment;
    }));
  }

  /** Las tarjetas QR las dibuja <qr-cards> (assets/qr-cards.js). */
  #renderQr() {
    this.querySelector('qr-cards')?.render?.();
  }

  /** Circulitos flotantes del equipo: abiertos en escritorio, guardados en celular (se recuerda). */
  #rail(toggle = false, force = null) {
    const key = 'mesa-dorada:rail';
    let open = window.localStorage.getItem(key);
    if (open === null) open = window.matchMedia('(min-width: 768px)').matches ? '1' : '0';
    if (toggle) open = open === '1' ? '0' : '1';
    if (force !== null) open = force ? '1' : '0';
    if (toggle || force !== null) window.localStorage.setItem(key, open);
    this.dataset.rail = open === '1' ? 'open' : 'closed';
    this.querySelector('[command="--rail"]')?.setAttribute('aria-expanded', String(open === '1'));
  }

  /** Equipo de meseros: mesas que atienden ahora y lo que llevan hoy. */
  #renderCrew(tables, day) {
    const list = this.querySelector('[data-crew]');
    const template = this.querySelector('template[data-crew-template]');
    if (!list || !template) return;
    let working = 0;
    // Si la ventana de mesas de un mesero estaba abierta, se vuelve a abrir tras redibujar.
    const openPop = list.querySelector('[data-c-pop]:popover-open')?.closest('[data-c-id]')?.dataset.cId || '';
    list.replaceChildren(...WAITERS.map((waiter) => {
      const fragment = template.content.cloneNode(true);
      fragment.firstElementChild.dataset.cId = waiter.id;
      const now = tables.filter((table) => table.status !== 'libre' && table.waiters.includes(waiter.id));
      if (now.length) working += 1;
      const stats = day.waiters?.find((entry) => entry.id === waiter.id) || { tables: 0, guests: 0, served: 0, avgResponse: null, maxResponse: null };
      const badge = fragment.querySelector('[data-c-badge]');
      badge.textContent = initials(waiter.name);
      badge.style.backgroundColor = waiter.color;
      fragment.querySelector('[data-c-name]').textContent = waiter.name;
      fragment.querySelector('[data-c-state]').dataset.busy = String(now.length > 0);
      const tablesBox = fragment.querySelector('[data-c-tables]');
      tablesBox.replaceChildren(...now.map((table) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.setAttribute('commandfor', this.id);
        button.setAttribute('command', '--open');
        button.dataset.code = table.code;
        button.className = 'inline-flex size-14 items-center justify-center rounded-full bg-on-surface text-base font-bold text-white shadow-sm hover:opacity-90';
        button.textContent = table.code;
        return button;
      }));
      const popId = `crew-pop-${waiter.id}`;
      const pop = fragment.querySelector('[data-c-pop]');
      pop.id = popId;
      const popBadge = fragment.querySelector('[data-c-pop-badge]');
      popBadge.textContent = initials(waiter.name);
      popBadge.style.backgroundColor = waiter.color;
      fragment.querySelector('[data-c-pop-title]').textContent = (this.dataset.labelTablesOf || '{name}').replace('{name}', waiter.name);
      fragment.querySelector('[data-c-pop-close]').setAttribute('popovertarget', popId);
      const tablesBtn = fragment.querySelector('[data-c-tables-btn]');
      tablesBtn.hidden = now.length === 0;
      tablesBtn.setAttribute('popovertarget', popId);
      fragment.querySelector('[data-c-tables-count]').textContent = String(now.length);
      fragment.querySelector('[data-c-count]').textContent = String(stats.tables);
      fragment.querySelector('[data-c-guests]').textContent = String(stats.guests);
      fragment.querySelector('[data-c-served]').textContent = String(stats.served);
      fragment.querySelector('[data-c-response]').textContent = this.#min(stats.avgResponse);
      fragment.querySelector('[data-c-max-response]').textContent = this.#min(stats.maxResponse);
      return fragment;
    }));
    this.querySelectorAll('[data-crew-working]').forEach((node) => { node.textContent = `${working}/${WAITERS.length}`; });
    if (openPop) list.querySelector(`#crew-pop-${CSS.escape(openPop)}`)?.showPopover?.();
    this.#paintPresence();

    // Circulitos flotantes: verde = atendiendo, rojo = sin mesa; de más a menos mesas.
    const rail = this.querySelector('[data-rail-list]');
    const railTemplate = this.querySelector('template[data-rail-template]');
    if (rail && railTemplate) {
      const ranked = WAITERS.map((waiter) => ({ waiter, now: tables.filter((table) => table.status !== 'libre' && table.waiters.includes(waiter.id)).length }))
        .sort((a, b) => b.now - a.now || a.waiter.name.localeCompare(b.waiter.name));
      rail.replaceChildren(...ranked.map(({ waiter, now }) => {
        const fragment = railTemplate.content.cloneNode(true);
        const link = fragment.querySelector('a');
        link.dataset.busy = String(now > 0);
        link.title = `${waiter.name} · ${now}`;
        link.setAttribute('aria-label', `${waiter.name}: ${now}`);
        fragment.querySelector('[data-rail-initials]').textContent = initials(waiter.name);
        fragment.querySelector('[data-rail-name]').textContent = waiter.name;
        const count = fragment.querySelector('[data-rail-count]');
        count.textContent = String(now);
        return fragment;
      }));
    }
  }

  #renderLive() {
    const tables = allTables(this.#layout, this.#state);
    const busy = tables.filter((table) => table.status !== 'libre');
    const day = metrics(this.#events);
    const current = busy.length ? Math.round(busy.reduce((sum, table) => sum + minutesSince(table.openedAt), 0) / busy.length) : 0;
    const alerts = renderAlerts(this, tables, (status) => this.#label(status), this.dataset);

    const values = {
      busy: `${busy.length}/${tables.length}`,
      guests: String(busy.reduce((sum, table) => sum + table.guests, 0)),
      pending: String(alerts.length),
      current: this.#min(current),
      response: this.#min(day.avgResponse),
      stay: this.#min(day.avgStay),
      visits: String(day.visits),
      served: String(day.served),
      max_response: this.#min(day.maxResponse?.minutes),
      max_response_table: day.maxResponse ? [this.dataset.labelTable || '', day.maxResponse.table].join(' ').trim() : '',
      diners: String(day.guests),
      orders: String(day.orders),
      calls: String(day.calls),
    };
    this.querySelectorAll('[data-stat]').forEach((node) => { node.textContent = values[node.dataset.stat] ?? ''; });
    this.#renderCrew(tables, day);
    const title = this.dataset.labelTitle || '';
    if (title) document.title = alerts.length ? `(${alerts.length}) ${title}` : title;

    // Resumen del día: mesa que más llama, primer plato favorito y estancia promedio.
    const callerStats = day.topCaller ? day.tables.find((entry) => entry.code === day.topCaller) : null;
    const sums = {
      caller: day.topCaller || '—',
      caller_count: callerStats ? (this.dataset.labelCallsCount || '{n}').replace('{n}', String(callerStats.calls)) : '',
      first: day.topFirst?.title || '—',
      first_count: day.topFirst ? (this.dataset.labelTimesCount || '{n}').replace('{n}', String(day.topFirst.count)) : '',
      stay: this.#min(day.avgStay),
      stay_count: day.closed ? `${day.closed} visitas cerradas` : 'Sin mesas liberadas todavía',
      response: day.avgResponse === null || day.avgResponse === undefined ? '' : `${this.dataset.labelRespShort || ''} ${this.#min(day.avgResponse)}`.trim(),
    };
    this.querySelectorAll('[data-sum]').forEach((node) => { node.textContent = sums[node.dataset.sum] ?? ''; });

    // Tiempos por mesa: mesas en servicio primero, luego las que ya tuvieron clientes hoy.
    const byCode = Object.fromEntries(day.tables.map((entry) => [entry.code, entry]));
    const rows = tables
      .filter((table) => table.status !== 'libre' || byCode[table.code]?.visits)
      .sort((a, b) => Number(a.status === 'libre') - Number(b.status === 'libre') || a.code.localeCompare(b.code, undefined, { numeric: true }));
    const body = this.querySelector('[data-table-rows]');
    const template = this.querySelector('template[data-table-row]');
    if (body && template) {
      body.replaceChildren(...rows.map((table) => {
        const fragment = template.content.cloneNode(true);
        const stats = byCode[table.code] || {};
        const minutes = table.status === 'libre' ? null : minutesSince(table.openedAt);
        fragment.querySelector('[data-r-row]').dataset.long = String(minutes !== null && minutes >= 90);
        fragment.querySelector('[data-r-code]').textContent = table.code;
        const status = fragment.querySelector('[data-r-status]');
        status.dataset.status = table.status;
        status.textContent = this.#label(table.status);
        fragment.querySelector('[data-r-status-dot]').dataset.status = table.status;
        fragment.querySelector('[data-r-open]').dataset.code = table.code;
        fragment.querySelector('[data-r-open]').setAttribute('aria-label', `${table.code} · ${this.#label(table.status)}`);
        fragment.querySelector('[data-r-now]').textContent = minutes === null ? '—' : this.#min(minutes);
        fragment.querySelector('[data-r-stay]').textContent = this.#num(stats.avgStay);
        fragment.querySelector('[data-r-response]').textContent = this.#num(stats.avgResponse);
        fragment.querySelector('[data-r-calls]').textContent = String(stats.calls || 0);
        fragment.querySelector('[data-r-visits]').textContent = String(stats.visits || 0);
        fragment.querySelector('[data-r-first]').textContent = stats.firstDish || (this.dataset.labelNoOrder || '—');
        fragment.querySelector('[data-r-waiters]').textContent = table.waiters.map((id) => WAITERS.find((waiter) => waiter.id === id)?.name).filter(Boolean).join(', ') || (this.dataset.labelUnassigned || '');
        return fragment;
      }));
    }
    this.querySelector('[data-table-empty]')?.toggleAttribute('hidden', rows.length > 0);
    this.#renderFloor(tables);
    this.#renderClosing();
  }

  #clock(date) {
    return new Intl.DateTimeFormat(document.documentElement.lang || 'es', { hour: 'numeric', minute: '2-digit' }).format(date);
  }

  #dayName(iso) {
    return new Intl.DateTimeFormat(document.documentElement.lang || 'es', { weekday: 'long', day: 'numeric', month: 'long' }).format(new Date(iso));
  }

  /** Horario y sugerencia de cierre: nunca cierra solo, el administrador lo aprueba. */
  #renderClosing() {
    const hours = this.#hours;
    this.dataset.hours = hours && !this.#editingHours ? 'set' : 'unset';

    const openInput = this.querySelector('[name="open_time"]');
    const closeInput = this.querySelector('[name="close_time"]');
    if (hours && openInput && document.activeElement !== openInput) openInput.value = hours.open || '';
    if (hours && closeInput && document.activeElement !== closeInput) closeInput.value = hours.close;
    const hoursText = hours ? [hours.open, hours.close].filter(Boolean).map((value) => {
      const [h, m] = value.split(':');
      const date = new Date();
      date.setHours(parseInt(h, 10), parseInt(m, 10) || 0, 0, 0);
      return this.#clock(date);
    }).join(' – ') : '';
    this.querySelectorAll('[data-hours-text]').forEach((node) => { node.textContent = hoursText; });

    const { due, moment } = closingDue(this.#events, hours);
    this.dataset.closeDue = String(Boolean(due && Date.now() >= this.#snoozeUntil));
    this.querySelectorAll('[data-close-at]').forEach((node) => { node.textContent = moment ? this.#clock(moment) : ''; });
  }

  #fillClose() {
    const dialog = this.querySelector('#close-dialog');
    if (!dialog) return;
    const day = metrics(this.#events);
    const open = allTables(this.#layout, this.#state).filter((table) => table.status !== 'libre');
    const first = this.#events.find((event) => event.table);
    const values = {
      day: first ? this.#dayName(first.at) : '',
      visits: String(day.visits),
      guests: String(day.guests),
      orders: String(day.orders),
      response: this.#min(day.avgResponse),
      max_response: this.#min(day.maxResponse?.minutes),
      stay: this.#min(day.avgStay),
      open: open.map((table) => table.code).join(', '),
    };
    dialog.querySelectorAll('[data-c-stat]').forEach((node) => { node.textContent = values[node.dataset.cStat] ?? ''; });
    dialog.dataset.open = String(open.length > 0);
  }

  async #closeDay(button) {
    const day = metrics(this.#events);
    const record = dayRecord(this.#events, day);
    if (button) button.disabled = true;
    try {
      // Libera todas las mesas en todos los equipos y comparte el resumen del día.
      const summary = {
        ...record,
        waiters: (record.waiters || []).map((entry) => ({
          ...entry,
          name: WAITERS.find((waiter) => waiter.id === entry.id)?.name || entry.name || entry.id,
        })),
        tables: record.tables.slice(0, 25),
      };
      const sent = await this.#live.send({ t: 'reset', summary });
      this.#remoteClosed = { at: sent.at, summary };
      // Al cerrar el día se cierran las sesiones de todos los meseros.
      publish(`${this.dataset.topic}-equipo`, { t: 'kick', waiter: '*' }).catch(() => {});
      clearDayLog();
      this.#events = [];
      this.#snoozeUntil = 0;
      this.querySelector('#close-dialog')?.close();
      this.#renderHistory();
      this.#renderLive();
      this.#renderClosed();
      this.#flash(this.dataset.closedLabel);
      this.#loadDayReports().catch((error) => this.#flash(error.message || 'El cierre se guardó, pero no se pudo actualizar el historial.', true));
    } catch (error) {
      this.dataset.online = 'false';
      this.#flash(error instanceof Error ? error.message : 'No se pudo cerrar el día. Revisa la conexión y vuelve a intentarlo.', true);
    } finally {
      if (button) button.disabled = false;
    }
  }

  /** Aviso "Día cerrado" con Reanudar / Nuevo día mientras se pueda deshacer (12 h). */
  #renderClosed() {
    const closed = this.#dayReportsLoaded ? this.#remoteClosed : null;
    this.dataset.dayClosed = String(Boolean(closed));
    const node = this.querySelector('[data-closed-at]');
    if (node && closed) node.textContent = this.#clock(new Date(closed.at));
  }

  #renderHistory() {
    const history = this.#dayReportsLoaded ? loadHistory() : [];
    const list = this.querySelector('[data-history]');
    const template = this.querySelector('template[data-history-item]');
    if (list && template) {
      list.replaceChildren(...history.slice(0, 30).map((day) => {
        const fragment = template.content.cloneNode(true);
        fragment.querySelector('button').dataset.id = day.id;
        fragment.querySelector('[data-h-day]').textContent = this.#dayName(day.startedAt);
        fragment.querySelector('[data-h-hours]').textContent = `${this.#clock(new Date(day.startedAt))} – ${this.#clock(new Date(day.closedAt))}`;
        fragment.querySelector('[data-h-visits]').textContent = String(day.visits);
        fragment.querySelector('[data-h-response]').textContent = this.#min(day.avgResponse);
        return fragment;
      }));
    }
    this.dataset.hasHistory = String(history.length > 0);
  }

  async #loadDayReports() {
    const params = new URLSearchParams({ action: 'day_reports', topic: this.dataset.topic || '' });
    const response = await fetch(`api.php?${params}`, {
      credentials: 'same-origin',
      headers: { Accept: 'application/json' },
      cache: 'no-store',
    });
    let result;
    try { result = await response.json(); }
    catch { throw new Error('El servidor devolvió una respuesta inválida al cargar los cierres.'); }
    if (!response.ok || !Array.isArray(result.days)) {
      throw new Error(result.error || 'No se pudo cargar el historial de cierres desde la base de datos.');
    }
    replaceHistory(result.days);
    this.#remoteClosed = result.closed || null;
    this.#dayReportsLoaded = true;
    this.#renderHistory();
    this.#renderClosed();
  }

  #fillHistory(id) {
    const day = loadHistory().find((entry) => entry.id === id);
    const dialog = this.querySelector('#history-dialog');
    if (!day || !dialog) return;
    const values = {
      day: this.#dayName(day.startedAt),
      hours: `${this.#clock(new Date(day.startedAt))} – ${this.#clock(new Date(day.closedAt))}`,
      visits: String(day.visits),
      guests: String(day.guests),
      orders: String(day.orders),
      calls: String(day.calls),
      served: String(day.served ?? 0),
      response: this.#min(day.avgResponse),
      max_response: this.#min(day.maxResponse?.minutes),
      max_response_table: day.maxResponse ? [this.dataset.labelTable || '', day.maxResponse.table].join(' ').trim() : '',
      stay: this.#min(day.avgStay),
    };
    dialog.querySelectorAll('[data-d-stat]').forEach((node) => { node.textContent = values[node.dataset.dStat] ?? ''; });
    const body = dialog.querySelector('[data-d-rows]');
    const template = dialog.querySelector('template[data-d-row]');
    if (body && template) {
      body.replaceChildren(...(day.tables || []).filter((entry) => entry.visits).map((entry) => {
        const fragment = template.content.cloneNode(true);
        fragment.querySelector('[data-d-code]').textContent = entry.code;
        fragment.querySelector('[data-d-visits]').textContent = String(entry.visits);
        fragment.querySelector('[data-d-stay]').textContent = this.#min(entry.avgStay);
        fragment.querySelector('[data-d-response]').textContent = this.#min(entry.avgResponse);
        fragment.querySelector('[data-d-max]').textContent = this.#min(entry.maxResponse);
        return fragment;
      }));
    }
    const waiterList = dialog.querySelector('[data-d-waiters]');
    const waiterTemplate = dialog.querySelector('template[data-d-waiter-row]');
    const waiters = Array.isArray(day.waiters) ? day.waiters : [];
    if (waiterList && waiterTemplate) {
      waiterList.replaceChildren(...waiters.map((entry) => {
        const fragment = waiterTemplate.content.cloneNode(true);
        const name = WAITERS.find((waiter) => waiter.id === entry.id)?.name || entry.name || entry.id;
        fragment.querySelector('[data-d-waiter-name]').textContent = name;
        fragment.querySelector('[data-d-waiter-average]').textContent = this.#min(entry.avgResponse);
        fragment.querySelector('[data-d-waiter-max]').textContent = this.#min(entry.maxResponse);
        return fragment;
      }));
      dialog.querySelector('[data-d-waiters-empty]')?.toggleAttribute('hidden', waiters.length > 0);
    }
  }

  #downloadCsv() {
    const history = this.#dayReportsLoaded ? loadHistory() : [];
    if (!history.length) return;
    const headers = (this.dataset.csvHeaders || '').split('|');
    const csv = historyCsv(history, headers);
    const blob = new Blob([`\uFEFF${csv}`], { type: 'text/csv;charset=utf-8' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `mesa-dorada-dias-${new Date().toLocaleDateString('sv')}.csv`;
    document.body.append(link);
    link.click();
    link.remove();
    window.setTimeout(() => URL.revokeObjectURL(link.href), 2000);
  }

  /** Plano agrupado por áreas, igual que en la vista del mesero. */
  #renderFloor(tables) {
    renderFloor(this, tables, { label: (status) => this.#label(status), guests: this.dataset.labelGuests || '' });
    renderBubbles(this, tables, (status) => this.#label(status));
  }

  #fillSheet() {
    const table = allTables(this.#layout, this.#state).find((entry) => entry.code === this.#code);
    fillTableSheet(this.querySelector('#admin-table-sheet'), table, {
      label: (status) => this.#label(status),
      rootUrl: this.dataset.rootUrl,
      moneyFormat: this.dataset.moneyFormat,
    });
    this.#renderOfferSelect();
  }

  async #loadOfferCampaigns() {
    const data = await loadOfferData();
    this.#offerCampaigns = data.campaigns.filter((campaign) => campaign.available);
    this.#renderOfferSelect();
  }

  #renderOfferSelect() {
    const sheet = this.querySelector('#admin-table-sheet');
    const select = sheet?.querySelector('[data-offer-select]');
    const button = sheet?.querySelector('[command="--send-offer"]');
    if (!select) return;
    const selected = select.value;
    select.replaceChildren(new Option(this.#offerCampaigns.length ? 'Elige una sugerencia' : 'No hay sugerencias guardadas', ''));
    this.#offerCampaigns.forEach((campaign) => select.add(new Option(campaign.dish_name, campaign.id)));
    select.value = this.#offerCampaigns.some((campaign) => campaign.id === selected) ? selected : '';
    const active = sheet.dataset.status !== 'libre';
    select.disabled = !active || this.#offerCampaigns.length === 0;
    if (button) button.disabled = !active || this.#offerCampaigns.length === 0 || !select.value;
    const status = sheet.querySelector('[data-offer-status]');
    if (status && !this.#offerCampaigns.length) status.textContent = 'El administrador puede guardarlas en Configuración → Sugerencias.';
    else if (status?.textContent.startsWith('El administrador')) status.textContent = '';
  }

  async #sendOffer(source) {
    const sheet = this.querySelector('#admin-table-sheet');
    const campaignId = sheet?.querySelector('[data-offer-select]')?.value || '';
    const campaign = this.#offerCampaigns.find((entry) => entry.id === campaignId);
    if (!campaign || !this.#code) {
      showNotice('Elige una sugerencia guardada para esta mesa.');
      return;
    }
    const button = source instanceof HTMLButtonElement ? source : null;
    if (button) button.disabled = true;
    try {
      await this.#live.send({ t: 'promotion', table: this.#code, campaign_id: campaign.id });
      const status = sheet?.querySelector('[data-offer-status]');
      if (status) status.textContent = `Sugerencia enviada a la mesa ${this.#code}.`;
    } catch (error) {
      this.dataset.online = 'false';
      showNotice(error instanceof Error ? error.message : 'No se pudo enviar la sugerencia.');
    } finally {
      this.#renderOfferSelect();
    }
  }
}

if (!customElements.get('admin-panel')) customElements.define('admin-panel', AdminPanel);

</script>
<script type="offline/source" data-name="live.js">
import { mergeBook, resSettings, refreshBook, refreshResSettings } from '@theme/res-store';
/**
 * Canal en tiempo real entre la carta (cliente), el mesero y el administrador.
 * MySQL/API es el origen de verdad; subscribe() reconstruye el estado desde los eventos guardados.
 * Evento: { t: 'start'|'call'|'order'|'served'|'free'|'reset'|'palette', table, guests, name, reason, items, at }
 * 'served' = el mesero tocó "Atender mesa": el cliente recibe la confirmación "tu mesero va en camino".
 */
const SOUND_KEY = 'mesa-dorada:sound';
const REMIND_EVERY = 25000;
const EVENT_HISTORY_SECONDS = 12 * 3600;
const channels = new Map();
const eventIds = new WeakMap();
const TABLE_SESSION_KEY = 'mesa-dorada:session';

export async function loadOfferData() {
  const response = await fetch('api.php?action=public', {
    credentials: 'same-origin',
    headers: { Accept: 'application/json' },
    cache: 'no-store',
  });
  let result;
  try { result = await response.json(); }
  catch { throw new Error('El servidor devolvió una respuesta inválida al cargar las sugerencias.'); }
  if (!response.ok || !Array.isArray(result.dishes) || !result.settings || typeof result.settings !== 'object') {
    throw new Error(result.error || 'No se pudieron cargar las sugerencias desde la base de datos.');
  }
  const offerResponse = await fetch('api.php?action=setting&key=offer_campaigns', {
    credentials: 'same-origin',
    headers: { Accept: 'application/json' },
    cache: 'no-store',
  });
  let offerResult;
  try { offerResult = await offerResponse.json(); }
  catch { throw new Error('El servidor devolvió una respuesta inválida al cargar las sugerencias guardadas.'); }
  if (!offerResponse.ok) throw new Error(offerResult.error || 'No se pudieron cargar las sugerencias guardadas.');
  let campaigns;
  try { campaigns = JSON.parse(offerResult.value || '[]'); }
  catch { throw new Error('Las sugerencias guardadas no tienen un formato válido.'); }
  if (!Array.isArray(campaigns)) throw new Error('Las sugerencias guardadas no tienen un formato válido.');
  const dishes = result.dishes.filter((dish) => dish && (typeof dish.id === 'number' || typeof dish.id === 'string') && typeof dish.name === 'string');
  const dishNames = new Map(dishes.map((dish) => [String(dish.id), dish.name]));
  return {
    dishes,
    campaigns: campaigns.map((campaign) => {
      if (!campaign || typeof campaign.id !== 'string' || typeof campaign.message !== 'string') {
        throw new Error('Una sugerencia guardada no tiene un formato válido.');
      }
      const dishId = Number(campaign.dish_id);
      if (!Number.isInteger(dishId) || dishId < 1) throw new Error('Una sugerencia guardada apunta a un plato no válido.');
      return {
        id: campaign.id,
        dish_id: dishId,
        message: campaign.message,
        dish_name: dishNames.get(String(dishId)) || 'Plato no disponible',
        available: dishNames.has(String(dishId)),
      };
    }),
  };
}

function sinceEpoch(since) {
  const text = String(since);
  const now = Math.floor(Date.now() / 1000);
  const match = text.match(/^(\d+)([smhd])$/);
  if (match) return now - Number(match[1]) * { s: 1, m: 60, h: 3600, d: 86400 }[match[2]];
  if (/^\d+$/.test(text)) return Number(text);
  if (text === 'all') return 0;
  return now - EVENT_HISTORY_SECONDS;
}

function currentTable() {
  try { return String(JSON.parse(window.sessionStorage.getItem(TABLE_SESSION_KEY) || 'null')?.table || '').trim().toUpperCase(); }
  catch { return ''; }
}

function newEventId() {
  if (window.crypto?.randomUUID) return window.crypto.randomUUID();
  if (!window.crypto?.getRandomValues) return `${Date.now()}-${Math.random().toString(36).slice(2, 20)}`;
  const bytes = new Uint8Array(16);
  window.crypto.getRandomValues(bytes);
  return [...bytes].map((value) => value.toString(16).padStart(2, '0')).join('');
}

function eventIdFor(event) {
  let id = eventIds.get(event);
  if (!id) {
    id = newEventId();
    eventIds.set(event, id);
  }
  return id;
}

async function postEvent(action, body, keepalive) {
  const controller = new AbortController();
  const timeout = window.setTimeout(() => controller.abort(), 20000);
  const timeoutError = () => new Error('El servidor no respondió a tiempo. La acción podría haberse guardado; actualiza el estado de la mesa antes de reintentar.');
  try {
    const response = await fetch(`api.php?action=${encodeURIComponent(action)}`, {
      method: 'POST',
      credentials: 'same-origin',
      keepalive: Boolean(keepalive),
      signal: controller.signal,
      headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
      body: JSON.stringify(body),
    });
    let result;
    try { result = await response.json(); }
    catch {
      if (controller.signal.aborted) {
        throw timeoutError();
      }
      throw new Error('El servidor devolvió una respuesta inválida.');
    }
    if (!response.ok || !result?.ok) {
      const error = new Error(result?.error || 'No se pudo guardar el evento en la base de datos.');
      error.status = response.status;
      throw error;
    }
    return result;
  } catch (error) {
    if (controller.signal.aborted && error.name === 'AbortError') {
      throw timeoutError();
    }
    throw error;
  } finally {
    window.clearTimeout(timeout);
  }
}

export async function publish(topic, event, options = {}) {
  if (!/^[a-zA-Z0-9_-]{1,100}$/.test(String(topic))) throw new Error('Canal de eventos no válido.');
  if (!event || typeof event.t !== 'string') throw new Error('El evento no es válido.');
  const eventId = eventIdFor(event);
  const payload = { ...event, at: new Date().toISOString() };
  let action = 'live_event';
  let body = { topic, event_id: eventId, event: payload };
  if (payload.t === 'order') {
    action = 'order';
    body = { topic, event_id: eventId, table: payload.table, items: payload.items, total: payload.total };
  } else if (payload.t === 'cart') {
    action = 'cart';
    body = { topic, event_id: eventId, table: payload.table, items: payload.items };
  } else if (['free','served','bill'].includes(payload.t)) {
    action = 'table_action';
    body = {
      topic, event_id: eventId, code: payload.table, kind: payload.t,
      guests: payload.guests, name: payload.name, waiter: payload.waiter,
      reserved: payload.reserved, rid: payload.rid,
    };
  }
  const result = await postEvent(action, body, options.keepalive);
  if (Number.isSafeInteger(Number(result.event_id)) && Number(result.event_id) > 0) {
    payload.id = `db-${result.event_id}`;
  }
  if (payload.t === 'start') payload.serviceStarted = result.started !== false;
  return payload;
}

function createChannel(topic, since) {
  const channel = {
    topic,
    after: 0,
    since: sinceEpoch(since),
    listeners: new Set(),
    events: [],
    eventIds: new Set(),
    timer: 0,
    busy: false,
    online: null,
  };
  const setStatus = (online) => {
    if (channel.online === online) return;
    channel.online = online;
    channel.listeners.forEach((listener) => listener.onStatus(online));
  };
  const poll = async () => {
    if (!channel.listeners.size || channel.busy) return;
    channel.busy = true;
    try {
      const params = new URLSearchParams({
        action: 'events',
        topic: channel.topic,
        after: String(channel.after),
        since: String(channel.since),
      });
      const table = currentTable();
      if (table) params.set('table', table);
      const response = await fetch(`api.php?${params}`, {
        credentials: 'same-origin',
        headers: { Accept: 'application/json' },
        cache: 'no-store',
      });
      let result;
      try { result = await response.json(); }
      catch { throw new Error('El servidor devolvió una respuesta inválida al consultar eventos.'); }
      if (!response.ok || !result?.ok || !Array.isArray(result.events)) {
        const error = new Error(result?.error || 'No se pudieron consultar los eventos guardados.');
        error.status = response.status;
        throw error;
      }
      channel.after = Math.max(channel.after, Number(result.latest_id) || 0);
      setStatus(true);
      result.events.forEach((event) => {
        if (!event || typeof event.t !== 'string') return;
        if (!channel.eventIds.has(event.id)) {
          channel.events.push(event);
          channel.eventIds.add(event.id);
          if (channel.events.length > 10000) {
            const removed = channel.events.shift();
            channel.eventIds.delete(removed.id);
          }
        }
        channel.listeners.forEach((listener) => {
          if (Date.parse(event.at) < listener.since * 1000) return;
          if (listener.seen.has(event.id)) return;
          listener.seen.add(event.id);
          listener.onEvent(event, Date.parse(event.at) >= listener.openedAt - 2000);
        });
      });
    } catch (error) {
      const wasOnline = channel.online;
      setStatus(false);
      if (wasOnline !== false) console.error('MENU: no se pudieron consultar los eventos de la base de datos.', error);
    } finally {
      channel.busy = false;
      if (channel.listeners.size) channel.timer = window.setTimeout(poll, 1500);
    }
  };
  channel.poll = poll;
  return channel;
}

/** onEvent(event, isLive). Devuelve una función para cerrar la conexión. */
export function subscribe(topic, onEvent, onStatus = () => {}, since = '12h') {
  let channel = channels.get(topic);
  if (!channel) {
    channel = createChannel(topic, since);
    channels.set(topic, channel);
  } else {
    const requestedSince = sinceEpoch(since);
    if (requestedSince < channel.since) {
      channel.since = requestedSince;
      channel.after = 0;
    }
  }
  const listener = { openedAt: Date.now(), since: sinceEpoch(since), onEvent, onStatus, seen: new Set() };
  channel.listeners.add(listener);
  if (channel.online !== null) onStatus(channel.online);
  channel.events.forEach((event) => {
    if (Date.parse(event.at) < listener.since * 1000) return;
    if (listener.seen.has(event.id)) return;
    listener.seen.add(event.id);
    onEvent(event, Date.parse(event.at) >= listener.openedAt - 2000);
  });
  if (channel.listeners.size === 1) channel.poll();
  return () => {
    channel.listeners.delete(listener);
    if (!channel.listeners.size) {
      window.clearTimeout(channel.timer);
      channels.delete(topic);
    }
  };
}


const sortByTime = (events) => [...events].sort((a, b) => Date.parse(a.at) - Date.parse(b.at));

/** Aplica la lista de eventos en orden y devuelve el estado de cada mesa. */
/**
 * "Reanudar día": un evento { t: 'resume', resetAt } anula el cierre (reset) hecho a esa hora,
 * así las mesas, pedidos y métricas vuelven como estaban. Devuelve los eventos sin esos cierres.
 */
export function withoutResumed(events) {
  const resumed = new Set(events.filter((event) => event.t === 'resume' && event.resetAt).map((event) => event.resetAt));
  return events.filter((event) => event.t !== 'resume' && event.t !== 'newday' && !(event.t === 'reset' && resumed.has(event.at)));
}

export function reduce(allEvents) {
  const events = withoutResumed(allEvents);
  const tables = {};
  // Libro de reservas por id (rid); no se borra al liberar la mesa ni al cerrar el día.
  const book = {};
  let settings = null;
  /** Guarda la hora en que se fue la reserva (al liberar la mesa o al cerrar el día). */
  const markLeft = (table, at) => {
    const entry = book[tables[table]?.rid];
    if (entry && !entry.leftAt) Object.assign(entry, { leftAt: at, updatedAt: at });
  };
  const findPending = (event) => (event.rid && book[event.rid])
    || Object.values(book).filter((entry) => entry.table === event.table && entry.status === 'pendiente')
      .sort((a, b) => Math.abs(Date.parse(a.time) - Date.parse(event.at)) - Math.abs(Date.parse(b.time) - Date.parse(event.at)))[0];
  const fresh = (event) => ({ status: 'ocupada', guests: event.guests || 1, name: event.name || '', openedAt: event.at, calls: [], orders: [], pending: [], cart: null, waiter: event.waiter || '', waiters: event.waiter ? [event.waiter] : [] });
  const ensure = (event) => {
    if (!tables[event.table]) tables[event.table] = fresh(event);
    return tables[event.table];
  };
  sortByTime(events).forEach((event) => {
    if (event.t === 'reset') {
      // Cierre del día: las reservas que seguían en su mesa terminan a la hora del cierre.
      Object.keys(tables).forEach((key) => { markLeft(key, event.at); delete tables[key]; });
      return;
    }
    if (event.t === 'settings') {
      settings = { maxDays: Number(event.resMaxDays) || 0, leadMin: Number(event.leadMin) || 15, graceMin: Number(event.graceMin) || 30, at: event.at };
      return;
    }
    if (!event.table) return;
    switch (event.t) {
      case 'start':
        tables[event.table] = fresh(event);
        tables[event.table].pending.push({ kind: 'start', at: event.at });
        // "Llegó la reserva": la mesa se abre y la reserva queda como tomada.
        if (event.reserved) {
          const entry = findPending(event);
          if (entry) {
            Object.assign(entry, { status: 'llego', arrivedAt: event.at, updatedAt: event.at });
            delete entry.leftAt;
            // La mesa recuerda su reserva para saber cuánto tiempo estuvo al cerrarla.
            tables[event.table].rid = entry.rid;
          }
        }
        break;
      case 'reserve': {
        if (!event.name || !event.time) break;
        const rid = event.rid || (event.table + '-' + event.time);
        const previous = book[rid];
        // Un reenvío nunca pisa un cambio más nuevo (llegó o cancelada).
        if (previous && event.resync && previous.status !== 'pendiente') break;
        book[rid] = {
          rid, table: event.table, name: event.name, phone: event.phone || '', guests: event.guests || 0, time: event.time,
          by: event.by ?? previous?.by ?? event.waiter ?? '', status: 'pendiente', createdAt: event.createdAt || previous?.createdAt || event.at, updatedAt: event.updatedAt || event.at,
        };
        break;
      }
      case 'noshow': {
        const entry = findPending(event);
        if (entry) Object.assign(entry, { status: 'noshow', updatedAt: event.at });
        break;
      }
      case 'unreserve': {
        const entry = findPending(event);
        if (entry) Object.assign(entry, { status: 'cancelada', updatedAt: event.at });
        break;
      }
      case 'call': {
        const table = ensure(event);
        table.status = event.reason === 'cuenta' ? 'cuenta' : 'atencion';
        table.calls.push({ reason: event.reason, at: event.at });
        table.pending.push({ kind: event.reason === 'cuenta' ? 'cuenta' : 'atencion', at: event.at });
        break;
      }
      case 'order': {
        const table = ensure(event);
        if (!['cuenta', 'atencion'].includes(table.status)) table.status = 'pedido';
        // Total aproximado de la mesa (solo personal): suma de los precios de cada pedido.
        table.orders.push({ items: event.items || [], at: event.at, total: Number(event.total) || 0 });
        table.spent = (table.spent || 0) + (Number(event.total) || 0);
        table.cart = null;
        table.pending.push({ kind: 'pedido', at: event.at, items: event.items || [] });
        break;
      }
      case 'served': {
        // "Atender" en una mesa ya liberada no la vuelve a abrir.
        const table = tables[event.table];
        if (!table) break;
        table.status = 'ocupada';
        table.pending = [];
        // Quien atiende una mesa sin mesero queda asignado.
        if (event.waiter && !(table.waiters || []).length) { table.waiters = [event.waiter]; table.waiter = event.waiter; }
        if (event.guests) table.guests = event.guests;
        if (event.name !== undefined) table.name = event.name;
        break;
      }
      case 'assign': {
        // Mesero asignado a la mesa (se asigna él mismo o lo asigna el administrador).
        const table = tables[event.table];
        if (table) {
          // Una mesa grande puede tener varios meseros: "on" suma o quita a uno; sin "on" se reemplaza.
          let list = Array.isArray(table.waiters) ? [...table.waiters] : (table.waiter ? [table.waiter] : []);
          if ('on' in event) {
            list = list.filter((id) => id !== event.waiter);
            if (event.on && event.waiter) list.push(event.waiter);
          } else {
            list = event.waiter ? [event.waiter] : [];
          }
          table.waiters = list;
          table.waiter = list[0] || '';
        }
        break;
      }
      case 'cart': {
        // Precarrito: lo que el cliente está armando en "Mi pedido" sin enviarlo todavía.
        const items = Array.isArray(event.items) ? event.items : [];
        // Solo en mesas abiertas: un precarrito viejo no reabre una mesa liberada.
        const table = tables[event.table];
        if (!table) break;
        table.cart = items.length ? { items, at: event.at } : null;
        break;
      }
      case 'free':
        markLeft(event.table, event.at);
        delete tables[event.table];
        break;
    }
  });
  Object.defineProperty(tables, 'book', { value: book, enumerable: false, configurable: true, writable: true });
  Object.defineProperty(tables, 'settings', { value: settings, enumerable: false, configurable: true, writable: true });
  return tables;
}

/**
 * Métricas del día a partir de los eventos (desde el último "Cerrar el día").
 * Respuesta = desde el primer aviso pendiente hasta que alguien toca "Atender mesa".
 * Estancia = desde que se inicia la mesa hasta que se libera.
 */
export function metrics(events) {
  const sorted = sortByTime(withoutResumed(events));
  const lastReset = sorted.map((event) => event.t).lastIndexOf('reset');
  const day = sorted.slice(lastReset + 1);
  const perTable = {};
  const open = {};
  const pendingSince = {};
  const response = [];
  const stays = [];
  let calls = 0;
  let orders = 0;
  let visits = 0;
  let guests = 0;
  let maxResponse = null;
  // Equipo: mesero de cada visita abierta y sus comensales, para las métricas por mesero.
  const crew = {};
  const visitWaiter = {};
  const visitGuests = {};
  const visitOrdered = {};
  const firstDishes = {};
  const person = (id) => {
    if (!crew[id]) crew[id] = { id, tables: 0, guests: 0, served: 0, responses: [] };
    return crew[id];
  };
  const row = (code) => {
    if (!perTable[code]) perTable[code] = { code, visits: 0, stays: [], responses: [], calls: 0, orders: 0, firsts: {} };
    return perTable[code];
  };
  // Abre una visita: con "Iniciar" o con el primer llamado/pedido de una mesa libre (igual que el plano).
  const openVisit = (event, time) => {
    const entry = row(event.table);
    entry.visits += 1;
    visits += 1;
    guests += event.guests || 0;
    open[event.table] = time;
    visitGuests[event.table] = event.guests || 0;
    visitWaiter[event.table] = event.waiter ? [event.waiter] : [];
    delete visitOrdered[event.table];
  };
  const credit = (code) => {
    (visitWaiter[code] || []).forEach((id) => {
      const entry = person(id);
      entry.tables += 1;
      entry.guests += visitGuests[code] || 0;
    });
    delete visitWaiter[code];
    delete visitGuests[code];
  };
  const closeVisit = (code, time) => {
    if (open[code] === undefined) return;
    const minutes = (time - open[code]) / 60000;
    row(code).stays.push(minutes);
    stays.push(minutes);
    delete open[code];
    credit(code);
  };
  day.forEach((event) => {
    if (!event.table) return;
    const time = Date.parse(event.at);
    switch (event.t) {
      case 'start':
        closeVisit(event.table, time);
        delete pendingSince[event.table];
        openVisit(event, time);
        pendingSince[event.table] = time;
        break;
      case 'call':
      case 'order': {
        if (open[event.table] === undefined) openVisit(event, time);
        const entry = row(event.table);
        if (event.t === 'call') { entry.calls += 1; calls += 1; } else { entry.orders += 1; orders += 1; }
        // Primer plato que pide la mesa en esta visita.
        if (event.t === 'order' && !visitOrdered[event.table]) {
          visitOrdered[event.table] = true;
          const first = (event.items || []).find((item) => item?.title)?.title;
          if (first) {
            entry.firsts[first] = (entry.firsts[first] || 0) + 1;
            firstDishes[first] = (firstDishes[first] || 0) + 1;
          }
        }
        if (pendingSince[event.table] === undefined) pendingSince[event.table] = time;
        break;
      }
      case 'assign':
        if (open[event.table] !== undefined) {
          let list = [...(visitWaiter[event.table] || [])];
          if ('on' in event) {
            list = list.filter((id) => id !== event.waiter);
            if (event.on && event.waiter) list.push(event.waiter);
          } else {
            list = event.waiter ? [event.waiter] : [];
          }
          visitWaiter[event.table] = list;
        }
        break;
      case 'served':
        if (event.waiter && open[event.table] !== undefined && !(visitWaiter[event.table] || []).length) visitWaiter[event.table] = [event.waiter];
        if (event.waiter) person(event.waiter).served += 1;
        if (event.guests && open[event.table] !== undefined) visitGuests[event.table] = event.guests;
        // Respuesta = del primer aviso sin atender hasta que alguien toca "Atender mesa".
        if (pendingSince[event.table] !== undefined && open[event.table] !== undefined) {
          const minutes = (time - pendingSince[event.table]) / 60000;
          row(event.table).responses.push(minutes);
          response.push(minutes);
          if (!maxResponse || minutes > maxResponse.minutes) maxResponse = { minutes, table: event.table };
          if (event.waiter) person(event.waiter).responses.push(minutes);
        }
        delete pendingSince[event.table];
        break;
      case 'free':
        closeVisit(event.table, time);
        delete pendingSince[event.table];
        break;
    }
  });
  // Las mesas que siguen abiertas también cuentan para su mesero.
  Object.keys(visitWaiter).forEach((code) => credit(code));
  const round = (value) => (value === null || value === undefined ? null : Math.round(value));
  const avg = (list) => (list.length ? Math.round(list.reduce((sum, value) => sum + value, 0) / list.length) : null);
  const top = (counts) => Object.entries(counts).sort((a, b) => b[1] - a[1])[0] || null;
  const max = (list) => (list.length ? Math.round(Math.max(...list)) : null);
  return {
    visits, guests, calls, orders,
    served: response.length,
    avgResponse: avg(response),
    maxResponse: maxResponse ? { minutes: round(maxResponse.minutes), table: maxResponse.table } : null,
    avgStay: avg(stays),
    closed: stays.length,
    topFirst: top(firstDishes) ? { title: top(firstDishes)[0], count: top(firstDishes)[1] } : null,
    topCaller: Object.values(perTable).filter((entry) => entry.calls > 0).sort((a, b) => b.calls - a.calls)[0]?.code || null,
    waiters: Object.values(crew).map((entry) => ({
      id: entry.id,
      tables: entry.tables,
      guests: entry.guests,
      served: entry.served,
      avgResponse: avg(entry.responses),
      maxResponse: max(entry.responses),
    })),
    tables: Object.values(perTable).map((entry) => ({
      code: entry.code, visits: entry.visits, calls: entry.calls, orders: entry.orders,
      firstDish: top(entry.firsts)?.[0] || null,
      served: entry.responses.length,
      avgStay: avg(entry.stays), avgResponse: avg(entry.responses), maxResponse: max(entry.responses),
    })),
  };
}

/* ---------- Sonido ---------- */

let audioContext;

export function soundSettings() {
  try {
    const saved = JSON.parse(window.localStorage.getItem(SOUND_KEY) || 'null');
    if (saved) return { volume: Math.min(1, Math.max(0, Number(saved.volume) || 0)), muted: Boolean(saved.muted), remind: saved.remind !== false };
  } catch { /* valores por defecto */ }
  return { volume: 0.8, muted: false, remind: true };
}

export function saveSoundSettings(settings) {
  window.localStorage.setItem(SOUND_KEY, JSON.stringify({ ...soundSettings(), ...settings }));
  window.dispatchEvent(new CustomEvent('staff:sound'));
}

/** Debe llamarse tras un toque del usuario para que el navegador permita el sonido. */
export async function unlockAlarms(askNotifications = true) {
  audioContext = audioContext || new (window.AudioContext || window.webkitAudioContext)();
  await audioContext.resume();
  if (askNotifications && 'Notification' in window && Notification.permission === 'default') {
    Notification.requestPermission().catch(() => {});
  }
  window.dispatchEvent(new CustomEvent('staff:sound'));
  return alarmsReady();
}

export function alarmsReady() {
  return Boolean(audioContext && audioContext.state === 'running');
}

/** Melodía tipo campana: 'call' (tres tonos), 'order' (dos tonos), 'soft' (recordatorio). */
export function chime(kind = 'call') {
  const { volume, muted } = soundSettings();
  if (muted || !volume || !audioContext || audioContext.state !== 'running') return false;
  const notes = {
    call: [[0, 988], [0.22, 1319], [0.44, 988], [0.66, 1319]],
    order: [[0, 784], [0.24, 1175]],
    start: [[0, 659], [0.18, 880], [0.36, 1175]],
    soft: [[0, 880]],
  }[kind] || [[0, 880]];
  const peak = 0.6 * volume * (kind === 'soft' ? 0.55 : 1);
  notes.forEach(([offset, frequency]) => {
    const start = audioContext.currentTime + offset;
    const oscillator = audioContext.createOscillator();
    const overtone = audioContext.createOscillator();
    const gain = audioContext.createGain();
    oscillator.type = 'sine';
    overtone.type = 'triangle';
    oscillator.frequency.value = frequency;
    overtone.frequency.value = frequency * 2;
    gain.gain.setValueAtTime(0.0001, start);
    gain.gain.exponentialRampToValueAtTime(Math.max(0.001, peak), start + 0.015);
    gain.gain.exponentialRampToValueAtTime(0.0001, start + 0.45);
    oscillator.connect(gain);
    overtone.connect(gain);
    gain.connect(audioContext.destination);
    oscillator.start(start);
    overtone.start(start);
    oscillator.stop(start + 0.5);
    overtone.stop(start + 0.5);
  });
  return true;
}

export function ring(title, body, kind = 'call') {
  chime(kind);
  if (!soundSettings().muted) navigator.vibrate?.([300, 120, 300]);
  if ('Notification' in window && Notification.permission === 'granted' && document.hidden) {
    try { new Notification(title, { body, tag: title, renotify: true }); } catch { /* algunos móviles solo permiten avisos desde una app */ }
  }
}

/**
 * Conecta una vista de personal: reconstruye el estado con cada evento,
 * hace sonar la alarma con los avisos nuevos y repite un recordatorio suave
 * mientras haya avisos sin atender.
 * onChange(state, event, isLive, events). alarmText(event) devuelve [título, texto] o null.
 */
export function connectStaff(topic, { onChange, onStatus = () => {}, alarmText = () => null }) {
  const events = [];
  const eventIds = new Set();
  const append = (event) => {
    if (event.id && eventIds.has(event.id)) return false;
    events.push(event);
    if (event.id) eventIds.add(event.id);
    return true;
  };
  const remove = (event) => {
    const index = events.indexOf(event);
    if (index < 0) return false;
    events.splice(index, 1);
    if (event.id) eventIds.delete(event.id);
    return true;
  };
  let pending = 0;
  let state = {};
  const recompute = (event, isLive) => {
      state = reduce(events);
      state.book = mergeBook(state.book);
      state.settings = resSettings();
      onChange(state, event, isLive, events);
  };
  const syncDatabase = () => {
    Promise.all([refreshBook(), refreshResSettings()])
      .then(() => recompute(null, false))
      .catch((error) => console.error('MENU: no se pudieron cargar reservas o reglas desde la base de datos.', error));
  };
  const onSession = (event) => { if (event.detail?.id) syncDatabase(); };
  window.addEventListener('mesa:session', onSession);
  const close = subscribe(topic, (event, isLive) => {
    if (event.t === 'palette') return;
    if (!append(event)) return;
    window.clearTimeout(pending);
    pending = window.setTimeout(() => recompute(event, isLive), 60);
    if (isLive) {
      const text = alarmText(event);
      if (text) ring(text[0], text[1], event.t === 'call' ? 'call' : event.t === 'order' ? 'order' : 'start');
    }
  }, onStatus, '30d');
  const reminder = window.setInterval(() => {
    if (!soundSettings().remind) return;
    const waiting = Object.values(state).filter((table) => table.pending?.length).length;
    if (waiting) chime('soft');
  }, REMIND_EVERY);
  return {
    close: () => { close(); window.clearInterval(reminder); window.removeEventListener('mesa:session', onSession); },
    send: async (event) => {
      if (!['assign', 'served'].includes(event.t)) return publish(topic, event);
      const optimistic = { ...event, id: `local-${eventIdFor(event)}`, at: new Date().toISOString() };
      append(optimistic);
      recompute(optimistic, false);
      try {
        const saved = await publish(topic, event);
        remove(optimistic);
        append(saved);
        recompute(saved, false);
        return saved;
      } catch (error) {
        remove(optimistic);
        recompute(null, false);
        throw error;
      }
    },
  };
}

</script>
<script type="offline/source" data-name="config-store.js">
/**
 * Valores de presentación y caché del navegador; los datos operativos se leen y guardan en MySQL.
 */
const EVENT = 'mesa:config';
let CURRENT_CONFIG = null;

export const DEFAULT_ALLERGENS = [
  { id: 'gluten', name: 'Gluten', icon: '🌾' },
  { id: 'crustaceos', name: 'Crustáceos', icon: '🦐' },
  { id: 'moluscos', name: 'Moluscos', icon: '🐙' },
  { id: 'pescado', name: 'Pescado', icon: '🐟' },
  { id: 'huevo', name: 'Huevo', icon: '🥚' },
  { id: 'lacteos', name: 'Lácteos', icon: '🥛' },
  { id: 'frutos-secos', name: 'Frutos secos', icon: '🌰' },
  { id: 'cacahuate', name: 'Cacahuate', icon: '🥜' },
  { id: 'soya', name: 'Soya', icon: '🫘' },
  { id: 'sesamo', name: 'Sésamo', icon: '⚪' },
  { id: 'apio', name: 'Apio', icon: '🥬' },
  { id: 'mostaza', name: 'Mostaza', icon: '🟡' },
  { id: 'sulfitos', name: 'Sulfitos', icon: '🍷' },
  { id: 'altramuces', name: 'Altramuces', icon: '🌼' },
];

/** Paletas 60-30-10: fondo (60), texto y botones (30), acento (10). */
export const PALETTES = {
  mar: { name: 'Mar de Cortés', surface: '#F6F1E9', ink: '#16343D', accent: '#E2582B' },
  azul: { name: 'Costa azul', surface: '#EFF6F9', ink: '#17384D', accent: '#16809B' },
  citrico: { name: 'Cítrico', surface: '#FFF6E9', ink: '#3D2B1F', accent: '#E26B32' },
  huerta: { name: 'Huerta', surface: '#F0F5EC', ink: '#263D2D', accent: '#748F3C' },
  olivo: { name: 'Olivo', surface: '#F5F3EA', ink: '#2E3A22', accent: '#D9A21B' },
  buganvilia: { name: 'Buganvilia', surface: '#FBF5F4', ink: '#2C1E38', accent: '#D6457A' },
  coral: { name: 'Coral', surface: '#FAF7F1', ink: '#1E2B4A', accent: '#FF6B57' },
  terracota: { name: 'Terracota', surface: '#F7F2EC', ink: '#2B1D16', accent: '#E8692E' },
  manglar: { name: 'Manglar', surface: '#EEF4EF', ink: '#173B30', accent: '#2E725A' },
  pacifico: { name: 'Pacífico profundo', surface: '#EEF3F8', ink: '#173149', accent: '#2D6386' },
  atardecer: { name: 'Atardecer', surface: '#FFF2E9', ink: '#3D251C', accent: '#B84E32' },
  lavanda: { name: 'Lavanda costera', surface: '#F4F0F7', ink: '#33243F', accent: '#75518E' },
  olivasuave: { name: 'Oliva suave', surface: '#F4F3E8', ink: '#333B21', accent: '#697634' },
  granada: { name: 'Granada', surface: '#F8EFF1', ink: '#3B2028', accent: '#A43854' },
};

export function defaultTeam() {
  return [];
}

export function loadConfig() {
  CURRENT_CONFIG ||= {
    palette: { preset: 'theme' },
    brand: { ...DEFAULT_BRAND },
  };
  return {
    team: [],
    allergens: [],
    dishes: {},
    palette: { ...CURRENT_CONFIG.palette },
    brand: { ...DEFAULT_BRAND, ...CURRENT_CONFIG.brand },
  };
}

/** Marca del restaurante y textos editables de bienvenida. */
export const DEFAULT_BRAND = {
  name: '',
  logo: '',
  favicon: '',
  tagline: '',
  welcomeMessage: 'Bienvenidos a la mesa',
  welcomeTitle: 'Mediterráneo frente al Mar de Cortés',
  welcomeDescription: 'Elige mesa y comensales. Al entrar, se inicia el servicio y se abre la carta.',
  pairTitle: 'Acompáñalo con',
  pairDescription: 'Lo que mejor marida con tu selección.',
};

/** Tarjetas QR: qué se muestra, textos y colores (fondo de la tarjeta, color del QR y del texto). */
export const DEFAULT_QR = {
  show: { logo: true, name: true, tagline: false, code: true, zone: true, text: true, details: true },
  rootUrl: '',
  text: 'Escanea para ver la carta y pedir',
  details: '',
  colors: { card: '#FFFFFF', qr: '#16343D', ink: '#16343D' },
};

/**
 * Pone la marca en la página: [data-brand-name] (texto), [data-brand-logo] (img) y [data-brand-row] (se muestra si hay marca).
 * fallback = nombre de la tienda.
 */
export function applyBrand(config = loadConfig(), root = document) {
  const brand = config.brand || DEFAULT_BRAND;
  const favicon = typeof brand.favicon === 'string' && /^imagenes\/brand\/[a-f0-9]{32}\.(?:ico|png)$/i.test(brand.favicon)
    ? brand.favicon
    : 'data:,';
  const brandName = brand.name?.trim() || 'MENU';
  const icon = root.querySelector('link[rel="icon"]');
  if (icon) icon.href = favicon;
  root.querySelectorAll('[data-brand-title]').forEach((node) => { node.dataset.labelTitle = brandName; });
  if (root === document) document.title = `${brandName} · Carta digital`;
  root.querySelectorAll('[data-brand-name]').forEach((node) => {
    if (!node.dataset.brandFallback) node.dataset.brandFallback = node.textContent.trim();
    node.textContent = brand.name || node.dataset.brandFallback;
  });
  root.querySelectorAll('img[data-brand-logo]').forEach((image) => {
    image.hidden = !brand.logo;
    if (brand.logo) image.src = brand.logo;
    else image.removeAttribute('src');
  });
  root.querySelectorAll('[data-brand-row]').forEach((row) => { row.hidden = !brand.logo && !brand.name; });
  root.querySelectorAll('[data-brand-welcome]').forEach((node) => {
    const value = brand[node.dataset.brandWelcome];
    if (typeof value === 'string') node.textContent = value;
  });
  root.querySelectorAll('[data-brand-copy]').forEach((node) => {
    if (!node.dataset.brandCopyFallback) node.dataset.brandCopyFallback = node.textContent.trim();
    const value = brand[node.dataset.brandCopy];
    node.textContent = typeof value === 'string' && value.trim() ? value : node.dataset.brandCopyFallback;
  });
}

export function saveConfig(config) {
  CURRENT_CONFIG = {
    palette: { ...(config.palette || { preset: 'theme' }) },
    brand: { ...DEFAULT_BRAND, ...(config.brand || {}) },
  };
  window.dispatchEvent(new CustomEvent(EVENT));
  return true;
}

/** Avisa cuando cambia la configuración (en esta pestaña o en otra). */
export function onConfig(callback, signal) {
  window.addEventListener(EVENT, callback, { signal });
}

export function waitersOf(config = loadConfig()) {
  return config.team.filter((member) => member.active !== false && member.role !== 'admin');
}

export function memberById(id, config = loadConfig()) {
  return config.team.find((member) => member.id === id) || null;
}

export function slug(text) {
  return String(text || '')
    .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
    .toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'item';
}

/** Aplica la paleta elegida en toda la página (vars de color del tema). */
export function applyPalette(config = loadConfig()) {
  const style = document.documentElement.style;
  const props = [
    '--color-surface', '--color-on-surface', '--color-surface-secondary',
    '--color-on-surface-secondary', '--color-border', '--color-accent',
    '--color-accent-soft', '--color-interactive', '--color-interactive-text',
  ];
  const palette = config.palette || {};
  const colors = palette.preset === 'custom' ? palette : PALETTES[palette.preset];
  if (!colors || !colors.surface || !colors.ink || !colors.accent) {
    props.forEach((prop) => style.removeProperty(prop));
    return;
  }
  style.setProperty('--color-surface', colors.surface);
  style.setProperty('--color-on-surface', colors.ink);
  style.setProperty('--color-surface-secondary', `color-mix(in oklab, ${colors.surface} 90%, ${colors.ink})`);
  style.setProperty('--color-on-surface-secondary', `color-mix(in oklab, ${colors.ink} 70%, ${colors.surface})`);
  style.setProperty('--color-border', `color-mix(in oklab, ${colors.surface} 84%, ${colors.ink})`);
  style.setProperty('--color-accent', colors.accent);
  style.setProperty('--color-accent-soft', `color-mix(in oklab, ${colors.accent} 55%, white)`);
  style.setProperty('--color-interactive', `color-mix(in oklab, ${colors.accent} 78%, black)`);
  style.setProperty('--color-interactive-text', '#ffffff');
}

/** Platos de ejemplo publicados por la portada en <script data-sample-dishes>. */
export function sampleDishes() {
  try {
    const node = document.querySelector('script[data-sample-dishes]');
    return node ? JSON.parse(node.textContent || '[]') : [];
  } catch {
    return [];
  }
}

/** Plato con los cambios locales aplicados. */
export function dishWithChanges(dish, config = loadConfig()) {
  const changes = config.dishes[dish.id] || {};
  return { ...dish, ...changes, changed: Object.keys(changes).length > 0 };
}

</script>
<script type="offline/source" data-name="staff-store.js">
import { dayKey, entryState, bookableDays, newRid, resSettings } from '@theme/res-store';
/** Plano compartido del restaurante; la autoridad es restaurant_tables y settings en MySQL. */
export const DEFAULT_LAYOUT = {
  zones: [
    { letter: 'A', name: 'Terraza', count: 3 },
    { letter: 'B', name: 'Salón', count: 2 },
    { letter: 'C', name: 'Barra', count: 2 },
  ],
};

let CURRENT_LAYOUT = structuredClone(DEFAULT_LAYOUT);

export function loadLayout() {
  return structuredClone(CURRENT_LAYOUT);
}

function normaliseLayout(layout) {
  const zones = Array.isArray(layout?.zones) ? layout.zones.map((zone) => ({
    letter: String(zone.letter || '').trim().toUpperCase(),
    name: String(zone.name || '').trim(),
    count: Number(zone.count),
  })) : [];
  if (!zones.length || zones.some((zone) => !/^[A-Z]{1,2}$/.test(zone.letter) || !Number.isInteger(zone.count) || zone.count < 1 || zone.count > 60)) {
    throw new Error('El plano de mesas recibido no tiene un formato válido.');
  }
  return { zones };
}

export async function refreshLayout() {
  const response = await fetch('api.php?action=tables', { credentials: 'same-origin', cache: 'no-store' });
  let result;
  try { result = await response.json(); }
  catch { throw new Error('El servidor devolvió una respuesta inválida al cargar el plano.'); }
  if (!response.ok) throw new Error(result.error || 'No se pudo cargar el plano de mesas desde la base de datos.');
  CURRENT_LAYOUT = normaliseLayout(result.layout);
  window.dispatchEvent(new CustomEvent('staff:layout'));
  return loadLayout();
}

export async function saveLayout(layout) {
  const payload = normaliseLayout(layout);
  const response = await fetch('api.php?action=save_layout', {
    method: 'POST',
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload),
  });
  let result;
  try { result = await response.json(); }
  catch { throw new Error('El servidor devolvió una respuesta inválida al guardar el plano.'); }
  if (!response.ok) {
    const error = new Error(result.error || 'No se pudo guardar el plano de mesas.');
    error.status = response.status;
    throw error;
  }
  CURRENT_LAYOUT = normaliseLayout(result.layout);
  window.dispatchEvent(new CustomEvent('staff:layout'));
  return loadLayout();
}

/** Todas las mesas del plano (más las que llegaron en vivo fuera del plano) con su estado. */
export function allTables(layout, state) {
  const list = layout.zones.flatMap((zone) => Array.from({ length: Math.max(0, zone.count) }, (_, index) => ({
    code: `${zone.letter}${index + 1}`, zone: zone.letter, zoneName: zone.name,
  })));
  // Reservas de hoy por mesa (las de otros días se ven en el calendario).
  const today = dayKey(new Date());
  const todays = Object.values(state.book || {}).filter((entry) => entry.status === 'pendiente' && dayKey(entry.time) === today);
  const reservations = {};
  todays.sort((a, b) => Date.parse(a.time) - Date.parse(b.time)).forEach((entry) => {
    const current = reservations[entry.table];
    // La más próxima que no esté vencida; si todas vencieron, la primera.
    if (!current || (entryState(current) === 'vencida' && entryState(entry) !== 'vencida')) reservations[entry.table] = entry;
  });
  Object.keys(state).forEach((code) => {
    if (!list.some((table) => table.code === code)) list.push({ code, zone: code.replace(/\d+/g, ''), zoneName: code.replace(/\d+/g, '') });
  });
  return list.map((table) => {
    const live = state[table.code];
    const reservation = reservations[table.code] ? { ...reservations[table.code], state: entryState(reservations[table.code]) } : null;
    return {
      ...table,
      reservation,
      // Color de reserva: solo cuando la mesa está libre.
      res: !live && reservation && reservation.state !== 'proxima' ? reservation.state : '',
      status: live?.status || 'libre',
      guests: live?.guests || 0,
      name: live?.name || '',
      openedAt: live?.openedAt || null,
      calls: live?.calls || [],
      orders: live?.orders || [],
      spent: live?.spent || 0,
      pending: live?.pending || [],
      cart: live?.cart || null,
      waiter: live?.waiter || '',
      waiters: Array.isArray(live?.waiters) ? live.waiters : (live?.waiter ? [live.waiter] : []),
    };
  });
}

/** Reservar, "Llegó la reserva" y "Quitar reserva" desde la ficha de la mesa (mesero y administrador). */
export async function reservationCommand(command, code, sheet, send, waiter = '') {
  if (!sheet || !code) return false;
  if (command === '--reserve') {
    const entry = readReservationForm(sheet, code);
    if (!entry) return false;
    await send({ t: 'reserve', ...entry, waiter });
    clearReservationForm(sheet);
    return true;
  }
  if (command === '--res-arrived') {
    let reservation = null;
    try { reservation = JSON.parse(sheet.dataset.reservation || 'null'); } catch { reservation = null; }
    await send({ t: 'start', table: code, guests: reservation?.guests || 2, name: reservation?.name || '', reserved: true, rid: reservation?.rid, waiter: waiter || undefined });
    return 'close';
  }
  if (command === '--res-cancel') {
    if (!window.confirm(sheet.dataset.resCancelConfirm || '')) return false;
    let reservation = null;
    try { reservation = JSON.parse(sheet.dataset.reservation || 'null'); } catch { reservation = null; }
    await send({ t: 'unreserve', table: code, rid: reservation?.rid });
    return true;
  }
  return false;
}

/** "1 h 20 min" a partir de milisegundos. */
export function durationLabel(ms) {
  const minutes = Math.max(0, Math.round(ms / 60000));
  return minutes >= 60 ? `${Math.floor(minutes / 60)} h ${minutes % 60} min` : `${minutes} min`;
}

/**
 * Al liberar una mesa que vino por reserva devuelve el aviso "La reserva de Ana estuvo 1 h 20 min (llegó 20:05)".
 * template usa {name}, {time} y {arrived}.
 */
export function reservationStayText(state, code, template = '') {
  const rid = state?.[code]?.rid;
  const entry = rid && state.book?.[rid];
  if (!entry?.arrivedAt) return '';
  return template.replace('{name}', entry.name).replace('{time}', durationLabel(Date.now() - Date.parse(entry.arrivedAt))).replace('{arrived}', timeLabel(entry.arrivedAt));
}

/** Aviso flotante abajo de la pantalla (se quita solo a los 6 s). */
export function showNotice(text) {
  if (!text) return;
  let node = document.getElementById('staff-notice');
  if (!node) {
    node = document.createElement('div');
    node.id = 'staff-notice';
    node.setAttribute('popover', 'manual');
    node.setAttribute('role', 'status');
    node.className = 'm-0 mx-auto mb-6 mt-auto max-w-[min(30rem,calc(100%-2rem))] rounded-[18px] bg-[#2E7D4F] px-5 py-3.5 text-center text-base font-bold text-white shadow-xl';
    document.body.append(node);
  }
  node.textContent = text;
  try { node.hidePopover(); node.showPopover(); } catch { /* sin popover */ }
  window.clearTimeout(Number(node.dataset.timer));
  node.dataset.timer = String(window.setTimeout(() => { try { node.hidePopover(); } catch { /* ya cerrado */ } }, 6000));
}

/**
 * Antes de sentar gente en una mesa con reserva cercana pide confirmación ("Reservada a las 20:00 para Ana").
 * Devuelve true si se puede sentar.
 */
export function confirmSeatOnReserved(sheet) {
  if (!sheet || !['reservada', 'reservaya'].includes(sheet.dataset.res)) return true;
  let reservation = null;
  try { reservation = JSON.parse(sheet.dataset.reservation || 'null'); } catch { reservation = null; }
  if (!reservation) return true;
  const text = (sheet.dataset.seatWarning || '').replace('{time}', timeLabel(reservation.time)).replace('{name}', reservation.name);
  return window.confirm(text);
}

export function confirmedReservationEvent(sheet) {
  const reserved = ['reservada', 'reservaya'].includes(sheet?.dataset.res);
  if (!reserved) return { reserved: false, rid: '' };
  let reservation;
  try { reservation = JSON.parse(sheet.dataset.reservation || 'null'); }
  catch { throw new Error('No se pudo leer la reserva de esta mesa. Actualiza la ficha e inténtalo otra vez.'); }
  const rid = typeof reservation?.rid === 'string' ? reservation.rid : '';
  if (!rid) throw new Error('La reserva no tiene identificador. Actualiza la ficha antes de iniciar la mesa.');
  return { reserved: true, rid };
}

/**
 * Lee un formulario de reserva (ficha de mesa o calendario): res_table, res_date, res_time, res_name, res_phone, res_guests.
 * Respeta los días máximos que decide el administrador. Devuelve null y enfoca el campo que falta.
 */
export function readReservationForm(form, code = '') {
  const field = (name) => form.querySelector(`[name="${name}"]`);
  const table = code || String(field('res_table')?.value || '');
  const name = String(field('res_name')?.value || '').trim();
  const phone = String(field('res_phone')?.value || '').trim();
  const day = String(field('res_date')?.value || dayKey(new Date()));
  const timeField = field('res_time');
  if (day === dayKey(new Date()) && timeField?.dataset.edited !== 'true') {
    const now = new Date(Date.now() + resSettings().leadMin * 60000);
    timeField.value = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
  }
  const time = String(timeField?.value || '');
  if (!table) { field('res_table')?.focus(); return null; }
  if (!name) { field('res_name')?.focus(); return null; }
  if (!/^\d{2}:\d{2}$/.test(time)) { field('res_time')?.focus(); return null; }
  const allowed = bookableDays().map((date) => dayKey(date));
  if (!allowed.includes(day)) { field('res_date')?.focus(); return null; }
  const [year, month, date] = day.split('-').map(Number);
  const [hours, minutes] = time.split(':').map(Number);
  const when = new Date(year, month - 1, date, hours, minutes, 0, 0);
  const currentMinute = new Date();
  currentMinute.setSeconds(0, 0);
  if (when.getTime() < currentMinute.getTime()) {
    showNotice('No puedes crear una reserva en el pasado. Elige una hora futura.');
    field('res_time')?.focus();
    return null;
  }
  const earliest = currentMinute.getTime() + resSettings().leadMin * 60000;
  if (when.getTime() < earliest) {
    showNotice(`Debes crear la reserva con al menos ${resSettings().leadMin} minutos de anticipación.`);
    field('res_time')?.focus();
    return null;
  }
  if (when.getTime() > currentMinute.getTime() + resSettings().maxAdvanceMinutes * 60000) {
    showNotice('La fecha supera el límite máximo de anticipación configurado por el administrador.');
    field('res_date')?.focus();
    return null;
  }
  return { rid: newRid(), table, name, phone, guests: Math.max(0, parseInt(field('res_guests')?.value, 10) || 0), time: when.toISOString() };
}

export function clearReservationForm(form) {
  ['res_name', 'res_phone', 'res_guests', 'res_time'].forEach((name) => {
    const input = form.querySelector(`[name="${name}"]`);
    if (input) {
      input.value = '';
      if (name === 'res_time') input.dataset.edited = 'false';
    }
  });
}

/** Llena un <select name="res_date"> con los días que se pueden reservar (Hoy, Mañana, …). */
export function fillDaySelect(select, labels = {}) {
  if (!select) return;
  const current = select.value;
  const days = bookableDays();
  const signature = days.map((date) => dayKey(date)).join(',');
  if (select.dataset.signature === signature) return;
  select.dataset.signature = signature;
  select.replaceChildren(...days.map((date, index) => {
    const option = document.createElement('option');
    option.value = dayKey(date);
    const pretty = date.toLocaleDateString([], { weekday: 'short', day: 'numeric', month: 'short' });
    option.textContent = index === 0 ? `${labels.today || ''} · ${pretty}` : index === 1 ? `${labels.tomorrow || ''} · ${pretty}` : pretty;
    return option;
  }));
  if (days.some((date) => dayKey(date) === current)) select.value = current;
}

export function minutesSince(iso) {
  return iso ? Math.max(0, Math.floor((Date.now() - Date.parse(iso)) / 60000)) : 0;
}

export function tableLink(root, code) {
  let url;
  try {
    url = new URL(String(root || '').trim() || window.location.href, window.location.href);
  } catch {
    return '';
  }
  if (!['http:', 'https:'].includes(url.protocol)) return '';
  url.hash = '';
  url.search = '';
  url.searchParams.set('mesa', code);
  return url.toString();
}

export function timeLabel(iso) {
  return new Date(iso).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
}

const ALERT_ORDER = { atencion: 0, cuenta: 1, pedido: 2, ocupada: 3 };
const KIND_ICON = { atencion: '🔔', cuenta: '🧾', pedido: '🍽️', start: '🍽️' };

/** Mesas con avisos sin atender, la que más lleva esperando primero. */
export function pendingTables(tables) {
  return tables
    .filter((table) => table.pending.length)
    .sort((a, b) => Date.parse(a.pending[0].at) - Date.parse(b.pending[0].at) || ALERT_ORDER[a.status] - ALERT_ORDER[b.status]);
}

/**
 * Pinta la lista acumulada de avisos dentro de root (data-alerts + template[data-alert-template]).
 * label(status) traduce el estado; dataset trae los textos data-alarm-* y data-label-waiting.
 */
export function renderAlerts(root, tables, label, dataset) {
  const alerts = pendingTables(tables);
  const list = root.querySelector('[data-alerts]');
  const template = root.querySelector('template[data-alert-template]');
  root.dataset.hasAlerts = String(alerts.length > 0);
  if (!list || !template) return alerts;
  const kindText = { atencion: dataset.alarmWaiter, cuenta: dataset.alarmBill, pedido: dataset.alarmOrder, start: dataset.alarmStart };
  list.replaceChildren(...alerts.map((table) => {
    const fragment = template.content.cloneNode(true);
    const card = fragment.querySelector('[data-a-card]');
    card.dataset.status = table.status;
    const action = fragment.querySelector('button[command="--served"]');
    if (action) action.textContent = table.status === 'cuenta' ? '✓ Cuenta entregada' : '✓ Atender mesa';
    fragment.querySelector('[data-a-code]').textContent = table.code;
    fragment.querySelector('[data-a-status]').textContent = label(table.status);
    fragment.querySelector('[data-a-time]').textContent = (dataset.labelWaiting || '{m} min').replace('{m}', String(minutesSince(table.pending[0].at)));
    const count = fragment.querySelector('[data-a-count]');
    count.textContent = String(table.pending.length);
    count.hidden = table.pending.length < 2;
    const items = fragment.querySelector('[data-a-items]');
    items.replaceChildren(...table.pending.slice().reverse().map((entry) => {
      const line = document.createElement('li');
      line.className = 'flex gap-2';
      const time = document.createElement('span');
      time.className = 'shrink-0 tabular-nums';
      time.textContent = timeLabel(entry.at);
      const text = document.createElement('span');
      text.textContent = `${KIND_ICON[entry.kind]} ${entry.kind === 'pedido' && entry.items?.length ? entry.items.join(' · ') : kindText[entry.kind] || ''}`;
      line.append(time, text);
      return line;
    }));
    fragment.querySelectorAll('button[command]').forEach((button) => { button.dataset.code = table.code; });
    return fragment;
  }));
  return alerts;
}

/** Formatea centavos con el formato de dinero de la tienda (p. ej. "${{amount}}"). */
export function formatMoney(cents, template = '{{amount}}') {
  const match = template.match(/\{\{\s*(\w+)\s*\}\}/);
  const kind = match ? match[1] : 'amount';
  const fixed = (decimals, thousands, decimal) => {
    const [whole, fraction] = (cents / 100).toFixed(decimals).split('.');
    const grouped = whole.replace(/\B(?=(\d{3})+(?!\d))/g, thousands);
    return fraction ? grouped + decimal + fraction : grouped;
  };
  const formats = {
    amount: () => fixed(2, ',', '.'),
    amount_no_decimals: () => fixed(0, ',', '.'),
    amount_with_comma_separator: () => fixed(2, '.', ','),
    amount_no_decimals_with_comma_separator: () => fixed(0, '.', ','),
    amount_with_apostrophe_separator: () => fixed(2, "'", '.'),
    amount_with_space_separator: () => fixed(2, ' ', ','),
  };
  return template.replace(/\{\{\s*\w+\s*\}\}/, (formats[kind] || formats.amount)());
}

const STATUS_ORDER = { atencion: 0, cuenta: 1, pedido: 2, ocupada: 3, libre: 4 };

/**
 * Plano agrupado por áreas: una sección compacta por zona (template[data-area-template])
 * con sus mesas (template[data-tile-template]) dentro de [data-grid].
 * options: { label(status), guests: texto "pers.", zone: 'all' | letra, cartLabel }
 */
export function renderFloor(root, tables, { label, guests = '', zone = 'all' } = {}) {
  const moneyFormat = root.closest('[data-money-format]')?.dataset.moneyFormat || '{{amount}}';
  const grid = root.querySelector('[data-grid]');
  const areaTemplate = root.querySelector('template[data-area-template]');
  const tileTemplate = root.querySelector('template[data-tile-template]');
  if (!grid || !areaTemplate || !tileTemplate) return;
  const areas = [];
  tables.forEach((table) => {
    let area = areas.find((entry) => entry.letter === table.zone);
    if (!area) {
      area = { letter: table.zone, name: table.zoneName, tables: [] };
      areas.push(area);
    }
    area.tables.push(table);
  });
  grid.replaceChildren(...areas.filter((area) => zone === 'all' || area.letter === zone).map((area) => {
    const fragment = areaTemplate.content.cloneNode(true);
    const busy = area.tables.filter((table) => table.status !== 'libre').length;
    fragment.querySelector('[data-area-name]').textContent = area.name || area.letter;
    fragment.querySelector('[data-area-letter]').textContent = area.letter;
    fragment.querySelector('[data-area-count]').textContent = `${busy}/${area.tables.length}`;
    const list = fragment.querySelector('[data-area-tiles]');
    const sorted = [...area.tables].sort((a, b) => a.code.localeCompare(b.code, undefined, { numeric: true }));
    list.replaceChildren(...sorted.map((table) => {
      const tile = tileTemplate.content.cloneNode(true);
      const button = tile.querySelector('button');
      const minutes = minutesSince(table.openedAt);
      const longStayMin = resSettings().longStayMin || 90;
      const cartCount = (table.cart?.items || []).reduce((sum, item) => sum + (item.qty || 1), 0);
      button.dataset.code = table.code;
      button.dataset.status = table.status;
      button.dataset.long = String(table.status !== 'libre' && minutes >= longStayMin);
      if (table.res) button.dataset.res = table.res;
      tile.querySelector('[data-t-code]').textContent = table.code;
      paintWaiterBadge(tile.querySelector('[data-t-waiter]'), table.waiters[0], table.waiters.length - 1);
      const unassigned = tile.querySelector('[data-t-unassigned]');
      if (unassigned) unassigned.hidden = table.status === 'libre' || table.waiters.length > 0;
      tile.querySelector('[data-t-status]').textContent = label ? label(table.res || table.status) : (table.res || table.status);
      const free = table.status === 'libre';
      // Reserva en una mesa ocupada: aviso pequeño con la hora.
      const resTag = tile.querySelector('[data-t-res]');
      if (resTag) {
        resTag.hidden = !table.reservation || (free && Boolean(table.res));
        if (table.reservation) resTag.textContent = `📅 ${timeLabel(table.reservation.time)}`;
      }
      const meta = tile.querySelector('[data-t-meta]');
      if (meta) meta.textContent = free ? '' : `${table.guests} ${guests} · ${minutes}′`;
      const time = tile.querySelector('[data-t-time]');
      if (time) time.textContent = free ? (table.res ? timeLabel(table.reservation.time) : '') : `${minutes}′`;
      // Cuánto lleva la mesa (aprox.): solo personal.
      const spent = tile.querySelector('[data-t-spent]');
      if (spent) {
        spent.hidden = free || !table.spent;
        spent.textContent = table.spent ? formatMoney(table.spent, moneyFormat) : '';
      }
      const people = tile.querySelector('[data-t-guests]');
      if (people) people.textContent = free ? (table.res ? table.reservation.name : '') : `${table.guests} ${guests}`;
      const cart = tile.querySelector('[data-t-cart]');
      if (cart) {
        cart.hidden = cartCount === 0;
        cart.querySelector('[data-t-cart-count]').textContent = String(cartCount);
      }
      return tile;
    }));
    return fragment;
  }));
  return STATUS_ORDER;
}

function cartLine(item) {
  let text = `${item.qty || 1} × ${item.title}`;
  if (item.option) text += ` (${item.option})`;
  return text;
}

/**
 * Llena la ficha de mesa compartida (snippet staff-table-sheet): datos, precarrito en vivo
 * (lo que el cliente está armando sin enviar) e historial de pedidos enviados.
 */
export function fillTableSheet(sheet, table, { label, rootUrl, moneyFormat } = {}) {
  if (!sheet || !table) return;
  sheet.dataset.status = table.status;
  sheet.dataset.res = table.reservation ? table.reservation.state : '';
  sheet.dataset.hasRes = String(Boolean(table.reservation));
  sheet.dataset.seatAlert = String(table.status === 'libre' && ['reservada', 'reservaya'].includes(table.reservation?.state));
  sheet.dataset.reservation = table.reservation ? JSON.stringify(table.reservation) : '';
  if (table.reservation) {
    sheet.querySelector('[data-s-res-name]').textContent = table.reservation.name;
    sheet.querySelector('[data-s-res-time]').textContent = timeLabel(table.reservation.time);
    sheet.querySelector('[data-s-res-guests]').textContent = table.reservation.guests ? String(table.reservation.guests) : '—';
    sheet.querySelector('[data-s-res-state]').textContent = label ? label(table.reservation.state) : table.reservation.state;
  }
  if (table.reservation) {
    const phone = sheet.querySelector('[data-s-res-phone]');
    if (phone) {
      phone.hidden = !table.reservation.phone;
      phone.textContent = table.reservation.phone || '';
      phone.href = table.reservation.phone ? `tel:${table.reservation.phone.replace(/[^\d+]/g, '')}` : '#';
    }
  }
  const resDate = sheet.querySelector('[name="res_date"]');
  fillDaySelect(resDate, { today: sheet.dataset.labelToday, tomorrow: sheet.dataset.labelTomorrow });
  // "Reservar esta mesa" siempre empieza cerrado al abrir la ficha.
  if (!sheet.open) sheet.querySelectorAll('[data-res-details]').forEach((details) => { details.open = false; });
  const resTime = sheet.querySelector('[name="res_time"]');
  if (resDate && resTime && resDate.dataset.timePrefillBound !== 'true') {
    resDate.dataset.timePrefillBound = 'true';
    resDate.addEventListener('change', () => {
      if (resDate.value !== dayKey(new Date()) || resTime.dataset.edited === 'true') return;
      const now = new Date(Date.now() + resSettings().leadMin * 60000);
      resTime.value = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
    });
    resTime.addEventListener('input', () => { resTime.dataset.edited = 'true'; });
  }
  if (resTime && !resTime.value) {
    const now = new Date(Date.now() + resSettings().leadMin * 60000);
    resTime.dataset.edited = 'false';
    resTime.value = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
  }
  sheet.querySelector('[data-s-code]').textContent = table.code;
  sheet.querySelector('[data-s-zone]').textContent = table.zoneName;
  sheet.querySelector('[data-s-status]').textContent = label ? label(table.status) : table.status;
  const servedButton = sheet.querySelector('button[command="--served"]');
  if (servedButton) servedButton.textContent = table.status === 'cuenta' ? '✓ Cuenta entregada' : '✓ Atender mesa';
  sheet.querySelector('[data-s-minutes]').textContent = String(minutesSince(table.openedAt));
  sheet.querySelector('[data-s-since]').textContent = table.openedAt ? timeLabel(table.openedAt) : '';
  const guestsInput = sheet.querySelector('[name="guests"]');
  const nameInput = sheet.querySelector('[name="name"]');
  if (guestsInput && document.activeElement !== guestsInput) guestsInput.value = String(table.guests || 2);
  if (nameInput && document.activeElement !== nameInput) nameInput.value = table.name;
  const link = sheet.querySelector('[data-s-link]');
  if (link) link.href = tableLink(rootUrl, table.code);
  // Meseros de la mesa: se tocan para sumar o quitar (una mesa grande puede tener varios).
  const chips = sheet.querySelector('[data-s-waiters]');
  if (chips) {
    chips.replaceChildren(...WAITERS.map((waiter) => {
      const on = table.waiters.includes(waiter.id);
      const chip = document.createElement('button');
      chip.type = 'button';
      chip.setAttribute('commandfor', chips.dataset.owner || '');
      chip.setAttribute('command', '--toggle-waiter');
      chip.dataset.waiter = waiter.id;
      chip.setAttribute('aria-pressed', String(on));
      chip.className = 'inline-flex h-9 items-center gap-1.5 rounded-full bg-on-surface/[0.05] ps-1 pe-3 text-sm font-semibold text-on-surface ring-1 ring-transparent aria-pressed:bg-white aria-pressed:ring-2 aria-pressed:ring-[#2E7D4F]';
      const dot = document.createElement('span');
      dot.className = 'inline-flex size-7 items-center justify-center rounded-full text-[0.6875rem] font-bold text-white';
      dot.style.backgroundColor = waiter.color;
      dot.textContent = on ? '✓' : initials(waiter.name);
      chip.append(dot, waiter.name);
      return chip;
    }));
  }
  sheet.dataset.assigned = String(table.waiters.length > 0);

  // Precarrito
  const items = table.cart?.items || [];
  const cartList = sheet.querySelector('[data-s-cart]');
  cartList.replaceChildren(...items.map((item) => {
    const row = document.createElement('li');
    row.className = 'flex items-start justify-between gap-3 py-2';
    const text = document.createElement('span');
    text.className = 'flex min-w-0 flex-col';
    const name = document.createElement('span');
    name.className = 'text-base font-semibold leading-snug';
    name.textContent = cartLine(item);
    text.append(name);
    if (item.aderezos?.length) {
      const extras = document.createElement('span');
      extras.className = 'text-sm text-on-surface/75';
      extras.textContent = `+ ${item.aderezos.join(', ')}`;
      text.append(extras);
    }
    const price = document.createElement('span');
    price.className = 'shrink-0 text-base font-medium tabular-nums';
    price.textContent = item.price ? formatMoney(item.price * (item.qty || 1), moneyFormat) : '';
    row.append(text, price);
    return row;
  }));
  const total = items.reduce((sum, item) => sum + (item.price || 0) * (item.qty || 1), 0);
  const count = items.reduce((sum, item) => sum + (item.qty || 1), 0);
  sheet.querySelector('[data-s-cart-total]').textContent = formatMoney(total, moneyFormat);
  sheet.querySelector('[data-s-cart-count]').textContent = String(count);
  sheet.querySelector('[data-s-cart-at]').textContent = table.cart?.at ? timeLabel(table.cart.at) : '';
  sheet.querySelector('[data-s-cart-box]').dataset.empty = String(items.length === 0);

  // Pedidos enviados
  const orders = sheet.querySelector('[data-s-orders]');
  orders.replaceChildren(...table.orders.slice().reverse().map((order, index) => {
    const item = document.createElement('li');
    item.className = 'rounded-[14px] bg-white p-3 ring-1 ring-on-surface/10';
    const time = document.createElement('p');
    time.className = 'text-sm font-semibold text-on-surface/70';
    time.className = 'flex items-center justify-between gap-2 text-sm font-semibold text-on-surface/70';
    time.textContent = `#${table.orders.length - index} · ${timeLabel(order.at)}`;
    if (order.total) {
      const subtotal = document.createElement('span');
      subtotal.className = 'shrink-0 font-bold tabular-nums text-on-surface';
      subtotal.textContent = formatMoney(order.total, moneyFormat);
      time.append(subtotal);
    }
    const lines = document.createElement('ul');
    lines.className = 'mt-1 text-base';
    order.items.forEach((line) => {
      const entry = document.createElement('li');
      entry.textContent = line;
      lines.append(entry);
    });
    item.append(time, lines);
    return item;
  }));
  sheet.querySelector('[data-s-orders-empty]').hidden = table.orders.length > 0;
  // Total aproximado de la mesa (solo personal).
  const spentBox = sheet.querySelector('[data-s-spent-box]');
  if (spentBox) {
    spentBox.hidden = table.status === 'libre' || !table.spent;
    sheet.querySelector('[data-s-spent]').textContent = formatMoney(table.spent || 0, moneyFormat);
    const perGuest = sheet.querySelector('[data-s-spent-guest]');
    if (perGuest) perGuest.textContent = table.guests > 1 && table.spent ? formatMoney(Math.round(table.spent / table.guests), moneyFormat) : '';
    perGuest?.closest('[data-s-spent-guest-row]')?.toggleAttribute('hidden', !(table.guests > 1 && table.spent));
  }
}

/**
 * Notificación flotante cuando una mesa pide algo (llamado, cuenta o pedido).
 * Usa template[data-toast-template] dentro de [data-toasts]; se va sola a los 9 s.
 */
export function showToast(root, { code, kind, title, body }) {
  const box = root.querySelector('[data-toasts]');
  const template = root.querySelector('template[data-toast-template]');
  if (!box || !template) return;
  // Si la misma mesa ya tiene una notificación, se reemplaza para no amontonarlas.
  box.querySelector(`[data-toast][data-code="${CSS.escape(code)}"]`)?.remove();
  const fragment = template.content.cloneNode(true);
  const node = fragment.querySelector('[data-toast]');
  node.dataset.kind = kind;
  node.dataset.code = code;
  fragment.querySelector('[data-toast-code]').textContent = code;
  fragment.querySelector('[data-toast-title]').textContent = title || '';
  fragment.querySelector('[data-toast-body]').textContent = body || '';
  fragment.querySelectorAll('[data-code]').forEach((button) => { button.dataset.code = code; });
  const action = fragment.querySelector('button[command="--served"]');
  if (action && kind === 'asignada') {
    action.setAttribute('command', '--open');
    action.textContent = 'Ver mesa';
  } else if (action && kind === 'cuenta') {
    action.textContent = '✓ Cuenta entregada';
  }
  const remove = () => {
    if (!node.isConnected) return;
    const animation = node.animate?.([{ opacity: 1, transform: 'none' }, { opacity: 0, transform: 'translateY(-8px)' }], { duration: 200 });
    if (animation) animation.onfinish = () => node.remove();
    else node.remove();
  };
  // Se queda hasta que alguien atienda la mesa (botón Atender o desde cualquier equipo).
  node.addEventListener('click', (event) => {
    if (event.target instanceof Element && event.target.closest('[command="--served"]')) remove();
    if (kind === 'asignada' && event.target instanceof Element && event.target.closest('[command="--open"]')) remove();
  });
  box.prepend(fragment);
  [...box.querySelectorAll('[data-toast]')].slice(4).forEach((extra) => extra.remove());
  node.animate?.([{ opacity: 0, transform: 'translateY(-12px) scale(0.98)' }, { opacity: 1, transform: 'none' }], { duration: 260, easing: 'ease-out' });
}

/** Quita las notificaciones de mesas que ya fueron atendidas (en este u otro equipo). */
export function syncToasts(root, tables) {
  const pending = new Set(tables.filter((table) => table.pending?.length || ['atencion', 'cuenta', 'pedido'].includes(table.status)).map((table) => table.code));
  root.querySelectorAll('[data-toasts] [data-toast]').forEach((node) => {
    if (!pending.has(node.dataset.code)) node.remove();
  });
}

/** Tipo de aviso para colorear la notificación. */
export function alertKind(event) {
  if (event.t === 'order') return 'pedido';
  if (event.t === 'call') return event.reason === 'cuenta' ? 'cuenta' : 'atencion';
  if (event.t === 'start') return 'start';
  return '';
}

/** Modo "solo mesas" (botón del ojito): se recuerda en este equipo. */
export function applyFocus(root, toggle = false) {
  const key = `mesa-dorada:focus:${root.id}`;
  let on = window.localStorage.getItem(key) === '1';
  if (toggle) {
    on = !on;
    window.localStorage.setItem(key, on ? '1' : '0');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
  if (on) root.dataset.focus = 'tables';
  else delete root.dataset.focus;
  root.querySelectorAll('[command="--focus"]').forEach((button) => button.setAttribute('aria-pressed', String(on)));
}

/* ---------- Personal activo de la base de datos ---------- */
const ME_KEY = 'mesa-dorada:me';

export const WAITERS = [];
let STAFF_PROFILES = [];

export async function refreshStaffProfiles() {
  const response = await fetch('api.php?action=staff_profiles', { credentials: 'same-origin', cache: 'no-store' });
  let result;
  try { result = await response.json(); }
  catch { throw new Error('El servidor devolvió una respuesta inválida al cargar el personal.'); }
  if (!response.ok || !Array.isArray(result.profiles)) {
    throw new Error(result.error || 'No se pudo cargar el personal desde la base de datos.');
  }
  STAFF_PROFILES = result.profiles.map((profile) => ({
    id: String(profile.id),
    name: String(profile.name || ''),
    color: profile.color || '#16343D',
    role: profile.role,
  }));
  WAITERS.splice(0, WAITERS.length, ...STAFF_PROFILES);
  window.dispatchEvent(new CustomEvent('staff:layout'));
  return WAITERS;
}

if (typeof window !== 'undefined') {
  window.addEventListener('mesa:session', (event) => {
    if (!event.detail?.id) return;
    Promise.all([refreshLayout(), refreshStaffProfiles()]).catch((error) => {
      console.error('MENU: no se pudo cargar el plano o el personal desde la base de datos.', error);
    });
  });
}

export function waiterById(id) {
  if (!id) return null;
  return STAFF_PROFILES.find((entry) => entry.id === String(id)) || null;
}

export function initials(name) {
  return String(name || '').trim().slice(0, 2).toUpperCase();
}

/** Perfil del mesero que usa este equipo. */
export function currentWaiter() {
  return waiterById(window.localStorage.getItem(ME_KEY) || '');
}

export function setCurrentWaiter(id) {
  if (id) window.localStorage.setItem(ME_KEY, id);
  else window.localStorage.removeItem(ME_KEY);
}

/** Llena un <select> con los meseros (y "Sin asignar" si se indica). */
export function fillWaiterSelect(select, selected = '', emptyLabel = '') {
  if (!select) return;
  const options = [];
  if (emptyLabel) options.push(new Option(emptyLabel, ''));
  WAITERS.forEach((waiter) => options.push(new Option(waiter.name, waiter.id)));
  select.replaceChildren(...options);
  select.value = selected || '';
}

/** Insignia redonda con las iniciales y el color del mesero. */
export function paintWaiterBadge(node, id, more = 0) {
  if (!node) return;
  const waiter = waiterById(id);
  node.hidden = !waiter;
  if (!waiter) return;
  node.textContent = more > 0 ? `${initials(waiter.name).slice(0, 1)}+${more}` : initials(waiter.name);
  node.title = waiter.name;
  node.style.backgroundColor = waiter.color;
}

/** Globos de mesas (libres en verde, ocupadas de color); al tocarlos se abre la mesa. */
export function renderBubbles(root, tables, label) {
  syncToasts(root, tables);
  const list = root.querySelector('[data-bubbles]');
  const template = root.querySelector('template[data-bubble-template]');
  if (!list || !template) return;
  const free = tables.filter((table) => table.status === 'libre').length;
  root.querySelectorAll('[data-bubbles-free]').forEach((node) => { node.textContent = String(free); });
  root.querySelectorAll('[data-bubbles-busy]').forEach((node) => { node.textContent = String(tables.length - free); });
  list.replaceChildren(...tables.map((table) => {
    const fragment = template.content.cloneNode(true);
    const button = fragment.querySelector('button');
    button.dataset.code = table.code;
    button.dataset.status = table.status;
    if (table.res) button.dataset.res = table.res;
    const status = label ? label(table.res || table.status) : (table.res || table.status);
    const waiter = waiterById(table.waiter);
    button.setAttribute('aria-label', [table.code, status, waiter?.name].filter(Boolean).join(' · '));
    fragment.querySelector('[data-b-code]').textContent = table.code;
    fragment.querySelector('[data-b-time]').textContent = table.status === 'libre' ? (table.res ? timeLabel(table.reservation.time) : '') : minutesSince(table.openedAt) + '′';
    fragment.querySelector('[data-b-alert]').hidden = !['atencion', 'cuenta', 'pedido'].includes(table.status);
    const badge = fragment.querySelector('[data-b-waiter]');
    paintWaiterBadge(badge, table.status === 'libre' ? '' : table.waiter);
    if (badge && waiter) badge.textContent = initials(waiter.name).slice(0, 1) + (table.waiters.length > 1 ? `+${table.waiters.length - 1}` : '');
    return fragment;
  }));
}

/** Franja de mesas: flechas (escritorio) y rueda del ratón para deslizar de lado. */
export function wireStrip(root, signal) {
  root.addEventListener('command', (event) => {
    if (event.command !== '--strip') return;
    const strip = root.querySelector('[data-strip]');
    const dir = Number(event.source?.dataset.dir) || 1;
    strip?.scrollBy({ left: dir * Math.max(160, strip.clientWidth * 0.7), behavior: 'smooth' });
  }, { signal });
  root.addEventListener('wheel', (event) => {
    const strip = event.target instanceof Element ? event.target.closest('[data-strip]') : null;
    if (!strip || strip.scrollWidth <= strip.clientWidth || Math.abs(event.deltaX) > Math.abs(event.deltaY)) return;
    event.preventDefault();
    strip.scrollLeft += event.deltaY;
  }, { signal, passive: false });
}

</script>
<script type="offline/source" data-name="res-store.js">
/**
 * Reservas y reglas compartidas en MySQL; localStorage solo conserva una caché de lectura.
 * Entrada: { rid, table, name, phone, guests, time (ISO), by, status, createdAt, updatedAt }
 */
const BOOK_KEY = 'mesa-dorada:book';
const KEEP_DAYS = 30;
const DEFAULT_RES_SETTINGS = { maxDays: 2, maxAdvanceMinutes: 2880, leadMin: 15, graceMin: 30, longStayMin: 90 };
let CURRENT_RES_SETTINGS = { ...DEFAULT_RES_SETTINGS };
let CURRENT_BOOK = null;
let BOOK_REFRESH = null;
let SETTINGS_REFRESH = null;

export function loadBook() {
  return CURRENT_BOOK ? { ...CURRENT_BOOK } : {};
}

function saveBook(book) {
  CURRENT_BOOK = book;
  try { window.localStorage.setItem(BOOK_KEY, JSON.stringify(book)); } catch { /* sin espacio */ }
  window.dispatchEvent(new CustomEvent('mesa:book'));
}

/** Lee el libro completo desde MySQL y solo conserva localmente una caché de lectura. */
export function refreshBook() {
  if (BOOK_REFRESH) return BOOK_REFRESH;
  BOOK_REFRESH = (async () => {
    const response = await fetch('api.php?action=reservations', {
      credentials: 'same-origin',
      headers: { Accept: 'application/json' },
      cache: 'no-store',
    });
    let result;
    try { result = await response.json(); }
    catch { throw new Error('El servidor devolvió una respuesta inválida al cargar las reservas.'); }
    if (!response.ok || !Array.isArray(result.reservations)) {
      throw new Error(result.error || 'No se pudieron cargar las reservas desde la base de datos.');
    }
    const book = {};
    result.reservations.forEach((entry) => {
      if (!entry?.rid || !entry.table || !entry.time || !entry.updatedAt) {
        throw new Error('La base de datos devolvió una reserva incompleta. Actualiza la información antes de continuar.');
      }
      book[entry.rid] = entry;
    });
    saveBook(book);
    return book;
  })().finally(() => { BOOK_REFRESH = null; });
  return BOOK_REFRESH;
}

function normalizeSettings(settings) {
  if (!settings || typeof settings !== 'object') return null;
  const hasExactLimit = Object.prototype.hasOwnProperty.call(settings, 'maxAdvanceMinutes');
  const maxAdvanceMinutes = hasExactLimit
    ? Number(settings.maxAdvanceMinutes)
    : Math.max(60, Number(settings.maxDays) * 1440);
  const leadMin = Number(settings.leadMin);
  const graceMin = Number(settings.graceMin);
  const longStayMin = Object.prototype.hasOwnProperty.call(settings, 'longStayMin')
    ? Number(settings.longStayMin)
    : 90;
  if (!Number.isInteger(maxAdvanceMinutes) || maxAdvanceMinutes < 60 || maxAdvanceMinutes > 43200 || maxAdvanceMinutes % 60 !== 0
    || !Number.isInteger(leadMin) || leadMin < 5 || leadMin > 120 || leadMin % 5 !== 0
    || !Number.isInteger(graceMin) || graceMin < 5 || graceMin > 120 || graceMin % 5 !== 0
    || !Number.isInteger(longStayMin) || longStayMin < 5 || longStayMin > 720 || longStayMin % 5 !== 0) return null;
  return {
    maxDays: Math.ceil(maxAdvanceMinutes / 1440),
    maxAdvanceMinutes,
    leadMin,
    graceMin,
    longStayMin,
  };
}

/** Reglas de reserva compartidas y persistidas en settings de MySQL. */
export function resSettings() {
  return { ...CURRENT_RES_SETTINGS };
}

function applyLongStayLabels() {
  document.querySelectorAll('[data-long-stay-label]').forEach((node) => {
    node.textContent = String(CURRENT_RES_SETTINGS.longStayMin);
  });
}

export function refreshResSettings() {
  if (SETTINGS_REFRESH) return SETTINGS_REFRESH;
  SETTINGS_REFRESH = (async () => {
    const response = await fetch('api.php?action=setting&key=reservation_rules', {
      credentials: 'same-origin',
      headers: { Accept: 'application/json' },
      cache: 'no-store',
    });
    let result;
    try { result = await response.json(); }
    catch { throw new Error('El servidor devolvió una respuesta inválida al cargar las reglas de reservas.'); }
    if (!response.ok) throw new Error(result.error || 'No se pudieron cargar las reglas de reservas.');
    let settings;
    try { settings = result.value ? JSON.parse(result.value) : DEFAULT_RES_SETTINGS; }
    catch { throw new Error('Las reglas de reservas guardadas en MySQL no tienen un formato válido.'); }
    const normalized = normalizeSettings(settings);
    if (!normalized) throw new Error('Las reglas de reservas guardadas en MySQL no son válidas.');
    CURRENT_RES_SETTINGS = normalized;
    applyLongStayLabels();
    window.dispatchEvent(new CustomEvent('mesa:book'));
    return resSettings();
  })().finally(() => { SETTINGS_REFRESH = null; });
  return SETTINGS_REFRESH;
}

export async function saveResSettings(settings) {
  const value = normalizeSettings(settings);
  if (!value) throw new Error('Las reglas de reservas no son válidas.');
  const response = await fetch('api.php?action=save_setting', {
    method: 'POST',
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ key: 'reservation_rules', value: JSON.stringify(value) }),
  });
  let result;
  try { result = await response.json(); }
  catch { throw new Error('El servidor devolvió una respuesta inválida al guardar las reglas de reservas.'); }
  if (!response.ok) throw new Error(result.error || 'No se pudieron guardar las reglas de reservas.');
  let saved;
  try { saved = JSON.parse(result.value); }
  catch { throw new Error('El servidor guardó reglas de reservas con un formato inválido.'); }
  const normalized = normalizeSettings(saved);
  if (!normalized) throw new Error('El servidor guardó reglas de reservas no válidas.');
  CURRENT_RES_SETTINGS = normalized;
  applyLongStayLabels();
  window.dispatchEvent(new CustomEvent('mesa:book'));
  return resSettings();
}

/** Combina la caché descargada con las actualizaciones recientes del canal en vivo. */
export function mergeBook(fromEvents = {}) {
  const book = { ...(CURRENT_BOOK || {}) };
  Object.values(fromEvents).forEach((entry) => {
    const local = book[entry.rid];
    if (!local || Date.parse(entry.updatedAt) >= Date.parse(local.updatedAt || 0)) book[entry.rid] = entry;
  });
  const limit = Date.now() - KEEP_DAYS * 86400000;
  Object.keys(book).forEach((rid) => { if (Date.parse(book[rid].time) < limit) delete book[rid]; });
  saveBook(book);
  return book;
}

export function newRid() {
  return `r${Date.now().toString(36)}${Math.random().toString(36).slice(2, 6)}`;
}

/** Fecha local AAAA-MM-DD. */
export function dayKey(date) {
  const d = new Date(date);
  return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
}

/** Días que se pueden reservar: de hoy hasta hoy + maxDays. */
export function bookableDays(maxDays = null) {
  const start = new Date();
  start.setHours(0, 0, 0, 0);
  const end = new Date(Date.now() + (maxDays === null
    ? resSettings().maxAdvanceMinutes
    : Math.max(0, maxDays) * 1440) * 60000);
  end.setHours(23, 59, 59, 999);
  const dates = [];
  for (const date = new Date(start); date <= end; date.setDate(date.getDate() + 1)) {
    dates.push(new Date(date.getFullYear(), date.getMonth(), date.getDate(), 12));
  }
  return dates;
}

/**
 * Estado de una reserva (leadMin y graceMin los decide el administrador):
 * llego · cancelada · noshow (marcada "No llegó") ·
 * proxima (falta más de leadMin: la mesa sigue libre con 📅 hora) ·
 * reservada (faltan leadMin o menos: la mesa se bloquea) ·
 * reservaya (desde la hora hasta graceMin después) · vencida (pasó la tolerancia, sin confirmar).
 */
export function entryState(entry, settings = resSettings()) {
  if (entry.status === 'llego' || entry.status === 'cancelada' || entry.status === 'noshow') return entry.status;
  const diff = Date.now() - Date.parse(entry.time);
  if (diff > settings.graceMin * 60000) return 'vencida';
  if (diff >= 0) return 'reservaya';
  if (diff >= -settings.leadMin * 60000) return 'reservada';
  return 'proxima';
}

/** Estados en que la reserva sigue abierta (se puede marcar llegó, no llegó o quitar). */
export const OPEN_STATES = ['proxima', 'reservada', 'reservaya', 'vencida'];

</script>
<script type="offline/source" data-name="day-store.js">
/**
 * Utilidades de métricas del día y caché de lectura. Eventos, horario e historial se consultan desde MySQL.
 */
const LOG_KEY = 'mesa-dorada:day-log';
const HISTORY_KEY = 'mesa-dorada:history';
const MAX_LOG = 4000;
const MAX_DAYS = 120;
// Las métricas de cada día se guardan un mes.
const KEEP_MS = 31 * 86400000;

const read = (key, fallback) => {
  try {
    const value = JSON.parse(window.localStorage.getItem(key) || 'null');
    return value ?? fallback;
  } catch {
    return fallback;
  }
};
const write = (key, value) => {
  try { window.localStorage.setItem(key, JSON.stringify(value)); } catch { /* equipo sin espacio */ }
};
const time = (event) => Date.parse(event.at) || 0;

/** Calcula la jornada vigente exclusivamente con eventos recuperados desde MySQL. */
export function mergeDayLog(events) {
  const byId = new Map();
  events.forEach((event) => {
    if (!event?.t) return;
    const id = event.id || `${event.t}-${event.table || ''}-${event.at}`;
    if (!byId.has(id)) byId.set(id, { ...event, id });
  });
  // Cierres anulados con "Reanudar día" no cuentan.
  const resumed = new Set([...byId.values()].filter((event) => event.t === 'resume' && event.resetAt).map((event) => event.resetAt));
  const sorted = [...byId.values()]
    .filter((event) => event.t !== 'resume' && event.t !== 'newday' && !(event.t === 'reset' && resumed.has(event.at)))
    .sort((a, b) => time(a) - time(b));
  const lastReset = sorted.map((event) => event.t).lastIndexOf('reset');
  const day = sorted.slice(lastReset + 1).filter((event) => event.t !== 'cart').slice(-MAX_LOG);
  write(LOG_KEY, day);
  return day;
}

export function clearDayLog() {
  write(LOG_KEY, []);
}

const minutesOf = (hhmm) => {
  const [h, m] = String(hhmm || '').split(':').map((part) => parseInt(part, 10));
  return Number.isFinite(h) ? h * 60 + (Number.isFinite(m) ? m : 0) : null;
};

/**
 * Hora de cierre de la jornada que empezó con el primer evento.
 * Si cierra después de medianoche (ej. 03:00) y abre antes (ej. 12:00), el cierre es al día siguiente.
 */
export function closingMoment(firstAt, hours) {
  const close = minutesOf(hours?.close);
  if (close === null || !firstAt) return null;
  const start = new Date(firstAt);
  const moment = new Date(start);
  moment.setHours(Math.floor(close / 60), close % 60, 0, 0);
  if (moment <= start) moment.setDate(moment.getDate() + 1);
  return moment;
}

/** ¿Ya pasó la hora de cierre de la jornada actual? */
export function closingDue(dayEvents, hours, now = Date.now()) {
  const first = dayEvents.find((event) => event.table);
  const moment = closingMoment(first?.at, hours);
  return moment ? { due: now >= moment.getTime(), moment } : { due: false, moment: null };
}

export function loadHistory() {
  const limit = Date.now() - KEEP_MS;
  return read(HISTORY_KEY, []).filter((day) => Date.parse(day.closedAt) >= limit);
}

/** Reemplaza la caché local con el historial ya leído desde MySQL. */
export function replaceHistory(history) {
  const limit = Date.now() - KEEP_MS;
  const saved = (Array.isArray(history) ? history : [])
    .filter((day) => day && Date.parse(day.closedAt) >= limit)
    .sort((a, b) => Date.parse(b.closedAt) - Date.parse(a.closedAt))
    .slice(0, MAX_DAYS);
  write(HISTORY_KEY, saved);
  return saved;
}

/** Arma el registro del día a partir de las métricas. */
export function dayRecord(dayEvents, stats, closedAt = new Date().toISOString()) {
  const first = dayEvents.find((event) => event.table);
  return {
    id: `day-${Date.parse(first?.at || closedAt)}`,
    startedAt: first?.at || closedAt,
    closedAt,
    visits: stats.visits,
    guests: stats.guests,
    orders: stats.orders,
    calls: stats.calls,
    served: stats.served,
    avgResponse: stats.avgResponse,
    maxResponse: stats.maxResponse,
    avgStay: stats.avgStay,
    waiters: stats.waiters.map(({ id, tables, guests, served, avgResponse, maxResponse }) => ({
      id, tables, guests, served, avgResponse, maxResponse,
    })),
    tables: stats.tables.map(({ code, visits, orders, calls, avgStay, avgResponse, maxResponse }) => ({ code, visits, orders, calls, avgStay, avgResponse, maxResponse })),
  };
}

/** CSV con un renglón por día cerrado. */
export function historyCsv(history, headers) {
  const cell = (value) => {
    const text = value === null || value === undefined ? '' : String(value);
    return /[",\n;]/.test(text) ? `"${text.replace(/"/g, '""')}"` : text;
  };
  const rows = history.map((day) => [
    day.startedAt ? new Date(day.startedAt).toLocaleDateString('sv') : '', day.startedAt, day.closedAt, day.visits, day.guests, day.orders, day.calls,
    day.served, day.avgResponse, day.maxResponse?.minutes, day.maxResponse?.table, day.avgStay,
    (day.waiters || []).map((waiter) => `${waiter.name || waiter.id}: ${waiter.maxResponse ?? ''}`).join('; '),
  ]);
  return [headers, ...rows].map((row) => row.map(cell).join(',')).join('\n');
}

</script>


<script src="mesa-dorada.js"></script>
<script src="menu-catalog.js"></script>
<script src="action-confirm.js"></script>
<script src="user-manager.js"></script>
<script src="superadmin-tools.js?v=<?= filemtime(__DIR__ . '/superadmin-tools.js') ?>"></script>
<script src="staff-pin-change.js"></script>
</body>
</html>
