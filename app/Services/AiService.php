<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    public function expandSearchQuery(string $query, ?User $user = null): array
    {
        $query = trim($query);
        if ($query === '') {
            return [];
        }

        $cacheKey = 'ai.expand.' . md5($query);
        return Cache::remember($cacheKey, now()->addHours(12), function () use ($query, $user) {
            $expanded = $this->basicExpansion($query);

            if ($this->isEnabled() && $this->isSearchEnabled()) {
                $aiTerms = $this->expandWithAi($query, $user);
                $expanded = array_merge($expanded, $aiTerms);
            }

            $expanded = array_map(fn ($t) => trim(Str::lower($t)), $expanded);
            $expanded = array_filter($expanded, fn ($t) => strlen($t) >= 2);
            return array_values(array_unique($expanded));
        });
    }

    public function moderateText(string $text): array
    {
        $text = trim($text);
        if ($text === '') {
            return ['flagged' => false, 'reason' => null];
        }

        $heuristic = $this->heuristicModeration($text);
        if ($heuristic['flagged']) {
            return $heuristic;
        }

        if ($this->isEnabled() && $this->isModerationEnabled()) {
            $aiResult = $this->moderateWithAi($text);
            if ($aiResult !== null) {
                return $aiResult;
            }
        }

        return ['flagged' => false, 'reason' => null];
    }

    protected function isEnabled(): bool
    {
        if (Setting::get('ai_enabled', '0') !== '1') {
            return false;
        }

        $provider = $this->provider();
        if ($provider === 'none') {
            return false;
        }

        if ($this->requiresApiKey($provider) && $this->apiKey() === '') {
            return false;
        }

        return true;
    }

    protected function isSearchEnabled(): bool
    {
        return Setting::get('ai_search_enabled', '1') === '1';
    }

    protected function isModerationEnabled(): bool
    {
        return Setting::get('ai_moderation_enabled', '1') === '1';
    }

    protected function provider(): string
    {
        return (string) Setting::get('ai_provider', 'none');
    }

    protected function apiKey(): string
    {
        $key = (string) Setting::get('ai_api_key', '');
        if ($key === '' && $this->provider() === 'openai') {
            $key = (string) Setting::get('ai_openai_api_key', '');
        }

        return $key;
    }

    protected function baseUrl(): string
    {
        $baseUrl = (string) Setting::get('ai_base_url', '');
        if ($baseUrl === '' && $this->provider() === 'openai') {
            $baseUrl = (string) Setting::get('ai_openai_base_url', '');
        }

        if ($baseUrl === '') {
            $baseUrl = $this->defaultBaseUrlForProvider($this->provider());
        }

        return rtrim($baseUrl, '/');
    }

    protected function model(): string
    {
        $model = (string) Setting::get('ai_model', '');
        if ($model === '' && $this->provider() === 'openai') {
            $model = (string) Setting::get('ai_openai_model', '');
        }

        if ($model === '') {
            $model = $this->defaultModelForProvider($this->provider());
        }

        return $model;
    }

    protected function requiresApiKey(string $provider): bool
    {
        return $provider !== 'ollama';
    }

    protected function defaultBaseUrlForProvider(string $provider): string
    {
        return match ($provider) {
            'openai' => 'https://api.openai.com/v1',
            'openrouter' => 'https://openrouter.ai/api/v1',
            'groq' => 'https://api.groq.com/openai/v1',
            'mistral' => 'https://api.mistral.ai/v1',
            'ollama' => 'http://localhost:11434/v1',
            default => 'https://api.openai.com/v1',
        };
    }

    protected function defaultModelForProvider(string $provider): string
    {
        return match ($provider) {
            'openai' => 'gpt-4o-mini',
            'openrouter' => 'meta-llama/llama-3.1-8b-instruct:free',
            'groq' => 'llama3-8b-8192',
            'mistral' => 'mistral-small-latest',
            'ollama' => 'llama3',
            default => 'gpt-4o-mini',
        };
    }

    protected function basicExpansion(string $query): array
    {
        $terms = preg_split('/\s+/u', Str::lower($query)) ?: [];
        $synonyms = [
            'foto' => ['immagine', 'picture', 'photo'],
            'immagine' => ['foto', 'picture'],
            'video' => ['reel', 'clip', 'movie'],
            'musica' => ['song', 'music', 'brano'],
            'cane' => ['dog', 'cucciolo'],
            'gatto' => ['cat', 'micio'],
            'viaggio' => ['travel', 'vacanza'],
            'sport' => ['fitness', 'workout'],
            'cibo' => ['food', 'ricetta'],
            'makeup' => ['trucco', 'beauty'],
        ];

        $expanded = $terms;
        foreach ($terms as $term) {
            $expanded = array_merge($expanded, $synonyms[$term] ?? []);
        }

        return $expanded;
    }

    protected function expandWithAi(string $query, ?User $user = null): array
    {
        try {
            $prompt = "Return a JSON array of 5-10 short keywords (1-3 words) that are semantically related to: \"{$query}\". Only return JSON array.";
            $client = Http::timeout(6);
            if ($this->apiKey() !== '') {
                $client = $client->withToken($this->apiKey());
            }

            $response = $client->post($this->baseUrl() . '/chat/completions', [
                    'model' => $this->model(),
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are a search query expander.'],
                        ['role' => 'user', 'content' => $prompt],
                    ],
                    'temperature' => 0.2,
                ]);

            $content = $response->json('choices.0.message.content');
            if (!$content) {
                return [];
            }

            $decoded = json_decode($content, true);
            return is_array($decoded) ? Arr::wrap($decoded) : [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function moderateWithAi(string $text): ?array
    {
        try {
            $prompt = "Classify the following text as SAFE or UNSAFE. If unsafe, give a short reason. Respond as JSON: {\"flagged\":true|false,\"reason\":\"...\"}.\nText: \"{$text}\"";
            $client = Http::timeout(6);
            if ($this->apiKey() !== '') {
                $client = $client->withToken($this->apiKey());
            }

            $response = $client->post($this->baseUrl() . '/chat/completions', [
                    'model' => $this->model(),
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are a moderation classifier.'],
                        ['role' => 'user', 'content' => $prompt],
                    ],
                    'temperature' => 0,
                ]);

            $content = $response->json('choices.0.message.content');
            if (!$content) {
                return null;
            }
            $decoded = json_decode($content, true);
            if (!is_array($decoded)) {
                return null;
            }
            return [
                'flagged' => (bool) ($decoded['flagged'] ?? false),
                'reason' => $decoded['reason'] ?? 'unsafe_content',
            ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function heuristicModeration(string $text): array
    {
        $lower = Str::lower($text);
        $urlCount = preg_match_all('/https?:\\/\\//i', $text);
        if ($urlCount >= 3) {
            return ['flagged' => true, 'reason' => 'spam_links'];
        }

        $banned = ['scam', 'truffa', 'odio', 'hate', 'kill', 'suicide'];
        foreach ($banned as $word) {
            if (Str::contains($lower, $word)) {
                return ['flagged' => true, 'reason' => 'unsafe_content'];
            }
        }

        return ['flagged' => false, 'reason' => null];
    }
}
