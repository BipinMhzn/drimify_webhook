<?php

namespace Tests\Unit;

use App\Services\Webhook\WebhookDispatcher;
use App\Services\Webhook\WebhookSigner;
use PHPUnit\Framework\TestCase;

class WebhookDispatcherTimeoutTest extends TestCase
{
    /**
     * With the default base timeout of 5s and the default backoff
     * schedule [1, 5, 25], each attempt must wait longer for the
     * client's answer: 5s first, then 5+1, 5+5 and 5+25 seconds.
     */
    public function test_timeout_grows_by_the_backoff_pacing_each_attempt(): void
    {
        $dispatcher = new WebhookDispatcher(new WebhookSigner('test_secret_example'));

        $this->assertSame(
            [5, 6, 10, 30],
            [
                $dispatcher->timeoutForAttempt(1, 5, [1, 5, 25]),
                $dispatcher->timeoutForAttempt(2, 5, [1, 5, 25]),
                $dispatcher->timeoutForAttempt(3, 5, [1, 5, 25]),
                $dispatcher->timeoutForAttempt(4, 5, [1, 5, 25]),
            ],
        );
    }

    public function test_attempts_beyond_the_backoff_schedule_reuse_its_last_value(): void
    {
        $dispatcher = new WebhookDispatcher(new WebhookSigner('test_secret_example'));

        $this->assertSame(30, $dispatcher->timeoutForAttempt(6, 5, [1, 5, 25]));
    }

    public function test_empty_backoff_keeps_the_base_timeout_on_every_attempt(): void
    {
        $dispatcher = new WebhookDispatcher(new WebhookSigner('test_secret_example'));

        $this->assertSame(5, $dispatcher->timeoutForAttempt(1, 5, []));
        $this->assertSame(5, $dispatcher->timeoutForAttempt(4, 5, []));
    }
}
