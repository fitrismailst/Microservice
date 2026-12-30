<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — SIPENGKO</title>
    <style>html.checking-auth main { visibility: hidden; }</style>
    <script>
        if (localStorage.getItem('sipengko_token')) {
            document.documentElement.classList.add('checking-auth');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased selection:bg-indigo-100 selection:text-indigo-900">

    <main class="flex min-h-screen flex-col items-center justify-center px-4 py-10 sm:px-6">
        <div class="w-full max-w-md">
            <!-- Judul Teks SIPENGKO (Tanpa Logo) -->
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold tracking-tight text-indigo-700 sm:text-3xl">SIPENGKO</h1>
                <p class="mt-1 text-sm font-medium text-slate-600">Sistem Pengajuan Kegiatan Ormawa</p>
                <p class="text-xs text-slate-400">Fakultas Teknik Universitas Nurul Jadid</p>
            </div>

            <!-- Kartu Login Putih di Tengah Layar -->
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="border-b border-slate-100 px-5 pt-6 pb-5 sm:px-8">
                    <h2 class="text-base font-bold text-slate-900">Masuk ke Portal</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Pilih jenis akun Anda untuk melanjutkan.</p>

                    <!-- 2 Tab: Mahasiswa & Staf -->
                    <div class="mt-4 grid grid-cols-2 gap-1 rounded-xl bg-slate-100 p-1" role="tablist" aria-label="Pilih Peran">
                        <button
                            type="button"
                            id="tabMahasiswa"
                            role="tab"
                            aria-selected="true"
                            aria-controls="panelMahasiswa"
                            class="cursor-pointer rounded-lg bg-white px-3 py-2 text-xs font-semibold text-indigo-700 shadow-2xs ring-1 ring-slate-200/80 transition sm:text-sm"
                        >
                            Mahasiswa
                        </button>
                        <button
                            type="button"
                            id="tabStaff"
                            role="tab"
                            aria-selected="false"
                            aria-controls="panelStaff"
                            class="cursor-pointer rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 transition hover:text-slate-900 sm:text-sm"
                        >
                            Staf
                        </button>
                    </div>
                </div>

                <div class="px-5 py-6 sm:px-8">
                    <!-- Pesan Error -->
                    <div
                        id="loginErrorBox"
                        role="alert"
                        class="mb-5 hidden rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs leading-relaxed text-rose-700"
                    >
                        <p class="font-semibold text-rose-800">Login Gagal</p>
                        <p id="loginErrorMessage" class="mt-0.5"></p>
                    </div>

                    <!-- Tab 1: Mahasiswa (POST /api/auth/login/mahasiswa | field: nim) -->
                    <div id="panelMahasiswa" role="tabpanel" aria-labelledby="tabMahasiswa">
                        <form id="formLoginMahasiswa" action="{{ url('/api/auth/login/mahasiswa') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <label for="nim" class="block text-sm font-medium text-slate-700">NIM Mahasiswa</label>
                                    <span class="text-[11px] font-semibold text-indigo-700">SSO UNUJA</span>
                                </div>
                                <input
                                    type="text"
                                    id="nim"
                                    name="nim"
                                    inputmode="numeric"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="Contoh: 2321500132"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-indigo-700 focus:ring-2 focus:ring-indigo-700/15"
                                >
                                <p class="mt-1.5 text-xs leading-relaxed text-slate-500">
                                    Masukkan NIM aktif yang terdaftar di SSO Fakultas Teknik.
                                </p>
                            </div>

                            <button
                                type="submit"
                                id="btnSubmitMahasiswa"
                                class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white shadow-2xs transition hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-700 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                <span id="labelSubmitMahasiswa">Masuk sebagai Mahasiswa</span>
                            </button>
                        </form>
                    </div>

                    <!-- Tab 2: Staf (POST /api/auth/login/staff | field: id_penduduk) -->
                    <div id="panelStaff" role="tabpanel" aria-labelledby="tabStaff" class="hidden">
                        <form id="formLoginStaff" action="{{ url('/api/auth/login/staff') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <label for="id_penduduk" class="block text-sm font-medium text-slate-700">ID Staff</label>
                                    <span class="text-[11px] font-medium text-slate-500">Pembina / Dekan / Admin</span>
                                </div>
                                <input
                                    type="text"
                                    id="id_penduduk"
                                    name="id_penduduk"
                                    required
                                    autocomplete="username"
                                    placeholder="Contoh: aaaa043 atau ADM-FT-01"
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition focus:border-indigo-700 focus:ring-2 focus:ring-indigo-700/15"
                                >
                                <p class="mt-1.5 text-xs leading-relaxed text-slate-500">
                                    Masukkan ID Staff aktif Fakultas Teknik.
                                </p>
                            </div>

                            <button
                                type="submit"
                                id="btnSubmitStaff"
                                class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white shadow-2xs transition hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-700 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                <span id="labelSubmitStaff">Masuk sebagai Staf</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <p class="mt-6 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} SIPENGKO — Fakultas Teknik UNUJA
            </p>
        </div>
    </main>

    <script>
        (function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            const existingToken = localStorage.getItem('sipengko_token');
            if (existingToken) {
                fetch('/api/auth/me', {
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${existingToken}`,
                    },
                }).then((res) => {
                    if (res.ok) {
                        window.location.replace('/dashboard');
                    } else {
                        localStorage.removeItem('sipengko_token');
                        document.documentElement.classList.remove('checking-auth');
                    }
                }).catch(() => {
                    document.documentElement.classList.remove('checking-auth');
                });
            }

            const tabMahasiswa = document.getElementById('tabMahasiswa');
            const tabStaff = document.getElementById('tabStaff');
            const panelMahasiswa = document.getElementById('panelMahasiswa');
            const panelStaff = document.getElementById('panelStaff');
            const errorBox = document.getElementById('loginErrorBox');
            const errorMessage = document.getElementById('loginErrorMessage');

            const activeClass = 'cursor-pointer rounded-lg bg-white px-3 py-2 text-xs font-semibold text-indigo-700 shadow-2xs ring-1 ring-slate-200/80 transition sm:text-sm';
            const inactiveClass = 'cursor-pointer rounded-lg px-3 py-2 text-xs font-semibold text-slate-600 transition hover:text-slate-900 sm:text-sm';

            function clearError() {
                errorBox.classList.add('hidden');
                errorMessage.textContent = '';
            }

            function showError(msg) {
                errorMessage.textContent = msg;
                errorBox.classList.remove('hidden');
            }

            function activateTab(mode) {
                clearError();
                const tabs = [
                    { key: 'mahasiswa', tab: tabMahasiswa, panel: panelMahasiswa, focusId: 'nim' },
                    { key: 'staff', tab: tabStaff, panel: panelStaff, focusId: 'id_penduduk' },
                ];
                tabs.forEach(({ key, tab, panel, focusId }) => {
                    const isSelected = key === mode;
                    tab.className = isSelected ? activeClass : inactiveClass;
                    tab.setAttribute('aria-selected', String(isSelected));
                    panel.classList.toggle('hidden', !isSelected);
                    if (isSelected) {
                        document.getElementById(focusId)?.focus();
                    }
                });
            }

            tabMahasiswa.addEventListener('click', () => activateTab('mahasiswa'));
            tabStaff.addEventListener('click', () => activateTab('staff'));

            async function submitLogin({ endpoint, payload, button, labelEl, idleText, onUnauthorized }) {
                clearError();
                button.disabled = true;
                labelEl.textContent = 'Memproses...';

                try {
                    const res = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify(payload),
                    });

                    const data = await res.json().catch(() => ({}));

                    if (!res.ok) {
                        const validationMsg = data?.errors ? Object.values(data.errors).flat()[0] : null;
                        const msg = validationMsg || data?.message || 'Periksa kembali kredensial akun Anda.';
                        if (typeof onUnauthorized === 'function') {
                            onUnauthorized(res.status, msg);
                        } else {
                            showError(msg);
                        }
                        return;
                    }

                    const token = data?.data?.token;
                    if (!token) {
                        showError('Token sesi tidak ditemukan pada respons server.');
                        return;
                    }

                    localStorage.setItem('sipengko_token', token);
                    if (data?.data?.user?.nim && data?.data?.user?.prodi) {
                        localStorage.setItem(`sipengko_prodi_${data.data.user.nim}`, data.data.user.prodi);
                    }
                    window.location.href = '/dashboard';
                } catch {
                    showError('Gagal terhubung ke server. Silakan coba beberapa saat lagi.');
                } finally {
                    button.disabled = false;
                    labelEl.textContent = idleText;
                }
            }

            document.getElementById('formLoginMahasiswa').addEventListener('submit', (e) => {
                e.preventDefault();
                const nimVal = document.getElementById('nim').value.trim();
                submitLogin({
                    endpoint: '/api/auth/login/mahasiswa',
                    payload: { nim: nimVal },
                    button: document.getElementById('btnSubmitMahasiswa'),
                    labelEl: document.getElementById('labelSubmitMahasiswa'),
                    idleText: 'Masuk sebagai Mahasiswa',
                    onUnauthorized: (status, msg) => {
                        if (status === 403 && msg.toLowerCase().includes('staf')) {
                            activateTab('staff');
                            document.getElementById('id_penduduk').value = nimVal;
                        }
                        showError(msg);
                    },
                });
            });

            document.getElementById('formLoginStaff').addEventListener('submit', (e) => {
                e.preventDefault();
                submitLogin({
                    endpoint: '/api/auth/login/staff',
                    payload: { id_penduduk: document.getElementById('id_penduduk').value.trim() },
                    button: document.getElementById('btnSubmitStaff'),
                    labelEl: document.getElementById('labelSubmitStaff'),
                    idleText: 'Masuk sebagai Staf',
                });
            });
        })();
    </script>
</body>
</html>
