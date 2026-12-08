<?php

namespace App\Http\Controllers;

use App\Services\SettingsHelper;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Get public settings for the frontend
     */
    public function publicSettings(Request $request)
    {
        $settings = SettingsHelper::publicSettings();

        return response()->json([
            'success' => true,
            'data' => $settings,
        ]);
    }

    /**
     * Get all settings (admin only)
     */
    public function allSettings(Request $request)
    {
        $request->user()->is_admin ?? false;

        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();

        return response()->json([
            'success' => true,
            'data' => $settings,
        ]);
    }

    /**
     * Check if Giphy is enabled
     */
    public function giphyStatus(Request $request)
    {
        return response()->json([
            'enabled' => SettingsHelper::giphyEnabled(),
            'has_key' => !empty(SettingsHelper::giphyApiKey()),
        ]);
    }
}
