<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\OeuvreModel;
use App\Services\AniList;
use RuntimeException;

/** Fiche d'une œuvre et actions dessus (modifier, +1, physique, actualiser, supprimer). */
final class OeuvreController extends Controller
{
    private OeuvreModel $modele;

    public function __construct()
    {
        $this->modele = new OeuvreModel();
    }

    public function fiche(int $id): void
    {
        $oeuvre = $this->trouverOuRediriger($id);

        $this->render('oeuvre/fiche', [
            'titrePage' => $oeuvre['titre'],
            'scripts'   => ['assets/js/favori.js'],
            'oeuvre'    => $oeuvre,
        ]);
    }

    public function action(int $id): void
    {
        Session::csrfVerifier();
        $oeuvre = $this->trouverOuRediriger($id);

        // On n'avance que le compteur affiché : l'autre garde sa valeur si on rebascule plus tard
        $colonneProgression = $oeuvre['physique'] ? 'volume_actuel' : 'chapitre_actuel';

        switch ($_POST['action'] ?? '') {
            case 'modifier':
                $this->modele->modifier($id, [
                    'titre'             => trim((string) ($_POST['titre'] ?? '')) ?: $oeuvre['titre'],
                    'type'              => isset(TYPES[$_POST['type'] ?? '']) ? $_POST['type'] : $oeuvre['type'],
                    'statut_lecture'    => isset(STATUTS_LECTURE[$_POST['statut_lecture'] ?? '']) ? $_POST['statut_lecture'] : $oeuvre['statut_lecture'],
                    $colonneProgression => max(0, (int) ($_POST[$colonneProgression] ?? 0)),
                    'lien'              => filter_var(trim((string) ($_POST['lien'] ?? '')), FILTER_VALIDATE_URL) ?: null,
                ]);
                Session::flash('succes', 'Lecture mise à jour.');
                break;

            case 'progression_suivante':
                $suivant = $oeuvre[$colonneProgression] + 1;
                $this->modele->modifier($id, [$colonneProgression => $suivant]);
                Session::flash('succes', ($oeuvre['physique'] ? 'Volume ' : 'Chapitre ') . $suivant . ' enregistré.');
                break;

            case 'basculer_physique':
                $this->modele->modifier($id, ['physique' => $oeuvre['physique'] ? 0 : 1]);
                Session::flash('succes', $oeuvre['physique'] ? 'Œuvre retirée du physique : suivi par chapitre.' : 'Œuvre en physique : suivi par volume.');
                break;

            case 'synchroniser':
                $this->synchroniser($oeuvre);
                break;

            case 'supprimer':
                $this->modele->supprimer($id);
                Session::flash('succes', "« {$oeuvre['titre']} » a été supprimé.");
                redirection('/');
        }

        redirection('/manga/' . $id);
    }

    /** Recharge les informations depuis AniList (bouton « Actualiser »). */
    private function synchroniser(array $oeuvre): void
    {
        if (!$oeuvre['anilist_id']) {
            return;
        }

        $anilist = new AniList();
        try {
            $media = $anilist->media((int) $oeuvre['anilist_id'], true);
            if (!$media) {
                return;
            }
            $this->modele->modifier($oeuvre['id'], [
                'titre_alternatif'   => $media['titre_alternatif'],
                'resume'             => $media['resume'],
                'cover_url'          => $media['cover_url'],
                'cover_locale'       => $anilist->telechargerCover($media['cover_url'], $media['anilist_id']) ?? $oeuvre['cover_locale'],
                'statut_publication' => $media['statut_publication'],
                'chapitres_total'    => $media['chapitres_total'],
                'volumes_total'      => $media['volumes_total'],
                'annee'              => $media['annee'],
                'anilist_synchro_le' => date('Y-m-d H:i:s'),
            ]);
            $this->modele->synchroniserGenres($oeuvre['id'], $media['genres']);
            Session::flash('succes', 'Informations mises à jour depuis AniList.');
        } catch (RuntimeException $erreur) {
            Session::flash('erreur', $erreur->getMessage());
        }
    }

    private function trouverOuRediriger(int $id): array
    {
        $oeuvre = $this->modele->trouver($id);
        if (!$oeuvre) {
            Session::flash('erreur', 'Œuvre introuvable.');
            redirection('/');
        }
        return $oeuvre;
    }
}
