<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\OeuvreModel;
use App\Services\AniList;
use RuntimeException;

/** Ajout d'une lecture : recherche AniList ou saisie manuelle. */
final class AjoutController extends Controller
{
    private const VALEURS_DEFAUT = [
        'anilist_id'      => '',
        'titre'           => '',
        'type'            => 'manga',
        'statut_lecture'  => 'en_cours',
        'chapitre_actuel' => 0,
        'physique'        => 0,
        'volume_actuel'   => 0,
        'lien'            => '',
        'resume'          => '',
        'cover_url'       => '',
    ];

    public function formulaire(): void
    {
        $this->afficher(self::VALEURS_DEFAUT, []);
    }

    public function enregistrer(): void
    {
        Session::csrfVerifier();

        $valeurs = array_map(fn ($v) => is_string($v) ? trim($v) : '', array_intersect_key($_POST, self::VALEURS_DEFAUT))
            + self::VALEURS_DEFAUT;
        $valeurs['chapitre_actuel'] = max(0, (int) $valeurs['chapitre_actuel']);
        $valeurs['volume_actuel'] = max(0, (int) $valeurs['volume_actuel']);
        $valeurs['physique'] = $valeurs['physique'] ? 1 : 0;
        $anilistId = (int) $valeurs['anilist_id'];

        $erreurs = $this->valider($valeurs, $anilistId);
        $modele = new OeuvreModel();
        $anilist = new AniList();
        $media = null;

        if ($anilistId && !$erreurs) {
            $existante = $modele->idsParAnilist([$anilistId]);
            if ($existante) {
                Session::flash('info', 'Cette œuvre est déjà dans ta bibliothèque.');
                redirection('/manga/' . $existante[$anilistId]);
            }

            try {
                $media = $anilist->media($anilistId);
                if ($media === null) {
                    $erreurs[] = 'Œuvre introuvable sur AniList.';
                }
            } catch (RuntimeException $erreur) {
                $erreurs[] = $erreur->getMessage();
            }
        }

        if ($erreurs) {
            $this->afficher($valeurs, $erreurs);
            return;
        }

        $oeuvre = [
            'titre'           => $valeurs['titre'],
            'type'            => $valeurs['type'],
            'statut_lecture'  => $valeurs['statut_lecture'],
            'chapitre_actuel' => $valeurs['chapitre_actuel'],
            'physique'        => $valeurs['physique'],
            'volume_actuel'   => $valeurs['volume_actuel'],
            'lien'            => $valeurs['lien'] ?: null,
            'resume'          => $valeurs['resume'] ?: null,
            'cover_url'       => $valeurs['cover_url'] ?: null,
        ];
        $genres = [];

        if ($media) {
            $genres = $media['genres'];
            $oeuvre = [
                'titre'              => $valeurs['titre'] ?: $media['titre'],
                'anilist_id'         => $media['anilist_id'],
                'titre_alternatif'   => $media['titre_alternatif'],
                'resume'             => $media['resume'],
                'cover_url'          => $media['cover_url'],
                'cover_locale'       => $anilist->telechargerCover($media['cover_url'], $media['anilist_id']),
                'statut_publication' => $media['statut_publication'],
                'chapitres_total'    => $media['chapitres_total'],
                'volumes_total'      => $media['volumes_total'],
                'annee'              => $media['annee'],
                'anilist_synchro_le' => date('Y-m-d H:i:s'),
            ] + $oeuvre;
        }

        $id = $modele->creer($oeuvre, $genres);
        Session::flash('succes', "« {$oeuvre['titre']} » a été ajouté à ta bibliothèque.");
        redirection('/manga/' . $id);
    }

    private function valider(array $valeurs, int $anilistId): array
    {
        $erreurs = [];

        if (!isset(TYPES[$valeurs['type']])) {
            $erreurs[] = 'Type invalide.';
        }
        if (!isset(STATUTS_LECTURE[$valeurs['statut_lecture']])) {
            $erreurs[] = 'Statut de lecture invalide.';
        }
        if ($valeurs['lien'] !== '' && !filter_var($valeurs['lien'], FILTER_VALIDATE_URL)) {
            $erreurs[] = 'Le lien de lecture doit être une URL valide.';
        }
        if ($valeurs['cover_url'] !== '' && !filter_var($valeurs['cover_url'], FILTER_VALIDATE_URL)) {
            $erreurs[] = "L'URL de la cover doit être une URL valide.";
        }
        if (!$anilistId && $valeurs['titre'] === '') {
            $erreurs[] = 'Choisis une œuvre AniList ou saisis au moins un titre.';
        }

        return $erreurs;
    }

    private function afficher(array $valeurs, array $erreurs): void
    {
        $this->render('ajout/formulaire', [
            'titrePage'  => 'Ajouter une lecture',
            'pageActive' => 'ajouter',
            'scripts'    => ['assets/js/ajouter.js'],
            'valeurs'    => $valeurs,
            'erreurs'    => $erreurs,
        ]);
    }
}
