<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class UseFileSessionForInstaller
{
    /**
     * Force file-based sessions for installer routes before StartSession runs.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('install*') || $this->mustFallbackToFileSession()) {
            config([
                'session.driver' => 'file',
                'session.connection' => null,
                'session.store' => null,
                'cache.default' => 'file',
            ]);
        }

        return $next($request);
    }

    protected function mustFallbackToFileSession(): bool
    {
        if (config('session.driver') !== 'database') {
            return false;
        }

        try {
            $table = config('session.table', 'sessions');
            return !Schema::hasTable($table);
        } catch (\Throwable $e) {
            // If DB is unavailable or schema check fails, avoid database sessions.
            return true;
        }
    }
}
