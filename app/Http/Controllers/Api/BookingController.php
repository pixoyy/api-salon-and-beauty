<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Booking\CreateBookingRequest;
use App\Http\Requests\Api\Booking\UpdateBookingRequest;
use App\Http\Resources\BookingDetailResource;
use App\Http\Resources\BookingListResource;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Service;
use App\Services\Booking\BookingAvailabilityService;
use App\Services\Booking\BookingValidationService;
use App\Traits\ApiResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * @group Bookings
 *
 * Manajemen booking (CRUD) dan pengecekan ketersediaan.
 */
class BookingController extends Controller
{
    use ApiResponse;

    /**
     * Daftar Booking
     *
     * @queryParam status Filter berdasarkan status. Example: upcoming
     * @queryParam date_from Filter tanggal awal (Y-m-d). Example: 2025-01-01
     * @queryParam date_to Filter tanggal akhir (Y-m-d). Example: 2025-12-31
     *
     * @authenticated
     */
    public function index(Request $request): JsonResponse
    {
        $query = Booking::with(['stylist:id,name', 'items:booking_id,service_id,service_name'])
            ->where('customer_id', $request->user()->id);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        if ($dateFrom) $query->where('booking_date', '>=', $dateFrom);
        if ($dateTo) $query->where('booking_date', '<=', $dateTo);

        return $this->success(
            BookingListResource::collection(
                $query->orderBy('created_at', 'desc')->get()
            ),
            'Daftar booking'
        );
    }

    /**
     * Detail Booking
     *
     * @urlParam id required ID booking. Example: bk-abc12345
     *
     * @authenticated
     */
    public function show(string $id, Request $request): JsonResponse
    {
        try {
            $booking = Booking::with(['stylist', 'items', 'customer:id,name,phone'])
                ->where('customer_id', $request->user()->id)
                ->findOrFail($id);

            return $this->success(
                new BookingDetailResource($booking),
                'Detail booking'
            );
        } catch (ModelNotFoundException $e) {
            return $this->notFound('Booking tidak ditemukan');
        }
    }

    /**
     * Buat Booking
     *
     * @authenticated
     */
    public function store(CreateBookingRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $validation = app(BookingValidationService::class)->validateCreate($validated);

        $id = 'bk-' . strtolower(Str::random(8));

        $booking = DB::transaction(function () use ($id, $request, $validated, $validation) {
            $pricing = $validation['pricing'];

            $booking = Booking::create([
                'id' => $id,
                'customer_id' => $request->user()->id,
                'stylist_id' => $validated['stylist_id'],
                'booking_date' => $validated['booking_date'],
                'booking_time' => $validated['booking_time'],
                'notes' => $validated['notes'] ?? null,
                'subtotal' => $pricing['subtotal'],
                'discount_amount' => $pricing['discount_amount'],
                'total_price' => $pricing['total_price'],
                'discount_code' => $pricing['applied_discount_code'],
                'status' => 'upcoming',
            ]);

            foreach ($validation['services'] as $service) {
                BookingItem::create([
                    'booking_id' => $id,
                    'service_id' => $service->id,
                    'service_name' => $service->name,
                    'service_price' => $service->price,
                    'duration_minutes' => $service->duration_minutes,
                ]);
            }

            return $booking;
        });

        $booking->load(['stylist', 'items', 'customer:id,name,phone']);

        return $this->created(
            new BookingDetailResource($booking),
            'Booking berhasil dibuat'
        );
    }

