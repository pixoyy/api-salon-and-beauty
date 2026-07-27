<?php

namespace Tests\Feature\Phase4;

use App\Models\Booking;
use App\Models\Discount;
use App\Models\Service;
use App\Models\Stylist;
use App\Models\User;
use Database\Seeders\DiscountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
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

    public function test_dashboard_returns_all_sections(): void
    {
        Stylist::create([
            'id' => 'sty-dash-1',
            'name' => 'Test',
            'specialization' => 'Test',
            'rating' => 4.5,
            'review_count' => 10,
            'experience_years' => 5,
            'skills' => ['Skill A'],
        ]);

        Service::create([
            'id' => 'svc-dash-1',
            'name' => 'Popular Service',
            'category' => 'Test',
            'duration_minutes' => 60,
            'price' => 100000,
            'is_popular' => true,
        ]);

        Discount::create([
            'code' => 'DASH10',
            'title' => 'Dashboard Promo',
            'percent' => 10,
            'max_amount' => 50000,
            'min_spend' => 100000,
            'start_date' => now()->subDay(),
            'end_date' => now()->addMonth(),
            'is_active' => true,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/dashboard');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'greeting',
                    'promos',
                    'next_booking',
                    'quick_actions',
                    'popular_services',
                    'recommended_stylists',
                ],
            ])
            ->assertSee('Halo');
    }

    public function test_dashboard_next_booking_null_when_no_upcoming(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/dashboard');

        $response->assertStatus(200)
            ->assertJsonPath('data.next_booking', null);
    }

    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->getJson('/api/dashboard');

        $response->assertStatus(401);
    }
}
