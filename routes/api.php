<?php

use App\Http\Controllers\Api\LoginKurirController;
use App\Http\Controllers\Api\PaketKurirController;
use Illuminate\Support\Facades\Route;

// Semua alamat di sini otomatis diawali /api  (mis. /api/kurir/login)
Route::prefix('kurir')->group(function () {
    Route::post('/login', [LoginKurirController::class, 'login']);

    Route::middleware(['auth:sanctum', 'user:kurir'])->group(function () {
        Route::post('/logout', [LoginKurirController::class, 'logout']);
        Route::post('/ganti-password', [LoginKurirController::class, 'gantiPassword']);

        // Fitur di bawah ini terkunci selama kurir belum mengganti password sementara
        Route::middleware('password.baru')->group(function () {
            Route::get('/paket', [PaketKurirController::class, 'daftar']);
            Route::get('/paket/{id}', [PaketKurirController::class, 'detail']);
            Route::post('/paket/{id}/status', [PaketKurirController::class, 'ubahStatus']);
            Route::get('/cod', [PaketKurirController::class, 'cod']);
        });
    });
});