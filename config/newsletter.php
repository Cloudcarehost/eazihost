<?php

return [
    'provider' => env('NEWSLETTER_PROVIDER', 'local'),
    'brevo' => [
        'api_key' => env('BREVO_API_KEY'),
        'list_id' => env('BREVO_LIST_ID'),
    ],
];
