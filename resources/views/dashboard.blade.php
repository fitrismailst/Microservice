@extends('layouts.app')

@section('title', 'Dashboard - SIPENGKO')

@section('content')
    <h2 id="namaUser">Memuat data...</h2>
    <p id="statusUser"></p>
    <button id="btnLogout">Logout</button>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', async () => {
        if (!localStorage.getItem('sipengko_token')) {
            window.location.href = '/login';
            return;
        }

        const res = await apiRequest('/auth/me');
        if (!res || !res.ok) return;

        const user = res.data.data;
        document.getElementById('namaUser').textContent = `Halo, ${user.nama}`;

        if (user.user_type === 'mahasiswa') {
            document.getElementById('statusUser').textContent = user.is_pengurus
                ? `Pengurus Aktif: ${user.ormawa.nama_ormawa}`
                : 'Status: Mahasiswa Biasa (Belum mengaktifkan SK Pengurus)';
        } else {
            document.getElementById('statusUser').textContent = `Role Staf: ${user.roles.join(', ')}`;
        }
    });

    document.getElementById('btnLogout').addEventListener('click', async () => {
        await apiRequest('/auth/logout', { method: 'POST' });
        localStorage.removeItem('sipengko_token');
        window.location.href = '/login';
    });
</script>
@endpush
