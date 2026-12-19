<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\OeuvreModel;

/** Page d'accueil : la bibliothèque avec ses filtres. */
final class BibliothequeController extends Controller
{
    public function index(): void
    {
        $filtres = [
            'q'        => trim((string) ($_GET['q'] ?? '')),
            'genres'   => array_values(array_filter((array) ($_GET['genres'] ?? []), 'is_string')),
            'type'     => array_key_exists($_GET['type'] ?? '', TYPES) ? $_GET['type'] : '',
            'statut'   => array_key_exists($_GET['statut'] ?? '', STATUTS_LECTURE) ? $_GET['statut'] : '',
            'favoris'  => !empty($_GET['favoris']),
            'physique' => !empty($_GET['physique']),
            'tri'      => array_key_exists($_GET['tri'] ?? '', TRIS) ? $_GET['tri'] : 'az',
        ];

        $modele = new OeuvreModel();
        $nbFiltres = (int) ($filtres['q'] !== '') + count($filtres['genres']) + (int) ($filtres['type'] !== '')
            + (int) ($filtres['statut'] !== '') + (int) $filtres['favoris'] + (int) $filtres['physique'];

        $this->render('bibliotheque/index', [
            'titrePage'   => 'Bibliothèque',
            'pageActive'  => 'bibliotheque',
            'scripts'     => ['assets/js/filtres.js', 'assets/js/favori.js'],
            'filtres'     => $filtres,
            'oeuvres'     => $modele->lister($filtres),
            'genres'      => $modele->genresUtilises(),
            'nbFiltres'   => $nbFiltres,
            'filtreActif' => $nbFiltres > 0,
        ]);
    }
}
