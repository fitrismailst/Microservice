<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Proposal\ResubmitProposalRequest;
use App\Http\Requests\Proposal\ReviewDekanRequest;
use App\Http\Requests\Proposal\ReviewPembinaRequest;
use App\Http\Requests\Proposal\StoreProposalRequest;
use App\Models\Proposal;
use App\Services\ProposalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProposalController extends Controller
{
    public function __construct(private ProposalService $proposalService) {}

    public function indexOrmawa(Request $request): JsonResponse
    {
        $proposals = $this->proposalService->getByOrmawa($request->attributes->get('ormawa_id'));

        return response()->json(['success' => true, 'data' => $proposals]);
    }

    public function store(StoreProposalRequest $request): JsonResponse
    {
        $proposal = $this->proposalService->create(
            $request->attributes->get('ormawa_id'),
            $request->user()->identifier,
            $request->validated(),
            $request->file('file_proposal')
        );

        return response()->json([
            'success' => true,
            'message' => 'Proposal berhasil diajukan ke Pembina.',
            'data'    => $proposal,
        ], 201);
    }

    public function resubmit(ResubmitProposalRequest $request, Proposal $proposal): JsonResponse
    {
        if ($proposal->ormawa_id !== $request->attributes->get('ormawa_id')) {
            return response()->json(['message' => 'Bukan proposal Ormawa Anda.'], 403);
        }

        if (! in_array($proposal->status, ['revision_pembina', 'revision_dekan'])) {
            return response()->json(['message' => 'Proposal tidak sedang dalam status revisi.'], 422);
        }

        $updated = $this->proposalService->resubmit($proposal, $request->file('file_proposal'));

        return response()->json([
            'success' => true,
            'message' => 'Revisi proposal berhasil diunggah ulang.',
            'data'    => $updated,
        ]);
    }

    public function downloadFinal(Request $request, Proposal $proposal): StreamedResponse|JsonResponse
    {
        if ($proposal->ormawa_id !== $request->attributes->get('ormawa_id')) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        if ($proposal->status !== 'approved_dekan' || ! $proposal->file_final_path) {
            return response()->json(['message' => 'Berkas final untuk BAUAK belum tersedia.'], 404);
        }

        return Storage::disk('public')->download($proposal->file_final_path);
    }

    public function indexPembina(Request $request): JsonResponse
    {
        $proposals = $this->proposalService->getForPembina($request->attributes->get('staff_role'));

        return response()->json(['success' => true, 'data' => $proposals]);
    }

    public function reviewPembina(ReviewPembinaRequest $request, Proposal $proposal): JsonResponse
    {
        if ($proposal->status !== 'submitted') {
            return response()->json(['message' => 'Proposal tidak berada di tahap Pembina.'], 422);
        }

        $updated = $this->proposalService->reviewByPembina(
            $proposal,
            $request->attributes->get('staff_role'),
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => "Proposal telah di-{$request->validated('aksi')} oleh Pembina.",
            'data'    => $updated,
        ]);
    }

    public function indexDekan(Request $request): JsonResponse
    {
        $proposals = $this->proposalService->getForDekan($request->attributes->get('staff_role'));

        return response()->json(['success' => true, 'data' => $proposals]);
    }

    public function reviewDekan(ReviewDekanRequest $request, Proposal $proposal): JsonResponse
    {
        if ($proposal->status !== 'approved_pembina') {
            return response()->json(['message' => 'Proposal belum disetujui Pembina.'], 422);
        }

        $updated = $this->proposalService->reviewByDekan(
            $proposal,
            $request->attributes->get('staff_role'),
            $request->validated(),
            $request->file('file_final')
        );

        return response()->json([
            'success' => true,
            'message' => "Proposal telah di-{$request->validated('aksi')} oleh Dekan.",
            'data'    => $updated,
        ]);
    }

    public function fileOrmawa(Request $request, Proposal $proposal, string $type): StreamedResponse|JsonResponse
    {
        if ((int) $proposal->ormawa_id !== (int) $request->attributes->get('ormawa_id')) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        $download = filter_var($request->query('download', false), FILTER_VALIDATE_BOOLEAN);

        return $this->proposalService->streamProposalFile($proposal, $type, $download);
    }

    public function filePembina(Request $request, Proposal $proposal, string $type): StreamedResponse|JsonResponse
    {
        $staff = $request->attributes->get('staff_role');
        $proposal->loadMissing('ormawa');

        if (! $staff || ! $proposal->ormawa || (int) $proposal->ormawa->pembina_id !== (int) $staff->id) {
            return response()->json(['message' => 'Akses ditolak. Proposal bukan dari Ormawa binaan Anda.'], 403);
        }

        $download = filter_var($request->query('download', false), FILTER_VALIDATE_BOOLEAN);

        return $this->proposalService->streamProposalFile($proposal, $type, $download);
    }

    public function fileDekan(Request $request, Proposal $proposal, string $type): StreamedResponse|JsonResponse
    {
        $staff = $request->attributes->get('staff_role');
        $proposal->loadMissing('ormawa');

        if (! $staff || ! $proposal->ormawa || (int) $proposal->ormawa->id_fakultas !== (int) $staff->id_fakultas) {
            return response()->json(['message' => 'Akses ditolak. Proposal bukan dari fakultas Anda.'], 403);
        }

        $download = filter_var($request->query('download', false), FILTER_VALIDATE_BOOLEAN);

        return $this->proposalService->streamProposalFile($proposal, $type, $download);
    }
}
