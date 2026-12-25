@extends('layouts.app')

@section('title', 'Pengajuan Aktivasi Pengurus - SIPENGKO')

@section('header-title', 'Formulir Pengajuan Aktivasi Pengurus')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Breadcrumb / Back Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-slate-600 hover:text-blue-900 transition-colors">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Dashboard
        </a>
        <a href="{{ route('aktivasi.status') }}" class="text-sm font-medium text-blue-900 hover:underline">
            Lihat Status Pengajuan &rarr;
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

        <!-- Card Header (Navy Blue Accent) -->
        <div class="bg-blue-900 px-6 py-5 text-white border-b border-blue-800">
            <h2 class="text-lg font-bold tracking-wide">
                Formulir Aktivasi Akun Pengurus ORMAWA
            </h2>
            <p class="text-xs text-blue-200 mt-1">
                Lengkapi data kepengurusan dan unggah dokumen Surat Keputusan (SK) resmi yang masih berlaku.
            </p>
        </div>

        <!-- Form Body -->
        <form action="{{ route('aktivasi.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
            @csrf

            <!-- Field 1: Pilih ORMAWA -->
            <div>
                <label for="ormawa_id" class="block text-sm font-semibold text-slate-700 mb-2">
                    Pilih ORMAWA <span class="text-red-500">*</span>
                </label>
                <select id="ormawa_id"
                        name="ormawa_id"
                        class="w-full rounded-xl border {{ $errors->has('ormawa_id') ? 'border-red-500 bg-red-50/30' : 'border-slate-300 bg-white' }} px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 focus:outline-none transition">
                    <option value="">-- Pilih Organisasi Mahasiswa --</option>
                    @foreach($ormawas as $ormawa)
                        <option value="{{ $ormawa->id }}" {{ old('ormawa_id') == $ormawa->id ? 'selected' : '' }}>
                            {{ $ormawa->nama_ormawa }}
                        </option>
                    @endforeach
                </select>
                @error('ormawa_id')
                    <p class="mt-1.5 text-xs font-medium text-red-600 flex items-center">
                        <svg class="w-4 h-4 mr-1 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Grid Field 2 & 3: Jabatan & Periode -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Field 2: Jabatan -->
                <div>
                    <label for="jabatan" class="block text-sm font-semibold text-slate-700 mb-2">
                        Jabatan <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="jabatan"
                           name="jabatan"
                           value="{{ old('jabatan') }}"
                           placeholder="Contoh: Ketua Umum, Sekretaris"
                           class="w-full rounded-xl border {{ $errors->has('jabatan') ? 'border-red-500 bg-red-50/30' : 'border-slate-300 bg-white' }} px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 focus:outline-none transition">
                    @error('jabatan')
                        <p class="mt-1.5 text-xs font-medium text-red-600 flex items-center">
                            <svg class="w-4 h-4 mr-1 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Field 3: Periode -->
                <div>
                    <label for="periode" class="block text-sm font-semibold text-slate-700 mb-2">
                        Periode Kepengurusan <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           id="periode"
                           name="periode"
                           value="{{ old('periode') }}"
                           placeholder="Contoh: 2026/2027"
                           class="w-full rounded-xl border {{ $errors->has('periode') ? 'border-red-500 bg-red-50/30' : 'border-slate-300 bg-white' }} px-4 py-2.5 text-sm text-slate-800 shadow-sm focus:border-blue-900 focus:ring-2 focus:ring-blue-900/20 focus:outline-none transition">
                    @error('periode')
                        <p class="mt-1.5 text-xs font-medium text-red-600 flex items-center">
                            <svg class="w-4 h-4 mr-1 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Field 4: Upload Dokumen SK -->
            <div>
                <label for="file_sk" class="block text-sm font-semibold text-slate-700 mb-2">
                    Upload Dokumen SK (PDF) <span class="text-red-500">*</span>
                </label>
                <div class="rounded-xl border-2 border-dashed {{ $errors->has('file_sk') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-slate-50/60 hover:bg-slate-50' }} p-5 transition">
                    <input type="file"
                           id="file_sk"
                           name="file_sk"
                           accept=".pdf"
                           class="block w-full text-sm text-slate-600
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-lg file:border-0
                                  file:text-xs file:font-semibold
                                  file:bg-blue-900 file:text-white
                                  hover:file:bg-blue-800 file:cursor-pointer cursor-pointer">
                    <p class="mt-2 text-xs text-slate-500">
                        Format file yang diterima: <span class="font-semibold text-slate-700">.PDF</span> (Ukuran maksimal: <span class="font-semibold text-slate-700">2 MB</span>).
                    </p>
                </div>
                @error('file_sk')
                    <p class="mt-1.5 text-xs font-medium text-red-600 flex items-center">
                        <svg class="w-4 h-4 mr-1 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Form Footer & Submit Button -->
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
                    Kirim Pengajuan
                </button>
            </div>
        </form>

    </div>

</div>
@endsection
