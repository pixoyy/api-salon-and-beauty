<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'booking_code' => $this->booking_code,
            'status' => $this->status,
            'booking_date' => $this->booking_date,
            'booking_time' => $this->booking_time,
            'stylist' => $this->whenLoaded('stylist', fn () => [
                'id' => $this->stylist->id,
                'name' => $this->stylist->name,
            ]),
            'items' => $this->whenLoaded('items', fn () =>
                $this->items->map(fn ($item) => [
                    'service_id' => $item->service_id,
                    'service_name' => $item->service_name,
                ])
            ),
            'subtotal' => (int) $this->subtotal,
            'discount_amount' => (int) $this->discount_amount,
            'total_price' => (int) $this->total_price,
            'created_at' => $this->created_at,
        ];
    }
}
