<script>
(function () {
    const state = {
        initialized: false,
        currentUser: null,
        activeAdminTab: 'dashboard',
        activeStaffSubTab: 'sso',
        ormawas: [],
        staffRoles: [],
        adminAccounts: [],
        proposals: [],
    };

    const dom = {
        pageTitle: document.getElementById('pageTitle'),
        sectionStatus: document.getElementById('section-status'),
        sectionAdminSummary: document.getElementById('section-admin-summary'),
        sectionVerifikasiSk: document.getElementById('section-verifikasi-sk'),
        sectionPembina: document.getElementById('section-pembina-proposals'),
        sectionDekan: document.getElementById('section-dekan-proposals'),

        // Extra stats on Dashboard Admin
        statOrmawaActive: document.getElementById('adminStatOrmawaActive'),
        statStaffActive: document.getElementById('adminStatStaffActive'),
        statProposalTotal: document.getElementById('adminStatProposalTotal'),
        statProposalApproved: document.getElementById('adminStatProposalApproved'),

        // 1. Ormawa
        sectionOrmawa: document.getElementById('section-admin-ormawa'),
        ormawaMsg: document.getElementById('adminOrmawaMessage'),
        ormawaSearch: document.getElementById('adminOrmawaSearch'),
        ormawaStatusFilter: document.getElementById('adminOrmawaStatusFilter'),
        ormawaCount: document.getElementById('adminOrmawaResultCount'),
        ormawaList: document.getElementById('adminOrmawaList'),
        btnRefreshOrmawa: document.getElementById('btnRefreshAdminOrmawa'),
        btnOpenAddOrmawa: document.getElementById('btnOpenAddOrmawa'),
        modalOrmawa: document.getElementById('modalOrmawa'),
        modalOrmawaTitle: document.getElementById('modalOrmawaTitle'),
        modalOrmawaError: document.getElementById('modalOrmawaError'),
        formOrmawa: document.getElementById('formOrmawa'),
        ormawaEditId: document.getElementById('ormawaEditId'),
        inputNamaOrmawa: document.getElementById('inputNamaOrmawa'),
        inputSingkatanOrmawa: document.getElementById('inputSingkatanOrmawa'),
        inputFakultasOrmawa: document.getElementById('inputFakultasOrmawa'),
        inputPembinaOrmawa: document.getElementById('inputPembinaOrmawa'),
        inputActiveOrmawa: document.getElementById('inputActiveOrmawa'),
        btnSaveOrmawa: document.getElementById('btnSaveOrmawa'),

        // 2. Staff & Pembina + Admin Lokal
        sectionStaff: document.getElementById('section-admin-staff'),
        tabStaffSso: document.getElementById('tabStaffSso'),
        tabAdminLocal: document.getElementById('tabAdminLocal'),
        panelStaffSso: document.getElementById('panelStaffSso'),
        panelAdminLocal: document.getElementById('panelAdminLocal'),

        staffMsg: document.getElementById('adminStaffMessage'),
        staffSearch: document.getElementById('adminStaffSearch'),
        staffRoleFilter: document.getElementById('adminStaffRoleFilter'),
        staffStatusFilter: document.getElementById('adminStaffStatusFilter'),
        staffCount: document.getElementById('adminStaffResultCount'),
        staffList: document.getElementById('adminStaffList'),
        btnRefreshStaff: document.getElementById('btnRefreshAdminStaff'),
        btnOpenAddStaff: document.getElementById('btnOpenAddStaff'),
        modalStaffRole: document.getElementById('modalStaffRole'),
        modalStaffRoleTitle: document.getElementById('modalStaffRoleTitle'),
        modalStaffError: document.getElementById('modalStaffError'),
        formStaffRole: document.getElementById('formStaffRole'),
        staffEditId: document.getElementById('staffEditId'),
        inputStaffIdPenduduk: document.getElementById('inputStaffIdPenduduk'),
        inputStaffRole: document.getElementById('inputStaffRole'),
        inputStaffNama: document.getElementById('inputStaffNama'),
        inputStaffFakultas: document.getElementById('inputStaffFakultas'),
        staffFakultasReqMark: document.getElementById('staffFakultasReqMark'),
        staffOrmawaField: document.getElementById('staffOrmawaField'),
        staffOrmawaChecklist: document.getElementById('staffOrmawaChecklist'),
        inputStaffActive: document.getElementById('inputStaffActive'),
        btnSaveStaffRole: document.getElementById('btnSaveStaffRole'),

        localMsg: document.getElementById('adminLocalMessage'),
        localSearch: document.getElementById('adminLocalSearch'),
        localStatusFilter: document.getElementById('adminLocalStatusFilter'),
        localCount: document.getElementById('adminLocalResultCount'),
        localList: document.getElementById('adminLocalList'),
        btnRefreshLocal: document.getElementById('btnRefreshAdminLocal'),
        btnOpenAddLocal: document.getElementById('btnOpenAddAdminLocal'),
        modalAdminLocal: document.getElementById('modalAdminLocal'),
        modalAdminLocalTitle: document.getElementById('modalAdminLocalTitle'),
        modalAdminLocalError: document.getElementById('modalAdminLocalError'),
        formAdminLocal: document.getElementById('formAdminLocal'),
        adminLocalEditId: document.getElementById('adminLocalEditId'),
        inputAdminLocalName: document.getElementById('inputAdminLocalName'),
        inputAdminLocalUsername: document.getElementById('inputAdminLocalUsername'),
        inputAdminLocalEmail: document.getElementById('inputAdminLocalEmail'),
        inputAdminLocalPassword: document.getElementById('inputAdminLocalPassword'),
        adminPasswordReqMark: document.getElementById('adminPasswordReqMark'),
        adminPasswordHint: document.getElementById('adminPasswordHint'),
        inputAdminLocalFakultas: document.getElementById('inputAdminLocalFakultas'),
        inputAdminLocalActive: document.getElementById('inputAdminLocalActive'),
        btnSaveAdminLocal: document.getElementById('btnSaveAdminLocal'),

        // 3. Monitoring Proposal
        sectionProposals: document.getElementById('section-admin-proposals'),
        proposalsMsg: document.getElementById('adminProposalsMessage'),
        proposalsSearch: document.getElementById('adminProposalsSearch'),
        proposalsStatusFilter: document.getElementById('adminProposalsStatusFilter'),
        proposalsOrmawaFilter: document.getElementById('adminProposalsOrmawaFilter'),
        proposalsCount: document.getElementById('adminProposalsResultCount'),
        proposalsList: document.getElementById('adminProposalsList'),
        btnRefreshProposals: document.getElementById('btnRefreshAdminProposals'),
        modalProposalDetail: document.getElementById('modalProposalDetail'),
        modalProposalDetailTitle: document.getElementById('modalProposalDetailTitle'),
        modalProposalDetailBody: document.getElementById('modalProposalDetailBody'),
    };

    function extractErr(data, fallback = 'Terjadi kesalahan.') {
        const errors = data?.errors ? Object.values(data.errors).flat() : [];
        return errors[0] || data?.message || fallback;
    }

    function showNotice(target, message, tone = 'error') {
        if (!target) return;
        const cls = tone === 'success'
            ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
            : 'border-rose-200 bg-rose-50 text-rose-700';
        target.className = `mb-4 rounded-xl border px-4 py-3 text-sm ${cls}`;
        target.textContent = message;
    }

    function hideNotice(target) {
        target?.classList.add('hidden');
    }

    function activeBadge(isActive) {
        return isActive
            ? '<span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">Aktif</span>'
            : '<span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-300">Nonaktif</span>';
    }

    function roleBadge(role) {
        if (role === 'dekan') {
            return '<span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/20">Dekan</span>';
        }
        return '<span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700 ring-1 ring-inset ring-blue-600/20">Pembina</span>';
    }

    function proposalBadge(status) {
        const map = {
            draft: { text: 'Draft', cls: 'bg-slate-100 text-slate-700 ring-slate-300' },
            submitted: { text: 'Menunggu Pembina', cls: 'bg-amber-50 text-amber-700 ring-amber-600/20' },
            revision_pembina: { text: 'Revisi Pembina', cls: 'bg-amber-50 text-amber-800 ring-amber-600/25' },
            approved_pembina: { text: 'Menunggu Dekan', cls: 'bg-indigo-50 text-indigo-700 ring-indigo-600/20' },
            revision_dekan: { text: 'Revisi Dekan', cls: 'bg-amber-50 text-amber-800 ring-amber-600/25' },
            approved_dekan: { text: 'Disetujui Dekan', cls: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' },
            rejected: { text: 'Ditolak', cls: 'bg-rose-50 text-rose-700 ring-rose-600/20' },
        };
        const item = map[status] || { text: status || '-', cls: 'bg-slate-100 text-slate-700 ring-slate-300' };
        return `<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset ${item.cls}">${escapeHtml(item.text)}</span>`;
    }

    function logActionBadge(aksi) {
        const map = {
            approved: { text: 'Disetujui', cls: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' },
            revision: { text: 'Revisi', cls: 'bg-amber-50 text-amber-700 ring-amber-600/20' },
            rejected: { text: 'Ditolak', cls: 'bg-rose-50 text-rose-700 ring-rose-600/20' },
        };
        const item = map[aksi] || { text: aksi || '-', cls: 'bg-slate-100 text-slate-700 ring-slate-300' };
        return `<span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset ${item.cls}">${escapeHtml(item.text)}</span>`;
    }

    // Modal Helpers
    function openModal(modalEl) {
        if (!modalEl) return;
        modalEl.classList.remove('hidden');
        modalEl.classList.add('flex');
    }

    function closeModal(modalEl) {
        if (!modalEl) return;
        modalEl.classList.add('hidden');
        modalEl.classList.remove('flex');
    }

    document.addEventListener('click', (e) => {
        const closeTrigger = e.target.closest('[data-close-modal]');
        if (closeTrigger) {
            closeModal(document.getElementById(closeTrigger.dataset.closeModal));
            return;
        }
        [dom.modalOrmawa, dom.modalStaffRole, dom.modalAdminLocal, dom.modalProposalDetail].forEach((m) => {
            if (m && e.target === m) closeModal(m);
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            [dom.modalOrmawa, dom.modalStaffRole, dom.modalAdminLocal, dom.modalProposalDetail].forEach(closeModal);
        }
    });

    // ========================
    // ADMIN VIEW SWITCHER
    // ========================
    const TAB_META = {
        'dashboard': { title: 'Dashboard Admin', hash: '#section-admin-summary' },
        'verifikasi-sk': { title: 'Verifikasi SK Pengurus', hash: '#section-verifikasi-sk' },
        'ormawa': { title: 'Data Ormawa', hash: '#section-admin-ormawa' },
        'staff': { title: 'Manajemen Staf & Pembina', hash: '#section-admin-staff' },
        'proposals': { title: 'Monitoring Proposal', hash: '#section-admin-proposals' },
        'pembina': { title: 'Review Proposal Pembina', hash: '#section-pembina-proposals' },
        'dekan': { title: 'Review Proposal Dekan', hash: '#section-dekan-proposals' },
    };

    const HASH_TO_TAB = {
        '#section-admin-summary': 'dashboard',
        '#section-verifikasi-sk': 'verifikasi-sk',
        '#section-admin-ormawa': 'ormawa',
        '#section-admin-staff': 'staff',
        '#section-admin-proposals': 'proposals',
        '#section-pembina-proposals': 'pembina',
        '#section-dekan-proposals': 'dekan',
    };

    window.activateAdminView = function (tabName, updateHash = true) {
        if (!TAB_META[tabName]) tabName = 'dashboard';
        state.activeAdminTab = tabName;

        const roles = Array.isArray(state.currentUser?.roles)
            ? state.currentUser.roles.map((r) => String(r).toLowerCase())
            : [];

        dom.sectionStatus?.classList.toggle('hidden', tabName !== 'dashboard');
        dom.sectionAdminSummary?.classList.toggle('hidden', tabName !== 'dashboard');
        dom.sectionVerifikasiSk?.classList.toggle('hidden', tabName !== 'verifikasi-sk');
        dom.sectionOrmawa?.classList.toggle('hidden', tabName !== 'ormawa');
        dom.sectionStaff?.classList.toggle('hidden', tabName !== 'staff');
        dom.sectionProposals?.classList.toggle('hidden', tabName !== 'proposals');

        if (roles.includes('pembina')) {
            dom.sectionPembina?.classList.toggle('hidden', tabName !== 'pembina');
        }
        if (roles.includes('dekan')) {
            dom.sectionDekan?.classList.toggle('hidden', tabName !== 'dekan');
        }

        if (dom.pageTitle) {
            dom.pageTitle.textContent = TAB_META[tabName].title;
        }

        window.setActiveSidebarItem?.(tabName);

        if (updateHash && window.location.hash !== TAB_META[tabName].hash) {
            history.replaceState(null, '', TAB_META[tabName].hash);
        }

        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    function updateSummaryCounters() {
        if (dom.statOrmawaActive) {
            dom.statOrmawaActive.textContent = state.ormawas.filter((o) => o.is_active !== false).length;
        }
        if (dom.statStaffActive) {
            dom.statStaffActive.textContent = state.staffRoles.filter((s) => s.is_active).length;
        }
        if (dom.statProposalTotal) {
            dom.statProposalTotal.textContent = state.proposals.length;
        }
        if (dom.statProposalApproved) {
            dom.statProposalApproved.textContent = state.proposals.filter((p) => p.status === 'approved_dekan').length;
        }
    }

    // ========================
    // 1. DATA ORMAWA
    // ========================
    function populateProposalOrmawaFilter() {
        if (!dom.proposalsOrmawaFilter) return;
        const currentVal = dom.proposalsOrmawaFilter.value;
        dom.proposalsOrmawaFilter.innerHTML = '<option value="">Semua Ormawa</option>' + state.ormawas.map((o) => {
            const label = o.singkatan ? `${o.nama_ormawa} (${o.singkatan})` : o.nama_ormawa;
            return `<option value="${escapeHtml(o.id)}">${escapeHtml(label)}</option>`;
        }).join('');
        dom.proposalsOrmawaFilter.value = currentVal;
    }

    function populateOrmawaPembinaSelect(selectedId = null) {
        if (!dom.inputPembinaOrmawa) return;
        const activePembinas = state.staffRoles.filter(
            (s) => s.role === 'pembina' && (s.is_active || Number(s.id) === Number(selectedId))
        );

        dom.inputPembinaOrmawa.innerHTML = '<option value="">-- Belum ditetapkan --</option>' + activePembinas.map((p) => {
            const nama = p.nama_cache || p.id_penduduk;
            const inactiveTag = !p.is_active ? ' [Nonaktif]' : '';
            return `<option value="${escapeHtml(p.id)}">${escapeHtml(`${nama} (${p.id_penduduk})${inactiveTag}`)}</option>`;
        }).join('');

        dom.inputPembinaOrmawa.value = selectedId ? String(selectedId) : '';
    }

    function renderOrmawaTable() {
        const term = (dom.ormawaSearch?.value || '').trim().toLocaleLowerCase('id');
        const statusFilter = dom.ormawaStatusFilter?.value ?? '';

        const filtered = state.ormawas.filter((o) => {
            if (statusFilter === '1' && !o.is_active) return false;
            if (statusFilter === '0' && o.is_active) return false;
            if (!term) return true;
            return [o.nama_ormawa, o.singkatan, o.pembina?.nama_cache, o.pembina?.id_penduduk]
                .join(' ')
                .toLocaleLowerCase('id')
                .includes(term);
        });

        if (dom.ormawaCount) dom.ormawaCount.textContent = `${filtered.length} Ormawa`;

        if (filtered.length === 0) {
            dom.ormawaList.innerHTML = `
                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center">
                    <p class="text-sm font-medium text-slate-700">${state.ormawas.length ? 'Tidak ada Ormawa yang cocok dengan pencarian.' : 'Belum ada data Ormawa.'}</p>
                </div>
            `;
            return;
        }

        dom.ormawaList.innerHTML = `
            <div class="sipengko-table-wrap overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full min-w-[840px] border-collapse text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">
                        <th class="w-12 px-3 py-3 text-center whitespace-nowrap">No</th>
                        <th class="px-4 py-3 whitespace-nowrap">Ormawa</th>
                        <th class="px-4 py-3 whitespace-nowrap">Pembina</th>
                        <th class="px-4 py-3 whitespace-nowrap">Aktivitas</th>
                        <th class="px-4 py-3 whitespace-nowrap">Status</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    ${filtered.map((o, idx) => {
                        const pembinaText = o.pembina
                            ? `<p class="font-medium text-slate-800">${escapeHtml(o.pembina.nama_cache || o.pembina.id_penduduk)}</p><p class="font-mono text-[11px] text-slate-400">ID Staff: ${escapeHtml(o.pembina.id_penduduk)}</p>`
                            : '<span class="text-xs text-slate-400">Belum ditetapkan</span>';

                        const toggleAction = o.is_active
                            ? `<button type="button" data-ormawa-deactivate="${escapeHtml(o.id)}" class="cursor-pointer rounded-lg border border-rose-200 bg-white px-2.5 py-1.5 text-xs font-semibold whitespace-nowrap text-rose-700 transition hover:bg-rose-50 disabled:opacity-60">Nonaktifkan</button>`
                            : `<button type="button" data-ormawa-activate="${escapeHtml(o.id)}" class="cursor-pointer rounded-lg border border-emerald-200 bg-white px-2.5 py-1.5 text-xs font-semibold whitespace-nowrap text-emerald-700 transition hover:bg-emerald-50 disabled:opacity-60">Aktifkan</button>`;

                        return `
                            <tr class="align-middle transition hover:bg-slate-50/70">
                                <td class="px-3 py-3.5 text-center text-xs font-semibold tabular-nums whitespace-nowrap text-slate-500">${idx + 1}</td>
                                <td class="px-4 py-3.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-semibold text-slate-900">${escapeHtml(o.nama_ormawa)}</p>
                                        <span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] font-semibold text-slate-700">${escapeHtml(o.singkatan)}</span>
                                    </div>
                                    <p class="mt-0.5 text-[11px] text-slate-400">ID Fakultas: ${escapeHtml(o.id_fakultas)}</p>
                                </td>
                                <td class="px-4 py-3.5 text-xs">${pembinaText}</td>
                                <td class="px-4 py-3.5 text-xs whitespace-nowrap text-slate-600">
                                    <span class="font-semibold text-slate-800">${escapeHtml(o.sk_verifications_count ?? 0)}</span> SK &bull;
                                    <span class="font-semibold text-slate-800">${escapeHtml(o.proposals_count ?? 0)}</span> Proposal
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">${activeBadge(Boolean(o.is_active))}</td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" data-ormawa-edit="${escapeHtml(o.id)}" class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-indigo-700">Edit</button>
                                        ${toggleAction}
                                    </div>
                                </td>
                            </tr>
                        `;
                    }).join('')}
                </tbody>
            </table>
            </div>
        `;
    }

    async function loadOrmawasAdmin() {
        if (!dom.ormawaList) return false;
        dom.ormawaList.innerHTML = '<p class="py-8 text-center text-sm text-slate-500">Memuat daftar Ormawa...</p>';
        try {
            const res = await apiRequest('/admin/ormawa');
            if (!res.ok) {
                dom.ormawaList.innerHTML = `<p class="py-8 text-center text-sm text-rose-700">${escapeHtml(extractErr(res.data, 'Gagal memuat data Ormawa.'))}</p>`;
                return false;
            }
            state.ormawas = Array.isArray(res.data?.data) ? res.data.data : [];
            renderOrmawaTable();
            populateProposalOrmawaFilter();
            updateSummaryCounters();
            return true;
        } catch {
            dom.ormawaList.innerHTML = '<p class="py-8 text-center text-sm text-rose-700">Gagal terhubung ke server.</p>';
            return false;
        }
    }

    function openOrmawaModal(ormawa = null) {
        hideNotice(dom.modalOrmawaError);
        dom.formOrmawa.reset();
        if (ormawa) {
            dom.modalOrmawaTitle.textContent = 'Edit Data Ormawa';
            dom.ormawaEditId.value = String(ormawa.id);
            dom.inputNamaOrmawa.value = ormawa.nama_ormawa || '';
            dom.inputSingkatanOrmawa.value = ormawa.singkatan || '';
            dom.inputFakultasOrmawa.value = ormawa.id_fakultas ?? 2;
            dom.inputActiveOrmawa.checked = Boolean(ormawa.is_active);
            populateOrmawaPembinaSelect(ormawa.pembina_id);
        } else {
            dom.modalOrmawaTitle.textContent = 'Tambah Ormawa';
            dom.ormawaEditId.value = '';
            dom.inputFakultasOrmawa.value = '2';
            dom.inputActiveOrmawa.checked = true;
            populateOrmawaPembinaSelect(null);
        }
        openModal(dom.modalOrmawa);
    }

    // ========================
    // 2A. STAF SSO (PEMBINA & DEKAN)
    // ========================
    function switchStaffSubTab(tab) {
        state.activeStaffSubTab = tab;
        const activeCls = 'cursor-pointer rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-indigo-700 shadow-2xs ring-1 ring-slate-200/80 transition';
        const idleCls = 'cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:text-slate-900';

        if (tab === 'sso') {
            dom.tabStaffSso.className = activeCls;
            dom.tabStaffSso.setAttribute('aria-selected', 'true');
            dom.tabAdminLocal.className = idleCls;
            dom.tabAdminLocal.setAttribute('aria-selected', 'false');
            dom.panelStaffSso.classList.remove('hidden');
            dom.panelAdminLocal.classList.add('hidden');
        } else {
            dom.tabAdminLocal.className = activeCls;
            dom.tabAdminLocal.setAttribute('aria-selected', 'true');
            dom.tabStaffSso.className = idleCls;
            dom.tabStaffSso.setAttribute('aria-selected', 'false');
            dom.panelAdminLocal.classList.remove('hidden');
            dom.panelStaffSso.classList.add('hidden');
        }
    }

    function renderStaffOrmawaChecklist(selectedIds = [], currentStaffId = null) {
        if (!dom.staffOrmawaChecklist) return;
        const selectedSet = new Set(selectedIds.map((id) => Number(id)));

        if (state.ormawas.length === 0) {
            dom.staffOrmawaChecklist.innerHTML = '<p class="text-xs text-slate-500">Belum ada data Ormawa.</p>';
            return;
        }

        dom.staffOrmawaChecklist.innerHTML = state.ormawas.map((o) => {
            const checked = selectedSet.has(Number(o.id)) ? 'checked' : '';
            const otherPembina = o.pembina && Number(o.pembina_id) !== Number(currentStaffId)
                ? `<span class="text-[11px] text-amber-700">(saat ini: ${escapeHtml(o.pembina.nama_cache || o.pembina.id_penduduk)})</span>`
                : '';
            const inactiveTag = !o.is_active ? '<span class="text-[11px] text-slate-400">[Nonaktif]</span>' : '';
            return `
                <label class="flex cursor-pointer items-start gap-2.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs hover:bg-slate-50">
                    <input type="checkbox" name="ormawa_ids[]" value="${escapeHtml(o.id)}" ${checked} class="mt-0.5 h-4 w-4 rounded border-slate-300 text-indigo-700 focus:ring-indigo-700">
                    <span class="flex-1">
                        <span class="font-semibold text-slate-800">${escapeHtml(o.nama_ormawa)}</span>
                        <span class="ml-1 font-mono text-[11px] text-slate-500">(${escapeHtml(o.singkatan)})</span>
                        ${inactiveTag}
                        ${otherPembina ? `<span class="block mt-0.5">${otherPembina}</span>` : ''}
                    </span>
                </label>
            `;
        }).join('');
    }

    function syncStaffRoleModalFields() {
        const isDekan = dom.inputStaffRole.value === 'dekan';
        dom.staffOrmawaField.classList.toggle('hidden', isDekan);
        dom.inputStaffFakultas.required = isDekan;
        dom.staffFakultasReqMark.classList.toggle('hidden', !isDekan);
    }

    function renderStaffTable() {
        const term = (dom.staffSearch?.value || '').trim().toLocaleLowerCase('id');
        const roleFilter = dom.staffRoleFilter?.value || '';
        const statusFilter = dom.staffStatusFilter?.value ?? '';

        const filtered = state.staffRoles.filter((s) => {
            if (roleFilter && s.role !== roleFilter) return false;
            if (statusFilter === '1' && !s.is_active) return false;
            if (statusFilter === '0' && s.is_active) return false;
            if (!term) return true;
            const ormawaText = (s.ormawas || []).map((o) => `${o.nama_ormawa} ${o.singkatan}`).join(' ');
            return [s.id_penduduk, s.nama_cache, s.role, ormawaText].join(' ').toLocaleLowerCase('id').includes(term);
        });

        if (dom.staffCount) dom.staffCount.textContent = `${filtered.length} staf`;

        if (filtered.length === 0) {
            dom.staffList.innerHTML = `
                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center">
                    <p class="text-sm font-medium text-slate-700">${state.staffRoles.length ? 'Tidak ada staf yang cocok dengan filter.' : 'Belum ada data Pembina atau Dekan.'}</p>
                </div>
            `;
            return;
        }

        dom.staffList.innerHTML = `
            <div class="sipengko-table-wrap overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full min-w-[880px] border-collapse text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">
                        <th class="w-12 px-3 py-3 text-center whitespace-nowrap">No</th>
                        <th class="px-4 py-3 whitespace-nowrap">ID Staff</th>
                        <th class="px-4 py-3 whitespace-nowrap">Nama (SSO)</th>
                        <th class="px-4 py-3 whitespace-nowrap">Role</th>
                        <th class="px-4 py-3 whitespace-nowrap">Ormawa Binaan</th>
                        <th class="px-4 py-3 whitespace-nowrap">Status</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    ${filtered.map((s, idx) => {
                        let binaanHtml = '<span class="text-xs text-slate-400">—</span>';
                        if (s.role === 'pembina') {
                            const ormawas = Array.isArray(s.ormawas) ? s.ormawas : [];
                            binaanHtml = ormawas.length
                                ? `<div class="flex flex-wrap gap-1.5">${ormawas.map((o) => `<span class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-700 ring-1 ring-inset ring-slate-200" title="${escapeHtml(o.nama_ormawa)}">${escapeHtml(o.singkatan || o.nama_ormawa)}</span>`).join('')}</div>`
                                : '<span class="text-xs text-slate-400">Belum dipetakan</span>';
                        } else if (s.role === 'dekan') {
                            binaanHtml = `<span class="text-xs text-slate-500">Fakultas (ID: ${escapeHtml(s.id_fakultas ?? '-')})</span>`;
                        }

                        const toggleBtn = s.is_active
                            ? `<button type="button" data-staff-toggle="${escapeHtml(s.id)}" data-target-active="0" class="cursor-pointer rounded-lg border border-rose-200 bg-white px-2.5 py-1.5 text-xs font-semibold whitespace-nowrap text-rose-700 transition hover:bg-rose-50 disabled:opacity-60">Nonaktifkan</button>`
                            : `<button type="button" data-staff-toggle="${escapeHtml(s.id)}" data-target-active="1" class="cursor-pointer rounded-lg border border-emerald-200 bg-white px-2.5 py-1.5 text-xs font-semibold whitespace-nowrap text-emerald-700 transition hover:bg-emerald-50 disabled:opacity-60">Aktifkan</button>`;

                        return `
                            <tr class="align-middle transition hover:bg-slate-50/70">
                                <td class="px-3 py-3.5 text-center text-xs font-semibold tabular-nums whitespace-nowrap text-slate-500">${idx + 1}</td>
                                <td class="px-4 py-3.5 font-mono text-xs font-semibold whitespace-nowrap text-slate-800">${escapeHtml(s.id_penduduk)}</td>
                                <td class="px-4 py-3.5 font-medium text-slate-900">${escapeHtml(s.nama_cache || '-')}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap">${roleBadge(s.role)}</td>
                                <td class="px-4 py-3.5">${binaanHtml}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap">${activeBadge(Boolean(s.is_active))}</td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" data-staff-edit="${escapeHtml(s.id)}" class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-indigo-700">Edit</button>
                                        ${toggleBtn}
                                    </div>
                                </td>
                            </tr>
                        `;
                    }).join('')}
                </tbody>
            </table>
            </div>
        `;
    }

    async function loadStaffRolesAdmin() {
        if (!dom.staffList) return false;
        dom.staffList.innerHTML = '<p class="py-8 text-center text-sm text-slate-500">Memuat daftar staf...</p>';
        try {
            const res = await apiRequest('/admin/staff-roles');
            if (!res.ok) {
                dom.staffList.innerHTML = `<p class="py-8 text-center text-sm text-rose-700">${escapeHtml(extractErr(res.data, 'Gagal memuat daftar staf.'))}</p>`;
                return false;
            }
            state.staffRoles = Array.isArray(res.data?.data) ? res.data.data : [];
            renderStaffTable();
            updateSummaryCounters();
            return true;
        } catch {
            dom.staffList.innerHTML = '<p class="py-8 text-center text-sm text-rose-700">Gagal terhubung ke server.</p>';
            return false;
        }
    }

    function openStaffModal(staff = null) {
        hideNotice(dom.modalStaffError);
        dom.formStaffRole.reset();
        if (staff) {
            dom.modalStaffRoleTitle.textContent = 'Edit Role Staf (SSO)';
            dom.staffEditId.value = String(staff.id);
            dom.inputStaffIdPenduduk.value = staff.id_penduduk || '';
            dom.inputStaffIdPenduduk.readOnly = true;
            dom.inputStaffRole.value = staff.role || 'pembina';
            dom.inputStaffNama.value = staff.nama_cache || '';
            dom.inputStaffFakultas.value = staff.id_fakultas ?? '';
            dom.inputStaffActive.checked = Boolean(staff.is_active);
            const assignedIds = (staff.ormawas || []).map((o) => o.id);
            renderStaffOrmawaChecklist(assignedIds, staff.id);
        } else {
            dom.modalStaffRoleTitle.textContent = 'Tambah Pembina / Dekan (SSO)';
            dom.staffEditId.value = '';
            dom.inputStaffIdPenduduk.readOnly = false;
            dom.inputStaffRole.value = 'pembina';
            dom.inputStaffFakultas.value = '2';
            dom.inputStaffActive.checked = true;
            renderStaffOrmawaChecklist([], null);
        }
        syncStaffRoleModalFields();
        openModal(dom.modalStaffRole);
    }

    // ========================
    // 2B. AKUN ADMIN LOKAL
    // ========================
    function renderAdminLocalTable() {
        const term = (dom.localSearch?.value || '').trim().toLocaleLowerCase('id');
        const statusFilter = dom.localStatusFilter?.value ?? '';

        const filtered = state.adminAccounts.filter((a) => {
            if (statusFilter === '1' && !a.is_active) return false;
            if (statusFilter === '0' && a.is_active) return false;
            if (!term) return true;
            return [a.name, a.username, a.email].join(' ').toLocaleLowerCase('id').includes(term);
        });

        if (dom.localCount) dom.localCount.textContent = `${filtered.length} akun`;

        if (filtered.length === 0) {
            dom.localList.innerHTML = `
                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center">
                    <p class="text-sm font-medium text-slate-700">${state.adminAccounts.length ? 'Tidak ada akun Admin yang cocok.' : 'Belum ada akun Admin lokal.'}</p>
                </div>
            `;
            return;
        }

        dom.localList.innerHTML = `
            <div class="sipengko-table-wrap overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full min-w-[800px] border-collapse text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">
                        <th class="w-12 px-3 py-3 text-center whitespace-nowrap">No</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Username</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    ${filtered.map((a, idx) => {
                        const isSelf = state.currentUser?.id_penduduk === a.username;
                        const selfTag = isSelf ? '<span class="ml-1.5 rounded bg-indigo-50 px-1.5 py-0.5 text-[10px] font-semibold text-indigo-700">Akun Anda</span>' : '';
                        const toggleBtn = a.is_active
                            ? `<button type="button" data-admin-toggle="${escapeHtml(a.id)}" data-target-active="0" ${isSelf ? 'disabled' : ''} class="cursor-pointer rounded-lg border border-amber-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-amber-700 transition hover:bg-amber-50 disabled:cursor-not-allowed disabled:opacity-40">Nonaktifkan</button>`
                            : `<button type="button" data-admin-toggle="${escapeHtml(a.id)}" data-target-active="1" class="cursor-pointer rounded-lg border border-emerald-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50">Aktifkan</button>`;

                        return `
                            <tr class="align-middle hover:bg-slate-50/70">
                                <td class="px-3 py-3.5 text-center text-xs font-semibold tabular-nums whitespace-nowrap text-slate-500">${idx + 1}</td>
                                <td class="px-4 py-3.5 font-medium text-slate-900">${escapeHtml(a.name)}${selfTag}</td>
                                <td class="px-4 py-3.5 font-mono text-xs font-semibold text-slate-700">${escapeHtml(a.username)}</td>
                                <td class="px-4 py-3.5 text-xs text-slate-600">${escapeHtml(a.email)}</td>
                                <td class="px-4 py-3.5">${activeBadge(Boolean(a.is_active))}</td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" data-admin-edit="${escapeHtml(a.id)}" class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-indigo-700">Edit</button>
                                        ${toggleBtn}
                                        <button type="button" data-admin-delete="${escapeHtml(a.id)}" data-admin-name="${escapeHtml(a.name)}" ${isSelf ? 'disabled' : ''} class="cursor-pointer rounded-lg border border-rose-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-50 disabled:cursor-not-allowed disabled:opacity-40">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                        `;
                    }).join('')}
                </tbody>
            </table>
            </div>
        `;
    }

    async function loadAdminAccounts() {
        if (!dom.localList) return false;
        dom.localList.innerHTML = '<p class="py-8 text-center text-sm text-slate-500">Memuat daftar akun Admin lokal...</p>';
        try {
            const res = await apiRequest('/admin/admins');
            if (!res.ok) {
                dom.localList.innerHTML = `<p class="py-8 text-center text-sm text-rose-700">${escapeHtml(extractErr(res.data, 'Gagal memuat akun Admin.'))}</p>`;
                return false;
            }
            state.adminAccounts = Array.isArray(res.data?.data) ? res.data.data : [];
            renderAdminLocalTable();
            return true;
        } catch {
            dom.localList.innerHTML = '<p class="py-8 text-center text-sm text-rose-700">Gagal terhubung ke server.</p>';
            return false;
        }
    }

    function openAdminLocalModal(admin = null) {
        hideNotice(dom.modalAdminLocalError);
        dom.formAdminLocal.reset();
        if (admin) {
            dom.modalAdminLocalTitle.textContent = 'Edit Akun Admin Lokal';
            dom.adminLocalEditId.value = String(admin.id);
            dom.inputAdminLocalName.value = admin.name || '';
            dom.inputAdminLocalUsername.value = admin.username || '';
            dom.inputAdminLocalEmail.value = admin.email || '';
            dom.inputAdminLocalFakultas.value = admin.id_fakultas ?? '';
            dom.inputAdminLocalActive.checked = Boolean(admin.is_active);
            dom.inputAdminLocalPassword.required = false;
            dom.inputAdminLocalPassword.placeholder = 'Kosongkan jika tidak mengubah password';
            dom.adminPasswordReqMark.classList.add('hidden');
            dom.adminPasswordHint.textContent = 'Opsional. Isi minimal 8 karakter jika ingin mengganti password.';
        } else {
            dom.modalAdminLocalTitle.textContent = 'Tambah Akun Admin Lokal';
            dom.adminLocalEditId.value = '';
            dom.inputAdminLocalFakultas.value = '2';
            dom.inputAdminLocalActive.checked = true;
            dom.inputAdminLocalPassword.required = true;
            dom.inputAdminLocalPassword.placeholder = 'Minimal 8 karakter';
            dom.adminPasswordReqMark.classList.remove('hidden');
            dom.adminPasswordHint.textContent = 'Wajib diisi, minimal 8 karakter.';
        }
        openModal(dom.modalAdminLocal);
    }

    // ========================
    // 3. MONITORING PROPOSAL (READ-ONLY)
    // ========================
    function renderProposalsTable() {
        const term = (dom.proposalsSearch?.value || '').trim().toLocaleLowerCase('id');
        const statusFilter = dom.proposalsStatusFilter?.value || '';
        const ormawaFilter = dom.proposalsOrmawaFilter?.value || '';

        const filtered = state.proposals.filter((p) => {
            if (statusFilter && p.status !== statusFilter) return false;
            if (ormawaFilter && String(p.ormawa_id) !== String(ormawaFilter)) return false;
            if (!term) return true;
            return [
                p.judul_kegiatan,
                p.nama_pengaju,
                p.nim_pengaju,
                window.getProdiFromNim?.(p.nim_pengaju),
                p.ormawa?.nama_ormawa,
                p.ormawa?.singkatan,
            ].join(' ').toLocaleLowerCase('id').includes(term);
        });

        if (dom.proposalsCount) dom.proposalsCount.textContent = `${filtered.length} proposal`;

        if (filtered.length === 0) {
            dom.proposalsList.innerHTML = `
                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center">
                    <p class="text-sm font-medium text-slate-700">${state.proposals.length ? 'Tidak ada proposal yang cocok dengan filter.' : 'Belum ada proposal dari Ormawa.'}</p>
                </div>
            `;
            return;
        }

        dom.proposalsList.innerHTML = `
            <div class="sipengko-table-wrap overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full min-w-[880px] border-collapse text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">
                        <th class="w-12 px-3 py-3 text-center whitespace-nowrap">No</th>
                        <th class="px-4 py-3 whitespace-nowrap">Kegiatan &amp; Pengaju</th>
                        <th class="px-4 py-3 whitespace-nowrap">Ormawa</th>
                        <th class="px-4 py-3 whitespace-nowrap">Pelaksanaan &amp; Anggaran</th>
                        <th class="px-4 py-3 whitespace-nowrap">Status</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    ${filtered.map((p, idx) => {
                        const ormawaName = p.ormawa?.nama_ormawa || `Ormawa #${p.ormawa_id}`;
                        const ormawaSingkatan = p.ormawa?.singkatan ? ` (${p.ormawa.singkatan})` : '';
                        const prodi = window.getProdiFromNim?.(p.nim_pengaju);
                        const pengajuDisplay = p.nama_pengaju
                            ? `<span class="font-medium text-slate-700">${escapeHtml(p.nama_pengaju)}</span> &bull; NIM <span class="font-mono font-medium text-slate-700">${escapeHtml(p.nim_pengaju || '-')}</span>`
                            : `NIM <span class="font-mono font-medium text-slate-700">${escapeHtml(p.nim_pengaju || '-')}</span>`;

                        return `
                            <tr class="align-middle transition hover:bg-slate-50/70">
                                <td class="px-3 py-3.5 text-center text-xs font-semibold tabular-nums whitespace-nowrap text-slate-500">${idx + 1}</td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-slate-900">${escapeHtml(p.judul_kegiatan)}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        ${pengajuDisplay}${prodi ? ` &bull; <span class="text-indigo-700">${escapeHtml(prodi)}</span>` : ''}
                                    </p>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-700">
                                    <p class="font-medium text-slate-900">${escapeHtml(ormawaName + ormawaSingkatan)}</p>
                                    <p class="mt-0.5 text-[11px] text-slate-400">Diajukan ${escapeHtml(window.formatDate(p.created_at))}</p>
                                </td>
                                <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                                    <p class="font-medium text-slate-800">${escapeHtml(window.formatDate(p.tanggal_pelaksanaan))}</p>
                                    <p class="mt-0.5 font-semibold text-indigo-700">${escapeHtml(window.formatRupiah(p.anggaran))}</p>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">${proposalBadge(p.status)}</td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <button
                                        type="button"
                                        data-proposal-detail="${escapeHtml(p.id)}"
                                        class="cursor-pointer rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100"
                                    >
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        `;
                    }).join('')}
                </tbody>
            </table>
            </div>
        `;
    }

    async function loadProposalsAdmin() {
        if (!dom.proposalsList) return false;
        dom.proposalsList.innerHTML = '<p class="py-8 text-center text-sm text-slate-500">Memuat daftar proposal...</p>';
        try {
            const res = await apiRequest('/admin/proposals');
            if (!res.ok) {
                dom.proposalsList.innerHTML = `<p class="py-8 text-center text-sm text-rose-700">${escapeHtml(extractErr(res.data, 'Gagal memuat daftar proposal.'))}</p>`;
                return false;
            }
            state.proposals = Array.isArray(res.data?.data) ? res.data.data : [];
            renderProposalsTable();
            updateSummaryCounters();
            return true;
        } catch {
            dom.proposalsList.innerHTML = '<p class="py-8 text-center text-sm text-rose-700">Gagal terhubung ke server.</p>';
            return false;
        }
    }

    function renderProposalDetailContent(p) {
        const ormawaName = p.ormawa?.nama_ormawa || `Ormawa #${p.ormawa_id}`;
        const ormawaSingkatan = p.ormawa?.singkatan ? ` (${p.ormawa.singkatan})` : '';
        const pembinaName = p.ormawa?.pembina?.nama_cache || p.ormawa?.pembina?.id_penduduk || 'Belum ditetapkan';
        const prodi = window.getProdiFromNim?.(p.nim_pengaju);
        const hasProposalFile = p.file_proposal_available !== undefined
            ? Boolean(p.file_proposal_available)
            : Boolean(p.file_proposal_path);
        const hasSignedFile = p.file_pembina_signed_available !== undefined
            ? Boolean(p.file_pembina_signed_available)
            : Boolean(p.file_pembina_signed_path);
        const hasFinalFile = p.status === 'approved_dekan' && (p.file_final_available !== undefined
            ? Boolean(p.file_final_available)
            : Boolean(p.file_final_path));
        const proposalFileMissing = Boolean(p.file_proposal_path) && !hasProposalFile;
        const signedFileMissing = Boolean(p.file_pembina_signed_path) && !hasSignedFile;
        const finalFileMissing = p.status === 'approved_dekan' && Boolean(p.file_final_path) && !hasFinalFile;
        const logs = Array.isArray(p.approval_logs) ? p.approval_logs : [];

        const timelineHtml = logs.length
            ? `
                <ol class="relative mt-3 space-y-4 border-l border-slate-200 pl-5">
                    ${logs.map((log) => {
                        const tahap = log.tahap === 'dekan' ? 'Dekan (Tahap 2)' : 'Pembina (Tahap 1)';
                        const actorName = log.actor?.nama_cache || log.actor?.id_penduduk || '-';
                        const dotCls = log.aksi === 'approved'
                            ? 'bg-emerald-500'
                            : (log.aksi === 'revision' ? 'bg-amber-500' : 'bg-rose-500');
                        const catatan = log.catatan
                            ? `<p class="mt-2 rounded-lg bg-slate-50 px-3 py-2 text-xs text-slate-700 whitespace-pre-line">${escapeHtml(log.catatan)}</p>`
                            : '<p class="mt-1.5 text-xs italic text-slate-400">Tidak ada catatan tambahan.</p>';
                        return `
                            <li class="relative">
                                <span class="absolute -left-[25px] top-1.5 h-2.5 w-2.5 rounded-full ${dotCls} ring-4 ring-white"></span>
                                <div class="rounded-xl border border-slate-200 bg-white p-3.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <p class="text-xs font-bold text-slate-900">${escapeHtml(tahap)}</p>
                                            <p class="text-[11px] text-slate-500">${escapeHtml(actorName)}</p>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            ${logActionBadge(log.aksi)}
                                            <span class="text-[11px] text-slate-400">${escapeHtml(window.formatDateTime(log.created_at))}</span>
                                        </div>
                                    </div>
                                    ${catatan}
                                </div>
                            </li>
                        `;
                    }).join('')}
                </ol>
            `
            : `
                <div class="mt-3 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-5 text-center">
                    <p class="text-xs text-slate-500">Belum ada riwayat persetujuan dari Pembina maupun Dekan.</p>
                </div>
            `;

        dom.modalProposalDetailTitle.textContent = p.judul_kegiatan || 'Detail Proposal';
        dom.modalProposalDetailBody.innerHTML = `
            <div class="space-y-5">
                <p id="modalProposalFileErr" role="alert" class="hidden rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs text-rose-700"></p>

                <!-- Info Utama -->
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-indigo-700">${escapeHtml(ormawaName + ormawaSingkatan)}</span>
                    ${proposalBadge(p.status)}
                </div>

                <div class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs sm:grid-cols-2">
                    <div>
                        <p class="text-[11px] text-slate-500">Mahasiswa Pengaju</p>
                        <p class="mt-0.5 font-semibold text-slate-900">
                            ${p.nama_pengaju ? `${escapeHtml(p.nama_pengaju)} &bull; ` : ''}<span class="font-mono">${escapeHtml(p.nim_pengaju || '-')}</span>${prodi ? ` <span class="font-normal text-indigo-700">(${escapeHtml(prodi)})</span>` : ''}
                        </p>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-500">Pembina Ormawa</p>
                        <p class="mt-0.5 font-semibold text-slate-900">${escapeHtml(pembinaName)}</p>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-500">Tanggal Pelaksanaan</p>
                        <p class="mt-0.5 font-semibold text-slate-900">${escapeHtml(window.formatDate(p.tanggal_pelaksanaan))}</p>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-500">Anggaran Diajukan</p>
                        <p class="mt-0.5 font-semibold text-indigo-700">${escapeHtml(window.formatRupiah(p.anggaran))}</p>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-500">Tanggal Pengajuan</p>
                        <p class="mt-0.5 font-medium text-slate-800">${escapeHtml(window.formatDateTime(p.created_at))}</p>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-500">Pembaruan Terakhir</p>
                        <p class="mt-0.5 font-medium text-slate-800">${escapeHtml(window.formatDateTime(p.updated_at))}</p>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Deskripsi Kegiatan</p>
                    <p class="mt-1.5 rounded-xl border border-slate-200 bg-white p-3.5 text-sm leading-relaxed text-slate-700 whitespace-pre-line">${escapeHtml(p.deskripsi || '-')}</p>
                </div>

                <!-- Dokumen PDF -->
                <div>
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Berkas Dokumen</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        ${hasProposalFile ? `
                            <button type="button" data-admin-file-preview="/admin/proposals/${escapeHtml(p.id)}/file/proposal" class="cursor-pointer rounded-xl border border-indigo-200 bg-indigo-50 px-3.5 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 disabled:opacity-60">
                                Lihat Proposal (PDF)
                            </button>
                            <button type="button" data-admin-file-download="/admin/proposals/${escapeHtml(p.id)}/file/proposal?download=1" data-filename="proposal-${escapeHtml(p.id)}.pdf" class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:opacity-60">
                                Unduh Proposal (PDF)
                            </button>
                        ` : (proposalFileMissing
                            ? '<span class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-[11px] font-medium text-amber-800">Berkas proposal (PDF) belum tersalin di storage server.</span>'
                            : '<span class="text-xs text-slate-400">Berkas proposal belum tersedia.</span>')}

                        ${hasSignedFile ? `
                            <button type="button" data-admin-file-preview="/admin/proposals/${escapeHtml(p.id)}/file/pembina_signed" class="cursor-pointer rounded-xl border border-indigo-200 bg-indigo-50 px-3.5 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100 disabled:opacity-60">
                                Lihat TTD Pembina (PDF)
                            </button>
                            <button type="button" data-admin-file-download="/admin/proposals/${escapeHtml(p.id)}/file/pembina_signed?download=1" data-filename="proposal-ttd-pembina-${escapeHtml(p.id)}.pdf" class="cursor-pointer rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 disabled:opacity-60">
                                Unduh TTD Pembina
                            </button>
                        ` : (signedFileMissing
                            ? '<span class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-[11px] font-medium text-amber-800">Berkas TTD Pembina (PDF) belum tersalin di storage server.</span>'
                            : '')}

                        ${hasFinalFile ? `
                            <button type="button" data-admin-file-preview="/admin/proposals/${escapeHtml(p.id)}/file/final" class="cursor-pointer rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100 disabled:opacity-60">
                                Lihat Disposisi Final (PDF)
                            </button>
                            <button type="button" data-admin-file-download="/admin/proposals/${escapeHtml(p.id)}/file/final?download=1" data-filename="disposisi-final-${escapeHtml(p.id)}.pdf" class="cursor-pointer rounded-xl bg-emerald-700 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-emerald-800 disabled:opacity-60">
                                Unduh Disposisi Final
                            </button>
                        ` : (finalFileMissing
                            ? '<span class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-[11px] font-medium text-amber-800">Berkas disposisi final (PDF) belum tersalin di storage server.</span>'
                            : '')}
                    </div>
                </div>

                <!-- Timeline Riwayat Persetujuan -->
                <div>
                    <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Timeline Riwayat Persetujuan</p>
                    ${timelineHtml}
                </div>
            </div>
        `;
    }

    async function openProposalDetailModal(proposalId) {
        dom.modalProposalDetailTitle.textContent = 'Detail Proposal';
        dom.modalProposalDetailBody.innerHTML = '<p class="py-8 text-center text-sm text-slate-500">Memuat detail proposal...</p>';
        openModal(dom.modalProposalDetail);

        try {
            const res = await apiRequest(`/admin/proposals/${encodeURIComponent(proposalId)}`);
            if (!res.ok || !res.data?.data) {
                dom.modalProposalDetailBody.innerHTML = `<p class="py-8 text-center text-sm text-rose-700">${escapeHtml(extractErr(res.data, 'Gagal memuat detail proposal.'))}</p>`;
                return;
            }
            renderProposalDetailContent(res.data.data);
        } catch {
            dom.modalProposalDetailBody.innerHTML = '<p class="py-8 text-center text-sm text-rose-700">Gagal terhubung ke server.</p>';
        }
    }

    // ========================
    // BIND EVENT LISTENERS
    // ========================
    function bindEvents() {
        // Shortcut buttons on Dashboard Admin
        document.querySelectorAll('[data-jump-admin-tab]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (btn.dataset.jumpProposalStatus && dom.proposalsStatusFilter) {
                    dom.proposalsStatusFilter.value = btn.dataset.jumpProposalStatus;
                    renderProposalsTable();
                } else if (btn.dataset.jumpAdminTab === 'proposals' && dom.proposalsStatusFilter) {
                    dom.proposalsStatusFilter.value = '';
                    renderProposalsTable();
                }
                window.activateAdminView(btn.dataset.jumpAdminTab);
            });
        });

        // 1. Ormawa listeners
        dom.ormawaSearch?.addEventListener('input', renderOrmawaTable);
        dom.ormawaStatusFilter?.addEventListener('change', renderOrmawaTable);
        dom.btnRefreshOrmawa?.addEventListener('click', async () => {
            dom.btnRefreshOrmawa.disabled = true;
            hideNotice(dom.ormawaMsg);
            try {
                await Promise.all([loadOrmawasAdmin(), loadStaffRolesAdmin()]);
            } finally {
                dom.btnRefreshOrmawa.disabled = false;
            }
        });
        dom.btnOpenAddOrmawa?.addEventListener('click', () => openOrmawaModal(null));

        dom.ormawaList?.addEventListener('click', async (e) => {
            const editBtn = e.target.closest('[data-ormawa-edit]');
            if (editBtn) {
                const target = state.ormawas.find((o) => String(o.id) === editBtn.dataset.ormawaEdit);
                if (target) openOrmawaModal(target);
                return;
            }

            const deactivateBtn = e.target.closest('[data-ormawa-deactivate]');
            if (deactivateBtn) {
                const id = deactivateBtn.dataset.ormawaDeactivate;
                const target = state.ormawas.find((o) => String(o.id) === id);
                if (!window.confirm(`Nonaktifkan Ormawa "${target?.nama_ormawa || id}"? Data riwayat proposal dan SK tetap aman.`)) {
                    return;
                }
                deactivateBtn.disabled = true;
                hideNotice(dom.ormawaMsg);
                try {
                    const res = await apiRequest(`/admin/ormawa/${encodeURIComponent(id)}`, { method: 'DELETE' });
                    if (!res.ok) {
                        showNotice(dom.ormawaMsg, extractErr(res.data, 'Gagal menonaktifkan Ormawa.'), 'error');
                        return;
                    }
                    await Promise.all([loadOrmawasAdmin(), loadStaffRolesAdmin()]);
                    showNotice(dom.ormawaMsg, res.data?.message || 'Ormawa berhasil dinonaktifkan.', 'success');
                } catch {
                    showNotice(dom.ormawaMsg, 'Gagal terhubung ke server.', 'error');
                } finally {
                    deactivateBtn.disabled = false;
                }
                return;
            }

            const activateBtn = e.target.closest('[data-ormawa-activate]');
            if (activateBtn) {
                const id = activateBtn.dataset.ormawaActivate;
                activateBtn.disabled = true;
                hideNotice(dom.ormawaMsg);
                try {
                    const res = await apiRequest(`/admin/ormawa/${encodeURIComponent(id)}/status`, {
                        method: 'PATCH',
                        body: JSON.stringify({ is_active: true }),
                    });
                    if (!res.ok) {
                        showNotice(dom.ormawaMsg, extractErr(res.data, 'Gagal mengaktifkan Ormawa.'), 'error');
                        return;
                    }
                    await loadOrmawasAdmin();
                    showNotice(dom.ormawaMsg, res.data?.message || 'Ormawa berhasil diaktifkan.', 'success');
                } catch {
                    showNotice(dom.ormawaMsg, 'Gagal terhubung ke server.', 'error');
                } finally {
                    activateBtn.disabled = false;
                }
            }
        });

        dom.formOrmawa?.addEventListener('submit', async (e) => {
            e.preventDefault();
            hideNotice(dom.modalOrmawaError);
            const editId = dom.ormawaEditId.value;
            const payload = {
                nama_ormawa: dom.inputNamaOrmawa.value.trim(),
                singkatan: dom.inputSingkatanOrmawa.value.trim(),
                id_fakultas: Number(dom.inputFakultasOrmawa.value),
                pembina_id: dom.inputPembinaOrmawa.value ? Number(dom.inputPembinaOrmawa.value) : null,
                is_active: dom.inputActiveOrmawa.checked,
            };

            dom.btnSaveOrmawa.disabled = true;
            dom.btnSaveOrmawa.textContent = 'Menyimpan...';
            try {
                const endpoint = editId ? `/admin/ormawa/${encodeURIComponent(editId)}` : '/admin/ormawa';
                const method = editId ? 'PUT' : 'POST';
                const res = await apiRequest(endpoint, { method, body: JSON.stringify(payload) });
                if (!res.ok) {
                    dom.modalOrmawaError.textContent = extractErr(res.data, 'Gagal menyimpan data Ormawa.');
                    dom.modalOrmawaError.classList.remove('hidden');
                    return;
                }
                closeModal(dom.modalOrmawa);
                await Promise.all([loadOrmawasAdmin(), loadStaffRolesAdmin()]);
                showNotice(dom.ormawaMsg, res.data?.message || 'Data Ormawa berhasil disimpan.', 'success');
            } catch {
                dom.modalOrmawaError.textContent = 'Gagal terhubung ke server.';
                dom.modalOrmawaError.classList.remove('hidden');
            } finally {
                dom.btnSaveOrmawa.disabled = false;
                dom.btnSaveOrmawa.textContent = 'Simpan Ormawa';
            }
        });

        // 2. Staff & Admin Lokal listeners
        dom.tabStaffSso?.addEventListener('click', () => switchStaffSubTab('sso'));
        dom.tabAdminLocal?.addEventListener('click', () => switchStaffSubTab('local'));
        dom.inputStaffRole?.addEventListener('change', syncStaffRoleModalFields);

        dom.staffSearch?.addEventListener('input', renderStaffTable);
        dom.staffRoleFilter?.addEventListener('change', renderStaffTable);
        dom.staffStatusFilter?.addEventListener('change', renderStaffTable);
        dom.btnRefreshStaff?.addEventListener('click', async () => {
            dom.btnRefreshStaff.disabled = true;
            hideNotice(dom.staffMsg);
            try {
                await Promise.all([loadStaffRolesAdmin(), loadOrmawasAdmin()]);
            } finally {
                dom.btnRefreshStaff.disabled = false;
            }
        });
        dom.btnOpenAddStaff?.addEventListener('click', () => openStaffModal(null));

        dom.staffList?.addEventListener('click', async (e) => {
            const editBtn = e.target.closest('[data-staff-edit]');
            if (editBtn) {
                const target = state.staffRoles.find((s) => String(s.id) === editBtn.dataset.staffEdit);
                if (target) openStaffModal(target);
                return;
            }

            const toggleBtn = e.target.closest('[data-staff-toggle]');
            if (toggleBtn) {
                const id = toggleBtn.dataset.staffToggle;
                const targetActive = toggleBtn.dataset.targetActive === '1';
                const target = state.staffRoles.find((s) => String(s.id) === id);
                const actionWord = targetActive ? 'mengaktifkan' : 'menonaktifkan';
                if (!window.confirm(`Yakin ingin ${actionWord} role ${target?.role || ''} untuk "${target?.nama_cache || target?.id_penduduk || id}"?`)) {
                    return;
                }
                toggleBtn.disabled = true;
                hideNotice(dom.staffMsg);
                try {
                    const res = await apiRequest(`/admin/staff-roles/${encodeURIComponent(id)}`, {
                        method: 'PUT',
                        body: JSON.stringify({ is_active: targetActive }),
                    });
                    if (!res.ok) {
                        showNotice(dom.staffMsg, extractErr(res.data, 'Gagal mengubah status staf.'), 'error');
                        return;
                    }
                    await Promise.all([loadStaffRolesAdmin(), loadOrmawasAdmin()]);
                    showNotice(dom.staffMsg, res.data?.message || 'Status staf berhasil diperbarui.', 'success');
                } catch {
                    showNotice(dom.staffMsg, 'Gagal terhubung ke server.', 'error');
                } finally {
                    toggleBtn.disabled = false;
                }
            }
        });

        dom.formStaffRole?.addEventListener('submit', async (e) => {
            e.preventDefault();
            hideNotice(dom.modalStaffError);
            const editId = dom.staffEditId.value;
            const role = dom.inputStaffRole.value;
            const namaVal = dom.inputStaffNama.value.trim();
            const fakVal = dom.inputStaffFakultas.value ? Number(dom.inputStaffFakultas.value) : null;
            const ormawaIds = Array.from(
                dom.staffOrmawaChecklist.querySelectorAll('input[name="ormawa_ids[]"]:checked')
            ).map((cb) => Number(cb.value));

            const payload = {
                role,
                id_fakultas: fakVal,
                is_active: dom.inputStaffActive.checked,
            };

            if (!editId) {
                payload.id_penduduk = dom.inputStaffIdPenduduk.value.trim();
            }
            if (namaVal) {
                payload.nama_cache = namaVal;
            }
            if (role === 'pembina') {
                payload.ormawa_ids = ormawaIds;
            }

            dom.btnSaveStaffRole.disabled = true;
            dom.btnSaveStaffRole.textContent = 'Menyimpan...';
            try {
                const endpoint = editId ? `/admin/staff-roles/${encodeURIComponent(editId)}` : '/admin/staff-roles';
                const method = editId ? 'PUT' : 'POST';
                const res = await apiRequest(endpoint, { method, body: JSON.stringify(payload) });
                if (!res.ok) {
                    dom.modalStaffError.textContent = extractErr(res.data, 'Gagal menyimpan data staf.');
                    dom.modalStaffError.classList.remove('hidden');
                    return;
                }
                closeModal(dom.modalStaffRole);
                await Promise.all([loadStaffRolesAdmin(), loadOrmawasAdmin()]);
                showNotice(dom.staffMsg, res.data?.message || 'Data staf berhasil disimpan.', 'success');
            } catch {
                dom.modalStaffError.textContent = 'Gagal terhubung ke server.';
                dom.modalStaffError.classList.remove('hidden');
            } finally {
                dom.btnSaveStaffRole.disabled = false;
                dom.btnSaveStaffRole.textContent = 'Simpan Staf';
            }
        });

        // 2B. Admin Lokal listeners
        dom.localSearch?.addEventListener('input', renderAdminLocalTable);
        dom.localStatusFilter?.addEventListener('change', renderAdminLocalTable);
        dom.btnRefreshLocal?.addEventListener('click', async () => {
            dom.btnRefreshLocal.disabled = true;
            hideNotice(dom.localMsg);
            try {
                await loadAdminAccounts();
            } finally {
                dom.btnRefreshLocal.disabled = false;
            }
        });
        dom.btnOpenAddLocal?.addEventListener('click', () => openAdminLocalModal(null));

        dom.localList?.addEventListener('click', async (e) => {
            const editBtn = e.target.closest('[data-admin-edit]');
            if (editBtn) {
                const target = state.adminAccounts.find((a) => String(a.id) === editBtn.dataset.adminEdit);
                if (target) openAdminLocalModal(target);
                return;
            }

            const toggleBtn = e.target.closest('[data-admin-toggle]');
            if (toggleBtn) {
                const id = toggleBtn.dataset.adminToggle;
                const targetActive = toggleBtn.dataset.targetActive === '1';
                toggleBtn.disabled = true;
                hideNotice(dom.localMsg);
                try {
                    const res = await apiRequest(`/admin/admins/${encodeURIComponent(id)}`, {
                        method: 'PUT',
                        body: JSON.stringify({ is_active: targetActive }),
                    });
                    if (!res.ok) {
                        showNotice(dom.localMsg, extractErr(res.data, 'Gagal mengubah status akun Admin.'), 'error');
                        return;
                    }
                    await loadAdminAccounts();
                    showNotice(dom.localMsg, res.data?.message || 'Status akun Admin diperbarui.', 'success');
                } catch {
                    showNotice(dom.localMsg, 'Gagal terhubung ke server.', 'error');
                } finally {
                    toggleBtn.disabled = false;
                }
                return;
            }

            const delBtn = e.target.closest('[data-admin-delete]');
            if (delBtn) {
                const id = delBtn.dataset.adminDelete;
                const name = delBtn.dataset.adminName || id;
                if (!window.confirm(`Hapus akun Admin lokal "${name}"? Tindakan ini tidak dapat dibatalkan.`)) {
                    return;
                }
                delBtn.disabled = true;
                hideNotice(dom.localMsg);
                try {
                    const res = await apiRequest(`/admin/admins/${encodeURIComponent(id)}`, { method: 'DELETE' });
                    if (!res.ok) {
                        showNotice(dom.localMsg, extractErr(res.data, 'Gagal menghapus akun Admin.'), 'error');
                        return;
                    }
                    await loadAdminAccounts();
                    showNotice(dom.localMsg, res.data?.message || 'Akun Admin berhasil dihapus.', 'success');
                } catch {
                    showNotice(dom.localMsg, 'Gagal terhubung ke server.', 'error');
                } finally {
                    delBtn.disabled = false;
                }
            }
        });

        dom.formAdminLocal?.addEventListener('submit', async (e) => {
            e.preventDefault();
            hideNotice(dom.modalAdminLocalError);
            const editId = dom.adminLocalEditId.value;
            const payload = {
                name: dom.inputAdminLocalName.value.trim(),
                username: dom.inputAdminLocalUsername.value.trim(),
                email: dom.inputAdminLocalEmail.value.trim(),
                id_fakultas: dom.inputAdminLocalFakultas.value ? Number(dom.inputAdminLocalFakultas.value) : null,
                is_active: dom.inputAdminLocalActive.checked,
            };

            const pwd = dom.inputAdminLocalPassword.value;
            if (pwd) {
                payload.password = pwd;
            }

            dom.btnSaveAdminLocal.disabled = true;
            dom.btnSaveAdminLocal.textContent = 'Menyimpan...';
            try {
                const endpoint = editId ? `/admin/admins/${encodeURIComponent(editId)}` : '/admin/admins';
                const method = editId ? 'PUT' : 'POST';
                const res = await apiRequest(endpoint, { method, body: JSON.stringify(payload) });
                if (!res.ok) {
                    dom.modalAdminLocalError.textContent = extractErr(res.data, 'Gagal menyimpan akun Admin lokal.');
                    dom.modalAdminLocalError.classList.remove('hidden');
                    return;
                }
                closeModal(dom.modalAdminLocal);
                await loadAdminAccounts();
                showNotice(dom.localMsg, res.data?.message || 'Akun Admin lokal berhasil disimpan.', 'success');
            } catch {
                dom.modalAdminLocalError.textContent = 'Gagal terhubung ke server.';
                dom.modalAdminLocalError.classList.remove('hidden');
            } finally {
                dom.btnSaveAdminLocal.disabled = false;
                dom.btnSaveAdminLocal.textContent = 'Simpan Admin';
            }
        });

        // 3. Monitoring Proposal listeners
        dom.proposalsSearch?.addEventListener('input', renderProposalsTable);
        dom.proposalsStatusFilter?.addEventListener('change', renderProposalsTable);
        dom.proposalsOrmawaFilter?.addEventListener('change', renderProposalsTable);
        dom.btnRefreshProposals?.addEventListener('click', async () => {
            dom.btnRefreshProposals.disabled = true;
            hideNotice(dom.proposalsMsg);
            try {
                await loadProposalsAdmin();
            } finally {
                dom.btnRefreshProposals.disabled = false;
            }
        });

        dom.proposalsList?.addEventListener('click', (e) => {
            const detailBtn = e.target.closest('[data-proposal-detail]');
            if (detailBtn) {
                openProposalDetailModal(detailBtn.dataset.proposalDetail);
            }
        });

        dom.modalProposalDetailBody?.addEventListener('click', async (e) => {
            const errBox = document.getElementById('modalProposalFileErr');
            const previewBtn = e.target.closest('[data-admin-file-preview]');
            if (previewBtn) {
                hideNotice(errBox);
                previewBtn.disabled = true;
                const orig = previewBtn.textContent;
                previewBtn.textContent = 'Membuka PDF...';
                try {
                    const res = await window.previewAuthenticatedFile(previewBtn.dataset.adminFilePreview);
                    if (!res.ok && errBox) {
                        errBox.textContent = res.message || 'Gagal membuka PDF.';
                        errBox.classList.remove('hidden');
                    }
                } finally {
                    previewBtn.disabled = false;
                    previewBtn.textContent = orig;
                }
                return;
            }

            const downloadBtn = e.target.closest('[data-admin-file-download]');
            if (downloadBtn) {
                hideNotice(errBox);
                downloadBtn.disabled = true;
                const orig = downloadBtn.textContent;
                downloadBtn.textContent = 'Mengunduh...';
                try {
                    const res = await window.downloadAuthenticatedFile(
                        downloadBtn.dataset.adminFileDownload,
                        downloadBtn.dataset.filename || 'dokumen.pdf'
                    );
                    if (!res.ok && errBox) {
                        errBox.textContent = res.message || 'Gagal mengunduh PDF.';
                        errBox.classList.remove('hidden');
                    }
                } finally {
                    downloadBtn.disabled = false;
                    downloadBtn.textContent = orig;
                }
            }
        });

        window.addEventListener('hashchange', () => {
            if (!state.currentUser) return;
            const mapped = HASH_TO_TAB[window.location.hash];
            if (mapped) {
                window.activateAdminView(mapped, false);
            }
        });
    }

    window.SipengkoAdminModules = {
        async init(user) {
            state.currentUser = user;
            if (!state.initialized) {
                bindEvents();
                state.initialized = true;
            }

            await Promise.all([
                loadOrmawasAdmin(),
                loadStaffRolesAdmin(),
                loadAdminAccounts(),
                loadProposalsAdmin(),
            ]);

            const initialTab = HASH_TO_TAB[window.location.hash] || 'dashboard';
            window.activateAdminView(initialTab, false);
        },
        hideAll() {
            dom.sectionOrmawa?.classList.add('hidden');
            dom.sectionStaff?.classList.add('hidden');
            dom.sectionProposals?.classList.add('hidden');
        },
    };
})();
</script>
