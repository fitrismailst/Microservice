<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Daftar Akun Mahasiswa | {{ config('app.name', 'SIPENGKO') }}</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex flex-col justify-center items-center p-4 sm:p-6 lg:p-8">

    <main class="w-full max-w-md">
        <!-- Centered Card Container -->
        <div class="overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-900/5 transition-all">

            <!-- Card Header -->
            <div class="bg-blue-900 px-8 py-7 text-white text-center">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-white text-blue-900 font-bold text-lg shadow-sm">
                    FT
                </div>
                <h1 class="text-2xl font-bold tracking-tight">Registrasi Mahasiswa</h1>
                <p class="mt-1 text-sm text-blue-200">Simulasi Akun SSO Mahasiswa SIPENGKO</p>
                <p class="text-xs text-blue-300 font-medium">Fakultas Teknik UNUJA</p>
            </div>

            <!-- Card Body / Form Area -->
            <div class="p-8">
                <!-- Blok Alert Error Validasi -->
                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-700" role="alert">
                        <div class="flex items-center gap-2 font-semibold text-red-800">
                            <svg class="h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span>Gagal Mendaftar:</span>
                        </div>
                        <ul class="mt-2 list-inside list-disc space-y-1 text-xs text-red-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form Registrasi -->
                <form action="{{ url('/register') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Input Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700">
                            Nama Lengkap
                        </label>
                        <div class="mt-1 relative">
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Masukkan nama lengkap Anda"
                                class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition duration-150 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 @error('name') border-red-400 bg-red-50/40 text-red-900 @else border-slate-300 bg-white @enderror"
                            >
                        </div>
                        @error('name')
                            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Input NIM -->
                    <div>
                        <label for="nim" class="block text-sm font-medium text-slate-700">
                            NIM (Nomor Induk Mahasiswa)
                        </label>
                        <div class="mt-1 relative">
                            <input
                                id="nim"
                                name="nim"
                                type="text"
                                value="{{ old('nim') }}"
                                required
                                placeholder="Contoh: 23201001"
                                class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition duration-150 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 @error('nim') border-red-400 bg-red-50/40 text-red-900 @else border-slate-300 bg-white @enderror"
                            >
                        </div>
                        @error('nim')
                            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Input Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">
                            Email Kampus / Aktif
                        </label>
                        <div class="mt-1 relative">
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                placeholder="nama@kampus.ac.id"
                                class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition duration-150 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 @error('email') border-red-400 bg-red-50/40 text-red-900 @else border-slate-300 bg-white @enderror"
                            >
                        </div>
                        @error('email')
                            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Input Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">
                            Password
                        </label>
                        <div class="mt-1 relative">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="new-password"
                                placeholder="Minimal 6 karakter"
                                class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition duration-150 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 @error('password') border-red-400 bg-red-50/40 text-red-900 @else border-slate-300 bg-white @enderror"
                            >
                        </div>
                        @error('password')
                            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Input Konfirmasi Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">
                            Konfirmasi Password
                        </label>
                        <div class="mt-1 relative">
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                required
                                autocomplete="new-password"
                                placeholder="Ulangi password Anda"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 outline-none transition duration-150 focus:ring-2 focus:ring-blue-600 focus:border-blue-600"
                            >
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition duration-150 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2 cursor-pointer"
                        >
                            Daftar Akun Mahasiswa
                        </button>
                    </div>
                </form>

                <!-- Link ke Halaman Login -->
                <div class="mt-6 border-t border-slate-100 pt-5 text-center text-xs text-slate-600">
                    <p>
                        Sudah punya akun?
                        <a href="{{ url('/login') }}" class="font-semibold text-blue-900 hover:underline">
                            Login di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <p class="mt-6 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} SIPENGKO - Fakultas Teknik Universitas Nurul Jadid
        </p>
    </main>

</body>
</html>
