<?php

declare(strict_types=1);

/** Dossier racine du projet (celui qui contient app/, config/ et public/). */
define('RACINE', dirname(__DIR__));

/** Dossier accessible depuis le navigateur (css, js, images, covers). */
define('DOSSIER_PUBLIC', RACINE . '/public');

// Chargement automatique des classes : App\Core\Router → app/Core/Router.php
spl_autoload_register(function (string $classe): void {
    if (!str_starts_with($classe, 'App\\')) {
        return;
    }
    $fichier = __DIR__ . '/' . str_replace('\\', '/', substr($classe, 4)) . '.php';
    if (is_file($fichier)) {
        require $fichier;
    }
});

require __DIR__ . '/helpers.php';

session_start();
