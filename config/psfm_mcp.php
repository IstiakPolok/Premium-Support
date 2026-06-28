<?php

return [
    'enabled' => env('PSFM_MCP_ENABLED', false),
    'public_origin' => env('PSFM_MCP_PUBLIC_ORIGIN', 'https://mcp.premium-sa.com'),
    'bearer_token' => env('PSFM_MCP_BEARER_TOKEN'),
    'allow_public_no_auth' => env('PSFM_MCP_ALLOW_PUBLIC_NO_AUTH', false),
    'openai_apps_challenge_token' => env('OPENAI_APPS_DOMAIN_VERIFICATION_TOKEN', 'RvnTmc_tlsXp1VC6OZWYzBIhH7kJG2pUmoUuu3LdsBo'),
    'rate_limit_per_minute' => (int) env('PSFM_MCP_RATE_LIMIT_PER_MINUTE', 60),
    'session_ttl_seconds' => (int) env('PSFM_MCP_SESSION_TTL_SECONDS', 300),
    'sse_stream_seconds' => (int) env('PSFM_MCP_SSE_STREAM_SECONDS', 240),
    'scopes' => ['psfm.mcp.read'],
    'authorization_servers' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('PSFM_MCP_AUTHORIZATION_SERVERS', ''))
    ))),
];
