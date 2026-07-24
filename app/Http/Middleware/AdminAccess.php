<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAccess
{
    /**
     * Protege una página del panel según el rol del usuario.
     * Uso: ->middleware('admin:index')
     */
    public function handle(Request $request, Closure $next, string $page): Response
    {
        if (!Auth::check()) {
            return redirect()->route('home', ['login' => 1, 'redirect' => $request->getRequestUri()]);
        }
        $user = Auth::user();
        if (!$user->puedeAcceder($page)) {
            $allowed = $user->allowedPages();
            return redirect($allowed ? route('admin.' . $allowed[0]) : route('menu'));
        }
        return $next($request);
    }
}
