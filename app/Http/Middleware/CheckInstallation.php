<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

class CheckInstallation
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('install*')) {
            return $next($request);
        }

        if (!$this->isInstalled()) {
            return redirect()->route('installer.index');
        }

        return $next($request);
    }

    protected function isInstalled()
    {
        $envPath = base_path('.env');
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);
            if (preg_match('/^INSTALLED=true/m', $envContent)) {
                return true;
            }
        }

        try {
            if (Schema::hasTable('settings')) {
                $setting = Setting::where('key', 'site_installed')->first();
                if ($setting && $setting->value === '1') {
                    return true;
                }
            }
        } catch (\Exception $e) {
        }

        return false;
    }
}
