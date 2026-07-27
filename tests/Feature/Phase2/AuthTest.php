<?php

namespace Tests\Feature\Phase2;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Ayu Lestari',
            'email' => 'ayu@example.com',
            'phone' => '08123456789',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => ['user', 'token'],
            ]);
    }

    public function test_user_cannot_register_duplicate_email(): void
    {
        User::factory()->create(['email' => 'ayu@example.com']);

        $response = $this->postJson('/api/auth/register', [
            'name' => 'Ayu Lestari',
            'email' => 'ayu@example.com',
            'phone' => '08123456789',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }

    public function test_user_can_login(): void
    {
        User::factory()->create([
            'email' => 'ayu@example.com',
            'password' => bcrypt('rahasia123'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'identifier' => 'ayu@example.com',
            'password' => 'rahasia123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => ['user', 'token'],
            ]);
    }

    public function test_user_can_login_with_phone(): void
    {
        User::factory()->create([
            'email' => 'ayu@example.com',
            'phone' => '08123456789',
            'password' => bcrypt('rahasia123'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'identifier' => '08123456789',
            'password' => 'rahasia123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => ['user', 'token'],
            ]);
    }

    public function test_user_cannot_login_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'ayu@example.com',
            'password' => bcrypt('rahasia123'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'identifier' => 'ayu@example.com',
            'password' => 'salah',
        ]);

        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_access_me(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/auth/me');

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $user->id);
    }

    public function test_unauthenticated_user_cannot_access_me(): void
    {
        $response = $this->getJson('/api/auth/me');

        $response->assertStatus(401);
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/auth/logout');

        $response->assertStatus(200);

        $this->assertCount(0, $user->tokens);
    }

    public function test_deleted_token_is_invalid(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;
        $user->tokens()->delete();

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/auth/me');

        $response->assertStatus(401);
    }
}
