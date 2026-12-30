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
    private function appendMeta(SkVerification $sk): void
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

        $sk->nama_mahasiswa = $sk->relationLoaded('mahasiswa')
            ? $sk->mahasiswa?->name
            : null;
        $sk->nama_sekretaris = $sk->relationLoaded('sekretaris')
            ? $sk->sekretaris?->name
            : null;
    }

    public function getOrmawas(): Collection
    {
        return Ormawa::where('is_active', true)->orderBy('nama_ormawa')->get();
    }

    public function validateProdiOrmawa(string $nim, int $ormawaId): ?string
    {
        $ormawa = Ormawa::find($ormawaId);
        if (! $ormawa) {
            return 'Ormawa tidak ditemukan.';
        }

        $prodiKey = $this->resolveProdiKey($nim);
        if ($prodiKey === null) {
            return null;
        }

        $singkatan = strtoupper(trim((string) $ormawa->singkatan));
        $isBem = $singkatan === 'BEM' || str_starts_with($singkatan, 'BEM-');

        $rules = [
            'informatika' => ['label' => 'Teknik Informatika', 'hima' => 'HIMATIKA'],
            'teknologi_informasi' => ['label' => 'Teknologi Informasi', 'hima' => 'HIMA-TI'],
            'elektro' => ['label' => 'Teknik Elektro', 'hima' => 'HIMATRO'],
        ];

        $rule = $rules[$prodiKey];

        if ($isBem || $singkatan === $rule['hima']) {
            return null;
        }

        return "Mahasiswa Prodi {$rule['label']} hanya dapat memilih {$rule['hima']} atau BEM.";
    }

    private function resolveProdiKey(string $nim): ?string
    {
        $cleanNim = trim($nim);

        if (preg_match('/^\d{8,12}$/', $cleanNim)) {
            $kodeProdi = substr($cleanNim, 2, 3);
            $byCode = [
                '213' => 'elektro',
                '214' => 'informatika',
                '215' => 'teknologi_informasi',
            ];

            if (isset($byCode[$kodeProdi])) {
                return $byCode[$kodeProdi];
            }
        }

        try {
            $ssoResponse = app(SsoService::class)->getMahasiswa($cleanNim);
            $match = collect($ssoResponse['data']['data'] ?? [])->firstWhere('nim', $cleanNim);
            $prodi = strtolower(trim((string) ($match['prodi'] ?? '')));

            if (str_contains($prodi, 'teknologi informasi')) {
                return 'teknologi_informasi';
            }
            if (str_contains($prodi, 'informatika')) {
                return 'informatika';
            }
            if (str_contains($prodi, 'elektro')) {
                return 'elektro';
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    public function submit(string $nim, array $data, UploadedFile $file): SkVerification
    {
        $path = $file->store('sk_pengurus', 'public');

        $sk = SkVerification::create([
            'nim' => $nim,
            'nim_sekretaris' => trim((string) $data['nim_sekretaris']),
            'ormawa_id' => $data['ormawa_id'],
            'periode' => $data['periode'],
            'file_sk_path' => $path,
            'status' => 'pending',
        ]);

        $loaded = $sk->load(['ormawa', 'mahasiswa:id,identifier,name', 'sekretaris:id,identifier,name']);
        $this->appendMeta($loaded);

        return $loaded;
    }

    public function getByNim(string $nim): Collection
    {
        return SkVerification::with(['ormawa', 'mahasiswa:id,identifier,name', 'sekretaris:id,identifier,name'])
            ->where('nim', $nim)
            ->latest()
            ->get()
            ->each(fn (SkVerification $sk) => $this->appendMeta($sk));
    }

    public function getAll(?string $status = null): Collection
    {
        $query = SkVerification::with(['ormawa', 'mahasiswa:id,identifier,name', 'sekretaris:id,identifier,name'])->latest();

        if ($status) {
            $query->where('status', $status);
        }

        return $query->get()->each(fn (SkVerification $sk) => $this->appendMeta($sk));
    }

    public function getDetail(SkVerification $sk): SkVerification
    {
        $loaded = $sk->load(['ormawa', 'verifier', 'mahasiswa:id,identifier,name', 'sekretaris:id,identifier,name']);
        $this->appendMeta($loaded);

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

        $fresh = $sk->fresh(['ormawa', 'verifier', 'mahasiswa:id,identifier,name', 'sekretaris:id,identifier,name']);
        $this->appendMeta($fresh);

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
