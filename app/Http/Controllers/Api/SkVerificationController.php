<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ormawa;
use App\Models\SkVerification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SkVerificationController extends Controller
{
    /**
     * Daftar Ormawa (untuk dropdown saat mahasiswa mengajukan SK)
     */
    public function listOrmawa(): JsonResponse
    {
        $ormawas = Ormawa::select('id', 'nama_ormawa', 'singkatan', 'id_fakultas')->get();

        return response()->json([
            'success' => true,
            'data'    => $ormawas,
        ]);
    }

    /**
     * Mahasiswa: Upload SK Kepengurusan untuk aktivasi hak akses pengurus
     */
    public function submit(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->user_type !== 'mahasiswa') {
            return response()->json(['message' => 'Hanya mahasiswa yang dapat mengajukan SK.'], 403);
        }

        // Cek apakah sudah punya pengajuan pending atau approved
        $existing = SkVerification::where('nim', $user->identifier)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah memiliki pengajuan SK yang sedang diproses atau sudah disetujui.',
            ], 422);
        }

        $validated = $request->validate([
            'ormawa_id' => 'required|exists:ormawas,id',
            'periode'   => 'required|string|max:20',
            'file_sk'   => 'required|file|mimes:pdf|max:2048', // Wajib PDF, maks 2MB
        ]);

        $path = $request->file('file_sk')->store('sk_pengurus', 'public');

        $sk = SkVerification::create([
            'nim'          => $user->identifier,
            'ormawa_id'    => $validated['ormawa_id'],
            'periode'      => $validated['periode'],
            'file_sk_path' => $path,
            'status'       => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dokumen SK berhasil diunggah, menunggu verifikasi Admin.',
            'data'    => $sk->load('ormawa'),
        ], 201);
    }

    /**
     * Mahasiswa: Cek riwayat/status pengajuan SK miliknya
     */
    public function myStatus(Request $request): JsonResponse
    {
        $sks = SkVerification::with('ormawa')
            ->where('nim', $request->user()->identifier)
            ->latest()
            ->get()
            ->map(function ($sk) {
                $sk->file_sk_url = Storage::url($sk->file_sk_path);
                return $sk;
            });

        return response()->json([
            'success' => true,
            'data'    => $sks,
        ]);
    }

    /**
     * Admin: Lihat semua pengajuan SK (bisa filter ?status=pending)
     */
    public function indexAdmin(Request $request): JsonResponse
    {
        $query = SkVerification::with(['ormawa', 'verifier'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $data = $query->get()->map(function ($sk) {
            $sk->file_sk_url = Storage::url($sk->file_sk_path);
            return $sk;
        });

        return response()->json([
            'success' => true,
            'data'    => $data,
        ]);
    }

    /**
     * Admin: Verifikasi SK (Approve / Reject)
     */
    public function verify(Request $request, SkVerification $skVerification): JsonResponse
    {
        $validated = $request->validate([
            'status'        => 'required|in:approved,rejected,revoked',
            'catatan_admin' => 'nullable|string',
        ]);

        $staffRole = $request->attributes->get('staff_role');

        $skVerification->update([
            'status'        => $validated['status'],
            'catatan_admin' => $validated['catatan_admin'] ?? null,
            'verified_by'   => $staffRole->id,
            'verified_at'   => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Status SK berhasil diubah menjadi {$validated['status']}.",
            'data'    => $skVerification->load(['ormawa', 'verifier']),
        ]);
    }
}
