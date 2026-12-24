<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrmawaController;
use Illuminate\Support\Facades\Route;

use App\Services\SsoService;
use Illuminate\Http\Request;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Arsitektur RESTful API murni dengan autentikasi Laravel Sanctum dan RBAC.
*/

// Endpoint Otentikasi Publik
Route::prefix('auth')->group(function (): void {
    Route::post('/login', [AuthController::class, 'login'])->name('api.auth.login');
});

// Endpoint yang Dilindungi Autentikasi Sanctum
Route::middleware('auth:sanctum')->group(function (): void {

    // Manajemen Sesi User
    Route::prefix('auth')->group(function (): void {
        Route::get('/me', [AuthController::class, 'me'])->name('api.auth.me');
        Route::post('/logout', [AuthController::class, 'logout'])->name('api.auth.logout');
    });

    /*
    |--------------------------------------------------------------------------
    | Modul Ormawa (Role-Based Access Control)
    | Role: MAHASISWA, ADMIN, PEMBINA, DPM_F, DEKAN, BAUAK
    |--------------------------------------------------------------------------
    */
    Route::prefix('ormawa')->name('api.ormawa.')->group(function (): void {

        // Read: Dapat diakses oleh semua role yang memiliki izin membaca
        Route::get('/', [OrmawaController::class, 'index'])
            ->middleware('role:MAHASISWA,ADMIN,PEMBINA,DPM_F,DEKAN,BAUAK')
            ->name('index');

        Route::get('/{ormawa}', [OrmawaController::class, 'show'])
            ->middleware('role:MAHASISWA,ADMIN,PEMBINA,DPM_F,DEKAN,BAUAK')
            ->name('show');

        // Create: Hanya dapat dibuat oleh ADMIN atau BAUAK
        Route::post('/', [OrmawaController::class, 'store'])
            ->middleware('role:ADMIN,BAUAK')
            ->name('store');

        // Update: ADMIN & BAUAK (semua), MAHASISWA & PEMBINA (hanya ormawa terafiliasi, dicek via Policy)
        Route::match(['put', 'patch'], '/{ormawa}', [OrmawaController::class, 'update'])
            ->middleware('role:ADMIN,BAUAK,MAHASISWA,PEMBINA')
            ->name('update');

        // Delete: Hanya dapat dihapus oleh ADMIN
        Route::delete('/{ormawa}', [OrmawaController::class, 'destroy'])
            ->middleware('role:ADMIN')
            ->name('destroy');
    });
});

    Route::get('/test-sso/mahasiswa', function (Request $request, SsoService $sso) {
    return response()->json(
        $sso->getMahasiswa($request->query('search'), $request->query('angkatan'))
    );
    });
