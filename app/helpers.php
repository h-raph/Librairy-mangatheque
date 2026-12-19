<?php

/* ---------- Listes de valeurs ---------- */

const TYPES = [
    'manga'  => 'Manga',
    'manhwa' => 'Manhwa',
    'manhua' => 'Manhua',
];

const STATUTS_LECTURE = [
    'en_cours'  => 'En cours',
    'a_lire'    => 'À lire',
    'termine'   => 'Terminé',
    'en_pause'  => 'En pause',
    'abandonne' => 'Abandonné',
];

const STATUTS_PUBLICATION = [
    'FINISHED'         => 'Terminé',
    'RELEASING'        => 'En cours de parution',
    'NOT_YET_RELEASED' => 'À paraître',
    'CANCELLED'        => 'Annulé',
    'HIATUS'           => 'En pause',
];

const TRIS = [
    'az'     => 'A → Z',
    'za'     => 'Z → A',
    'recent' => 'Plus récent',
    'ancien' => 'Plus ancien',
];

const GENRES_FR = [
    'Action'        => 'Action',
    'Adventure'     => 'Aventure',
    'Comedy'        => 'Comédie',
    'Drama'         => 'Drame',
    'Ecchi'         => 'Ecchi',
    'Fantasy'       => 'Fantasy',
    'Horror'        => 'Horreur',
    'Mahou Shoujo'  => 'Magical girl',
    'Mecha'         => 'Mecha',
    'Music'         => 'Musique',
    'Mystery'       => 'Mystère',
    'Psychological' => 'Psychologique',
    'Romance'       => 'Romance',
    'Sci-Fi'        => 'Science-fiction',
    'Slice of Life' => 'Tranche de vie',
    'Sports'        => 'Sport',
    'Supernatural'  => 'Surnaturel',
    'Thriller'      => 'Thriller',
];

function config(): array
{
    static $config = null;
    return $config ??= require RACINE . '/config/config.php';
}

/* ---------- Adresses ---------- */

/**
 * Préfixe des adresses du site : "" à la racine d'un domaine (alwaysdata, php -S),
 * "/mon-dossier" si le projet est dans un sous-dossier de MAMP.
 */
function base_url(): string
{
    static $base = null;

    if ($base === null) {
        $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
        $base = preg_replace('#/public$#', '', $base);
    }

    return $base;
}

/** Adresse complète d'une page ou d'un fichier du site : url('manga/12') → /manga/12 */
function url(string $chemin = ''): string
{
    return base_url() . '/' . ltrim($chemin, '/');
}

/** Chemin demandé, sans le préfixe du site : "/", "/ajouter", "/manga/12"… */
function chemin_courant(): string
{
    $chemin = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

    if (base_url() !== '' && str_starts_with($chemin, base_url())) {
        $chemin = substr($chemin, strlen(base_url()));
    }
    $chemin = preg_replace('#^/public(?=/|$)#', '', $chemin);

    return '/' . trim($chemin, '/');
}

/** Ajoute la date de modification du fichier à son URL pour que le navigateur recharge les nouvelles versions. */
function asset(string $chemin): string
{
    $fichier = DOSSIER_PUBLIC . '/' . ltrim($chemin, '/');
    return url($chemin) . (is_file($fichier) ? '?v=' . filemtime($fichier) : '');
}

/** Redirige vers une page du site (chemin sans préfixe, ex. "/manga/12"). */
function redirection(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

/** Chemin du fichier d'une vue : vue('partials/carte') → app/Views/partials/carte.php */
function vue(string $nom): string
{
    return RACINE . '/app/Views/' . $nom . '.php';
}

/* ---------- Affichage ---------- */

/** Échappe une valeur pour l'affichage HTML. */
function e(?string $valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}

function libelle(array $liste, ?string $cle): string
{
    return $liste[$cle] ?? (string) $cle;
}

function genre_fr(string $genre): string
{
    return GENRES_FR[$genre] ?? $genre;
}

/** Transforme une valeur (ex. "en_cours") en modificateur BEM ("en-cours"). */
function modificateur(string $valeur): string
{
    return str_replace('_', '-', strtolower($valeur));
}

/** Avancement de lecture : en volumes si l'œuvre est possédée en physique, sinon en chapitres. */
function progression(array $oeuvre, bool $court = false): string
{
    [$libelle, $abrege, $actuel, $total] = $oeuvre['physique']
        ? ['Volume', 'Vol.', $oeuvre['volume_actuel'], $oeuvre['volumes_total']]
        : ['Chapitre', 'Ch.', $oeuvre['chapitre_actuel'], $oeuvre['chapitres_total']];

    return ($court ? $abrege : $libelle) . ' ' . (int) $actuel . ($total ? ' / ' . (int) $total : '');
}

/** Cover locale si le fichier existe, sinon celle d'AniList, sinon l'image par défaut. */
function cover(array $oeuvre): string
{
    if ($oeuvre['cover_locale'] && is_file(DOSSIER_PUBLIC . '/' . $oeuvre['cover_locale'])) {
        return url($oeuvre['cover_locale']);
    }

    return $oeuvre['cover_url'] ?: url('assets/img/placeholder.svg');
}

/** Champ caché du jeton CSRF, à placer dans chaque formulaire POST. */
function csrf_champ(): string
{
    return '<input type="hidden" name="csrf" value="' . App\Core\Session::csrfToken() . '">';
}
