const storageKey = 'rota-theme';

function applyTheme(theme) {
    const dark = theme === 'dark';
    document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');

    const button = document.querySelector('[data-theme-toggle]');
    if (!button) {
        return;
    }

    const label = dark ? 'Ativar tema claro' : 'Ativar tema escuro';
    button.setAttribute('aria-pressed', dark ? 'true' : 'false');
    button.setAttribute('aria-label', label);
    button.setAttribute('title', label);
}

function savedTheme() {
    try {
        return localStorage.getItem(storageKey) === 'dark' ? 'dark' : 'light';
    } catch {
        return 'light';
    }
}

applyTheme(savedTheme());

document.querySelector('[data-theme-toggle]')?.addEventListener('click', () => {
    const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';

    try {
        localStorage.setItem(storageKey, next);
    } catch {
        // O botão ainda troca o tema nesta visita.
    }

    applyTheme(next);
});
