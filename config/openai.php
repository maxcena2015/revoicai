<?php

return [
    'api_key' => env('OPENAI_API_KEY'),
    'organization' => env('OPENAI_ORGANIZATION'),

    // Listing generation with gpt-4 can take more than a minute; stays below the queue job timeout (270 s).
    'request_timeout' => env('OPENAI_REQUEST_TIMEOUT', 180),
];
