@extends('layouts.app')

@section('title', 'Dashboard — SIPENGKO')
@section('page_title', 'Dashboard')

@section('content')
    <!-- Loading State -->
    <div id="dashboardLoading" class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-2xs">
        <p class="text-sm text-slate-500">Memuat data akun...</p>
    </div>

    <!-- Konten Dashboard -->
    <div id="dashboardReady" class="hidden space-y-6">

        <!-- 1. Kartu Status Akun -->
        <section id="section-status" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs sm:p-6">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                <div class="min-w-0">
                    <p id="roleSubLabel" class="text-xs font-semibold tracking-wider text-indigo-700 uppercase">
                        Akun Mahasiswa
                    </p>
                    <h2 id="namaUser" class="mt-1 truncate text-lg font-bold text-slate-900 sm:text-xl">Halo, Pengguna</h2>
                    <p id="statusUser" class="mt-1 text-xs text-slate-600 sm:text-sm"></p>
                </div>

                <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2">
                        <p id="metaLabel" class="text-[11px] text-slate-500">NIM</p>
                        <p id="metaValue" class="font-mono text-xs font-semibold text-slate-800 sm:text-sm">-</p>
                    </div>
                    <div id="prodiBox" class="hidden rounded-xl border border-indigo-100 bg-indigo-50/60 px-3.5 py-2">
                        <p class="text-[11px] text-indigo-600">Program Studi</p>
                        <p id="prodiValue" class="text-xs font-semibold text-indigo-900 sm:text-sm">-</p>
                    </div>
                    <button
                        type="button"
                        id="btnRefreshGlobal"
                        class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        Sinkronkan Status
                    </button>
                </div>
            </div>

            <!-- Pemberitahuan Pendaftaran Kepengurusan Mahasiswa Biasa (is_pengurus: false) -->
            <div id="infoMahasiswaBiasa" class="mt-5 hidden rounded-xl border border-amber-200 bg-amber-50/70 p-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p id="calloutTitle" class="text-sm font-semibold text-slate-900">
                        Pemberitahuan Pendaftaran Kepengurusan Ormawa
                    </p>
                    <span id="calloutBadge" class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                        Mahasiswa Biasa
                    </span>
                </div>
                <p id="calloutDesc" class="mt-1.5 text-xs leading-relaxed text-slate-700 sm:text-sm">
                    Untuk mengajukan dan melaksanakan kegiatan Ormawa, wajib melakukan pendaftaran kepengurusan terlebih dahulu dengan mengunggah dokumen <strong>SK Pengurus (PDF)</strong> melalui formulir di bawah ini. Pendaftaran <strong>hanya diperbolehkan bagi Ketua Umum (Ketum) dan Sekretaris</strong> saja. Apabila pendaftar bukan Ketua Umum atau Sekretaris, atau data tidak sesuai dengan SK, maka pengajuan akan <strong>ditolak oleh pihak yang berwenang</strong>.
                </p>

                <!-- Alur Singkat Aktivasi Kepengurusan -->
                <div class="mt-4 grid gap-2.5 sm:grid-cols-3">
                    <div class="rounded-lg border border-slate-200/90 bg-white/90 px-3 py-2.5">
                        <p class="text-[11px] font-bold text-indigo-700">1. Unggah SK Pengurus</p>
                        <p class="mt-0.5 text-[11px] text-slate-600">Pilih Ormawa sesuai Prodi, isi periode &amp; NIM Sekretaris, lalu unggah PDF SK.</p>
                    </div>
                    <div class="rounded-lg border border-slate-200/90 bg-white/90 px-3 py-2.5">
                        <p class="text-[11px] font-bold text-indigo-700">2. Verifikasi Admin FT</p>
                        <p class="mt-0.5 text-[11px] text-slate-600">Admin Kemahasiswaan memeriksa kesesuaian dokumen SK &amp; identitas pengurus.</p>
                    </div>
                    <div class="rounded-lg border border-slate-200/90 bg-white/90 px-3 py-2.5">
                        <p class="text-[11px] font-bold text-indigo-700">3. Ajukan Proposal</p>
                        <p class="mt-0.5 text-[11px] text-slate-600">Setelah SK disetujui, menu pengajuan proposal ke Pembina &amp; Dekan aktif otomatis.</p>
                    </div>
                </div>

                <!-- Pintasan Menu Mahasiswa Biasa -->
                <div class="mt-4 flex flex-wrap items-center gap-2.5">
                    <button
                        type="button"
                        data-jump-mahasiswa-tab="form-sk"
                        class="cursor-pointer rounded-xl bg-indigo-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-indigo-800"
                    >
                        Ajukan SK Pengurus &rarr;
                    </button>
                    <button
                        type="button"
                        data-jump-mahasiswa-tab="riwayat-sk-mhs"
                        class="cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-indigo-700"
                    >
                        Lihat Riwayat Status SK
                    </button>
                </div>
            </div>
        </section>

        <!-- 2. Area Mahasiswa Biasa: Setiap Menu Tampil Terpisah (Tidak Bertumpuk) -->
        <div id="mahasiswaBiasaSection" class="hidden space-y-6">

            <!-- Form Pengajuan SK Pengurus (POST /api/sk/submit) -->
            <section id="section-form-sk" class="hidden">
                <div class="mx-auto max-w-2xl rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Pengajuan SK Pengurus</h3>
                            <p class="mt-1 text-xs text-slate-500">
                                Pilih Ormawa, isi periode kepengurusan, NIM Sekretaris, dan unggah file SK berformat PDF (maks. 2 MB).
                            </p>
                        </div>
                        <button
                            type="button"
                            data-jump-mahasiswa-tab="riwayat-sk-mhs"
                            class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-indigo-700"
                        >
                            Riwayat SK &rarr;
                        </button>
                    </div>

                    <div
                        id="pendingLockBox"
                        class="mt-4 hidden rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs leading-relaxed text-amber-800"
                    >
                        Anda memiliki pengajuan SK yang sedang menunggu verifikasi Admin. Formulir dinonaktifkan sementara.
                    </div>

                    <div
                        id="skSuccessBox"
                        role="status"
                        class="mt-4 hidden rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800"
                    ></div>

                    <div
                        id="skErrorBox"
                        role="alert"
                        class="mt-4 hidden rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700"
                    ></div>

                    <form
                        id="formSkSubmit"
                        action="{{ url('/api/sk/submit') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="mt-5 space-y-4"
                    >
                        @csrf

                        <div>
                            <label for="ormawa_id" class="block text-sm font-medium text-slate-700">Ormawa</label>
                            <select
                                id="ormawa_id"
                                name="ormawa_id"
                                required
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-indigo-700 focus:ring-2 focus:ring-indigo-700/15 disabled:bg-slate-100 disabled:text-slate-500"
                            >
                                <option value="">Memuat daftar Ormawa...</option>
                            </select>
                            <p id="ormawaFilterHint" class="mt-1 hidden text-[11px] text-indigo-700"></p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="periode" class="block text-sm font-medium text-slate-700">Periode Kepengurusan</label>
                                <input
                                    type="text"
                                    id="periode"
                                    name="periode"
                                    maxlength="20"
                                    required
                                    placeholder="Contoh: 2025/2026"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-indigo-700 focus:ring-2 focus:ring-indigo-700/15 disabled:bg-slate-100 disabled:text-slate-500"
                                >
                            </div>

                            <div>
                                <label for="nim_sekretaris" class="block text-sm font-medium text-slate-700">NIM Sekretaris</label>
                                <input
                                    type="text"
                                    id="nim_sekretaris"
                                    name="nim_sekretaris"
                                    maxlength="30"
                                    required
                                    placeholder="Contoh: 2321500008"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-indigo-700 focus:ring-2 focus:ring-indigo-700/15 disabled:bg-slate-100 disabled:text-slate-500"
                                >
                                <p class="mt-1 text-[11px] text-slate-500">NIM Sekretaris sesuai dokumen SK.</p>
                            </div>
                        </div>

                        <div>
                            <label for="file_sk" class="block text-sm font-medium text-slate-700">File SK (PDF)</label>
                            <label
                                for="file_sk"
                                id="pdfDropzone"
                                class="mt-1.5 flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-5 text-center transition hover:border-indigo-600 hover:bg-indigo-50/40"
                            >
                                <span id="pdfFileName" class="text-xs font-semibold text-slate-700">
                                    Pilih dokumen PDF SK Pengurus
                                </span>
                                <span id="pdfFileMeta" class="mt-1 text-[11px] text-slate-500">
                                    Format .pdf, maksimal 2 MB
                                </span>
                                <input
                                    type="file"
                                    id="file_sk"
                                    name="file_sk"
                                    accept="application/pdf,.pdf"
                                    required
                                    class="sr-only"
                                >
                            </label>
                        </div>

                        <button
                            type="submit"
                            id="btnSubmitSk"
                            class="w-full cursor-pointer rounded-xl bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white shadow-2xs transition hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-700 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            Ajukan SK Pengurus
                        </button>
                    </form>
                </div>
            </section>

            <!-- Riwayat & Status Pengajuan SK (GET /api/sk/my-status) -->
            <section id="section-riwayat-sk-mhs" class="hidden">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Riwayat Status Pengajuan SK</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Pantau status verifikasi SK beserta catatan dari Admin Fakultas.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                type="button"
                                data-jump-mahasiswa-tab="form-sk"
                                class="cursor-pointer rounded-xl bg-indigo-700 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-indigo-800"
                            >
                                + Ajukan SK
                            </button>
                            <button
                                type="button"
                                id="btnRefreshSk"
                                class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                Muat Ulang
                            </button>
                        </div>
                    </div>

                    <div id="skHistoryContainer" class="mt-5">
                        <p class="py-6 text-center text-xs text-slate-500">Memuat status SK...</p>
                    </div>
                </div>
            </section>
        </div>

        <!-- 3. Area Pengurus Ormawa Aktif: Setiap Menu Tampil Terpisah (Tidak Bertumpuk) -->
        <div id="pengurusSection" class="hidden space-y-6">
            <!-- Statistik Proposal Ormawa (Tampil di Ringkasan Ormawa) -->
            <section id="section-ormawa-stats" class="hidden space-y-4">
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                        <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Total Proposal</p>
                        <p id="ormawaStatTotal" class="mt-3 text-3xl font-bold text-slate-900">-</p>
                        <button type="button" data-jump-mahasiswa-tab="daftar-proposal" data-jump-ormawa-status="" class="mt-3 cursor-pointer text-xs font-semibold text-indigo-700 hover:underline">Lihat Daftar Proposal &rarr;</button>
                    </article>
                    <article class="rounded-2xl border border-amber-200 bg-white p-5 shadow-2xs">
                        <p class="text-xs font-semibold tracking-wide text-amber-700 uppercase">Diproses</p>
                        <p id="ormawaStatProcess" class="mt-3 text-3xl font-bold text-amber-700">-</p>
                        <button type="button" data-jump-mahasiswa-tab="daftar-proposal" data-jump-ormawa-status="submitted" class="mt-3 cursor-pointer text-xs font-semibold text-indigo-700 hover:underline">Lihat Menunggu Pembina &rarr;</button>
                    </article>
                    <article class="rounded-2xl border border-rose-200 bg-white p-5 shadow-2xs">
                        <p class="text-xs font-semibold tracking-wide text-rose-700 uppercase">Perlu Revisi</p>
                        <p id="ormawaStatRevision" class="mt-3 text-3xl font-bold text-rose-700">-</p>
                        <button type="button" data-jump-mahasiswa-tab="daftar-proposal" data-jump-ormawa-status="revision_pembina" class="mt-3 cursor-pointer text-xs font-semibold text-indigo-700 hover:underline">Tindak Lanjuti Revisi &rarr;</button>
                    </article>
                    <article class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-2xs">
                        <p class="text-xs font-semibold tracking-wide text-emerald-700 uppercase">Disetujui Dekan</p>
                        <p id="ormawaStatApproved" class="mt-3 text-3xl font-bold text-emerald-700">-</p>
                        <button type="button" data-jump-mahasiswa-tab="daftar-proposal" data-jump-ormawa-status="approved_dekan" class="mt-3 cursor-pointer text-xs font-semibold text-indigo-700 hover:underline">Lihat Berkas Final &rarr;</button>
                    </article>
                </div>

                <!-- Aksi Cepat Pengurus Ormawa -->
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-2xs">
                    <div>
                        <p class="text-sm font-bold text-slate-900">Kelola Kegiatan Ormawa</p>
                        <p class="mt-0.5 text-xs text-slate-500">Pilih menu di sidebar atau gunakan pintasan cepat di samping untuk mengajukan atau memantau proposal.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" data-jump-mahasiswa-tab="form-proposal" class="cursor-pointer rounded-xl bg-indigo-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-indigo-800">
                            + Ajukan Proposal Baru
                        </button>
                        <button type="button" data-jump-mahasiswa-tab="daftar-proposal" class="cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-indigo-700">
                            Daftar Proposal
                        </button>
                        <button type="button" data-jump-mahasiswa-tab="riwayat-sk" class="cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-indigo-700">
                            Status SK Pengurus
                        </button>
                    </div>
                </div>
            </section>

            <!-- Form Pengajuan Proposal Baru (POST /api/ormawa/proposals) -->
            <section id="section-form-proposal" class="hidden">
                <div class="mx-auto max-w-2xl rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Ajukan Proposal Kegiatan</h3>
                            <p class="mt-1 text-xs text-slate-500">
                                Proposal akan dikirim ke Pembina (Tahap 1), lalu diteruskan ke Dekan (Tahap 2).
                            </p>
                        </div>
                        <button
                            type="button"
                            data-jump-mahasiswa-tab="daftar-proposal"
                            class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-indigo-700"
                        >
                            Daftar Proposal &rarr;
                        </button>
                    </div>

                    <div
                        id="proposalSuccessBox"
                        role="status"
                        class="mt-4 hidden rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800"
                    ></div>

                    <div
                        id="proposalErrorBox"
                        role="alert"
                        class="mt-4 hidden rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700"
                    ></div>

                    <form
                        id="formProposalSubmit"
                        action="{{ url('/api/ormawa/proposals') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="mt-5 space-y-4"
                    >
                        @csrf

                        <div>
                            <label for="judul_kegiatan" class="block text-sm font-medium text-slate-700">Judul Kegiatan</label>
                            <input
                                type="text"
                                id="judul_kegiatan"
                                name="judul_kegiatan"
                                maxlength="200"
                                required
                                placeholder="Contoh: Seminar Nasional Teknologi 2026"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-indigo-700 focus:ring-2 focus:ring-indigo-700/15"
                            >
                        </div>

                        <div>
                            <label for="deskripsi" class="block text-sm font-medium text-slate-700">Deskripsi Singkat</label>
                            <textarea
                                id="deskripsi"
                                name="deskripsi"
                                rows="3"
                                required
                                placeholder="Jelaskan tujuan, sasaran peserta, dan gambaran kegiatan..."
                                class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-indigo-700 focus:ring-2 focus:ring-indigo-700/15"
                            ></textarea>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="tanggal_pelaksanaan" class="block text-sm font-medium text-slate-700">Tanggal Pelaksanaan</label>
                                <input
                                    type="date"
                                    id="tanggal_pelaksanaan"
                                    name="tanggal_pelaksanaan"
                                    required
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-indigo-700 focus:ring-2 focus:ring-indigo-700/15"
                                >
                            </div>

                            <div>
                                <label for="anggaran" class="block text-sm font-medium text-slate-700">Anggaran (Rp)</label>
                                <input
                                    type="number"
                                    id="anggaran"
                                    name="anggaran"
                                    min="0"
                                    step="1"
                                    required
                                    placeholder="1500000"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-indigo-700 focus:ring-2 focus:ring-indigo-700/15"
                                >
                                <p id="anggaranPreview" class="mt-1 text-[11px] font-medium text-indigo-700">Rp 0</p>
                            </div>
                        </div>

                        <div>
                            <label for="file_proposal" class="block text-sm font-medium text-slate-700">File Proposal (PDF)</label>
                            <label
                                for="file_proposal"
                                class="mt-1.5 flex cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-5 text-center transition hover:border-indigo-600 hover:bg-indigo-50/40"
                            >
                                <span id="proposalFileName" class="text-xs font-semibold text-slate-700">
                                    Pilih dokumen PDF Proposal
                                </span>
                                <span id="proposalFileMeta" class="mt-1 text-[11px] text-slate-500">
                                    Format .pdf, maksimal 5 MB
                                </span>
                                <input
                                    type="file"
                                    id="file_proposal"
                                    name="file_proposal"
                                    accept="application/pdf,.pdf"
                                    required
                                    class="sr-only"
                                >
                            </label>
                        </div>

                        <button
                            type="submit"
                            id="btnSubmitProposal"
                            class="w-full cursor-pointer rounded-xl bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white shadow-2xs transition hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-700 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            Ajukan Proposal ke Pembina
                        </button>
                    </form>
                </div>
            </section>

            <!-- Daftar Proposal Ormawa (GET /api/ormawa/proposals) -->
            <section id="section-daftar-proposal" class="hidden">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Daftar Proposal Ormawa</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Pantau status persetujuan, unggah revisi, atau unduh berkas final BAUAK.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                type="button"
                                data-jump-mahasiswa-tab="form-proposal"
                                class="cursor-pointer rounded-xl bg-indigo-700 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-indigo-800"
                            >
                                + Ajukan Proposal
                            </button>
                            <button
                                type="button"
                                id="btnRefreshOrmawaProposals"
                                class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                Muat Ulang
                            </button>
                        </div>
                    </div>

                    <p id="ormawaProposalActionMsg" role="status" class="mt-4 hidden rounded-xl border px-4 py-3 text-xs"></p>

                    <div class="mt-4 grid gap-3 sm:grid-cols-[minmax(0,1fr)_13rem_auto]">
                        <label class="sr-only" for="ormawaProposalSearch">Cari proposal</label>
                        <input
                            id="ormawaProposalSearch"
                            type="search"
                            placeholder="Cari judul kegiatan..."
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15 sm:text-sm"
                        >
                        <label class="sr-only" for="ormawaProposalFilter">Filter status proposal</label>
                        <select
                            id="ormawaProposalFilter"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs text-slate-800 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15 sm:text-sm"
                        >
                            <option value="">Semua status</option>
                            <option value="submitted">Menunggu Pembina</option>
                            <option value="revision_pembina">Revisi Pembina</option>
                            <option value="approved_pembina">Menunggu Dekan</option>
                            <option value="revision_dekan">Revisi Dekan</option>
                            <option value="approved_dekan">Disetujui Dekan</option>
                            <option value="rejected">Ditolak</option>
                        </select>
                        <p id="ormawaProposalResultCount" class="self-center text-xs whitespace-nowrap text-slate-500"></p>
                    </div>

                    <div id="ormawaProposalsContainer" class="mt-5">
                        <p class="py-6 text-center text-xs text-slate-500">Memuat daftar proposal...</p>
                    </div>
                </div>
            </section>

            <!-- Riwayat SK Kepengurusan -->
            <section id="section-riwayat-sk" class="hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Status SK Kepengurusan</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Dokumen SK Pengurus aktif dan riwayat verifikasi Admin Fakultas.</p>
                    </div>
                </div>
                <div id="pengurusSkContainer" class="mt-4"></div>
            </section>
        </div>

        <!-- 4. Area Admin: Ringkasan & Verifikasi SK -->
        <section id="section-admin-summary" class="hidden space-y-5">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Dashboard Admin</h2>
                <p class="mt-1 text-sm text-slate-500">Ringkasan data SK pengurus, Ormawa, staf, dan proposal kegiatan.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Total Pengajuan SK</p>
                    <p id="adminSkTotal" class="mt-3 text-3xl font-bold text-slate-900">-</p>
                    <button type="button" data-jump-admin-tab="verifikasi-sk" class="mt-3 cursor-pointer text-xs font-semibold text-indigo-700 hover:underline">Lihat Semua SK &rarr;</button>
                </article>
                <article class="rounded-2xl border border-amber-200 bg-white p-5 shadow-2xs">
                    <p class="text-xs font-semibold tracking-wide text-amber-700 uppercase">SK Menunggu Verifikasi</p>
                    <p id="adminSkPending" class="mt-3 text-3xl font-bold text-amber-700">-</p>
                    <button type="button" data-jump-admin-tab="verifikasi-sk" data-jump-sk-status="pending" class="mt-3 cursor-pointer text-xs font-semibold text-indigo-700 hover:underline">Verifikasi Sekarang &rarr;</button>
                </article>
                <article class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-2xs">
                    <p class="text-xs font-semibold tracking-wide text-emerald-700 uppercase">SK Aktif (Approved)</p>
                    <p id="adminSkActive" class="mt-3 text-3xl font-bold text-emerald-700">-</p>
                    <button type="button" data-jump-admin-tab="verifikasi-sk" data-jump-sk-status="approved" class="mt-3 cursor-pointer text-xs font-semibold text-indigo-700 hover:underline">Lihat SK Aktif &rarr;</button>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">SK Ditolak / Dicabut</p>
                    <p id="adminSkInactive" class="mt-3 text-3xl font-bold text-slate-700">-</p>
                    <span class="mt-3 inline-block text-xs text-slate-400">Riwayat nonaktif</span>
                </article>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Ormawa Aktif</p>
                    <p id="adminStatOrmawaActive" class="mt-3 text-3xl font-bold text-indigo-700">-</p>
                    <button type="button" data-jump-admin-tab="ormawa" class="mt-3 cursor-pointer text-xs font-semibold text-indigo-700 hover:underline">Kelola Data Ormawa &rarr;</button>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Pembina &amp; Dekan Aktif</p>
                    <p id="adminStatStaffActive" class="mt-3 text-3xl font-bold text-slate-900">-</p>
                    <button type="button" data-jump-admin-tab="staff" class="mt-3 cursor-pointer text-xs font-semibold text-indigo-700 hover:underline">Kelola Staf &amp; Pembina &rarr;</button>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Total Proposal</p>
                    <p id="adminStatProposalTotal" class="mt-3 text-3xl font-bold text-slate-900">-</p>
                    <button type="button" data-jump-admin-tab="proposals" class="mt-3 cursor-pointer text-xs font-semibold text-indigo-700 hover:underline">Pantau Proposal &rarr;</button>
                </article>
                <article class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-2xs">
                    <p class="text-xs font-semibold tracking-wide text-emerald-700 uppercase">Proposal Disetujui Dekan</p>
                    <p id="adminStatProposalApproved" class="mt-3 text-3xl font-bold text-emerald-700">-</p>
                    <button type="button" data-jump-admin-tab="proposals" data-jump-proposal-status="approved_dekan" class="mt-3 cursor-pointer text-xs font-semibold text-indigo-700 hover:underline">Lihat Proposal Disetujui &rarr;</button>
                </article>
            </div>
        </section>

        <section id="section-verifikasi-sk" class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
            <div class="flex flex-col justify-between gap-3 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Manajemen Verifikasi SK Pengurus</h2>
                    <p class="mt-1 text-xs text-slate-500">Cari pengajuan, tinjau PDF, lalu ubah status dan catatan Admin.</p>
                </div>
                <button
                    type="button"
                    id="btnRefreshAdminSk"
                    class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60"
                >
                    Muat Ulang
                </button>
            </div>
            <div class="px-5 py-4 sm:px-6">
                <p id="adminSkMessage" role="status" class="mb-4 hidden rounded-xl border px-4 py-3 text-sm"></p>
                <div class="mb-4 grid gap-3 sm:grid-cols-[minmax(0,1fr)_13rem_auto]">
                    <label class="sr-only" for="adminSkSearch">Cari SK</label>
                    <input
                        id="adminSkSearch"
                        type="search"
                        placeholder="Cari nama, NIM pengaju/sekretaris, Ormawa, atau periode..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                    <label class="sr-only" for="adminSkStatusFilter">Filter status SK</label>
                    <select
                        id="adminSkStatusFilter"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                        <option value="">Semua status</option>
                        <option value="pending">Pending (Menunggu)</option>
                        <option value="approved">Approved (Disetujui)</option>
                        <option value="rejected">Rejected (Ditolak)</option>
                        <option value="revoked">Revoked (Dicabut)</option>
                    </select>
                    <p id="adminSkResultCount" class="self-center text-xs whitespace-nowrap text-slate-500"></p>
                </div>
                <div id="adminSkList" class="overflow-x-auto">
                    <p class="py-8 text-center text-sm text-slate-500">Memuat daftar SK...</p>
                </div>
            </div>
        </section>

        @include('admin.partials.ormawa-section')
        @include('admin.partials.staff-section')
        @include('admin.partials.proposals-section')

        <!-- 4E. Ringkasan Informasi Akun khusus Staf (Pembina / Dekan) agar berbeda dengan halaman Review Proposal -->
        <section id="section-staff-account-overview" class="hidden space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <article id="staffOverviewPembinaCard" class="hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold tracking-wide text-amber-700 uppercase">Pembina Ormawa &bull; Tahap 1</p>
                            <p class="mt-2 text-3xl font-bold text-slate-900"><span id="staffOverviewPembinaQueue">0</span> <span class="text-sm font-medium text-slate-500">proposal menunggu review</span></p>
                            <p class="mt-1 text-xs text-slate-500">Total riwayat telah direview: <strong id="staffOverviewPembinaHistory" class="text-slate-800">0</strong> proposal</p>
                        </div>
                    </div>
                    <p class="mt-3 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs leading-relaxed text-slate-600">
                        Tugas Tahap 1: Meninjau kelayakan proposal dari Ormawa binaan, memberikan catatan revisi/penolakan, atau menyetujui dengan mengunggah berkas PDF bertanda tangan Pembina untuk diteruskan ke Dekan.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <button type="button" data-jump-staff-tab="pembina-review" class="cursor-pointer rounded-xl bg-indigo-700 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-indigo-800">Buka Review Proposal</button>
                        <button type="button" data-jump-staff-tab="pembina-history" class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-indigo-700">Lihat Riwayat Review</button>
                    </div>
                </article>

                <article id="staffOverviewDekanCard" class="hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold tracking-wide text-indigo-700 uppercase">Dekan Fakultas &bull; Tahap 2</p>
                            <p class="mt-2 text-3xl font-bold text-slate-900"><span id="staffOverviewDekanQueue">0</span> <span class="text-sm font-medium text-slate-500">proposal menunggu review</span></p>
                            <p class="mt-1 text-xs text-slate-500">Total riwayat telah direview: <strong id="staffOverviewDekanHistory" class="text-slate-800">0</strong> proposal</p>
                        </div>
                    </div>
                    <p class="mt-3 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs leading-relaxed text-slate-600">
                        Tugas Tahap 2: Meninjau proposal yang telah disetujui Pembina beserta dokumen bertanda tangan Pembina, lalu menerbitkan berkas PDF Disposisi Final untuk pencairan/pelaksanaan BAUAK.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <button type="button" data-jump-staff-tab="dekan-review" class="cursor-pointer rounded-xl bg-indigo-700 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-indigo-800">Buka Review Proposal</button>
                        <button type="button" data-jump-staff-tab="dekan-history" class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-indigo-700">Lihat Riwayat Review</button>
                    </div>
                </article>
            </div>
        </section>

        <!-- 5. Area Pembina (Tahap 1): GET /api/pembina/proposals & POST /api/pembina/proposals/{id}/review -->
        <section id="section-pembina-proposals" class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
            <div class="flex flex-col justify-between gap-3 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base font-bold text-slate-900">Review Proposal Pembina (Tahap 1)</h2>
                        <span id="pembinaQueueBadge" class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20">0 menunggu</span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500">Tinjau proposal dari Ormawa binaan Anda. Saat menyetujui, unggah proposal PDF yang telah ditandatangani Pembina untuk diteruskan ke Dekan.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex rounded-xl bg-slate-100 p-1">
                        <button type="button" data-jump-staff-tab="pembina-review" class="cursor-pointer rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-indigo-700 shadow-2xs ring-1 ring-slate-200/80">Antrian</button>
                        <button type="button" data-jump-staff-tab="pembina-history" class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:text-slate-900">Riwayat</button>
                    </div>
                    <button
                        type="button"
                        id="btnRefreshPembina"
                        class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        Muat Ulang
                    </button>
                </div>
            </div>
            <div class="px-5 py-4 sm:px-6">
                <p id="pembinaMessage" role="status" class="mb-4 hidden rounded-xl border px-4 py-3 text-sm"></p>
                <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <label class="sr-only" for="pembinaSearch">Cari proposal pembina</label>
                    <input
                        id="pembinaSearch"
                        type="search"
                        placeholder="Cari judul kegiatan, Ormawa, atau NIM pengaju..."
                        class="w-full max-w-md rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                    <p id="pembinaResultCount" class="text-xs text-slate-500"></p>
                </div>
                <div id="pembinaProposalsList">
                    <p class="py-8 text-center text-sm text-slate-500">Memuat antrian proposal...</p>
                </div>
            </div>
        </section>

        <!-- 5B. Riwayat Proposal Pembina -->
        <section id="section-pembina-history" class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
            <div class="flex flex-col justify-between gap-3 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base font-bold text-slate-900">Riwayat Review Pembina</h2>
                        <span id="pembinaHistoryCountBadge" class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">0 riwayat</span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500">Daftar proposal yang telah disetujui, diminta revisi, atau ditolak oleh Pembina.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex rounded-xl bg-slate-100 p-1">
                        <button type="button" data-jump-staff-tab="pembina-review" class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:text-slate-900">Antrian</button>
                        <button type="button" data-jump-staff-tab="pembina-history" class="cursor-pointer rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-indigo-700 shadow-2xs ring-1 ring-slate-200/80">Riwayat</button>
                    </div>
                    <button
                        type="button"
                        id="btnRefreshPembinaHistory"
                        class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        Muat Ulang
                    </button>
                </div>
            </div>
            <div class="px-5 py-4 sm:px-6">
                <div class="mb-4 grid gap-3 sm:grid-cols-[minmax(0,1fr)_12rem_auto]">
                    <label class="sr-only" for="pembinaHistorySearch">Cari riwayat pembina</label>
                    <input
                        id="pembinaHistorySearch"
                        type="search"
                        placeholder="Cari judul kegiatan, Ormawa, atau NIM pengaju..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                    <label class="sr-only" for="pembinaHistoryFilter">Filter status riwayat pembina</label>
                    <select
                        id="pembinaHistoryFilter"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                        <option value="">Semua status</option>
                        <option value="approved">Disetujui</option>
                        <option value="revision">Revisi</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                    <p id="pembinaHistoryResultCount" class="self-center text-xs text-slate-500"></p>
                </div>
                <div id="pembinaHistoryList">
                    <p class="py-8 text-center text-sm text-slate-500">Memuat riwayat proposal...</p>
                </div>
            </div>
        </section>

        <!-- 6. Area Dekan (Tahap 2): GET /api/dekan/proposals & POST /api/dekan/proposals/{id}/review -->
        <section id="section-dekan-proposals" class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
            <div class="flex flex-col justify-between gap-3 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base font-bold text-slate-900">Review Proposal Dekan (Tahap 2)</h2>
                        <span id="dekanQueueBadge" class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/20">0 menunggu</span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500">Tinjau proposal yang telah disetujui Pembina. Jika disetujui, wajib mengunggah berkas disposisi final (PDF) untuk BAUAK.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex rounded-xl bg-slate-100 p-1">
                        <button type="button" data-jump-staff-tab="dekan-review" class="cursor-pointer rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-indigo-700 shadow-2xs ring-1 ring-slate-200/80">Antrian</button>
                        <button type="button" data-jump-staff-tab="dekan-history" class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:text-slate-900">Riwayat</button>
                    </div>
                    <button
                        type="button"
                        id="btnRefreshDekan"
                        class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        Muat Ulang
                    </button>
                </div>
            </div>
            <div class="px-5 py-4 sm:px-6">
                <p id="dekanMessage" role="status" class="mb-4 hidden rounded-xl border px-4 py-3 text-sm"></p>
                <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <label class="sr-only" for="dekanSearch">Cari proposal dekan</label>
                    <input
                        id="dekanSearch"
                        type="search"
                        placeholder="Cari judul kegiatan, Ormawa, atau NIM pengaju..."
                        class="w-full max-w-md rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                    <p id="dekanResultCount" class="text-xs text-slate-500"></p>
                </div>
                <div id="dekanProposalsList">
                    <p class="py-8 text-center text-sm text-slate-500">Memuat antrian proposal...</p>
                </div>
            </div>
        </section>

        <!-- 6B. Riwayat Proposal Dekan -->
        <section id="section-dekan-history" class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
            <div class="flex flex-col justify-between gap-3 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base font-bold text-slate-900">Riwayat Review Dekan</h2>
                        <span id="dekanHistoryCountBadge" class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">0 riwayat</span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500">Daftar proposal yang telah disetujui, diminta revisi, atau ditolak oleh Dekan.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex rounded-xl bg-slate-100 p-1">
                        <button type="button" data-jump-staff-tab="dekan-review" class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:text-slate-900">Antrian</button>
                        <button type="button" data-jump-staff-tab="dekan-history" class="cursor-pointer rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-indigo-700 shadow-2xs ring-1 ring-slate-200/80">Riwayat</button>
                    </div>
                    <button
                        type="button"
                        id="btnRefreshDekanHistory"
                        class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        Muat Ulang
                    </button>
                </div>
            </div>
            <div class="px-5 py-4 sm:px-6">
                <div class="mb-4 grid gap-3 sm:grid-cols-[minmax(0,1fr)_12rem_auto]">
                    <label class="sr-only" for="dekanHistorySearch">Cari riwayat dekan</label>
                    <input
                        id="dekanHistorySearch"
                        type="search"
                        placeholder="Cari judul kegiatan, Ormawa, atau NIM pengaju..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                    <label class="sr-only" for="dekanHistoryFilter">Filter status riwayat dekan</label>
                    <select
                        id="dekanHistoryFilter"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                        <option value="">Semua status</option>
                        <option value="approved">Disetujui</option>
                        <option value="revision">Revisi</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                    <p id="dekanHistoryResultCount" class="self-center text-xs text-slate-500"></p>
                </div>
                <div id="dekanHistoryList">
                    <p class="py-8 text-center text-sm text-slate-500">Memuat riwayat proposal...</p>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const el = {
            loading: document.getElementById('dashboardLoading'),
            ready: document.getElementById('dashboardReady'),
            roleSubLabel: document.getElementById('roleSubLabel'),
            pageTitle: document.getElementById('pageTitle'),
            namaUser: document.getElementById('namaUser'),
            statusUser: document.getElementById('statusUser'),
            metaLabel: document.getElementById('metaLabel'),
            metaValue: document.getElementById('metaValue'),
            prodiBox: document.getElementById('prodiBox'),
            prodiValue: document.getElementById('prodiValue'),
            btnRefreshGlobal: document.getElementById('btnRefreshGlobal'),

            // Mahasiswa Biasa
            infoMahasiswaBiasa: document.getElementById('infoMahasiswaBiasa'),
            calloutTitle: document.getElementById('calloutTitle'),
            calloutBadge: document.getElementById('calloutBadge'),
            calloutDesc: document.getElementById('calloutDesc'),
            mahasiswaBiasaSection: document.getElementById('mahasiswaBiasaSection'),
            pendingLockBox: document.getElementById('pendingLockBox'),
            skSuccessBox: document.getElementById('skSuccessBox'),
            skErrorBox: document.getElementById('skErrorBox'),
            formSk: document.getElementById('formSkSubmit'),
            ormawaSelect: document.getElementById('ormawa_id'),
            ormawaFilterHint: document.getElementById('ormawaFilterHint'),
            periodeInput: document.getElementById('periode'),
            nimSekretarisInput: document.getElementById('nim_sekretaris'),
            fileInput: document.getElementById('file_sk'),
            pdfDropzone: document.getElementById('pdfDropzone'),
            pdfFileName: document.getElementById('pdfFileName'),
            pdfFileMeta: document.getElementById('pdfFileMeta'),
            btnSubmitSk: document.getElementById('btnSubmitSk'),
            skHistoryContainer: document.getElementById('skHistoryContainer'),
            btnRefreshSk: document.getElementById('btnRefreshSk'),

            // Pengurus Ormawa
            pengurusSection: document.getElementById('pengurusSection'),
            pengurusSkContainer: document.getElementById('pengurusSkContainer'),
            ormawaStatTotal: document.getElementById('ormawaStatTotal'),
            ormawaStatProcess: document.getElementById('ormawaStatProcess'),
            ormawaStatRevision: document.getElementById('ormawaStatRevision'),
            ormawaStatApproved: document.getElementById('ormawaStatApproved'),
            formProposal: document.getElementById('formProposalSubmit'),
            proposalSuccessBox: document.getElementById('proposalSuccessBox'),
            proposalErrorBox: document.getElementById('proposalErrorBox'),
            judulInput: document.getElementById('judul_kegiatan'),
            deskripsiInput: document.getElementById('deskripsi'),
            tanggalInput: document.getElementById('tanggal_pelaksanaan'),
            anggaranInput: document.getElementById('anggaran'),
            anggaranPreview: document.getElementById('anggaranPreview'),
            proposalFileInput: document.getElementById('file_proposal'),
            proposalFileName: document.getElementById('proposalFileName'),
            proposalFileMeta: document.getElementById('proposalFileMeta'),
            btnSubmitProposal: document.getElementById('btnSubmitProposal'),
            btnRefreshOrmawaProposals: document.getElementById('btnRefreshOrmawaProposals'),
            ormawaProposalActionMsg: document.getElementById('ormawaProposalActionMsg'),
            ormawaProposalSearch: document.getElementById('ormawaProposalSearch'),
            ormawaProposalFilter: document.getElementById('ormawaProposalFilter'),
            ormawaProposalResultCount: document.getElementById('ormawaProposalResultCount'),
            ormawaProposalsContainer: document.getElementById('ormawaProposalsContainer'),

            // Admin
            adminSummarySection: document.getElementById('section-admin-summary'),
            adminSkTotal: document.getElementById('adminSkTotal'),
            adminSkPending: document.getElementById('adminSkPending'),
            adminSkActive: document.getElementById('adminSkActive'),
            adminSkInactive: document.getElementById('adminSkInactive'),
            adminSkSection: document.getElementById('section-verifikasi-sk'),
            adminSkList: document.getElementById('adminSkList'),
            adminSkMessage: document.getElementById('adminSkMessage'),
            btnRefreshAdminSk: document.getElementById('btnRefreshAdminSk'),
            adminSkSearch: document.getElementById('adminSkSearch'),
            adminSkStatusFilter: document.getElementById('adminSkStatusFilter'),
            adminSkResultCount: document.getElementById('adminSkResultCount'),

            // Staf Overview (Informasi Akun)
            staffOverviewSection: document.getElementById('section-staff-account-overview'),
            staffOverviewPembinaCard: document.getElementById('staffOverviewPembinaCard'),
            staffOverviewPembinaQueue: document.getElementById('staffOverviewPembinaQueue'),
            staffOverviewPembinaHistory: document.getElementById('staffOverviewPembinaHistory'),
            staffOverviewDekanCard: document.getElementById('staffOverviewDekanCard'),
            staffOverviewDekanQueue: document.getElementById('staffOverviewDekanQueue'),
            staffOverviewDekanHistory: document.getElementById('staffOverviewDekanHistory'),

            // Pembina
            pembinaSection: document.getElementById('section-pembina-proposals'),
            pembinaQueueBadge: document.getElementById('pembinaQueueBadge'),
            pembinaMessage: document.getElementById('pembinaMessage'),
            pembinaSearch: document.getElementById('pembinaSearch'),
            pembinaResultCount: document.getElementById('pembinaResultCount'),
            pembinaProposalsList: document.getElementById('pembinaProposalsList'),
            btnRefreshPembina: document.getElementById('btnRefreshPembina'),
            pembinaHistorySection: document.getElementById('section-pembina-history'),
            pembinaHistoryCountBadge: document.getElementById('pembinaHistoryCountBadge'),
            pembinaHistorySearch: document.getElementById('pembinaHistorySearch'),
            pembinaHistoryFilter: document.getElementById('pembinaHistoryFilter'),
            pembinaHistoryResultCount: document.getElementById('pembinaHistoryResultCount'),
            pembinaHistoryList: document.getElementById('pembinaHistoryList'),
            btnRefreshPembinaHistory: document.getElementById('btnRefreshPembinaHistory'),

            // Dekan
            dekanSection: document.getElementById('section-dekan-proposals'),
            dekanQueueBadge: document.getElementById('dekanQueueBadge'),
            dekanMessage: document.getElementById('dekanMessage'),
            dekanSearch: document.getElementById('dekanSearch'),
            dekanResultCount: document.getElementById('dekanResultCount'),
            dekanProposalsList: document.getElementById('dekanProposalsList'),
            btnRefreshDekan: document.getElementById('btnRefreshDekan'),
            dekanHistorySection: document.getElementById('section-dekan-history'),
            dekanHistoryCountBadge: document.getElementById('dekanHistoryCountBadge'),
            dekanHistorySearch: document.getElementById('dekanHistorySearch'),
            dekanHistoryFilter: document.getElementById('dekanHistoryFilter'),
            dekanHistoryResultCount: document.getElementById('dekanHistoryResultCount'),
            dekanHistoryList: document.getElementById('dekanHistoryList'),
            btnRefreshDekanHistory: document.getElementById('btnRefreshDekanHistory'),
        };

        let currentDashboardUser = null;
        let adminSkRecords = [];
        let allAdminSkRecords = [];
        let ormawaProposals = [];
        let pembinaProposals = [];
        let pembinaHistory = [];
        let dekanProposals = [];
        let dekanHistory = [];

        function extractApiError(data, fallback = 'Terjadi kesalahan.') {
            const errors = data?.errors ? Object.values(data.errors).flat() : [];
            return errors[0] || data?.message || fallback;
        }

        function showBanner(target, message, tone = 'error') {
            if (!target) return;
            const toneClass = tone === 'success'
                ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
                : 'border-rose-200 bg-rose-50 text-rose-700';
            target.className = `mt-4 rounded-xl border px-4 py-3 text-xs sm:text-sm ${toneClass}`;
            target.textContent = message;
        }

        function showSectionBanner(target, message, tone = 'error') {
            if (!target) return;
            const toneClass = tone === 'success'
                ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
                : 'border-rose-200 bg-rose-50 text-rose-700';
            target.className = `mb-4 rounded-xl border px-4 py-3 text-sm ${toneClass}`;
            target.textContent = message;
        }

        function isValidPdf(file, maxBytes) {
            if (!file) return { ok: false, message: 'Silakan pilih file PDF terlebih dahulu.' };
            if (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf')) {
                return { ok: false, message: 'File harus berformat PDF (.pdf).' };
            }
            if (file.size > maxBytes) {
                const maxMb = Math.round(maxBytes / (1024 * 1024));
                return { ok: false, message: `Ukuran file maksimal ${maxMb} MB.` };
            }
            return { ok: true };
        }

        function skStatusBadgeHtml(status) {
            const map = {
                pending: { text: 'Pending', cls: 'bg-amber-50 text-amber-700 ring-amber-600/20' },
                approved: { text: 'Approved', cls: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' },
                rejected: { text: 'Rejected', cls: 'bg-rose-50 text-rose-700 ring-rose-600/20' },
                revoked: { text: 'Revoked', cls: 'bg-rose-50 text-rose-700 ring-rose-600/20' },
            };
            const item = map[status] || { text: status, cls: 'bg-slate-100 text-slate-700 ring-slate-300' };
            return `<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset ${item.cls}">${escapeHtml(item.text)}</span>`;
        }

        function proposalStatusBadgeHtml(status) {
            const map = {
                draft: { text: 'Draft', cls: 'bg-slate-100 text-slate-700 ring-slate-300' },
                submitted: { text: 'Menunggu Pembina', cls: 'bg-amber-50 text-amber-700 ring-amber-600/20' },
                revision_pembina: { text: 'Revisi Pembina', cls: 'bg-rose-50 text-rose-700 ring-rose-600/20' },
                revision_by_pembina: { text: 'Revisi Pembina', cls: 'bg-rose-50 text-rose-700 ring-rose-600/20' },
                approved_pembina: { text: 'Menunggu Dekan', cls: 'bg-indigo-50 text-indigo-700 ring-indigo-600/20' },
                approved_by_pembina: { text: 'Menunggu Dekan', cls: 'bg-indigo-50 text-indigo-700 ring-indigo-600/20' },
                revision_dekan: { text: 'Revisi Dekan', cls: 'bg-rose-50 text-rose-700 ring-rose-600/20' },
                revision_by_dekan: { text: 'Revisi Dekan', cls: 'bg-rose-50 text-rose-700 ring-rose-600/20' },
                approved_dekan: { text: 'Disetujui Dekan', cls: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' },
                approved_by_dekan: { text: 'Disetujui Dekan', cls: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' },
                approved: { text: 'Disetujui', cls: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' },
                rejected: { text: 'Ditolak', cls: 'bg-rose-50 text-rose-800 ring-rose-700/20' },
            };
            const item = map[status] || { text: status, cls: 'bg-slate-100 text-slate-700 ring-slate-300' };
            return `<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset ${item.cls}">${escapeHtml(item.text)}</span>`;
        }

        function isRevisionPembinaStatus(status) {
            return ['revision_pembina', 'revision_by_pembina'].includes(status);
        }

        function isRevisionDekanStatus(status) {
            return ['revision_dekan', 'revision_by_dekan'].includes(status);
        }

        function isApprovedDekanStatus(status) {
            return ['approved_dekan', 'approved_by_dekan', 'approved'].includes(status);
        }

        function classifyHistoryStatus(status) {
            const s = String(status || '').toLowerCase();
            if (s.includes('approved')) return 'approved';
            if (s.includes('revision')) return 'revision';
            if (s.includes('rejected')) return 'rejected';
            return 'other';
        }

        function approvalActionBadgeHtml(aksi) {
            const map = {
                approved: { text: 'Disetujui', cls: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' },
                revision: { text: 'Revisi', cls: 'bg-amber-50 text-amber-700 ring-amber-600/20' },
                rejected: { text: 'Ditolak', cls: 'bg-rose-50 text-rose-700 ring-rose-600/20' },
            };
            const item = map[aksi] || { text: aksi, cls: 'bg-slate-100 text-slate-700 ring-slate-300' };
            return `<span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset ${item.cls}">${escapeHtml(item.text)}</span>`;
        }

        function renderApprovalLogs(logs) {
            if (!Array.isArray(logs) || logs.length === 0) return '';
            return `
                <div class="mt-3 rounded-xl border border-slate-200 bg-slate-50/80 p-3">
                    <p class="text-[11px] font-semibold tracking-wide text-slate-500 uppercase">Riwayat Review</p>
                    <ul class="mt-2 space-y-2">
                        ${logs.map((log) => {
                            const tahap = log.tahap === 'dekan' ? 'Dekan' : 'Pembina';
                            const actorName = log.actor?.nama_cache ? ` &bull; ${escapeHtml(log.actor.nama_cache)}` : '';
                            const note = log.catatan
                                ? `<p class="mt-1 text-xs text-slate-700">${escapeHtml(log.catatan)}</p>`
                                : '';
                            return `
                                <li class="rounded-lg border border-slate-200/80 bg-white px-3 py-2">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <p class="text-xs font-semibold text-slate-800">${escapeHtml(tahap)}${actorName}</p>
                                        <div class="flex items-center gap-2">
                                            ${approvalActionBadgeHtml(log.aksi)}
                                            <span class="text-[11px] text-slate-400">${escapeHtml(window.formatDate(log.created_at))}</span>
                                        </div>
                                    </div>
                                    ${note}
                                </li>
                            `;
                        }).join('')}
                    </ul>
                </div>
            `;
        }

        // ========================
        // MAHASISWA BIASA (SK)
        // ========================
        function renderSkList(container, list) {
            if (!Array.isArray(list) || list.length === 0) {
                container.innerHTML = `
                    <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center">
                        <p class="text-sm font-medium text-slate-700">Belum ada pengajuan SK</p>
                        <p class="mt-1 text-xs text-slate-500">Pengajuan SK yang Anda kirim akan muncul di sini.</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = `
                <div class="divide-y divide-slate-100 rounded-xl border border-slate-200">
                    ${list.map((sk, idx) => {
                        const namaOrmawa = sk.ormawa?.nama_ormawa || `Ormawa #${sk.ormawa_id}`;
                        const singkatan = sk.ormawa?.singkatan ? ` (${sk.ormawa.singkatan})` : '';
                        const catatan = sk.catatan_admin
                            ? `<p class="mt-2.5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700"><span class="font-semibold text-slate-900">Catatan Admin:</span> ${escapeHtml(sk.catatan_admin)}</p>`
                            : '';
                        const sekretarisMeta = sk.nim_sekretaris
                            ? `<p class="mt-1 text-xs text-slate-500">NIM Pengaju: <span class="font-mono font-medium text-slate-700">${escapeHtml(sk.nim)}</span> &bull; NIM Sekretaris: <span class="font-mono font-medium text-slate-700">${escapeHtml(sk.nim_sekretaris)}</span>${sk.nama_sekretaris ? ` (${escapeHtml(sk.nama_sekretaris)})` : ''}</p>`
                            : `<p class="mt-1 text-xs text-slate-500">NIM Pengaju: <span class="font-mono font-medium text-slate-700">${escapeHtml(sk.nim)}</span></p>`;
                        const verifiedMeta = sk.verified_at
                            ? ` &bull; Diverifikasi ${escapeHtml(window.formatDate(sk.verified_at))}`
                            : '';
                        const skFileAvailable = sk.file_sk_available !== false && Boolean(sk.file_sk_path || sk.file_sk_url);
                        const fileLink = skFileAvailable
                            ? `<div class="flex flex-wrap gap-1.5">
                                    <button type="button" data-sk-preview="${escapeHtml(sk.id)}" class="inline-flex cursor-pointer items-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 disabled:cursor-not-allowed disabled:opacity-60">Preview PDF</button>
                                    <button type="button" data-sk-download="${escapeHtml(sk.id)}" class="inline-flex cursor-pointer items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60">Unduh</button>
                               </div>`
                            : (sk.file_sk_path
                                ? `<span class="inline-flex rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-800">Berkas SK (PDF) belum tersalin di storage server.</span>`
                                : '');

                        return `
                            <div class="p-4">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div class="flex items-start gap-2.5">
                                        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-slate-100 text-[11px] font-semibold tabular-nums text-slate-600">${idx + 1}</span>
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900">${escapeHtml(namaOrmawa + singkatan)}</p>
                                            <p class="mt-0.5 text-xs text-slate-500">Periode ${escapeHtml(sk.periode)} &bull; Diajukan ${escapeHtml(window.formatDate(sk.created_at))}${verifiedMeta}</p>
                                            ${sekretarisMeta}
                                        </div>
                                    </div>
                                    ${skStatusBadgeHtml(sk.status)}
                                </div>
                                ${catatan}
                                ${fileLink ? `<div class="mt-2.5">${fileLink}</div>` : ''}
                            </div>
                        `;
                    }).join('')}
                </div>
            `;
        }

        function setSkFormDisabled(disabled) {
            el.ormawaSelect.disabled = disabled;
            el.periodeInput.disabled = disabled;
            if (el.nimSekretarisInput) el.nimSekretarisInput.disabled = disabled;
            el.fileInput.disabled = disabled;
            el.btnSubmitSk.disabled = disabled;
            el.pdfDropzone.classList.toggle('opacity-60', disabled);
            el.pdfDropzone.classList.toggle('pointer-events-none', disabled);
        }

        function filterOrmawasByProdi(list, prodi) {
            const normalizedProdi = String(prodi || '').toLowerCase().trim();
            if (!normalizedProdi) return list;

            const isBem = (o) => {
                const s = String(o.singkatan || '').toUpperCase();
                const n = String(o.nama_ormawa || '').toLowerCase();
                return s.includes('BEM') || n.includes('badan eksekutif mahasiswa');
            };

            let matched = [];
            if (normalizedProdi.includes('teknik informatika') || (normalizedProdi.includes('informatika') && !normalizedProdi.includes('teknologi informasi'))) {
                matched = list.filter((o) => {
                    const s = String(o.singkatan || '').toUpperCase();
                    const n = String(o.nama_ormawa || '').toLowerCase();
                    return isBem(o) || s.includes('HIMATIKA') || n.includes('teknik informatika');
                });
            } else if (normalizedProdi.includes('teknologi informasi')) {
                matched = list.filter((o) => {
                    const s = String(o.singkatan || '').toUpperCase();
                    const n = String(o.nama_ormawa || '').toLowerCase();
                    return isBem(o) || /HIMA[- ]?TI\b/.test(s) || n.includes('teknologi informasi');
                });
            } else if (normalizedProdi.includes('teknik elektro') || normalizedProdi.includes('elektro')) {
                matched = list.filter((o) => {
                    const s = String(o.singkatan || '').toUpperCase();
                    const n = String(o.nama_ormawa || '').toLowerCase();
                    return isBem(o) || s.includes('HIMATRO') || n.includes('teknik elektro');
                });
            }

            return matched.length > 0 ? matched : list;
        }

        async function loadOrmawas(user = null) {
            const res = await apiRequest('/ormawas');
            if (!res.ok) {
                el.ormawaSelect.innerHTML = '<option value="">Gagal memuat daftar Ormawa</option>';
                return;
            }
            const rawList = res.data?.data || [];
            const prodi = user ? window.getProdiFromNim?.(user.nim, user.prodi) : null;
            const list = filterOrmawasByProdi(rawList, prodi);

            if (el.ormawaFilterHint) {
                if (prodi && list.length < rawList.length) {
                    el.ormawaFilterHint.textContent = `Opsi Ormawa difilter sesuai Prodi Anda (${prodi}).`;
                    el.ormawaFilterHint.classList.remove('hidden');
                } else {
                    el.ormawaFilterHint.classList.add('hidden');
                }
            }

            el.ormawaSelect.innerHTML = '<option value="">-- Pilih Ormawa --</option>' + list.map((o) => {
                const label = o.singkatan ? `${o.nama_ormawa} (${o.singkatan})` : o.nama_ormawa;
                return `<option value="${escapeHtml(o.id)}">${escapeHtml(label)}</option>`;
            }).join('');
        }

        async function loadSkStatus(isPengurus = false) {
            const res = await apiRequest('/sk/my-status');
            if (!res.ok) return;

            const list = res.data?.data || [];
            if (isPengurus) {
                renderSkList(el.pengurusSkContainer, list);
                return;
            }

            renderSkList(el.skHistoryContainer, list);

            const hasPending = list.some((item) => item.status === 'pending');
            const latest = list[0] || null;

            if (hasPending) {
                el.pendingLockBox.classList.remove('hidden');
                setSkFormDisabled(true);
                window.setTopbarBadge?.('Menunggu Verifikasi SK', 'amber');
                el.infoMahasiswaBiasa.className = 'mt-5 rounded-xl border border-amber-200 bg-amber-50/70 p-4';
                el.calloutBadge.className = 'rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800';
                el.calloutTitle.textContent = 'Pengajuan SK Sedang Diverifikasi';
                el.calloutBadge.textContent = 'Pending';
            } else {
                el.pendingLockBox.classList.add('hidden');
                setSkFormDisabled(false);

                if (latest && (latest.status === 'rejected' || latest.status === 'revoked')) {
                    const text = latest.status === 'rejected' ? 'SK Ditolak' : 'SK Dicabut';
                    window.setTopbarBadge?.(text, 'rose');
                    el.infoMahasiswaBiasa.className = 'mt-5 rounded-xl border border-rose-200 bg-rose-50/70 p-4';
                    el.calloutBadge.className = 'rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800';
                    el.calloutBadge.textContent = text;
                    el.calloutTitle.textContent = 'Pemberitahuan: Pengajuan SK Perlu Diajukan Ulang';
                } else {
                    window.setTopbarBadge?.('Mahasiswa Biasa', 'amber');
                    el.infoMahasiswaBiasa.className = 'mt-5 rounded-xl border border-amber-200 bg-amber-50/70 p-4';
                    el.calloutBadge.className = 'rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800';
                    el.calloutBadge.textContent = 'Mahasiswa Biasa';
                    el.calloutTitle.textContent = 'Pemberitahuan Pendaftaran Kepengurusan Ormawa';
                }
            }
        }

        // ========================
        // PENGURUS ORMAWA (PROPOSAL)
        // ========================
        function updateOrmawaProposalStats(list) {
            el.ormawaStatTotal.textContent = list.length;
            el.ormawaStatProcess.textContent = list.filter((p) => ['submitted', 'approved_pembina', 'approved_by_pembina'].includes(p.status)).length;
            el.ormawaStatRevision.textContent = list.filter((p) => isRevisionPembinaStatus(p.status) || isRevisionDekanStatus(p.status)).length;
            el.ormawaStatApproved.textContent = list.filter((p) => isApprovedDekanStatus(p.status)).length;
        }

        function renderOrmawaProposals() {
            const term = el.ormawaProposalSearch.value.trim().toLocaleLowerCase('id');
            const statusFilter = el.ormawaProposalFilter.value;

            const filtered = ormawaProposals.filter((p) => {
                if (statusFilter) {
                    const matchStatus = (
                        p.status === statusFilter
                        || (statusFilter === 'revision_pembina' && isRevisionPembinaStatus(p.status))
                        || (statusFilter === 'revision_dekan' && isRevisionDekanStatus(p.status))
                        || (statusFilter === 'approved_pembina' && ['approved_pembina', 'approved_by_pembina'].includes(p.status))
                        || (statusFilter === 'approved_dekan' && isApprovedDekanStatus(p.status))
                    );
                    if (!matchStatus) return false;
                }
                if (!term) return true;
                return [p.judul_kegiatan, p.deskripsi, p.nim_pengaju, p.nama_pengaju].join(' ').toLocaleLowerCase('id').includes(term);
            });

            if (el.ormawaProposalResultCount) {
                el.ormawaProposalResultCount.textContent = `${filtered.length} proposal`;
            }

            if (filtered.length === 0) {
                el.ormawaProposalsContainer.innerHTML = `
                    <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center">
                        <p class="text-sm font-medium text-slate-700">${ormawaProposals.length ? 'Tidak ada proposal yang cocok dengan filter.' : 'Belum ada proposal yang diajukan.'}</p>
                        <p class="mt-1 text-xs text-slate-500">Gunakan formulir di samping untuk mengajukan proposal kegiatan baru.</p>
                    </div>
                `;
                return;
            }

            el.ormawaProposalsContainer.innerHTML = `
                <div class="space-y-4">
                    ${filtered.map((p, idx) => {
                        const hasProposalFile = p.file_proposal_available !== false && Boolean(p.file_proposal_path || p.file_proposal_url);
                        const proposalFileMissing = Boolean(p.file_proposal_path) && p.file_proposal_available === false;
                        const hasSignedFile = p.file_pembina_signed_available !== false && Boolean(p.file_pembina_signed_path || p.file_pembina_signed_url);
                        const signedFileMissing = Boolean(p.file_pembina_signed_path) && p.file_pembina_signed_available === false;
                        const hasFinalFile = p.file_final_available !== false && Boolean(p.file_final_path || p.file_final_url);
                        const finalFileMissing = Boolean(p.file_final_path) && p.file_final_available === false;
                        const canResubmit = isRevisionPembinaStatus(p.status) || isRevisionDekanStatus(p.status);
                        const resubmitTargetLabel = isRevisionDekanStatus(p.status) ? 'Dekan (Tahap 2)' : 'Pembina (Tahap 1)';
                        const isApproved = isApprovedDekanStatus(p.status);
                        const pengajuLabel = p.nama_pengaju
                            ? `${p.nama_pengaju} (${p.nim_pengaju || '-'})`
                            : (p.nim_pengaju || '-');

                        const resubmitBox = canResubmit ? `
                            <form data-resubmit-form data-proposal-id="${escapeHtml(p.id)}" class="mt-3 rounded-xl border border-rose-200 bg-rose-50/60 p-3.5">
                                <p class="text-xs font-semibold text-rose-900">Kirim Ulang / Revisi Proposal</p>
                                <p class="mt-0.5 text-[11px] text-rose-700">Unggah dokumen PDF revisi; setelah dikirim, proposal otomatis diteruskan kembali ke <strong>${escapeHtml(resubmitTargetLabel)}</strong>.</p>
                                <div class="mt-2.5 flex flex-col gap-2 sm:flex-row sm:items-center">
                                    <input
                                        type="file"
                                        name="file_proposal"
                                        accept="application/pdf,.pdf"
                                        required
                                        class="block w-full text-xs text-slate-700 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-rose-700 file:ring-1 file:ring-inset file:ring-rose-200 hover:file:bg-rose-50"
                                    >
                                    <button
                                        type="submit"
                                        class="shrink-0 cursor-pointer rounded-lg bg-rose-700 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-rose-800 disabled:cursor-not-allowed disabled:opacity-60"
                                    >
                                        Kirim Ulang / Revisi
                                    </button>
                                </div>
                            </form>
                        ` : '';

                        const finalButtons = isApproved ? (hasFinalFile ? `
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <button
                                    type="button"
                                    data-download-final="${escapeHtml(p.id)}"
                                    data-download-title="${escapeHtml(p.judul_kegiatan)}"
                                    class="cursor-pointer rounded-lg bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-800 disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    Unduh Berkas Final BAUAK
                                </button>
                                <button
                                    type="button"
                                    data-proposal-file-preview="/ormawa/proposals/${escapeHtml(p.id)}/file/final"
                                    class="cursor-pointer rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100 disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    Preview Berkas Final
                                </button>
                            </div>
                        ` : (finalFileMissing ? `
                            <p class="mt-3 inline-flex rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-800">
                                Berkas disposisi final (PDF) belum tersalin di storage server.
                            </p>
                        ` : '')) : '';

                        return `
                            <article class="rounded-xl border border-slate-200 p-4 transition hover:border-slate-300">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div class="flex items-start gap-2.5">
                                        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-slate-100 text-[11px] font-semibold tabular-nums text-slate-600">${idx + 1}</span>
                                        <div>
                                            <h4 class="text-sm font-bold text-slate-900">${escapeHtml(p.judul_kegiatan)}</h4>
                                            <p class="mt-0.5 text-xs text-slate-500">
                                                Pelaksanaan <strong class="text-slate-700">${escapeHtml(window.formatDate(p.tanggal_pelaksanaan))}</strong> &bull;
                                                Anggaran <strong class="text-indigo-700">${escapeHtml(window.formatRupiah(p.anggaran))}</strong>
                                            </p>
                                        </div>
                                    </div>
                                    ${proposalStatusBadgeHtml(p.status)}
                                </div>

                                <p class="mt-2.5 text-xs leading-relaxed text-slate-600 whitespace-pre-line">${escapeHtml(p.deskripsi || '-')}</p>

                                <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                                    ${hasProposalFile ? `
                                        <button type="button" data-proposal-file-preview="/ormawa/proposals/${escapeHtml(p.id)}/file/proposal" class="inline-flex cursor-pointer items-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 disabled:cursor-not-allowed disabled:opacity-60">
                                            Preview Proposal
                                        </button>
                                        <button type="button" data-proposal-file-download="/ormawa/proposals/${escapeHtml(p.id)}/file/proposal?download=1" data-filename="proposal-${escapeHtml(p.id)}.pdf" class="inline-flex cursor-pointer items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60">
                                            Unduh
                                        </button>
                                    ` : (proposalFileMissing ? `
                                        <span class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-800">Berkas proposal (PDF) belum tersalin di storage server.</span>
                                    ` : '')}
                                    ${hasSignedFile ? `
                                        <button type="button" data-proposal-file-preview="/ormawa/proposals/${escapeHtml(p.id)}/file/pembina_signed" class="inline-flex cursor-pointer items-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 disabled:cursor-not-allowed disabled:opacity-60">
                                            Preview TTD Pembina
                                        </button>
                                        <button type="button" data-proposal-file-download="/ormawa/proposals/${escapeHtml(p.id)}/file/pembina_signed?download=1" data-filename="proposal-ttd-pembina-${escapeHtml(p.id)}.pdf" class="inline-flex cursor-pointer items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60">
                                            Unduh TTD Pembina
                                        </button>
                                    ` : (signedFileMissing ? `
                                        <span class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-800">Berkas TTD Pembina belum tersalin di server.</span>
                                    ` : '')}
                                    <span class="text-slate-400">Pengaju: ${escapeHtml(pengajuLabel)} &bull; Diajukan ${escapeHtml(window.formatDate(p.created_at))}</span>
                                </div>

                                ${renderApprovalLogs(p.approval_logs)}
                                ${resubmitBox}
                                ${finalButtons}
                            </article>
                        `;
                    }).join('')}
                </div>
            `;
        }

        async function loadOrmawaProposals() {
            el.ormawaProposalsContainer.innerHTML = '<p class="py-6 text-center text-xs text-slate-500">Memuat daftar proposal...</p>';
            try {
                const res = await apiRequest('/ormawa/proposals');
                if (!res.ok) {
                    el.ormawaProposalsContainer.innerHTML = `<p class="py-6 text-center text-xs text-rose-700">${escapeHtml(extractApiError(res.data, 'Gagal memuat daftar proposal.'))}</p>`;
                    return false;
                }
                ormawaProposals = Array.isArray(res.data?.data) ? res.data.data : [];
                updateOrmawaProposalStats(ormawaProposals);
                renderOrmawaProposals();
                return true;
            } catch {
                el.ormawaProposalsContainer.innerHTML = '<p class="py-6 text-center text-xs text-rose-700">Gagal terhubung ke server.</p>';
                return false;
            }
        }

        // ========================
        // ADMIN (VERIFIKASI SK)
        // ========================
        function updateAdminSkStats(list) {
            el.adminSkTotal.textContent = list.length;
            el.adminSkPending.textContent = list.filter((sk) => sk.status === 'pending').length;
            el.adminSkActive.textContent = list.filter((sk) => sk.status === 'approved').length;
            el.adminSkInactive.textContent = list.filter((sk) => ['rejected', 'revoked'].includes(sk.status)).length;
        }

        function renderAdminSkList() {
            const searchTerm = el.adminSkSearch.value.trim().toLocaleLowerCase('id');
            const list = adminSkRecords.filter((sk) => {
                const namaMahasiswa = sk.nama_mahasiswa || sk.mahasiswa?.name || '';
                const namaSekretaris = sk.nama_sekretaris || sk.sekretaris?.name || '';
                const searchableText = [
                    namaMahasiswa,
                    sk.nim,
                    sk.nim_sekretaris,
                    namaSekretaris,
                    window.getProdiFromNim?.(sk.nim),
                    sk.ormawa?.nama_ormawa,
                    sk.ormawa?.singkatan,
                    sk.periode,
                ].join(' ').toLocaleLowerCase('id');

                return searchableText.includes(searchTerm);
            });

            el.adminSkResultCount.textContent = `${list.length} pengajuan`;

            if (list.length === 0) {
                el.adminSkList.innerHTML = `
                    <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center">
                        <p class="text-sm font-medium text-slate-700">${allAdminSkRecords.length ? 'Tidak ada pengajuan yang cocok dengan filter.' : 'Belum ada pengajuan SK.'}</p>
                    </div>
                `;
                return;
            }

            el.adminSkList.innerHTML = `
                <div class="sipengko-table-wrap overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full min-w-[1200px] border-collapse text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">
                                <th class="w-12 px-3 py-3.5 text-center whitespace-nowrap">No</th>
                                <th class="min-w-[185px] px-4 py-3.5 whitespace-nowrap">Mahasiswa Pengaju</th>
                                <th class="min-w-[145px] px-4 py-3.5 whitespace-nowrap">NIM Pengaju</th>
                                <th class="min-w-[145px] px-4 py-3.5 whitespace-nowrap">NIM Sekretaris</th>
                                <th class="min-w-[175px] px-4 py-3.5 whitespace-nowrap">Ormawa</th>
                                <th class="w-28 px-4 py-3.5 text-center whitespace-nowrap">Periode</th>
                                <th class="w-36 px-4 py-3.5 whitespace-nowrap">Dokumen SK</th>
                                <th class="w-28 px-4 py-3.5 text-center whitespace-nowrap">Status</th>
                                <th class="min-w-[250px] px-4 py-3.5 whitespace-nowrap">Ubah Status &amp; Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            ${list.map((sk, idx) => {
                                const namaMahasiswa = sk.nama_mahasiswa || sk.mahasiswa?.name || '-';
                                const namaSekretaris = sk.nama_sekretaris || sk.sekretaris?.name || '';
                                const prodi = window.getProdiFromNim?.(sk.nim);
                                const prodiSekretaris = sk.nim_sekretaris ? window.getProdiFromNim?.(sk.nim_sekretaris) : null;
                                const ormawaNama = sk.ormawa?.nama_ormawa || `Ormawa #${sk.ormawa_id}`;
                                const singkatan = sk.ormawa?.singkatan || '';
                                const skFileAvailable = sk.file_sk_available !== false && Boolean(sk.file_sk_path || sk.file_sk_url);
                                const pdfLink = skFileAvailable
                                    ? `<div class="flex flex-col gap-1.5">
                                            <button type="button" data-admin-sk-preview="${escapeHtml(sk.id)}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold whitespace-nowrap text-indigo-700 transition hover:bg-indigo-100 disabled:cursor-not-allowed disabled:opacity-60">Preview PDF</button>
                                            <button type="button" data-admin-sk-download="${escapeHtml(sk.id)}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold whitespace-nowrap text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60">Unduh</button>
                                       </div>`
                                    : `<div class="max-w-[10rem] rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-2 text-[11px] leading-snug text-amber-800"><span class="font-semibold">Berkas PDF belum tersalin.</span> Tolak dengan catatan jika perlu unggah ulang.</div>`;
                                const sekretarisCell = sk.nim_sekretaris
                                    ? `<p class="font-mono text-xs font-semibold whitespace-nowrap text-slate-800">${escapeHtml(sk.nim_sekretaris)}</p>
                                       ${namaSekretaris ? `<p class="mt-0.5 text-[11px] text-slate-600">${escapeHtml(namaSekretaris)}</p>` : ''}
                                       ${prodiSekretaris ? `<p class="mt-0.5 text-[11px] font-medium whitespace-nowrap text-indigo-700">${escapeHtml(prodiSekretaris)}</p>` : ''}`
                                    : `<span class="text-xs text-slate-400">—</span>`;

                                return `
                                    <tr class="align-top transition hover:bg-slate-50/70">
                                        <td class="px-3 py-4 text-center text-xs font-semibold tabular-nums text-slate-500">
                                            ${idx + 1}
                                        </td>
                                        <td class="px-4 py-4">
                                            <p class="font-semibold leading-snug text-slate-900">${escapeHtml(namaMahasiswa)}</p>
                                            <p class="mt-1 text-[11px] whitespace-nowrap text-slate-400">Diajukan ${escapeHtml(window.formatDate(sk.created_at))}</p>
                                        </td>
                                        <td class="px-4 py-4">
                                            <p class="font-mono text-xs font-semibold whitespace-nowrap text-slate-800">${escapeHtml(sk.nim || '-')}</p>
                                            ${prodi ? `<p class="mt-1 text-[11px] font-medium whitespace-nowrap text-indigo-700">${escapeHtml(prodi)}</p>` : ''}
                                        </td>
                                        <td class="px-4 py-4">
                                            ${sekretarisCell}
                                        </td>
                                        <td class="px-4 py-4">
                                            <p class="text-xs font-medium leading-snug text-slate-800">${escapeHtml(ormawaNama)}</p>
                                            ${singkatan ? `<span class="mt-1 inline-flex rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-semibold tracking-wide text-slate-600">${escapeHtml(singkatan)}</span>` : ''}
                                        </td>
                                        <td class="px-4 py-4 text-center text-xs font-medium tabular-nums whitespace-nowrap text-slate-700">
                                            ${escapeHtml(sk.periode || '-')}
                                        </td>
                                        <td class="px-4 py-4">
                                            ${pdfLink}
                                        </td>
                                        <td class="px-4 py-4 text-center whitespace-nowrap">
                                            ${skStatusBadgeHtml(sk.status)}
                                            ${sk.verified_at ? `<p class="mt-1 text-[10px] text-slate-400">${escapeHtml(window.formatDate(sk.verified_at))}</p>` : ''}
                                        </td>
                                        <td class="px-4 py-4">
                                            <form data-admin-sk-form data-sk-id="${escapeHtml(sk.id)}" class="space-y-2">
                                                <label class="sr-only" for="status-sk-${escapeHtml(sk.id)}">Status baru</label>
                                                <select id="status-sk-${escapeHtml(sk.id)}" name="status" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20">
                                                    <option value="">Pilih keputusan</option>
                                                    <option value="approved">Setujui (Approved)</option>
                                                    <option value="rejected">Tolak (Rejected)</option>
                                                    <option value="revoked">Cabut SK (Revoked)</option>
                                                </select>
                                                <label class="sr-only" for="catatan-sk-${escapeHtml(sk.id)}">Catatan admin</label>
                                                <textarea id="catatan-sk-${escapeHtml(sk.id)}" name="catatan_admin" rows="2" placeholder="Catatan verifikasi (opsional)" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20">${escapeHtml(sk.catatan_admin || '')}</textarea>
                                                <button type="submit" class="w-full cursor-pointer rounded-lg bg-indigo-700 px-3 py-2 text-xs font-semibold text-white transition hover:bg-indigo-800 disabled:cursor-not-allowed disabled:opacity-60">Simpan Status</button>
                                            </form>
                                        </td>
                                    </tr>
                                `;
                            }).join('')}
                        </tbody>
                    </table>
                </div>
            `;
        }

        async function loadAdminSkList() {
            el.adminSkList.innerHTML = '<p class="py-8 text-center text-sm text-slate-500">Memuat daftar SK...</p>';
            try {
                const status = el.adminSkStatusFilter.value;
                const query = status ? `?status=${encodeURIComponent(status)}` : '';
                const res = await apiRequest(`/admin/sk${query}`);
                if (!res.ok) {
                    el.adminSkList.innerHTML = `<p class="py-8 text-center text-sm text-rose-700">${escapeHtml(extractApiError(res.data, 'Daftar SK gagal dimuat.'))}</p>`;
                    return false;
                }

                if (!Array.isArray(res.data?.data)) {
                    el.adminSkList.innerHTML = '<p class="py-8 text-center text-sm text-rose-700">Respons daftar SK tidak sesuai format.</p>';
                    return false;
                }

                adminSkRecords = res.data.data;
                if (!status) {
                    allAdminSkRecords = adminSkRecords;
                    updateAdminSkStats(allAdminSkRecords);
                }
                renderAdminSkList();
                return true;
            } catch {
                el.adminSkList.innerHTML = '<p class="py-8 text-center text-sm text-rose-700">Gagal terhubung ke server saat memuat daftar SK.</p>';
                return false;
            }
        }

        // ========================
        // PEMBINA (TAHAP 1)
        // ========================
        function renderPembinaProposals() {
            const term = el.pembinaSearch.value.trim().toLocaleLowerCase('id');
            const list = pembinaProposals.filter((p) => {
                if (!term) return true;
                return [
                    p.judul_kegiatan,
                    p.deskripsi,
                    p.nama_pengaju,
                    p.nim_pengaju,
                    p.ormawa?.nama_ormawa,
                    p.ormawa?.singkatan,
                ].join(' ').toLocaleLowerCase('id').includes(term);
            });

            el.pembinaQueueBadge.textContent = `${pembinaProposals.length} menunggu`;
            el.pembinaResultCount.textContent = `${list.length} proposal`;

            if (list.length === 0) {
                el.pembinaProposalsList.innerHTML = `
                    <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center">
                        <p class="text-sm font-medium text-slate-700">${pembinaProposals.length ? 'Tidak ada proposal yang cocok dengan pencarian.' : 'Tidak ada proposal yang menunggu review Pembina.'}</p>
                    </div>
                `;
                return;
            }

            el.pembinaProposalsList.innerHTML = `
                <div class="space-y-4">
                    ${list.map((p, idx) => {
                        const ormawaName = p.ormawa?.nama_ormawa || `Ormawa #${p.ormawa_id}`;
                        const ormawaTag = p.ormawa?.singkatan ? ` (${p.ormawa.singkatan})` : '';
                        const hasProposalFile = p.file_proposal_available !== false && Boolean(p.file_proposal_path || p.file_proposal_url);
                        const proposalFileMissing = Boolean(p.file_proposal_path) && p.file_proposal_available === false;
                        const prodi = window.getProdiFromNim?.(p.nim_pengaju);
                        const pengajuDisplay = p.nama_pengaju
                            ? `${escapeHtml(p.nama_pengaju)} &bull; <strong class="font-mono text-slate-700">${escapeHtml(p.nim_pengaju || '-')}</strong>`
                            : `<strong class="font-mono text-slate-700">${escapeHtml(p.nim_pengaju || '-')}</strong>`;

                        return `
                            <article class="rounded-xl border border-slate-200 p-4 lg:p-5">
                                <div class="grid gap-5 lg:grid-cols-12">
                                    <div class="lg:col-span-7">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex h-6 min-w-6 items-center justify-center rounded-md bg-slate-100 px-1.5 text-[11px] font-semibold tabular-nums text-slate-600">${idx + 1}</span>
                                            <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/20">
                                                ${escapeHtml(ormawaName + ormawaTag)}
                                            </span>
                                            ${proposalStatusBadgeHtml(p.status)}
                                        </div>
                                        <h3 class="mt-2 text-base font-bold text-slate-900">${escapeHtml(p.judul_kegiatan)}</h3>
                                        <p class="mt-1 text-xs text-slate-500">
                                            Pengaju: ${pengajuDisplay}${prodi ? ` (${escapeHtml(prodi)})` : ''}
                                            &bull; Pelaksanaan: <strong class="text-slate-700">${escapeHtml(window.formatDate(p.tanggal_pelaksanaan))}</strong>
                                            &bull; Anggaran: <strong class="text-indigo-700">${escapeHtml(window.formatRupiah(p.anggaran))}</strong>
                                        </p>
                                        <p class="mt-2.5 text-xs leading-relaxed text-slate-600 whitespace-pre-line sm:text-sm">${escapeHtml(p.deskripsi || '-')}</p>
                                        <div class="mt-3 flex flex-wrap gap-1.5">
                                            ${hasProposalFile ? `
                                                <button type="button" data-proposal-file-preview="/pembina/proposals/${escapeHtml(p.id)}/file/proposal" class="inline-flex cursor-pointer items-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 disabled:cursor-not-allowed disabled:opacity-60">
                                                    Preview Proposal PDF
                                                </button>
                                                <button type="button" data-proposal-file-download="/pembina/proposals/${escapeHtml(p.id)}/file/proposal?download=1" data-filename="proposal-${escapeHtml(p.id)}.pdf" class="inline-flex cursor-pointer items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60">
                                                    Unduh Proposal
                                                </button>
                                            ` : (proposalFileMissing ? `
                                                <span class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-800">Berkas proposal (PDF) belum tersalin di storage server.</span>
                                            ` : '')}
                                        </div>
                                        ${renderApprovalLogs(p.approval_logs)}
                                    </div>

                                    <div class="lg:col-span-5">
                                        <form data-pembina-review-form data-proposal-id="${escapeHtml(p.id)}" class="space-y-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                                            <p class="text-xs font-bold text-slate-800">Keputusan Review Pembina</p>
                                            <div>
                                                <label class="sr-only" for="pembina-aksi-${escapeHtml(p.id)}">Aksi Pembina</label>
                                                <select id="pembina-aksi-${escapeHtml(p.id)}" name="aksi" data-pembina-aksi required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15">
                                                    <option value="">Pilih keputusan</option>
                                                    <option value="approved">Setujui &amp; unggah PDF bertanda tangan</option>
                                                    <option value="revision">Minta revisi ke Ormawa</option>
                                                    <option value="rejected">Tolak proposal</option>
                                                </select>
                                            </div>
                                            <div data-pembina-file-wrapper class="hidden rounded-lg border border-indigo-200 bg-indigo-50/60 p-3">
                                                <label for="pembina-file-${escapeHtml(p.id)}" class="block text-[11px] font-semibold text-indigo-900">
                                                    Proposal Bertanda Tangan Pembina (PDF, maks. 5 MB) *
                                                </label>
                                                <input
                                                    id="pembina-file-${escapeHtml(p.id)}"
                                                    type="file"
                                                    name="file_pembina_signed"
                                                    accept="application/pdf,.pdf"
                                                    class="mt-1.5 block w-full text-xs text-slate-700 file:mr-2 file:cursor-pointer file:rounded-md file:border-0 file:bg-white file:px-2.5 file:py-1 file:text-xs file:font-semibold file:text-indigo-700 file:ring-1 file:ring-inset file:ring-indigo-200"
                                                >
                                            </div>
                                            <div>
                                                <label class="sr-only" for="pembina-catatan-${escapeHtml(p.id)}">Catatan Pembina</label>
                                                <textarea id="pembina-catatan-${escapeHtml(p.id)}" name="catatan" rows="3" placeholder="Catatan review (opsional)" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"></textarea>
                                            </div>
                                            <button type="submit" class="w-full cursor-pointer rounded-lg bg-indigo-700 px-3 py-2 text-xs font-semibold text-white transition hover:bg-indigo-800 disabled:cursor-not-allowed disabled:opacity-60">
                                                Simpan Keputusan Pembina
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        `;
                    }).join('')}
                </div>
            `;
        }

        async function loadPembinaProposals() {
            el.pembinaProposalsList.innerHTML = '<p class="py-8 text-center text-sm text-slate-500">Memuat antrian proposal...</p>';
            try {
                const res = await apiRequest('/pembina/proposals');
                if (!res.ok) {
                    el.pembinaProposalsList.innerHTML = `<p class="py-8 text-center text-sm text-rose-700">${escapeHtml(extractApiError(res.data, 'Gagal memuat proposal Pembina.'))}</p>`;
                    return false;
                }
                pembinaProposals = Array.isArray(res.data?.data) ? res.data.data : [];
                renderPembinaProposals();
                if (el.staffOverviewPembinaQueue) el.staffOverviewPembinaQueue.textContent = pembinaProposals.length;
                return true;
            } catch {
                el.pembinaProposalsList.innerHTML = '<p class="py-8 text-center text-sm text-rose-700">Gagal terhubung ke server.</p>';
                return false;
            }
        }

        // Helper Riwayat Review untuk Pembina & Dekan
        function renderStaffHistoryList({ records, rolePrefix, searchEl, filterEl, countEl, badgeEl, listEl, emptyLabel }) {
            const term = (searchEl?.value || '').trim().toLocaleLowerCase('id');
            const filterVal = filterEl?.value || '';

            const filtered = records.filter((p) => {
                if (filterVal && classifyHistoryStatus(p.status) !== filterVal) return false;
                if (!term) return true;
                return [
                    p.judul_kegiatan,
                    p.deskripsi,
                    p.nama_pengaju,
                    p.nim_pengaju,
                    p.ormawa?.nama_ormawa,
                    p.ormawa?.singkatan,
                ].join(' ').toLocaleLowerCase('id').includes(term);
            });

            if (badgeEl) badgeEl.textContent = `${records.length} riwayat`;
            if (countEl) countEl.textContent = `${filtered.length} proposal`;

            if (filtered.length === 0) {
                listEl.innerHTML = `
                    <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center">
                        <p class="text-sm font-medium text-slate-700">${records.length ? 'Tidak ada riwayat yang cocok dengan filter.' : emptyLabel}</p>
                    </div>
                `;
                return;
            }

            listEl.innerHTML = `
                <div class="space-y-4">
                    ${filtered.map((p, idx) => {
                        const ormawaName = p.ormawa?.nama_ormawa || `Ormawa #${p.ormawa_id}`;
                        const ormawaTag = p.ormawa?.singkatan ? ` (${p.ormawa.singkatan})` : '';
                        const prodi = window.getProdiFromNim?.(p.nim_pengaju);
                        const hasProposalFile = p.file_proposal_available !== false && Boolean(p.file_proposal_path || p.file_proposal_url);
                        const proposalFileMissing = Boolean(p.file_proposal_path) && p.file_proposal_available === false;
                        const hasSignedFile = p.file_pembina_signed_available !== false && Boolean(p.file_pembina_signed_path || p.file_pembina_signed_url);
                        const signedFileMissing = Boolean(p.file_pembina_signed_path) && p.file_pembina_signed_available === false;
                        const hasFinalFile = isApprovedDekanStatus(p.status) && p.file_final_available !== false && Boolean(p.file_final_path || p.file_final_url);
                        const finalFileMissing = isApprovedDekanStatus(p.status) && Boolean(p.file_final_path) && p.file_final_available === false;
                        const pengajuDisplay = p.nama_pengaju
                            ? `${escapeHtml(p.nama_pengaju)} &bull; <strong class="font-mono text-slate-700">${escapeHtml(p.nim_pengaju || '-')}</strong>`
                            : `<strong class="font-mono text-slate-700">${escapeHtml(p.nim_pengaju || '-')}</strong>`;

                        return `
                            <article class="rounded-xl border border-slate-200 p-4">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex h-6 min-w-6 items-center justify-center rounded-md bg-slate-100 px-1.5 text-[11px] font-semibold tabular-nums text-slate-600">${idx + 1}</span>
                                            <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/20">
                                                ${escapeHtml(ormawaName + ormawaTag)}
                                            </span>
                                        </div>
                                        <h3 class="mt-2 text-sm font-bold text-slate-900 sm:text-base">${escapeHtml(p.judul_kegiatan)}</h3>
                                        <p class="mt-1 text-xs text-slate-500">
                                            Pengaju: ${pengajuDisplay}${prodi ? ` (${escapeHtml(prodi)})` : ''}
                                            &bull; Pelaksanaan: <strong class="text-slate-700">${escapeHtml(window.formatDate(p.tanggal_pelaksanaan))}</strong>
                                            &bull; Anggaran: <strong class="text-indigo-700">${escapeHtml(window.formatRupiah(p.anggaran))}</strong>
                                        </p>
                                    </div>
                                    ${proposalStatusBadgeHtml(p.status)}
                                </div>

                                <p class="mt-2.5 text-xs leading-relaxed text-slate-600 whitespace-pre-line">${escapeHtml(p.deskripsi || '-')}</p>

                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                    ${hasProposalFile ? `
                                        <button type="button" data-proposal-file-preview="/${rolePrefix}/proposals/${escapeHtml(p.id)}/file/proposal" class="inline-flex cursor-pointer items-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 disabled:cursor-not-allowed disabled:opacity-60">
                                            Preview Proposal
                                        </button>
                                        <button type="button" data-proposal-file-download="/${rolePrefix}/proposals/${escapeHtml(p.id)}/file/proposal?download=1" data-filename="proposal-${escapeHtml(p.id)}.pdf" class="inline-flex cursor-pointer items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60">
                                            Unduh Proposal
                                        </button>
                                    ` : (proposalFileMissing ? `
                                        <span class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-800">Berkas proposal (PDF) belum tersalin di storage server.</span>
                                    ` : '')}
                                    ${hasSignedFile ? `
                                        <button type="button" data-proposal-file-preview="/${rolePrefix}/proposals/${escapeHtml(p.id)}/file/pembina_signed" class="inline-flex cursor-pointer items-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 disabled:cursor-not-allowed disabled:opacity-60">
                                            Preview TTD Pembina
                                        </button>
                                        <button type="button" data-proposal-file-download="/${rolePrefix}/proposals/${escapeHtml(p.id)}/file/pembina_signed?download=1" data-filename="proposal-ttd-pembina-${escapeHtml(p.id)}.pdf" class="inline-flex cursor-pointer items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60">
                                            Unduh TTD Pembina
                                        </button>
                                    ` : (signedFileMissing ? `
                                        <span class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-800">Berkas TTD Pembina belum tersalin di server.</span>
                                    ` : '')}
                                    ${hasFinalFile ? `
                                        <button type="button" data-proposal-file-preview="/${rolePrefix}/proposals/${escapeHtml(p.id)}/file/final" class="inline-flex cursor-pointer items-center rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100 disabled:cursor-not-allowed disabled:opacity-60">
                                            Preview Disposisi Final
                                        </button>
                                        <button type="button" data-proposal-file-download="/${rolePrefix}/proposals/${escapeHtml(p.id)}/file/final?download=1" data-filename="disposisi-final-${escapeHtml(p.id)}.pdf" class="inline-flex cursor-pointer items-center rounded-lg bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-800 disabled:cursor-not-allowed disabled:opacity-60">
                                            Unduh Disposisi Final
                                        </button>
                                    ` : (finalFileMissing ? `
                                        <span class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-800">Berkas disposisi final belum tersalin di server.</span>
                                    ` : '')}
                                </div>

                                ${renderApprovalLogs(p.approval_logs)}
                            </article>
                        `;
                    }).join('')}
                </div>
            `;
        }

        async function fetchHistoryWithFallback(endpoints, pendingStatusToExclude) {
            let lastRes = null;
            for (const ep of endpoints) {
                const res = await apiRequest(ep);
                lastRes = res;
                if (res.ok && Array.isArray(res.data?.data)) {
                    return {
                        ok: true,
                        data: res.data.data.filter((p) => p.status !== pendingStatusToExclude && p.status !== 'draft'),
                    };
                }
                if (res.status !== 404 && res.status !== 405) {
                    return { ok: false, message: extractApiError(res.data, 'Gagal memuat riwayat proposal.') };
                }
            }
            return { ok: false, message: extractApiError(lastRes?.data, 'Endpoint riwayat belum tersedia di server.') };
        }

        function renderPembinaHistory() {
            renderStaffHistoryList({
                records: pembinaHistory,
                rolePrefix: 'pembina',
                searchEl: el.pembinaHistorySearch,
                filterEl: el.pembinaHistoryFilter,
                countEl: el.pembinaHistoryResultCount,
                badgeEl: el.pembinaHistoryCountBadge,
                listEl: el.pembinaHistoryList,
                emptyLabel: 'Belum ada riwayat proposal yang direview Pembina.',
            });
        }

        async function loadPembinaHistory() {
            if (!el.pembinaHistoryList) return false;
            el.pembinaHistoryList.innerHTML = '<p class="py-8 text-center text-sm text-slate-500">Memuat riwayat proposal...</p>';
            try {
                const res = await fetchHistoryWithFallback(
                    ['/pembina/proposals/history', '/pembina/history', '/pembina/proposals?history=1'],
                    'submitted'
                );
                if (!res.ok) {
                    el.pembinaHistoryList.innerHTML = `<p class="py-8 text-center text-sm text-rose-700">${escapeHtml(res.message)}</p>`;
                    return false;
                }
                pembinaHistory = res.data;
                renderPembinaHistory();
                if (el.staffOverviewPembinaHistory) el.staffOverviewPembinaHistory.textContent = pembinaHistory.length;
                return true;
            } catch {
                el.pembinaHistoryList.innerHTML = '<p class="py-8 text-center text-sm text-rose-700">Gagal terhubung ke server.</p>';
                return false;
            }
        }

        // ========================
        // DEKAN (TAHAP 2)
        // ========================
        function renderDekanProposals() {
            const term = el.dekanSearch.value.trim().toLocaleLowerCase('id');
            const list = dekanProposals.filter((p) => {
                if (!term) return true;
                return [
                    p.judul_kegiatan,
                    p.deskripsi,
                    p.nama_pengaju,
                    p.nim_pengaju,
                    p.ormawa?.nama_ormawa,
                    p.ormawa?.singkatan,
                ].join(' ').toLocaleLowerCase('id').includes(term);
            });

            el.dekanQueueBadge.textContent = `${dekanProposals.length} menunggu`;
            el.dekanResultCount.textContent = `${list.length} proposal`;

            if (list.length === 0) {
                el.dekanProposalsList.innerHTML = `
                    <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center">
                        <p class="text-sm font-medium text-slate-700">${dekanProposals.length ? 'Tidak ada proposal yang cocok dengan pencarian.' : 'Tidak ada proposal yang menunggu review Dekan.'}</p>
                    </div>
                `;
                return;
            }

            el.dekanProposalsList.innerHTML = `
                <div class="space-y-4">
                    ${list.map((p, idx) => {
                        const ormawaName = p.ormawa?.nama_ormawa || `Ormawa #${p.ormawa_id}`;
                        const ormawaTag = p.ormawa?.singkatan ? ` (${p.ormawa.singkatan})` : '';
                        const hasProposalFile = p.file_proposal_available !== false && Boolean(p.file_proposal_path || p.file_proposal_url);
                        const proposalFileMissing = Boolean(p.file_proposal_path) && p.file_proposal_available === false;
                        const hasSignedFile = p.file_pembina_signed_available !== false && Boolean(p.file_pembina_signed_path || p.file_pembina_signed_url);
                        const signedFileMissing = Boolean(p.file_pembina_signed_path) && p.file_pembina_signed_available === false;
                        const prodi = window.getProdiFromNim?.(p.nim_pengaju);
                        const pengajuDisplay = p.nama_pengaju
                            ? `${escapeHtml(p.nama_pengaju)} &bull; <strong class="font-mono text-slate-700">${escapeHtml(p.nim_pengaju || '-')}</strong>`
                            : `<strong class="font-mono text-slate-700">${escapeHtml(p.nim_pengaju || '-')}</strong>`;

                        return `
                            <article class="rounded-xl border border-slate-200 p-4 lg:p-5">
                                <div class="grid gap-5 lg:grid-cols-12">
                                    <div class="lg:col-span-7">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex h-6 min-w-6 items-center justify-center rounded-md bg-slate-100 px-1.5 text-[11px] font-semibold tabular-nums text-slate-600">${idx + 1}</span>
                                            <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/20">
                                                ${escapeHtml(ormawaName + ormawaTag)}
                                            </span>
                                            ${proposalStatusBadgeHtml(p.status)}
                                        </div>
                                        <h3 class="mt-2 text-base font-bold text-slate-900">${escapeHtml(p.judul_kegiatan)}</h3>
                                        <p class="mt-1 text-xs text-slate-500">
                                            Pengaju: ${pengajuDisplay}${prodi ? ` (${escapeHtml(prodi)})` : ''}
                                            &bull; Pelaksanaan: <strong class="text-slate-700">${escapeHtml(window.formatDate(p.tanggal_pelaksanaan))}</strong>
                                            &bull; Anggaran: <strong class="text-indigo-700">${escapeHtml(window.formatRupiah(p.anggaran))}</strong>
                                        </p>
                                        <p class="mt-2.5 text-xs leading-relaxed text-slate-600 whitespace-pre-line sm:text-sm">${escapeHtml(p.deskripsi || '-')}</p>
                                        <div class="mt-3 flex flex-wrap gap-1.5">
                                            ${hasProposalFile ? `
                                                <button type="button" data-proposal-file-preview="/dekan/proposals/${escapeHtml(p.id)}/file/proposal" class="inline-flex cursor-pointer items-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 disabled:cursor-not-allowed disabled:opacity-60">
                                                    Preview Proposal Awal
                                                </button>
                                                <button type="button" data-proposal-file-download="/dekan/proposals/${escapeHtml(p.id)}/file/proposal?download=1" data-filename="proposal-${escapeHtml(p.id)}.pdf" class="inline-flex cursor-pointer items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60">
                                                    Unduh Proposal Awal
                                                </button>
                                            ` : (proposalFileMissing ? `
                                                <span class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-800">Berkas proposal awal belum tersalin di storage server.</span>
                                            ` : '')}
                                            ${hasSignedFile ? `
                                                <button type="button" data-proposal-file-preview="/dekan/proposals/${escapeHtml(p.id)}/file/pembina_signed" class="inline-flex cursor-pointer items-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 disabled:cursor-not-allowed disabled:opacity-60">
                                                    Preview TTD Pembina
                                                </button>
                                                <button type="button" data-proposal-file-download="/dekan/proposals/${escapeHtml(p.id)}/file/pembina_signed?download=1" data-filename="proposal-ttd-pembina-${escapeHtml(p.id)}.pdf" class="inline-flex cursor-pointer items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60">
                                                    Unduh TTD Pembina
                                                </button>
                                            ` : (signedFileMissing ? `
                                                <span class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-800">Berkas TTD Pembina belum tersalin di server.</span>
                                            ` : '')}
                                        </div>
                                        ${renderApprovalLogs(p.approval_logs)}
                                    </div>

                                    <div class="lg:col-span-5">
                                        <form data-dekan-review-form data-proposal-id="${escapeHtml(p.id)}" class="space-y-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                                            <p class="text-xs font-bold text-slate-800">Keputusan Review Dekan</p>
                                            <div>
                                                <label class="sr-only" for="dekan-aksi-${escapeHtml(p.id)}">Aksi Dekan</label>
                                                <select id="dekan-aksi-${escapeHtml(p.id)}" name="aksi" data-dekan-aksi required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15">
                                                    <option value="">Pilih keputusan</option>
                                                    <option value="approved">Setujui &amp; unggah berkas BAUAK</option>
                                                    <option value="revision">Minta revisi ke Ormawa</option>
                                                    <option value="rejected">Tolak proposal</option>
                                                </select>
                                            </div>
                                            <div data-dekan-file-wrapper class="hidden rounded-lg border border-emerald-200 bg-emerald-50/60 p-3">
                                                <label for="dekan-file-${escapeHtml(p.id)}" class="block text-[11px] font-semibold text-emerald-900">
                                                    Berkas Disposisi Final BAUAK (PDF, maks. 5 MB) *
                                                </label>
                                                <input
                                                    id="dekan-file-${escapeHtml(p.id)}"
                                                    type="file"
                                                    name="file_final"
                                                    accept="application/pdf,.pdf"
                                                    class="mt-1.5 block w-full text-xs text-slate-700 file:mr-2 file:cursor-pointer file:rounded-md file:border-0 file:bg-white file:px-2.5 file:py-1 file:text-xs file:font-semibold file:text-emerald-700 file:ring-1 file:ring-inset file:ring-emerald-200"
                                                >
                                            </div>
                                            <div>
                                                <label class="sr-only" for="dekan-catatan-${escapeHtml(p.id)}">Catatan Dekan</label>
                                                <textarea id="dekan-catatan-${escapeHtml(p.id)}" name="catatan" rows="3" placeholder="Catatan review (opsional)" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"></textarea>
                                            </div>
                                            <button type="submit" class="w-full cursor-pointer rounded-lg bg-indigo-700 px-3 py-2 text-xs font-semibold text-white transition hover:bg-indigo-800 disabled:cursor-not-allowed disabled:opacity-60">
                                                Simpan Keputusan Dekan
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        `;
                    }).join('')}
                </div>
            `;
        }

        async function loadDekanProposals() {
            el.dekanProposalsList.innerHTML = '<p class="py-8 text-center text-sm text-slate-500">Memuat antrian proposal...</p>';
            try {
                const res = await apiRequest('/dekan/proposals');
                if (!res.ok) {
                    el.dekanProposalsList.innerHTML = `<p class="py-8 text-center text-sm text-rose-700">${escapeHtml(extractApiError(res.data, 'Gagal memuat proposal Dekan.'))}</p>`;
                    return false;
                }
                dekanProposals = Array.isArray(res.data?.data) ? res.data.data : [];
                renderDekanProposals();
                if (el.staffOverviewDekanQueue) el.staffOverviewDekanQueue.textContent = dekanProposals.length;
                return true;
            } catch {
                el.dekanProposalsList.innerHTML = '<p class="py-8 text-center text-sm text-rose-700">Gagal terhubung ke server.</p>';
                return false;
            }
        }

        function renderDekanHistory() {
            renderStaffHistoryList({
                records: dekanHistory,
                rolePrefix: 'dekan',
                searchEl: el.dekanHistorySearch,
                filterEl: el.dekanHistoryFilter,
                countEl: el.dekanHistoryResultCount,
                badgeEl: el.dekanHistoryCountBadge,
                listEl: el.dekanHistoryList,
                emptyLabel: 'Belum ada riwayat proposal yang direview Dekan.',
            });
        }

        async function loadDekanHistory() {
            if (!el.dekanHistoryList) return false;
            el.dekanHistoryList.innerHTML = '<p class="py-8 text-center text-sm text-slate-500">Memuat riwayat proposal...</p>';
            try {
                const res = await fetchHistoryWithFallback(
                    ['/dekan/proposals/history', '/dekan/history', '/dekan/proposals?history=1'],
                    'approved_pembina'
                );
                if (!res.ok) {
                    el.dekanHistoryList.innerHTML = `<p class="py-8 text-center text-sm text-rose-700">${escapeHtml(res.message)}</p>`;
                    return false;
                }
                dekanHistory = res.data;
                renderDekanHistory();
                if (el.staffOverviewDekanHistory) el.staffOverviewDekanHistory.textContent = dekanHistory.length;
                return true;
            } catch {
                el.dekanHistoryList.innerHTML = '<p class="py-8 text-center text-sm text-rose-700">Gagal terhubung ke server.</p>';
                return false;
            }
        }

        // ========================
        // EVENT LISTENERS
        // ========================
        el.fileInput?.addEventListener('change', () => {
            const file = el.fileInput.files[0];
            if (!file) {
                el.pdfFileName.textContent = 'Pilih dokumen PDF SK Pengurus';
                el.pdfFileMeta.textContent = 'Format .pdf, maksimal 2 MB';
                return;
            }
            el.pdfFileName.textContent = file.name;
            el.pdfFileMeta.textContent = `${(file.size / 1024).toFixed(1)} KB`;
        });

        el.formSk?.addEventListener('submit', async (e) => {
            e.preventDefault();
            el.skSuccessBox.classList.add('hidden');
            el.skErrorBox.classList.add('hidden');

            const nimSekretarisVal = el.nimSekretarisInput ? el.nimSekretarisInput.value.trim() : '';
            if (el.nimSekretarisInput) {
                if (!/^\d+$/.test(nimSekretarisVal)) {
                    showBanner(el.skErrorBox, 'NIM Sekretaris hanya boleh berisi angka.', 'error');
                    el.nimSekretarisInput.focus();
                    return;
                }
                if (currentDashboardUser?.nim && nimSekretarisVal === String(currentDashboardUser.nim).trim()) {
                    showBanner(el.skErrorBox, 'NIM Sekretaris tidak boleh sama dengan NIM pengaju.', 'error');
                    el.nimSekretarisInput.focus();
                    return;
                }
            }

            const file = el.fileInput.files[0];
            const check = isValidPdf(file, 2048 * 1024);
            if (!check.ok) {
                showBanner(el.skErrorBox, check.message, 'error');
                return;
            }

            const formData = new FormData();
            formData.append('ormawa_id', el.ormawaSelect.value);
            formData.append('periode', el.periodeInput.value.trim());
            if (el.nimSekretarisInput) {
                formData.append('nim_sekretaris', nimSekretarisVal);
            }
            formData.append('file_sk', file);

            el.btnSubmitSk.disabled = true;
            el.btnSubmitSk.textContent = 'Mengunggah...';

            try {
                const res = await apiRequest('/sk/submit', {
                    method: 'POST',
                    body: formData,
                });

                if (!res.ok) {
                    showBanner(el.skErrorBox, extractApiError(res.data, 'Gagal mengajukan SK.'), 'error');
                    return;
                }

                showBanner(el.skSuccessBox, res.data?.message || 'Dokumen SK berhasil diunggah, menunggu verifikasi Admin.', 'success');
                el.formSk.reset();
                el.pdfFileName.textContent = 'Pilih dokumen PDF SK Pengurus';
                el.pdfFileMeta.textContent = 'Format .pdf, maksimal 2 MB';

                await loadSkStatus(false);
            } catch {
                showBanner(el.skErrorBox, 'Gagal terhubung ke server.', 'error');
            } finally {
                el.btnSubmitSk.textContent = 'Ajukan SK Pengurus';
                if (el.pendingLockBox.classList.contains('hidden')) {
                    el.btnSubmitSk.disabled = false;
                }
            }
        });

        // Proposal Create
        el.anggaranInput?.addEventListener('input', () => {
            el.anggaranPreview.textContent = window.formatRupiah(el.anggaranInput.value || 0);
        });

        el.proposalFileInput?.addEventListener('change', () => {
            const file = el.proposalFileInput.files[0];
            if (!file) {
                el.proposalFileName.textContent = 'Pilih dokumen PDF Proposal';
                el.proposalFileMeta.textContent = 'Format .pdf, maksimal 5 MB';
                return;
            }
            el.proposalFileName.textContent = file.name;
            el.proposalFileMeta.textContent = `${(file.size / 1024).toFixed(1)} KB`;
        });

        el.formProposal?.addEventListener('submit', async (e) => {
            e.preventDefault();
            el.proposalSuccessBox.classList.add('hidden');
            el.proposalErrorBox.classList.add('hidden');

            const file = el.proposalFileInput.files[0];
            const check = isValidPdf(file, 5120 * 1024);
            if (!check.ok) {
                showBanner(el.proposalErrorBox, check.message, 'error');
                return;
            }

            const formData = new FormData();
            formData.append('judul_kegiatan', el.judulInput.value.trim());
            formData.append('deskripsi', el.deskripsiInput.value.trim());
            formData.append('tanggal_pelaksanaan', el.tanggalInput.value);
            formData.append('anggaran', el.anggaranInput.value);
            formData.append('file_proposal', file);

            el.btnSubmitProposal.disabled = true;
            el.btnSubmitProposal.textContent = 'Mengajukan...';

            try {
                const res = await apiRequest('/ormawa/proposals', {
                    method: 'POST',
                    body: formData,
                });

                if (!res.ok) {
                    showBanner(el.proposalErrorBox, extractApiError(res.data, 'Gagal mengajukan proposal.'), 'error');
                    return;
                }

                showBanner(el.proposalSuccessBox, res.data?.message || 'Proposal berhasil diajukan ke Pembina.', 'success');
                el.formProposal.reset();
                el.anggaranPreview.textContent = 'Rp 0';
                el.proposalFileName.textContent = 'Pilih dokumen PDF Proposal';
                el.proposalFileMeta.textContent = 'Format .pdf, maksimal 5 MB';

                await loadOrmawaProposals();
            } catch {
                showBanner(el.proposalErrorBox, 'Gagal terhubung ke server.', 'error');
            } finally {
                el.btnSubmitProposal.disabled = false;
                el.btnSubmitProposal.textContent = 'Ajukan Proposal ke Pembina';
            }
        });

        // Proposal Resubmit & Download Final
        el.ormawaProposalSearch?.addEventListener('input', renderOrmawaProposals);
        el.ormawaProposalFilter?.addEventListener('change', renderOrmawaProposals);

        el.ormawaProposalsContainer?.addEventListener('submit', async (event) => {
            const form = event.target.closest('[data-resubmit-form]');
            if (!form) return;

            event.preventDefault();
            el.ormawaProposalActionMsg.classList.add('hidden');

            const fileInput = form.querySelector('input[name="file_proposal"]');
            const file = fileInput?.files?.[0];
            const check = isValidPdf(file, 5120 * 1024);
            if (!check.ok) {
                showBanner(el.ormawaProposalActionMsg, check.message, 'error');
                return;
            }

            const button = form.querySelector('button[type="submit"]');
            button.disabled = true;
            button.textContent = 'Mengunggah...';

            try {
                const formData = new FormData();
                formData.append('file_proposal', file);
                const proposalId = encodeURIComponent(form.dataset.proposalId);
                const res = await apiRequest(`/ormawa/proposals/${proposalId}/resubmit`, {
                    method: 'POST',
                    body: formData,
                });

                if (!res.ok) {
                    showBanner(el.ormawaProposalActionMsg, extractApiError(res.data, 'Gagal mengunggah ulang revisi.'), 'error');
                    return;
                }

                await loadOrmawaProposals();
                showBanner(el.ormawaProposalActionMsg, res.data?.message || 'Revisi proposal berhasil diunggah ulang.', 'success');
            } catch {
                showBanner(el.ormawaProposalActionMsg, 'Gagal terhubung ke server saat mengunggah revisi.', 'error');
            } finally {
                button.disabled = false;
                button.textContent = 'Kirim Ulang / Revisi';
            }
        });

        function bindProposalFileActions(container, messageEl, isSection = false) {
            container?.addEventListener('click', async (event) => {
                const previewBtn = event.target.closest('[data-proposal-file-preview]');
                const downloadBtn = event.target.closest('[data-proposal-file-download]');
                const button = previewBtn || downloadBtn;
                if (!button) return;

                messageEl?.classList.add('hidden');
                const originalText = button.textContent;
                button.disabled = true;
                button.textContent = previewBtn ? 'Membuka...' : 'Mengunduh...';

                try {
                    const result = previewBtn
                        ? await window.previewAuthenticatedFile(previewBtn.dataset.proposalFilePreview)
                        : await window.downloadAuthenticatedFile(
                            downloadBtn.dataset.proposalFileDownload,
                            downloadBtn.dataset.filename || 'proposal.pdf'
                        );

                    if (!result.ok) {
                        const msg = result.message || 'Berkas PDF gagal dibuka.';
                        if (isSection) {
                            showSectionBanner(messageEl, msg, 'error');
                        } else {
                            showBanner(messageEl, msg, 'error');
                        }
                    }
                } finally {
                    button.disabled = false;
                    button.textContent = originalText;
                }
            });
        }

        bindProposalFileActions(el.ormawaProposalsContainer, el.ormawaProposalActionMsg, false);
        bindProposalFileActions(el.pembinaProposalsList, el.pembinaMessage, true);
        bindProposalFileActions(el.pembinaHistoryList, el.pembinaMessage, true);
        bindProposalFileActions(el.dekanProposalsList, el.dekanMessage, true);
        bindProposalFileActions(el.dekanHistoryList, el.dekanMessage, true);

        el.ormawaProposalsContainer?.addEventListener('click', async (event) => {
            const button = event.target.closest('[data-download-final]');
            if (!button) return;

            el.ormawaProposalActionMsg.classList.add('hidden');
            button.disabled = true;
            const originalText = button.textContent;
            button.textContent = 'Mengunduh...';

            try {
                const proposalId = encodeURIComponent(button.dataset.downloadFinal);
                const safeTitle = String(button.dataset.downloadTitle || 'proposal')
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/(^-|-$)/g, '') || 'proposal';
                const result = await window.downloadAuthenticatedFile(
                    `/ormawa/proposals/${proposalId}/download-final`,
                    `disposisi-final-${safeTitle}.pdf`
                );

                if (!result.ok) {
                    showBanner(el.ormawaProposalActionMsg, result.message || 'Berkas final gagal diunduh.', 'error');
                }
            } catch {
                showBanner(el.ormawaProposalActionMsg, 'Gagal mengunduh berkas final dari server.', 'error');
            } finally {
                button.disabled = false;
                button.textContent = originalText;
            }
        });

        el.btnRefreshOrmawaProposals?.addEventListener('click', async () => {
            el.btnRefreshOrmawaProposals.disabled = true;
            el.ormawaProposalActionMsg.classList.add('hidden');
            try {
                await loadOrmawaProposals();
            } finally {
                el.btnRefreshOrmawaProposals.disabled = false;
            }
        });

        // Admin
        el.adminSkSearch?.addEventListener('input', renderAdminSkList);
        el.adminSkStatusFilter?.addEventListener('change', loadAdminSkList);

        function bindMahasiswaSkFileActions(container) {
            container?.addEventListener('click', async (event) => {
                const previewBtn = event.target.closest('[data-sk-preview]');
                const downloadBtn = event.target.closest('[data-sk-download]');
                const button = previewBtn || downloadBtn;
                if (!button) return;

                const skId = encodeURIComponent(previewBtn ? previewBtn.dataset.skPreview : downloadBtn.dataset.skDownload);
                const originalText = button.textContent;
                button.disabled = true;
                button.textContent = previewBtn ? 'Membuka...' : 'Mengunduh...';

                try {
                    const result = previewBtn
                        ? await window.previewAuthenticatedFile(`/sk/${skId}/file`)
                        : await window.downloadAuthenticatedFile(`/sk/${skId}/file?download=1`, `sk-pengurus-${skId}.pdf`);

                    if (!result.ok) {
                        const msg = result.message || 'Berkas SK gagal dibuka.';
                        if (container === el.skHistoryContainer && el.skErrorBox) {
                            showBanner(el.skErrorBox, msg, 'error');
                        } else {
                            window.showToast?.(msg, 'error');
                        }
                    }
                } finally {
                    button.disabled = false;
                    button.textContent = originalText;
                }
            });
        }

        bindMahasiswaSkFileActions(el.skHistoryContainer);
        bindMahasiswaSkFileActions(el.pengurusSkContainer);

        // Preview / unduh PDF SK lewat endpoint API terautentikasi (GET /api/admin/sk/{id}/file)
        el.adminSkList?.addEventListener('click', async (event) => {
            const previewBtn = event.target.closest('[data-admin-sk-preview]');
            const downloadBtn = event.target.closest('[data-admin-sk-download]');
            const button = previewBtn || downloadBtn;
            if (!button) return;

            el.adminSkMessage.classList.add('hidden');
            const skId = encodeURIComponent(previewBtn ? previewBtn.dataset.adminSkPreview : downloadBtn.dataset.adminSkDownload);
            const originalText = button.textContent;
            button.disabled = true;
            button.textContent = previewBtn ? 'Membuka...' : 'Mengunduh...';

            try {
                const result = previewBtn
                    ? await window.previewAuthenticatedFile(`/admin/sk/${skId}/file`)
                    : await window.downloadAuthenticatedFile(`/admin/sk/${skId}/file?download=1`, `sk-pengurus-${skId}.pdf`);

                if (!result.ok) {
                    showSectionBanner(el.adminSkMessage, result.message || 'Berkas SK gagal dibuka.', 'error');
                }
            } finally {
                button.disabled = false;
                button.textContent = originalText;
            }
        });

        el.adminSkList?.addEventListener('submit', async (event) => {
            const form = event.target.closest('[data-admin-sk-form]');
            if (!form) return;

            event.preventDefault();
            const button = form.querySelector('button[type="submit"]');
            const formData = new FormData(form);
            button.disabled = true;
            button.textContent = 'Menyimpan...';
            el.adminSkMessage.classList.add('hidden');

            try {
                const skId = encodeURIComponent(form.dataset.skId);
                const res = await apiRequest(`/admin/sk/${skId}/verify`, {
                    method: 'POST',
                    body: JSON.stringify({
                        status: formData.get('status'),
                        catatan_admin: String(formData.get('catatan_admin') || '').trim(),
                    }),
                });

                if (!res.ok) {
                    showSectionBanner(el.adminSkMessage, extractApiError(res.data, 'Status SK gagal diperbarui.'), 'error');
                    return;
                }

                el.adminSkStatusFilter.value = '';
                const refreshed = await loadAdminSkList();
                if (refreshed) {
                    showSectionBanner(el.adminSkMessage, res.data?.message || 'Status SK berhasil diperbarui.', 'success');
                }
            } catch {
                showSectionBanner(el.adminSkMessage, 'Gagal terhubung ke server saat memperbarui status SK.', 'error');
            } finally {
                button.disabled = false;
                button.textContent = 'Simpan Status';
            }
        });

        el.btnRefreshAdminSk?.addEventListener('click', async () => {
            el.btnRefreshAdminSk.disabled = true;
            el.adminSkMessage.classList.add('hidden');
            el.adminSkStatusFilter.value = '';
            try {
                await loadAdminSkList();
            } finally {
                el.btnRefreshAdminSk.disabled = false;
            }
        });

        // Pembina
        el.pembinaSearch?.addEventListener('input', renderPembinaProposals);
        el.pembinaHistorySearch?.addEventListener('input', renderPembinaHistory);
        el.pembinaHistoryFilter?.addEventListener('change', renderPembinaHistory);

        el.pembinaProposalsList?.addEventListener('change', (event) => {
            const select = event.target.closest('[data-pembina-aksi]');
            if (!select) return;

            const form = select.closest('form');
            const wrapper = form?.querySelector('[data-pembina-file-wrapper]');
            const fileInput = wrapper?.querySelector('input[type="file"]');
            const needFile = select.value === 'approved';

            wrapper?.classList.toggle('hidden', !needFile);
            if (fileInput) {
                fileInput.required = needFile;
                if (!needFile) fileInput.value = '';
            }
        });

        el.pembinaProposalsList?.addEventListener('submit', async (event) => {
            const form = event.target.closest('[data-pembina-review-form]');
            if (!form) return;

            event.preventDefault();
            el.pembinaMessage.classList.add('hidden');

            const aksi = form.querySelector('select[name="aksi"]')?.value || '';
            const catatan = form.querySelector('textarea[name="catatan"]')?.value.trim() || '';
            const fileInput = form.querySelector('input[type="file"]');
            const signedPdf = fileInput?.files?.[0] || null;

            if (aksi === 'approved') {
                const check = isValidPdf(signedPdf, 5120 * 1024);
                if (!check.ok) {
                    showSectionBanner(el.pembinaMessage, `File proposal bertanda tangan Pembina wajib valid: ${check.message}`, 'error');
                    return;
                }
            }

            const buildPembinaFormData = (fileKey) => {
                const fd = new FormData();
                fd.append('aksi', aksi);
                fd.append('catatan', catatan);
                if (aksi === 'approved' && signedPdf) {
                    fd.append(fileKey, signedPdf);
                }
                return fd;
            };

            const button = form.querySelector('button[type="submit"]');
            button.disabled = true;
            button.textContent = 'Menyimpan...';

            try {
                const proposalId = encodeURIComponent(form.dataset.proposalId);
                let res = await apiRequest(`/pembina/proposals/${proposalId}/review`, {
                    method: 'POST',
                    body: buildPembinaFormData('file_pembina_signed'),
                });

                if (!res.ok && res.status === 422 && aksi === 'approved' && signedPdf && res.data?.errors) {
                    const altFileKey = Object.keys(res.data.errors).find(
                        (k) => k.startsWith('file') && k !== 'file_pembina_signed'
                    );
                    if (altFileKey) {
                        res = await apiRequest(`/pembina/proposals/${proposalId}/review`, {
                            method: 'POST',
                            body: buildPembinaFormData(altFileKey),
                        });
                    }
                }

                if (!res.ok) {
                    showSectionBanner(el.pembinaMessage, extractApiError(res.data, 'Keputusan Pembina gagal disimpan.'), 'error');
                    return;
                }

                const [refreshed] = await Promise.all([loadPembinaProposals(), loadPembinaHistory()]);
                if (refreshed) {
                    showSectionBanner(el.pembinaMessage, res.data?.message || 'Keputusan Pembina berhasil disimpan.', 'success');
                }
            } catch {
                showSectionBanner(el.pembinaMessage, 'Gagal terhubung ke server saat menyimpan review.', 'error');
            } finally {
                button.disabled = false;
                button.textContent = 'Simpan Keputusan Pembina';
            }
        });

        el.btnRefreshPembina?.addEventListener('click', async () => {
            el.btnRefreshPembina.disabled = true;
            el.pembinaMessage.classList.add('hidden');
            try {
                await Promise.all([loadPembinaProposals(), loadPembinaHistory()]);
            } finally {
                el.btnRefreshPembina.disabled = false;
            }
        });

        el.btnRefreshPembinaHistory?.addEventListener('click', async () => {
            el.btnRefreshPembinaHistory.disabled = true;
            try {
                await loadPembinaHistory();
            } finally {
                el.btnRefreshPembinaHistory.disabled = false;
            }
        });

        // Dekan
        el.dekanSearch?.addEventListener('input', renderDekanProposals);
        el.dekanHistorySearch?.addEventListener('input', renderDekanHistory);
        el.dekanHistoryFilter?.addEventListener('change', renderDekanHistory);

        el.dekanProposalsList?.addEventListener('change', (event) => {
            const select = event.target.closest('[data-dekan-aksi]');
            if (!select) return;

            const form = select.closest('form');
            const wrapper = form?.querySelector('[data-dekan-file-wrapper]');
            const fileInput = wrapper?.querySelector('input[name="file_final"]');
            const needFile = select.value === 'approved';

            wrapper?.classList.toggle('hidden', !needFile);
            if (fileInput) {
                fileInput.required = needFile;
                if (!needFile) fileInput.value = '';
            }
        });

        el.dekanProposalsList?.addEventListener('submit', async (event) => {
            const form = event.target.closest('[data-dekan-review-form]');
            if (!form) return;

            event.preventDefault();
            el.dekanMessage.classList.add('hidden');

            const aksi = form.querySelector('select[name="aksi"]')?.value || '';
            const catatan = form.querySelector('textarea[name="catatan"]')?.value.trim() || '';
            const fileInput = form.querySelector('input[name="file_final"]');
            const fileFinal = fileInput?.files?.[0] || null;

            const formData = new FormData();
            formData.append('aksi', aksi);
            formData.append('catatan', catatan);

            if (aksi === 'approved') {
                const check = isValidPdf(fileFinal, 5120 * 1024);
                if (!check.ok) {
                    showSectionBanner(el.dekanMessage, `Berkas final BAUAK wajib valid: ${check.message}`, 'error');
                    return;
                }
                formData.append('file_final', fileFinal);
            }

            const button = form.querySelector('button[type="submit"]');
            button.disabled = true;
            button.textContent = 'Menyimpan...';

            try {
                const proposalId = encodeURIComponent(form.dataset.proposalId);
                const res = await apiRequest(`/dekan/proposals/${proposalId}/review`, {
                    method: 'POST',
                    body: formData,
                });

                if (!res.ok) {
                    showSectionBanner(el.dekanMessage, extractApiError(res.data, 'Keputusan Dekan gagal disimpan.'), 'error');
                    return;
                }

                const [refreshed] = await Promise.all([loadDekanProposals(), loadDekanHistory()]);
                if (refreshed) {
                    showSectionBanner(el.dekanMessage, res.data?.message || 'Keputusan Dekan berhasil disimpan.', 'success');
                }
            } catch {
                showSectionBanner(el.dekanMessage, 'Gagal terhubung ke server saat menyimpan review.', 'error');
            } finally {
                button.disabled = false;
                button.textContent = 'Simpan Keputusan Dekan';
            }
        });

        el.btnRefreshDekan?.addEventListener('click', async () => {
            el.btnRefreshDekan.disabled = true;
            el.dekanMessage.classList.add('hidden');
            try {
                await Promise.all([loadDekanProposals(), loadDekanHistory()]);
            } finally {
                el.btnRefreshDekan.disabled = false;
            }
        });

        el.btnRefreshDekanHistory?.addEventListener('click', async () => {
            el.btnRefreshDekanHistory.disabled = true;
            try {
                await loadDekanHistory();
            } finally {
                el.btnRefreshDekanHistory.disabled = false;
            }
        });

        // ========================
        // VIEW SWITCHER MAHASISWA (MAHASISWA BIASA & PENGURUS ORMAWA) — TIDAK BERTUMPUK
        // ========================
        const MHS_BIASA_TAB_META = {
            'dashboard': { title: 'Dashboard Mahasiswa', hash: '#section-status' },
            'form-sk': { title: 'Pengajuan SK Pengurus', hash: '#section-form-sk' },
            'riwayat-sk-mhs': { title: 'Riwayat Status SK', hash: '#section-riwayat-sk-mhs' },
        };

        const MHS_PENGURUS_TAB_META = {
            'ringkasan': { title: 'Ringkasan Ormawa', hash: '#section-status' },
            'form-proposal': { title: 'Ajukan Proposal', hash: '#section-form-proposal' },
            'daftar-proposal': { title: 'Daftar Proposal', hash: '#section-daftar-proposal' },
            'riwayat-sk': { title: 'Status SK Pengurus', hash: '#section-riwayat-sk' },
        };

        const MHS_BIASA_HASH_TO_TAB = {
            '#section-status': 'dashboard',
            '#section-form-sk': 'form-sk',
            '#section-riwayat-sk-mhs': 'riwayat-sk-mhs',
        };

        const MHS_PENGURUS_HASH_TO_TAB = {
            '#section-status': 'ringkasan',
            '#section-form-proposal': 'form-proposal',
            '#section-daftar-proposal': 'daftar-proposal',
            '#section-riwayat-sk': 'riwayat-sk',
        };

        window.activateMahasiswaView = function (tabName, updateHash = true) {
            if (!currentDashboardUser || currentDashboardUser.user_type !== 'mahasiswa') return;

            const isPengurus = Boolean(currentDashboardUser.is_pengurus);
            const statusSection = document.getElementById('section-status');

            if (isPengurus) {
                if (!MHS_PENGURUS_TAB_META[tabName]) tabName = 'ringkasan';
                const statsSection = document.getElementById('section-ormawa-stats');
                const formProposalSection = document.getElementById('section-form-proposal');
                const daftarProposalSection = document.getElementById('section-daftar-proposal');
                const riwayatSkSection = document.getElementById('section-riwayat-sk');

                statusSection?.classList.toggle('hidden', tabName !== 'ringkasan');
                statsSection?.classList.toggle('hidden', tabName !== 'ringkasan');
                formProposalSection?.classList.toggle('hidden', tabName !== 'form-proposal');
                daftarProposalSection?.classList.toggle('hidden', tabName !== 'daftar-proposal');
                riwayatSkSection?.classList.toggle('hidden', tabName !== 'riwayat-sk');

                const targets = {
                    'ringkasan': [statusSection, statsSection],
                    'form-proposal': [formProposalSection],
                    'daftar-proposal': [daftarProposalSection],
                    'riwayat-sk': [riwayatSkSection],
                }[tabName] || [];
                targets.forEach((sec) => {
                    if (sec && !sec.classList.contains('hidden')) window.animateViewEnter?.(sec);
                });

                if (el.pageTitle) el.pageTitle.textContent = MHS_PENGURUS_TAB_META[tabName].title;
                window.setActiveSidebarItem?.(tabName);

                if (updateHash && window.location.hash !== MHS_PENGURUS_TAB_META[tabName].hash) {
                    history.replaceState(null, '', MHS_PENGURUS_TAB_META[tabName].hash);
                }
            } else {
                if (!MHS_BIASA_TAB_META[tabName]) tabName = 'dashboard';
                const formSkSection = document.getElementById('section-form-sk');
                const riwayatSkMhsSection = document.getElementById('section-riwayat-sk-mhs');

                statusSection?.classList.toggle('hidden', tabName !== 'dashboard');
                formSkSection?.classList.toggle('hidden', tabName !== 'form-sk');
                riwayatSkMhsSection?.classList.toggle('hidden', tabName !== 'riwayat-sk-mhs');

                const targets = {
                    'dashboard': [statusSection],
                    'form-sk': [formSkSection],
                    'riwayat-sk-mhs': [riwayatSkMhsSection],
                }[tabName] || [];
                targets.forEach((sec) => {
                    if (sec && !sec.classList.contains('hidden')) window.animateViewEnter?.(sec);
                });

                if (el.pageTitle) el.pageTitle.textContent = MHS_BIASA_TAB_META[tabName].title;
                window.setActiveSidebarItem?.(tabName);

                if (updateHash && window.location.hash !== MHS_BIASA_TAB_META[tabName].hash) {
                    history.replaceState(null, '', MHS_BIASA_TAB_META[tabName].hash);
                }
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        };

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-jump-mahasiswa-tab]');
            if (!btn) return;
            if (btn.hasAttribute('data-jump-ormawa-status') && el.ormawaProposalFilter) {
                el.ormawaProposalFilter.value = btn.dataset.jumpOrmawaStatus || '';
                renderOrmawaProposals();
            }
            window.activateMahasiswaView(btn.dataset.jumpMahasiswaTab);
        });

        window.addEventListener('hashchange', () => {
            if (!currentDashboardUser || currentDashboardUser.user_type !== 'mahasiswa') return;
            const mapped = currentDashboardUser.is_pengurus
                ? MHS_PENGURUS_HASH_TO_TAB[window.location.hash]
                : MHS_BIASA_HASH_TO_TAB[window.location.hash];
            if (mapped) window.activateMahasiswaView(mapped, false);
        });

        // ========================
        // VIEW SWITCHER STAF (PEMBINA / DEKAN) — TRANSISI MULUS
        // ========================
        const STAFF_TAB_META = {
            'account': { title: 'Informasi Akun', hash: '#section-status' },
            'pembina-review': { title: 'Review Proposal Pembina', hash: '#section-pembina-proposals' },
            'pembina-history': { title: 'Riwayat Review Pembina', hash: '#section-pembina-history' },
            'dekan-review': { title: 'Review Proposal Dekan', hash: '#section-dekan-proposals' },
            'dekan-history': { title: 'Riwayat Review Dekan', hash: '#section-dekan-history' },
        };

        const STAFF_HASH_TO_TAB = {
            '#section-status': 'account',
            '#section-pembina-proposals': 'pembina-review',
            '#section-pembina-history': 'pembina-history',
            '#section-dekan-proposals': 'dekan-review',
            '#section-dekan-history': 'dekan-history',
        };

        window.activateStaffView = function (tabName, updateHash = true) {
            if (!STAFF_TAB_META[tabName]) tabName = 'account';
            const statusSection = document.getElementById('section-status');

            statusSection?.classList.toggle('hidden', tabName !== 'account');
            el.staffOverviewSection?.classList.toggle('hidden', tabName !== 'account');
            el.pembinaSection?.classList.toggle('hidden', tabName !== 'pembina-review');
            el.pembinaHistorySection?.classList.toggle('hidden', tabName !== 'pembina-history');
            el.dekanSection?.classList.toggle('hidden', tabName !== 'dekan-review');
            el.dekanHistorySection?.classList.toggle('hidden', tabName !== 'dekan-history');

            const targetMap = {
                'account': [statusSection, el.staffOverviewSection],
                'pembina-review': [el.pembinaSection],
                'pembina-history': [el.pembinaHistorySection],
                'dekan-review': [el.dekanSection],
                'dekan-history': [el.dekanHistorySection],
            };
            (targetMap[tabName] || []).forEach((sec) => {
                if (sec && !sec.classList.contains('hidden')) {
                    window.animateViewEnter?.(sec);
                }
            });

            if (el.pageTitle) {
                el.pageTitle.textContent = STAFF_TAB_META[tabName].title;
            }
            window.setActiveSidebarItem?.(tabName);

            if (updateHash && window.location.hash !== STAFF_TAB_META[tabName].hash) {
                history.replaceState(null, '', STAFF_TAB_META[tabName].hash);
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        };

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-jump-staff-tab]');
            if (!btn) return;
            const tab = btn.dataset.jumpStaffTab;
            const roles = Array.isArray(currentDashboardUser?.roles)
                ? currentDashboardUser.roles.map((r) => String(r).toLowerCase())
                : [];
            if (roles.includes('admin')) {
                if (tab === 'pembina-review') {
                    window.activateAdminView?.('pembina');
                    el.pembinaHistorySection?.classList.add('hidden');
                } else if (tab === 'pembina-history') {
                    el.pembinaSection?.classList.add('hidden');
                    el.pembinaHistorySection?.classList.remove('hidden');
                    window.animateViewEnter?.(el.pembinaHistorySection);
                } else if (tab === 'dekan-review') {
                    window.activateAdminView?.('dekan');
                    el.dekanHistorySection?.classList.add('hidden');
                } else if (tab === 'dekan-history') {
                    el.dekanSection?.classList.add('hidden');
                    el.dekanHistorySection?.classList.remove('hidden');
                    window.animateViewEnter?.(el.dekanHistorySection);
                }
                return;
            }
            window.activateStaffView(tab);
        });

        window.addEventListener('hashchange', () => {
            if (!currentDashboardUser || currentDashboardUser.user_type !== 'staff') return;
            const roles = Array.isArray(currentDashboardUser.roles)
                ? currentDashboardUser.roles.map((r) => String(r).toLowerCase())
                : [];
            if (roles.includes('admin')) return;
            const mapped = STAFF_HASH_TO_TAB[window.location.hash];
            if (mapped) window.activateStaffView(mapped, false);
        });

        // ========================
        // RENDER UTAMA
        // ========================
        async function renderDashboard(user) {
            if (!user) return;
            currentDashboardUser = user;

            el.namaUser.textContent = `Halo, ${user.nama}`;
            el.infoMahasiswaBiasa.classList.add('hidden');
            el.mahasiswaBiasaSection.classList.add('hidden');
            el.mahasiswaBiasaSection.classList.remove('grid');
            el.pengurusSection.classList.add('hidden');
            el.adminSummarySection.classList.add('hidden');
            el.adminSkSection.classList.add('hidden');
            el.staffOverviewSection?.classList.add('hidden');
            el.staffOverviewPembinaCard?.classList.add('hidden');
            el.staffOverviewDekanCard?.classList.add('hidden');
            el.pembinaSection.classList.add('hidden');
            el.pembinaHistorySection?.classList.add('hidden');
            el.dekanSection.classList.add('hidden');
            el.dekanHistorySection?.classList.add('hidden');
            window.SipengkoAdminModules?.hideAll();
            document.getElementById('section-status')?.classList.remove('hidden');

            if (user.user_type === 'mahasiswa') {
                el.roleSubLabel.textContent = user.is_pengurus ? 'Pengurus Ormawa' : 'Akun Mahasiswa';
                el.metaLabel.textContent = 'NIM';
                el.metaValue.textContent = user.nim;
                const prodi = window.getProdiFromNim?.(user.nim, user.prodi);
                if (prodi && el.prodiBox && el.prodiValue) {
                    el.prodiValue.textContent = prodi;
                    el.prodiBox.classList.remove('hidden');
                } else {
                    el.prodiBox?.classList.add('hidden');
                }

                if (user.is_pengurus) {
                    const namaOrmawa = user.ormawa?.nama_ormawa || 'Ormawa';
                    const singkatan = user.ormawa?.singkatan ? ` (${user.ormawa.singkatan})` : '';
                    el.pageTitle.textContent = 'Ringkasan Ormawa';
                    el.statusUser.textContent = `Pengurus Aktif: ${namaOrmawa}${singkatan}`;
                    el.pengurusSection.classList.remove('hidden');
                    await Promise.all([loadOrmawaProposals(), loadSkStatus(true)]);
                    const initialTab = MHS_PENGURUS_HASH_TO_TAB[window.location.hash] || 'ringkasan';
                    window.activateMahasiswaView(initialTab, false);
                } else {
                    el.pageTitle.textContent = 'Dashboard Mahasiswa';
                    el.statusUser.textContent = 'Status: Mahasiswa Biasa (Belum mengaktifkan SK Pengurus)';
                    el.infoMahasiswaBiasa.classList.remove('hidden');
                    el.mahasiswaBiasaSection.classList.remove('hidden');
                    await Promise.all([loadOrmawas(user), loadSkStatus(false)]);
                    const initialTab = MHS_BIASA_HASH_TO_TAB[window.location.hash] || 'dashboard';
                    window.activateMahasiswaView(initialTab, false);
                }
            } else {
                el.prodiBox?.classList.add('hidden');
                const roles = Array.isArray(user.roles)
                    ? user.roles.map((r) => String(r).toLowerCase())
                    : [];
                const isAdmin = roles.includes('admin');
                const isPembina = roles.includes('pembina');
                const isDekan = roles.includes('dekan');

                const roleNames = [];
                if (isAdmin) roleNames.push('Admin');
                if (isPembina) roleNames.push('Pembina');
                if (isDekan) roleNames.push('Dekan');

                el.roleSubLabel.textContent = 'Akun Staf';
                el.metaLabel.textContent = 'ID Staff';
                el.metaValue.textContent = user.id_penduduk;
                el.statusUser.textContent = `Role Staf: ${roleNames.join(', ') || '-'}`;
                el.pageTitle.textContent = roleNames.length ? `Dashboard ${roleNames.join(' / ')}` : 'Dashboard Staf';

                const tasks = [];
                if (isAdmin) {
                    tasks.push(loadAdminSkList());
                    tasks.push(window.SipengkoAdminModules?.init(user));
                }
                if (isPembina) {
                    el.staffOverviewPembinaCard?.classList.remove('hidden');
                    tasks.push(loadPembinaProposals());
                    tasks.push(loadPembinaHistory());
                }
                if (isDekan) {
                    el.staffOverviewDekanCard?.classList.remove('hidden');
                    tasks.push(loadDekanProposals());
                    tasks.push(loadDekanHistory());
                }
                await Promise.all(tasks);

                if (!isAdmin && (isPembina || isDekan)) {
                    const initialStaffTab = STAFF_HASH_TO_TAB[window.location.hash] || 'account';
                    window.activateStaffView(initialStaffTab, false);
                }
            }

            el.loading.classList.add('hidden');
            el.ready.classList.remove('hidden');
        }

        async function refreshAll() {
            const refreshed = await window.loadAuthenticatedUser();
            if (refreshed) {
                await renderDashboard(refreshed);
            }
        }

        el.btnRefreshSk?.addEventListener('click', async () => {
            el.btnRefreshSk.disabled = true;
            try {
                await refreshAll();
            } finally {
                el.btnRefreshSk.disabled = false;
            }
        });

        el.btnRefreshGlobal?.addEventListener('click', async () => {
            el.btnRefreshGlobal.disabled = true;
            try {
                await refreshAll();
            } finally {
                el.btnRefreshGlobal.disabled = false;
            }
        });

        document.addEventListener('DOMContentLoaded', async () => {
            const user = await window.sipengkoUserPromise;
            await renderDashboard(user);
        });
    })();
</script>
@include('admin.partials.admin-scripts')
<script>
    (function () {
        // Tambahkan animasi transisi halus pada perpindahan tab Admin tanpa mengubah partial admin-scripts
        if (typeof window.activateAdminView === 'function') {
            const origActivateAdminView = window.activateAdminView;
            window.activateAdminView = function (tabName, updateHash = true) {
                origActivateAdminView(tabName, updateHash);
                document.getElementById('section-pembina-history')?.classList.add('hidden');
                document.getElementById('section-dekan-history')?.classList.add('hidden');
                const sectionIds = {
                    'dashboard': ['section-status', 'section-admin-summary'],
                    'verifikasi-sk': ['section-verifikasi-sk'],
                    'ormawa': ['section-admin-ormawa'],
                    'staff': ['section-admin-staff'],
                    'proposals': ['section-admin-proposals'],
                    'pembina': ['section-pembina-proposals'],
                    'dekan': ['section-dekan-proposals'],
                }[tabName] || [];
                sectionIds.forEach((id) => {
                    const sec = document.getElementById(id);
                    if (sec && !sec.classList.contains('hidden')) {
                        window.animateViewEnter?.(sec);
                    }
                });
            };
        }

        // Shortcut filter status SK dari kartu ringkasan Dashboard Admin
        document.querySelectorAll('[data-jump-sk-status]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const filterSelect = document.getElementById('adminSkStatusFilter');
                if (filterSelect) {
                    filterSelect.value = btn.dataset.jumpSkStatus || '';
                    filterSelect.dispatchEvent(new Event('change'));
                }
            });
        });
    })();
</script>
@endpush
