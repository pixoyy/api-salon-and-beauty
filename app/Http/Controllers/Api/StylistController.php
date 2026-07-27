<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StylistDetailResource;
use App\Http\Resources\StylistResource;
use App\Models\Stylist;
use App\Traits\ApiResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Stylists
 *
 * Lihat dan cari stylist.
 */
class StylistController extends Controller
{
    use ApiResponse;

    /**
     * Daftar Stylist
     *
     * Mengambil daftar semua stylist. Bisa filter berdasarkan spesialisasi.
     *
     * @queryParam specialization Filter berdasarkan spesialisasi. Example: Hair
     *
     * @authenticated
     */
    public function index(Request $request): JsonResponse
    {
        $query = Stylist::query();

        if ($request->specialization) {
            $query->where('specialization', $request->specialization);
        }

        return $this->success(
            StylistResource::collection($query->orderBy('rating', 'desc')->get()),
            'Daftar stylist'
        );
    }

    /**
     * Detail Stylist
     *
     * @urlParam id required ID stylist. Example: stylist-abc123
     *
     * @authenticated
     */
    public function show(string $id): JsonResponse
    {
        try {
            $stylist = Stylist::with('reviews.customer:id,name')->findOrFail($id);

            return $this->success(new StylistDetailResource($stylist), 'Detail stylist');
        } catch (ModelNotFoundException $e) {
            return $this->notFound('Stylist tidak ditemukan');
        }
    }

    /**
     * Cari Stylist
     *
     * @queryParam q Kata kunci pencarian. Example: hair stylist
     * @queryParam min_rating Rating minimal. Example: 4
     *
     * @authenticated
     */
    public function search(Request $request): JsonResponse
    {
        $q = $request->query('q');
        $minRating = $request->query('min_rating');

        $query = Stylist::query();

        if ($q) {
            $query->where(function ($qb) use ($q) {
                $qb->where('name', 'LIKE', "%{$q}%")
                  ->orWhere('specialization', 'LIKE', "%{$q}%")
                  ->orWhere('skills', 'LIKE', "%{$q}%");
            });
        }

        if ($minRating) {
            $query->where('rating', '>=', (float) $minRating);
        }

        return $this->success(
            StylistResource::collection($query->orderBy('rating', 'desc')->get()),
            'Hasil pencarian'
        );
    }
}
