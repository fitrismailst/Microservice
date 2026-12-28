<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ormawa\StoreOrmawaRequest;
use App\Http\Requests\Ormawa\UpdateOrmawaRequest;
use App\Http\Requests\Ormawa\UpdateOrmawaStatusRequest;
use App\Models\Ormawa;
use App\Services\OrmawaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminOrmawaController extends Controller
{
    public function __construct(private OrmawaService $ormawaService) {}

    public function index(Request $request): JsonResponse
    {
        $list = $this->ormawaService->getAll(
            $request->query('search'),
            $request->query('is_active')
        );

        return response()->json([
            'success' => true,
            'data'    => $list,
        ]);
    }

    public function store(StoreOrmawaRequest $request): JsonResponse
    {
        $ormawa = $this->ormawaService->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data Ormawa berhasil ditambahkan.',
            'data'    => $ormawa,
        ], 201);
    }

    public function update(UpdateOrmawaRequest $request, Ormawa $ormawa): JsonResponse
    {
        $updated = $this->ormawaService->update($ormawa, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data Ormawa berhasil diperbarui.',
            'data'    => $updated,
        ]);
    }

    public function updateStatus(UpdateOrmawaStatusRequest $request, Ormawa $ormawa): JsonResponse
    {
        $isActive = (bool) $request->validated('is_active');
        $updated = $this->ormawaService->updateStatus($ormawa, $isActive);
        $label = $isActive ? 'diaktifkan' : 'dinonaktifkan';

        return response()->json([
            'success' => true,
            'message' => "Ormawa berhasil {$label}.",
            'data'    => $updated,
        ]);
    }

    public function destroy(Ormawa $ormawa): JsonResponse
    {
        $updated = $this->ormawaService->deactivate($ormawa);

        return response()->json([
            'success' => true,
            'message' => 'Ormawa berhasil dinonaktifkan (data riwayat proposal & SK tetap aman).',
            'data'    => $updated,
        ]);
    }
}
