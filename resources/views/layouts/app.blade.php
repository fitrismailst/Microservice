<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPENGKO - Fakultas Teknik UNUJA')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js untuk Interaksi Toggle Sidebar & Dropdown -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar (Navy Blue) -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-50 flex flex-col w-64 bg-blue-900 text-white transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto">

            <!-- Sidebar Header / Logo -->
            <div class="flex items-center justify-between h-16 px-6 bg-blue-950 border-b border-blue-800">
                <a href="{{ Auth::check() && Auth::user()->role === 'admin' ? route('admin.verifikasi.index') : route('dashboard') }}" class="flex items-center space-x-3">
                    <div class="bg-white text-blue-950 font-bold p-2 rounded-lg text-sm tracking-wider">
                        FT
                    </div>
                    <div>
                        <span class="text-lg font-bold tracking-wide">SIPENGKO</span>
                        <p class="text-xs text-blue-300">Teknik UNUJA</p>
                    </div>
                </a>
                <!-- Tombol Close Sidebar untuk Mobile -->
                <button @click="sidebarOpen = false" class="lg:hidden text-blue-200 hover:text-white focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Sidebar Navigation Menu (Dinamis Berdasarkan Role) -->
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                @if(Auth::check())

                    {{-- MENU KHUSUS ADMIN --}}
                    @if(Auth::user()->role === 'admin')
                        <div class="px-4 pb-2 text-[11px] font-semibold uppercase tracking-wider text-blue-300/80">
                            Menu Administrator
                        </div>

                        <!-- Verifikasi Pengajuan -->
                        <a href="{{ route('admin.verifikasi.index') }}"
                           class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('admin.verifikasi.*') ? 'bg-blue-800 text-white shadow-sm' : 'text-blue-100 hover:bg-blue-800/60 transition-colors' }}">
                            <svg class="w-5 h-5 mr-3 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Verifikasi Pengajuan
                        </a>

                        <!-- Data ORMAWA -->
                        <a href="#"
                           class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('ormawa.*') ? 'bg-blue-800 text-white shadow-sm' : 'text-blue-100 hover:bg-blue-800/60 transition-colors' }}">
                            <svg class="w-5 h-5 mr-3 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Data ORMAWA
                        </a>
                    @endif

                    {{-- MENU KHUSUS MAHASISWA & PENGURUS ORMAWA --}}
                    @if(in_array(Auth::user()->role, ['mahasiswa', 'pengurus']))
                        <div class="px-4 pb-2 text-[11px] font-semibold uppercase tracking-wider text-blue-300/80">
                            {{ Auth::user()->role === 'pengurus' ? 'Portal Pengurus ORMAWA' : 'Portal Mahasiswa' }}
                        </div>

                        <!-- Pusat Informasi / Dashboard -->
                        <a href="{{ route('dashboard') }}"
                           class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-800 text-white shadow-sm' : 'text-blue-100 hover:bg-blue-800/60 transition-colors' }}">
                            <svg class="w-5 h-5 mr-3 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Dashboard
                        </a>

                        @if(Auth::user()->role === 'pengurus')
                            <!-- Pengajuan Kegiatan (Khusus Pengurus) -->
                            <a href="{{ route('kegiatan.create') }}"
                               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('kegiatan.create') ? 'bg-blue-800 text-white shadow-sm' : 'text-blue-100 hover:bg-blue-800/60 transition-colors' }}">
                                <svg class="w-5 h-5 mr-3 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Buat Usulan Kegiatan
                            </a>

                            <!-- Riwayat & Pelacakan (Khusus Pengurus) -->
                            <a href="{{ route('kegiatan.index') }}"
                               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg {{ request()->routeIs('kegiatan.index') || request()->routeIs('kegiatan.show') ? 'bg-blue-800 text-white shadow-sm' : 'text-blue-100 hover:bg-blue-800/60 transition-colors' }}">
                                <svg class="w-5 h-5 mr-3 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                                Riwayat &amp; Pelacakan
                            </a>
                        @endif
                    @endif

                @endif
            </nav>

            <!-- Sidebar Footer / Info Instansi -->
            <div class="p-4 bg-blue-950 border-t border-blue-800">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-full bg-blue-800 flex items-center justify-center text-white font-semibold text-sm">
                        FT
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-medium truncate">Fakultas Teknik</p>
                        <p class="text-xs text-blue-300 truncate">Universitas Nurul Jadid</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Wrapper -->
        <div class="flex flex-col flex-1 h-full overflow-hidden">

            <!-- Navbar (Navy Blue) -->
            <header class="flex items-center justify-between h-16 px-6 bg-blue-900 text-white shadow-md z-10">
                <!-- Hamburger Button (Mobile) -->
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="text-blue-200 hover:text-white focus:outline-none lg:hidden mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <h1 class="text-base font-semibold tracking-wide">
                        @yield('header-title', 'Sistem Informasi Pengajuan & Kegiatan Ormawa')
                    </h1>
                </div>

                <!-- Navbar Right (User Profile / Dropdown Dinamis) -->
                @if(Auth::check())
                    <div class="flex items-center space-x-4" x-data="{ profileDropdown: false }">
                        <div class="relative">
                            <button @click="profileDropdown = !profileDropdown" class="flex items-center space-x-2.5 focus:outline-none">
                                <div class="text-right hidden sm:block">
                                    <span class="block text-sm font-semibold text-white leading-tight">
                                        {{ Auth::user()->name }}
                                    </span>
                                    <span class="block text-[11px] font-medium text-blue-200 uppercase tracking-wider">
                                        {{ Auth::user()->role }}
                                    </span>
                                </div>
                                <div class="w-9 h-9 rounded-full bg-blue-800 border border-blue-600 flex items-center justify-center text-white font-bold text-xs uppercase shadow-sm">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="profileDropdown"
                                 @click.away="profileDropdown = false"
                                 style="display: none;"
                                 class="absolute right-0 mt-2 w-48 bg-white text-slate-800 rounded-lg shadow-lg py-1 border border-slate-100 z-50">
                                <div class="px-4 py-2 border-b border-slate-100 sm:hidden">
                                    <p class="text-sm font-semibold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-slate-500 uppercase">{{ Auth::user()->role }}</p>
                                </div>
                                <a href="#" class="block px-4 py-2 text-sm hover:bg-slate-100">Profil Saya</a>
                                <a href="#" class="block px-4 py-2 text-sm hover:bg-slate-100">Pengaturan</a>
                                <div class="border-t border-slate-100 my-1"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-slate-100 font-medium">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 p-6">
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </main>

        </div>
    </div>

    @stack('scripts')
</body>
</html>
