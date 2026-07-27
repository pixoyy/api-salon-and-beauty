<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookingListResource;
use App\Http\Resources\DiscountResource;
use App\Http\Resources\ServiceResource;
use App\Http\Resources\StylistResource;
use App\Models\Booking;
use App\Models\Discount;
use App\Models\Service;
use App\Models\Stylist;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Dashboard
 *
 * Halaman utama aplikasi.
 */
class DashboardController extends Controller
{
    use ApiResponse;

    /**
     * Dashboard
     *
     * Mengembalikan data untuk halaman utama: salam, promo, booking selanjutnya, layanan populer, rekomendasi stylist.
     *
     * @authenticated
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $now = now();

        $greeting = "Halo, {$user->name}!";

        $promos = Discount::active()->get();

        $nextBooking = Booking::with(['stylist:id,name', 'items:booking_id,service_name'])
            ->where('customer_id', $user->id)
            ->where('status', 'upcoming')
            ->where(function ($q) use ($now) {
                $q->where('booking_date', '>', $now->toDateString())
                  ->orWhere(function ($q) use ($now) {
                      $q->where('booking_date', '=', $now->toDateString())
                        ->where('booking_time', '>=', $now->format('H:i'));
                  });
            })
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->first();

        $quickActions = [
            ['id' => 'stylist', 'label' => 'Stylist', 'icon' => 'person', 'color' => '#D8B2C7'],
            ['id' => 'service', 'label' => 'Layanan', 'icon' => 'content_cut', 'color' => '#F3D7C8'],
            ['id' => 'booking', 'label' => 'Booking', 'icon' => 'calendar_month', 'color' => '#9B4D6B'],
            ['id' => 'history', 'label' => 'Riwayat', 'icon' => 'history', 'color' => '#806B75'],
        ];

        $popularServices = Service::where('is_popular', true)->take(4)->get();

        $recommendedStylists = Stylist::orderBy('rating', 'desc')->take(3)->get();

        return $this->success([
            'greeting' => $greeting,
            'promos' => DiscountResource::collection($promos),
            'next_booking' => $nextBooking ? new BookingListResource($nextBooking) : null,
            'quick_actions' => $quickActions,
            'popular_services' => ServiceResource::collection($popularServices),
            'recommended_stylists' => StylistResource::collection($recommendedStylists),
        ], 'Dashboard');
    }
}
