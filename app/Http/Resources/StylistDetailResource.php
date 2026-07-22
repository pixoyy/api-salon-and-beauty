<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class StylistDetailResource extends StylistResource
{
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'bio' => $this->bio,
            'reviews' => $this->reviews->map(fn ($review) => [
                'id' => $review->id,
                'customer_name' => $review->customer->name,
                'rating' => $review->rating,
                'comment' => $review->comment,
                'created_at' => $review->created_at,
            ]),
        ]);
    }
}
