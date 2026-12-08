<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = null;

        if (auth()->check() && auth()->user()->locale) {
            $locale = auth()->user()->locale;
        } elseif ($request->cookie('locale')) {
            $locale = $request->cookie('locale');
        } else {
            $locale = session('locale', config('app.locale', 'it'));
        }

        if (!in_array($locale, ['it', 'en'])) {
            $locale = 'it';
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
