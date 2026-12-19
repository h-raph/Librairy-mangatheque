<?php

namespace App\Services;

use App\Models\CacheModel;
use RuntimeException;

/** Tout ce qui parle à l'API AniList (GraphQL), avec mise en cache en base. */
final class AniList
{
    /** Champs GraphQL demandés pour chaque œuvre. */
    private const CHAMPS = '
        id
        title { romaji english native }
        description(asHtml: false)
        coverImage { extraLarge large }
        genres
        status
        countryOfOrigin
        chapters
        volumes
        startDate { year }
    ';

    private array $config;
    private CacheModel $cache;

    public function __construct()
    {
        $this->config = config()['anilist'];
        $this->cache = new CacheModel();
    }

    /** Recherche des œuvres par titre (résultats normalisés). */
    public function rechercher(string $terme): array
    {
        $cle = 'recherche:' . md5(mb_strtolower(trim($terme)));
        $medias = $this->cache->lire($cle, $this->config['cache_recherche']);

        if ($medias === null) {
            $query = 'query ($search: String) {
                Page(perPage: 10) {
                    media(search: $search, type: MANGA, sort: SEARCH_MATCH) {' . self::CHAMPS . '}
                }
            }';
            $medias = $this->requete($query, ['search' => $terme])['Page']['media'] ?? [];

            $this->cache->ecrire($cle, $medias);
            // Chaque fiche est aussi mise en cache : l'ajout ne refera pas d'appel
            foreach ($medias as $media) {
                $this->cache->ecrire('media:' . $media['id'], $media);
            }
        }

        return array_map([$this, 'normaliser'], $medias);
    }

    /** Récupère une œuvre par son id AniList (normalisée), ou null si elle n'existe pas. */
    public function media(int $id, bool $forcer = false): ?array
    {
        $cle = 'media:' . $id;
        $media = $forcer ? null : $this->cache->lire($cle, $this->config['cache_media']);

        if ($media === null) {
            $query = 'query ($id: Int) { Media(id: $id, type: MANGA) {' . self::CHAMPS . '} }';
            $media = $this->requete($query, ['id' => $id])['Media'] ?? null;

            if ($media === null) {
                return null;
            }
            $this->cache->ecrire($cle, $media);
        }

        return $this->normaliser($media);
    }

    /**
     * Télécharge la cover dans public/assets/covers pour ne plus dépendre du CDN d'AniList.
     * Retourne le chemin enregistré en base (ex. "assets/covers/30013.jpg"), ou null en cas d'échec.
     */
    public function telechargerCover(?string $url, int $anilistId): ?string
    {
        if (!$url) {
            return null;
        }

        $dossier = DOSSIER_PUBLIC . '/assets/covers';
        if (!is_dir($dossier) && !mkdir($dossier, 0775, true)) {
            return null;
        }

        $extension = strtolower(pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION)) ?: 'jpg';
        $fichier = $anilistId . '.' . $extension;

        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15, CURLOPT_FOLLOWLOCATION => true]);
        $image = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($image === false || $code !== 200 || file_put_contents("$dossier/$fichier", $image) === false) {
            return null;
        }

        return 'assets/covers/' . $fichier;
    }

    private function requete(string $query, array $variables = []): array
    {
        $ch = curl_init($this->config['endpoint']);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Accept: application/json'],
            CURLOPT_POSTFIELDS     => json_encode(['query' => $query, 'variables' => $variables]),
        ]);

        $reponse = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($reponse === false) {
            throw new RuntimeException('AniList est injoignable : ' . curl_error($ch));
        }
        if ($code === 429) {
            throw new RuntimeException('Trop de requêtes vers AniList, réessaie dans une minute.');
        }

        $json = json_decode($reponse, true);

        // AniList répond 404 avec data.Media = null quand l'id n'existe pas
        if ($code === 404 && array_key_exists('data', $json ?? [])) {
            return $json['data'] ?? [];
        }
        if ($code !== 200 || !isset($json['data'])) {
            throw new RuntimeException($json['errors'][0]['message'] ?? "Erreur AniList (HTTP $code).");
        }

        return $json['data'];
    }

    /** Convertit une réponse AniList au format des colonnes de la table oeuvres. */
    private function normaliser(array $media): array
    {
        $titres = $media['title'];
        $titre = $titres['english'] ?: $titres['romaji'];
        $alternatif = $titres['romaji'] !== $titre ? $titres['romaji'] : $titres['native'];

        return [
            'anilist_id'         => $media['id'],
            'titre'              => $titre,
            'titre_alternatif'   => $alternatif,
            'type'               => match ($media['countryOfOrigin'] ?? 'JP') {
                'KR'             => 'manhwa',
                'CN', 'TW', 'HK' => 'manhua',
                default          => 'manga',
            },
            'resume'             => $this->nettoyerResume($media['description'] ?? ''),
            'cover_url'          => $media['coverImage']['extraLarge'] ?? $media['coverImage']['large'] ?? null,
            'statut_publication' => $media['status'] ?? null,
            'chapitres_total'    => $media['chapters'] ?? null,
            'volumes_total'      => $media['volumes'] ?? null,
            'annee'              => $media['startDate']['year'] ?? null,
            'genres'             => $media['genres'] ?? [],
        ];
    }

    private function nettoyerResume(string $texte): string
    {
        $texte = preg_replace('/<br\s*\/?>/i', "\n", $texte);
        $texte = html_entity_decode(strip_tags($texte), ENT_QUOTES, 'UTF-8');

        return trim(preg_replace("/\n{3,}/", "\n\n", $texte));
    }
}
