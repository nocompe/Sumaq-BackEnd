<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiRole
{
    /** Uso: ->middleware('apirole:pedidos') — 403 JSON si el rol no tiene acceso */
    public function handle(Request $request, Closure $next, string $page): Response
    {
        $user = $request->user();
        if (!$user || !$user->puedeAcceder($page)) {
            return response()->json(['message' => 'No autorizado para esta sección.'], 403);
        }
        return $next($request);
    }
}
