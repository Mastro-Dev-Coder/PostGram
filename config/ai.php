<?php

return [
    'provider' => env('AI_PROVIDER', 'none'),
    'openai' => [
        'api_key' => env('AI_OPENAI_API_KEY'),
        'base_url' => env('AI_OPENAI_BASE_URL', 'https://api.openai.com'),
        'model' => env('AI_OPENAI_MODEL', 'gpt-4o-mini'),
    ],
];

