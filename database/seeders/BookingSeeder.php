<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingItem;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $bookings = [
            [
                'id' => 'bk-001',
                'customer_id' => 1,
                'stylist_id' => 'sty-001',
                'booking_date' => '2026-05-25',
                'booking_time' => '10:00',
                'notes' => 'Ingin style natural untuk acara kantor.',
                'subtotal' => 270000,
                'discount_amount' => 20000,
                'total_price' => 250000,
                'status' => 'upcoming',
                'items' => [
                    ['service_id' => 'svc-001', 'service_name' => 'Haircut Basic', 'service_price' => 95000, 'duration_minutes' => 45],
                    ['service_id' => 'svc-005', 'service_name' => 'Hair Spa Relax', 'service_price' => 175000, 'duration_minutes' => 75],
                ],
            ],
            [
                'id' => 'bk-002',
                'customer_id' => 1,
                'stylist_id' => 'sty-003',
                'booking_date' => '2026-05-29',
                'booking_time' => '13:30',
                'notes' => null,
                'subtotal' => 390000,
                'discount_amount' => 0,
                'total_price' => 390000,
                'status' => 'onGoing',
                'items' => [
                    ['service_id' => 'svc-006', 'service_name' => 'Keratin Treatment', 'service_price' => 390000, 'duration_minutes' => 120],
                ],
            ],
            [
                'id' => 'bk-003',
                'customer_id' => 1,
                'stylist_id' => 'sty-002',
                'booking_date' => '2026-05-02',
                'booking_time' => '15:00',
                'notes' => null,
                'subtotal' => 135000,
                'discount_amount' => 0,
                'total_price' => 135000,
                'status' => 'completed',
                'items' => [
                    ['service_id' => 'svc-002', 'service_name' => 'Haircut + Blow', 'service_price' => 135000, 'duration_minutes' => 60],
                ],
            ],
            [
                'id' => 'bk-004',
                'customer_id' => 1,
                'stylist_id' => 'sty-004',
                'booking_date' => '2026-04-14',
                'booking_time' => '09:30',
                'notes' => null,
                'subtotal' => 650000,
                'discount_amount' => 50000,
                'total_price' => 600000,
                'status' => 'completed',
                'items' => [
                    ['service_id' => 'svc-004', 'service_name' => 'Balayage Package', 'service_price' => 650000, 'duration_minutes' => 210],
                ],
            ],
            [
                'id' => 'bk-005',
                'customer_id' => 1,
                'stylist_id' => 'sty-005',
                'booking_date' => '2026-03-20',
                'booking_time' => '16:00',
                'notes' => 'Reschedule karena bentrok agenda.',
                'subtotal' => 95000,
                'discount_amount' => 0,
                'total_price' => 95000,
                'status' => 'cancelled',
                'cancelled_at' => '2026-03-18 10:00:00',
                'cancellation_reason' => 'Reschedule karena bentrok agenda.',
                'items' => [
                    ['service_id' => 'svc-001', 'service_name' => 'Haircut Basic', 'service_price' => 95000, 'duration_minutes' => 45],
                ],
            ],
        ];

        foreach ($bookings as $data) {
            $items = $data['items'];
            unset($data['items']);

            $booking = Booking::create($data);

            foreach ($items as $item) {
                $item['booking_id'] = $booking->id;
                BookingItem::create($item);
            }
        }
    }
}
