// Thème « nuit » (par défaut) ou « clair », repris du portfolio.
// Chargé dans le <head> SANS defer : le thème est posé avant le premier affichage (pas de flash).
// Le choix est gardé dans localStorage.
(() => {
    const CLE = 'mangatheque-theme';
    const racine = document.documentElement;

    let enregistre = null;
    try { enregistre = localStorage.getItem(CLE); } catch (e) { /* navigation privée */ }
    if (enregistre === 'clair') racine.dataset.theme = 'clair';

    const themeActuel = () => (racine.dataset.theme === 'clair' ? 'clair' : 'nuit');

    function majBoutons() {
        const clair = themeActuel() === 'clair';
        document.querySelectorAll('[data-theme-bouton]').forEach((bouton) => {
            bouton.setAttribute('aria-pressed', String(clair));
            bouton.setAttribute('aria-label', clair ? 'Passer au thème nuit' : 'Passer au thème clair');
            bouton.title = clair ? 'Thème nuit' : 'Thème clair';
        });
    }

    function appliquer(theme) {
        // fondu doux des couleurs pendant le changement
        racine.classList.add('theme-bascule');
        if (theme === 'clair') racine.dataset.theme = 'clair';
        else delete racine.dataset.theme;
        try { localStorage.setItem(CLE, theme); } catch (e) { }
        majBoutons();
        clearTimeout(appliquer.t);
        appliquer.t = setTimeout(() => racine.classList.remove('theme-bascule'), 600);
    }

    document.addEventListener('DOMContentLoaded', () => {
        majBoutons();
        document.querySelectorAll('[data-theme-bouton]').forEach((bouton) => {
            bouton.addEventListener('click', () => appliquer(themeActuel() === 'clair' ? 'nuit' : 'clair'));
        });

        // l'en-tête devient flouté dès qu'on a un peu défilé
        const entete = document.querySelector('[data-entete]');
        if (entete) {
            const maj = () => entete.classList.toggle('est-defile', scrollY > 10);
            maj();
            addEventListener('scroll', maj, { passive: true });
        }
    });
})();
