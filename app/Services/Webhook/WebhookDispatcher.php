<?php

namespace App\Services\Webhook;

use App\Enums\EventStatus;
use App\Models\GameEvent;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

readonly class WebhookDispatcher
{
    public function __construct(
        private WebhookSigner $signer,
        /** Pauses between attempts; injectable so tests can observe delays. */
        private ?\Closure     $sleeper = null,
    ) {}

    /**
     * Deliver a game event to its target URL, retrying with growing
     * delays until the client answers 2xx, the failure is not retryable,
     * or the attempt budget is exhausted.
     *
     * Every attempt is recorded in the delivery log
     * (delivery_attempts), whatever the outcome.
     *
     * @throws \JsonException
     */
    public function deliver(GameEvent $event): GameEvent
    {
        $body = json_encode($event->payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);

        $maxAttempts = config('drimify.max_attempts', 4);
        $backoff = config('drimify.backoff');

        $lastError = null;
        $lastStatus = null;
        $retryAfterSeconds = null;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            if ($attempt > 1) {
                $this->wait($this->delayForAttempt($attempt, $backoff, $retryAfterSeconds));
            }

            $startedAt = hrtime(true);
            [$response, $error, $retryAfterSeconds] = $this->send($event->target_url, $body);
            $durationMs = (int) round((hrtime(true) - $startedAt) / 1e6);

            $status = $response?->status();
            $success = $response !== null && $response->successful();
            $lastStatus = $status;
            $lastError = $error ?? ($success ? null : "HTTP {$status}");

            $event->deliveryAttempts()->create([
                'attempt_number' => $attempt,
                'response_status' => $status,
                'success' => $success,
                'error' => $lastError,
                'duration_ms' => $durationMs,
            ]);

            if ($success) {
                $event->status = EventStatus::Delivered;
                $event->delivered_at = now();
                $event->last_error = null;
                $event->save();

                return $event;
            }

            if (! $this->shouldRetry($response, $error)) {
                break;
            }
        }

        $event->status = EventStatus::Failed;
        $event->last_error = $lastError ?? 'delivery attempts exhausted';
        $event->save();

        Log::warning('Webhook delivery failed', [
            'event_id' => $event->event_id,
            'target_url' => $event->target_url,
            'status' => $lastStatus,
            'error' => $event->last_error,
        ]);

        return $event;
    }

    /**
     * POST the signed payload. Returns the response, an error message
     * when the request never got a response (timeout, connection
     * error), and the delay the client asked for via Retry-After when
     * it answered 429 (capped at 60 seconds).
     *
     * @return array{0: ?Response, 1: ?string, 2: ?int}
     */
    private function send(string $url, string $body): array
    {
        $timestamp = time();

        try {
            $response = Http::timeout(config('drimify.timeout'))
                ->withHeaders([
                    'X-Drimify-Timestamp' => (string) $timestamp,
                    'X-Drimify-Signature' => $this->signer->sign($timestamp, $body),
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                ->withBody($body, 'application/json')
                ->post($url);

            $retryAfterSeconds = null;
            if ($response->status() === 429) {
                $retryAfterSeconds = min(60, (int) ($response->header('Retry-After') ?: 0)) ?: null;
            }

            return [$response, null, $retryAfterSeconds];
        } catch (ConnectionException $e) {
            return [null, 'connection error: '.$e->getMessage(), null];
        }
    }

    /**
     * Which failures deserve another attempt:
     *
     * - Timeouts / connection errors and 5xx (incl. 503): transient
     *   server trouble, worth trying again after a delay.
     * - 429 (rate limited): retry — the client is only asking us to
     *   slow down, and Retry-After stretches the next delay.
     * - Every other 4xx (401, 403, 404, 422...): our request or
     *   credentials are wrong; an identical retry cannot succeed.
     */
    private function shouldRetry(?Response $response, ?string $error): bool
    {
        if ($response === null) {
            return $error !== null; // timeout / connection error
        }

        return $response->status() >= 500 || $response->status() === 429;
    }

    /**
     * Delay before the given attempt: the growing backoff schedule, or
     * longer when the client asked for it via Retry-After on the
     * previous attempt.
     */
    private function delayForAttempt(int $attempt, array $backoff, ?int $retryAfterSeconds): int
    {
        $delay = $backoff[$attempt - 2]
            ?? $backoff[array_key_last($backoff)]
            ?? 1;

        if ($retryAfterSeconds !== null) {
            $delay = max($delay, $retryAfterSeconds);
        }

        return (int) $delay;
    }

    private function wait(int $seconds): void
    {
        if ($seconds <= 0) {
            return;
        }

        if ($this->sleeper !== null) {
            ($this->sleeper)($seconds);

            return;
        }

        sleep($seconds);
    }
}
