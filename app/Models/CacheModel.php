<?php

namespace App\Models;

use App\Core\Database;
use PDO;

/** Cache des réponses AniList (table anilist_cache). */
final class CacheModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::get();
    }

    /** Données en cache si elles ont moins de $ttl secondes, sinon null. */
    public function lire(string $cle, int $ttl): mixed
    {
        $requete = $this->db->prepare(
            'SELECT donnees FROM anilist_cache WHERE cle = ? AND cree_le > (NOW() - INTERVAL ? SECOND)'
        );
        $requete->execute([$cle, $ttl]);
        $donnees = $requete->fetchColumn();

        return $donnees === false ? null : json_decode($donnees, true);
    }

    public function ecrire(string $cle, mixed $donnees): void
    {
        $this->db->prepare(
            'INSERT INTO anilist_cache (cle, donnees, cree_le) VALUES (?, ?, NOW())
             ON DUPLICATE KEY UPDATE donnees = VALUES(donnees), cree_le = NOW()'
        )->execute([$cle, json_encode($donnees, JSON_UNESCAPED_UNICODE)]);
    }
}
