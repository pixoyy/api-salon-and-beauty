<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StylistResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'specialization' => $this->specialization,
            'rating' => $this->rating,
            'review_count' => $this->review_count,
            'experience_years' => $this->experience_years,
            'photo_url' => $this->photo_url,
            'skills' => $this->skills,
        ];
    }
}
