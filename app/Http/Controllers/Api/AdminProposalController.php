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
        $download = filter_var($request->query('download', false), FILTER_VALIDATE_BOOLEAN);

        return $this->proposalService->streamProposalFile($proposal, $type, $download);
    }
}
