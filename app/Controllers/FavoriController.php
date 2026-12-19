<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\OeuvreModel;

/** Ajoute / retire une œuvre des favoris (JSON avec JavaScript, redirection sans). */
final class FavoriController extends Controller
{
    public function basculer(): void
    {
        Session::csrfVerifier();

        $favori = (new OeuvreModel())->basculerFavori((int) ($_POST['id'] ?? 0));

        // Appel depuis favori.js : réponse JSON, pas de rechargement
        if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            $this->json(['favori' => $favori], $favori === null ? 404 : 200);
        }

        // Sans JavaScript : retour à la page d'origine (uniquement une page du site)
        $retour = (string) ($_POST['retour'] ?? '');
        redirection(preg_match('#^/(?!/)[^\s]*$#', $retour) ? $retour : '/');
    }
}
