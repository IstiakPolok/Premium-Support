<?php

$sourceUrl = env('COPYRIGHT_MONITOR_SOURCE_URL', env('SOURCE_WEBSITE_URL', env('APP_URL', 'https://www.premium-sa.com')));
$sourceUrls = env('COPYRIGHT_MONITOR_SOURCE_URLS', $sourceUrl);
$searchApiKey = env('COPYRIGHT_MONITOR_SEARCH_API_KEY', env('SEARCH_API_KEY'));

return [
    /*
    |--------------------------------------------------------------------------
    | PSFM Copyright Monitoring
    |--------------------------------------------------------------------------
    |
    | Configure these values in .env. All discovery, scraping, OpenAI analysis,
    | and email alerts run on the backend only; no API key is exposed to Blade,
    | JavaScript, or public website routes.
    */
    'source_url' => $sourceUrl,
    'source_urls' => array_values(array_filter(array_map('trim', explode(',', (string) $sourceUrls)))),
    'search_provider' => env('COPYRIGHT_MONITOR_SEARCH_PROVIDER', env('SEARCH_PROVIDER', 'disabled')),
    'search_api_key' => $searchApiKey,
    'search_keys' => [
        'serpapi' => env('COPYRIGHT_MONITOR_SERPAPI_KEY', env('SERPAPI_API_KEY', $searchApiKey)),
        'bing' => env('COPYRIGHT_MONITOR_BING_SEARCH_KEY', env('BING_SEARCH_API_KEY', $searchApiKey)),
        'google' => env('COPYRIGHT_MONITOR_GOOGLE_CSE_API_KEY', env('GOOGLE_CSE_API_KEY', $searchApiKey)),
    ],
    'google_cse_id' => env('COPYRIGHT_MONITOR_GOOGLE_CSE_ID', env('GOOGLE_CSE_ID')),
    'admin_email' => env('COPYRIGHT_MONITOR_ADMIN_EMAIL', env('ADMIN_EMAIL', env('PSFM_NOTIFICATION_EMAIL', env('MAIL_FROM_ADDRESS')))),
    'request_timeout' => (int) env('COPYRIGHT_MONITOR_TIMEOUT', 12),
    'max_results_per_query' => (int) env('COPYRIGHT_MONITOR_RESULTS_PER_QUERY', 5),
    'max_scan_targets' => (int) env('COPYRIGHT_MONITOR_MAX_TARGETS', 12),
    'manual_scan_attempts' => (int) env('COPYRIGHT_MONITOR_MANUAL_ATTEMPTS', 3),
    'manual_scan_decay_seconds' => (int) env('COPYRIGHT_MONITOR_MANUAL_DECAY_SECONDS', 3600),
    'source_paths' => array_values(array_filter(array_map('trim', explode(',', env(
        'COPYRIGHT_MONITOR_SOURCE_PATHS',
        '/,/about,/service,/contact,/rfq'
    ))))),
];
