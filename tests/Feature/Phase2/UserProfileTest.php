<?php

namespace Tests\Feature\Phase2;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'name' => 'Ayu Lestari',
            'email' => 'ayu@example.com',
            'phone' => '08123456789',
        ]);
        $this->token = $this->user->createToken('test')->plainTextToken;
    }

    public function test_show_profile(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/user/profile');

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Ayu Lestari')
            ->assertJsonPath('data.email', 'ayu@example.com')
            ->assertJsonPath('data.phone', '08123456789');
    }

    public function test_update_profile(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->putJson('/api/user/profile', [
                'name' => 'Ayu Baru',
                'email' => 'ayu@example.com',
                'phone' => '08123456789',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Ayu Baru');
    }

    public function test_update_profile_duplicate_email(): void
    {
        User::factory()->create(['email' => 'other@example.com']);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->putJson('/api/user/profile', [
                'name' => 'Ayu Lestari',
                'email' => 'other@example.com',
                'phone' => '08123456789',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }

    public function test_change_password(): void
    {
        $this->user->update(['password' => bcrypt('rahasia123')]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/user/change-password', [
                'old_password' => 'rahasia123',
                'new_password' => 'baru456',
                'new_password_confirmation' => 'baru456',
            ]);

        $response->assertStatus(200);
    }

    public function test_change_password_wrong_old(): void
    {
        $this->user->update(['password' => bcrypt('rahasia123')]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/user/change-password', [
                'old_password' => 'salah',
                'new_password' => 'baru456',
                'new_password_confirmation' => 'baru456',
            ]);

        $response->assertStatus(422);
    }
}
