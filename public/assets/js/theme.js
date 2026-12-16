// Chargé dans <head> sans "defer" : applique le thème mémorisé avant le premier affichage
(() => {
    const root = document.documentElement;
    const systemDark = window.matchMedia('(prefers-color-scheme: dark)');

    let saved = null;
    try {
        saved = localStorage.getItem('theme');
    } catch {
        // Stockage bloqué : on suit le thème du système
    }

    if (saved === 'light' || saved === 'dark') {
        root.dataset.theme = saved;
    }

    const isDark = () => (root.dataset.theme ?? (systemDark.matches ? 'dark' : 'light')) === 'dark';

    document.addEventListener('DOMContentLoaded', () => {
        const button = document.querySelector('.theme-toggle');

        if (!button) {
            return;
        }

        const refresh = () => button.setAttribute('aria-pressed', String(isDark()));

        button.hidden = false;
        refresh();
        systemDark.addEventListener('change', refresh);

        button.addEventListener('click', () => {
            root.dataset.theme = isDark() ? 'light' : 'dark';
            refresh();

            try {
                localStorage.setItem('theme', root.dataset.theme);
            } catch {
                // Le choix vaut alors seulement pour la page en cours
            }
        });
    });
})();
