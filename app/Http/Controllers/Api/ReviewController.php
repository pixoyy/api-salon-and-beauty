<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReviewResource;
use App\Models\Review;
use App\Models\Stylist;
use App\Traits\ApiResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Reviews
 *
 * Lihat dan kirim review untuk stylist.
 */
class ReviewController extends Controller
{
    use ApiResponse;

    /**
     * Daftar Review
     *
     * @urlParam stylist required ID stylist. Example: stylist-abc123
     *
     * @authenticated
     */
    public function index(string $stylistId): JsonResponse
    {
        try {
            Stylist::findOrFail($stylistId);
        } catch (ModelNotFoundException $e) {
            return $this->notFound('Stylist tidak ditemukan');
        }

        $reviews = Review::with('customer:id,name')
            ->where('stylist_id', $stylistId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->success(
            ReviewResource::collection($reviews),
            'Daftar review'
        );
    }

    /**
     * Kirim Review
     *
     * @bodyParam stylist_id string required ID stylist. Example: stylist-abc123
     * @bodyParam rating integer required Rating 1-5. Example: 5
     * @bodyParam comment string Komentar. Example: Pelayanan sangat memuaskan
     * @bodyParam booking_id string ID booking terkait. Example: bk-abc12345
     *
     * @authenticated
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'stylist_id' => 'required|string|exists:stylists,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
            'booking_id' => 'nullable|string|exists:bookings,id',
        ]);

        $review = Review::create([
            'stylist_id' => $validated['stylist_id'],
            'customer_id' => $request->user()->id,
            'booking_id' => $validated['booking_id'] ?? null,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        $stylist = Stylist::find($validated['stylist_id']);
        $stylist->update([
            'rating' => Review::where('stylist_id', $stylist->id)->avg('rating'),
            'review_count' => Review::where('stylist_id', $stylist->id)->count(),
        ]);

        return $this->created(
            new ReviewResource($review->load('customer:id,name')),
            'Review berhasil ditambahkan'
        );
    }
}
