(() => {
    const password = document.getElementById('senha');
    const toggle = document.querySelector('.password-toggle');
    if (password && toggle) {
        toggle.hidden = false;
        toggle.addEventListener('click', () => {
            const visible = password.type === 'password';
            password.type = visible ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', String(visible));
            toggle.textContent = visible ? 'Ocultar senha' : 'Mostrar senha';
        });
    }

    const dialog = document.querySelector('.delete-dialog');
    if (!dialog || typeof dialog.showModal !== 'function') return;
    const cancel = dialog.querySelector('[data-delete-cancel]');
    const confirmButton = dialog.querySelector('[data-delete-confirm]');
    let form = null;
    let opener = null;
    document.querySelectorAll('[data-confirm-delete]').forEach((element) => {
        element.removeAttribute('onsubmit');
        element.addEventListener('submit', (event) => {
            event.preventDefault();
            form = element;
            opener = document.activeElement;
            dialog.querySelector('[data-delete-name]').textContent = element.dataset.nome;
            dialog.querySelector('[data-delete-serial]').textContent = element.dataset.serie;
            dialog.showModal();
            cancel.focus();
        });
    });
    cancel.addEventListener('click', () => dialog.close());
    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            event.preventDefault();
            dialog.close();
        } else if (event.key === 'Tab') {
            if (event.shiftKey && document.activeElement === cancel) {
                event.preventDefault();
                confirmButton.focus();
            } else if (!event.shiftKey && document.activeElement === confirmButton) {
                event.preventDefault();
                cancel.focus();
            }
        }
    });
    dialog.addEventListener('close', () => { if (opener) opener.focus(); });
    confirmButton.addEventListener('click', () => { if (form) form.submit(); });
})();
