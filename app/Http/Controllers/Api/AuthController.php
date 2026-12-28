<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SkVerification;
use App\Models\StaffRole;
use App\Models\User;
use App\Services\SsoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Login Mahasiswa: Cek NIM ke SSO UNUJA
     */
    public function loginMahasiswa(Request $request, SsoService $sso): JsonResponse
    {
        $request->validate([
            'nim' => 'required|string',
        ]);

        $nim = trim($request->input('nim'));

        // Cegah ID staf (Admin/Pembina/Dekan) login melalui endpoint mahasiswa
        if (StaffRole::where('id_penduduk', $nim)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'ID ini terdaftar sebagai Staf (Admin/Pembina/Dekan). Silakan login melalui tab Staf.',
            ], 403);
        }

        $ssoResponse = $sso->getMahasiswa($nim);
        $list = $ssoResponse['data']['data'] ?? [];

        // Cari kecocokan NIM persis
        $mahasiswa = collect($list)->firstWhere('nim', $nim);

        if (! $mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'NIM tidak terdaftar di data SSO Fakultas Teknik.',
            ], 401);
        }

        // Simpan/update user lokal untuk generate token Sanctum
        $user = User::updateOrCreate(
            ['identifier' => $nim],
            [
                'user_type' => 'mahasiswa',
                'name'      => $mahasiswa['nama'],
                'email'     => $nim . '@sipengko.local',
            ]
        );

        $token = $user->createToken('sipengko-mahasiswa')->plainTextToken;

        // Cek status pengurus secara dinamis
        $activeSk = SkVerification::with('ormawa')
            ->where('nim', $nim)
            ->where('status', 'approved')
            ->first();

        return response()->json([
            'success' => true,
            'message' => 'Login mahasiswa berhasil.',
            'data'    => [
                'token'       => $token,
                'token_type'  => 'Bearer',
                'user'        => [
                    'nim'         => $mahasiswa['nim'],
                    'nama'        => $mahasiswa['nama'],
                    'prodi'       => $mahasiswa['prodi'] ?? null,
                    'fakultas'    => $mahasiswa['fakultas'] ?? null,
                    'is_pengurus' => (bool) $activeSk,
                    'ormawa'      => $activeSk?->ormawa,
                ],
            ],
        ]);
    }

    /**
     * Login Admin lokal (tanpa SSO): menggunakan username/email & password
     */
    public function loginAdmin(Request $request): JsonResponse
    {
        $request->validate([
            'login'    => 'required_without_all:username,email|string',
            'username' => 'required_without_all:login,email|string',
            'email'    => 'required_without_all:login,username|string',
            'password' => 'required|string',
        ]);

        $credential = $request->input('login')
            ?? $request->input('username')
            ?? $request->input('email');

        $user = User::where('user_type', 'staff')
            ->where('role', 'admin')
            ->where(function ($query) use ($credential) {
                $query->where('identifier', $credential)
                    ->orWhere('email', $credential);
            })
            ->first();

        if (! $user || ! $user->password || ! Hash::check($request->input('password'), $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Username/email atau password salah.',
            ], 401);
        }

        $activeRole = StaffRole::where('id_penduduk', $user->identifier)
            ->where('role', 'admin')
            ->where('is_active', true)
            ->first();

        if (! $activeRole) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Admin sedang nonaktif.',
            ], 403);
        }

        $token = $user->createToken('sipengko-admin')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login admin berhasil.',
            'data'    => [
                'token'      => $token,
                'token_type' => 'Bearer',
                'user'       => [
                    'id'       => $user->id,
                    'username' => $user->identifier,
                    'nama'     => $user->name,
                    'email'    => $user->email,
                    'roles'    => ['admin'],
                ],
            ],
        ]);
    }

    /**
     * Login Staf (Pembina, Dekan, atau Admin legacy non-lokal): Cek id_penduduk di staff_roles
     */
    public function loginStaff(Request $request): JsonResponse
    {
        $request->validate([
            'id_penduduk' => 'required|string',
        ]);

        $idPenduduk = $request->input('id_penduduk');

        $localAdmin = User::where('identifier', $idPenduduk)
            ->where('user_type', 'staff')
            ->where('role', 'admin')
            ->whereNotNull('password')
            ->first();

        if ($localAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'Akun Admin lokal wajib login menggunakan username/email dan password di endpoint login admin.',
            ], 401);
        }

        $roles = StaffRole::where('id_penduduk', $idPenduduk)
            ->where('is_active', true)
            ->get();

        if ($roles->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'ID Penduduk tidak terdaftar sebagai Admin, Pembina, atau Dekan.',
            ], 401);
        }

        $firstRole = $roles->first();

        $user = User::updateOrCreate(
            ['identifier' => $idPenduduk],
            [
                'user_type' => 'staff',
                'name'      => $firstRole->nama_cache ?? $idPenduduk,
                'email'     => $idPenduduk . '@sipengko.local',
            ]
        );

        $token = $user->createToken('sipengko-staff')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login staf berhasil.',
            'data'    => [
                'token'      => $token,
                'token_type' => 'Bearer',
                'user'       => [
                    'id_penduduk' => $idPenduduk,
                    'nama'        => $user->name,
                    'roles'       => $roles->pluck('role')->values(),
                ],
            ],
        ]);
    }

    /**
     * Cek profil & hak akses real-time (tanpa perlu relogin saat SK di-ACC)
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->user_type === 'mahasiswa') {
            $activeSk = SkVerification::with('ormawa')
                ->where('nim', $user->identifier)
                ->where('status', 'approved')
                ->first();

            return response()->json([
                'success' => true,
                'data'    => [
                    'user_type'   => 'mahasiswa',
                    'nim'         => $user->identifier,
                    'nama'        => $user->name,
                    'is_pengurus' => (bool) $activeSk,
                    'ormawa'      => $activeSk?->ormawa,
                ],
            ]);
        }

        $roles = StaffRole::where('id_penduduk', $user->identifier)
            ->where('is_active', true)
            ->pluck('role');

        return response()->json([
            'success' => true,
            'data'    => [
                'user_type'   => 'staff',
                'id_penduduk' => $user->identifier,
                'nama'        => $user->name,
                'roles'       => $roles,
            ],
        ]);
    }

    /**
     * Logout (Hapus token aktif)
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }
}
