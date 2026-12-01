class SuperadminPanel extends HTMLElement {
  #abortController = null;
  #dishes = [];

  connectedCallback() {
    this.#abortController = new AbortController();
    const options = { signal: this.#abortController.signal };
    window.addEventListener('mesa:session', (event) => this.#onSession(event.detail), options);
    this.addEventListener('click', (event) => this.#onClick(event), options);
    this.addEventListener('input', (event) => this.#onInput(event), options);
    this.addEventListener('submit', (event) => this.#onSubmit(event), options);
    this.#onSession(null);
  }

  disconnectedCallback() {
    this.#abortController?.abort();
  }

  #onSession(session) {
    const isSuperadmin = session?.role === 'admin' && session?.accountRole === 'superadmin' && Boolean(session?.id);
    const isAdminSession = session?.role === 'admin' && Boolean(session?.id);
    const adminPanel = document.querySelector('#admin-panel');
    if (adminPanel) {
      if (isAdminSession) adminPanel.dataset.accountRole = session.accountRole;
      else delete adminPanel.dataset.accountRole;
      adminPanel.hidden = isSuperadmin;
      adminPanel.style.display = isSuperadmin ? 'none' : '';
    }
    this.hidden = !isSuperadmin;
    this.style.display = isSuperadmin ? 'flex' : 'none';
    if (!isSuperadmin) return;
    const logout = this.querySelector('[data-superadmin-logout]');
    if (logout) logout.disabled = false;
    this.#loadIdentity();
    this.#loadDishes();
  }

  #status(message, error = false) {
    const node = this.querySelector('[data-tools-status]');
    if (!node) return;
    node.textContent = message;
    node.dataset.error = String(error);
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

  async #loadIdentity() {
    try {
      const result = await this.#request('superadmin_info');
      this.querySelector('[data-superadmin-email]').textContent = result.email;
    } catch (error) {
      this.#status(error instanceof Error ? error.message : 'No se pudo cargar la cuenta.', true);
    }
  }

  async #loadDishes() {
    const status = this.querySelector('[data-dishes-status]');
    if (status) status.textContent = 'Cargando platos…';
    try {
      const result = await this.#request('dishes');
      this.#dishes = Array.isArray(result.dishes) ? result.dishes : [];
      this.#renderDishes();
      if (status) status.textContent = `${this.#dishes.length} platos`;
    } catch (error) {
      if (status) {
        status.textContent = error instanceof Error ? error.message : 'No se pudo cargar el catálogo.';
        status.dataset.error = 'true';
      }
    }
  }

  #renderDishes() {
    const list = this.querySelector('[data-superadmin-dishes]');
    const empty = this.querySelector('[data-dishes-empty]');
    const query = this.querySelector('[data-dish-search]')?.value.trim().toLocaleLowerCase() || '';
    const dishes = this.#dishes.filter((dish) => String(dish.name).toLocaleLowerCase().includes(query));
    if (!list) return;
    list.replaceChildren(...dishes.map((dish) => {
      const item = document.createElement('li');
      item.className = 'flex min-w-0 items-center gap-3 rounded-[14px] bg-white p-3 ring-1 ring-on-surface/10';
      const image = document.createElement('img');
      image.src = dish.photo || 'imagenes/restaurante/mar-terraza-la-paz.jpg';
      image.alt = '';
      image.width = 52;
      image.height = 52;
      image.className = 'size-12 shrink-0 rounded-[10px] bg-surface object-cover';
      const details = document.createElement('div');
      details.className = 'min-w-0 flex-1';
      const name = document.createElement('p');
      name.className = 'line-clamp-2 text-sm font-bold';
      name.textContent = dish.name;
      const price = document.createElement('p');
      price.className = 'text-xs text-on-surface/65';
      price.textContent = '$' + ((Number(dish.price_cents) || 0) / 100).toLocaleString('es-CO', { maximumFractionDigits: 2 });
      details.append(name, price);
      const remove = document.createElement('button');
      remove.type = 'button';
      remove.dataset.superadminDeleteDish = String(dish.id);
      remove.className = 'inline-flex min-h-10 shrink-0 items-center rounded-full px-3 text-xs font-bold text-[#8F2E10] ring-1 ring-[#B4441C]/25 hover:bg-[#B4441C]/5';
      remove.textContent = 'Eliminar';
      remove.setAttribute('aria-label', `Eliminar ${dish.name}`);
      item.append(image, details, remove);
      return item;
    }));
    if (empty) empty.hidden = dishes.length > 0;
  }

  #selectTab(tab) {
    this.querySelectorAll('[data-superadmin-tab]').forEach((button) => {
      const selected = button.dataset.superadminTab === tab;
      button.setAttribute('aria-selected', String(selected));
    });
    this.querySelectorAll('[data-superadmin-pane]').forEach((pane) => {
      pane.hidden = pane.dataset.superadminPane !== tab;
    });
    if (tab === 'dishes') this.#loadDishes();
  }

  async #onClick(event) {
    const logout = event.target.closest('[data-superadmin-logout]');
    if (logout && this.contains(logout)) {
      logout.disabled = true;
      window.dispatchEvent(new CustomEvent('mesa:staff-logout', { detail: { role: 'admin' } }));
      return;
    }
    const tab = event.target.closest('[data-superadmin-tab]');
    if (tab && this.contains(tab)) {
      this.#selectTab(tab.dataset.superadminTab);
      return;
    }
    const backupDownload = event.target.closest('[data-backup-download]');
    if (backupDownload && this.contains(backupDownload)) {
      await this.#downloadBackup(backupDownload);
      return;
    }
    const resetPassword = event.target.closest('[data-reset-password]');
    if (resetPassword && this.contains(resetPassword)) {
      if (!(await window.menuConfirm({
        heading: '¿Generar una contraseña temporal?',
        detail: 'La contraseña actual dejará de funcionar y la nueva solo se mostrará una vez.',
        confirmLabel: 'Generar contraseña',
      }))) return;
      resetPassword.disabled = true;
      this.#status('Generando contraseña temporal…');
      try {
        const result = await this.#request('reset_superadmin_password', {});
        this.querySelector('[data-credential-email]').textContent = `Correo: ${result.email}`;
        this.querySelector('[data-credential-password]').textContent = result.temporary_password;
        this.querySelector('[data-credentials]').hidden = false;
        this.#status('Copia la contraseña. Sal e ingresa de nuevo con ella para cambiarla.');
      } catch (error) {
        this.#status(error instanceof Error ? error.message : 'No se pudo restablecer la contraseña.', true);
      } finally {
        resetPassword.disabled = false;
      }
      return;
    }
    const removeDish = event.target.closest('[data-superadmin-delete-dish]');
    if (!removeDish || !this.contains(removeDish)) return;
    const dish = this.#dishes.find((item) => String(item.id) === removeDish.dataset.superadminDeleteDish);
    if (!dish || !(await window.menuConfirm({
      heading: `¿Eliminar "${dish.name}"?`,
      detail: 'El plato se quitará definitivamente del catálogo.',
      confirmLabel: 'Eliminar plato',
      danger: true,
    }))) return;
    removeDish.disabled = true;
    this.#status('Eliminando plato…');
    try {
      await this.#request('delete_dish', { id: Number(dish.id) });
      this.#status(`Se eliminó "${dish.name}".`);
      await this.#loadDishes();
    } catch (error) {
      this.#status(error instanceof Error ? error.message : 'No se pudo eliminar el plato.', true);
      removeDish.disabled = false;
    }
  }

  #onInput(event) {
    if (event.target.matches('[data-dish-search]')) this.#renderDishes();
  }

  async #downloadBackup(button) {
    const action = button.dataset.backupDownload;
    if (!['backup_export', 'backup_export_sql'].includes(action)) return;
    button.disabled = true;
    this.#status('Preparando el respaldo seguro…');
    try {
      const response = await fetch(`api.php?action=${action}`, { credentials: 'same-origin' });
      if (!response.ok) {
        let result = {};
        try { result = await response.json(); } catch {}
        throw new Error(result.error || 'No se pudo descargar el respaldo.');
      }
      const blob = await response.blob();
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.href = url;
      link.download = action === 'backup_export_sql' ? 'mesa-dorada-respaldo.sql' : 'mesa-dorada-respaldo.tar.gz';
      link.click();
      window.setTimeout(() => URL.revokeObjectURL(url), 1000);
      this.#status(action === 'backup_export_sql' ? 'Se descargó el archivo SQL.' : 'Se descargó el respaldo completo con las imágenes.');
    } catch (error) {
      this.#status(error instanceof Error ? error.message : 'No se pudo descargar el respaldo.', true);
    } finally {
      button.disabled = false;
    }
  }

  async #onSubmit(event) {
    const form = event.target;
    if (form.matches('[data-backup-restore]')) {
      event.preventDefault();
      const formData = new FormData(form);
      if (formData.get('confirmation') !== 'REEMPLAZAR TODO') {
        this.#status('Escribe exactamente REEMPLAZAR TODO para confirmar.', true);
        return;
      }
      if (!formData.get('backup') || formData.get('backup').size === 0) {
        this.#status('Selecciona el archivo de respaldo que vas a restaurar.', true);
        return;
      }
      if (!(await window.menuConfirm({
        heading: '¿Reemplazar los datos actuales?',
        detail: 'Se sustituirán platos, usuarios, mesas, reservas, pedidos, reportes y configuración. Se conservará esta cuenta superadministradora. Esta acción no se puede deshacer.',
        confirmLabel: 'Restaurar respaldo',
        danger: true,
      }))) return;
      const button = form.querySelector('button[type="submit"]');
      button.disabled = true;
      this.#status('Validando y restaurando el respaldo…');
      try {
        const response = await fetch('api.php?action=backup_restore', {
          method: 'POST',
          credentials: 'same-origin',
          body: formData,
        });
        const result = await response.json();
        if (!response.ok) throw new Error(result.error || 'No se pudo restaurar el respaldo.');
        const warning = Array.isArray(result.warnings) && result.warnings.length
          ? ` ${result.warnings.join(' ')}`
          : '';
        this.#status(`Restauración completa: ${result.restored_tables} tablas y ${result.restored_images} imágenes.${warning}`);
        form.reset();
        window.setTimeout(() => window.location.reload(), 1600);
      } catch (error) {
        this.#status(error instanceof Error ? error.message : 'No se pudo restaurar el respaldo.', true);
      } finally {
        button.disabled = false;
      }
      return;
    }
    if (!form.matches('[data-reset-platform]')) return;
    event.preventDefault();
    const confirmation = new FormData(form).get('confirmation');
    if (confirmation !== 'BORRAR TODO') {
      this.#status('Escribe exactamente BORRAR TODO para confirmar.', true);
      return;
    }
    if (!(await window.menuConfirm({
      heading: '¿Reiniciar los datos de MENU?',
      detail: 'Se eliminarán los datos operativos y archivos administrados. La cuenta superadministradora se conservará. Esta acción no se puede deshacer.',
      confirmLabel: 'Continuar con el reinicio',
      danger: true,
    }))) return;
    const button = form.querySelector('button[type="submit"]');
    button.disabled = true;
    this.#status('Reiniciando los datos…');
    try {
      const result = await this.#request('reset_platform_data', { confirmation });
      form.reset();
      const warning = Array.isArray(result.warnings) && result.warnings.length
        ? ` ${result.warnings.join(' ')}`
        : '';
      this.#status(`Reinicio completo. Se eliminaron ${result.removed_uploads} archivos subidos.${warning}`);
      window.setTimeout(() => window.location.reload(), 1600);
    } catch (error) {
      this.#status(error instanceof Error ? error.message : 'No se pudieron reiniciar los datos.', true);
    } finally {
      button.disabled = false;
    }
  }
}

if (!customElements.get('superadmin-panel')) {
  customElements.define('superadmin-panel', SuperadminPanel);
}
