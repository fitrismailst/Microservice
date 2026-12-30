<!-- 4C. Admin: Manajemen Staf & Pembina (SSO) + Akun Admin Lokal -->
<section id="section-admin-staff" class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="flex flex-col justify-between gap-3 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
        <div>
            <h2 class="text-base font-bold text-slate-900">Manajemen Staf &amp; Pembina</h2>
            <p class="mt-1 text-xs text-slate-500">Kelola Pembina dan Dekan berbasis SSO, pemetaan Ormawa binaan, serta akun Admin lokal.</p>
        </div>

        <!-- Tab Switcher: Pembina & Dekan (SSO) vs Akun Admin Lokal -->
        <div class="grid w-full grid-cols-2 gap-1 rounded-xl bg-slate-100 p-1 sm:inline-flex sm:w-auto" role="tablist" aria-label="Jenis Manajemen Staf">
            <button
                type="button"
                id="tabStaffSso"
                role="tab"
                aria-selected="true"
                class="cursor-pointer rounded-lg bg-white px-3 py-1.5 text-center text-xs font-semibold text-indigo-700 shadow-2xs ring-1 ring-slate-200/80 transition"
            >
                Pembina &amp; Dekan (SSO)
            </button>
            <button
                type="button"
                id="tabAdminLocal"
                role="tab"
                aria-selected="false"
                class="cursor-pointer rounded-lg px-3 py-1.5 text-center text-xs font-semibold text-slate-600 transition hover:text-slate-900"
            >
                Akun Admin Lokal
            </button>
        </div>
    </div>

    <!-- PANEL 1: Pembina & Dekan (SSO) -->
    <div id="panelStaffSso" class="px-5 py-4 sm:px-6">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <p class="text-xs text-slate-500">
                Pembina &amp; Dekan login menggunakan <span class="font-semibold text-slate-700">ID Staff</span> dari SSO UNUJA.
            </p>
            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    id="btnRefreshAdminStaff"
                    class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60"
                >
                    Muat Ulang
                </button>
                <button
                    type="button"
                    id="btnOpenAddStaff"
                    class="cursor-pointer rounded-xl bg-indigo-700 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-indigo-800"
                >
                    + Tambah Pembina / Dekan
                </button>
            </div>
        </div>

        <p id="adminStaffMessage" role="status" class="mb-4 hidden rounded-xl border px-4 py-3 text-sm"></p>

        <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_10rem_10rem_auto]">
            <label class="sr-only" for="adminStaffSearch">Cari staf</label>
            <input
                id="adminStaffSearch"
                type="search"
                placeholder="Cari ID Staff, nama, atau Ormawa binaan..."
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
            >
            <label class="sr-only" for="adminStaffRoleFilter">Filter role staf</label>
            <select
                id="adminStaffRoleFilter"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
            >
                <option value="">Semua role</option>
                <option value="pembina">Pembina</option>
                <option value="dekan">Dekan</option>
            </select>
            <label class="sr-only" for="adminStaffStatusFilter">Filter status staf</label>
            <select
                id="adminStaffStatusFilter"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
            >
                <option value="">Semua status</option>
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
            </select>
            <p id="adminStaffResultCount" class="self-center text-xs text-slate-500"></p>
        </div>

        <div id="adminStaffList" class="overflow-x-auto">
            <p class="py-8 text-center text-sm text-slate-500">Memuat daftar staf...</p>
        </div>
    </div>

    <!-- PANEL 2: Akun Admin Lokal (Tanpa SSO) -->
    <div id="panelAdminLocal" class="hidden px-5 py-4 sm:px-6">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
            <p class="text-xs leading-relaxed text-slate-600">
                Akun Admin Kemahasiswaan dibuat dan dikelola secara <strong>lokal (tanpa SSO)</strong> menggunakan nama, username/email, dan password.
            </p>
            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    id="btnRefreshAdminLocal"
                    class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60"
                >
                    Muat Ulang
                </button>
                <button
                    type="button"
                    id="btnOpenAddAdminLocal"
                    class="cursor-pointer rounded-xl bg-indigo-700 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-indigo-800"
                >
                    + Tambah Admin Lokal
                </button>
            </div>
        </div>

        <p id="adminLocalMessage" role="status" class="mb-4 hidden rounded-xl border px-4 py-3 text-sm"></p>

        <div class="mb-4 grid gap-3 sm:grid-cols-[minmax(0,1fr)_11rem_auto]">
            <label class="sr-only" for="adminLocalSearch">Cari akun admin</label>
            <input
                id="adminLocalSearch"
                type="search"
                placeholder="Cari nama, username, atau email Admin..."
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
            >
            <label class="sr-only" for="adminLocalStatusFilter">Filter status akun admin</label>
            <select
                id="adminLocalStatusFilter"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
            >
                <option value="">Semua status</option>
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
            </select>
            <p id="adminLocalResultCount" class="self-center text-xs text-slate-500"></p>
        </div>

        <div id="adminLocalList" class="overflow-x-auto">
            <p class="py-8 text-center text-sm text-slate-500">Memuat daftar akun Admin lokal...</p>
        </div>
    </div>
