<?php

namespace Tests\Feature\Phase2;

use App\Models\Stylist;
use App\Models\User;
use Database\Seeders\StylistSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StylistTest extends TestCase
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

    public function test_list_stylists(): void
    {
        $this->seed(StylistSeeder::class);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/stylists');

        $response->assertStatus(200)
            ->assertJsonCount(6, 'data');
    }

    public function test_filter_stylists_by_specialization(): void
    {
        $this->seed(StylistSeeder::class);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/stylists?specialization=Color Specialist');

        $response->assertStatus(200);

        foreach ($response->json('data') as $item) {
            $this->assertEquals('Color Specialist', $item['specialization']);
        }
    }

    public function test_show_stylist_detail(): void
    {
        $this->seed(StylistSeeder::class);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/stylists/sty-001');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => ['skills', 'bio', 'reviews'],
            ]);
    }

    public function test_show_stylist_404(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/stylists/nonexistent');

        $response->assertStatus(404);
    }

    public function test_search_stylists(): void
    {
        $this->seed(StylistSeeder::class);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/stylists/search?q=nadia');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }
}
