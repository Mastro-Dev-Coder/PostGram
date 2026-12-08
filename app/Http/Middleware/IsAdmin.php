<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || (!auth()->user()->is_admin && !auth()->user()->is_demo)) {
            return redirect('/')->with('error', 'Accesso negato. Solo gli amministratori possono accedere.');
        }

        return $next($request);
    }
}
