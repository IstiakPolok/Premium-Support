<?php

return [
    'enabled' => filter_var(env('PSFM_AI_AGENT_ENABLED', true), FILTER_VALIDATE_BOOL),
    'model' => env('PSFM_AI_MODEL', 'gpt-5.5'),
    'api_key' => env('OPENAI_API_KEY'),
    'endpoint' => env('OPENAI_RESPONSES_ENDPOINT', 'https://api.openai.com/v1/responses'),
    'reasoning_effort' => env('PSFM_AI_REASONING_EFFORT', 'low'),
    'timeout' => (int) env('PSFM_AI_TIMEOUT', 12),
    'max_output_tokens' => (int) env('PSFM_AI_MAX_OUTPUT_TOKENS', 420),
    'rate_limit' => [
        'message_attempts' => (int) env('PSFM_AI_MESSAGE_ATTEMPTS', 20),
        'message_decay_seconds' => (int) env('PSFM_AI_MESSAGE_DECAY_SECONDS', 600),
        'lead_attempts' => (int) env('PSFM_AI_LEAD_ATTEMPTS', 5),
        'lead_decay_seconds' => (int) env('PSFM_AI_LEAD_DECAY_SECONDS', 1800),
    ],
    'sales_crm' => [
        'enabled' => filter_var(env('PSFM_SALES_AI_ENABLED', true), FILTER_VALIDATE_BOOL),
        'mode' => env('PSFM_SALES_AI_MODE', 'rules_optional_ai'),
        'reasoning_effort' => env('PSFM_SALES_AI_REASONING_EFFORT', 'medium'),
        'auto_send' => filter_var(env('PSFM_SALES_AI_AUTO_SEND', false), FILTER_VALIDATE_BOOL),
    ],
];
