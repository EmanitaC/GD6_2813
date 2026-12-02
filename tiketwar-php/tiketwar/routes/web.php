<?php

use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KonserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PesananController;

// Halaman publik
Route::get('/', function () {
    return view('home');
})->name('home');
Route::view('/tentang', 'about')->name('tentang');
Route::get('/konser', [KonserController::class, 'index'])->name('konser.index');
Route::get('/konser/{id}', [KonserController::class, 'show'])
    ->whereNumber('id')->name('konser.detail');

// Pelanggan memesan tiket tanpa login
Route::get('/konser/{konser}/pesan', [PesananController::class, 'create'])
    ->whereNumber('konser')->name('pesanan.create');
Route::post('/konser/{konser}/pesan', [PesananController::class, 'store'])
    ->whereNumber('konser')->name('pesanan.store');
Route::get('/pesanan', [PesananController::class, 'index'])
    ->name('pesanan.index');
Route::patch('/pesanan/{pesanan}/bayar', [PesananController::class, 'bayar'])
    ->whereNumber('pesanan')->name('pesanan.bayar');
Route::patch('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])
    ->whereNumber('pesanan')->name('pesanan.batal');
Route::get('/laporan', [LaporanController::class, 'index']) // BARU
    ->name('laporan.index'); // BARU
Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');
Route::get('/akun/password', [AuthController::class, 'editPassword'])
    ->middleware('auth')
    ->name('akun.password');
Route::put('/akun/password', [AuthController::class, 'updatePassword'])
    ->middleware('auth')
    ->name('akun.password.update');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:login'])
    ->name('login.proses');
