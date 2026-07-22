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

class StylistController extends Controller
{
    use ApiResponse;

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

    public function show(string $id): JsonResponse
    {
        try {
            $stylist = Stylist::with('reviews.customer:id,name')->findOrFail($id);

            return $this->success(new StylistDetailResource($stylist), 'Detail stylist');
        } catch (ModelNotFoundException $e) {
            return $this->notFound('Stylist tidak ditemukan');
        }
    }

    public function search(Request $request): JsonResponse
    {
        $q = $request->query('q');

        $stylists = Stylist::where('name', 'LIKE', "%{$q}%")
            ->orWhere('specialization', 'LIKE', "%{$q}%")
            ->orWhere('skills', 'LIKE', "%{$q}%")
            ->orderBy('rating', 'desc')
            ->get();

        return $this->success(
            StylistResource::collection($stylists),
            'Hasil pencarian'
        );
    }
}
