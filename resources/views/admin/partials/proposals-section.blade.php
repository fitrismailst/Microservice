<!-- 4D. Admin: Monitoring Proposal (Read-Only via /api/admin/proposals) -->
<section id="section-admin-proposals" class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
    <div class="flex flex-col justify-between gap-3 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center sm:px-6">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-base font-bold text-slate-900">Monitoring Proposal</h2>
                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600 ring-1 ring-inset ring-slate-200">
                    Read-Only
                </span>
            </div>
            <p class="mt-1 text-xs text-slate-500">Pantau seluruh proposal dari semua Ormawa beserta dokumen PDF dan riwayat persetujuan Pembina &amp; Dekan.</p>
        </div>
        <button
            type="button"
            id="btnRefreshAdminProposals"
            class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60"
        >
            Muat Ulang
        </button>
    </div>

    <div class="px-5 py-4 sm:px-6">
        <p id="adminProposalsMessage" role="status" class="mb-4 hidden rounded-xl border px-4 py-3 text-sm"></p>

        <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_12rem_12rem_auto]">
            <label class="sr-only" for="adminProposalsSearch">Cari proposal</label>
            <input
                id="adminProposalsSearch"
                type="search"
                placeholder="Cari judul kegiatan, Ormawa, atau NIM pengaju..."
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
            >

            <label class="sr-only" for="adminProposalsStatusFilter">Filter status proposal</label>
            <select
                id="adminProposalsStatusFilter"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
            >
                <option value="">Semua status</option>
                <option value="submitted">submitted (Menunggu Pembina)</option>
                <option value="approved_pembina">approved_pembina (Menunggu Dekan)</option>
                <option value="revision_pembina">revision_pembina (Revisi Pembina)</option>
                <option value="approved_dekan">approved_dekan (Disetujui Dekan)</option>
                <option value="revision_dekan">revision_dekan (Revisi Dekan)</option>
                <option value="rejected">rejected (Ditolak)</option>
            </select>

            <label class="sr-only" for="adminProposalsOrmawaFilter">Filter Ormawa</label>
            <select
                id="adminProposalsOrmawaFilter"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 focus:border-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
            >
                <option value="">Semua Ormawa</option>
            </select>

            <p id="adminProposalsResultCount" class="self-center text-xs text-slate-500"></p>
        </div>

        <div id="adminProposalsList" class="overflow-x-auto">
            <p class="py-8 text-center text-sm text-slate-500">Memuat daftar proposal...</p>
        </div>
    </div>
</section>

<!-- Modal Detail Proposal (Read-Only) -->
<div id="modalProposalDetail" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 p-4" role="dialog" aria-modal="true" aria-labelledby="modalProposalDetailTitle">
    <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-xl">
        <div class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-200 bg-white px-6 py-4">
            <div class="min-w-0 pr-4">
                <div class="flex flex-wrap items-center gap-2">
                    <h3 id="modalProposalDetailTitle" class="truncate text-base font-bold text-slate-900">Detail Proposal</h3>
                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-500">Read-Only</span>
                </div>
                <p class="mt-0.5 text-xs text-slate-500">Informasi kegiatan, berkas PDF, dan timeline riwayat persetujuan.</p>
            </div>
            <button type="button" data-close-modal="modalProposalDetail" class="cursor-pointer rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-800">
                Tutup
            </button>
        </div>

        <div id="modalProposalDetailBody" class="px-6 py-5">
            <p class="py-8 text-center text-sm text-slate-500">Memuat detail proposal...</p>
        </div>

        <div class="flex items-center justify-end border-t border-slate-200 bg-slate-50 px-6 py-3.5">
            <button type="button" data-close-modal="modalProposalDetail" class="cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                Tutup
            </button>
        </div>
    </div>
</div>
