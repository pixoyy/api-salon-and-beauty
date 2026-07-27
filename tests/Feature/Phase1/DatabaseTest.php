<?php

namespace Tests\Feature\Phase1;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Discount;
use App\Models\Review;
use App\Models\Service;
use App\Models\Stylist;
use App\Models\User;
use Database\Seeders\BookingSeeder;
use Database\Seeders\DiscountSeeder;
use Database\Seeders\ReviewSeeder;
use Database\Seeders\ServiceSeeder;
use Database\Seeders\StylistSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ApiResponseTestHelper
{
    use \App\Traits\ApiResponse;

    public function callSuccess(mixed $data, string $message = 'OK', int $code = 200): \Illuminate\Http\JsonResponse
    {
        return $this->success($data, $message, $code);
    }

    public function callError(string $message, mixed $errors = null, int $code = 400): \Illuminate\Http\JsonResponse
    {
        return $this->error($message, $errors, $code);
    }

    public function callCreated(mixed $data, string $message = 'Created'): \Illuminate\Http\JsonResponse
    {
        return $this->created($data, $message);
    }

    public function callNotFound(string $message = 'Resource tidak ditemukan'): \Illuminate\Http\JsonResponse
    {
        return $this->notFound($message);
    }

    public function callUnauthorized(string $message = 'Unauthenticated'): \Illuminate\Http\JsonResponse
    {
        return $this->unauthorized($message);
    }
}

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    protected function createStylist(string $id = 'sty-factory-1'): Stylist
    {
        return Stylist::create([
            'id' => $id,
            'name' => 'Test Stylist',
            'specialization' => 'Test',
            'rating' => 4.5,
            'review_count' => 10,
            'experience_years' => 5,
            'skills' => ['Skill A'],
        ]);
    }

    public function test_all_tables_exist(): void
    {
        $this->assertTrue(Schema::hasTable('stylists'));
        $this->assertTrue(Schema::hasTable('services'));
        $this->assertTrue(Schema::hasTable('discounts'));
        $this->assertTrue(Schema::hasTable('bookings'));
        $this->assertTrue(Schema::hasTable('booking_items'));
        $this->assertTrue(Schema::hasTable('reviews'));
    }

    public function test_tables_have_soft_deletes(): void
    {
        $columns = Schema::getColumnListing('users');
        $this->assertContains('deleted_at', $columns);

        $columns = Schema::getColumnListing('stylists');
        $this->assertContains('deleted_at', $columns);

        $columns = Schema::getColumnListing('services');
        $this->assertContains('deleted_at', $columns);

        $columns = Schema::getColumnListing('discounts');
        $this->assertContains('deleted_at', $columns);

        $columns = Schema::getColumnListing('bookings');
        $this->assertContains('deleted_at', $columns);

        $columns = Schema::getColumnListing('booking_items');
        $this->assertContains('deleted_at', $columns);

        $columns = Schema::getColumnListing('reviews');
        $this->assertContains('deleted_at', $columns);
    }

    public function test_booking_items_and_reviews_have_timestamps(): void
    {
        $bookingItemsColumns = Schema::getColumnListing('booking_items');
        $this->assertContains('created_at', $bookingItemsColumns);
        $this->assertContains('updated_at', $bookingItemsColumns);

        $reviewsColumns = Schema::getColumnListing('reviews');
        $this->assertContains('created_at', $reviewsColumns);
        $this->assertContains('updated_at', $reviewsColumns);
    }

    public function test_user_has_phone_and_image_url(): void
    {
        $columns = Schema::getColumnListing('users');
        $this->assertContains('phone', $columns);
        $this->assertContains('image_url', $columns);
    }

    public function test_stylist_has_json_skills(): void
    {
        $stylist = Stylist::create([
            'id' => 'sty-test',
            'name' => 'Test Stylist',
            'specialization' => 'Test',
            'rating' => 4.5,
            'review_count' => 10,
            'experience_years' => 5,
            'skills' => ['Skill A', 'Skill B'],
            'bio' => 'Test bio',
        ]);

        $this->assertIsArray($stylist->skills);
        $this->assertCount(2, $stylist->skills);
        $this->assertEquals('Skill A', $stylist->skills[0]);
    }

    public function test_user_has_many_bookings(): void
    {
        $user = User::factory()->create();
        $this->createStylist('sty-factory-1');

        Booking::create([
            'id' => 'bk-test-1',
            'customer_id' => $user->id,
            'stylist_id' => 'sty-factory-1',
            'booking_date' => '2026-07-01',
            'booking_time' => '10:00',
            'subtotal' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'status' => 'upcoming',
        ]);

        $this->assertCount(1, $user->bookings);
        $this->assertInstanceOf(Booking::class, $user->bookings->first());
    }

    public function test_booking_belongs_to_stylist(): void
    {
        $stylist = Stylist::create([
            'id' => 'sty-factory-2',
            'name' => 'Test Stylist',
            'specialization' => 'Test',
            'rating' => 4.5,
            'review_count' => 10,
            'experience_years' => 5,
            'skills' => ['Skill A'],
        ]);

        $user = User::factory()->create();

        $booking = Booking::create([
            'id' => 'bk-test-2',
            'customer_id' => $user->id,
            'stylist_id' => $stylist->id,
            'booking_date' => '2026-07-01',
            'booking_time' => '10:00',
            'subtotal' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'status' => 'upcoming',
        ]);

        $this->assertInstanceOf(Stylist::class, $booking->stylist);
        $this->assertEquals($stylist->id, $booking->stylist->id);
    }

    public function test_booking_has_many_items(): void
    {
        $user = User::factory()->create();
        $this->createStylist('sty-factory-3');

        Service::create([
            'id' => 'svc-test',
            'name' => 'Test Service',
            'category' => 'Test',
            'duration_minutes' => 30,
            'price' => 50000,
            'is_popular' => false,
        ]);

        Service::create([
            'id' => 'svc-test-2',
            'name' => 'Test Service 2',
            'category' => 'Test',
            'duration_minutes' => 30,
            'price' => 50000,
            'is_popular' => false,
        ]);

        $booking = Booking::create([
            'id' => 'bk-test-3',
            'customer_id' => $user->id,
            'stylist_id' => 'sty-factory-3',
            'booking_date' => '2026-07-01',
            'booking_time' => '10:00',
            'subtotal' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'status' => 'upcoming',
        ]);

        BookingItem::create([
            'booking_id' => $booking->id,
            'service_id' => 'svc-test',
            'service_name' => 'Test Service',
            'service_price' => 50000,
            'duration_minutes' => 30,
        ]);

        BookingItem::create([
            'booking_id' => $booking->id,
            'service_id' => 'svc-test-2',
            'service_name' => 'Test Service 2',
            'service_price' => 50000,
            'duration_minutes' => 30,
        ]);

        $this->assertCount(2, $booking->items);
        $this->assertInstanceOf(BookingItem::class, $booking->items->first());
    }

    public function test_booking_item_belongs_to_service(): void
    {
        $user = User::factory()->create();
        $this->createStylist('sty-factory-4');

        $service = Service::create([
            'id' => 'svc-test-rel',
            'name' => 'Test Service',
            'category' => 'Test',
            'duration_minutes' => 30,
            'price' => 50000,
            'is_popular' => false,
        ]);

        $booking = Booking::create([
            'id' => 'bk-test-4',
            'customer_id' => $user->id,
            'stylist_id' => 'sty-factory-4',
            'booking_date' => '2026-07-01',
            'booking_time' => '10:00',
            'subtotal' => 50000,
            'discount_amount' => 0,
            'total_price' => 50000,
            'status' => 'upcoming',
        ]);

        $item = BookingItem::create([
            'booking_id' => $booking->id,
            'service_id' => $service->id,
            'service_name' => 'Test Service',
            'service_price' => 50000,
            'duration_minutes' => 30,
        ]);

        $this->assertInstanceOf(Service::class, $item->service);
        $this->assertEquals($service->id, $item->service->id);
    }

    public function test_review_belongs_to_stylist_customer_and_booking(): void
    {
        $user = User::factory()->create();
        $stylist = Stylist::create([
            'id' => 'sty-factory-5',
            'name' => 'Test Stylist',
            'specialization' => 'Test',
            'rating' => 4.5,
            'review_count' => 10,
            'experience_years' => 5,
            'skills' => ['Skill A'],
        ]);
        $booking = Booking::create([
            'id' => 'bk-test-5',
            'customer_id' => $user->id,
            'stylist_id' => $stylist->id,
            'booking_date' => '2026-07-01',
            'booking_time' => '10:00',
            'subtotal' => 50000,
            'discount_amount' => 0,
            'total_price' => 50000,
            'status' => 'completed',
        ]);

        $review = Review::create([
            'stylist_id' => $stylist->id,
            'customer_id' => $user->id,
            'booking_id' => $booking->id,
            'rating' => 5,
            'comment' => 'Great!',
        ]);

        $this->assertInstanceOf(Stylist::class, $review->stylist);
        $this->assertInstanceOf(User::class, $review->customer);
        $this->assertInstanceOf(Booking::class, $review->booking);
    }

    public function test_discount_scope_active(): void
    {
        Discount::create([
            'code' => 'ACTIVE1',
            'title' => 'Active Discount',
            'percent' => 10,
            'max_amount' => 50000,
            'min_spend' => 100000,
            'start_date' => now()->subDays(1),
            'end_date' => now()->addDays(1),
            'is_active' => true,
        ]);

        Discount::create([
            'code' => 'EXPIRED1',
            'title' => 'Expired Discount',
            'percent' => 10,
            'max_amount' => 50000,
            'min_spend' => 100000,
            'start_date' => now()->subDays(10),
            'end_date' => now()->subDays(5),
            'is_active' => true,
        ]);

        $activeDiscounts = Discount::active()->get();

        $this->assertCount(1, $activeDiscounts);
        $this->assertEquals('ACTIVE1', $activeDiscounts->first()->code);
    }

    public function test_stylist_seeder(): void
    {
        $this->seed(StylistSeeder::class);

        $this->assertEquals(6, Stylist::count());
    }

    public function test_service_seeder(): void
    {
        $this->seed(ServiceSeeder::class);

        $this->assertEquals(8, Service::count());
    }

    public function test_discount_seeder(): void
    {
        $this->seed(DiscountSeeder::class);

        $this->assertEquals(6, Discount::count());
    }

    public function test_booking_seeder(): void
    {
        User::factory()->create(['id' => 1]);
        $this->seed([
            StylistSeeder::class,
            ServiceSeeder::class,
            DiscountSeeder::class,
            BookingSeeder::class,
        ]);

        $this->assertEquals(5, Booking::count());
        $this->assertGreaterThan(0, BookingItem::count());
    }

    public function test_review_seeder(): void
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

        $this->assertEquals(12, Review::count());
    }

    public function test_soft_delete_stylist(): void
    {
        Stylist::create([
            'id' => 'sty-del-test',
            'name' => 'To Delete',
            'specialization' => 'Test',
            'rating' => 4.0,
            'review_count' => 0,
            'experience_years' => 1,
            'skills' => ['Test'],
        ]);

        $this->assertEquals(1, Stylist::count());

        Stylist::first()->delete();

        $this->assertEquals(0, Stylist::count());
        $this->assertEquals(1, Stylist::withTrashed()->count());
    }

    public function test_api_response_format(): void
    {
        $helper = new ApiResponseTestHelper;
        $response = $helper->callSuccess(['foo' => 'bar'], 'OK');
        $data = $response->getData(true);

        $this->assertTrue($data['success']);
        $this->assertEquals('OK', $data['message']);
        $this->assertEquals(['foo' => 'bar'], $data['data']);
    }

    public function test_api_response_error(): void
    {
        $helper = new ApiResponseTestHelper;
        $response = $helper->callError('Terjadi error', ['field' => ['Required']], 400);
        $data = $response->getData(true);

        $this->assertFalse($data['success']);
        $this->assertEquals('Terjadi error', $data['message']);
        $this->assertEquals(['field' => ['Required']], $data['errors']);
    }

    public function test_api_response_created(): void
    {
        $helper = new ApiResponseTestHelper;
        $response = $helper->callCreated(['id' => 1], 'Created');
        $data = $response->getData(true);

        $this->assertTrue($data['success']);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function test_api_response_not_found(): void
    {
        $helper = new ApiResponseTestHelper;
        $response = $helper->callNotFound();
        $data = $response->getData(true);

        $this->assertFalse($data['success']);
        $this->assertEquals(404, $response->getStatusCode());
    }

    public function test_api_response_unauthorized(): void
    {
        $helper = new ApiResponseTestHelper;
        $response = $helper->callUnauthorized();
        $data = $response->getData(true);

        $this->assertFalse($data['success']);
        $this->assertEquals(401, $response->getStatusCode());
    }
}
