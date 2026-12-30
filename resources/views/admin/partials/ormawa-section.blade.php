<!-- 4B. Admin: Data Ormawa (CRUD via /api/admin/ormawa) -->
<section id="section-admin-ormawa" class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="flex flex-col justify-between gap-3 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
        <div>
            <h2 class="text-base font-bold text-slate-900">Data Ormawa</h2>
            <p class="mt-1 text-xs text-slate-500">Kelola daftar Organisasi Mahasiswa, pemetaan Pembina, dan status aktif Ormawa.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button
                type="button"
                id="btnRefreshAdminOrmawa"
                class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60"
            >
                Muat Ulang
            </button>
            <button
                type="button"
                id="btnOpenAddOrmawa"
                class="cursor-pointer rounded-xl bg-indigo-700 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-indigo-800"
            >
                + Tambah Ormawa
            </button>
        </div>
    </div>

    <div class="px-5 py-4 sm:px-6">
        <p id="adminOrmawaMessage" role="status" class="mb-4 hidden rounded-xl border px-4 py-3 text-sm"></p>

        <div class="mb-4 grid gap-3 sm:grid-cols-[minmax(0,1fr)_11rem_auto]">
            <label class="sr-only" for="adminOrmawaSearch">Cari Ormawa</label>
            <input
                id="adminOrmawaSearch"
                type="search"
                placeholder="Cari nama Ormawa, singkatan, atau nama Pembina..."
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
            >
            <label class="sr-only" for="adminOrmawaStatusFilter">Filter status Ormawa</label>
            <select
                id="adminOrmawaStatusFilter"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
            >
                <option value="">Semua status</option>
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
            </select>
            <p id="adminOrmawaResultCount" class="self-center text-xs text-slate-500"></p>
        </div>

        <div id="adminOrmawaList" class="overflow-x-auto">
            <p class="py-8 text-center text-sm text-slate-500">Memuat daftar Ormawa...</p>
        </div>
    </div>
</section>

<!-- Modal Tambah / Edit Ormawa -->
<div id="modalOrmawa" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4" role="dialog" aria-modal="true" aria-labelledby="modalOrmawaTitle">
    <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-xl">
        <div class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-200 bg-white px-5 py-4 sm:px-6">
            <div>
                <h3 id="modalOrmawaTitle" class="text-base font-bold text-slate-900">Tambah Ormawa</h3>
                <p class="mt-0.5 text-xs text-slate-500">Lengkapi informasi organisasi mahasiswa di bawah ini.</p>
            </div>
            <button type="button" data-close-modal="modalOrmawa" class="cursor-pointer rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-800">
                Tutup
            </button>
        </div>

        <form id="formOrmawa" class="space-y-4 px-6 py-5">
            <input type="hidden" id="ormawaEditId" value="">
            <p id="modalOrmawaError" role="alert" class="hidden rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-700"></p>

            <div>
                <label for="inputNamaOrmawa" class="block text-sm font-medium text-slate-700">Nama Ormawa <span class="text-rose-600">*</span></label>
                <input
                    id="inputNamaOrmawa"
                    name="nama_ormawa"
                    type="text"
                    maxlength="150"
                    required
                    placeholder="Contoh: Himpunan Mahasiswa Teknik Informatika"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                >
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="inputSingkatanOrmawa" class="block text-sm font-medium text-slate-700">Singkatan <span class="text-rose-600">*</span></label>
                    <input
                        id="inputSingkatanOrmawa"
                        name="singkatan"
                        type="text"
                        maxlength="30"
                        required
                        placeholder="Contoh: HIMATIKA"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                </div>

                <div>
                    <label for="inputFakultasOrmawa" class="block text-sm font-medium text-slate-700">ID Fakultas <span class="text-rose-600">*</span></label>
                    <input
                        id="inputFakultasOrmawa"
                        name="id_fakultas"
                        type="number"
                        min="1"
                        required
                        value="2"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                </div>
            </div>

            <div>
                <label for="inputPembinaOrmawa" class="block text-sm font-medium text-slate-700">Pembina Ormawa (Opsional)</label>
                <select
                    id="inputPembinaOrmawa"
                    name="pembina_id"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                >
                    <option value="">-- Belum ditetapkan --</option>
                </select>
                <p class="mt-1 text-[11px] text-slate-500">Hanya menampilkan staf dengan role Pembina yang aktif.</p>
            </div>

            <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-700">
                <input id="inputActiveOrmawa" name="is_active" type="checkbox" checked class="h-4 w-4 rounded border-slate-300 text-indigo-700 focus:ring-indigo-700">
                <span class="font-medium">Ormawa aktif (dapat dipilih saat pengajuan SK & proposal)</span>
            </label>

            <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
                <button type="button" data-close-modal="modalOrmawa" class="cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" id="btnSaveOrmawa" class="cursor-pointer rounded-xl bg-indigo-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-indigo-800 disabled:cursor-not-allowed disabled:opacity-60">
                    Simpan Ormawa
                </button>
            </div>
        </form>
    </div>
</div>
