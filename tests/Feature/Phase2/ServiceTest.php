<?php

namespace Tests\Feature\Phase2;

use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceTest extends TestCase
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

    public function test_list_services(): void
    {
        $this->seed(ServiceSeeder::class);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/services');

        $response->assertStatus(200)
            ->assertJsonCount(8, 'data');
    }

    public function test_filter_services_by_category(): void
    {
        $this->seed(ServiceSeeder::class);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/services?category=Haircut');

        $response->assertStatus(200);

        foreach ($response->json('data') as $item) {
            $this->assertEquals('Haircut', $item['category']);
        }
    }

    public function test_show_service_detail(): void
    {
        $this->seed(ServiceSeeder::class);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/services/svc-001');

        $response->assertStatus(200)
            ->assertJsonPath('data.id', 'svc-001')
            ->assertJsonStructure([
                'data' => ['id', 'name', 'category', 'price', 'duration_minutes', 'is_popular'],
            ]);
    }

    public function test_show_service_404(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/services/nonexistent');

        $response->assertStatus(404);
    }

    public function test_search_services(): void
    {
        $this->seed(ServiceSeeder::class);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/services/search?q=spa');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }
}