    /**
     * Update Booking
     *
     * @urlParam id required ID booking. Example: bk-abc12345
     *
     * @authenticated
     */
    public function update(string $id, UpdateBookingRequest $request): JsonResponse
    {
        try {
            $booking = Booking::where('customer_id', $request->user()->id)
                ->where('status', 'upcoming')
                ->findOrFail($id);

            if ($request->has('booking_date') || $request->has('booking_time')) {
                $date = $request->booking_date ?? $booking->booking_date;
                $time = $request->booking_time ?? $booking->booking_time;
                $duration = $booking->items->sum('duration_minutes') ?: 60;

                $available = app(BookingAvailabilityService::class)->checkAvailability(
                    $booking->stylist_id, $date, $time, $duration, $booking->id
                );

                if (!$available) {
                    return $this->error('Slot tidak tersedia pada tanggal/jam yang dipilih', null, 422);
                }
            }

            $booking->update($request->validated());

            return $this->success(
                new BookingDetailResource($booking->fresh()->load(['stylist', 'items'])),
                'Booking berhasil diperbarui'
            );
        } catch (ModelNotFoundException $e) {
            return $this->notFound('Booking tidak ditemukan');
        }
    }

    /**
     * Batalkan Booking
     *
     * @urlParam id required ID booking. Example: bk-abc12345
     *
     * @bodyParam reason string Alasan pembatalan. Example: Ada keperluan mendadak
     *
     * @authenticated
     */
    public function cancel(string $id, Request $request): JsonResponse
    {
        try {
            $booking = Booking::where('customer_id', $request->user()->id)
                ->where('status', 'upcoming')
                ->findOrFail($id);

            $booking->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => $request->reason,
            ]);

            return $this->success(
                new BookingDetailResource($booking->fresh()->load(['stylist', 'items'])),
                'Booking berhasil dibatalkan'
            );
        } catch (ModelNotFoundException $e) {
            return $this->notFound('Booking tidak ditemukan atau sudah tidak bisa dibatalkan');
        }
    }

    /**
     * Cek Slot Tersedia
     *
     * Mengembalikan daftar jam yang tersedia untuk stylist dan tanggal tertentu.
     *
     * @bodyParam stylist_id string required ID stylist. Example: stylist-abc123
     * @bodyParam date string required Tanggal (Y-m-d). Example: 2025-08-15
     * @bodyParam service_ids array ID layanan untuk menghitung durasi. Example: ["svc-abc123"]
     *
     * @authenticated
     */
    public function availableSlots(Request $request): JsonResponse
    {
        $request->validate([
            'stylist_id' => 'required|string|exists:stylists,id',
            'date' => 'required|date_format:Y-m-d',
            'service_ids' => 'sometimes|array',
            'service_ids.*' => 'exists:services,id',
        ]);

        $duration = 60;
        if ($request->service_ids) {
            $duration = Service::whereIn('id', $request->service_ids)->sum('duration_minutes');
        }

        $slots = app(BookingAvailabilityService::class)->getAvailableSlots(
            $request->stylist_id,
            $request->date,
            $duration
        );

        return $this->success([
            'slots' => $slots,
            'duration_minutes' => $duration,
        ], 'Slot tersedia');
    }

    /**
     * Cek Ketersediaan Slot
     *
     * Mengecek apakah slot tertentu tersedia.
     *
     * @bodyParam stylist_id string required ID stylist. Example: stylist-abc123
     * @bodyParam date string required Tanggal (Y-m-d). Example: 2025-08-15
     * @bodyParam time string required Jam (H:i). Example: 14:00
     * @bodyParam service_ids string[] required ID layanan. Example: ["svc-abc123"]
     *
     * @authenticated
     */
    public function checkAvailability(Request $request): JsonResponse
    {
        $request->validate([
            'stylist_id' => 'required|string|exists:stylists,id',
            'date' => 'required|date_format:Y-m-d',
            'time' => 'required|date_format:H:i',
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'exists:services,id',
        ]);

        $duration = Service::whereIn('id', $request->service_ids)->sum('duration_minutes');

        $reason = app(BookingAvailabilityService::class)->getUnavailabilityReason(
            $request->stylist_id,
            $request->date,
            $request->time,
            $duration
        );

        return $this->success([
            'available' => $reason === null,
            'reason' => $reason,
        ], $reason === null ? 'Slot tersedia' : 'Slot tidak tersedia');
    }
}
