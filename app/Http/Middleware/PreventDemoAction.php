<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventDemoAction
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->is_demo && !$request->isMethod('GET')) {
            return redirect()->back()->with('error', __('dashboard.demo_user_cannot_save'));
        }

        return $next($request);
    }
}
