<?php

return [
    'secret' => env('NOCAPTCHA_SECRET'),
    'sitekey' => env('NOCAPTCHA_SITEKEY'),
    'options' => [
        'timeout' => 30,
        'hostname' => null,
        'apikey' => null,
        'proxy' => null,
    ],
    'verify_url' => 'https://www.google.com/recaptcha/api/siteverify',
];
