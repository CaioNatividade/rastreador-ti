(() => {
    const navigation = document.getElementById('navegacao-principal');
    const openButton = document.querySelector('.menu-toggle');
    const closeButton = document.querySelector('.menu-close');
    if (!navigation || !openButton || !closeButton) return;
    document.documentElement.classList.add('js-navigation');
    function setOpen(open, restoreFocus = false) {
        navigation.classList.toggle('is-open', open);
        openButton.setAttribute('aria-expanded', String(open));
        openButton.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu');
        if (open) closeButton.focus();
        else if (restoreFocus) openButton.focus();
    }
    openButton.addEventListener('click', () => setOpen(!navigation.classList.contains('is-open')));
    closeButton.addEventListener('click', () => setOpen(false, true));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navigation.classList.contains('is-open')) setOpen(false, true);
    });
    window.matchMedia('(min-width: 768px)').addEventListener('change', (event) => {
        if (event.matches) setOpen(false);
    });
})();
