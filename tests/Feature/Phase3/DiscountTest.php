<?php

namespace Tests\Feature\Phase3;

use App\Models\Discount;
use App\Models\User;
use Database\Seeders\DiscountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiscountTest extends TestCase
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

    public function test_list_active_promos(): void
    {
        $this->seed(DiscountSeeder::class);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/discounts/active');

        $response->assertStatus(200);
    }

    public function test_validate_discount_with_sufficient_subtotal(): void
    {
        Discount::create([
            'code' => 'PROMO10',
            'title' => 'Diskon 10%',
            'percent' => 10,
            'max_amount' => 50000,
            'min_spend' => 100000,
            'start_date' => now()->subDay(),
            'end_date' => now()->addMonth(),
            'is_active' => true,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/discounts/validate', [
                'code' => 'PROMO10',
                'subtotal' => 200000,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.applicable', true);
    }

    public function test_validate_discount_with_insufficient_subtotal(): void
    {
        Discount::create([
            'code' => 'PROMO10',
            'title' => 'Diskon 10%',
            'percent' => 10,
            'max_amount' => 50000,
            'min_spend' => 100000,
            'start_date' => now()->subDay(),
            'end_date' => now()->addMonth(),
            'is_active' => true,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/discounts/validate', [
                'code' => 'PROMO10',
                'subtotal' => 50000,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.applicable', false);
    }

    public function test_validate_discount_invalid_code(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/discounts/validate', [
                'code' => 'NONEXISTENT',
                'subtotal' => 100000,
            ]);

        $response->assertStatus(422);
    }
}
