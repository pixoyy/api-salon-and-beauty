<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use App\Traits\ApiResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    use ApiResponse;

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
