<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ormawa\StoreOrmawaRequest;
use App\Http\Requests\Ormawa\UpdateOrmawaRequest;
use App\Http\Resources\OrmawaResource;
use App\Models\Ormawa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class OrmawaController extends Controller
{
    /**
     * Display a listing of the resource with pagination and search filter by nama_ormawa.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Ormawa::class);

        $query = Ormawa::query();

        // Fitur pencarian/filter berdasarkan nama_ormawa
        if ($request->filled('nama_ormawa')) {
            $query->where('nama_ormawa', 'like', '%'.trim((string) $request->input('nama_ormawa')).'%');
        }

        // Filter opsional berdasarkan status ('aktif' / 'nonaktif')
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter opsional berdasarkan jenis (misal: 'BEM', 'HIMA', 'UKM')
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->input('jenis'));
        }

        $perPage = max(1, min((int) $request->input('per_page', 10), 100));
        $ormawas = $query->latest('id')->paginate($perPage);

        return OrmawaResource::collection($ormawas)->additional([
            'success' => true,
            'message' => 'Daftar data ormawa berhasil diambil.',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrmawaRequest $request): JsonResponse
    {
        $ormawa = Ormawa::create($request->validated());

        return (new OrmawaResource($ormawa))->additional([
            'success' => true,
            'message' => 'Data ormawa berhasil ditambahkan.',
        ])->response()->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Ormawa $ormawa): JsonResponse
    {
        Gate::authorize('view', $ormawa);

        return (new OrmawaResource($ormawa->loadMissing('users')))->additional([
            'success' => true,
            'message' => 'Detail data ormawa berhasil diambil.',
        ])->response();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrmawaRequest $request, Ormawa $ormawa): JsonResponse
    {
        $ormawa->update($request->validated());

        return (new OrmawaResource($ormawa))->additional([
            'success' => true,
            'message' => 'Data ormawa berhasil diperbarui.',
        ])->response();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ormawa $ormawa): JsonResponse
    {
        Gate::authorize('delete', $ormawa);

        $ormawa->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data ormawa berhasil dihapus.',
        ], Response::HTTP_OK);
    }
}
