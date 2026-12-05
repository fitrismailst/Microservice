<?php

namespace App\Services;

use App\Models\PengajuanAktivasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class VerifikasiService
{
    /**
     * Ambil daftar antrean pengajuan aktivasi yang berstatus 'menunggu'
     * beserta relasi user dan ormawa.
     *
     * @return Collection<int, PengajuanAktivasi>
     */
    public function getAntrean(): Collection
    {
        return PengajuanAktivasi::with(['user', 'ormawa'])
            ->where('status', PengajuanAktivasi::STATUS_MENUNGGU)
            ->latest()
            ->get();
    }

    /**
     * Proses verifikasi pengajuan aktivasi (Setujui / Tolak) di dalam transaksi database.
     */
    public function prosesVerifikasi(int|string $id, string $status, ?string $catatan = null): PengajuanAktivasi
    {
        return DB::transaction(function () use ($id, $status, $catatan) {
            $pengajuan = PengajuanAktivasi::with('user')->findOrFail($id);

            // 1. Update status dan catatan_admin pada pengajuan_aktivasi
            $pengajuan->update([
                'status' => $status,
                'catatan_admin' => $catatan,
            ]);

            // 2. Jika disetujui, update role user menjadi 'pengurus' dan tautkan ormawa_id
            if ($status === PengajuanAktivasi::STATUS_DISETUJUI && $pengajuan->user) {
                $pengajuan->user->update([
                    'role' => User::ROLE_PENGURUS,
                    'ormawa_id' => $pengajuan->ormawa_id,
                ]);
            }

            return $pengajuan;
        });
    }
}
