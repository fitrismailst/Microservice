@extends('layouts.app')

@section('title', 'Login - SIPENGKO')

@section('content')
    <div class="flex min-h-screen flex-col items-center justify-center p-4 sm:p-6 lg:p-8">
        <main class="w-full max-w-md">
            <div class="overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-900/5">
                <!-- Header -->
                <div class="bg-blue-900 px-8 py-7 text-center text-white">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-white text-lg font-bold tracking-wide text-blue-900 shadow-sm">
                        FT
                    </div>
                    <h1 class="text-2xl font-bold tracking-tight">Login SIPENGKO</h1>
                    <p class="mt-1 text-sm text-blue-200">Sistem Informasi Pengelolaan Kegiatan Ormawa</p>
                    <p class="mt-0.5 text-xs font-medium text-blue-300">Fakultas Teknik UNUJA</p>
                </div>

                <!-- Body / Form -->
                <div class="p-8">
                    <!-- Alert Error -->
                    <div
                        id="loginError"
                        role="alert"
                        class="mb-5 hidden rounded-lg border border-red-300 bg-red-50 p-3.5 text-sm text-red-700"
                    >
                        <div class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span id="loginErrorText">Login gagal, periksa NIM/ID Anda.</span>
                        </div>
                    </div>

                    <form id="formLogin" class="space-y-5">
                        <!-- Masuk Sebagai -->
                        <div>
                            <label for="role_type" class="block text-sm font-medium text-slate-700">
                                Masuk Sebagai
                            </label>
                            <div class="mt-1.5">
                                <select
                                    id="role_type"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition duration-150 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20"
                                >
                                    <option value="mahasiswa">Mahasiswa</option>
                                    <option value="staff">Staf (Admin / Pembina / Dekan)</option>
                                </select>
                            </div>
                        </div>

                        <!-- NIM / ID Penduduk -->
                        <div>
                            <label for="identifier" id="identifierLabel" class="block text-sm font-medium text-slate-700">
                                NIM / ID Penduduk
                            </label>
                            <div class="mt-1.5">
                                <input
                                    type="text"
                                    id="identifier"
                                    autocomplete="username"
                                    placeholder="Contoh: 2321300001 atau ADM-FT-01"
                                    required
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition duration-150 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20"
                                >
                            </div>
                            <p id="identifierHint" class="mt-1.5 text-xs text-slate-500">
                                Masukkan NIM mahasiswa atau ID Penduduk staf terdaftar.
                            </p>
                        </div>

                        <!-- Tombol Masuk -->
                        <div class="pt-1">
                            <button
                                type="submit"
                                id="btnSubmit"
                                class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition duration-150 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                <span id="btnSubmitText">Masuk</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <p class="mt-6 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} SIPENGKO - Fakultas Teknik Universitas Nurul Jadid
            </p>
        </main>
    </div>
@endsection

@push('scripts')
<script>
    const roleSelect = document.getElementById('role_type');
    const identifierInput = document.getElementById('identifier');
    const identifierLabel = document.getElementById('identifierLabel');
    const identifierHint = document.getElementById('identifierHint');
    const errorBox = document.getElementById('loginError');
    const errorText = document.getElementById('loginErrorText');
    const submitBtn = document.getElementById('btnSubmit');
    const submitBtnText = document.getElementById('btnSubmitText');

    function updateIdentifierField() {
        if (roleSelect.value === 'mahasiswa') {
            identifierLabel.textContent = 'NIM (Nomor Induk Mahasiswa)';
            identifierInput.placeholder = 'Contoh: 2321300001';
            identifierHint.textContent = 'Gunakan NIM mahasiswa yang terdaftar di sistem.';
        } else {
            identifierLabel.textContent = 'ID Penduduk Staf';
            identifierInput.placeholder = 'Contoh: ADM-FT-01';
            identifierHint.textContent = 'Gunakan ID Penduduk untuk Admin, Pembina, atau Dekan.';
        }
    }

    roleSelect.addEventListener('change', updateIdentifierField);
    updateIdentifierField();

    document.getElementById('formLogin').addEventListener('submit', async (e) => {
        e.preventDefault();
        errorBox.classList.add('hidden');

        const identifier = identifierInput.value.trim();
        const roleType   = roleSelect.value;

        const endpoint = roleType === 'mahasiswa' ? '/auth/login/mahasiswa' : '/auth/login/staff';
        const payload  = roleType === 'mahasiswa' ? { nim: identifier } : { id_penduduk: identifier };

        submitBtn.disabled = true;
        submitBtnText.textContent = 'Memproses...';

        try {
            const { ok, data } = await apiRequest(endpoint, {
                method: 'POST',
                body: JSON.stringify(payload),
            });

            if (!ok) {
                errorText.textContent = data?.message || 'Login gagal, periksa NIM/ID Anda.';
                errorBox.classList.remove('hidden');
                return;
            }

            localStorage.setItem('sipengko_token', data.data.token);
            window.location.href = '/dashboard';
        } catch (err) {
            errorText.textContent = 'Terjadi kesalahan koneksi ke server. Silakan coba lagi.';
            errorBox.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            submitBtnText.textContent = 'Masuk';
        }
    });
</script>
@endpush
