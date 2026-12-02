<?php

namespace App\Events;

use App\Models\GameEvent;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GameCompleted
{
    use Dispatchable, SerializesModels;

    /**
     * @param  GameEvent  $gameEvent  The persisted event awaiting delivery.
     */
    public function __construct(public readonly GameEvent $gameEvent) {}
}
