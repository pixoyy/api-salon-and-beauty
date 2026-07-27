<?php

namespace App\Services\Booking;

use App\Models\Booking;

class BookingAvailabilityService
{
    const OPEN_TIME = '08:00';
    const CLOSE_TIME = '21:00';
    const SLOT_DURATION_MINUTES = 60;

    public function getAvailableSlots(string $stylistId, string $date, int $durationMinutes): array
    {
        $slots = $this->generateDefaultSlots();

        $bookings = Booking::where('stylist_id', $stylistId)
            ->where('booking_date', $date)
            ->whereIn('status', ['upcoming', 'on_going'])
            ->with('items')
            ->get();

        foreach ($slots as &$slot) {
            $startMinutes = $this->timeToMinutes($slot['time']);
            $endMinutes = $startMinutes + $durationMinutes;
            $closeMinutes = $this->timeToMinutes(self::CLOSE_TIME);

            if ($endMinutes > $closeMinutes) {
                $slot['available'] = false;
                continue;
            }

            foreach ($bookings as $booking) {
                $bookingDuration = $booking->items->sum('duration_minutes') ?: 60;
                $bookingStart = $this->timeToMinutes($booking->booking_time);
                $bookingEnd = $bookingStart + $bookingDuration;

                if ($this->isOverlap($startMinutes, $endMinutes, $bookingStart, $bookingEnd)) {
                    $slot['available'] = false;
                    break;
                }
            }
        }

        return $slots;
    }

    public function checkAvailability(
        string $stylistId,
        string $date,
        string $time,
        int $durationMinutes,
        ?string $excludeBookingId = null
    ): bool {
        return $this->getUnavailabilityReason($stylistId, $date, $time, $durationMinutes, $excludeBookingId) === null;
    }

    public function getUnavailabilityReason(
        string $stylistId,
        string $date,
        string $time,
        int $durationMinutes,
        ?string $excludeBookingId = null
    ): ?string {
        $startMinutes = $this->timeToMinutes($time);
        $endMinutes = $startMinutes + $durationMinutes;
        $openMinutes = $this->timeToMinutes(self::OPEN_TIME);
        $closeMinutes = $this->timeToMinutes(self::CLOSE_TIME);

        if ($startMinutes < $openMinutes || $endMinutes > $closeMinutes) {
            return 'Jam di luar operasional 08:00-21:00';
        }

        $bookings = Booking::where('stylist_id', $stylistId)
            ->where('booking_date', $date)
            ->whereIn('status', ['upcoming', 'on_going'])
            ->with('items');

        if ($excludeBookingId) {
            $bookings->where('id', '!=', $excludeBookingId);
        }

        foreach ($bookings->get() as $booking) {
            $bookingDuration = $booking->items->sum('duration_minutes') ?: 60;
            $bookingStart = $this->timeToMinutes($booking->booking_time);
            $bookingEnd = $bookingStart + $bookingDuration;

            if ($this->isOverlap($startMinutes, $endMinutes, $bookingStart, $bookingEnd)) {
                return 'Slot sudah terisi oleh booking lain';
            }
        }

        return null;
    }

    private function generateDefaultSlots(): array
    {
        $slots = [];
        for ($hour = 8; $hour <= 20; $hour++) {
            $time = sprintf('%02d:00', $hour);
            $slots[] = [
                'time' => $time,
                'available' => true,
                'label' => $this->formatLabel($time),
            ];
        }
        return $slots;
    }

    private function formatLabel(string $time): string
    {
        $hour = (int) explode(':', $time)[0];
        if ($hour < 12) return $hour . '.00 AM';
        if ($hour === 12) return '12.00 PM';
        return ($hour - 12) . '.00 PM';
    }

    private function timeToMinutes(string $time): int
    {
        [$hours, $minutes] = explode(':', $time);
        return (int) $hours * 60 + (int) $minutes;
    }

    private function isOverlap(int $startA, int $endA, int $startB, int $endB): bool
    {
        return $startA < $endB && $endA > $startB;
    }
}
