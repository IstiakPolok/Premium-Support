<?php

return [
    'enabled' => filter_var(env('CAMPAIGN_STUDIO_ENABLED', true), FILTER_VALIDATE_BOOL),
    'endpoint' => env('OPENAI_RESPONSES_ENDPOINT', 'https://api.openai.com/v1/responses'),
    'api_key' => env('OPENAI_API_KEY'),
    'text_model' => env('CAMPAIGN_STUDIO_TEXT_MODEL', 'gpt-5.5'),
    'image_model' => env('CAMPAIGN_STUDIO_IMAGE_MODEL', 'gpt-image-2'),
    'timeout' => (int) env('CAMPAIGN_STUDIO_TIMEOUT', 45),
    'image_count' => (int) env('CAMPAIGN_STUDIO_IMAGE_COUNT', 2),
    'image_size' => env('CAMPAIGN_STUDIO_IMAGE_SIZE', '1024x1024'),
    'image_quality' => env('CAMPAIGN_STUDIO_IMAGE_QUALITY', 'medium'),
    'rate_limit' => [
        'attempts' => (int) env('CAMPAIGN_STUDIO_ATTEMPTS', 12),
        'decay_seconds' => (int) env('CAMPAIGN_STUDIO_DECAY_SECONDS', 900),
    ],
];
