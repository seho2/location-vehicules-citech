<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClient
{
    /**
     * Les routes client de l'API sont réservées aux utilisateurs avec le rôle "client".
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isClient()) {
            abort(403, "Accès réservé aux clients.");
        }

        return $next($request);
    }
}
