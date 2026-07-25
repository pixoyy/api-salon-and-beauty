<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class BookingDetailResource extends BookingListResource
{
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'customer' => $this->whenLoaded('customer', fn () => [
                'id' => $this->customer->id,
                'name' => $this->customer->name,
                'phone' => $this->customer->phone,
            ]),
            'items' => $this->whenLoaded('items', fn () =>
                $this->items->map(fn ($item) => [
                    'service_id' => $item->service_id,
                    'service_name' => $item->service_name,
                    'service_price' => (int) $item->service_price,
                    'duration_minutes' => $item->duration_minutes,
                ])
            ),
            'notes' => $this->notes,
            'discount_code' => $this->discount_code,
            'discount_amount' => (int) $this->discount_amount,
            'cancelled_at' => $this->cancelled_at,
            'cancellation_reason' => $this->cancellation_reason,
        ]);
    }
}
