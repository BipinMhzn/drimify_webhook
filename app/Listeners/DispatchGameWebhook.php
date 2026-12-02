<?php

namespace App\Listeners;

use App\Events\GameCompleted;
use App\Services\Webhook\WebhookDispatcher;

readonly class DispatchGameWebhook
{
    public function __construct(private WebhookDispatcher $dispatcher) {}

    /**
     * Deliver the completed game's result to the client's webhook URL.
     * The dispatcher owns retrying and the delivery log.
     */
    public function handle(GameCompleted $event): void
    {
        $this->dispatcher->deliver($event->gameEvent);
    }
}
