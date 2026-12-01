<?php

namespace Database\Factories;

use App\Models\DeliveryAttempt;
use App\Models\GameEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DeliveryAttempt>
 */
class DeliveryAttemptFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'game_event_id' => GameEvent::factory(),
            'attempt_number' => 1,
            'response_status' => $this->faker->randomElement([200, 201]),
            'success' => true,
            'error' => null,
            'duration_ms' => $this->faker->numberBetween(50, 500),
        ];
    }

    /**
     * An attempt that failed with a server error.
     */
    public function serverError(): static
    {
        return $this->state(fn () => [
            'response_status' => 503,
            'success' => false,
            'error' => 'HTTP 503',
        ]);
    }

    /**
     * An attempt that never got a response (timeout).
     */
    public function timedOut(): static
    {
        return $this->state(fn () => [
            'response_status' => null,
            'success' => false,
            'error' => 'connection error: timed out',
            'duration_ms' => 5000,
        ]);
    }
}
