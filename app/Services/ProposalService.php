<?php

namespace App\Services;

use App\Models\ApprovalLog;
use App\Models\Proposal;
use App\Models\StaffRole;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;

class ProposalService
{
    private function appendFileUrls(Proposal $proposal): void
    {
        $proposal->file_proposal_url = $proposal->file_proposal_path
            ? '/storage/'.ltrim($proposal->file_proposal_path, '/')
            : null;
        $proposal->file_final_url = $proposal->file_final_path
            ? '/storage/'.ltrim($proposal->file_final_path, '/')
            : null;
    }

    public function getByOrmawa(int $ormawaId): Collection
    {
        return Proposal::with('approvalLogs.actor')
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

    public function resubmit(Proposal $proposal, UploadedFile $file): Proposal
    {
        $path = $file->store('proposals', 'public');
        $nextStatus = $proposal->status === 'revision_dekan' ? 'approved_pembina' : 'submitted';

        $proposal->update([
            'file_proposal_path' => $path,
            'status' => $nextStatus,
        ]);

        $fresh = $proposal->fresh('approvalLogs.actor');
        $this->appendFileUrls($fresh);

        return $fresh;
    }

    public function getForPembina(StaffRole $staff): Collection
    {
        return Proposal::with(['ormawa', 'approvalLogs.actor'])
            ->whereHas('ormawa', fn ($q) => $q->where('pembina_id', $staff->id))
            ->where('status', 'submitted')
            ->latest()
            ->get()
            ->each(fn (Proposal $p) => $this->appendFileUrls($p));
    }

    public function reviewByPembina(Proposal $proposal, StaffRole $staff, array $data): Proposal
    {
        $statusMap = [
            'approved' => 'approved_pembina',
            'revision' => 'revision_pembina',
            'rejected' => 'rejected',
        ];

        $proposal->update(['status' => $statusMap[$data['aksi']]]);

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
        return Proposal::with(['ormawa', 'approvalLogs.actor'])
            ->whereHas('ormawa', fn ($q) => $q->where('id_fakultas', $staff->id_fakultas))
            ->where('status', 'approved_pembina')
            ->latest()
            ->get()
            ->each(fn (Proposal $p) => $this->appendFileUrls($p));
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
}
