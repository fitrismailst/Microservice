<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIPENGKO')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">

    @yield('content')

    <script>
        const API_BASE = '/api';

        async function apiRequest(endpoint, options = {}) {
            const token = localStorage.getItem('sipengko_token');
            const headers = {
                'Accept': 'application/json',
                ...(options.headers || {}),
            };

            if (token) {
                headers['Authorization'] = `Bearer ${token}`;
            }

            if (!(options.body instanceof FormData) && !headers['Content-Type']) {
                headers['Content-Type'] = 'application/json';
            }

            const res = await fetch(`${API_BASE}${endpoint}`, { ...options, headers });
            const data = await res.json();

            if (res.status === 401 && window.location.pathname !== '/login') {
                localStorage.removeItem('sipengko_token');
                window.location.href = '/login';
                return;
            }

            return { ok: res.ok, status: res.status, data };
        }
    </script>

    @stack('scripts')
</body>
</html>
