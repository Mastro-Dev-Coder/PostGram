<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GiphyService
{
    private string $apiKey;
    private string $rating;
    private string $baseUrl = 'https://api.giphy.com/v1/gifs';

    public function __construct()
    {
        $this->apiKey = Setting::get('api_giphy_key', '');
        $this->rating = Setting::get('api_giphy_rating', 'pg-13');
    }

    /**
     * Check if Giphy is enabled
     */
    public function isEnabled(): bool
    {
        return Setting::get('api_giphy_enabled', '0') === '1' && !empty($this->apiKey);
    }

    /**
     * Search for GIFs
     */
    public function search(string $query, int $limit = 25, int $offset = 0): array
    {
        if (!$this->isEnabled()) {
            return [
                'success' => false,
                'error' => 'Giphy API non configurata',
                'data' => [],
            ];
        }

        try {
            $response = Http::get("{$this->baseUrl}/search", [
                'api_key' => $this->apiKey,
                'q' => $query,
                'limit' => $limit,
                'offset' => $offset,
                'rating' => $this->rating,
                'lang' => 'it',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'data' => $data['data'] ?? [],
                    'pagination' => $data['pagination'] ?? [],
                ];
            }

            Log::error('Giphy API error', ['status' => $response->status(), 'body' => $response->body()]);
            return [
                'success' => false,
                'error' => 'Errore nella ricerca GIF',
                'data' => [],
            ];
        } catch (\Exception $e) {
            Log::error('Giphy API exception', ['message' => $e->getMessage()]);
            return [
                'success' => false,
                'error' => 'Errore di connessione',
                'data' => [],
            ];
        }
    }

    /**
     * Get trending GIFs
     */
    public function trending(int $limit = 25, int $offset = 0): array
    {
        if (!$this->isEnabled()) {
            return [
                'success' => false,
                'error' => 'Giphy API non configurata',
                'data' => [],
            ];
        }

        try {
            $response = Http::get("{$this->baseUrl}/trending", [
                'api_key' => $this->apiKey,
                'limit' => $limit,
                'offset' => $offset,
                'rating' => $this->rating,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'data' => $data['data'] ?? [],
                    'pagination' => $data['pagination'] ?? [],
                ];
            }

            return [
                'success' => false,
                'error' => 'Errore nel recupero trending GIF',
                'data' => [],
            ];
        } catch (\Exception $e) {
            Log::error('Giphy API exception', ['message' => $e->getMessage()]);
            return [
                'success' => false,
                'error' => 'Errore di connessione',
                'data' => [],
            ];
        }
    }

    /**
     * Get random GIF
     */
    public function random(string $tag = ''): array
    {
        if (!$this->isEnabled()) {
            return [
                'success' => false,
                'error' => 'Giphy API non configurata',
                'data' => null,
            ];
        }

        try {
            $response = Http::get("{$this->baseUrl}/random", [
                'api_key' => $this->apiKey,
                'tag' => $tag,
                'rating' => $this->rating,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'data' => $data['data'] ?? null,
                ];
            }

            return [
                'success' => false,
                'error' => 'Errore nel recupero GIF casuale',
                'data' => null,
            ];
        } catch (\Exception $e) {
            Log::error('Giphy API exception', ['message' => $e->getMessage()]);
            return [
                'success' => false,
                'error' => 'Errore di connessione',
                'data' => null,
            ];
        }
    }

    /**
     * Get GIF by ID
     */
    public function getById(string $id): array
    {
        if (!$this->isEnabled()) {
            return [
                'success' => false,
                'error' => 'Giphy API non configurata',
                'data' => null,
            ];
        }

        try {
            $response = Http::get("{$this->baseUrl}/{$id}", [
                'api_key' => $this->apiKey,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'data' => $data['data'] ?? null,
                ];
            }

            return [
                'success' => false,
                'error' => 'GIF non trovata',
                'data' => null,
            ];
        } catch (\Exception $e) {
            Log::error('Giphy API exception', ['message' => $e->getMessage()]);
            return [
                'success' => false,
                'error' => 'Errore di connessione',
                'data' => null,
            ];
        }
    }
}
