<?php

namespace App\Services;

use App\Models\ApprovalLog;
use App\Models\Proposal;
use App\Models\StaffRole;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProposalService
{
    private function appendFileUrls(Proposal $proposal): void
    {
        $proposal->file_proposal_url = $proposal->file_proposal_path
            ? '/storage/'.ltrim($proposal->file_proposal_path, '/')
            : null;
        $proposal->file_pembina_signed_url = $proposal->file_pembina_signed_path
            ? '/storage/'.ltrim($proposal->file_pembina_signed_path, '/')
            : null;
        $proposal->file_final_url = $proposal->file_final_path
            ? '/storage/'.ltrim($proposal->file_final_path, '/')
            : null;

        // Penanda ketersediaan berkas fisik agar frontend bisa menampilkan pesan yang jelas
        $proposal->file_proposal_available = (bool) $proposal->file_proposal_path
            && Storage::disk('public')->exists($proposal->file_proposal_path);
        $proposal->file_pembina_signed_available = (bool) $proposal->file_pembina_signed_path
            && Storage::disk('public')->exists($proposal->file_pembina_signed_path);
        $proposal->file_final_available = (bool) $proposal->file_final_path
            && Storage::disk('public')->exists($proposal->file_final_path);

        $proposal->nama_pengaju = $proposal->relationLoaded('pengaju')
            ? $proposal->pengaju?->name
            : null;
    }

    private function appendAdminFileUrls(Proposal $proposal): void
    {
        $this->appendFileUrls($proposal);

        $proposal->file_proposal_preview_url = $proposal->file_proposal_path
            ? url("/api/admin/proposals/{$proposal->id}/file/proposal")
            : null;
        $proposal->file_proposal_download_url = $proposal->file_proposal_path
            ? url("/api/admin/proposals/{$proposal->id}/file/proposal?download=1")
            : null;
        $proposal->file_pembina_signed_preview_url = $proposal->file_pembina_signed_path
            ? url("/api/admin/proposals/{$proposal->id}/file/pembina_signed")
            : null;
        $proposal->file_pembina_signed_download_url = $proposal->file_pembina_signed_path
            ? url("/api/admin/proposals/{$proposal->id}/file/pembina_signed?download=1")
            : null;
        $proposal->file_final_preview_url = $proposal->file_final_path
            ? url("/api/admin/proposals/{$proposal->id}/file/final")
            : null;
        $proposal->file_final_download_url = $proposal->file_final_path
            ? url("/api/admin/proposals/{$proposal->id}/file/final?download=1")
            : null;
    }

    public function getAllForAdmin(?string $status = null, ?int $ormawaId = null, ?string $search = null): Collection
    {
        $query = Proposal::with([
            'ormawa.pembina',
            'pengaju:id,identifier,name',
            'approvalLogs' => fn ($q) => $q->orderBy('created_at')->orderBy('id'),
            'approvalLogs.actor',
        ])->latest();

        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

        if ($ormawaId !== null) {
            $query->where('ormawa_id', $ormawaId);
        }

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $query->where('judul_kegiatan', 'like', "%{$term}%");
        }

        return $query->get()->each(fn (Proposal $p) => $this->appendAdminFileUrls($p));
    }

    public function getDetailForAdmin(Proposal $proposal): Proposal
    {
        $loaded = $proposal->load([
            'ormawa.pembina',
            'pengaju:id,identifier,name',
            'approvalLogs' => fn ($q) => $q->orderBy('created_at')->orderBy('id'),
            'approvalLogs.actor',
        ]);

        $this->appendAdminFileUrls($loaded);

        return $loaded;
    }

    public function getByOrmawa(int $ormawaId): Collection
    {
        return Proposal::with(['approvalLogs.actor', 'pengaju:id,identifier,name'])
            ->where('ormawa_id', $ormawaId)
            ->latest()
            ->get()
            ->each(fn (Proposal $p) => $this->appendFileUrls($p));
    }

    public function create(int $ormawaId, string $nim, array $data, UploadedFile $file): Proposal
    {
        $path = $file->store('proposals', 'public');

        $proposal = Proposal::create([
            'ormawa_id' => $ormawaId,
            'nim_pengaju' => $nim,
            'judul_kegiatan' => $data['judul_kegiatan'],
            'deskripsi' => $data['deskripsi'],
            'tanggal_pelaksanaan' => $data['tanggal_pelaksanaan'],
            'anggaran' => $data['anggaran'],
            'file_proposal_path' => $path,
            'status' => 'submitted',
        ]);

        $this->appendFileUrls($proposal);

        return $proposal;
    }

    public function resubmit(Proposal $proposal, UploadedFile $file, array $data = []): Proposal
    {
        $path = $file->store('proposals', 'public');
        $nextStatus = in_array($proposal->status, ['revision_dekan', 'revision_by_dekan'], true)
            ? 'approved_pembina'
            : 'submitted';

        $updateData = array_merge(
            collect($data)->only(['judul_kegiatan', 'deskripsi', 'tanggal_pelaksanaan', 'anggaran'])->toArray(),
            [
                'file_proposal_path' => $path,
                'status' => $nextStatus,
            ]
        );

        $proposal->update($updateData);

        $fresh = $proposal->fresh('approvalLogs.actor');
        $this->appendFileUrls($fresh);

        return $fresh;
    }

    public function getForPembina(StaffRole $staff): Collection
    {
        return Proposal::with(['ormawa', 'pengaju:id,identifier,name', 'approvalLogs.actor'])
            ->whereHas('ormawa', fn ($q) => $q->where('pembina_id', $staff->id))
            ->where('status', 'submitted')
            ->latest()
            ->get()
            ->each(fn (Proposal $p) => $this->appendFileUrls($p));
    }

    public function getHistoryForPembina(StaffRole $staff, ?string $status = null, ?int $ormawaId = null, ?string $search = null): Collection
    {
        $statusMap = [
            'approved' => ['approved_pembina', 'approved_dekan'],
            'revision' => ['revision_pembina', 'revision_dekan'],
            'rejected' => ['rejected'],
        ];
        $defaultStatuses = ['approved_pembina', 'approved_dekan', 'revision_pembina', 'revision_dekan', 'rejected'];

        $query = Proposal::with([
            'ormawa',
            'pengaju:id,identifier,name',
            'approvalLogs' => fn ($q) => $q->orderBy('created_at')->orderBy('id'),
            'approvalLogs.actor',
        ])
            ->whereHas('ormawa', fn ($q) => $q->where('pembina_id', $staff->id))
            ->latest();

        if ($status !== null && $status !== '') {
            $query->whereIn('status', $statusMap[$status] ?? [$status]);
        } else {
            $query->whereIn('status', $defaultStatuses);
        }

        if ($ormawaId !== null) {
            $query->where('ormawa_id', $ormawaId);
        }

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $query->where('judul_kegiatan', 'like', "%{$term}%");
        }

        return $query->get()->each(fn (Proposal $p) => $this->appendFileUrls($p));
    }

    public function reviewByPembina(Proposal $proposal, StaffRole $staff, array $data, ?UploadedFile $fileSigned = null): Proposal
    {
        $statusMap = [
            'approved' => 'approved_pembina',
            'revision' => 'revision_pembina',
            'rejected' => 'rejected',
        ];

        $updateData = ['status' => $statusMap[$data['aksi']]];

        if ($data['aksi'] === 'approved' && $fileSigned) {
            $updateData['file_pembina_signed_path'] = $fileSigned->store('pembina_signed', 'public');
        }

        $proposal->update($updateData);

        ApprovalLog::create([
            'proposal_id' => $proposal->id,
            'actor_id' => $staff->id,
            'tahap' => 'pembina',
            'aksi' => $data['aksi'],
            'catatan' => $data['catatan'] ?? null,
        ]);

        $loaded = $proposal->load('approvalLogs.actor');
        $this->appendFileUrls($loaded);

        return $loaded;
    }

    public function getForDekan(StaffRole $staff): Collection
    {
        return Proposal::with(['ormawa', 'pengaju:id,identifier,name', 'approvalLogs.actor'])
            ->whereHas('ormawa', fn ($q) => $q->where('id_fakultas', $staff->id_fakultas))
            ->where('status', 'approved_pembina')
            ->latest()
            ->get()
            ->each(fn (Proposal $p) => $this->appendFileUrls($p));
    }

    public function getHistoryForDekan(StaffRole $staff, ?string $status = null, ?int $ormawaId = null, ?string $search = null): Collection
    {
        $statusMap = [
            'approved' => ['approved_dekan'],
            'revision' => ['revision_dekan'],
            'rejected' => ['rejected'],
        ];
        $defaultStatuses = ['approved_dekan', 'revision_dekan', 'rejected'];

        $query = Proposal::with([
            'ormawa',
            'pengaju:id,identifier,name',
            'approvalLogs' => fn ($q) => $q->orderBy('created_at')->orderBy('id'),
            'approvalLogs.actor',
        ])
            ->whereHas('ormawa', fn ($q) => $q->where('id_fakultas', $staff->id_fakultas))
            ->latest();

        if ($status !== null && $status !== '') {
            $query->whereIn('status', $statusMap[$status] ?? [$status]);
        } else {
            $query->whereIn('status', $defaultStatuses);
        }

        if ($ormawaId !== null) {
            $query->where('ormawa_id', $ormawaId);
        }

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $query->where('judul_kegiatan', 'like', "%{$term}%");
        }

        return $query->get()->each(fn (Proposal $p) => $this->appendFileUrls($p));
    }

    public function reviewByDekan(Proposal $proposal, StaffRole $staff, array $data, ?UploadedFile $fileFinal = null): Proposal
    {
        $statusMap = [
            'approved' => 'approved_dekan',
            'revision' => 'revision_dekan',
            'rejected' => 'rejected',
        ];

        $updateData = ['status' => $statusMap[$data['aksi']]];

        if ($data['aksi'] === 'approved' && $fileFinal) {
            $updateData['file_final_path'] = $fileFinal->store('disposisi_final', 'public');
        }

        $proposal->update($updateData);

        ApprovalLog::create([
            'proposal_id' => $proposal->id,
            'actor_id' => $staff->id,
            'tahap' => 'dekan',
            'aksi' => $data['aksi'],
            'catatan' => $data['catatan'] ?? null,
        ]);

        $loaded = $proposal->load('approvalLogs.actor');
        $this->appendFileUrls($loaded);

        return $loaded;
    }

    public function streamProposalFile(Proposal $proposal, string $type, bool $download = false): StreamedResponse|JsonResponse
    {
        if (! in_array($type, ['proposal', 'pembina_signed', 'final'], true)) {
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

        $path = match ($type) {
            'proposal'       => $proposal->file_proposal_path,
            'pembina_signed' => $proposal->file_pembina_signed_path,
            'final'          => $proposal->file_final_path,
        };

        if (! $path || ! Storage::disk('public')->exists($path)) {
            $label = match ($type) {
                'proposal'       => 'Berkas proposal PDF',
                'pembina_signed' => 'Berkas proposal bertanda tangan Pembina PDF',
                'final'          => 'Berkas disposisi final PDF',
            };

            return response()->json([
                'success' => false,
                'message' => "{$label} belum tersedia.",
            ], 404);
        }

        if ($download) {
            $filename = match ($type) {
                'proposal'       => "proposal-{$proposal->id}.pdf",
                'pembina_signed' => "proposal-ttd-pembina-{$proposal->id}.pdf",
                'final'          => "disposisi-final-{$proposal->id}.pdf",
            };

            return Storage::disk('public')->download($path, $filename);
        }

        return Storage::disk('public')->response($path, basename($path), [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.basename($path).'"',
        ]);
    }
}
