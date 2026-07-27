<?php

namespace Tests\Unit\Services;

use App\Models\Discount;
use App\Models\Service;
use App\Services\Booking\BookingPricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class BookingPricingServiceTest extends TestCase
{
    use RefreshDatabase;

    protected BookingPricingService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(BookingPricingService::class);
    }

    protected function makeServices(array $prices): Collection
    {
        return collect($prices)->map(fn ($price, $i) =>
            Service::create([
                'id' => 'svc-price-' . $i,
                'name' => 'Service ' . $i,
                'category' => 'Test',
                'duration_minutes' => 30 * ($i + 1),
                'price' => $price,
                'is_popular' => false,
            ])
        );
    }

    public function test_calculates_subtotal_correctly(): void
    {
        $services = $this->makeServices([50000, 75000]);

        $result = $this->service->calculate($services);

        $this->assertEquals(125000, $result['subtotal']);
        $this->assertEquals(125000, $result['total_price']);
        $this->assertEquals(0, $result['discount_amount']);
    }

    public function test_applies_best_auto_discount(): void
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

        Discount::create([
            'code' => 'PROMO20',
            'title' => 'Diskon 20%',
            'percent' => 20,
            'max_amount' => 100000,
            'min_spend' => 200000,
            'start_date' => now()->subDay(),
            'end_date' => now()->addMonth(),
            'is_active' => true,
        ]);

        $services = $this->makeServices([150000]);

        $result = $this->service->calculate($services);

        $this->assertEquals(150000, $result['subtotal']);
        $this->assertEquals('PROMO10', $result['applied_discount_code']);
    }

    public function test_capped_discount_at_max_amount(): void
    {
        Discount::create([
            'code' => 'CAPPED',
            'title' => 'Capped Discount',
            'percent' => 50,
            'max_amount' => 20000,
            'min_spend' => 50000,
            'start_date' => now()->subDay(),
            'end_date' => now()->addMonth(),
            'is_active' => true,
        ]);

        $services = $this->makeServices([100000]);

        $result = $this->service->calculate($services);

        $this->assertEquals(20000, $result['discount_amount']);
        $this->assertEquals(80000, $result['total_price']);
    }

    public function test_no_discount_if_subtotal_below_min_spend(): void
    {
        Discount::create([
            'code' => 'HIGHMIN',
            'title' => 'High Min Spend',
            'percent' => 10,
            'max_amount' => 50000,
            'min_spend' => 200000,
            'start_date' => now()->subDay(),
            'end_date' => now()->addMonth(),
            'is_active' => true,
        ]);

        $services = $this->makeServices([50000]);

        $result = $this->service->calculate($services);

        $this->assertEquals(0, $result['discount_amount']);
        $this->assertNull($result['applied_discount_code']);
    }

    public function test_uses_specific_discount_code_if_provided(): void
    {
        Discount::create([
            'code' => 'SPECIFIC',
            'title' => 'Specific Discount',
            'percent' => 15,
            'max_amount' => 50000,
            'min_spend' => 50000,
            'start_date' => now()->subDay(),
            'end_date' => now()->addMonth(),
            'is_active' => true,
        ]);

        Discount::create([
            'code' => 'AUTO',
            'title' => 'Auto Discount',
            'percent' => 5,
            'max_amount' => 50000,
            'min_spend' => 50000,
            'start_date' => now()->subDay(),
            'end_date' => now()->addMonth(),
            'is_active' => true,
        ]);

        $services = $this->makeServices([100000]);

        $result = $this->service->calculate($services, 'SPECIFIC');

        $this->assertEquals('SPECIFIC', $result['applied_discount_code']);
        $this->assertEquals(15000, $result['discount_amount']);
    }
}
