<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SkVerificationController;

// Public Auth Routes
Route::post('/auth/login/mahasiswa', [AuthController::class, 'loginMahasiswa']);
Route::post('/auth/login/staff', [AuthController::class, 'loginStaff']);

// Protected Routes (Wajib Bearer Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
});

// 
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Daftar Ormawa
    Route::get('/ormawas', [SkVerificationController::class, 'listOrmawa']);

    // Mahasiswa: Ajukan & Cek SK
    Route::post('/sk/submit', [SkVerificationController::class, 'submit']);
    Route::get('/sk/my-status', [SkVerificationController::class, 'myStatus']);

    // Admin: Lihat & Verifikasi SK
    Route::middleware('staff:admin')->prefix('admin')->group(function () {
        Route::get('/sk', [SkVerificationController::class, 'indexAdmin']);
        Route::post('/sk/{skVerification}/verify', [SkVerificationController::class, 'verify']);
    });
});
