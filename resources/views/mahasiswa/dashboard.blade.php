<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPENGKO - Portal Mahasiswa Fakultas Teknik UNUJA</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js untuk Dropdown Profil & Mobile Menu -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col" x-data="{ mobileMenuOpen: false }">

    <!-- ==========================================
         1. TOP HORIZONTAL NAVBAR
    =========================================== -->
    <header class="bg-white shadow-sm border-b border-slate-200/80 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <!-- Kiri: Logo SIPENGKO (Teks Tebal, Aksen Oranye) -->
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 group">
                    <div class="w-9 h-9 rounded-xl bg-blue-900 flex items-center justify-center shadow-sm group-hover:bg-blue-800 transition-colors">
                        <svg class="w-5 h-5 text-orange-500" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C9.5 6 7 8.5 7 12.5C7 16.09 9.91 19 13.5 19C14.12 19 14.72 18.91 15.29 18.75C13.68 17.87 12.5 16.16 12.5 14.2C12.5 11.8 14.2 9.8 16.5 8.5C16.25 10.6 17.5 12.3 17.5 14.5C17.5 16.11 16.84 17.57 15.77 18.62C17.67 17.67 19 15.7 19 13.4C19 8.5 15 5.5 12 2Z" />
                        </svg>
                    </div>
                    <div class="flex items-baseline space-x-1">
                        <span class="text-xl font-extrabold tracking-tight text-blue-950">SIPENGKO</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                    </div>
                </a>

                <!-- Tengah: Menu Navigasi Horizontal (Beranda, Informasi, Profil, + Riwayat & Pelacakan khusus Pengurus) -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('dashboard') }}"
                       class="text-sm font-semibold text-blue-900 border-b-2 border-orange-500 py-5 transition-colors">
                        Beranda
                    </a>
                    @if(Auth::user()->role === 'pengurus')
                        <a href="{{ route('kegiatan.index') }}"
                           class="text-sm font-medium text-slate-600 hover:text-blue-900 py-5 transition-colors">
                            Riwayat &amp; Pelacakan
                        </a>
                    @endif
                    <a href="#informasi-pengajuan"
                       class="text-sm font-medium text-slate-600 hover:text-blue-900 py-5 transition-colors">
                        Informasi
                    </a>
                    <a href="{{ route('aktivasi.status') }}"
                       class="text-sm font-medium text-slate-600 hover:text-blue-900 py-5 transition-colors">
                        Profil
                    </a>
                </nav>

                <!-- Kanan: Profil User Dinamis -->
                <div class="flex items-center space-x-3">
                    <div class="relative" x-data="{ userDropdown: false }">
                        <button @click="userDropdown = !userDropdown"
                                type="button"
                                class="flex items-center space-x-2.5 py-1.5 px-2.5 rounded-full hover:bg-slate-100 transition-colors focus:outline-none">
                            <!-- Avatar Bulat -->
                            <div class="w-8 h-8 rounded-full bg-blue-900 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                                <svg class="w-4 h-4 text-blue-100" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <!-- Nama User -->
                            <span class="hidden sm:inline-block text-sm font-semibold text-slate-700 max-w-[160px] truncate">
                                {{ Auth::user()->name ?? 'Mahasiswa' }}
                            </span>
                            <!-- Icon Dropdown -->
                            <svg class="w-4 h-4 text-slate-400 transition-transform duration-150"
                                 :class="userDropdown ? 'rotate-180' : ''"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="userDropdown"
                             @click.away="userDropdown = false"
                             style="display: none;"
                             class="absolute right-0 mt-2 w-52 bg-white rounded-xl shadow-lg border border-slate-100 py-1.5 z-50">
                            <div class="px-4 py-2 border-b border-slate-100">
                                <p class="text-xs font-semibold text-slate-800 truncate">{{ Auth::user()->name ?? 'Mahasiswa' }}</p>
                                <p class="text-[11px] text-slate-500 uppercase">{{ Auth::user()->role ?? 'mahasiswa' }}</p>
                            </div>
                            <a href="{{ route('aktivasi.status') }}" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                Status Pengajuan Aktivasi
                            </a>
                            <div class="border-t border-slate-100 my-1"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 transition-colors">
                                    Keluar Akun
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Tombol Hamburger Mobile -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                            type="button"
                            class="md:hidden p-2 rounded-lg text-slate-500 hover:bg-slate-100 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>

            </div>
        </div>

        <!-- Navigasi Mobile -->
        <div x-show="mobileMenuOpen" style="display: none;" class="md:hidden border-t border-slate-100 bg-white px-4 pt-2 pb-4 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold bg-blue-50 text-blue-900">Beranda</a>
            <a href="#informasi-pengajuan" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">Informasi</a>
            <a href="{{ route('aktivasi.status') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">Profil</a>
        </div>
    </header>

    <!-- ==========================================
         2. HERO SECTION (bg-blue-900, text-white)
    =========================================== -->
    <section class="relative bg-blue-900 text-white overflow-hidden">
        <!-- Ilustrasi / Gambar Samar Gedung Kampus di Sisi Kanan -->
        <div class="absolute inset-y-0 right-0 w-full lg:w-3/5 pointer-events-none">
            <img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1400&q=80"
                 alt="Gedung Kampus Fakultas Teknik"
                 class="w-full h-full object-cover object-center opacity-15 mix-blend-luminosity">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-900 via-blue-900/90 to-blue-900/40"></div>
        </div>

        <!-- Konten Utama Hero -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16 lg:py-20">
            <div class="max-w-2xl">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                    Selamat Datang di <span class="text-orange-500">SIPENGKO</span>
                </h1>
                <p class="mt-4 text-sm sm:text-base lg:text-lg text-blue-100 leading-relaxed font-normal">
                    Sistem Informasi Pengelolaan Organisasi Mahasiswa Fakultas Teknik Universitas Nurul Jadid
                </p>
            </div>
        </div>
    </section>

    <!-- ==========================================
         MAIN CONTENT WRAPPER
    =========================================== -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-10">

        <!-- ==========================================
             3. LOGIKA KONDISI: BANNER AKTIVASI vs DASHBOARD PENGURUS
        =========================================== -->
        @if(Auth::user()->role !== 'pengurus' || empty(Auth::user()->ormawa_id))
            <!-- TAMPILAN MAHASISWA BIASA (BELUM AKTIVASI PENGURUS) -->
            <section id="aktivasi-pengurus">
                <div class="bg-blue-50/70 rounded-2xl shadow-sm border border-blue-200/80 p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <!-- Sisi Kiri: Icon Peringatan/Informasi + Judul & Deskripsi -->
                    <div class="flex items-start space-x-4 max-w-3xl">
                        <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-800 border border-blue-200 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">
                                Akses Khusus Kepengurusan ORMAWA
                            </h2>
                            <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                                Fitur pengajuan kegiatan ORMAWA hanya dapat diakses oleh mahasiswa yang menjabat sebagai pengurus aktif. Untuk membuka akses ini, Anda wajib mengajukan aktivasi akun dengan melampirkan Surat Keputusan (SK) Kepengurusan.
                            </p>
                        </div>
                    </div>

                    <!-- Sisi Kanan: Tombol CTA Ajukan Aktivasi Akun -->
                    <div class="shrink-0 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <a href="{{ route('aktivasi.create') }}"
                           class="inline-flex items-center justify-center px-6 py-3 rounded-xl text-sm font-semibold bg-orange-500 hover:bg-orange-600 text-white shadow-sm hover:shadow transition-all duration-200">
                            <svg class="w-4 h-4 mr-2 -ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Ajukan Aktivasi Akun
                        </a>
                    </div>
                </div>
            </section>
        @else
            <!-- TAMPILAN DASHBOARD PENGURUS ORMAWA (SUDAH AKTIVASI) -->
            <section id="dashboard-pengurus" class="space-y-6">
                <!-- Banner Ucapan Selamat Datang Pengurus -->
                <div class="bg-white rounded-2xl shadow-sm border border-emerald-200 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-start sm:items-center space-x-4">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 mb-1">
                                Akun Pengurus Aktif
                            </span>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                                Selamat Datang Pengurus {{ Auth::user()->ormawa->nama_ormawa ?? 'ORMAWA' }}!
                            </h2>
                            <p class="text-sm text-slate-600 mt-0.5">
                                Anda kini memiliki akses penuh untuk mengajukan usulan kegiatan dan memantau verifikasi dokumen organisasi.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 2 Card Menu Utama Pengurus -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Card 1: Buat Usulan Kegiatan -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8 flex flex-col justify-between hover:shadow-md hover:border-emerald-300 transition-all">
                        <div class="flex items-start space-x-4">
                            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center shrink-0">
                                <!-- Icon Plus -->
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">
                                    Buat Usulan Kegiatan
                                </h3>
                                <p class="text-sm text-slate-600 mt-1 leading-relaxed">
                                    Ajukan program kerja atau kegiatan baru dengan mengunggah dokumen Proposal dan Rencana Anggaran Biaya (RAB) dalam format PDF.
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 pt-5 border-t border-slate-100 flex justify-end">
                            <a href="{{ route('kegiatan.create') }}"
                               class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm transition-colors">
                                <svg class="w-4 h-4 mr-2 -ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Buat Usulan Kegiatan
                            </a>
                        </div>
                    </div>

                    <!-- Card 2: Lacak Dokumen -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8 flex flex-col justify-between hover:shadow-md hover:border-blue-300 transition-all">
                        <div class="flex items-start space-x-4">
                            <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-800 border border-blue-200 flex items-center justify-center shrink-0">
                                <!-- Icon Dokumen / Search -->
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4.879-4.879m0 0a3 3 0 104.243-4.242 3 3 0 00-4.243 4.242z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">
                                    Lacak Dokumen
                                </h3>
                                <p class="text-sm text-slate-600 mt-1 leading-relaxed">
                                    Pantau progres peninjauan berkas proposal kegiatan Anda secara berjenjang mulai dari Pembina, DPM-F, Dekan, hingga BAUAK.
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 pt-5 border-t border-slate-100 flex justify-end">
                            <a href="{{ route('kegiatan.index') }}"
                               class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-sm font-semibold bg-blue-900 hover:bg-blue-800 text-white shadow-sm transition-colors">
                                <svg class="w-4 h-4 mr-2 -ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Lacak Dokumen
                            </a>
                        </div>
                    </div>

                </div>
            </section>
        @endif

        <!-- ==========================================
             4. SECTION "INFORMASI & ALUR PENGAJUAN"
        =========================================== -->
        <section id="informasi-pengajuan" class="space-y-5">
            <!-- Header Section -->
            <div class="flex items-center space-x-2.5">
                <div class="p-2 rounded-lg bg-blue-900/10 text-blue-900">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                </div>
                <h2 class="text-lg sm:text-xl font-bold text-slate-800">
                    Seputar Fitur Pengajuan Kegiatan
                </h2>
            </div>

            <!-- 3 Cards Informatif Bergaya Minimalis -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Card 1: Pengajuan Digital -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200/80 p-6 flex flex-col justify-between hover:border-blue-200 transition-colors">
                    <div>
                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-900 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">
                            Pengajuan Digital
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            SIPENGKO memfasilitasi pengurus ORMAWA untuk mengunggah Proposal dan RAB kegiatan secara mudah tanpa kertas (paperless).
                        </p>
                    </div>
                </div>

                <!-- Card 2: Verifikasi Berjenjang -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200/80 p-6 flex flex-col justify-between hover:border-blue-200 transition-colors">
                    <div>
                        <div class="w-11 h-11 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">
                            Verifikasi Berjenjang
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Dokumen akan ditinjau secara terstruktur dengan alur: <span class="font-semibold text-blue-900">Pembina ➔ DPM-F ➔ Dekan ➔ Laporan BAUAK</span>.
                        </p>
                    </div>
                </div>

                <!-- Card 3: Syarat Utama -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200/80 p-6 flex flex-col justify-between hover:border-blue-200 transition-colors">
                    <div>
                        <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-2">
                            Syarat Utama
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Menu pembuatan pengajuan kegiatan baru akan muncul di portal Anda <span class="font-semibold text-slate-800">SETELAH</span> aktivasi akun disetujui oleh Admin Fakultas (BAK-F).
                        </p>
                    </div>
                </div>

            </div>
        </section>

    </main>

    <!-- ==========================================
         FOOTER
    =========================================== -->
    <footer class="bg-white border-t border-slate-200/80 py-5 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} SIPENGKO - Fakultas Teknik Universitas Nurul Jadid. All rights reserved.
        </div>
    </footer>

</body>
</html>
