<?php

namespace App\Services\Booking;

use App\Models\Discount;
use Illuminate\Support\Collection;

class BookingPricingService
{
    public function calculate(Collection $services, ?string $discountCode = null): array
    {
        $subtotal = $services->sum('price');
        $discountAmount = 0;
        $appliedCode = null;
        $appliedTitle = null;

        if ($discountCode) {
            $discount = Discount::active()->where('code', $discountCode)->first();
            if ($discount && $subtotal >= $discount->min_spend) {
                $rawDiscount = $subtotal * ($discount->percent / 100);
                $discountAmount = min($rawDiscount, $discount->max_amount);
                $appliedCode = $discount->code;
                $appliedTitle = $discount->title;
            }
        }

        if ($discountAmount === 0) {
            $bestDiscount = Discount::active()
                ->where('min_spend', '<=', $subtotal)
                ->orderBy('min_spend', 'desc')
                ->first();

            if ($bestDiscount) {
                $rawDiscount = $subtotal * ($bestDiscount->percent / 100);
                $discountAmount = min($rawDiscount, $bestDiscount->max_amount);
                $appliedCode = $bestDiscount->code;
                $appliedTitle = $bestDiscount->title;
            }
        }

        return [
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'total_price' => $subtotal - $discountAmount,
            'applied_discount_code' => $appliedCode,
            'applied_discount_title' => $appliedTitle,
        ];
    }
}
