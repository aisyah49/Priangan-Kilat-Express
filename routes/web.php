<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\CekResiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ImporController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenugasanController;
use App\Http\Controllers\SetoranCodController;
use App\Http\Controllers\TarifController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (!Auth::check()) {
        return redirect('/login');
    }

    if (Auth::user()->user == 'Admin') {
        return redirect('/admin/paket');
    }

    return redirect('/manajer/dashboard');
});

Route::get('/login', [LoginController::class, 'tampil'])->name('login');
Route::post('/login', [LoginController::class, 'proses']);
Route::post('/logout', [LoginController::class, 'keluar'])->middleware('auth');

Route::get('/akun', [AkunController::class, 'tampil'])->middleware('auth');
Route::post('/akun', [AkunController::class, 'simpan'])->middleware('auth');
Route::get('/cek-resi', [CekResiController::class, 'tampil']);

Route::middleware(['auth', 'user:Admin'])->group(function () {
    Route::get('/admin/pelanggan', [PelangganController::class, 'index']);
    Route::get('/admin/pelanggan/baru', [PelangganController::class, 'formBaru']);
    Route::post('/admin/pelanggan', [PelangganController::class, 'simpan']);
    Route::post('/admin/pelanggan/cepat', [PelangganController::class, 'simpanCepat']);
    Route::get('/admin/pelanggan/{id}/ubah', [PelangganController::class, 'formUbah']);
    Route::post('/admin/pelanggan/{id}/ubah', [PelangganController::class, 'ubah']);

    Route::get('/admin/kurir', [KurirController::class, 'index']);
    Route::post('/admin/kurir', [KurirController::class, 'simpan']);
    Route::get('/admin/kurir/{id}/ubah', [KurirController::class, 'formUbah']);
    Route::post('/admin/kurir/{id}/ubah', [KurirController::class, 'ubah']);
    Route::post('/admin/kurir/{id}/nonaktifkan', [KurirController::class, 'nonaktifkan']);
    Route::post('/admin/kurir/{id}/aktifkan', [KurirController::class, 'aktifkan']);
    Route::post('/admin/kurir/reset-password', [KurirController::class, 'resetPassword']);

    Route::get('/admin/impor', [ImporController::class, 'tampil']);
    Route::post('/admin/impor', [ImporController::class, 'proses']);

    Route::get('/admin/tarif', [TarifController::class, 'tampil']);
    Route::get('/admin/paket/baru', [PaketController::class, 'baru']);
    Route::post('/admin/paket/hitung', [PaketController::class, 'hitung']);
    Route::post('/admin/paket/cek-zona', [PaketController::class, 'cekZona']);
    Route::post('/admin/paket', [PaketController::class, 'simpan']);
    Route::get('/admin/paket', [PaketController::class, 'index']);
    Route::get('/admin/paket/{noResi}', [PaketController::class, 'detail']);
    Route::post('/admin/paket/{id}/status', [PaketController::class, 'ubahStatus']);

    Route::get('/admin/penugasan', [PenugasanController::class, 'tampil']);
    Route::post('/admin/penugasan', [PenugasanController::class, 'simpan']);

    Route::get('/admin/setoran-cod', [SetoranCodController::class, 'tampil']);
    Route::post('/admin/setoran-cod', [SetoranCodController::class, 'simpan']);
});

Route::middleware(['auth', 'user:Manager'])->group(function () {
    Route::get('/manajer/dashboard', [DashboardController::class, 'tampil']);
    Route::get('/manajer/kurir', [KurirController::class, 'index']);
    Route::get('/manajer/pelanggan', [PelangganController::class, 'index']);
    Route::get('/manajer/tarif', [TarifController::class, 'tampil']);
    Route::post('/manajer/tarif', [TarifController::class, 'simpan']);
    Route::get('/manajer/laporan', [LaporanController::class, 'laporan']);
    Route::get('/manajer/laporan/cod', [LaporanController::class, 'cod']);
    Route::get('/manajer/performa-kurir', [LaporanController::class, 'performa']);
});