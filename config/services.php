<?php

return [

    // Use the existing WordPress catalogue until the Site Builder group is ready.
    'ai_builder' => [
        'collection_slug' => env('AI_BUILDER_PLAN_COLLECTION', 'wordpress-hosting'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    'recaptcha' => [
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret' => env('RECAPTCHA_SECRET_KEY'),
    ],
    'product_api' => [
        'url' => env(
            'PRODUCT_API_URL',
            'https://clients.cloudcarehost.com/includes/api.php'
        ),

        'id' => env('PRODUCT_API_ID'),
        'secret' => env('PRODUCT_API_SECRET'),
    ],
    'system_api' => [
        'url' => env(
            'SYSTEM_API_URL',
            'https://clients.cloudcarehost.com/includes/api.php'
        ),

        'id' => env('SYSTEM_API_ID'),

        'secret' => env('SYSTEM_API_SECRET'),
    ],
];
