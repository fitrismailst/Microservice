@extends('layouts.app')

@section('title', 'Login - SIPENGKO')

@section('content')
    <h2>Login SIPENGKO</h2>

    <form id="formLogin">
        <div>
            <label for="role_type">Masuk Sebagai:</label><br>
            <select id="role_type">
                <option value="mahasiswa">Mahasiswa</option>
                <option value="staff">Staf (Admin / Pembina / Dekan)</option>
            </select>
        </div>
        <br>
        <div>
            <label for="identifier">NIM / ID Penduduk:</label><br>
            <input type="text" id="identifier" placeholder="Contoh: 2321300001 atau ADM-FT-01" required>
        </div>
        <br>
        <button type="submit">Masuk</button>
    </form>
@endsection

@push('scripts')
<script>
    document.getElementById('formLogin').addEventListener('submit', async (e) => {
        e.preventDefault();

        const identifier = document.getElementById('identifier').value.trim();
        const roleType   = document.getElementById('role_type').value;

        const endpoint = roleType === 'mahasiswa' ? '/auth/login/mahasiswa' : '/auth/login/staff';
        const payload  = roleType === 'mahasiswa' ? { nim: identifier } : { id_penduduk: identifier };

        const { ok, data } = await apiRequest(endpoint, {
            method: 'POST',
            body: JSON.stringify(payload),
        });

        if (!ok) {
            alert(data.message || 'Login gagal, periksa NIM/ID Anda.');
            return;
        }

        localStorage.setItem('sipengko_token', data.data.token);
        window.location.href = '/dashboard';
    });
</script>
@endpush
