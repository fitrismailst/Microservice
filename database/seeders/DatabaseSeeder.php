<?php

namespace Database\Seeders;

use App\Models\Ormawa;
use App\Models\StaffRole;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{   
    public function run(): void
    {
        $admin = StaffRole::firstOrCreate(
            ['id_penduduk' => 'ADM-FT-01', 'role' => 'admin'],
            ['nama_cache' => 'Admin Kemahasiswaan FT', 'id_fakultas' => 2]
        );

        $pembina = StaffRole::firstOrCreate(
            ['id_penduduk' => 'aaaa043', 'role' => 'pembina'],
            ['nama_cache' => 'MATLUBUL KHAIRI M.Kom.', 'id_fakultas' => 2]
        );

        $dekan = StaffRole::firstOrCreate(
            ['id_penduduk' => 'aaaa080', 'role' => 'dekan'],
            ['nama_cache' => 'ZAINAL ARIFIN M.Kom.', 'id_fakultas' => 2]
        );

        Ormawa::firstOrCreate(
            ['singkatan' => 'BEM-FT'],
            [
                'nama_ormawa' => 'Badan Eksekutif Mahasiswa Fakultas Teknik',
                'id_fakultas' => 2,
                'pembina_id'  => $pembina->id,
            ]
        );

        Ormawa::firstOrCreate(
            ['singkatan' => 'HIMA-TI'],
            [
                'nama_ormawa' => 'Himpunan Mahasiswa Teknologi Informasi',
                'id_fakultas' => 2,
                'pembina_id'  => $pembina->id,
            ]
        );

        Ormawa::firstOrCreate(
            ['singkatan' => 'HIMATIKA'],
            [
                'nama_ormawa' => 'Himpunan Mahasiswa Teknik Informatika',
                'id_fakultas' => 2,
                'pembina_id'  => $pembina->id,
            ]
        );

        Ormawa::firstOrCreate(
            ['singkatan' => 'HIMATRO'],
            [
                'nama_ormawa' => 'Himpunan Mahasiswa Teknik Elektro',
                'id_fakultas' => 2,
                'pembina_id'  => $pembina->id,
            ]
        );
    }
}
