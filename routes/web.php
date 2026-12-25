<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Rute Akses Publik Dokumen Storage (Mencegah 403 Forbidden pada Windows)
Route::get('/storage/{path}', function (string $path) {
    abort_unless(Storage::disk('public')->exists($path), 404);

    $mimeType = Storage::disk('public')->mimeType($path) ?: 'application/pdf';

    return response(Storage::disk('public')->get($path), 200, [
        'Content-Type' => $mimeType,
        'Content-Disposition' => 'inline; filename="'.basename($path).'"',
    ]);
})->where('path', '.*')->name('storage.public');

// Halaman Utama & Login
Route::redirect('/', '/login');
Route::view('/login', 'auth.login')->name('login');

// Halaman Dashboard
Route::view('/dashboard', 'dashboard')->name('dashboard');
