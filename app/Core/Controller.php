<?php

namespace App\Core;

/** Base commune des contrôleurs : affichage des vues et réponses JSON. */
abstract class Controller
{
    /**
     * Affiche une vue entourée de l'en-tête et du pied de page.
     * Les clés de $donnees deviennent des variables dans la vue ($titrePage, $oeuvre…).
     */
    protected function render(string $vue, array $donnees = []): void
    {
        $donnees += ['titrePage' => 'MangaThèque', 'pageActive' => '', 'scripts' => []];
        extract($donnees);

        require vue('layout/header');
        require vue($vue);
        require vue('layout/footer');
    }

    protected function json(array $donnees, int $code = 200): never
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
