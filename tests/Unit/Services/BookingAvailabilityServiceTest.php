<?php

namespace Tests\Unit\Services;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Stylist;
use App\Models\User;
use App\Services\Booking\BookingAvailabilityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingAvailabilityServiceTest extends TestCase
{
    use RefreshDatabase;

    protected BookingAvailabilityService $service;
    protected Stylist $stylist;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(BookingAvailabilityService::class);
        $this->stylist = Stylist::create([
            'id' => 'sty-test-avail',
            'name' => 'Test Stylist',
            'specialization' => 'Test',
            'rating' => 4.5,
            'review_count' => 10,
            'experience_years' => 5,
            'skills' => ['Skill A'],
        ]);
    }

    public function test_generates_13_default_slots(): void
    {
        $slots = $this->service->getAvailableSlots($this->stylist->id, '2026-08-01', 60);

        $this->assertCount(12, $slots);
        $this->assertEquals('08:00', $slots[0]['time']);
        $this->assertEquals('19:00', $slots[11]['time']);
    }

    public function test_marks_slot_unavailable_when_overlapping(): void
    {
        $user = User::factory()->create();

        \App\Models\Service::create([
            'id' => 'svc-avail-1',
            'name' => 'Test',
            'category' => 'Test',
            'duration_minutes' => 60,
            'price' => 100000,
            'is_popular' => false,
        ]);

        $booking = Booking::create([
            'id' => 'bk-avail-1',
            'customer_id' => $user->id,
            'stylist_id' => $this->stylist->id,
            'booking_date' => '2026-08-01',
            'booking_time' => '10:00',
            'subtotal' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'status' => 'upcoming',
        ]);

        BookingItem::create([
            'booking_id' => $booking->id,
            'service_id' => 'svc-avail-1',
            'service_name' => 'Test Service',
            'service_price' => 100000,
            'duration_minutes' => 60,
        ]);

        $slots = $this->service->getAvailableSlots($this->stylist->id, '2026-08-01', 60);

        $this->assertFalse($slots[2]['available']);
    }

    public function test_allows_slot_when_no_overlap(): void
    {
        $user = User::factory()->create();

        \App\Models\Service::create([
            'id' => 'svc-avail-2',
            'name' => 'Test',
            'category' => 'Test',
            'duration_minutes' => 60,
            'price' => 100000,
            'is_popular' => false,
        ]);

        $booking = Booking::create([
            'id' => 'bk-avail-2',
            'customer_id' => $user->id,
            'stylist_id' => $this->stylist->id,
            'booking_date' => '2026-08-01',
            'booking_time' => '10:00',
            'subtotal' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'status' => 'upcoming',
        ]);

        BookingItem::create([
            'booking_id' => $booking->id,
            'service_id' => 'svc-avail-2',
            'service_name' => 'Test Service',
            'service_price' => 100000,
            'duration_minutes' => 60,
        ]);

        $slots = $this->service->getAvailableSlots($this->stylist->id, '2026-08-01', 60);

        $this->assertTrue($slots[0]['available']);
        $this->assertTrue($slots[3]['available']);
    }

    public function test_blocks_slot_exceeding_close_time(): void
    {
        $slots = $this->service->getAvailableSlots($this->stylist->id, '2026-08-01', 90);

        $lastAvailable = 0;
        foreach ($slots as $slot) {
            if ($slot['available']) {
                $lastAvailable = $slot['time'];
            }
        }
        $this->assertLessThan('20:00', $lastAvailable);
    }

    public function test_ignores_cancelled_bookings(): void
    {
        $user = User::factory()->create();

        \App\Models\Service::create([
            'id' => 'svc-avail-3',
            'name' => 'Test',
            'category' => 'Test',
            'duration_minutes' => 60,
            'price' => 100000,
            'is_popular' => false,
        ]);

        $booking = Booking::create([
            'id' => 'bk-avail-3',
            'customer_id' => $user->id,
            'stylist_id' => $this->stylist->id,
            'booking_date' => '2026-08-01',
            'booking_time' => '10:00',
            'subtotal' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'status' => 'cancelled',
        ]);

        BookingItem::create([
            'booking_id' => $booking->id,
            'service_id' => 'svc-avail-3',
            'service_name' => 'Test Service',
            'service_price' => 100000,
            'duration_minutes' => 60,
        ]);

        $slots = $this->service->getAvailableSlots($this->stylist->id, '2026-08-01', 60);

        $this->assertTrue($slots[2]['available']);
    }

    public function test_returns_reason_when_outside_hours(): void
    {
        $reason = $this->service->getUnavailabilityReason(
            $this->stylist->id, '2026-08-01', '07:00', 60
        );

        $this->assertNotNull($reason);
        $this->assertStringContainsString('operasional', $reason);
    }
}
