<?php

namespace App\Http\Requests\Api\Booking;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'booking_date' => 'sometimes|date_format:Y-m-d|after_or_equal:today',
            'booking_time' => 'sometimes|date_format:H:i',
            'notes' => 'nullable|string|max:500',
        ];
    }
}
