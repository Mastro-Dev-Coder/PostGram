<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $locations = collect();

        // Search local DB first
        $local = Location::where('name', 'like', "%{$query}%")
            ->orWhere('address', 'like', "%{$query}%")
            ->limit(10)
            ->get();

        $locations = $local;

        // If fewer than 10 results, supplement with Nominatim (OpenStreetMap)
        if ($local->count() < 10) {
            try {
                $ch = curl_init();
                curl_setopt_array($ch, [
                    CURLOPT_URL => 'https://nominatim.openstreetmap.org/search?' . http_build_query([
                        'q' => $query,
                        'format' => 'json',
                        'limit' => 10 - $local->count(),
                        'addressdetails' => 1,
                    ]),
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_USERAGENT => 'Postgram/1.0',
                    CURLOPT_TIMEOUT => 5,
                    CURLOPT_SSL_VERIFYPEER => true,
                ]);
                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($httpCode === 200 && $response) {
                    $results = json_decode($response, true);
                    foreach ($results as $result) {
                        $addr = $result['address'] ?? [];
                        $shortName = $addr['city'] ?? $addr['town'] ?? $addr['village'] ?? $addr['municipality'] ?? $addr['county'] ?? $addr['state'] ?? '';
                        $country = $addr['country'] ?? '';
                        $name = $shortName ? ($shortName . ($country ? ', ' . $country : '')) : ($result['display_name'] ?? '');
                        if (empty($name)) continue;

                        $loc = Location::firstOrCreate(
                            ['name' => $name],
                            [
                                'name' => $name,
                                'address' => $result['display_name'] ?? null,
                                'latitude' => $result['lat'] ?? null,
                                'longitude' => $result['lon'] ?? null,
                            ]
                        );

                        // Avoid duplicates in the response
                        if (!$locations->contains('id', $loc->id)) {
                            $locations->push($loc);
                        }
                    }
                }
            } catch (\Exception $e) {
                // Silently fail, return local results only
            }
        }

        return response()->json($locations->take(10)->values());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $location = Location::firstOrCreate(
            ['name' => $data['name']],
            $data
        );

        return response()->json($location);
    }

    public function show($slug)
    {
        $location = Location::where('slug', $slug)->firstOrFail();
        $posts = $location->posts()
            ->with(['user', 'likes'])
            ->whereHas('user', fn($q) => $q->where('is_banned', false))
            ->latest()
            ->paginate(30);

        return view('locations.show', compact('posts', 'location'));
    }
}
