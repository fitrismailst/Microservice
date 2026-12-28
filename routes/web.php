<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Rute Akses Publik Dokumen Storage (Mencegah 403 Forbidden pada Windows)
Route::get('/storage/{path}', function (string $path) {
    // Tolak path traversal & path kosong
    abort_if($path === '' || str_contains($path, '..') || str_contains($path, "\0"), 404);

    $disk = Storage::disk('public');
    abort_unless($disk->exists($path), 404, 'Berkas tidak ditemukan di server.');

    $mimeType = $disk->mimeType($path) ?: 'application/pdf';

    return response($disk->get($path), 200, [
        'Content-Type' => $mimeType,
        'Content-Disposition' => 'inline; filename="'.basename($path).'"',
    ]);
})->where('path', '.*')->name('storage.public');

// Halaman Utama & Login
Route::redirect('/', '/login');
Route::view('/login', 'auth.login')->name('login');

// Halaman Dashboard
Route::view('/dashboard', 'dashboard')->name('dashboard');
