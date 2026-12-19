<?php
/** @var string $titrePage */
/** @var string $pageActive */
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titrePage) ?> · MangaThèque</title>
    <link rel="icon" href="<?= e(asset('assets/img/placeholder.svg')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Nunito:wght@400;600;700;800&family=Caveat:wght@600&display=swap">
    <link rel="stylesheet" href="<?= e(asset('assets/css/main.css')) ?>">
    <!-- thème nuit / clair : avant le reste pour éviter un flash de la mauvaise couleur -->
    <script src="<?= e(asset('assets/js/theme.js')) ?>"></script>
</head>
<body class="l-page" data-base="<?= e(base_url()) ?>">
    <!-- ciel étoilé en fond, thème nuit seulement (étoiles placées par Sass dans module/_ciel.scss) -->
    <div class="ciel" aria-hidden="true">
        <span class="ciel__etoiles ciel__etoiles--1"></span>
        <span class="ciel__etoiles ciel__etoiles--2"></span>
        <span class="ciel__etoiles ciel__etoiles--3"></span>
        <span class="ciel__filante"></span>
        <span class="ciel__filante ciel__filante--2"></span>
    </div>

    <!-- Symboles réutilisés (feuille et chat du portfolio) -->
    <svg width="0" height="0" style="position:absolute" aria-hidden="true">
        <symbol id="feuille" viewBox="0 0 40 40">
            <path d="M20 2C32 8 38 20 20 38 2 20 8 8 20 2z" fill="currentColor"/>
            <path d="M20 8V38M20 20l7-6M20 26l-7-6" stroke="rgba(0,0,0,.28)" stroke-width="1.6" fill="none" stroke-linecap="round"/>
        </symbol>
        <symbol id="chat" viewBox="0 0 100 90">
            <path class="chat__queue" d="M80 80C100 80 102 50 88 46" fill="none" stroke="currentColor" stroke-width="8" stroke-linecap="round"/>
            <path d="M18 84C12 52 28 38 50 38s38 14 32 46z" fill="currentColor"/>
            <path d="M28 26 30 6 45 17h10L70 6l2 20c2 14-10 24-22 24S26 40 28 26z" fill="currentColor"/>
            <ellipse class="chat__oeil" cx="40" cy="30" rx="3.2" ry="4.2" fill="#f2b36b"/>
            <ellipse class="chat__oeil" cx="60" cy="30" rx="3.2" ry="4.2" fill="#f2b36b"/>
            <path d="M47 37h6l-3 3.4z" fill="#f5a0b5"/>
        </symbol>
    </svg>

    <header class="l-header header" data-entete>
        <div class="l-container header__inner">
            <a class="header__logo" href="<?= e(url('/')) ?>">
                <svg class="header__feuille" aria-hidden="true"><use href="#feuille"/></svg>
                <span class="header__nom">Manga<span class="header__logo-accent">Thèque.</span></span>
            </a>
            <nav class="nav" aria-label="Navigation principale">
                <a class="nav__lien <?= $pageActive === 'bibliotheque' ? 'is-active' : '' ?>" href="<?= e(url('/')) ?>">Bibliothèque</a>
                <a class="nav__lien nav__lien--externe" href="https://portfolio-two-zeta-45.vercel.app/index.html" target="_blank" rel="noopener" aria-label="Portfolio (s'ouvre dans un nouvel onglet)">Portfolio<span class="nav__fleche" aria-hidden="true">↗</span></a>
                <a class="nav__lien nav__lien--cta <?= $pageActive === 'ajouter' ? 'is-active' : '' ?>" href="<?= e(url('ajouter')) ?>">+ Ajouter</a>
            </nav>
            <!-- bouton soleil / lune : bascule entre le thème nuit et le thème clair (theme.js) -->
            <button class="theme-bouton" type="button" data-theme-bouton aria-pressed="false" aria-label="Passer au thème clair">
                <svg class="theme-bouton__soleil" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="4.5"/>
                    <path d="M12 1.5v3M12 19.5v3M1.5 12h3M19.5 12h3M4.6 4.6l2.1 2.1M17.3 17.3l2.1 2.1M4.6 19.4l2.1-2.1M17.3 6.7l2.1-2.1"/>
                </svg>
                <svg class="theme-bouton__lune" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5z"/>
                </svg>
            </button>
        </div>
    </header>

    <main class="l-main l-container">
        <?php foreach (App\Core\Session::flashs() as $flash): ?>
            <p class="alerte alerte--<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></p>
        <?php endforeach; ?>
