<?php

namespace Tests\Feature\Phase4;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Stylist;
use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Database\Seeders\StylistSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('test')->plainTextToken;
    }

    public function test_search_stylists_with_min_rating(): void
    {
        $this->seed(StylistSeeder::class);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/stylists/search?min_rating=4.9');

        $response->assertStatus(200);

        foreach ($response->json('data') as $item) {
            $this->assertGreaterThanOrEqual(4.9, (float) $item['rating']);
        }
    }

    public function test_search_services_with_price_range(): void
    {
        $this->seed(ServiceSeeder::class);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/services/search?min_price=100000&max_price=200000');

        $response->assertStatus(200);

        foreach ($response->json('data') as $item) {
            $this->assertGreaterThanOrEqual(100000, (float) $item['price']);
            $this->assertLessThanOrEqual(200000, (float) $item['price']);
        }
    }

    public function test_list_bookings_with_date_range(): void
    {
        $stylist = Stylist::create([
            'id' => 'sty-srch-1',
            'name' => 'Test',
            'specialization' => 'Test',
            'rating' => 4.5,
            'review_count' => 10,
            'experience_years' => 5,
            'skills' => ['Skill A'],
        ]);

        Booking::create([
            'id' => 'bk-srch-1',
            'customer_id' => $this->user->id,
            'stylist_id' => $stylist->id,
            'booking_date' => '2026-08-01',
            'booking_time' => '10:00',
            'subtotal' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'status' => 'upcoming',
        ]);

        Booking::create([
            'id' => 'bk-srch-2',
            'customer_id' => $this->user->id,
            'stylist_id' => $stylist->id,
            'booking_date' => '2026-09-01',
            'booking_time' => '10:00',
            'subtotal' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'status' => 'upcoming',
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/bookings?date_from=2026-08-01&date_to=2026-08-31');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }
}
