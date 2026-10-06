<?php

return [
    'whmcs' => [
        'url' => env('WHMCS_API_URL', 'https://clients.cloudcarehost.com/includes/api.php'),
        'cart_url' => env('WHMCS_CART_URL', 'https://clients.cloudcarehost.com/cart.php'),
        'identifier' => env('DOMAIN_API_ID'),
        'secret' => env('DOMAIN_API_SECRET'),
        'connect_timeout' => (int) env('DOMAIN_API_CONNECT_TIMEOUT', 3),
        'timeout' => (int) env('DOMAIN_API_TIMEOUT', 8),
    ],

    'base_currency' => env('BASE_TLD_CURRENCY', 'USD'),

    'availability' => [
        'success_cache_seconds' => (int) env('DOMAIN_AVAILABILITY_CACHE_SECONDS', 120),
        'failure_cache_seconds' => (int) env('DOMAIN_AVAILABILITY_FAILURE_CACHE_SECONDS', 15),
        'requests_per_minute' => (int) env('DOMAIN_API_REQUESTS_PER_MINUTE', 30),
        'circuit_failure_threshold' => (int) env('DOMAIN_API_CIRCUIT_FAILURE_THRESHOLD', 3),
        'circuit_open_seconds' => (int) env('DOMAIN_API_CIRCUIT_OPEN_SECONDS', 60),
    ],

    'suggestions' => [
        'count' => (int) env('DOMAIN_SUGGESTION_COUNT', 6),
        'state_seconds' => (int) env('DOMAIN_SUGGESTION_STATE_SECONDS', 600),
        'poll_seconds' => (int) env('DOMAIN_SUGGESTION_LONG_POLL_SECONDS', 6),
        'max_wait_seconds' => (int) env('DOMAIN_SUGGESTION_MAX_WAIT_SECONDS', 15),
    ],
];
