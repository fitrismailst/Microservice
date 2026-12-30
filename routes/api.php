<?php

use App\Http\Controllers\Api\AdminAccountController;
use App\Http\Controllers\Api\AdminOrmawaController;
use App\Http\Controllers\Api\AdminProposalController;
use App\Http\Controllers\Api\AdminStaffRoleController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProposalController;
use App\Http\Controllers\Api\SkVerificationController;
use Illuminate\Support\Facades\Route;

// Public Auth Routes
Route::post('/auth/login/mahasiswa', [AuthController::class, 'loginMahasiswa']);
Route::post('/auth/login/staff', [AuthController::class, 'loginStaff']);
Route::post('/auth/login/admin', [AuthController::class, 'loginAdmin']);

// Protected Routes (Wajib Bearer Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Daftar Ormawa
    Route::get('/ormawas', [SkVerificationController::class, 'ormawas']);

    // Mahasiswa: Ajukan & Cek SK
    Route::post('/sk/submit', [SkVerificationController::class, 'submit']);
    Route::get('/sk/my-status', [SkVerificationController::class, 'myStatus']);
    Route::get('/sk/{sk}/file', [SkVerificationController::class, 'fileMahasiswa']);

    // Admin Kemahasiswaan
    Route::middleware('staff:admin')->prefix('admin')->group(function () {
        // Verifikasi SK Pengurus
        Route::get('/sk', [SkVerificationController::class, 'indexAdmin']);
        Route::get('/sk/{sk}', [SkVerificationController::class, 'showAdmin']);
        Route::get('/sk/{sk}/file', [SkVerificationController::class, 'file']);
        Route::post('/sk/{sk}/verify', [SkVerificationController::class, 'verify']);

        // Manajemen Data Ormawa (CRUD)
        Route::get('/ormawa', [AdminOrmawaController::class, 'index']);
        Route::post('/ormawa', [AdminOrmawaController::class, 'store']);
        Route::put('/ormawa/{ormawa}', [AdminOrmawaController::class, 'update']);
        Route::patch('/ormawa/{ormawa}/status', [AdminOrmawaController::class, 'updateStatus']);
        Route::delete('/ormawa/{ormawa}', [AdminOrmawaController::class, 'destroy']);

        // Manajemen Staf & Role SSO (Pembina & Dekan)
        Route::get('/staff-roles', [AdminStaffRoleController::class, 'index']);
        Route::post('/staff-roles', [AdminStaffRoleController::class, 'store']);
        Route::put('/staff-roles/{staffRole}', [AdminStaffRoleController::class, 'update']);

        // Manajemen Akun Admin Lokal (CRUD)
        Route::get('/admins', [AdminAccountController::class, 'index']);
        Route::post('/admins', [AdminAccountController::class, 'store']);
        Route::put('/admins/{admin}', [AdminAccountController::class, 'update']);
        Route::delete('/admins/{admin}', [AdminAccountController::class, 'destroy']);

        // Monitoring Proposal (Read-Only)
        Route::get('/proposals', [AdminProposalController::class, 'index']);
        Route::get('/proposals/{proposal}', [AdminProposalController::class, 'show']);
        Route::get('/proposals/{proposal}/file/{type}', [AdminProposalController::class, 'file']);
    });

    // Pengurus Ormawa (Otomatis aktif jika SK approved)
    Route::middleware('pengurus')->prefix('ormawa')->group(function () {
        Route::get('/proposals', [ProposalController::class, 'indexOrmawa']);
        Route::post('/proposals', [ProposalController::class, 'store']);
        Route::post('/proposals/{proposal}/resubmit', [ProposalController::class, 'resubmit']);
        Route::get('/proposals/{proposal}/download-final', [ProposalController::class, 'downloadFinal']);
        Route::get('/proposals/{proposal}/file/{type}', [ProposalController::class, 'fileOrmawa'])
            ->whereIn('type', ['proposal', 'pembina_signed', 'final']);
    });

    // Pembina (Tahap 1)
    Route::middleware('staff:pembina')->prefix('pembina')->group(function () {
        Route::get('/proposals', [ProposalController::class, 'indexPembina']);
        Route::get('/proposals/history', [ProposalController::class, 'historyPembina']);
        Route::get('/proposals/{proposal}/file/{type}', [ProposalController::class, 'filePembina'])
            ->whereIn('type', ['proposal', 'pembina_signed', 'final']);
        Route::post('/proposals/{proposal}/review', [ProposalController::class, 'reviewPembina']);
    });

    // Dekan (Tahap 2)
    Route::middleware('staff:dekan')->prefix('dekan')->group(function () {
        Route::get('/proposals', [ProposalController::class, 'indexDekan']);
        Route::get('/proposals/history', [ProposalController::class, 'historyDekan']);
        Route::get('/proposals/{proposal}/file/{type}', [ProposalController::class, 'fileDekan'])
            ->whereIn('type', ['proposal', 'pembina_signed', 'final']);
        Route::post('/proposals/{proposal}/review', [ProposalController::class, 'reviewDekan']);
    });
});
