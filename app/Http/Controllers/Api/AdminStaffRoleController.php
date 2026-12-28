<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StaffRole\StoreStaffRoleRequest;
use App\Http\Requests\StaffRole\UpdateStaffRoleRequest;
use App\Models\StaffRole;
use App\Services\StaffRoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminStaffRoleController extends Controller
{
    public function __construct(private StaffRoleService $staffRoleService) {}

    public function index(Request $request): JsonResponse
    {
        $list = $this->staffRoleService->getAll(
            $request->query('role'),
            $request->query('is_active'),
            $request->query('search')
        );

        return response()->json([
            'success' => true,
            'data'    => $list,
        ]);
    }

    public function store(StoreStaffRoleRequest $request): JsonResponse
    {
        $staffRole = $this->staffRoleService->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data role staf berhasil ditambahkan.',
            'data'    => $staffRole,
        ], 201);
    }

    public function update(UpdateStaffRoleRequest $request, StaffRole $staffRole): JsonResponse
    {
        if (! in_array($staffRole->role, ['pembina', 'dekan'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Admin lokal dikelola melalui endpoint /api/admin/admins.',
            ], 422);
        }

        $updated = $this->staffRoleService->update($staffRole, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data role staf berhasil diperbarui.',
            'data'    => $updated,
        ]);
    }
}
