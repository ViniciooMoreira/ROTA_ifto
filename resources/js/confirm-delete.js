const dialog = document.getElementById('confirm-delete-dialog');

if (dialog) {
    const messageEl = dialog.querySelector('[data-confirm-message]');
    const cancelBtn = dialog.querySelector('[data-confirm-cancel]');
    const confirmBtn = dialog.querySelector('[data-confirm-submit]');
    let pendingForm = null;

    function closeDialog() {
        pendingForm = null;
        if (dialog.open) {
            dialog.close();
        }
    }

    function openDialog(form) {
        pendingForm = form;
        const type = form.dataset.confirmType || 'o item';
        const name = form.dataset.confirmName || '';
        const label = name === '' ? type : `${type} “${name}”`;

        messageEl.textContent = `Deseja excluir ${label}? Essa ação não pode ser desfeita.`;
        dialog.showModal();
        cancelBtn?.focus();
    }

    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm-delete')) {
            return;
        }

        if (form.dataset.confirmReady === '1') {
            delete form.dataset.confirmReady;
            return;
        }

        event.preventDefault();
        openDialog(form);
    });

    cancelBtn?.addEventListener('click', () => {
        closeDialog();
    });

    confirmBtn?.addEventListener('click', () => {
        if (!pendingForm) {
            closeDialog();
            return;
        }

        const form = pendingForm;
        pendingForm = null;
        form.dataset.confirmReady = '1';
        dialog.close();
        form.requestSubmit();
    });

    dialog.addEventListener('cancel', () => {
        pendingForm = null;
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            closeDialog();
        }
    });
}
