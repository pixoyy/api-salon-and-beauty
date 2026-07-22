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

        $services = Service::where('name', 'LIKE', "%{$q}%")
            ->orWhere('category', 'LIKE', "%{$q}%")
            ->orWhere('description', 'LIKE', "%{$q}%")
            ->get();

        return $this->success(
            ServiceResource::collection($services),
            'Hasil pencarian'
        );
    }
}
