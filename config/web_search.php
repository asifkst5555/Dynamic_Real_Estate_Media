<?php

return [
    'enabled' => filter_var(env('WEB_SEARCH_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
    'provider' => env('WEB_SEARCH_PROVIDER', 'tavily'),
    'api_key' => env('WEB_SEARCH_API_KEY'),
    'base_url' => env('WEB_SEARCH_BASE_URL', 'https://api.tavily.com/search'),
    'max_results' => (int) env('WEB_SEARCH_MAX_RESULTS', 5),
    'timeout' => (int) env('WEB_SEARCH_TIMEOUT', 12),
];