(() => {
  const dialog = document.querySelector('#action-confirm-dialog');
  const title = dialog?.querySelector('[data-confirm-title]');
  const message = dialog?.querySelector('[data-confirm-message]');
  const accept = dialog?.querySelector('[data-confirm-accept]');
  const cancel = dialog?.querySelector('[data-confirm-cancel]');
  let resolveConfirmation = null;

  if (!(dialog instanceof HTMLDialogElement) || !title || !message || !accept || !cancel) {
    throw new Error('No se encontró el diálogo de confirmación.');
  }

  const finish = (confirmed) => {
    if (!resolveConfirmation) return;
    const resolve = resolveConfirmation;
    resolveConfirmation = null;
    if (dialog.open) dialog.close(confirmed ? 'confirm' : 'cancel');
    resolve(confirmed);
  };

  accept.addEventListener('click', () => finish(true));
  cancel.addEventListener('click', () => finish(false));
  dialog.addEventListener('cancel', (event) => {
    event.preventDefault();
    finish(false);
  });
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog) finish(false);
  });

  window.menuConfirm = ({ heading, detail, confirmLabel = 'Confirmar', danger = false, dark = false }) => {
    if (dialog.open) return Promise.reject(new Error('Ya hay una confirmación abierta.'));
    title.textContent = heading;
    message.textContent = detail;
    accept.textContent = confirmLabel;
    accept.dataset.tone = danger ? 'danger' : dark ? 'dark' : 'primary';

    return new Promise((resolve, reject) => {
      resolveConfirmation = resolve;
      try {
        dialog.showModal();
        cancel.focus();
      } catch (error) {
        resolveConfirmation = null;
        reject(error);
      }
    });
  };
})();
