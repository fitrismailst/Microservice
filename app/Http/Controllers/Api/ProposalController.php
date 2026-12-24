<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApprovalLog;
use App\Models\Proposal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProposalController extends Controller
{
    // --- PENGURUS ORMAWA ---

    public function indexOrmawa(Request $request): JsonResponse
    {
        $ormawaId = $request->attributes->get('ormawa_id');

        $proposals = Proposal::with('approvalLogs.actor')
            ->where('ormawa_id', $ormawaId)
            ->latest()
            ->get()
            ->map(function ($p) {
                $p->file_proposal_url = Storage::url($p->file_proposal_path);
                $p->file_final_url    = $p->file_final_path ? Storage::url($p->file_final_path) : null;
                return $p;
            });

        return response()->json(['success' => true, 'data' => $proposals]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'judul_kegiatan'      => 'required|string|max:200',
            'deskripsi'           => 'required|string',
            'tanggal_pelaksanaan' => 'required|date',
            'anggaran'            => 'required|numeric|min:0',
            'file_proposal'       => 'required|file|mimes:pdf|max:5120',
        ]);

        $path = $request->file('file_proposal')->store('proposals', 'public');

        $proposal = Proposal::create([
            'ormawa_id'           => $request->attributes->get('ormawa_id'),
            'nim_pengaju'         => $request->user()->identifier,
            'judul_kegiatan'      => $validated['judul_kegiatan'],
            'deskripsi'           => $validated['deskripsi'],
            'tanggal_pelaksanaan' => $validated['tanggal_pelaksanaan'],
            'anggaran'            => $validated['anggaran'],
            'file_proposal_path'  => $path,
            'status'              => 'submitted',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Proposal berhasil diajukan ke Pembina.',
            'data'    => $proposal,
        ], 201);
    }

    public function resubmit(Request $request, Proposal $proposal): JsonResponse
    {
        if ($proposal->ormawa_id !== $request->attributes->get('ormawa_id')) {
            return response()->json(['message' => 'Bukan proposal Ormawa Anda.'], 403);
        }

        if (! in_array($proposal->status, ['revision_pembina', 'revision_dekan'])) {
            return response()->json(['message' => 'Proposal tidak sedang dalam status revisi.'], 422);
        }

        $request->validate([
            'file_proposal' => 'required|file|mimes:pdf|max:5120',
        ]);

        $path = $request->file('file_proposal')->store('proposals', 'public');

        // Jika revisi dari Dekan, langsung balik ke Dekan (approved_pembina); jika dari Pembina, balik ke submitted
        $nextStatus = $proposal->status === 'revision_dekan' ? 'approved_pembina' : 'submitted';

        $proposal->update([
            'file_proposal_path' => $path,
            'status'             => $nextStatus,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Revisi proposal berhasil diunggah ulang.',
            'data'    => $proposal,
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

    // --- PEMBINA (TAHAP 1) ---

    public function indexPembina(Request $request): JsonResponse
    {
        $staff = $request->attributes->get('staff_role');

        $proposals = Proposal::with('ormawa')
            ->whereHas('ormawa', fn ($q) => $q->where('pembina_id', $staff->id))
            ->where('status', 'submitted')
            ->latest()
            ->get();

        return response()->json(['success' => true, 'data' => $proposals]);
    }

    public function reviewPembina(Request $request, Proposal $proposal): JsonResponse
    {
        if ($proposal->status !== 'submitted') {
            return response()->json(['message' => 'Proposal tidak berada di tahap Pembina.'], 422);
        }

        $validated = $request->validate([
            'aksi'    => 'required|in:approved,revision,rejected',
            'catatan' => 'nullable|string',
        ]);

        $statusMap = [
            'approved' => 'approved_pembina',
            'revision' => 'revision_pembina',
            'rejected' => 'rejected',
        ];

        $proposal->update(['status' => $statusMap[$validated['aksi']]]);

        ApprovalLog::create([
            'proposal_id' => $proposal->id,
            'actor_id'    => $request->attributes->get('staff_role')->id,
            'tahap'       => 'pembina',
            'aksi'        => $validated['aksi'],
            'catatan'     => $validated['catatan'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Proposal telah di-{$validated['aksi']} oleh Pembina.",
            'data'    => $proposal->load('approvalLogs'),
        ]);
    }

    // --- DEKAN (TAHAP 2 + BERKAS FINAL BAUAK) ---

    public function indexDekan(Request $request): JsonResponse
    {
        $staff = $request->attributes->get('staff_role');

        $proposals = Proposal::with('ormawa')
            ->whereHas('ormawa', fn ($q) => $q->where('id_fakultas', $staff->id_fakultas))
            ->where('status', 'approved_pembina')
            ->latest()
            ->get();

        return response()->json(['success' => true, 'data' => $proposals]);
    }

    public function reviewDekan(Request $request, Proposal $proposal): JsonResponse
    {
        if ($proposal->status !== 'approved_pembina') {
            return response()->json(['message' => 'Proposal belum disetujui Pembina.'], 422);
        }

        $validated = $request->validate([
            'aksi'       => 'required|in:approved,revision,rejected',
            'catatan'    => 'nullable|string',
            'file_final' => 'required_if:aksi,approved|file|mimes:pdf|max:5120',
        ]);

        $statusMap = [
            'approved' => 'approved_dekan',
            'revision' => 'revision_dekan',
            'rejected' => 'rejected',
        ];

        $updateData = ['status' => $statusMap[$validated['aksi']]];

        if ($validated['aksi'] === 'approved' && $request->hasFile('file_final')) {
            $updateData['file_final_path'] = $request->file('file_final')->store('disposisi_final', 'public');
        }

        $proposal->update($updateData);

        ApprovalLog::create([
            'proposal_id' => $proposal->id,
            'actor_id'    => $request->attributes->get('staff_role')->id,
            'tahap'       => 'dekan',
            'aksi'        => $validated['aksi'],
            'catatan'     => $validated['catatan'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Proposal telah di-{$validated['aksi']} oleh Dekan.",
            'data'    => $proposal->load('approvalLogs'),
        ]);
    }
}
