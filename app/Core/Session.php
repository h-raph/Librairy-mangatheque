<?php

namespace App\Core;

/** Messages flash (affichés une fois après une redirection) et protection CSRF des formulaires. */
final class Session
{
    public static function flash(string $type, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    /** Retourne les messages en attente puis les efface. */
    public static function flashs(): array
    {
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $messages;
    }

    public static function csrfToken(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function csrfVerifier(): void
    {
        if (!hash_equals(self::csrfToken(), (string) ($_POST['csrf'] ?? ''))) {
            http_response_code(400);
            exit('Jeton de sécurité invalide, recharge la page.');
        }
    }
}
