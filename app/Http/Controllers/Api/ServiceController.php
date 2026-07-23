<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use App\Traits\ApiResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Services
 *
 * Lihat dan cari layanan.
 */
class ServiceController extends Controller
{
    use ApiResponse;

    /**
     * Daftar Layanan
     *
     * @queryParam category Filter berdasarkan kategori. Example: Hair
     *
     * @authenticated
     */
    public function index(Request $request): JsonResponse
    {
        $query = Service::query();

        if ($request->category) {
            $query->where('category', $request->category);
        }

        return $this->success(
            ServiceResource::collection($query->get()),
            'Daftar layanan'
        );
    }

    /**
     * Detail Layanan
     *
     * @urlParam id required ID layanan. Example: svc-abc123
     *
     * @authenticated
     */
    public function show(string $id): JsonResponse
    {
        try {
            return $this->success(
                new ServiceResource(Service::findOrFail($id)),
                'Detail layanan'
            );
        } catch (ModelNotFoundException $e) {
            return $this->notFound('Layanan tidak ditemukan');
        }
    }

    /**
     * Cari Layanan
     *
     * @queryParam q Kata kunci pencarian. Example: potong rambut
     * @queryParam min_price Harga minimal. Example: 50000
     * @queryParam max_price Harga maksimal. Example: 200000
     *
     * @authenticated
     */
    public function search(Request $request): JsonResponse
    {
        $q = $request->query('q');
        $minPrice = $request->query('min_price');
        $maxPrice = $request->query('max_price');

        $query = Service::query();

        if ($q) {
            $query->where(function ($qb) use ($q) {
                $qb->where('name', 'LIKE', "%{$q}%")
                  ->orWhere('category', 'LIKE', "%{$q}%")
                  ->orWhere('description', 'LIKE', "%{$q}%");
            });
        }

        if ($minPrice) $query->where('price', '>=', (float) $minPrice);
        if ($maxPrice) $query->where('price', '<=', (float) $maxPrice);

        return $this->success(
            ServiceResource::collection($query->get()),
            'Hasil pencarian'
        );
    }
}
