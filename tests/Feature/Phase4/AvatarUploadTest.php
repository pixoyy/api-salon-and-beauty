<?php

namespace Tests\Feature\Phase4;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AvatarUploadTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected string $token;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '08123456789',
        ]);
        $this->token = $this->user->createToken('test')->plainTextToken;
    }

    public function test_upload_avatar_successfully(): void
    {
        $file = UploadedFile::fake()->create('avatar.jpg', 100, 'image/jpeg');

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->putJson('/api/user/profile', [
                'name' => $this->user->name,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
                'avatar' => $file,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.image_url', fn ($url) => str_contains($url, 'avatars/'));

        Storage::disk('public')->assertExists('avatars/' . $file->hashName());
    }

    public function test_upload_non_image_fails(): void
    {
        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->putJson('/api/user/profile', [
                'name' => $this->user->name,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
                'avatar' => $file,
            ]);

        $response->assertStatus(422);
    }

    public function test_upload_file_too_large_fails(): void
    {
        $file = UploadedFile::fake()->create('large.jpg', 3000, 'image/jpeg');

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->putJson('/api/user/profile', [
                'name' => $this->user->name,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
                'avatar' => $file,
            ]);

        $response->assertStatus(422);
    }
}
