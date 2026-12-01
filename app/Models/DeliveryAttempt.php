<?php

namespace App\Models;

use Database\Factories\DeliveryAttemptFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryAttempt extends BaseModel
{
    protected $casts = [
        'response_status' => 'integer',
        'success' => 'boolean',
        'duration_ms' => 'integer',
        'attempt_number' => 'integer',
    ];

    protected $fillable = [
        'game_event_id',
        'attempt_number',
        'response_status',
        'success',
        'error',
        'duration_ms',
    ];

    /**
     * @return DeliveryAttemptFactory
     */
    protected static function newFactory(): DeliveryAttemptFactory
    {
        return DeliveryAttemptFactory::new();
    }

    /**
     * @return BelongsTo<GameEvent, $this>
     */
    public function gameEvent(): BelongsTo
    {
        return $this->belongsTo(GameEvent::class);
    }
}
