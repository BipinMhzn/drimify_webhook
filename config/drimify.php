<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Drimify Webhook Configuration
    |--------------------------------------------------------------------------
    |
    | Settings for outbound webhook delivery: signing secret, HTTP timeout
    | and the retry policy used by the WebhookDispatcher.
    |
    */

    'secret' => env('DRIMIFY_WEBHOOK_SECRET', 'test_secret_example'),

    // Target system base URL, e.g. https://digitaservice.com/crm/hooks/<your-id>
    'base_url' => env('DRIMIFY_WEBHOOK_BASE_URL', 'https://digitaservice.com/crm/hooks'),

    // The client must answer within this many seconds.
    'timeout' => (int) env('DRIMIFY_WEBHOOK_TIMEOUT', 5),

    // Total delivery attempts per event (1 initial try + 3 retries).
    'max_attempts' => (int) env('DRIMIFY_WEBHOOK_MAX_ATTEMPTS', 4),

    // Growing delays between attempts, in seconds.
    'backoff' => array_map('intval', array_filter(explode(',', env('DRIMIFY_WEBHOOK_BACKOFF', '1,5,25')))) ?: [1, 5, 25],

];
