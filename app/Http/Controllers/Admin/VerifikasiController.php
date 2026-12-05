<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanAktivasi;
use App\Services\VerifikasiService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    /**
     * Inject VerifikasiService melalui constructor.
     */
    public function __construct(
        protected VerifikasiService $verifikasiService
    ) {}

    /**
     * Tampilkan daftar antrean pengajuan aktivasi berstatus 'menunggu'.
     */
    public function index(): View
    {
        $antrean = $this->verifikasiService->getAntrean();

        return view('admin.verifikasi.index', compact('antrean'));
    }

    /**
     * Proses persetujuan atau penolakan pengajuan aktivasi melalui VerifikasiService.
     */
    public function update(Request $request, int|string $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status verifikasi wajib dipilih.',
            'status.in' => 'Status verifikasi hanya boleh bernilai disetujui atau ditolak.',
        ]);

        $catatan = $validated['catatan_admin'] ?? $validated['catatan'] ?? null;

        $pengajuan = $this->verifikasiService->prosesVerifikasi(
            $id,
            $validated['status'],
            $catatan
        );

        $pesan = $validated['status'] === PengajuanAktivasi::STATUS_DISETUJUI
            ? "Pengajuan aktivasi atas nama {$pengajuan->user->name} berhasil disetujui dan hak akses Pengurus telah diaktifkan."
            : "Pengajuan aktivasi atas nama {$pengajuan->user->name} telah ditolak.";

        return redirect()
            ->back()
            ->with('success', $pesan);
    }
}
