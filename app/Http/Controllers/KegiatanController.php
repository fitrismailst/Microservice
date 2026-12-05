<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\KegiatanLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    /**
     * Tampilkan daftar riwayat & pelacakan pengajuan kegiatan berdasarkan ormawa_id pengurus.
     */
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $kegiatans = Kegiatan::with(['ormawa', 'user'])
            ->where('ormawa_id', $user->ormawa_id)
            ->latest()
            ->get();

        return view('mahasiswa.kegiatan.index', compact('kegiatans'));
    }

    /**
     * Tampilkan halaman formulir pengajuan kegiatan baru untuk Pengurus ORMAWA.
     */
    public function create(): View
    {
        return view('mahasiswa.kegiatan.create');
    }

    /**
     * Proses penyimpanan usulan kegiatan baru beserta pencatatan log awal.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'tanggal_pelaksanaan' => ['required', 'date'],
            'deskripsi' => ['required', 'string'],
            'file_proposal' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'file_rab' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'tanggal_pelaksanaan.required' => 'Tanggal pelaksanaan wajib dipilih.',
            'deskripsi.required' => 'Deskripsi kegiatan wajib diisi.',
            'file_proposal.required' => 'Dokumen Proposal (.PDF) wajib diunggah.',
            'file_proposal.mimes' => 'Dokumen Proposal harus berformat PDF.',
            'file_rab.required' => 'Dokumen RAB (.PDF) wajib diunggah.',
            'file_rab.mimes' => 'Dokumen RAB harus berformat PDF.',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $kegiatan = DB::transaction(function () use ($request, $validated, $user) {
            $proposalPath = $request->file('file_proposal')->store('uploads/dokumen', 'public');
            $rabPath = $request->file('file_rab')->store('uploads/dokumen', 'public');

            $newKegiatan = Kegiatan::create([
                'ormawa_id' => $user->ormawa_id,
                'user_id' => $user->id,
                'nama_kegiatan' => $validated['nama_kegiatan'],
                'tanggal_pelaksanaan' => $validated['tanggal_pelaksanaan'],
                'deskripsi' => $validated['deskripsi'],
                'file_proposal' => $proposalPath,
                'file_rab' => $rabPath,
                'status' => Kegiatan::STATUS_REVIEW_PEMBINA,
            ]);

            // Catat log awal di tabel kegiatan_logs
            KegiatanLog::create([
                'kegiatan_id' => $newKegiatan->id,
                'user_id' => $user->id,
                'status_sebelumnya' => Kegiatan::STATUS_DRAFT,
                'status_baru' => Kegiatan::STATUS_REVIEW_PEMBINA,
                'catatan' => 'Usulan kegiatan beserta dokumen Proposal & RAB berhasil diajukan oleh Pengurus ORMAWA.',
            ]);

            return $newKegiatan;
        });

        return redirect()
            ->route('kegiatan.show', $kegiatan->id)
            ->with('success', 'Usulan kegiatan berhasil dikirim dan sedang dalam tahap peninjauan Pembina.');
    }

    /**
     * Tampilkan detail kegiatan beserta visual tracking stepper dan tabel log riwayat proses.
     */
    public function show(int|string $id): View
    {
        $kegiatan = Kegiatan::with([
            'ormawa',
            'user',
            'logs' => fn ($query) => $query->with('user')->latest(),
        ])->findOrFail($id);

        return view('mahasiswa.kegiatan.show', compact('kegiatan'));
    }
}
