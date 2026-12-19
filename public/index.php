<?php

/**
 * Contrôleur frontal : toutes les pages passent par ce fichier.
 * Le routeur choisit le contrôleur à appeler selon l'adresse demandée.
 */

declare(strict_types=1);

// Serveur intégré de PHP (php -S) : les fichiers existants (css, js, covers) sont servis directement
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) {
    return false;
}

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Controllers\AjoutController;
use App\Controllers\ApiController;
use App\Controllers\BibliothequeController;
use App\Controllers\FavoriController;
use App\Controllers\OeuvreController;
use App\Core\Router;

$router = new Router();

$router->get('/', [BibliothequeController::class, 'index']);
$router->get('/ajouter', [AjoutController::class, 'formulaire']);
$router->post('/ajouter', [AjoutController::class, 'enregistrer']);
$router->get('/manga/{id}', [OeuvreController::class, 'fiche']);
$router->post('/manga/{id}', [OeuvreController::class, 'action']);
$router->post('/favori', [FavoriController::class, 'basculer']);
$router->get('/api/recherche', [ApiController::class, 'recherche']);

// Anciennes adresses (favoris du navigateur, liens déjà partagés)
$router->get('/index.php', fn () => redirection('/'));
$router->get('/ajouter.php', fn () => redirection('/ajouter'));
$router->get('/manga.php', fn () => redirection('/manga/' . (int) ($_GET['id'] ?? 0)));

$router->dispatch();
