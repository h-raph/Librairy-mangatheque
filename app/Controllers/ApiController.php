<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\OeuvreModel;
use App\Services\AniList;
use RuntimeException;

/** Endpoint JSON utilisé par la recherche de la page d'ajout (ajouter.js). */
final class ApiController extends Controller
{
    public function recherche(): void
    {
        $terme = trim((string) ($_GET['q'] ?? ''));

        if (mb_strlen($terme) < 2) {
            $this->json(['resultats' => []]);
        }

        try {
            $resultats = (new AniList())->rechercher($terme);
        } catch (RuntimeException $erreur) {
            $this->json(['erreur' => $erreur->getMessage()], 502);
        }

        // Signale les œuvres déjà présentes dans la bibliothèque
        $existantes = (new OeuvreModel())->idsParAnilist(array_column($resultats, 'anilist_id'));

        $resultats = array_map(fn (array $r) => $r + [
            'oeuvre_id'      => $existantes[$r['anilist_id']] ?? null,
            'type_libelle'   => libelle(TYPES, $r['type']),
            'statut_libelle' => libelle(STATUTS_PUBLICATION, $r['statut_publication']),
            'genres_fr'      => array_map('genre_fr', $r['genres']),
        ], $resultats);

        $this->json(['resultats' => $resultats]);
    }
}
