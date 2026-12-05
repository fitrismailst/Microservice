<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPENGKO - Fakultas Teknik UNUJA</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <div class="bg-blue-900 text-white font-bold p-1.5 rounded-lg text-xs tracking-wider">
                        FT
                    </div>
                    <span class="text-xl font-bold text-blue-950 tracking-tight">SIPENGKO</span>
                </div>

                <!-- Menu Navigasi (Desktop) -->
                <div class="hidden md:flex space-x-8">
                    <a href="#beranda" class="text-blue-900 font-semibold border-b-2 border-blue-900 pb-1">Beranda</a>
                    <a href="#ormawa" class="text-slate-500 hover:text-blue-900 transition-colors">ORMAWA</a>
                    <a href="#informasi" class="text-slate-500 hover:text-blue-900 transition-colors">Informasi</a>
                </div>

                <!-- Tombol Login Portal -->
                <div>
                    <!-- Link ini nantinya diarahkan ke route SSO Login, misal: route('sso.login') -->
                    <a href="/login-portal" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white bg-orange-500 rounded-lg hover:bg-orange-600 transition-colors shadow-md hover:shadow-lg">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        Login Portal Mahasiswa
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="relative bg-blue-900 text-white overflow-hidden">
        <!-- Dekorasi Background -->
        <div class="absolute inset-0 opacity-10">
            <svg class="absolute right-0 bottom-0 translate-x-1/3 translate-y-1/3" width="404" height="404" fill="none" viewBox="0 0 404 404"><defs><pattern id="85737c0e-0916-41d7-917f-596dc7edfa27" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse"><rect x="0" y="0" width="4" height="4" fill="currentColor"></rect></pattern></defs><rect width="404" height="404" fill="url(#85737c0e-0916-41d7-917f-596dc7edfa27)"></rect></svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative pt-20 pb-24 lg:pt-32 lg:pb-40 flex flex-col lg:flex-row items-center">
            <!-- Teks Hero -->
            <div class="lg:w-1/2 lg:pr-12 text-center lg:text-left z-10">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight mb-6">
                    Selamat Datang di <span class="text-orange-400">SIPENGKO</span>
                </h1>
                <p class="text-lg md:text-xl text-blue-100 mb-8 max-w-2xl mx-auto lg:mx-0">
                    Sistem Informasi Pengelolaan Organisasi Mahasiswa. Terintegrasi langsung dengan data akademik Fakultas Teknik Universitas Nurul Jadid.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="/login-portal" class="px-8 py-3.5 text-base font-bold text-blue-900 bg-white rounded-lg hover:bg-slate-100 transition-colors shadow-lg">
                        Mulai Jelajahi Data
                    </a>
                </div>
            </div>

            <!-- Ilustrasi / Gambar (Placeholder meniru bangunan di desain) -->
            <div class="lg:w-1/2 mt-12 lg:mt-0 z-10 hidden md:block">
                <div class="bg-blue-800/50 backdrop-blur-sm p-4 rounded-2xl border border-blue-700 shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Kampus" class="rounded-xl object-cover h-64 w-full opacity-90 hover:opacity-100 transition-opacity">
                </div>
            </div>
        </div>
    </section>

    <!-- Info / Call to Action Akses Pengurus -->
    <section id="informasi" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-20">
        <div class="bg-white rounded-xl shadow-lg border border-slate-100 p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-start space-x-4">
                <div class="bg-blue-100 text-blue-600 p-3 rounded-full shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Akses Pengurus ORMAWA</h3>
                    <p class="text-slate-500 text-sm mt-1">Ingin mengelola organisasi mahasiswa? Login dengan akun mahasiswa Anda dan ajukan aktivasi akun pengurus dengan mengunggah SK kepengurusan yang masih berlaku.</p>
                </div>
            </div>
            <div class="shrink-0 w-full md:w-auto text-center">
                <a href="/login-portal" class="inline-block w-full md:w-auto px-6 py-2.5 bg-orange-100 text-orange-700 font-semibold rounded-lg hover:bg-orange-200 transition-colors">
                    Pelajari Caranya
                </a>
            </div>
        </div>
    </section>

    <!-- Daftar ORMAWA Section -->
    <section id="ormawa" class="py-16 md:py-24 bg-slate-50 flex-grow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold text-slate-800">Daftar Organisasi Mahasiswa</h2>
                    <p class="text-slate-500 mt-2">Temukan dan ikuti perkembangan ORMAWA di Fakultas Teknik.</p>
                </div>
                <a href="#" class="hidden sm:inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-800">
                    Lihat Semua
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>

            <!-- Grid Card Ormawa -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <!-- Card 1 -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex flex-col items-center text-center hover:shadow-md transition-shadow cursor-pointer">
                    <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-4 text-blue-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="font-bold text-slate-800 mb-1">HIMA TI</h3>
                    <p class="text-xs text-slate-500">Himpunan Mahasiswa Teknik Informatika</p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex flex-col items-center text-center hover:shadow-md transition-shadow cursor-pointer">
                    <div class="w-16 h-16 bg-yellow-50 rounded-full flex items-center justify-center mb-4 text-yellow-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="font-bold text-slate-800 mb-1">BEM FT</h3>
                    <p class="text-xs text-slate-500">Badan Eksekutif Mahasiswa Fakultas Teknik</p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex flex-col items-center text-center hover:shadow-md transition-shadow cursor-pointer">
                    <div class="w-16 h-16 bg-green-50 rounded-full flex items-center justify-center mb-4 text-green-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="font-bold text-slate-800 mb-1">UKM Olahraga</h3>
                    <p class="text-xs text-slate-500">Unit Kegiatan Mahasiswa Bidang Olahraga</p>
                </div>

                <!-- Card 4 -->
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex flex-col items-center text-center hover:shadow-md transition-shadow cursor-pointer">
                    <div class="w-16 h-16 bg-indigo-50 rounded-full flex items-center justify-center mb-4 text-indigo-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                    </div>
                    <h3 class="font-bold text-slate-800 mb-1">HIMA SI</h3>
                    <p class="text-xs text-slate-500">Himpunan Mahasiswa Sistem Informasi</p>
                </div>
            </div>

            <div class="mt-6 text-center sm:hidden">
                <a href="#" class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-800">
                    Lihat Semua ORMAWA
                </a>
            </div>
        </div>
    </section>

    <!-- Footer Publik -->
    <footer class="bg-slate-900 text-slate-400 py-8 text-center text-sm mt-auto">
        <p>&copy; {{ date('Y') }} Fakultas Teknik Universitas Nurul Jadid. Hak cipta dilindungi.</p>
    </footer>

</body>
</html>
