<?php

return [
    'openai' => [
        // The API key is read by openai-php/laravel, see config/openai.php.
        'model' => env('OPENAI_MODEL', 'gpt-4'),
        'temperature' => (float) env('OPENAI_TEMPERATURE', 0.8),
    ],
    // Demo mode: OpenAI answers are generated locally (no API key needed) and Amazon SP-API is disabled.
    'fake' => (bool) env('REVOIC_AI_FAKE', false),
    'sp_api' => [
        'amazon' => [
            'application_id' => env('SELLING_PARTNER_APP_ID'),
            'client_id' => env('SELLING_PARTNER_APP_CLIENT_ID'),
            'client_secret' => env('SELLING_PARTNER_APP_CLIENT_SECRET'),
            'aws_access_key_id' => env('SELLING_PARTNER_AWS_ACCESS_KEY_ID'),
            'aws_secret_access_key' => env('SELLING_PARTNER_AWS_SECRET_ACCESS_KEY'),
        ],
    ],
    'paginate' => [
        'perPage' => 100,
    ],
    'email' => [
        'from' => [
            'address' => env('FREE_LISTING_MAIL_FROM_ADDRESS', env('MAIL_FROM_ADDRESS', 'hello@example.com')),
        ],
    ],
    'free_listing' => [
        // Optional: incoming-webhook URL that gets a message for every free listing request.
        'mattermost_webhook_url' => env('MATTERMOST_WEBHOOK_URL'),
    ],
    'editors' => [
        'tinymce' => [
            'api_key' => env('TINY_MCE_API_KEY', ''),
        ],
    ],
];
