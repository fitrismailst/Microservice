@extends('layouts.app')

@section('title', 'Status Aktivasi Pengurus - SIPENGKO')

@section('header-title', 'Status Pengajuan Aktivasi Akun')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Back Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-blue-900 transition-colors">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Dashboard
        </a>
    </div>

    <!-- Flash Message Notification -->
    @if(session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 flex items-start space-x-3 text-emerald-800 shadow-sm">
            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('info'))
        <div class="rounded-xl bg-blue-50 border border-blue-200 p-4 flex items-start space-x-3 text-blue-900 shadow-sm">
            <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            <p class="text-sm font-medium">{{ session('info') }}</p>
        </div>
    @endif

    @if($pengajuan)
        <!-- Visual Status Card / Alert -->
        @if($pengajuan->status === 'menunggu')
            <div class="rounded-2xl bg-amber-50 border border-amber-200 p-6 flex flex-col sm:flex-row sm:items-center gap-4 shadow-sm">
                <div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                    <!-- Ikon Jam / Pending -->
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-200/70 text-amber-800 mb-1">
                        Menunggu Verifikasi
                    </span>
                    <h3 class="text-lg font-bold text-amber-950">
                        Pengajuan Sedang Diverifikasi
                    </h3>
                    <p class="text-sm text-amber-800 mt-0.5">
                        Berkas SK kepengurusan Anda sedang dalam antrean pemeriksaan oleh Admin Kemahasiswaan.
                    </p>
                </div>
            </div>

        @elseif($pengajuan->status === 'disetujui')
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-6 flex flex-col sm:flex-row sm:items-center gap-4 shadow-sm">
                <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                    <!-- Ikon Centang / Approved -->
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-200/70 text-emerald-800 mb-1">
                        Disetujui
                    </span>
                    <h3 class="text-lg font-bold text-emerald-950">
                        Aktivasi Disetujui, Hak akses pengurus telah aktif!
                    </h3>
                    <p class="text-sm text-emerald-800 mt-0.5">
                        Selamat! Akun Anda kini resmi terdaftar sebagai Pengurus ORMAWA dan dapat mengakses fitur pengelolaan kegiatan.
                    </p>
                </div>
            </div>

        @elseif($pengajuan->status === 'ditolak')
            <div class="rounded-2xl bg-red-50 border border-red-200 p-6 space-y-4 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                        <!-- Ikon Silang / Rejected -->
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-red-200/70 text-red-800 mb-1">
                            Ditolak
                        </span>
                        <h3 class="text-lg font-bold text-red-950">
                            Pengajuan Ditolak
                        </h3>
                        <p class="text-sm text-red-800 mt-0.5">
                            Maaf, pengajuan aktivasi akun pengurus Anda belum dapat disetujui.
                        </p>
                    </div>
                    <div class="shrink-0">
                        <a href="{{ route('aktivasi.create') }}"
                           class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-semibold bg-orange-500 hover:bg-orange-600 text-white shadow-sm transition-colors">
                            Ajukan Ulang
                        </a>
                    </div>
                </div>

                @if($pengajuan->catatan_admin)
                    <div class="rounded-xl bg-white/80 border border-red-200 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-700 mb-1">
                            Catatan Admin:
                        </p>
                        <p class="text-sm text-slate-700 leading-relaxed">
                            {{ $pengajuan->catatan_admin }}
                        </p>
                    </div>
                @endif
            </div>
        @endif

        <!-- Detail Pengajuan Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="bg-blue-900 px-6 py-4 text-white flex items-center justify-between">
                <div>
                    <h4 class="text-base font-bold">Rincian Data Pengajuan</h4>
                    <p class="text-xs text-blue-200">Informasi kepengurusan yang Anda ajukan</p>
                </div>
                <span class="text-xs text-blue-200">
                    ID #{{ $pengajuan->id }}
                </span>
            </div>

            <div class="p-6 divide-y divide-slate-100">
                <!-- Nama ORMAWA -->
                <div class="py-3.5 first:pt-0 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Nama ORMAWA
                    </span>
                    <span class="sm:col-span-2 text-sm font-semibold text-slate-800">
                        {{ $pengajuan->ormawa->nama_ormawa ?? '-' }}
                    </span>
                </div>

                <!-- Jabatan -->
                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Jabatan
                    </span>
                    <span class="sm:col-span-2 text-sm font-medium text-slate-800">
                        {{ $pengajuan->jabatan }}
                    </span>
                </div>

                <!-- Periode -->
                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Periode Kepengurusan
                    </span>
                    <span class="sm:col-span-2 text-sm font-medium text-slate-800">
                        {{ $pengajuan->periode }}
                    </span>
                </div>

                <!-- Tanggal Diajukan -->
                <div class="py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Tanggal Pengajuan
                    </span>
                    <span class="sm:col-span-2 text-sm text-slate-600">
                        {{ $pengajuan->created_at ? $pengajuan->created_at->translatedFormat('d F Y, H:i') : '-' }} WIB
                    </span>
                </div>

                <!-- Dokumen SK -->
                <div class="py-3.5 last:pb-0 grid grid-cols-1 sm:grid-cols-3 gap-2 items-center">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Dokumen SK (PDF)
                    </span>
                    <div class="sm:col-span-2">
                        @if($pengajuan->file_sk)
                            <a href="{{ asset('storage/' . $pengajuan->file_sk) }}"
                               target="_blank"
                               class="inline-flex items-center px-3.5 py-2 rounded-lg text-xs font-semibold bg-blue-50 text-blue-900 hover:bg-blue-100 border border-blue-200 transition-colors">
                                <svg class="w-4 h-4 mr-1.5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Lihat Dokumen SK
                            </a>
                        @else
                            <span class="text-sm text-slate-400 italic">Tidak ada file</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    @else
        <!-- Empty State (Jika Belum Pernah Mengajukan) -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 sm:p-12 text-center space-y-4">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-800">Belum Ada Pengajuan Aktivasi</h3>
                <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
                    Anda belum pernah mengirimkan pengajuan aktivasi akun pengurus ORMAWA. Silakan ajukan sekarang dengan melampirkan SK kepengurusan.
                </p>
            </div>
            <div class="pt-2">
                <a href="{{ route('aktivasi.create') }}"
                   class="inline-flex items-center px-6 py-2.5 rounded-xl text-sm font-semibold bg-orange-500 hover:bg-orange-600 text-white shadow-sm transition-colors">
                    Ajukan Aktivasi Sekarang
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
