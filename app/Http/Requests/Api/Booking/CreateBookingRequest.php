<?php

namespace App\Http\Requests\Api\Booking;

use Illuminate\Foundation\Http\FormRequest;

class CreateBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'stylist_id' => 'required|string|exists:stylists,id',
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'required|string|exists:services,id',
            'booking_date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'booking_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:500',
            'discount_code' => 'nullable|string|max:20|exists:discounts,code',
        ];
    }
}
