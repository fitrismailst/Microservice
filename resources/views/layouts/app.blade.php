<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SIPENGKO - Sistem Informasi Pengelolaan Ormawa')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 min-h-screen">

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-blue-900 text-white flex flex-col fixed inset-y-0 left-0 z-50">

            <!-- LOGO -->
            <div class="px-6 py-6 border-b border-blue-800">
                <h1 class="text-2xl font-extrabold tracking-wide">
                    SIPENGKO
                </h1>

                <p class="text-xs text-blue-200 mt-1">
                    Sistem Informasi Pengelolaan Ormawa
                </p>
            </div>

            <!-- MENU SIDEBAR -->
            <nav class="flex-1 px-4 py-6">

                <p class="text-xs font-semibold text-blue-300 uppercase tracking-wider mb-4 px-3">
                    Menu Utama
                </p>

                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 mb-2 rounded-lg hover:bg-blue-800 transition duration-200
                   {{ request()->routeIs('dashboard') ? 'bg-blue-800 text-white' : 'text-blue-100' }}">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M3 12l9-9 9 9M5 10v10h14V10M9 20v-6h6v6"/>
                    </svg>

                    <span class="font-medium text-sm">Dashboard</span>
                </a>

                <!-- Data Ormawa -->
                <a href="{{ route('ormawa.index') }}"
                   class="flex items-center gap-3 px-4 py-3 mb-2 rounded-lg hover:bg-blue-800 transition duration-200
                   {{ request()->routeIs('ormawa.*') ? 'bg-blue-800 text-white' : 'text-blue-100' }}">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 017.75-1.3M15 7a4 4 0 11-8 0 4 4 0 018 0zm6 4a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>

                    <span class="font-medium text-sm">Data Ormawa</span>
                </a>

                <!-- Pengajuan -->
                <a href="{{ route('pengajuan.index') }}"
                   class="flex items-center gap-3 px-4 py-3 mb-2 rounded-lg hover:bg-blue-800 transition duration-200
                   {{ request()->routeIs('pengajuan.*') ? 'bg-blue-800 text-white' : 'text-blue-100' }}">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"/>
                    </svg>

                    <span class="font-medium text-sm">Pengajuan</span>
                </a>

            </nav>

            <!-- SIDEBAR FOOTER -->
            <div class="px-6 py-4 border-t border-blue-800">
                <p class="text-xs text-blue-300">
                    SIPENGKO &copy; {{ date('Y') }}
                </p>
                <p class="text-xs text-blue-400 mt-1">
                    Sistem Pengelolaan Ormawa
                </p>
            </div>

        </aside>


        <!-- MAIN CONTENT -->
        <div class="flex-1 ml-64 flex flex-col min-h-screen">

            <!-- NAVBAR -->
            <header class="bg-blue-900 text-white shadow-md h-16 flex items-center justify-between px-8 sticky top-0 z-40">

                <!-- PAGE TITLE -->
                <div>
                    <h2 class="text-lg font-semibold">
                        @yield('page-title', 'Dashboard')
                    </h2>
                </div>

                <!-- USER PROFILE -->
                <div class="flex items-center gap-4">

                    <div class="text-right">
                        <p class="text-sm font-semibold">
                            {{ Auth::user()->name ?? 'Administrator' }}
                        </p>

                        <p class="text-xs text-blue-200">
                            Administrator
                        </p>
                    </div>

                    <!-- USER AVATAR -->
                    <div class="w-10 h-10 rounded-full bg-blue-700 flex items-center justify-center font-bold text-white border border-blue-500">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>

                </div>

            </header>


            <!-- CONTENT AREA -->
            <main class="flex-1 p-8">

                <!-- BREADCRUMB / PAGE DESCRIPTION -->
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-800">
                        @yield('heading', 'Dashboard')
                    </h1>

                    <p class="text-sm text-slate-500 mt-1">
                        @yield('description', 'Selamat datang di Sistem Informasi Pengelolaan Ormawa.')
                    </p>
                </div>

                <!-- DYNAMIC CONTENT -->
                @yield('content')

            </main>


            <!-- FOOTER -->
            <footer class="bg-white border-t border-slate-200 px-8 py-4">

                <p class="text-center text-sm text-slate-500">
                    &copy; {{ date('Y') }} SIPENGKO.
                    All Rights Reserved.
                </p>

            </footer>

        </div>

    </div>

</body>
</html>
