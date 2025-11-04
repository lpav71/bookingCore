<?php

namespace Tests\Feature;

use App\Models\Guide;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HuntingBookingControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_booking()
    {
        $guide = Guide::factory()->create();

        $payload = [
            'tour_name' => 'Elk Hunting',
            'hunter_name' => 'John Doe',
            'guide_id' => $guide->id,
            'date' => now()->addDays(10)->format('Y-m-d'),
            'participants_count' => 3,
        ];

        $response = $this->postJson('/api/bookings', $payload);

        $response->assertStatus(201)
                 ->assertJsonFragment(['message' => 'Бронирование успешно создано.']); // Исправлено на русский

        $this->assertDatabaseHas('hunting_bookings', [
            'tour_name' => 'Elk Hunting',
            'hunter_name' => 'John Doe',
        ]);
    }

    public function test_cannot_create_booking_when_guide_is_busy()
    {
        $guide = Guide::factory()->create();
        $date = now()->addDays(2)->format('Y-m-d'); // Используем завтра или послезавтра

        // Создаем первое бронирование через API
        $firstPayload = [
            'tour_name' => 'First Hunting',
            'hunter_name' => 'First Hunter',
            'guide_id' => $guide->id,
            'date' => $date,
            'participants_count' => 2,
        ];

        $firstResponse = $this->postJson('/api/bookings', $firstPayload);
        $firstResponse->assertStatus(201);

        // Пытаемся создать второе на ту же дату
        $secondPayload = [
            'tour_name' => 'Second Hunting',
            'hunter_name' => 'Second Hunter',
            'guide_id' => $guide->id,
            'date' => $date,
            'participants_count' => 3,
        ];

        $secondResponse = $this->postJson('/api/bookings', $secondPayload);

        $secondResponse->assertStatus(422)
                       ->assertJsonFragment(['message' => 'Гид недоступен на выбранную дату.']);
    }

    public function test_cannot_create_booking_with_inactive_guide()
    {
        $guide = Guide::factory()->create(['is_active' => false]);

        $payload = [
            'tour_name' => 'Deer Hunting',
            'hunter_name' => 'Bob Wilson',
            'guide_id' => $guide->id,
            'date' => now()->addDays(7)->format('Y-m-d'),
            'participants_count' => 2,
        ];

        $response = $this->postJson('/api/bookings', $payload);

        $response->assertStatus(422)
                 ->assertJsonFragment(['message' => 'Выбранный гид неактивен.']); // Исправлено на русский
    }

    public function test_cannot_create_booking_with_too_many_participants()
    {
        $guide = Guide::factory()->create();

        $payload = [
            'tour_name' => 'Deer Hunting',
            'hunter_name' => 'Bob Wilson',
            'guide_id' => $guide->id,
            'date' => now()->addDays(7)->format('Y-m-d'),
            'participants_count' => 15,
        ];

        $response = $this->postJson('/api/bookings', $payload);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['participants_count']);
    }
}
