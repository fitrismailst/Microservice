<?php

namespace App\Services;

use App\Models\Ormawa;
use App\Models\SkVerification;
use App\Models\StaffRole;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SkVerificationService
{
    private function appendFileUrl(SkVerification $sk): void
    {
        $sk->file_sk_url = $sk->file_sk_path
            ? '/storage/'.ltrim($sk->file_sk_path, '/')
            : null;

        // Penanda ketersediaan berkas fisik agar frontend bisa menampilkan pesan yang jelas
        $sk->file_sk_available = (bool) $sk->file_sk_path
            && Storage::disk('public')->exists($sk->file_sk_path);
        $sk->file_sk_preview_url = $sk->file_sk_available
            ? url("/api/admin/sk/{$sk->id}/file")
            : null;
    }

    public function getOrmawas(): Collection
    {
        return Ormawa::where('is_active', true)->orderBy('nama_ormawa')->get();
    }

    public function submit(string $nim, array $data, UploadedFile $file): SkVerification
    {
        $path = $file->store('sk_pengurus', 'public');

        $sk = SkVerification::create([
            'nim' => $nim,
            'ormawa_id' => $data['ormawa_id'],
            'periode' => $data['periode'],
            'file_sk_path' => $path,
            'status' => 'pending',
        ]);

        $loaded = $sk->load('ormawa');
        $this->appendFileUrl($loaded);

        return $loaded;
    }

    public function getByNim(string $nim): Collection
    {
        return SkVerification::with('ormawa')
            ->where('nim', $nim)
            ->latest()
            ->get()
            ->each(fn (SkVerification $sk) => $this->appendFileUrl($sk));
    }

    public function getAll(?string $status = null): Collection
    {
        $query = SkVerification::with('ormawa')->latest();

        if ($status) {
            $query->where('status', $status);
        }

        return $query->get()->each(fn (SkVerification $sk) => $this->appendFileUrl($sk));
    }

    public function getDetail(SkVerification $sk): SkVerification
    {
        $loaded = $sk->load(['ormawa', 'verifier']);
        $this->appendFileUrl($loaded);

        return $loaded;
    }

    public function verify(SkVerification $sk, StaffRole $admin, array $data): SkVerification
    {
        $sk->update([
            'status' => $data['status'],
            'catatan_admin' => $data['catatan_admin'] ?? null,
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);

        $fresh = $sk->fresh(['ormawa', 'verifier']);
        $this->appendFileUrl($fresh);

        return $fresh;
    }

    public function streamSkFile(SkVerification $sk, bool $download = false, bool $isAdmin = true): StreamedResponse|JsonResponse
    {
        $path = $sk->file_sk_path;

        if (! $path || ! Storage::disk('public')->exists($path)) {
            $hint = $isAdmin
                ? 'minta mahasiswa mengunggah ulang SK (tolak pengajuan ini dengan catatan).'
                : 'silakan ajukan ulang SK.';

            return response()->json([
                'success' => false,
                'message' => 'Berkas SK (PDF) tidak ditemukan di server. File fisik mungkin belum tersalin atau telah terhapus; '.$hint,
            ], 404);
        }

        $filename = basename($path);

        if ($download) {
            return Storage::disk('public')->download($path, $filename);
        }

        return Storage::disk('public')->response($path, $filename, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
        ]);
    }
}
