<?php

namespace Tests\Feature\Phase3;

use App\Models\Discount;
use App\Models\Service;
use App\Models\Stylist;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected string $token;
    protected Stylist $stylist;
    protected Service $service1;
    protected Service $service2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('test')->plainTextToken;

        $this->stylist = Stylist::create([
            'id' => 'sty-bk-test',
            'name' => 'Test Stylist',
            'specialization' => 'Test',
            'rating' => 4.5,
            'review_count' => 10,
            'experience_years' => 5,
            'skills' => ['Skill A'],
        ]);

        $this->service1 = Service::create([
            'id' => 'svc-bk-1',
            'name' => 'Haircut Basic',
            'category' => 'Haircut',
            'duration_minutes' => 45,
            'price' => 95000,
            'is_popular' => true,
        ]);

        $this->service2 = Service::create([
            'id' => 'svc-bk-2',
            'name' => 'Hair Spa Relax',
            'category' => 'Treatment',
            'duration_minutes' => 75,
            'price' => 175000,
            'is_popular' => false,
        ]);
    }

    public function test_create_booking_successfully(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/bookings', [
                'stylist_id' => $this->stylist->id,
                'service_ids' => [$this->service1->id, $this->service2->id],
                'booking_date' => now()->addDays(1)->format('Y-m-d'),
                'booking_time' => '10:00',
                'notes' => 'Test booking',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'data' => ['id', 'booking_code', 'status', 'items', 'stylist'],
            ]);

        $this->assertDatabaseHas('bookings', ['customer_id' => $this->user->id]);
    }

    public function test_create_booking_fails_without_required_fields(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/bookings', []);

        $response->assertStatus(422);
    }

    public function test_create_booking_fails_when_slot_occupied(): void
    {
        $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/bookings', [
                'stylist_id' => $this->stylist->id,
                'service_ids' => [$this->service1->id],
                'booking_date' => now()->addDays(1)->format('Y-m-d'),
                'booking_time' => '10:00',
            ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/bookings', [
                'stylist_id' => $this->stylist->id,
                'service_ids' => [$this->service1->id],
                'booking_date' => now()->addDays(1)->format('Y-m-d'),
                'booking_time' => '10:00',
            ]);

        $response->assertStatus(422);
    }

    public function test_list_bookings_for_authenticated_user(): void
    {
        $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/bookings', [
                'stylist_id' => $this->stylist->id,
                'service_ids' => [$this->service1->id],
                'booking_date' => now()->addDays(1)->format('Y-m-d'),
                'booking_time' => '10:00',
            ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/bookings');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_cancel_booking(): void
    {
        $createResponse = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/bookings', [
                'stylist_id' => $this->stylist->id,
                'service_ids' => [$this->service1->id],
                'booking_date' => now()->addDays(1)->format('Y-m-d'),
                'booking_time' => '10:00',
            ]);

        $bookingId = $createResponse->json('data.id');

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->patchJson("/api/bookings/{$bookingId}/cancel", [
                'reason' => 'Change of plans',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'cancelled');
    }

    public function test_available_slots_returns_array(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/bookings/available-slots?' . http_build_query([
                'stylist_id' => $this->stylist->id,
                'date' => now()->addDays(1)->format('Y-m-d'),
            ]));

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => ['slots', 'duration_minutes'],
            ]);
    }

    public function test_check_availability_returns_true_for_free_slot(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/bookings/check-availability?' . http_build_query([
                'stylist_id' => $this->stylist->id,
                'date' => now()->addDays(1)->format('Y-m-d'),
                'time' => '10:00',
                'service_ids' => [$this->service1->id],
            ]));

        $response->assertStatus(200)
            ->assertJsonPath('data.available', true);
    }

    public function test_create_booking_with_discount(): void
    {
        Discount::create([
            'code' => 'NEW10',
            'title' => 'New User 10%',
            'percent' => 10,
            'max_amount' => 50000,
            'min_spend' => 100000,
            'start_date' => now()->subDay(),
            'end_date' => now()->addMonth(),
            'is_active' => true,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/bookings', [
                'stylist_id' => $this->stylist->id,
                'service_ids' => [$this->service1->id, $this->service2->id],
                'booking_date' => now()->addDays(2)->format('Y-m-d'),
                'booking_time' => '10:00',
                'discount_code' => 'NEW10',
            ]);

        $response->assertStatus(201);

        $total = $response->json('data.total_price');
        $this->assertLessThan(270000, $total);
    }
}
