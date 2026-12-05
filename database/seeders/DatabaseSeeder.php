<?php

namespace Database\Seeders;

use App\Models\Ormawa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Reset data sebelumnya agar tidak bentrok saat di-seed ulang
        Schema::disableForeignKeyConstraints();
        User::truncate();
        Ormawa::truncate();
        Schema::enableForeignKeyConstraints();

        // Data 1: User Mahasiswa
        User::create([
            'name' => 'Mahasiswa',
            'email' => 'mahasiswa@sipengko.com',
            'nim' => '23001',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
        ]);

        // Data 2: User Admin Verifikasi
        User::create([
            'name' => 'Admin Verifikasi',
            'email' => 'admin@sipengko.com',
            'nim' => '00000',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 4 Data ORMAWA Fakultas Teknik
        Ormawa::create([
            'nama_ormawa' => 'BEM FT',
            'deskripsi' => 'Badan Eksekutif Mahasiswa Fakultas Teknik',
        ]);

        Ormawa::create([
            'nama_ormawa' => 'Hima IF',
            'deskripsi' => 'Himpunan Mahasiswa Teknik Informatika',
        ]);

        Ormawa::create([
            'nama_ormawa' => 'Hima TI',
            'deskripsi' => 'Himpunan Mahasiswa Teknologi Informasi',
        ]);

        Ormawa::create([
            'nama_ormawa' => 'Hima TE',
            'deskripsi' => 'Himpunan Mahasiswa Teknik Elektro',
        ]);
    }
}