</section>

<!-- Modal Tambah / Edit Staf SSO (Pembina & Dekan) -->
<div id="modalStaffRole" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4" role="dialog" aria-modal="true" aria-labelledby="modalStaffRoleTitle">
    <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <div>
                <h3 id="modalStaffRoleTitle" class="text-base font-bold text-slate-900">Tambah Staf SSO</h3>
                <p class="mt-0.5 text-xs text-slate-500">Daftarkan Pembina atau Dekan berdasarkan ID Staff SSO UNUJA.</p>
            </div>
            <button type="button" data-close-modal="modalStaffRole" class="cursor-pointer rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-800">
                Tutup
            </button>
        </div>

        <form id="formStaffRole" class="space-y-4 px-6 py-5">
            <input type="hidden" id="staffEditId" value="">
            <p id="modalStaffError" role="alert" class="hidden rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-700"></p>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="inputStaffIdPenduduk" class="block text-sm font-medium text-slate-700">ID Staff (SSO) <span class="text-rose-600">*</span></label>
                    <input
                        id="inputStaffIdPenduduk"
                        name="id_penduduk"
                        type="text"
                        maxlength="50"
                        required
                        placeholder="Contoh: aaaa043"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 font-mono text-sm text-slate-900 placeholder:font-sans placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15 read-only:bg-slate-100 read-only:text-slate-500"
                    >
                </div>

                <div>
                    <label for="inputStaffRole" class="block text-sm font-medium text-slate-700">Role Staf <span class="text-rose-600">*</span></label>
                    <select
                        id="inputStaffRole"
                        name="role"
                        required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                        <option value="pembina">Pembina</option>
                        <option value="dekan">Dekan</option>
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <label for="inputStaffNama" class="block text-sm font-medium text-slate-700">Nama Staf (Opsional / Cache SSO)</label>
                    <input
                        id="inputStaffNama"
                        name="nama_cache"
                        type="text"
                        maxlength="150"
                        placeholder="Kosongkan untuk ambil otomatis dari SSO"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                </div>

                <div>
                    <label for="inputStaffFakultas" class="block text-sm font-medium text-slate-700">ID Fakultas <span id="staffFakultasReqMark" class="hidden text-rose-600">*</span></label>
                    <input
                        id="inputStaffFakultas"
                        name="id_fakultas"
                        type="number"
                        min="1"
                        value="2"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                </div>
            </div>
            <p class="text-[11px] text-slate-500">Saat menambahkan staf baru, jika Nama Staf dikosongkan maka sistem otomatis mencocokkan nama dosen dari SSO UNUJA.</p>

            <!-- Pemetaan Ormawa Binaan (Khusus Pembina) -->
            <div id="staffOrmawaField" class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-semibold text-slate-800">Pemetaan Ormawa Binaan (Khusus Pembina)</p>
                <p class="mt-0.5 text-[11px] text-slate-500">Pilih satu atau lebih Ormawa yang dibina oleh Pembina ini.</p>
                <div id="staffOrmawaChecklist" class="mt-3 max-h-44 space-y-2 overflow-y-auto pr-1">
                    <p class="text-xs text-slate-500">Memuat daftar Ormawa...</p>
                </div>
            </div>

            <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-700">
                <input id="inputStaffActive" name="is_active" type="checkbox" checked class="h-4 w-4 rounded border-slate-300 text-indigo-700 focus:ring-indigo-700">
                <span class="font-medium">Status role staf aktif</span>
            </label>

            <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
                <button type="button" data-close-modal="modalStaffRole" class="cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" id="btnSaveStaffRole" class="cursor-pointer rounded-xl bg-indigo-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-indigo-800 disabled:cursor-not-allowed disabled:opacity-60">
                    Simpan Staf
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah / Edit Akun Admin Lokal (Tanpa SSO) -->
<div id="modalAdminLocal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4" role="dialog" aria-modal="true" aria-labelledby="modalAdminLocalTitle">
    <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <div>
                <h3 id="modalAdminLocalTitle" class="text-base font-bold text-slate-900">Tambah Akun Admin Lokal</h3>
                <p class="mt-0.5 text-xs text-slate-500">Akun Admin lokal tidak menggunakan SSO; login memakai username/email dan password.</p>
            </div>
            <button type="button" data-close-modal="modalAdminLocal" class="cursor-pointer rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-800">
                Tutup
            </button>
        </div>

        <form id="formAdminLocal" class="space-y-4 px-6 py-5">
            <input type="hidden" id="adminLocalEditId" value="">
            <p id="modalAdminLocalError" role="alert" class="hidden rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-700"></p>

            <div>
                <label for="inputAdminLocalName" class="block text-sm font-medium text-slate-700">Nama Lengkap <span class="text-rose-600">*</span></label>
                <input
                    id="inputAdminLocalName"
                    name="name"
                    type="text"
                    maxlength="255"
                    required
                    placeholder="Contoh: Admin Kemahasiswaan FT"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                >
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="inputAdminLocalUsername" class="block text-sm font-medium text-slate-700">Username <span class="text-rose-600">*</span></label>
                    <input
                        id="inputAdminLocalUsername"
                        name="username"
                        type="text"
                        maxlength="50"
                        required
                        placeholder="Contoh: admin-ft-02"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 font-mono text-sm text-slate-900 placeholder:font-sans placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                </div>

                <div>
                    <label for="inputAdminLocalEmail" class="block text-sm font-medium text-slate-700">Email <span class="text-rose-600">*</span></label>
                    <input
                        id="inputAdminLocalEmail"
                        name="email"
                        type="email"
                        maxlength="255"
                        required
                        placeholder="admin@sipengko.local"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <label for="inputAdminLocalPassword" class="block text-sm font-medium text-slate-700">
                        Password <span id="adminPasswordReqMark" class="text-rose-600">*</span>
                    </label>
                    <input
                        id="inputAdminLocalPassword"
                        name="password"
                        type="password"
                        minlength="8"
                        placeholder="Minimal 8 karakter"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                    <p id="adminPasswordHint" class="mt-1 text-[11px] text-slate-500">Minimal 8 karakter.</p>
                </div>

                <div>
                    <label for="inputAdminLocalFakultas" class="block text-sm font-medium text-slate-700">ID Fakultas</label>
                    <input
                        id="inputAdminLocalFakultas"
                        name="id_fakultas"
                        type="number"
                        min="1"
                        value="2"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                    >
                </div>
            </div>

            <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-700">
                <input id="inputAdminLocalActive" name="is_active" type="checkbox" checked class="h-4 w-4 rounded border-slate-300 text-indigo-700 focus:ring-indigo-700">
                <span class="font-medium">Akun Admin aktif</span>
            </label>

            <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4">
                <button type="button" data-close-modal="modalAdminLocal" class="cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" id="btnSaveAdminLocal" class="cursor-pointer rounded-xl bg-indigo-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-indigo-800 disabled:cursor-not-allowed disabled:opacity-60">
                    Simpan Admin
                </button>
            </div>
        </form>
    </div>
</div>
