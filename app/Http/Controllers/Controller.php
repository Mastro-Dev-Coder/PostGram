<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Constructor - Apply maintenance mode check
     */
    public function __construct()
    {
        $this->middleware(function (Request $request, $next) {
            $maintenanceMode = Setting::get('site_maintenance_mode', '0');
            $maintenanceMessage = Setting::get('site_maintenance_message', 'Il sito è momentaneamente in manutenzione. Torna presto!');
            
            if ($maintenanceMode === '1') {
                if (auth()->check() && auth()->user()->is_admin) {
                    return $next($request);
                }
                
                return response()->view('errors.maintenance', [
                    'message' => $maintenanceMessage,
                ], 503);
            }
            
            return $next($request);
        })->except(['maintenance']);
    }
}
