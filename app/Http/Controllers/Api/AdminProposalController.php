<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Services\ProposalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminProposalController extends Controller
{
    public function __construct(private ProposalService $proposalService) {}

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'status'    => 'nullable|in:draft,submitted,approved_pembina,revision_pembina,approved_dekan,revision_dekan,rejected',
            'ormawa_id' => 'nullable|integer|exists:ormawas,id',
            'search'    => 'nullable|string|max:200',
        ]);

        $proposals = $this->proposalService->getAllForAdmin(
            $validated['status'] ?? null,
            isset($validated['ormawa_id']) ? (int) $validated['ormawa_id'] : null,
            $validated['search'] ?? null
        );

        return response()->json([
            'success' => true,
            'data'    => $proposals,
        ]);
    }

    public function show(Proposal $proposal): JsonResponse
    {
        $detail = $this->proposalService->getDetailForAdmin($proposal);

        return response()->json([
            'success' => true,
            'data'    => $detail,
        ]);
    }

    public function file(Request $request, Proposal $proposal, string $type): StreamedResponse|JsonResponse
    {
        if (! in_array($type, ['proposal', 'final'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Tipe berkas tidak valid.',
            ], 404);
        }

        if ($type === 'final' && $proposal->status !== 'approved_dekan') {
            return response()->json([
                'success' => false,
                'message' => 'Berkas disposisi final PDF belum tersedia karena proposal belum disetujui Dekan.',
            ], 404);
        }

        $path = $type === 'proposal' ? $proposal->file_proposal_path : $proposal->file_final_path;

        if (! $path || ! Storage::disk('public')->exists($path)) {
            $label = $type === 'proposal' ? 'Berkas proposal PDF' : 'Berkas disposisi final PDF';

            return response()->json([
                'success' => false,
                'message' => "{$label} belum tersedia.",
            ], 404);
        }

        $download = filter_var($request->query('download', false), FILTER_VALIDATE_BOOLEAN);

        if ($download) {
            $filename = $type === 'final' ? "disposisi-final-{$proposal->id}.pdf" : "proposal-{$proposal->id}.pdf";

            return Storage::disk('public')->download($path, $filename);
        }

        return Storage::disk('public')->response($path, basename($path), [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.basename($path).'"',
        ]);
    }
}
