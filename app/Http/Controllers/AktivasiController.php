<?php

namespace App\Http\Controllers;

use App\Models\Ormawa;
use App\Models\PengajuanAktivasi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AktivasiController extends Controller
{
    /**
     * Tampilkan formulir pengajuan aktivasi akun pengurus ORMAWA.
     */
    public function create(): View|RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Cek jika user sudah memiliki pengajuan yang berstatus 'menunggu' atau 'disetujui'
        $existingPengajuan = $user->pengajuanAktivasi()
            ->whereIn('status', [PengajuanAktivasi::STATUS_MENUNGGU, PengajuanAktivasi::STATUS_DISETUJUI])
            ->latest()
            ->first();

        if ($existingPengajuan) {
            return redirect()
                ->route('aktivasi.status')
                ->with('info', 'Anda sudah memiliki pengajuan aktivasi yang sedang diproses atau telah disetujui.');
        }

        // Ambil daftar seluruh Ormawa untuk dropdown formulir
        $ormawas = Ormawa::all();

        return view('mahasiswa.aktivasi.create', compact('ormawas'));
    }

    /**
     * Proses penyimpanan formulir pengajuan aktivasi dan upload file SK.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ormawa_id' => ['required', 'exists:ormawa,id'],
            'jabatan' => ['required', 'string', 'max:100'],
            'periode' => ['required', 'string', 'max:20'],
            'file_sk' => ['required', 'file', 'mimes:pdf', 'max:2048'],
        ], [
            'ormawa_id.required' => 'Silakan pilih ORMAWA yang dituju.',
            'ormawa_id.exists' => 'ORMAWA yang dipilih tidak valid.',
            'jabatan.required' => 'Jabatan kepengurusan wajib diisi.',
            'periode.required' => 'Periode kepengurusan wajib diisi.',
            'file_sk.required' => 'File SK pengurus wajib diunggah.',
            'file_sk.mimes' => 'File SK harus dalam format PDF.',
            'file_sk.max' => 'Ukuran file SK maksimal adalah 2MB (2048 KB).',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Upload file PDF ke disk 'public' di dalam folder 'uploads/dokumen'
        $filePath = $request->file('file_sk')->store('uploads/dokumen', 'public');

        // Simpan data ke tabel pengajuan_aktivasi dengan status 'menunggu'
        $user->pengajuanAktivasi()->create([
            'ormawa_id' => $validated['ormawa_id'],
            'jabatan' => $validated['jabatan'],
            'periode' => $validated['periode'],
            'file_sk' => $filePath,
            'status' => PengajuanAktivasi::STATUS_MENUNGGU,
        ]);

        return redirect()
            ->route('aktivasi.status')
            ->with('success', 'Pengajuan aktivasi akun berhasil dikirim! Mohon menunggu verifikasi dari Admin.');
    }

    /**
     * Tampilkan halaman status pengajuan aktivasi terkini milik user.
     */
    public function status(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Ambil pengajuan terakhir milik user beserta relasi ormawa
        $pengajuan = $user->pengajuanAktivasi()
            ->with('ormawa')
            ->latest()
            ->first();

        return view('mahasiswa.aktivasi.status', compact('pengajuan'));
    }
}
