class UserManager extends HTMLElement {
  #abortController = null;
  #users = [];

  get #superadmin() {
    return this.dataset.mode === 'superadmin';
  }

  connectedCallback() {
    this.#abortController = new AbortController();
    const options = { signal: this.#abortController.signal };
    this.addEventListener('click', (event) => this.#onClick(event), options);
    this.addEventListener('change', (event) => this.#onChange(event), options);
    this.addEventListener('submit', (event) => this.#onSubmit(event), options);
    window.addEventListener('mesa:session', (event) => {
      const session = event.detail;
      if (session?.id && session.role === 'admin' && (!this.#superadmin || session.accountRole === 'superadmin')) {
        this.#load();
      }
    }, options);
    this.#renderShell();
    this.#load();
  }

  disconnectedCallback() {
    this.#abortController?.abort();
  }

  #renderShell() {
    const title = this.#superadmin ? 'Usuarios de la plataforma' : 'Cuentas del equipo';
    const intro = this.#superadmin
      ? 'Superadministrador: control global. Administrador: carta, mesas, altas de equipo y restablecimiento de PIN. Mesero: operación diaria, sin crear cuentas ni cambiar configuración.'
      : 'Crea cuentas de administrador o mesero y restablece PIN de usuarios del equipo. Los administradores pueden crear cuentas; los meseros solo operan mesas y pedidos.';
    this.innerHTML = `
      <div class="flex flex-col gap-3">
        <div>
          <h3 class="text-base font-bold">${title}</h3>
          <p class="text-sm text-on-surface/70">${intro}</p>
        </div>
        <p data-user-status role="status" aria-live="polite" class="min-h-5 text-sm font-semibold"></p>
        <p data-user-error hidden role="alert" class="rounded-[12px] bg-[#B4441C]/10 px-3 py-2 text-sm font-semibold text-[#8F2E10]"></p>
        <dialog data-pin-issued-dialog aria-labelledby="issued-pin-title" aria-describedby="issued-pin-message" class="sa-confirm-dialog m-auto overflow-hidden rounded-[24px] border border-on-surface/10 bg-surface p-0 text-on-surface shadow-2xl backdrop:bg-ink-deep/65">
          <div class="flex flex-col gap-4 p-5 sm:p-6">
            <div class="flex items-start justify-between gap-3">
              <div>
                <h3 id="issued-pin-title" data-pin-issued-title class="text-xl font-bold">PIN temporal</h3>
                <p id="issued-pin-message" class="mt-1 text-sm text-on-surface/70">Este PIN se muestra solo ahora. Al entrar, la persona deberá elegir otro antes de usar MENU.</p>
              </div>
              <button type="button" data-pin-issued-close aria-label="Cerrar" class="inline-flex size-10 shrink-0 items-center justify-center rounded-full bg-on-surface/[0.06] hover:bg-on-surface/10">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="size-5"><path d="m6 6 12 12M18 6 6 18"/></svg>
              </button>
            </div>
            <label class="flex flex-col gap-1 text-xs font-semibold">PIN nuevo
              <span class="flex gap-2">
                <input data-pin-issued-value type="password" readonly autocomplete="off" class="h-12 min-w-0 flex-1 rounded-[12px] border-0 bg-white px-3 text-lg font-bold tabular-nums tracking-[0.18em] ring-1 ring-on-surface/15">
                <button type="button" data-pin-issued-toggle aria-label="Mostrar PIN" aria-pressed="false" class="inline-flex size-12 shrink-0 items-center justify-center rounded-[12px] bg-white ring-1 ring-on-surface/15 hover:bg-surface">
                  <svg data-eye-open aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                  <svg data-eye-closed hidden aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 4-.8"/></svg>
                </button>
              </span>
            </label>
            <p data-pin-issued-feedback role="status" aria-live="polite" class="min-h-5 text-sm font-semibold"></p>
            <div class="flex flex-wrap justify-end gap-2">
              <button type="button" data-pin-issued-copy class="min-h-11 rounded-full px-4 text-sm font-bold text-on-surface ring-1 ring-on-surface/15 hover:bg-white">Copiar PIN</button>
              <button type="button" data-pin-issued-close class="min-h-11 rounded-full bg-on-surface px-5 text-sm font-bold text-white hover:bg-on-surface/90">Listo</button>
            </div>
          </div>
        </dialog>
        <ul data-user-list role="list" class="grid grid-cols-1 gap-2 lg:grid-cols-2"></ul>
        <p data-user-empty hidden class="rounded-[14px] bg-surface p-3 text-sm text-on-surface/70">Aún no hay cuentas de equipo. Crea la primera abajo.</p>
        <form data-user-create class="grid grid-cols-1 items-end gap-2 rounded-[16px] bg-surface p-3 ring-1 ring-on-surface/10 sm:grid-cols-[minmax(0,1.3fr)_minmax(8rem,0.8fr)_minmax(8rem,0.8fr)_auto]">
          <p class="text-sm font-bold sm:col-span-full">Crear cuenta de equipo</p>
          <label class="flex min-w-0 flex-col gap-1 text-xs font-semibold">Nombre
            <input name="name" required maxlength="100" autocomplete="off" class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-sm ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent">
          </label>
          <label class="flex min-w-0 flex-col gap-1 text-xs font-semibold">Permiso
            <select name="role" class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-sm ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent">
              <option value="waiter">Mesero</option>
              <option value="admin">Administrador</option>
            </select>
            <span data-create-role-help class="font-normal text-on-surface/60">Acceso a mesas, pedidos y reservas.</span>
          </label>
          <label class="flex min-w-0 flex-col gap-1 text-xs font-semibold">PIN de acceso
            <input name="pin" inputmode="numeric" pattern="[0-9]{4,6}" minlength="4" maxlength="6" required autocomplete="new-password" placeholder="4 a 6 dígitos" class="h-11 w-full min-w-0 rounded-[12px] border-0 bg-white px-3 text-sm tabular-nums tracking-[0.12em] ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent">
          </label>
          <button type="submit" class="inline-flex h-11 items-center justify-center rounded-full bg-on-surface px-4 text-sm font-bold text-white disabled:opacity-60">Crear cuenta</button>
        </form>
      </div>
    `;
    const issuedDialog = this.querySelector('[data-pin-issued-dialog]');
    const options = { signal: this.#abortController.signal };
    issuedDialog?.addEventListener('cancel', () => this.#clearIssuedPin(), options);
    issuedDialog?.addEventListener('close', () => this.#clearIssuedPin(), options);
  }

  #clearIssuedPin() {
    const input = this.querySelector('[data-pin-issued-value]');
    const toggle = this.querySelector('[data-pin-issued-toggle]');
    if (input) {
      input.value = '';
      input.type = 'password';
    }
    if (toggle) {
      toggle.setAttribute('aria-pressed', 'false');
      toggle.setAttribute('aria-label', 'Mostrar PIN');
      toggle.querySelector('[data-eye-open]').hidden = false;
      toggle.querySelector('[data-eye-closed]').hidden = true;
    }
    const feedback = this.querySelector('[data-pin-issued-feedback]');
    if (feedback) feedback.textContent = '';
  }

  #status(message, error = false) {
    const status = this.querySelector('[data-user-status]');
    const alert = this.querySelector('[data-user-error]');
    if (status) status.textContent = error ? '' : message;
    if (alert) {
      alert.textContent = error ? message : '';
      alert.hidden = !error;
    }
  }

  async #request(action, body) {
    const response = await fetch(`api.php?action=${action}`, {
      method: body ? 'POST' : 'GET',
      credentials: 'same-origin',
      headers: body ? { 'Content-Type': 'application/json' } : undefined,
      body: body ? JSON.stringify(body) : undefined,
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'No se pudo completar la solicitud.');
    return result;
  }

  async #load() {
    this.#status('Cargando cuentas…');
    try {
      const result = await this.#request('users');
      this.#users = Array.isArray(result.users) ? result.users : [];
      this.#renderUsers();
      this.#status(`${this.#visibleUsers().length} cuentas`);
    } catch (error) {
      this.#status(error instanceof Error ? error.message : 'No se pudieron cargar las cuentas.', true);
    }
  }

  #visibleUsers() {
    return this.#users.filter((user) => this.#superadmin || user.role !== 'superadmin');
  }

  #renderUsers() {
    const list = this.querySelector('[data-user-list]');
    const empty = this.querySelector('[data-user-empty]');
    const users = this.#visibleUsers();
    if (!list) return;
    list.replaceChildren(...users.map((user) => this.#userCard(user)));
    if (empty) empty.hidden = users.length > 0;
  }

  #userCard(user) {
    const item = document.createElement('li');
    item.className = 'flex min-w-0 flex-col gap-3 rounded-[16px] bg-white p-3 ring-1 ring-on-surface/10 data-[active=false]:opacity-70';
    item.dataset.userId = String(user.id);
    item.dataset.active = String(Boolean(Number(user.active)));

    const header = document.createElement('div');
    header.className = 'flex min-w-0 items-start justify-between gap-3';
    const identity = document.createElement('div');
    identity.className = 'min-w-0';
    const name = document.createElement('p');
    name.className = 'truncate text-sm font-bold';
    name.textContent = user.name;
    identity.append(name);
    if (user.email) {
      const email = document.createElement('p');
      email.className = 'break-all text-xs text-on-surface/65';
      email.textContent = user.email;
      identity.append(email);
    }
    const badge = document.createElement('span');
    badge.className = `shrink-0 rounded-full px-2.5 py-1 text-xs font-bold ${user.role === 'superadmin' ? 'bg-[#16343D] text-white' : user.role === 'admin' ? 'bg-[#E6F2EA] text-[#1F5E3A]' : 'bg-on-surface/[0.06] text-on-surface/75'}`;
    badge.textContent = this.#roleName(user.role);
    header.append(identity, badge);
    item.append(header);

    const state = document.createElement('p');
    state.className = `text-xs font-semibold ${Boolean(Number(user.active)) ? 'text-[#1F5E3A]' : 'text-[#8F2E10]'}`;
    state.textContent = Boolean(Number(user.active)) ? 'Acceso activo' : 'Acceso suspendido';
    item.append(state);
    const permission = document.createElement('p');
    permission.className = 'text-xs text-on-surface/65';
    permission.textContent = user.role === 'superadmin'
      ? 'Control global de cuentas, permisos y datos.'
      : user.role === 'admin'
        ? 'Gestiona la carta y operación; puede crear cuentas y restablecer PIN del equipo.'
        : 'Opera mesas, pedidos y reservas; no puede crear cuentas.';
    item.append(permission);

    if (this.#superadmin && user.role !== 'superadmin') {
      const controls = document.createElement('div');
      controls.className = 'grid grid-cols-1 gap-2 border-t border-on-surface/10 pt-2 sm:grid-cols-2';
      const permissionLabel = document.createElement('label');
      permissionLabel.className = 'flex flex-col gap-1 text-xs font-semibold';
      permissionLabel.append(document.createTextNode('Permiso'));
      const role = document.createElement('select');
      role.dataset.userRole = '';
      role.className = 'h-10 w-full rounded-[10px] bg-surface px-2 text-sm ring-1 ring-on-surface/10';
      for (const [value, label] of [['admin', 'Administrador'], ['waiter', 'Mesero']]) {
        const option = document.createElement('option');
        option.value = value;
        option.textContent = label;
        option.selected = user.role === value;
        role.append(option);
      }
      permissionLabel.append(role);
      const activeLabel = document.createElement('label');
      activeLabel.className = 'flex items-center gap-2 self-end text-sm font-semibold';
      const active = document.createElement('input');
      active.type = 'checkbox';
      active.dataset.userActive = '';
      active.checked = Boolean(Number(user.active));
      active.className = 'size-5 accent-[#2E7D4F]';
      activeLabel.append(active, document.createTextNode('Acceso activo'));
      controls.append(permissionLabel, activeLabel);

      const actions = document.createElement('div');
      actions.className = 'flex flex-wrap items-center justify-end gap-2';
      const reset = document.createElement('button');
      reset.type = 'button';
      reset.dataset.userAction = 'reset_pin';
      reset.className = 'sa-pin-reset min-h-10 rounded-full px-3 text-xs font-bold';
      reset.textContent = 'Restablecer PIN';
      const remove = document.createElement('button');
      remove.type = 'button';
      remove.dataset.userAction = 'delete';
      remove.className = 'min-h-10 rounded-full px-3 text-xs font-bold text-[#8F2E10] ring-1 ring-[#B4441C]/25 hover:bg-[#B4441C]/5';
      remove.textContent = 'Eliminar cuenta';
      actions.append(reset, remove);
      item.append(controls, actions);
    } else if (!this.#superadmin && user.role !== 'superadmin') {
      const actions = document.createElement('div');
      actions.className = 'flex justify-end border-t border-on-surface/10 pt-2';
      const reset = document.createElement('button');
      reset.type = 'button';
      reset.dataset.userAction = 'reset_pin';
      reset.className = 'sa-pin-reset min-h-10 rounded-full px-3 text-xs font-bold';
      reset.textContent = 'Restablecer PIN';
      actions.append(reset);
      item.append(actions);
    } else if (user.role === 'superadmin') {
      const note = document.createElement('p');
      note.className = 'text-xs text-on-surface/60';
      note.textContent = 'Cuenta global protegida. Cambia su contraseña en Seguridad y reinicio.';
      item.append(note);
    }
    return item;
  }

  #roleName(role) {
    return role === 'superadmin' ? 'Superadministrador' : role === 'admin' ? 'Administrador' : 'Mesero';
  }

  async #onSubmit(event) {
    const form = event.target;
    if (!form.matches('[data-user-create]')) return;
    event.preventDefault();
    const data = new FormData(form);
    const button = form.querySelector('button[type="submit"]');
    button.disabled = true;
    this.#status('Creando cuenta…');
    try {
      await this.#request('save_user', {
        name: String(data.get('name') || '').trim(),
        pin: String(data.get('pin') || '').trim(),
        role: String(data.get('role') || 'waiter'),
        color: '#2F6F8F',
        active: 1,
      });
      form.reset();
      this.#status('Cuenta creada. Entrega el PIN a la persona de forma segura.');
      await this.#load();
    } catch (error) {
      this.#status(error instanceof Error ? error.message : 'No se pudo crear la cuenta.', true);
    } finally {
      button.disabled = false;
    }
  }

  async #onChange(event) {
    if (event.target.matches('[name="role"]')) {
      const help = this.querySelector('[data-create-role-help]');
      if (help) {
        help.textContent = event.target.value === 'admin'
          ? 'Gestiona la carta y operación; puede crear cuentas y restablecer PIN del equipo.'
          : 'Acceso a mesas, pedidos y reservas; no puede crear cuentas.';
      }
      return;
    }
    const row = event.target.closest('[data-user-id]');
    if (!row || !this.#superadmin || !this.contains(row)) return;
    const role = row.querySelector('[data-user-role]')?.value;
    const active = row.querySelector('[data-user-active]')?.checked;
    await this.#performUserAction(row, 'update', { role, active });
  }

  async #onClick(event) {
    const issuedClose = event.target.closest('[data-pin-issued-close]');
    if (issuedClose && this.contains(issuedClose)) {
      this.#clearIssuedPin();
      this.querySelector('[data-pin-issued-dialog]').close();
      return;
    }
    const issuedToggle = event.target.closest('[data-pin-issued-toggle]');
    if (issuedToggle && this.contains(issuedToggle)) {
      const input = this.querySelector('[data-pin-issued-value]');
      const reveal = input.type === 'password';
      input.type = reveal ? 'text' : 'password';
      issuedToggle.setAttribute('aria-pressed', String(reveal));
      issuedToggle.setAttribute('aria-label', reveal ? 'Ocultar PIN' : 'Mostrar PIN');
      issuedToggle.querySelector('[data-eye-open]').hidden = reveal;
      issuedToggle.querySelector('[data-eye-closed]').hidden = !reveal;
      return;
    }
    const issuedCopy = event.target.closest('[data-pin-issued-copy]');
    if (issuedCopy && this.contains(issuedCopy)) {
      const input = this.querySelector('[data-pin-issued-value]');
      const feedback = this.querySelector('[data-pin-issued-feedback]');
      try {
        await navigator.clipboard.writeText(input.value);
        feedback.textContent = 'PIN copiado. Compártelo por un canal privado.';
      } catch {
        input.focus();
        input.select();
        feedback.textContent = 'No se pudo copiar automáticamente. Selecciona el PIN para copiarlo.';
      }
      return;
    }
    const button = event.target.closest('[data-user-action]');
    if (!button || !this.contains(button)) return;
    const row = button.closest('[data-user-id]');
    if (!row) return;
    const user = this.#users.find((item) => String(item.id) === row.dataset.userId);
    if (!user) return;
    const operation = button.dataset.userAction;
    if (operation === 'delete' && !(await window.menuConfirm({
      heading: `¿Eliminar la cuenta de ${user.name}?`,
      detail: 'Se eliminará el acceso y no se puede deshacer.',
      confirmLabel: 'Eliminar cuenta',
      danger: true,
    }))) return;
    if (operation === 'reset_pin' && !(await window.menuConfirm({
      heading: `¿Restablecer el PIN de ${user.name}?`,
      detail: 'El PIN actual dejará de funcionar y se generará uno nuevo que solo se mostrará una vez.',
      confirmLabel: 'Restablecer PIN',
      danger: true,
    }))) return;
    await this.#performUserAction(row, operation);
  }

  async #performUserAction(row, operation, fields = {}) {
    const controls = row.querySelectorAll('button, input, select');
    controls.forEach((control) => { control.disabled = true; });
    this.#status(operation === 'delete' ? 'Eliminando cuenta…' : operation === 'reset_pin' ? 'Restableciendo PIN…' : 'Guardando permiso…');
    try {
      const result = await this.#request('superadmin_user_action', {
        id: Number(row.dataset.userId),
        operation,
        ...fields,
      });
      if (operation === 'reset_pin') {
        const user = this.#users.find((item) => String(item.id) === row.dataset.userId);
        this.querySelector('[data-pin-issued-title]').textContent = `PIN nuevo para ${user?.name || 'la cuenta'}`;
        this.querySelector('[data-pin-issued-value]').value = result.temporary_pin;
        this.querySelector('[data-pin-issued-dialog]').showModal();
      }
      this.#status(operation === 'update' ? 'Permisos guardados.' : operation === 'delete' ? 'Cuenta eliminada.' : 'PIN restablecido.');
      await this.#load();
    } catch (error) {
      this.#status(error instanceof Error ? error.message : 'No se pudo actualizar la cuenta.', true);
      controls.forEach((control) => { control.disabled = false; });
      return;
    }
    controls.forEach((control) => { control.disabled = false; });
  }
}

if (!customElements.get('user-manager')) {
  customElements.define('user-manager', UserManager);
}
