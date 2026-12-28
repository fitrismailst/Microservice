<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SkVerification\SubmitSkRequest;
use App\Http\Requests\SkVerification\VerifySkRequest;
use App\Models\SkVerification;
use App\Services\SkVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SkVerificationController extends Controller
{
    public function __construct(private SkVerificationService $skService) {}

    public function ormawas(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->skService->getOrmawas(),
        ]);
    }

    public function submit(SubmitSkRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($user->user_type !== 'mahasiswa') {
            return response()->json(['message' => 'Hanya mahasiswa yang dapat mengajukan SK.'], 403);
        }

        $existing = SkVerification::where('nim', $user->identifier)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah memiliki pengajuan SK yang sedang diproses atau sudah disetujui.',
            ], 422);
        }

        $sk = $this->skService->submit(
            $user->identifier,
            $request->validated(),
            $request->file('file_sk')
        );

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan SK berhasil dikirim, menunggu verifikasi Admin.',
            'data'    => $sk,
        ], 201);
    }

    public function myStatus(Request $request): JsonResponse
    {
        $list = $this->skService->getByNim($request->user()->identifier);

        return response()->json([
            'success' => true,
            'data'    => $list,
        ]);
    }

    public function indexAdmin(Request $request): JsonResponse
    {
        $list = $this->skService->getAll($request->query('status'));

        return response()->json([
            'success' => true,
            'data'    => $list,
        ]);
    }

    public function showAdmin(SkVerification $sk): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => $this->skService->getDetail($sk),
        ]);
    }

    /**
     * Admin: Preview / unduh dokumen SK Pengurus (PDF) lewat endpoint terautentikasi.
     * Tambahkan ?download=1 untuk memaksa unduhan.
     */
    public function file(Request $request, SkVerification $sk): StreamedResponse|JsonResponse
    {
        $path = $sk->file_sk_path;

        if (! $path || ! Storage::disk('public')->exists($path)) {
            return response()->json([
                'success' => false,
                'message' => 'Berkas SK (PDF) tidak ditemukan di server. File fisik mungkin belum tersalin atau telah terhapus; '
                    .'minta mahasiswa mengunggah ulang SK (tolak pengajuan ini dengan catatan).',
            ], 404);
        }

        $filename = basename($path);

        if (filter_var($request->query('download', false), FILTER_VALIDATE_BOOLEAN)) {
            return Storage::disk('public')->download($path, $filename);
        }

        return Storage::disk('public')->response($path, $filename, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ]);
    }

    public function verify(VerifySkRequest $request, SkVerification $sk): JsonResponse
    {
        $staffRole = $request->attributes->get('staff_role');

        if (! $staffRole) {
            return response()->json([
                'success' => false,
                'message' => 'Data role Admin tidak ditemukan pada request.',
            ], 403);
        }

        $updated = $this->skService->verify(
            $sk,
            $staffRole,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => "Status SK berhasil diubah menjadi {$request->validated('status')}.",
            'data'    => $updated,
        ]);
    }
}
