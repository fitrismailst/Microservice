@extends('layouts.app')

@section('title', 'Detail & Pelacakan Kegiatan - SIPENGKO')

@section('header-title', 'Detail & Pelacakan Dokumen Kegiatan')

@section('content')
<div class="space-y-6">

    <!-- Navigasi Kembali -->
    <div class="flex items-center justify-between">
        <a href="{{ route('kegiatan.index') }}" class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-blue-900 transition-colors">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Kegiatan
        </a>
        <span class="text-xs font-semibold text-slate-400">ID Kegiatan #{{ $kegiatan->id }}</span>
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

    <!-- ==========================================
         A. BAGIAN ATAS: DETAIL SINGKAT KEGIATAN & DOWNLOAD DOKUMEN
    =========================================== -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-blue-900 px-6 py-5 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-md text-[11px] font-bold uppercase tracking-wider bg-blue-800 text-orange-300 border border-blue-700 mb-1.5">
                    {{ $kegiatan->ormawa->nama_ormawa ?? 'ORMAWA' }}
                </span>
                <h2 class="text-xl font-bold tracking-tight">{{ $kegiatan->nama_kegiatan }}</h2>
            </div>

            <!-- Tombol Lihat / Download Dokumen (Terbuka di Tab Baru) -->
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                @if(in_array($kegiatan->status, ['APPROVED_FAKULTAS', 'SUBMITTED_TO_BAUAK']))
                    <a href="{{ asset('storage/' . $kegiatan->file_proposal) }}"
                       target="_blank"
                       class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold bg-green-500 hover:bg-green-600 text-white shadow-sm transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Buka Dokumen ACC
                    </a>
                @endif

                <a href="{{ asset('storage/' . $kegiatan->file_proposal) }}"
                   target="_blank"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold bg-blue-800 hover:bg-blue-700 text-blue-100 border border-blue-700 transition-colors">
                    Lihat Proposal (PDF)
                </a>

                <a href="{{ asset('storage/' . $kegiatan->file_rab) }}"
                   target="_blank"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold bg-blue-800 hover:bg-blue-700 text-blue-100 border border-blue-700 transition-colors">
                    Lihat RAB (PDF)
                </a>
            </div>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal Pelaksanaan</p>
                <p class="font-semibold text-slate-800 mt-1">
                    {{ $kegiatan->tanggal_pelaksanaan ? $kegiatan->tanggal_pelaksanaan->format('d M Y') : '-' }}
                </p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pengaju (Pengurus)</p>
                <p class="font-semibold text-slate-800 mt-1">
                    {{ $kegiatan->user->name ?? '-' }}
                </p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status Saat Ini</p>
                <p class="font-bold text-blue-900 mt-1">
                    {{ str_replace('_', ' ', $kegiatan->status) }}
                </p>
            </div>
            <div class="md:col-span-3 pt-4 border-t border-slate-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Deskripsi Kegiatan</p>
                <p class="text-slate-700 mt-1 leading-relaxed">{{ $kegiatan->deskripsi }}</p>
            </div>
        </div>
    </div>

    <!-- ==========================================
         B. BAGIAN TENGAH: VISUAL TRACKING (HORIZONTAL STEPPER / TIMELINE)
    =========================================== -->
    @php
        // Pemetaan urutan tahapan untuk menentukan warna Stepper (Hijau = Selesai, Kuning = Berjalan, Merah = Revisi)
        $statusMap = [
            'DRAFT' => 1,
            'REVIEW_PEMBINA' => 2,
            'REVIEW_DPM' => 3,
            'REVIEW_DEKAN' => 4,
            'APPROVED_FAKULTAS' => 5,
            'SUBMITTED_TO_BAUAK' => 5,
        ];

        $isRevisi = $kegiatan->status === 'REVISI';
        $currentStage = $statusMap[$kegiatan->status] ?? 2;

        // Jika status sedang REVISI, cek dari log terakhir pada tahap mana revisi terjadi
        if ($isRevisi && $kegiatan->logs->isNotEmpty()) {
            $lastBeforeRevisi = $kegiatan->logs->first()->status_sebelumnya;
            $currentStage = $statusMap[$lastBeforeRevisi] ?? 2;
        }

        $steps = [
            1 => ['label' => 'Draft', 'desc' => 'Pengajuan Dibuat'],
            2 => ['label' => 'Pembina', 'desc' => 'Review Pembina'],
            3 => ['label' => 'DPM-F', 'desc' => 'Review DPM-F'],
            4 => ['label' => 'Dekan', 'desc' => 'Persetujuan Dekan'],
            5 => ['label' => 'Selesai', 'desc' => 'ACC Fakultas / BAUAK'],
        ];
    @endphp

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-8">
            <div>
                <h3 class="text-base font-bold text-slate-800">Pelacakan Tahapan Verifikasi (Visual Tracking)</h3>
                <p class="text-xs text-slate-500 mt-0.5">Alur persetujuan dokumen dari pengajuan hingga disetujui tingkat fakultas</p>
            </div>

            <!-- Legend Warna Stepper -->
            <div class="flex items-center space-x-4 text-xs font-medium text-slate-600">
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-green-500 mr-1.5"></span>Selesai</span>
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-yellow-400 mr-1.5"></span>Sedang Berjalan</span>
                <span class="flex items-center"><span class="w-2.5 h-2.5 rounded-full bg-red-500 mr-1.5"></span>Revisi / Ditolak</span>
            </div>
        </div>

        <!-- Horizontal Stepper -->
        <div class="relative">
            <div class="grid grid-cols-1 sm:grid-cols-5 gap-4">
                @foreach($steps as $stepNumber => $stepInfo)
                    @php
                        $isCompleted = ($stepNumber < $currentStage) || ($currentStage === 5 && in_array($kegiatan->status, ['APPROVED_FAKULTAS', 'SUBMITTED_TO_BAUAK']));
                        $isCurrent = ($stepNumber === $currentStage) && !in_array($kegiatan->status, ['APPROVED_FAKULTAS', 'SUBMITTED_TO_BAUAK']);

                        if ($isCompleted) {
                            $circleClass = 'bg-green-500 text-white ring-4 ring-green-100';
                            $titleClass = 'text-green-700 font-bold';
                            $cardBorder = 'border-green-200 bg-green-50/40';
                        } elseif ($isCurrent && $isRevisi) {
                            $circleClass = 'bg-red-500 text-white ring-4 ring-red-100';
                            $titleClass = 'text-red-700 font-bold';
                            $cardBorder = 'border-red-300 bg-red-50/50';
                        } elseif ($isCurrent) {
                            $circleClass = 'bg-yellow-400 text-slate-900 ring-4 ring-yellow-100';
                            $titleClass = 'text-yellow-700 font-bold';
                            $cardBorder = 'border-yellow-300 bg-yellow-50/50';
                        } else {
                            $circleClass = 'bg-slate-200 text-slate-500';
                            $titleClass = 'text-slate-500 font-semibold';
                            $cardBorder = 'border-slate-200 bg-slate-50/40';
                        }
                    @endphp

                    <div class="rounded-xl border {{ $cardBorder }} p-4 flex sm:flex-col items-center sm:text-center gap-3.5 transition-all">
                        <!-- Step Circle Icon -->
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm shrink-0 {{ $circleClass }}">
                            @if($isCompleted)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                </svg>
                            @elseif($isCurrent && $isRevisi)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            @else
                                {{ $stepNumber }}
                            @endif
                        </div>

                        <!-- Step Label -->
                        <div>
                            <p class="text-sm {{ $titleClass }}">{{ $stepInfo['label'] }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">{{ $stepInfo['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- ==========================================
         C. BAGIAN BAWAH: LOG TABLE (RIWAYAT PROSES & TIMESTAMPS)
    =========================================== -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-blue-900 px-6 py-4 text-white flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold tracking-wide">Riwayat Proses &amp; Log Pengajuan</h3>
                <p class="text-xs text-blue-200">Catatan aktivitas verifikator lengkap dengan stempel waktu (timestamps)</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3.5">Waktu</th>
                        <th class="px-6 py-3.5">Aktor (Verifikator)</th>
                        <th class="px-6 py-3.5">Perubahan Status</th>
                        <th class="px-6 py-3.5">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($kegiatan->logs as $log)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- Waktu (Timestamp) -->
                            <td class="px-6 py-4 whitespace-nowrap text-xs font-semibold text-slate-600">
                                {{ $log->created_at ? $log->created_at->format('d M Y H:i') : '-' }}
                            </td>

                            <!-- Aktor (Nama Verifikator) -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="font-semibold text-slate-800">{{ $log->user->name ?? '-' }}</p>
                                <span class="text-[11px] font-medium uppercase text-slate-400">
                                    Role: {{ $log->user->role ?? '-' }}
                                </span>
                            </td>

                            <!-- Perubahan Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="inline-flex items-center space-x-2 text-xs font-bold">
                                    <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $log->status_sebelumnya ?? 'AWAL' }}
                                    </span>
                                    <span class="text-slate-400">➔</span>
                                    <span class="px-2.5 py-1 rounded-md {{ $log->status_baru === 'REVISI' ? 'bg-red-100 text-red-800 border border-red-200' : 'bg-blue-50 text-blue-900 border border-blue-200' }}">
                                        {{ $log->status_baru }}
                                    </span>
                                </div>
                            </td>

                            <!-- Catatan -->
                            <td class="px-6 py-4 text-slate-700 leading-relaxed">
                                {{ $log->catatan ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-slate-500 text-xs">
                                Belum ada log riwayat proses untuk kegiatan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
