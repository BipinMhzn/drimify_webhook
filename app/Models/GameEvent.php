<?php

namespace App\Models;

use App\Enums\EventStatus;
use App\Enums\EventType;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameEvent extends BaseModel
{
    protected $casts = [
        'payload' => 'array',
        'event_type' => EventType::class,
        'status' => EventStatus::class,
        'delivered_at' => 'datetime',
    ];

    protected $fillable = [
        'event_id',
        'event_type',
        'payload',
        'target_url',
        'status',
        'delivered_at',
        'last_error',
    ];

    /**
     * @return HasMany<DeliveryAttempt, $this>
     */
    public function deliveryAttempts(): HasMany
    {
        return $this->hasMany(DeliveryAttempt::class);
    }
}
