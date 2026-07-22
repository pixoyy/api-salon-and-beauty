<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DiscountResource;
use App\Models\Discount;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    use ApiResponse;

    public function active(): JsonResponse
    {
        return $this->success(
            DiscountResource::collection(Discount::active()->get()),
            'Promo aktif'
        );
    }

    public function validate(Request $request): JsonResponse
    {
        $request->validate([
            'subtotal' => 'required|numeric|min:0',
            'code' => 'required|string|exists:discounts,code',
        ]);

        $discount = Discount::active()->where('code', $request->code)->first();

        if (!$discount || $request->subtotal < $discount->min_spend) {
            return $this->success([
                'applicable' => false,
                'discount_amount' => 0,
            ], 'Diskon tidak berlaku');
        }

        $rawDiscount = $request->subtotal * ($discount->percent / 100);
        $discountAmount = min($rawDiscount, $discount->max_amount);

        return $this->success([
            'applicable' => true,
            'discount_amount' => $discountAmount,
            'code' => $discount->code,
            'title' => $discount->title,
            'percent' => $discount->percent,
            'max_amount' => $discount->max_amount,
        ], 'Diskon berlaku');
    }
}
