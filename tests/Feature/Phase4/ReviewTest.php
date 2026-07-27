<?php

namespace Tests\Feature\Phase4;

use App\Models\Stylist;
use App\Models\User;
use Database\Seeders\ReviewSeeder;
use Database\Seeders\StylistSeeder;
use Database\Seeders\BookingSeeder;
use Database\Seeders\ServiceSeeder;
use Database\Seeders\DiscountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['id' => 999]);
        $this->token = $this->user->createToken('test')->plainTextToken;
    }

    public function test_create_review_updates_stylist_rating(): void
    {
        $stylist = Stylist::create([
            'id' => 'sty-review-1',
            'name' => 'Test Stylist',
            'specialization' => 'Test',
            'rating' => 0,
            'review_count' => 0,
            'experience_years' => 5,
            'skills' => ['Skill A'],
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/reviews', [
                'stylist_id' => $stylist->id,
                'rating' => 5,
                'comment' => 'Great service!',
            ]);

        $response->assertStatus(201);

        $stylist->refresh();
        $this->assertEquals(5.0, $stylist->rating);
        $this->assertEquals(1, $stylist->review_count);
    }

    public function test_list_reviews_for_stylist_paginated(): void
    {
        User::factory()->create(['id' => 1]);
        User::factory()->create(['id' => 2]);

        $this->seed([
            StylistSeeder::class,
            ServiceSeeder::class,
            DiscountSeeder::class,
            BookingSeeder::class,
            ReviewSeeder::class,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/stylists/sty-001/reviews');

        $response->assertStatus(200);
    }
}
