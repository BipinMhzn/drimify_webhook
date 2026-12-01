<?php

namespace App\Models;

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
     * @return BelongsTo<GameEvent, $this>
     */
    public function gameEvent(): BelongsTo
    {
        return $this->belongsTo(GameEvent::class);
    }
}
