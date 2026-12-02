<?php

// Grows the per-attempt timeout on retries (base + the value pacing
// that attempt). The pause between attempts is the client's
// Retry-After when it sends one, otherwise a fixed 1-second breather.
$backoff = array_map('intval', array_filter(explode(',', (string) env('DRIMIFY_WEBHOOK_BACKOFF', '1,5,10'))));

if ($backoff === []) {
    $backoff = [1, 5, 10];
}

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

    // The client must answer within this many seconds on the first
    // attempt. Each retry's timeout is the base grown by the backoff
    // value pacing that attempt (see WebhookDispatcher::timeoutForAttempt).
    'timeout' => (int) env('DRIMIFY_WEBHOOK_TIMEOUT', 5),

    // Total delivery attempts per event (1 initial try + 4 retries).
    'max_attempts' => (int) env('DRIMIFY_WEBHOOK_MAX_ATTEMPTS', 5),

    'backoff' => $backoff,

];
