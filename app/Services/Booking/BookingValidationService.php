<?php

namespace App\Services\Booking;

use App\Models\Service;
use App\Models\Stylist;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class BookingValidationService
{
    public function __construct(
        private BookingAvailabilityService $availabilityService
    ) {}

    public function validateCreate(array $data): array
    {
        $stylist = Stylist::find($data['stylist_id']);
        if (!$stylist) {
            throw ValidationException::withMessages([
                'stylist_id' => ['Stylist tidak ditemukan'],
            ]);
        }

        $services = Service::whereIn('id', $data['service_ids'])->get();
        if ($services->count() !== count($data['service_ids'])) {
            throw ValidationException::withMessages([
                'service_ids' => ['Beberapa layanan tidak ditemukan'],
            ]);
        }

        $totalDuration = $services->sum('duration_minutes');

        $reason = $this->availabilityService->getUnavailabilityReason(
            $data['stylist_id'],
            $data['booking_date'],
            $data['booking_time'],
            $totalDuration
        );

        if ($reason) {
            throw ValidationException::withMessages([
                'booking_time' => [$reason],
            ]);
        }

        $pricing = (new BookingPricingService())->calculate(
            $services,
            $data['discount_code'] ?? null
        );

        return [
            'services' => $services,
            'totalDuration' => $totalDuration,
            'pricing' => $pricing,
        ];
    }
}
