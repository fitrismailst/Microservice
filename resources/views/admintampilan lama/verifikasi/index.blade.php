@extends('layouts.app')

@section('title', 'Verifikasi Aktivasi Akun - Admin SIPENGKO')

@section('header-title', 'Modul Verifikasi Aktivasi Pengurus ORMAWA')

@section('content')
<div class="space-y-6">

    <!-- Notifikasi Sukses -->
    @if(session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 flex items-start space-x-3 text-emerald-800 shadow-sm">
            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Notifikasi Error Validasi -->
    @if($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700 shadow-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Card Tabel Antrean Verifikasi -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

        <!-- Header Card (Navy Blue) -->
        <div class="bg-blue-900 px-6 py-5 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold tracking-wide">
                    Antrean Verifikasi Aktivasi Pengurus ORMAWA
                </h2>
                <p class="text-xs text-blue-200 mt-0.5">
                    Daftar pengajuan berstatus <span class="font-semibold text-orange-300">Menunggu</span>. Periksa keabsahan dokumen SK sebelum menyetujui atau menolak.
                </p>
            </div>
            <span class="inline-flex items-center self-start sm:self-auto px-3.5 py-1.5 rounded-xl text-xs font-bold bg-blue-800 text-blue-100 border border-blue-700">
                Total Antrean: {{ $antrean->count() }} Pengajuan
            </span>
        </div>

        <!-- Tabel Responsif -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3.5">Nama Mahasiswa</th>
                        <th class="px-6 py-3.5">ORMAWA</th>
                        <th class="px-6 py-3.5">Jabatan</th>
                        <th class="px-6 py-3.5">File SK</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm align-top">
                    @forelse($antrean as $item)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- Kolom 1: Nama Mahasiswa -->
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800">{{ $item->user->name ?? '-' }}</p>
                                <p class="text-xs text-slate-500">NIM: {{ $item->user->nim ?? '-' }}</p>
                                <p class="text-xs text-slate-400">{{ $item->user->email ?? '-' }}</p>
                            </td>

                            <!-- Kolom 2: ORMAWA -->
                            <td class="px-6 py-4">
                                <span class="font-semibold text-blue-900">
                                    {{ $item->ormawa->nama_ormawa ?? '-' }}
                                </span>
                            </td>

                            <!-- Kolom 3: Jabatan & Periode -->
                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-800">{{ $item->jabatan }}</p>
                                <p class="text-xs text-slate-500">Periode: {{ $item->periode }}</p>
                            </td>

                            <!-- Kolom 4: File SK (PDF) -->
                            <td class="px-6 py-4">
                                @if($item->file_sk)
                                    <a href="{{ asset('storage/' . $item->file_sk) }}"
                                       target="_blank"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-50 text-blue-900 hover:bg-blue-100 border border-blue-200 transition-colors">
                                        <svg class="w-4 h-4 mr-1.5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        Buka PDF SK
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400 italic">Tidak ada file</span>
                                @endif
                            </td>

                            <!-- Kolom 5: Status -->
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <!-- Kolom 6: Aksi (Form Inline Setujui & Tolak + Catatan Revisi) -->
                            <td class="px-6 py-4">
                                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-2">

                                    <!-- Form Inline 1: Tombol Setujui (Hijau) -->
                                    <form action="{{ route('admin.verifikasi.update', $item->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="disetujui">
                                        <button type="submit"
                                                onclick="return confirm('Setujui pengajuan ini dan aktifkan akun mahasiswa sebagai Pengurus ORMAWA?')"
                                                class="w-full sm:w-auto inline-flex items-center justify-center px-3.5 py-2 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm transition-colors">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Setujui
                                        </button>
                                    </form>

                                    <!-- Form Inline 2: Input Catatan & Tombol Tolak (Merah) -->
                                    <form action="{{ route('admin.verifikasi.update', $item->id) }}" method="POST" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="ditolak">
                                        <input type="text"
                                               name="catatan_admin"
                                               placeholder="Catatan revisi/alasan tolak..."
                                               required
                                               class="w-44 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs text-slate-800 placeholder:text-slate-400 focus:border-red-500 focus:ring-1 focus:ring-red-500 focus:outline-none">
                                        <button type="submit"
                                                onclick="return confirm('Tolak pengajuan aktivasi ini?')"
                                                class="inline-flex items-center justify-center px-3.5 py-2 rounded-lg text-xs font-semibold bg-red-600 hover:bg-red-700 text-white shadow-sm transition-colors shrink-0">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Tolak
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-700">Tidak Ada Antrean Verifikasi</p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Seluruh pengajuan aktivasi akun pengurus ORMAWA telah selesai diverifikasi.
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
