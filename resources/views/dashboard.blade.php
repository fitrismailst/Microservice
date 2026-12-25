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

        <!-- 1. Kartu Status Kepengurusan -->
        <section id="section-status" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                <div>
                    <p id="roleSubLabel" class="text-xs font-semibold tracking-wider text-indigo-700 uppercase">
                        Akun Mahasiswa
                    </p>
                    <h2 id="namaUser" class="mt-1 text-xl font-bold text-slate-900">Halo, Pengguna</h2>
                    <p id="statusUser" class="mt-1 text-sm text-slate-600"></p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5">
                        <p id="metaLabel" class="text-[11px] text-slate-500">NIM</p>
                        <p id="metaValue" class="font-mono text-sm font-semibold text-slate-800">-</p>
                    </div>
                    <div id="prodiBox" class="hidden rounded-xl border border-indigo-100 bg-indigo-50/60 px-4 py-2.5">
                        <p class="text-[11px] text-indigo-600">Program Studi</p>
                        <p id="prodiValue" class="text-sm font-semibold text-indigo-900">-</p>
                    </div>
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
            </div>
        </section>

        <!-- 2. Area Mahasiswa Biasa: Form Pengajuan SK + Riwayat Status SK -->
        <div id="mahasiswaBiasaSection" class="hidden grid-cols-1 gap-6 lg:grid-cols-12">

            <!-- Form Pengajuan SK Pengurus (POST /api/sk/submit) -->
            <section id="section-form-sk" class="lg:col-span-5">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                    <h3 class="text-base font-bold text-slate-900">Pengajuan SK Pengurus</h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Pilih Ormawa, isi periode kepengurusan, dan unggah file SK berformat PDF (maks. 2 MB).
                    </p>

                    <!-- Info Terkunci Jika Sudah Ada SK Pending -->
                    <div
                        id="pendingLockBox"
                        class="mt-4 hidden rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs leading-relaxed text-amber-800"
                    >
                        Anda memiliki pengajuan SK yang sedang menunggu verifikasi Admin. Formulir dinonaktifkan sementara.
                    </div>

                    <!-- Alert Sukses -->
                    <div
                        id="skSuccessBox"
                        role="status"
                        class="mt-4 hidden rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800"
                    ></div>

                    <!-- Alert Error -->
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
                        </div>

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
            <section id="section-riwayat-sk" class="lg:col-span-7">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Status Pengajuan SK</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Riwayat verifikasi SK beserta catatan Admin</p>
                        </div>
                        <button
                            type="button"
                            id="btnRefreshSk"
                            class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-indigo-700"
                        >
                            Muat Ulang
                        </button>
                    </div>

                    <div id="skHistoryContainer" class="mt-5">
                        <p class="py-6 text-center text-xs text-slate-500">Memuat status SK...</p>
                    </div>
                </div>
            </section>
        </div>

        <!-- Area Pengurus Ormawa Aktif -->
        <section id="pengurusSection" class="hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs">
            <h3 class="text-base font-bold text-slate-900">Riwayat SK Kepengurusan</h3>
            <div id="pengurusSkContainer" class="mt-4"></div>
        </section>

        <section id="section-admin-summary" class="hidden space-y-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Dashboard Admin</h2>
                <p class="mt-1 text-sm text-slate-500">Ringkasan data yang tersedia melalui endpoint Admin.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Total Pengajuan SK</p>
                    <p id="adminSkTotal" class="mt-3 text-3xl font-bold text-slate-900">-</p>
                </article>
                <article class="rounded-2xl border border-amber-200 bg-white p-5 shadow-2xs">
                    <p class="text-xs font-semibold tracking-wide text-amber-700 uppercase">Menunggu Verifikasi</p>
                    <p id="adminSkPending" class="mt-3 text-3xl font-bold text-amber-700">-</p>
                </article>
                <article class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-2xs">
                    <p class="text-xs font-semibold tracking-wide text-emerald-700 uppercase">SK Aktif (Approved)</p>
                    <p id="adminSkActive" class="mt-3 text-3xl font-bold text-emerald-700">-</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Ditolak / Dicabut</p>
                    <p id="adminSkInactive" class="mt-3 text-3xl font-bold text-slate-700">-</p>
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
                    class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    Muat Ulang
                </button>
            </div>
            <div class="px-5 py-4 sm:px-6">
                <p id="adminSkMessage" role="status" class="mb-4 hidden rounded-xl border px-4 py-3 text-sm"></p>
                <div class="mb-4 grid gap-3 sm:grid-cols-[minmax(0,1fr)_12rem_auto]">
                    <label class="sr-only" for="adminSkSearch">Cari SK</label>
                    <input
                        id="adminSkSearch"
                        type="search"
                        placeholder="Cari NIM, Ormawa, atau periode..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                    <label class="sr-only" for="adminSkStatusFilter">Filter status SK</label>
                    <select
                        id="adminSkStatusFilter"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                        <option value="">Semua status</option>
                        <option value="pending">pending</option>
                        <option value="approved">approved</option>
                        <option value="rejected">rejected</option>
                        <option value="revoked">revoked</option>
                    </select>
                    <p id="adminSkResultCount" class="self-center text-xs text-slate-500"></p>
                </div>
                <div id="adminSkList" class="overflow-x-auto">
                    <p class="py-8 text-center text-sm text-slate-500">Memuat daftar SK...</p>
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
            periodeInput: document.getElementById('periode'),
            fileInput: document.getElementById('file_sk'),
            pdfDropzone: document.getElementById('pdfDropzone'),
            pdfFileName: document.getElementById('pdfFileName'),
            pdfFileMeta: document.getElementById('pdfFileMeta'),
            btnSubmitSk: document.getElementById('btnSubmitSk'),

            skHistoryContainer: document.getElementById('skHistoryContainer'),
            btnRefreshSk: document.getElementById('btnRefreshSk'),

            pengurusSection: document.getElementById('pengurusSection'),
            pengurusSkContainer: document.getElementById('pengurusSkContainer'),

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
        };

        let adminSkRecords = [];
        let allAdminSkRecords = [];

        function statusBadgeHtml(status) {
            const map = {
                pending: { text: 'Pending', cls: 'bg-amber-50 text-amber-700 ring-amber-600/20' },
                approved: { text: 'Approved', cls: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' },
                rejected: { text: 'Rejected', cls: 'bg-rose-50 text-rose-700 ring-rose-600/20' },
                revoked: { text: 'Revoked', cls: 'bg-rose-50 text-rose-700 ring-rose-600/20' },
            };
            const item = map[status] || { text: status, cls: 'bg-slate-100 text-slate-700 ring-slate-300' };
            return `<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset ${item.cls}">${escapeHtml(item.text)}</span>`;
        }

        function formatDate(iso) {
            if (!iso) return '-';
            try {
                return new Intl.DateTimeFormat('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                }).format(new Date(iso));
            } catch {
                return iso;
            }
        }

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
                    ${list.map((sk) => {
                        const namaOrmawa = sk.ormawa?.nama_ormawa || `Ormawa #${sk.ormawa_id}`;
                        const singkatan = sk.ormawa?.singkatan ? ` (${sk.ormawa.singkatan})` : '';
                        const catatan = sk.catatan_admin
                            ? `<p class="mt-2 rounded-lg bg-slate-50 px-3 py-2 text-xs text-slate-700"><span class="font-semibold text-slate-900">Catatan Admin:</span> ${escapeHtml(sk.catatan_admin)}</p>`
                            : '';
                        const fileLink = sk.file_sk_url
                            ? `<a href="${escapeHtml(sk.file_sk_url)}" target="_blank" rel="noopener" class="text-xs font-semibold text-indigo-700 hover:underline">Lihat File PDF</a>`
                            : '';

                        return `
                            <div class="p-4">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">${escapeHtml(namaOrmawa + singkatan)}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">Periode ${escapeHtml(sk.periode)} &bull; Diajukan ${escapeHtml(formatDate(sk.created_at))}</p>
                                    </div>
                                    ${statusBadgeHtml(sk.status)}
                                </div>
                                ${catatan}
                                ${fileLink ? `<div class="mt-2.5">${fileLink}</div>` : ''}
                            </div>
                        `;
                    }).join('')}
                </div>
            `;
        }

        function setFormDisabled(disabled) {
            el.ormawaSelect.disabled = disabled;
            el.periodeInput.disabled = disabled;
            el.fileInput.disabled = disabled;
            el.btnSubmitSk.disabled = disabled;
            el.pdfDropzone.classList.toggle('opacity-60', disabled);
            el.pdfDropzone.classList.toggle('pointer-events-none', disabled);
        }

        async function loadOrmawas() {
            const res = await apiRequest('/ormawas');
            if (!res.ok) {
                el.ormawaSelect.innerHTML = '<option value="">Gagal memuat daftar Ormawa</option>';
                return;
            }
            const list = res.data?.data || [];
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
                setFormDisabled(true);
                window.setTopbarBadge?.('Menunggu Verifikasi SK', 'amber');
                el.calloutTitle.textContent = 'Pengajuan SK Sedang Diverifikasi';
                el.calloutBadge.textContent = 'Pending';
            } else {
                el.pendingLockBox.classList.add('hidden');
                setFormDisabled(false);

                if (latest && (latest.status === 'rejected' || latest.status === 'revoked')) {
                    const text = latest.status === 'rejected' ? 'SK Ditolak' : 'SK Dicabut';
                    window.setTopbarBadge?.(text, 'rose');
                    el.infoMahasiswaBiasa.className = 'mt-5 rounded-xl border border-rose-200 bg-rose-50/70 p-4';
                    el.calloutBadge.className = 'rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800';
                    el.calloutBadge.textContent = text;
                    el.calloutTitle.textContent = 'Pemberitahuan: Pengajuan SK Perlu Diajukan Ulang';
                } else {
                    window.setTopbarBadge?.('Mahasiswa Biasa', 'amber');
                    el.calloutTitle.textContent = 'Pemberitahuan Pendaftaran Kepengurusan Ormawa';
                }
            }
        }

        function setAdminSkMessage(message, tone = 'error') {
            const toneClass = tone === 'success'
                ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
                : 'border-rose-200 bg-rose-50 text-rose-700';
            el.adminSkMessage.className = `mb-4 rounded-xl border px-4 py-3 text-sm ${toneClass}`;
            el.adminSkMessage.textContent = message;
        }

        function updateAdminSkStats(list) {
            el.adminSkTotal.textContent = list.length;
            el.adminSkPending.textContent = list.filter((sk) => sk.status === 'pending').length;
            el.adminSkActive.textContent = list.filter((sk) => sk.status === 'approved').length;
            el.adminSkInactive.textContent = list.filter((sk) => ['rejected', 'revoked'].includes(sk.status)).length;
        }

        function renderAdminSkList() {
            const searchTerm = el.adminSkSearch.value.trim().toLocaleLowerCase('id');
            const list = adminSkRecords.filter((sk) => {
                const searchableText = [
                    sk.nim,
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
                <table class="w-full min-w-[880px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold tracking-wide text-slate-500 uppercase">
                            <th class="px-4 py-3">Mahasiswa</th>
                            <th class="px-4 py-3">Ormawa</th>
                            <th class="px-4 py-3">Periode</th>
                            <th class="px-4 py-3">Dokumen</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Ubah Status & Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        ${list.map((sk) => {
                            const ormawa = sk.ormawa?.nama_ormawa || `Ormawa #${sk.ormawa_id}`;
                            const singkatan = sk.ormawa?.singkatan ? ` (${sk.ormawa.singkatan})` : '';
                            const pdfLink = sk.file_sk_url
                                ? `<a href="${escapeHtml(sk.file_sk_url)}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100">Preview PDF</a>`
                                : '<span class="text-slate-400">File tidak tersedia</span>';
                            return `
                                <tr class="align-top">
                                    <td class="px-4 py-4">
                                        <p class="font-semibold text-slate-900">${escapeHtml(sk.nim || '-')}</p>
                                        ${window.getProdiFromNim?.(sk.nim) ? `<p class="mt-0.5 text-xs font-medium text-indigo-700">${escapeHtml(window.getProdiFromNim(sk.nim))}</p>` : ''}
                                        <p class="mt-1 text-xs text-slate-500">Diajukan ${escapeHtml(formatDate(sk.created_at))}</p>
                                    </td>
                                    <td class="px-4 py-4 text-slate-700">${escapeHtml(ormawa + singkatan)}</td>
                                    <td class="px-4 py-4 text-slate-700">${escapeHtml(sk.periode || '-')}</td>
                                    <td class="px-4 py-4">${pdfLink}</td>
                                    <td class="px-4 py-4">${statusBadgeHtml(sk.status)}</td>
                                    <td class="px-4 py-4">
                                        <form data-admin-sk-form data-sk-id="${escapeHtml(sk.id)}" class="min-w-64 space-y-2">
                                            <label class="sr-only" for="status-sk-${escapeHtml(sk.id)}">Status baru</label>
                                            <select id="status-sk-${escapeHtml(sk.id)}" name="status" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20">
                                                <option value="">Pilih status</option>
                                                <option value="approved">approved</option>
                                                <option value="rejected">rejected</option>
                                                <option value="revoked">revoked</option>
                                            </select>
                                            <label class="sr-only" for="catatan-sk-${escapeHtml(sk.id)}">Catatan admin</label>
                                            <textarea id="catatan-sk-${escapeHtml(sk.id)}" name="catatan_admin" rows="2" placeholder="Catatan (opsional)" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20">${escapeHtml(sk.catatan_admin || '')}</textarea>
                                            <button type="submit" class="w-full cursor-pointer rounded-lg bg-indigo-700 px-3 py-2 text-xs font-semibold text-white transition hover:bg-indigo-800 disabled:cursor-not-allowed disabled:opacity-60">Simpan Status</button>
                                        </form>
                                    </td>
                                </tr>
                            `;
                        }).join('')}
                    </tbody>
                </table>
            `;
        }

        async function loadAdminSkList() {
            el.adminSkList.innerHTML = '<p class="py-8 text-center text-sm text-slate-500">Memuat daftar SK...</p>';
            try {
                const status = el.adminSkStatusFilter.value;
                const query = status ? `?status=${encodeURIComponent(status)}` : '';
                const res = await apiRequest(`/admin/sk${query}`);
                if (!res.ok) {
                    const message = res.data?.message || 'Daftar SK gagal dimuat.';
                    el.adminSkList.innerHTML = `<p class="py-8 text-center text-sm text-rose-700">${escapeHtml(message)}</p>`;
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

        el.adminSkSearch?.addEventListener('input', renderAdminSkList);

        el.adminSkStatusFilter?.addEventListener('change', async () => {
            await loadAdminSkList();
        });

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

            const file = el.fileInput.files[0];
            if (!file || (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf'))) {
                el.skErrorBox.textContent = 'Silakan pilih file SK berformat PDF.';
                el.skErrorBox.classList.remove('hidden');
                return;
            }

            if (file.size > 2048 * 1024) {
                el.skErrorBox.textContent = 'Ukuran file maksimal 2 MB.';
                el.skErrorBox.classList.remove('hidden');
                return;
            }

            const formData = new FormData();
            formData.append('ormawa_id', el.ormawaSelect.value);
            formData.append('periode', el.periodeInput.value.trim());
            formData.append('file_sk', file);

            el.btnSubmitSk.disabled = true;
            el.btnSubmitSk.textContent = 'Mengunggah...';

            try {
                const res = await apiRequest('/sk/submit', {
                    method: 'POST',
                    body: formData,
                });

                if (!res.ok) {
                    const errors = res.data?.errors ? Object.values(res.data.errors).flat() : [];
                    el.skErrorBox.textContent = errors[0] || res.data?.message || 'Gagal mengajukan SK.';
                    el.skErrorBox.classList.remove('hidden');
                    return;
                }

                el.skSuccessBox.textContent = res.data?.message || 'Dokumen SK berhasil diunggah, menunggu verifikasi Admin.';
                el.skSuccessBox.classList.remove('hidden');
                el.formSk.reset();
                el.pdfFileName.textContent = 'Pilih dokumen PDF SK Pengurus';
                el.pdfFileMeta.textContent = 'Format .pdf, maksimal 2 MB';

                await loadSkStatus(false);
            } catch {
                el.skErrorBox.textContent = 'Gagal terhubung ke server.';
                el.skErrorBox.classList.remove('hidden');
            } finally {
                el.btnSubmitSk.textContent = 'Ajukan SK Pengurus';
                if (el.pendingLockBox.classList.contains('hidden')) {
                    el.btnSubmitSk.disabled = false;
                }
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
                    const errors = res.data?.errors ? Object.values(res.data.errors).flat() : [];
                    setAdminSkMessage(errors[0] || res.data?.message || 'Status SK gagal diperbarui.');
                    return;
                }

                el.adminSkStatusFilter.value = '';
                const refreshed = await loadAdminSkList();
                if (refreshed) {
                    setAdminSkMessage(res.data?.message || 'Status SK berhasil diperbarui.', 'success');
                }
            } catch {
                setAdminSkMessage('Gagal terhubung ke server saat memperbarui status SK.');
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

        async function renderDashboard(user) {
            if (!user) return;

            const isAdmin = user.user_type === 'staff'
                && Array.isArray(user.roles)
                && user.roles.some((role) => String(role).toLowerCase() === 'admin');
            el.pageTitle.textContent = isAdmin ? 'Verifikasi SK Pengurus' : 'Dashboard';
            el.namaUser.textContent = `Halo, ${user.nama}`;
            el.infoMahasiswaBiasa.classList.add('hidden');
            el.mahasiswaBiasaSection.classList.add('hidden');
            el.mahasiswaBiasaSection.classList.remove('grid');
            el.pengurusSection.classList.add('hidden');
            el.adminSummarySection.classList.add('hidden');
            el.adminSkSection.classList.add('hidden');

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
                    el.statusUser.textContent = `Pengurus Aktif: ${user.ormawa?.nama_ormawa || 'Ormawa'}`;
                    el.pengurusSection.classList.remove('hidden');
                    await loadSkStatus(true);
                } else {
                    el.statusUser.textContent = 'Status: Mahasiswa Biasa (Belum mengaktifkan SK Pengurus)';
                    el.infoMahasiswaBiasa.classList.remove('hidden');
                    el.mahasiswaBiasaSection.classList.remove('hidden');
                    el.mahasiswaBiasaSection.classList.add('grid');
                    await Promise.all([loadOrmawas(), loadSkStatus(false)]);
                }
            } else {
                el.prodiBox?.classList.add('hidden');
                const roles = (user.roles || []).join(', ');
                el.roleSubLabel.textContent = 'Akun Staf';
                el.metaLabel.textContent = 'ID Penduduk';
                el.metaValue.textContent = user.id_penduduk;
                el.statusUser.textContent = `Role Staf: ${roles}`;

                if (isAdmin) {
                    el.pageTitle.textContent = 'Dashboard Admin';
                    el.adminSummarySection.classList.remove('hidden');
                    el.adminSkSection.classList.remove('hidden');
                    await loadAdminSkList();
                }
            }

            el.loading.classList.add('hidden');
            el.ready.classList.remove('hidden');
        }

        el.btnRefreshSk?.addEventListener('click', async () => {
            el.btnRefreshSk.disabled = true;
            try {
                const refreshed = await window.loadAuthenticatedUser();
                await renderDashboard(refreshed);
            } finally {
                el.btnRefreshSk.disabled = false;
            }
        });

        document.addEventListener('DOMContentLoaded', async () => {
            const user = await window.sipengkoUserPromise;
            await renderDashboard(user);
        });
    })();
</script>
@endpush
