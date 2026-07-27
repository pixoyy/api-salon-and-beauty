<?php

namespace Database\Seeders;

use App\Models\Discount;
use Illuminate\Database\Seeder;

class DiscountSeeder extends Seeder
{
    public function run(): void
    {
        $discounts = [
            [
                'code' => 'WEDDING50',
                'title' => 'Wedding Season Special',
                'percent' => 50,
                'max_amount' => 200000,
                'min_spend' => 600000,
                'start_date' => '2026-07-01',
                'end_date' => '2026-07-31',
                'is_active' => true,
            ],
            [
                'code' => 'SAVE20K',
                'title' => 'Save More on Your Beauty Session',
                'percent' => 20,
                'max_amount' => 50000,
                'min_spend' => 100000,
                'start_date' => '2026-06-15',
                'end_date' => '2026-07-31',
                'is_active' => true,
            ],
            [
                'code' => 'SPEND150',
                'title' => 'Special Treat for Minimum Spend',
                'percent' => 30,
                'max_amount' => 75000,
                'min_spend' => 150000,
                'start_date' => '2026-07-01',
                'end_date' => '2026-08-15',
                'is_active' => true,
            ],
            [
                'code' => 'BEAUTYDEAL',
                'title' => 'Glow Up & Save More',
                'percent' => 15,
                'max_amount' => 30000,
                'min_spend' => 90000,
                'start_date' => '2026-07-01',
                'end_date' => '2026-07-31',
                'is_active' => true,
            ],
            [
                'code' => 'BIGSAVE35',
                'title' => 'Bigger Spend, Bigger Discount',
                'percent' => 35,
                'max_amount' => 85000,
                'min_spend' => 200000,
                'start_date' => '2026-07-15',
                'end_date' => '2026-08-31',
                'is_active' => true,
            ],
            [
                'code' => 'LUXE50',
                'title' => 'Luxury Beauty Deals Await',
                'percent' => 50,
                'max_amount' => 200000,
                'min_spend' => 500000,
                'start_date' => '2026-07-20',
                'end_date' => '2026-08-20',
                'is_active' => true,
            ],
        ];

        foreach ($discounts as $discount) {
            Discount::create($discount);
        }
    }
}
