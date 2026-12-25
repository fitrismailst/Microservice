@extends('layouts.app')

@section('title', 'Buat Usulan Kegiatan - SIPENGKO')

@section('header-title', 'Formulir Pengajuan Kegiatan ORMAWA')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Navigasi Kembali ke Dashboard -->
    <div class="flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-blue-900 transition-colors">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Dashboard
        </a>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-900 border border-blue-200">
            ORMAWA: {{ Auth::user()->ormawa->nama_ormawa ?? 'Pengurus Aktif' }}
        </span>
    </div>

    <!-- Card Form Pengajuan Kegiatan -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

        <!-- Card Header -->
        <div class="bg-blue-900 px-6 py-5 text-white border-b border-blue-800">
            <h2 class="text-lg font-bold tracking-wide">
                Buat Usulan Kegiatan Baru
            </h2>
            <p class="text-xs text-blue-200 mt-1">
                Lengkapi informasi pelaksanaan kegiatan serta unggah berkas Proposal dan RAB dalam format PDF.
            </p>
        </div>

        <!-- Form Body -->
        <form action="{{ route('kegiatan.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
            @csrf

            <!-- Field 1: Nama Kegiatan -->
            <div>
                <label for="nama_kegiatan" class="block text-sm font-semibold text-slate-700 mb-2">
                    Nama Kegiatan <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="nama_kegiatan"
                       name="nama_kegiatan"
                       value="{{ old('nama_kegiatan') }}"
                       required
                       placeholder="Contoh: Seminar Nasional Teknologi & Inovasi 2026"
                       class="w-full rounded-xl border {{ $errors->has('nama_kegiatan') ? 'border-red-500 bg-red-50/30' : 'border-slate-300 bg-white' }} px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 focus:outline-none transition">
                @error('nama_kegiatan')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Field 2: Tanggal Pelaksanaan -->
            <div>
                <label for="tanggal_pelaksanaan" class="block text-sm font-semibold text-slate-700 mb-2">
                    Tanggal Pelaksanaan <span class="text-red-500">*</span>
                </label>
                <input type="date"
                       id="tanggal_pelaksanaan"
                       name="tanggal_pelaksanaan"
                       value="{{ old('tanggal_pelaksanaan') }}"
                       required
                       class="w-full sm:w-64 rounded-xl border {{ $errors->has('tanggal_pelaksanaan') ? 'border-red-500 bg-red-50/30' : 'border-slate-300 bg-white' }} px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 focus:outline-none transition">
                @error('tanggal_pelaksanaan')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Field 3: Keterangan / Deskripsi -->
            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-slate-700 mb-2">
                    Keterangan / Deskripsi Kegiatan <span class="text-red-500">*</span>
                </label>
                <textarea id="deskripsi"
                          name="deskripsi"
                          rows="4"
                          required
                          placeholder="Tuliskan deskripsi singkat mengenai tujuan, sasaran peserta, dan gambaran umum kegiatan..."
                          class="w-full rounded-xl border {{ $errors->has('deskripsi') ? 'border-red-500 bg-red-50/30' : 'border-slate-300 bg-white' }} px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 focus:outline-none transition">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Grid Field 4 & 5: Upload Proposal & Upload RAB -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                <!-- Field 4: Upload Proposal (PDF) -->
                <div>
                    <label for="file_proposal" class="block text-sm font-semibold text-slate-700 mb-2">
                        Upload Dokumen Proposal (.PDF) <span class="text-red-500">*</span>
                    </label>
                    <div class="rounded-xl border-2 border-dashed {{ $errors->has('file_proposal') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-slate-50/60 hover:bg-slate-50' }} p-4 transition">
                        <input type="file"
                               id="file_proposal"
                               name="file_proposal"
                               accept=".pdf"
                               required
                               class="block w-full text-xs text-slate-600
                                      file:mr-3 file:py-2 file:px-3.5
                                      file:rounded-lg file:border-0
                                      file:text-xs file:font-semibold
                                      file:bg-blue-900 file:text-white
                                      hover:file:bg-blue-800 file:cursor-pointer cursor-pointer">
                        <p class="mt-2 text-[11px] text-slate-500">
                            Format wajib <span class="font-semibold text-slate-700">.PDF</span> (Maks. 5MB).
                        </p>
                    </div>
                    @error('file_proposal')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Field 5: Upload RAB (PDF) -->
                <div>
                    <label for="file_rab" class="block text-sm font-semibold text-slate-700 mb-2">
                        Upload Dokumen RAB (.PDF) <span class="text-red-500">*</span>
                    </label>
                    <div class="rounded-xl border-2 border-dashed {{ $errors->has('file_rab') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-slate-50/60 hover:bg-slate-50' }} p-4 transition">
                        <input type="file"
                               id="file_rab"
                               name="file_rab"
                               accept=".pdf"
                               required
                               class="block w-full text-xs text-slate-600
                                      file:mr-3 file:py-2 file:px-3.5
                                      file:rounded-lg file:border-0
                                      file:text-xs file:font-semibold
                                      file:bg-blue-900 file:text-white
                                      hover:file:bg-blue-800 file:cursor-pointer cursor-pointer">
                        <p class="mt-2 text-[11px] text-slate-500">
                            Format wajib <span class="font-semibold text-slate-700">.PDF</span> (Maks. 5MB).
                        </p>
                    </div>
                    @error('file_rab')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Form Footer & Tombol Submit -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('dashboard') }}"
                   class="px-5 py-2.5 rounded-xl text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center px-6 py-2.5 rounded-xl text-sm font-semibold bg-orange-500 hover:bg-orange-600 text-white shadow-sm hover:shadow transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                    <svg class="w-4 h-4 mr-2 -ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                    Ajukan Usulan Kegiatan
                </button>
            </div>
        </form>

    </div>

</div>
@endsection
