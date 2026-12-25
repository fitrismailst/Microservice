@extends('layouts.app')

@section('title', 'Riwayat & Pelacakan Kegiatan - SIPENGKO')

@section('header-title', 'Riwayat & Pelacakan Pengajuan Kegiatan')

@section('content')
<div class="space-y-6">

    <!-- Top Bar: Navigasi & Tombol Buat Usulan -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Daftar Pengajuan Kegiatan {{ Auth::user()->ormawa->nama_ormawa ?? 'ORMAWA' }}
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Pantau status verifikasi berjenjang dan riwayat log dari setiap usulan kegiatan organisasi Anda.
            </p>
        </div>
        <div class="shrink-0">
            <a href="{{ route('kegiatan.create') }}"
               class="inline-flex items-center px-5 py-2.5 rounded-xl text-sm font-semibold bg-orange-500 hover:bg-orange-600 text-white shadow-sm transition-colors">
                <svg class="w-4 h-4 mr-2 -ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Buat Usulan Baru
            </a>
        </div>
    </div>

    <!-- Card Tabel Daftar Kegiatan -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-blue-900 px-6 py-4 text-white flex items-center justify-between">
            <span class="text-sm font-bold tracking-wide">Riwayat Pengajuan Dokumen Kegiatan</span>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-800 text-blue-100 border border-blue-700">
                Total: {{ $kegiatans->count() }} Kegiatan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3.5">Nama Kegiatan</th>
                        <th class="px-6 py-3.5">Tanggal Pelaksanaan</th>
                        <th class="px-6 py-3.5">Status Saat Ini</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($kegiatans as $item)
                        @php
                            $badgeClass = match($item->status) {
                                'DRAFT' => 'bg-slate-100 text-slate-700 border-slate-200',
                                'REVIEW_PEMBINA', 'REVIEW_DPM', 'REVIEW_DEKAN' => 'bg-amber-100 text-amber-800 border-amber-200',
                                'APPROVED_FAKULTAS', 'SUBMITTED_TO_BAUAK' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'REVISI' => 'bg-red-100 text-red-800 border-red-200',
                                default => 'bg-blue-100 text-blue-800 border-blue-200',
                            };

                            $dotClass = match($item->status) {
                                'DRAFT' => 'bg-slate-400',
                                'REVIEW_PEMBINA', 'REVIEW_DPM', 'REVIEW_DEKAN' => 'bg-amber-500',
                                'APPROVED_FAKULTAS', 'SUBMITTED_TO_BAUAK' => 'bg-emerald-500',
                                'REVISI' => 'bg-red-500',
                                default => 'bg-blue-500',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- Nama Kegiatan -->
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-800">{{ $item->nama_kegiatan }}</p>
                                <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $item->deskripsi }}</p>
                            </td>

                            <!-- Tanggal Pelaksanaan -->
                            <td class="px-6 py-4 text-slate-700 font-medium whitespace-nowrap">
                                {{ $item->tanggal_pelaksanaan ? $item->tanggal_pelaksanaan->format('d M Y') : '-' }}
                            </td>

                            <!-- Status Saat Ini (Badge Dinamis) -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $badgeClass }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }} mr-1.5"></span>
                                    {{ str_replace('_', ' ', $item->status) }}
                                </span>
                            </td>

                            <!-- Tombol Lacak / Detail -->
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('kegiatan.show', $item->id) }}"
                                   class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-blue-900 hover:bg-blue-800 text-white shadow-sm transition-colors">
                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    Lacak / Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-700">Belum Ada Pengajuan Kegiatan</p>
                                <p class="text-xs text-slate-500 mt-1">
                                    ORMAWA Anda belum memiliki riwayat pengajuan kegiatan. Silakan buat usulan kegiatan baru.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
