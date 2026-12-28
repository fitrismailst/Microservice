<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminAccount\StoreAdminAccountRequest;
use App\Http\Requests\AdminAccount\UpdateAdminAccountRequest;
use App\Models\User;
use App\Services\AdminAccountService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminAccountController extends Controller
{
    public function __construct(private AdminAccountService $adminService) {}

    public function index(Request $request): JsonResponse
    {
        $list = $this->adminService->getAll(
            $request->query('search'),
            $request->query('is_active')
        );

        return response()->json([
            'success' => true,
            'data'    => $list,
        ]);
    }

    public function store(StoreAdminAccountRequest $request): JsonResponse
    {
        $admin = $this->adminService->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Akun Admin lokal berhasil dibuat.',
            'data'    => $admin,
        ], 201);
    }

    public function update(UpdateAdminAccountRequest $request, User $admin): JsonResponse
    {
        if ($admin->user_type !== 'staff' || $admin->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Akun Admin tidak ditemukan.',
            ], 404);
        }

        $data = $request->validated();

        if (array_key_exists('is_active', $data) && ! $data['is_active']) {
            if ($admin->id === $request->user()->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak dapat menonaktifkan akun Admin yang sedang digunakan.',
                ], 422);
            }

            if ($this->adminService->isActive($admin) && $this->adminService->countActiveAdmins() <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Minimal harus ada satu akun Admin yang aktif.',
                ], 422);
            }
        }

        $updated = $this->adminService->update($admin, $data);

        return response()->json([
            'success' => true,
            'message' => 'Akun Admin lokal berhasil diperbarui.',
            'data'    => $updated,
        ]);
    }

    public function destroy(Request $request, User $admin): JsonResponse
    {
        if ($admin->user_type !== 'staff' || $admin->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Akun Admin tidak ditemukan.',
            ], 404);
        }

        if ($admin->id === $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat menghapus akun Admin yang sedang digunakan.',
            ], 422);
        }

        if ($this->adminService->isActive($admin) && $this->adminService->countActiveAdmins() <= 1) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghapus satu-satunya akun Admin yang aktif.',
            ], 422);
        }

        $this->adminService->delete($admin);

        return response()->json([
            'success' => true,
            'message' => 'Akun Admin lokal berhasil dihapus.',
        ]);
    }
}
