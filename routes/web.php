<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (!Auth::check()) {
        return redirect('/login');
    }
    if (Auth::user()->user == 'Admin') {
        return redirect('/admin/paket');
    }
    return redirect('/manajer/data');
});

Route::get('/login', [LoginController::class, 'tampil'])->name('login');
Route::post('/login', [LoginController::class, 'proses']);
Route::post('/logout', [LoginController::class, 'keluar'])->middleware('auth');

Route::get('/akun', [AkunController::class, 'tampil'])->middleware('auth');
Route::post('/akun', [AkunController::class, 'simpan'])->middleware('auth');

Route::view('/admin/paket', 'admin.paket')->middleware(['auth', 'user:Admin']);
Route::view('/manajer/data', 'manajer.data')->middleware(['auth', 'user:Manajer']);
