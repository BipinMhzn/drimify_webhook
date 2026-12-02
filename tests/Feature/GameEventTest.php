<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Enums\EventType;
use App\Models\GameEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_existing_event_id_is_never_duplicated(): void
    {
        $existing = GameEvent::factory()->create(['event_id' => 'evt_taken1']);

        $result = GameEvent::firstOrCreate(
            ['event_id' => 'evt_taken1'],
            [
                'event_type' => EventType::GameCompleted,
                'payload' => ['event_id' => 'evt_taken1'],
                'target_url' => 'https://client.example.com/hooks/42',
                'status' => EventStatus::Pending,
            ],
        );

        $this->assertTrue($result->is($existing));
        $this->assertSame(1, GameEvent::count());
    }
}
