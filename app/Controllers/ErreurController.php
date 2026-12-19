<?php

namespace App\Controllers;

use App\Core\Controller;

final class ErreurController extends Controller
{
    public function introuvable(): void
    {
        http_response_code(404);
        $this->render('erreurs/404', ['titrePage' => 'Page introuvable']);
    }
}
