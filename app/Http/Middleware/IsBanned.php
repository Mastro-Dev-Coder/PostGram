<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsBanned
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->is_banned) {
            // Se l'utente è bannato, logout e reindirizza alla pagina di ban
            auth()->logout();
            return redirect()->route('banned');
        }

        return $next($request);
    }
}
