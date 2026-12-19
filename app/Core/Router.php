<?php

namespace App\Core;

use App\Controllers\ErreurController;

/**
 * Associe une adresse à un contrôleur.
 * {id} dans un chemin capture un nombre, transmis à la méthode : '/manga/{id}' → fiche(int $id)
 */
final class Router
{
    private array $routes = [];

    public function get(string $chemin, callable|array $action): void
    {
        $this->ajouter('GET', $chemin, $action);
    }

    public function post(string $chemin, callable|array $action): void
    {
        $this->ajouter('POST', $chemin, $action);
    }

    private function ajouter(string $methode, string $chemin, callable|array $action): void
    {
        $motif = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', str_replace('.', '\.', $chemin)) . '$#';
        $this->routes[] = [$methode, $motif, $action];
    }

    public function dispatch(): void
    {
        $methode = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $chemin = chemin_courant();
        $mauvaiseMethode = false;

        foreach ($this->routes as [$methodeRoute, $motif, $action]) {
            if (!preg_match($motif, $chemin, $correspondances)) {
                continue;
            }
            if ($methodeRoute !== $methode) {
                $mauvaiseMethode = true;
                continue;
            }

            // Garde uniquement les paramètres nommés ({id} → ['id' => 12])
            $parametres = array_map('intval', array_filter($correspondances, 'is_string', ARRAY_FILTER_USE_KEY));

            if (is_array($action)) {
                [$classe, $methodeControleur] = $action;
                (new $classe())->$methodeControleur(...$parametres);
            } else {
                $action(...$parametres);
            }
            return;
        }

        if ($mauvaiseMethode) {
            redirection($chemin);
        }
        (new ErreurController())->introuvable();
    }
}
