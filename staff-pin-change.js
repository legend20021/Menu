class StaffPinChange extends HTMLElement {
  #abortController = null;
  #dialog = null;
  #form = null;
  #required = false;
  #sessionRole = '';
  #sessionId = '';

  connectedCallback() {
    this.#abortController = new AbortController();
    const options = { signal: this.#abortController.signal };
    this.#dialog = this.querySelector('dialog');
    this.#form = this.querySelector('[data-pin-change-form]');
    if (!(this.#dialog instanceof HTMLDialogElement) || !(this.#form instanceof HTMLFormElement)) {
      throw new Error('No se encontró el formulario para cambiar el PIN.');
    }

    document.addEventListener('click', (event) => this.#onClick(event), options);
    window.addEventListener('mesa:session', (event) => this.#onSession(event.detail), options);
    window.addEventListener('mesa:pin-change-required', (event) => this.#onSession(event.detail), options);
    this.#form.addEventListener('submit', (event) => this.#onSubmit(event), options);
    this.#dialog.addEventListener('cancel', (event) => {
      if (this.#required) event.preventDefault();
      else this.#reset();
    }, options);
    this.#dialog.addEventListener('close', () => {
      if (this.#required) this.#dialog.showModal();
      else this.#reset();
    }, options);
  }

  disconnectedCallback() {
    this.#abortController?.abort();
  }

  #onSession(session) {
    if (!session || !['admin', 'waiter'].includes(session.role) || !session.id || session.accountRole === 'superadmin') return;
    this.#sessionRole = session.role;
    this.#sessionId = String(session.id);
    this.#required = Boolean(session.mustChangePin);
    this.querySelector('#staff-pin-change-title').textContent = this.#required ? 'Crea tu PIN personal' : 'Cambiar mi PIN';
    this.querySelector('[data-pin-change-description]').textContent = this.#required
      ? 'Ingresa el PIN temporal que te entregaron y crea uno personal de 4 a 6 dígitos.'
      : 'Confirma el PIN actual y elige uno nuevo de 4 a 6 dígitos.';
    this.querySelector('[data-pin-change-old-label]').textContent = this.#required ? 'PIN temporal' : 'PIN actual';
    this.querySelectorAll('[data-close-pin-change]').forEach((button) => { button.hidden = this.#required; });
    if (this.#required && !this.#dialog.open) {
      this.#dialog.showModal();
      this.#form.querySelector('[name="old_pin"]').focus();
    } else if (!this.#required && this.#dialog.open) {
      this.#dialog.close();
    }
  }

  #onClick(event) {
    const close = event.target.closest('[data-close-pin-change]');
    if (close && this.contains(close)) {
      this.#reset();
      this.#dialog.close();
      return;
    }

    const open = event.target.closest('[data-open-staff-pin-change]');
    if (open) {
      event.preventDefault();
      this.#dialog.showModal();
      this.#form.querySelector('[name="old_pin"]').focus();
      return;
    }

    const toggle = event.target.closest('[data-pin-toggle]');
    if (!toggle || !this.contains(toggle)) return;
    const input = [...this.#form.querySelectorAll('input[type="password"], input[type="text"]')]
      .find((field) => field.name === toggle.dataset.pinToggle);
    if (!input) return;
    const reveal = input.type === 'password';
    input.type = reveal ? 'text' : 'password';
    toggle.setAttribute('aria-pressed', String(reveal));
    toggle.setAttribute('aria-label', reveal ? 'Ocultar PIN' : 'Mostrar PIN');
    const openEye = toggle.querySelector('[data-eye-open]');
    const closedEye = toggle.querySelector('[data-eye-closed]');
    if (openEye) openEye.hidden = reveal;
    if (closedEye) closedEye.hidden = !reveal;
  }

  async #onSubmit(event) {
    event.preventDefault();
    const formData = new FormData(this.#form);
    const oldPin = String(formData.get('old_pin') || '').trim();
    const newPin = String(formData.get('new_pin') || '').trim();
    const confirmation = String(formData.get('confirm_pin') || '').trim();
    if (newPin !== confirmation) {
      this.#setStatus('El PIN nuevo y su confirmación no coinciden.', true);
      this.#form.querySelector('[name="confirm_pin"]').focus();
      return;
    }

    const submit = this.#form.querySelector('button[type="submit"]');
    submit.disabled = true;
    this.#setStatus('Guardando tu nuevo PIN…');
    try {
      const response = await fetch('api.php?action=change_own_pin', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ old_pin: oldPin, new_pin: newPin }),
      });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'No se pudo cambiar el PIN.');
      this.#form.reset();
      this.#resetVisibility();
      this.#setStatus('PIN actualizado. Ya puedes seguir usando MENU.');
      if (this.#required) {
        this.#required = false;
        const key = `mesa-dorada:auth:${this.#sessionRole}`;
        try {
          const session = JSON.parse(window.localStorage.getItem(key) || 'null');
          if (session && String(session.id) === this.#sessionId) {
            window.localStorage.setItem(key, JSON.stringify({ ...session, mustChangePin: false }));
          }
        } catch (error) {
          console.error('MENU: no se pudo actualizar el estado local del PIN.', error);
        }
        window.dispatchEvent(new CustomEvent('mesa:pin-change-required', {
          detail: { role: this.#sessionRole, id: this.#sessionId, mustChangePin: false },
        }));
      }
    } catch (error) {
      this.#setStatus(error instanceof Error ? error.message : 'No se pudo cambiar el PIN.', true);
    } finally {
      submit.disabled = false;
    }
  }

  #setStatus(message, error = false) {
    const status = this.#form?.querySelector('[data-pin-change-status]');
    if (!status) return;
    status.textContent = message;
    status.dataset.error = String(error);
  }

  #reset() {
    this.#form.reset();
    this.#resetVisibility();
    if (!this.#required) this.#setStatus('');
  }

  #resetVisibility() {
    this.#form.querySelectorAll('[data-pin-toggle]').forEach((toggle) => {
      const input = [...this.#form.querySelectorAll('input')].find((field) => field.name === toggle.dataset.pinToggle);
      if (input) input.type = 'password';
      toggle.setAttribute('aria-pressed', 'false');
      toggle.setAttribute('aria-label', 'Mostrar PIN');
      const openEye = toggle.querySelector('[data-eye-open]');
      const closedEye = toggle.querySelector('[data-eye-closed]');
      if (openEye) openEye.hidden = false;
      if (closedEye) closedEye.hidden = true;
    });
  }
}

if (!customElements.get('staff-pin-change')) {
  customElements.define('staff-pin-change', StaffPinChange);
}
