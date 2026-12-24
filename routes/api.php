<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

// Public Auth Routes
Route::post('/auth/login/mahasiswa', [AuthController::class, 'loginMahasiswa']);
Route::post('/auth/login/staff', [AuthController::class, 'loginStaff']);

// Protected Routes (Wajib Bearer Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
});
