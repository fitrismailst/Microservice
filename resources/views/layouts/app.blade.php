<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIPENGKO')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html {
            scroll-behavior: smooth;
        }
        @keyframes sipengkoViewFadeIn {
            from {
                opacity: 0;
                transform: translateY(6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .sipengko-view-enter {
            animation: sipengkoViewFadeIn 220ms cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        /* Perbaikan layout & anti tumpang-tindih kolom Aksi dan Modal Detail Monitoring Proposal Admin */
        #section-admin-proposals #adminProposalsList table {
            table-layout: auto;
            border-collapse: collapse;
        }
        #section-admin-proposals #adminProposalsList th,
        #section-admin-proposals #adminProposalsList td {
            vertical-align: middle;
        }
        #section-admin-proposals #adminProposalsList th:nth-child(1),
        #section-admin-proposals #adminProposalsList td:nth-child(1),
        #section-admin-proposals #adminProposalsList th:nth-child(5),
        #section-admin-proposals #adminProposalsList td:nth-child(5),
        #section-admin-proposals #adminProposalsList th:last-child,
        #section-admin-proposals #adminProposalsList td:last-child {
            white-space: nowrap;
        }
        #section-admin-proposals #adminProposalsList td:last-child {
            width: 1%;
            text-align: right;
            padding-left: 1rem;
        }
        #section-admin-proposals #adminProposalsList td:last-child button,
        #modalProposalDetail #modalProposalDetailBody button {
            position: static;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            flex-shrink: 0;
        }
        #modalProposalDetail {
            z-index: 60;
        }
        #modalProposalDetail > div {
            position: relative;
        }
        /* Hide/Show Sidebar mulus untuk semua role di desktop */
        @media (min-width: 1024px) {
            #appSidebar {
                flex-shrink: 0;
                transition: margin-left 220ms cubic-bezier(0.16, 1, 0.3, 1), transform 200ms ease;
            }
            body.sidebar-hidden #appSidebar {
                margin-left: -16rem;
                pointer-events: none;
            }
        }
        /* Scrollbar tabel horizontal yang rapi dan ringan */
        .sipengko-table-wrap {
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased selection:bg-indigo-100 selection:text-indigo-900">
    <script>
        try {
            if (localStorage.getItem('sipengko_sidebar_hidden') === '1') {
                document.body.classList.add('sidebar-hidden');
            }
        } catch { /* abaikan */ }
    </script>

    <!-- Backdrop Mobile -->
    <div
        id="sidebarBackdrop"
        class="fixed inset-0 z-40 hidden bg-slate-900/40 lg:hidden"
        aria-hidden="true"
    ></div>

    <div class="flex min-h-screen overflow-x-clip">
        <!-- Sidebar Simpel (Tanpa Logo) -->
        <aside
            id="appSidebar"
            class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white shadow-xl transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 lg:shadow-none"
        >
            <div class="flex h-16 items-center justify-between border-b border-slate-200 px-5">
                <a href="{{ url('/dashboard') }}" class="block leading-tight">
                    <span class="block text-base font-bold tracking-tight text-indigo-700">SIPENGKO FT</span>
                    <span class="block text-[11px] font-medium text-slate-400">Fakultas Teknik UNUJA</span>
                </a>
                <button
                    type="button"
                    id="btnCloseSidebar"
                    class="cursor-pointer rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-800 lg:hidden"
                >
                    Tutup
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-3 py-4">
                <p id="sidebarHeading" class="mb-2 px-3 text-[11px] font-semibold tracking-wider text-slate-400 uppercase">
                    Navigasi
                </p>
                <nav id="sidebarNav" class="space-y-1" aria-label="Menu Utama">
                    <div class="h-9 animate-pulse rounded-lg bg-slate-100"></div>
                    <div class="h-9 animate-pulse rounded-lg bg-slate-100"></div>
                </nav>
            </div>

            <div class="border-t border-slate-200 bg-slate-50/60 px-4 py-3.5">
                <p id="sidebarUserName" class="truncate text-xs font-bold text-slate-800">Memuat...</p>
                <p class="mt-0.5 flex items-center gap-1.5 text-[11px] text-slate-500">
                    <span id="sidebarIdentityLabel">Identitas</span>:
                    <span id="sidebarIdentityValue" class="truncate font-mono font-semibold text-slate-700">-</span>
                </p>
                <p id="sidebarIdentityProdi" class="mt-0.5 hidden truncate text-[11px] font-medium text-indigo-700"></p>
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Topbar Simpel (Tanpa Logo) -->
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur-xs">
                <div class="flex h-16 items-center justify-between gap-2.5 px-4 sm:gap-4 sm:px-6 lg:px-8">
                    <div class="flex min-w-0 items-center gap-2.5 sm:gap-3">
                        <button
                            type="button"
                            id="btnOpenSidebar"
                            aria-controls="appSidebar"
                            aria-expanded="true"
                            aria-label="Sembunyikan Sidebar"
                            title="Sembunyikan Sidebar"
                            class="inline-flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-700/15"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="16" rx="2" stroke-width="1.8"/>
                                <path stroke-linecap="round" stroke-width="1.8" d="M9 4v16"/>
                            </svg>
                        </button>
                        <h1 id="pageTitle" class="truncate text-sm font-bold text-slate-900 sm:text-lg">
                            @yield('page_title', 'Dashboard')
                        </h1>
                    </div>

                    <!-- Nama User, Badge Status, & Tombol Logout -->
                    <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                        <span
                            id="topbarUserName"
                            class="hidden max-w-[160px] truncate text-xs font-semibold text-slate-800 md:inline-block lg:max-w-[220px] lg:text-sm"
                        >
                            Memuat...
                        </span>

                        <span
                            id="topbarStatusBadge"
                            class="inline-flex max-w-[140px] items-center truncate rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600 ring-1 ring-inset ring-slate-200 sm:max-w-none sm:text-xs"
                        >
                            Memuat...
                        </span>

                        <form id="formLogout" action="{{ url('/api/auth/logout') }}" method="POST" class="inline">
                            @csrf
                            <button
                                type="submit"
                                id="btnLogout"
                                class="cursor-pointer rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 disabled:cursor-not-allowed disabled:opacity-60 sm:px-3"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto w-full max-w-7xl">
                    @yield('content')
                </div>
            </main>

            <footer class="border-t border-slate-200 bg-white px-4 py-3.5 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} SIPENGKO — Fakultas Teknik UNUJA
            </footer>
        </div>
    </div>

    <script>
        const API_BASE = '/api';
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        // Deteksi Program Studi Mahasiswa FT UNUJA berdasarkan struktur kode NIM (digit ke-3 s/d ke-5) atau cache SSO
        window.getProdiFromNim = function (nim, fallbackProdi = null) {
            const cleanNim = String(nim ?? '').trim();
            if (/^\d{8,12}$/.test(cleanNim)) {
                const kodeProdi = cleanNim.slice(2, 5);
                const prodiMap = {
                    '213': 'Teknik Elektro',
                    '214': 'Teknik Informatika',
                    '215': 'Teknologi Informasi',
                };
                if (prodiMap[kodeProdi]) {
                    return prodiMap[kodeProdi];
                }
            }

            if (fallbackProdi) return String(fallbackProdi);
            if (!cleanNim) return null;

            const cached = localStorage.getItem(`sipengko_prodi_${cleanNim}`);
            if (cached) return cached;

            return null;
        };

        window.resolveStorageUrl = function (url, fallbackPath = null) {
            if (url) {
                try {
                    const parsed = new URL(url, window.location.origin);
                    if (parsed.pathname.startsWith('/storage/')) {
                        return parsed.pathname + parsed.search;
                    }
                    return url;
                } catch {
                    return url;
                }
            }
            if (fallbackPath) {
                return `/storage/${String(fallbackPath).replace(/^\/+/, '')}`;
            }
            return null;
        };

        window.formatRupiah = function (value) {
            const num = Number(value ?? 0);
            if (!Number.isFinite(num)) return 'Rp 0';
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0,
            }).format(num);
        };

        window.formatDate = function (iso) {
            if (!iso) return '-';
            try {
                return new Intl.DateTimeFormat('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                }).format(new Date(iso));
            } catch {
                return String(iso);
            }
        };

        window.formatDateTime = function (iso) {
            if (!iso) return '-';
            try {
                return new Intl.DateTimeFormat('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                }).format(new Date(iso));
            } catch {
                return String(iso);
            }
        };

        // Toast ringan untuk pesan error/info (tanpa dependensi tambahan)
        window.showToast = function (message, tone = 'error') {
            let host = document.getElementById('toastHost');
            if (!host) {
                host = document.createElement('div');
                host.id = 'toastHost';
                host.className = 'fixed right-4 bottom-4 z-[60] flex w-full max-w-sm flex-col gap-2';
                document.body.appendChild(host);
            }
            const tones = {
                error: 'border-rose-200 bg-rose-50 text-rose-800',
                success: 'border-emerald-200 bg-emerald-50 text-emerald-800',
                info: 'border-slate-200 bg-white text-slate-800',
            };
            const item = document.createElement('div');
            item.setAttribute('role', 'alert');
            item.className = `rounded-xl border px-4 py-3 text-xs leading-relaxed shadow-lg ${tones[tone] || tones.info}`;
            item.textContent = message;
            host.appendChild(item);
            setTimeout(() => item.remove(), 7000);
        };

        // Buka tab kosong secara sinkron (agar tidak diblokir popup-blocker), lalu isi setelah fetch selesai.
        function openPendingTab() {
            const tab = window.open('', '_blank');
            if (tab) {
                try {
                    tab.opener = null;
                    tab.document.title = 'Memuat dokumen...';
                    tab.document.body.style.cssText = 'font-family:sans-serif;color:#475569;padding:2rem';
                    tab.document.body.textContent = 'Memuat dokumen PDF...';
                } catch { /* abaikan */ }
            }
            return tab;
        }

        async function showBlobInTab(tab, blob) {
            const pdfBlob = blob.type === 'application/pdf' ? blob : new Blob([blob], { type: 'application/pdf' });
            const blobUrl = URL.createObjectURL(pdfBlob);
            if (tab && !tab.closed) {
                tab.location.href = blobUrl;
            } else {
                // Fallback jika tab tidak dapat dibuat (popup-blocker): navigasi di tab saat ini
                window.location.href = blobUrl;
            }
            setTimeout(() => URL.revokeObjectURL(blobUrl), 120000);
        }

        // Preview PDF lewat endpoint API terautentikasi (Bearer token Sanctum)
        window.previewAuthenticatedFile = async function (endpoint) {
            const tab = openPendingTab();
            const token = localStorage.getItem('sipengko_token');

            try {
                const res = await fetch(`${API_BASE}${endpoint}`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/pdf, application/json',
                        ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
                    },
                });

                if (res.status === 401) {
                    tab?.close();
                    localStorage.removeItem('sipengko_token');
                    window.location.href = '/login';
                    return { ok: false, message: 'Sesi berakhir. Silakan login kembali.' };
                }

                if (!res.ok) {
                    tab?.close();
                    const err = await res.json().catch(() => ({}));
                    return { ok: false, message: err?.message || 'Gagal membuka pratinjau berkas PDF.' };
                }

                await showBlobInTab(tab, await res.blob());
                return { ok: true };
            } catch {
                tab?.close();
                return { ok: false, message: 'Gagal terhubung ke server saat membuka berkas PDF.' };
            }
        };

        // Preview PDF dari URL publik /storage/... dengan penanganan 404 yang ramah
        window.openStorageFile = async function (url) {
            const tab = openPendingTab();
            try {
                const res = await fetch(url, { headers: { 'Accept': 'application/pdf' } });
                if (!res.ok) {
                    tab?.close();
                    const message = res.status === 404
                        ? 'Berkas PDF tidak ditemukan di server. File fisik mungkin belum tersalin atau sudah terhapus; minta pengunggah mengirim ulang dokumen.'
                        : `Gagal membuka berkas PDF (kode ${res.status}).`;
                    window.showToast(message, 'error');
                    return { ok: false, message };
                }
                await showBlobInTab(tab, await res.blob());
                return { ok: true };
            } catch {
                tab?.close();
                const message = 'Gagal terhubung ke server saat membuka berkas PDF.';
                window.showToast(message, 'error');
                return { ok: false, message };
            }
        };

        // Semua tautan <a href="/storage/..."> dialihkan lewat helper agar 404 tidak menampilkan halaman error mentah
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a[href^="/storage/"]');
            if (!link) return;
            if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.button === 1) return;
            e.preventDefault();
            window.openStorageFile(link.getAttribute('href'));
        });

        window.downloadAuthenticatedFile = async function (endpoint, fallbackFilename = 'dokumen.pdf') {
            const token = localStorage.getItem('sipengko_token');
            const res = await fetch(`${API_BASE}${endpoint}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/pdf, application/json',
                    ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
                },
            });

            if (res.status === 401) {
                localStorage.removeItem('sipengko_token');
                window.location.href = '/login';
                return { ok: false, message: 'Sesi berakhir. Silakan login kembali.' };
            }

            if (!res.ok) {
                const err = await res.json().catch(() => ({}));
                return { ok: false, message: err?.message || 'Gagal mengunduh berkas.' };
            }

            const disposition = res.headers.get('Content-Disposition') || '';
            const match = disposition.match(/filename\*?=(?:UTF-8''|")?([^";]+)/i);
            const filename = match ? decodeURIComponent(match[1].replace(/"/g, '').trim()) : fallbackFilename;

            const blob = await res.blob();
            const blobUrl = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = blobUrl;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            link.remove();
            setTimeout(() => URL.revokeObjectURL(blobUrl), 1000);

            return { ok: true, filename };
        };

        async function apiRequest(endpoint, options = {}) {
            const token = localStorage.getItem('sipengko_token');
            const headers = {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                ...(options.headers || {}),
            };

            if (token) {
                headers['Authorization'] = `Bearer ${token}`;
            }

            if (!(options.body instanceof FormData) && !headers['Content-Type']) {
                headers['Content-Type'] = 'application/json';
            }

            const res = await fetch(`${API_BASE}${endpoint}`, { ...options, headers });
            const data = await res.json().catch(() => ({}));

            if (res.status === 401 && window.location.pathname !== '/login') {
                localStorage.removeItem('sipengko_token');
                window.location.href = '/login';
                return { ok: false, status: 401, data };
            }

            return { ok: res.ok, status: res.status, data };
        }

        (function initSidebarToggle() {
            const STORAGE_KEY = 'sipengko_sidebar_hidden';
            const desktopMq = window.matchMedia('(min-width: 1024px)');
            const sidebar = document.getElementById('appSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('btnOpenSidebar');
            const closeBtn = document.getElementById('btnCloseSidebar');

            function syncButtonState() {
                if (!toggleBtn) return;
                const isDesktop = desktopMq.matches;
                const isExpanded = isDesktop
                    ? !document.body.classList.contains('sidebar-hidden')
                    : !sidebar.classList.contains('-translate-x-full');
                const label = isExpanded ? 'Sembunyikan Sidebar' : 'Tampilkan Sidebar';
                toggleBtn.setAttribute('aria-expanded', String(isExpanded));
                toggleBtn.setAttribute('aria-label', label);
                toggleBtn.setAttribute('title', label);
            }

            function openMobile() {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
                syncButtonState();
            }

            function closeMobile() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
                syncButtonState();
            }

            function toggleSidebar() {
                if (desktopMq.matches) {
                    const isHidden = document.body.classList.toggle('sidebar-hidden');
                    try {
                        localStorage.setItem(STORAGE_KEY, isHidden ? '1' : '0');
                    } catch { /* abaikan */ }
                    syncButtonState();
                    return;
                }

                if (sidebar.classList.contains('-translate-x-full')) {
                    openMobile();
                } else {
                    closeMobile();
                }
            }

            toggleBtn?.addEventListener('click', toggleSidebar);
            closeBtn?.addEventListener('click', closeMobile);
            backdrop?.addEventListener('click', closeMobile);
            desktopMq.addEventListener?.('change', () => {
                if (desktopMq.matches) {
                    backdrop.classList.add('hidden');
                    sidebar.classList.remove('-translate-x-full');
                } else {
                    sidebar.classList.add('-translate-x-full');
                    backdrop.classList.add('hidden');
                }
                syncButtonState();
            });
            window.closeMobileSidebar = closeMobile;
            syncButtonState();
        })();

        window.setTopbarBadge = function (label, tone = 'slate') {
            const badge = document.getElementById('topbarStatusBadge');
            if (!badge) return;

            const tones = {
                amber: 'bg-amber-50 text-amber-700 ring-amber-600/20',
                emerald: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                rose: 'bg-rose-50 text-rose-700 ring-rose-600/20',
                indigo: 'bg-indigo-50 text-indigo-700 ring-indigo-700/20',
                slate: 'bg-slate-100 text-slate-700 ring-slate-300/80',
            };

            const cls = tones[tone] || tones.slate;
            badge.className = `inline-flex max-w-[140px] items-center truncate rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset sm:max-w-none sm:text-xs ${cls}`;
            badge.textContent = label;
        };

        window.renderSidebarMenu = function (user) {
            const nav = document.getElementById('sidebarNav');
            const heading = document.getElementById('sidebarHeading');
            if (!nav || !user) return;

            let items = [];

            if (user.user_type === 'mahasiswa' && !user.is_pengurus) {
                heading.textContent = 'Menu Mahasiswa';
                items = [
                    { href: '#section-status', label: 'Dashboard', mahasiswaTab: 'dashboard', active: true },
                    { href: '#section-form-sk', label: 'Pengajuan SK Pengurus', mahasiswaTab: 'form-sk' },
                    { href: '#section-riwayat-sk-mhs', label: 'Riwayat Status SK', mahasiswaTab: 'riwayat-sk-mhs' },
                ];
            } else if (user.user_type === 'mahasiswa' && user.is_pengurus) {
                heading.textContent = 'Pengurus Ormawa';
                items = [
                    { href: '#section-status', label: 'Ringkasan Ormawa', mahasiswaTab: 'ringkasan', active: true },
                    { href: '#section-form-proposal', label: 'Ajukan Proposal', mahasiswaTab: 'form-proposal' },
                    { href: '#section-daftar-proposal', label: 'Daftar Proposal', mahasiswaTab: 'daftar-proposal' },
                    { href: '#section-riwayat-sk', label: 'Status SK Pengurus', mahasiswaTab: 'riwayat-sk' },
                ];
            } else {
                const roles = Array.isArray(user.roles) ? user.roles.map((role) => String(role).toLowerCase()) : [];
                const roleLabels = {
                    admin: 'Admin',
                    pembina: 'Pembina',
                    dekan: 'Dekan',
                };
                const activeRoles = roles.filter((role) => roleLabels[role]);
                const menuTitle = activeRoles.map((role) => roleLabels[role]).join(' / ') || 'Staf';

                heading.textContent = `Menu ${menuTitle}`;
                items = [];

                if (roles.includes('admin')) {
                    items.push({ href: '#section-admin-summary', label: 'Dashboard Admin', adminTab: 'dashboard', active: true });
                    items.push({ href: '#section-verifikasi-sk', label: 'Verifikasi SK Pengurus', adminTab: 'verifikasi-sk' });
                    items.push({ href: '#section-admin-ormawa', label: 'Data Ormawa', adminTab: 'ormawa' });
                    items.push({ href: '#section-admin-staff', label: 'Manajemen Staf & Pembina', adminTab: 'staff' });
                    items.push({ href: '#section-admin-proposals', label: 'Monitoring Proposal', adminTab: 'proposals' });

                    if (roles.includes('pembina')) {
                        items.push({ href: '#section-pembina-proposals', label: 'Review Proposal Pembina', adminTab: 'pembina' });
                    }
                    if (roles.includes('dekan')) {
                        items.push({ href: '#section-dekan-proposals', label: 'Review Proposal Dekan', adminTab: 'dekan' });
                    }
                } else {
                    const multiStaffRole = roles.includes('pembina') && roles.includes('dekan');
                    items.push({ href: '#section-status', label: 'Informasi Akun', staffTab: 'account', active: true });

                    if (roles.includes('pembina')) {
                        items.push({
                            href: '#section-pembina-proposals',
                            label: multiStaffRole ? 'Review Proposal Pembina' : 'Review Proposal',
                            staffTab: 'pembina-review',
                        });
                        items.push({
                            href: '#section-pembina-history',
                            label: multiStaffRole ? 'Riwayat Pembina' : 'Riwayat',
                            staffTab: 'pembina-history',
                        });
                    }

                    if (roles.includes('dekan')) {
                        items.push({
                            href: '#section-dekan-proposals',
                            label: multiStaffRole ? 'Review Proposal Dekan' : 'Review Proposal',
                            staffTab: 'dekan-review',
                        });
                        items.push({
                            href: '#section-dekan-history',
                            label: multiStaffRole ? 'Riwayat Dekan' : 'Riwayat',
                            staffTab: 'dekan-history',
                        });
                    }
                }
            }

            nav.innerHTML = items.map((item) => {
                const cls = item.active
                    ? 'bg-indigo-50 text-indigo-700 font-semibold ring-1 ring-inset ring-indigo-600/15'
                    : 'text-slate-600 font-medium hover:bg-slate-100 hover:text-slate-900';
                const tabAttr = item.adminTab
                    ? ` data-admin-tab="${escapeHtml(item.adminTab)}"`
                    : (item.staffTab
                        ? ` data-staff-tab="${escapeHtml(item.staffTab)}"`
                        : (item.mahasiswaTab ? ` data-mahasiswa-tab="${escapeHtml(item.mahasiswaTab)}"` : ''));
                return `<a href="${item.href}" data-nav-link${tabAttr} class="block rounded-xl px-3.5 py-2.5 text-sm transition ${cls}">${escapeHtml(item.label)}</a>`;
            }).join('');

            window.animateViewEnter = function (element) {
                if (!element) return;
                element.classList.remove('sipengko-view-enter');
                void element.offsetWidth;
                element.classList.add('sipengko-view-enter');
            };

            window.setActiveSidebarItem = function (matcher) {
                nav.querySelectorAll('[data-nav-link]').forEach((el) => {
                    const isMatch = typeof matcher === 'function'
                        ? matcher(el)
                        : (el.dataset.adminTab === matcher || el.dataset.staffTab === matcher || el.dataset.mahasiswaTab === matcher);
                    el.className = isMatch
                        ? 'block rounded-xl bg-indigo-50 px-3.5 py-2.5 text-sm font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/15 transition'
                        : 'block rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900';
                });
            };

            nav.querySelectorAll('[data-nav-link]').forEach((link) => {
                link.addEventListener('click', (e) => {
                    if (link.dataset.adminTab && typeof window.activateAdminView === 'function') {
                        e.preventDefault();
                        window.activateAdminView(link.dataset.adminTab);
                        window.closeMobileSidebar?.();
                        return;
                    }
                    if (link.dataset.staffTab && typeof window.activateStaffView === 'function') {
                        e.preventDefault();
                        window.activateStaffView(link.dataset.staffTab);
                        window.closeMobileSidebar?.();
                        return;
                    }
                    if (link.dataset.mahasiswaTab && typeof window.activateMahasiswaView === 'function') {
                        e.preventDefault();
                        window.activateMahasiswaView(link.dataset.mahasiswaTab);
                        window.closeMobileSidebar?.();
                        return;
                    }
                    const targetId = link.getAttribute('href');
                    if (targetId && targetId.startsWith('#')) {
                        const targetEl = document.querySelector(targetId);
                        if (targetEl) {
                            e.preventDefault();
                            targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            window.animateViewEnter(targetEl);
                        }
                    }
                    window.setActiveSidebarItem((el) => el === link);
                    window.closeMobileSidebar?.();
                });
            });
        };

        window.loadAuthenticatedUser = async function () {
            if (!localStorage.getItem('sipengko_token')) {
                window.location.href = '/login';
                return null;
            }

            const res = await apiRequest('/auth/me');
            if (!res.ok || !res.data?.data) return null;

            const user = res.data.data;
            const displayName = user.nama || 'Pengguna';
            document.getElementById('topbarUserName').textContent = displayName;
            const sidebarUserNameEl = document.getElementById('sidebarUserName');
            if (sidebarUserNameEl) {
                sidebarUserNameEl.textContent = displayName;
            }

            const sidebarProdiEl = document.getElementById('sidebarIdentityProdi');

            if (user.user_type === 'mahasiswa') {
                document.getElementById('sidebarIdentityLabel').textContent = 'NIM';
                document.getElementById('sidebarIdentityValue').textContent = user.nim;
                const prodi = window.getProdiFromNim(user.nim, user.prodi);
                if (sidebarProdiEl) {
                    if (prodi) {
                        sidebarProdiEl.textContent = prodi;
                        sidebarProdiEl.classList.remove('hidden');
                    } else {
                        sidebarProdiEl.classList.add('hidden');
                    }
                }
                if (user.is_pengurus) {
                    const tag = user.ormawa?.singkatan ? `Pengurus • ${user.ormawa.singkatan}` : 'Pengurus Aktif';
                    window.setTopbarBadge(tag, 'emerald');
                } else {
                    window.setTopbarBadge('Mahasiswa Biasa', 'amber');
                }
            } else {
                const roles = (user.roles || []).map((r) => r.toUpperCase()).join(', ');
                document.getElementById('sidebarIdentityLabel').textContent = 'ID Staff';
                document.getElementById('sidebarIdentityValue').textContent = user.id_penduduk;
                if (sidebarProdiEl) {
                    sidebarProdiEl.textContent = roles ? `Role: ${roles}` : '';
                    sidebarProdiEl.classList.toggle('hidden', !roles);
                }
                window.setTopbarBadge(`Staf • ${roles || 'Aktif'}`, 'indigo');
            }

            window.renderSidebarMenu(user);
            return user;
        };

        window.sipengkoUserPromise = window.loadAuthenticatedUser();

        document.getElementById('formLogout')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('btnLogout');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Keluar...';
            }
            try {
                await apiRequest('/auth/logout', { method: 'POST' });
            } finally {
                localStorage.removeItem('sipengko_token');
                window.location.href = '/login';
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
