<?php

use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\AktivasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KegiatanController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Rute Akses Publik Dokumen Storage (Mencegah 403 Forbidden pada Symlink Windows / Storage Local)
Route::get('/storage/{path}', function (string $path) {
    abort_unless(Storage::disk('public')->exists($path), 404);

    $mimeType = Storage::disk('public')->mimeType($path) ?: 'application/pdf';

    return response(Storage::disk('public')->get($path), 200, [
        'Content-Type' => $mimeType,
        'Content-Disposition' => 'inline; filename="'.basename($path).'"',
    ]);
})->where('path', '.*')->name('storage.public');

// Halaman Utama & Login
Route::get('/', [AuthController::class, 'showLoginForm']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Rute Registrasi Mahasiswa (Simulasi SSO Kampus)
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Group rute yang memerlukan autentikasi login
Route::middleware(['auth'])->group(function () {

    // Proses Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ==========================================
    // RUTE MAHASISWA & PENGURUS ORMAWA
    // ==========================================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rute Aktivasi Akun Pengurus
    Route::prefix('aktivasi')->name('aktivasi.')->group(function () {
        Route::get('/pengajuan', [AktivasiController::class, 'create'])->name('create');
        Route::post('/pengajuan', [AktivasiController::class, 'store'])->name('store');
        Route::get('/status', [AktivasiController::class, 'status'])->name('status');
    });

    // Rute Pengajuan & Pelacakan Kegiatan ORMAWA
    Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::get('/kegiatan/create', [KegiatanController::class, 'create'])->name('kegiatan.create');
    Route::post('/kegiatan', [KegiatanController::class, 'store'])->name('kegiatan.store');
    Route::get('/kegiatan/{id}', [KegiatanController::class, 'show'])->name('kegiatan.show');

    // ==========================================
    // RUTE ADMIN (Verifikasi Aktivasi Akun)
    // ==========================================
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
        Route::match(['post', 'put'], '/verifikasi/{id}', [VerifikasiController::class, 'update'])->name('verifikasi.update');
    });

});
