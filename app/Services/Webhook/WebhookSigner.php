<?php

namespace App\Services\Webhook;

readonly class WebhookSigner
{
    public function __construct(private string $secret) {}

    /**
     * Build the signature header value for a request.
     *
     * The signature is HMAC-SHA256 over "<timestamp>.<raw body>", hex
     * encoded and prefixed with the digest algorithm, e.g.
     * "sha256=1a5c441f...". The receiving side also uses the timestamp
     * to refuse requests more than 5 minutes old (replay protection).
     */
    public function sign(int $timestamp, string $body): string
    {
        return 'sha256='.hash_hmac('sha256', $timestamp.'.'.$body, $this->secret);
    }
}
