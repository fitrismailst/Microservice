<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SkVerification\SubmitSkRequest;
use App\Http\Requests\SkVerification\VerifySkRequest;
use App\Models\SkVerification;
use App\Services\SkVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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

    public function verify(VerifySkRequest $request, SkVerification $sk): JsonResponse
    {
        $updated = $this->skService->verify(
            $sk,
            $request->attributes->get('staff_role'),
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => "Status SK berhasil diubah menjadi {$request->validated('status')}.",
            'data'    => $updated,
        ]);
    }
}
