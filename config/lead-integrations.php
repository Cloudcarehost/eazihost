<?php

return [
    'whatsapp' => [
        'enabled' => (bool) env('LEAD_WHATSAPP_ENABLED', false),
        'api_version' => env('LEAD_WHATSAPP_API_VERSION', 'v21.0'),
        'phone_number_id' => env('LEAD_WHATSAPP_PHONE_NUMBER_ID'),
        'access_token' => env('LEAD_WHATSAPP_ACCESS_TOKEN'),
        'app_secret' => env('LEAD_WHATSAPP_APP_SECRET'),
        'verify_token' => env('LEAD_WHATSAPP_VERIFY_TOKEN'),
        'allow_freeform_text' => (bool) env('LEAD_WHATSAPP_ALLOW_FREEFORM_TEXT', false),
    ],
    'sms' => [
        'enabled' => (bool) env('LEAD_SMS_ENABLED', false),
        'provider' => env('LEAD_SMS_PROVIDER', 'twilio'),
        'twilio_sid' => env('LEAD_TWILIO_SID'),
        'twilio_token' => env('LEAD_TWILIO_TOKEN'),
        'twilio_from' => env('LEAD_TWILIO_FROM'),
    ],
];
