<?php

namespace App\Enums;

enum EventType: string
{
    /**
     * A player finished a game; the result is ready to be sent.
     */
    case GameCompleted = 'game.completed';
}
