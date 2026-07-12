<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;


Route::get('/login', [LoginController::class, 'loginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');



Route::get('/', function () {
    return redirect('/login');
});



Route::middleware(['auth'])->group(function () {

  

    Route::get('/dashboard', [
    AntrianController::class,
    'dashboard'
])->name('dashboard');
   
    Route::get('/antrian', [AntrianController::class, 'index']);
    Route::post('/antrian', [AntrianController::class, 'store']);

    

    Route::get('/data-obat', [AntrianController::class, 'indexObat']);

    Route::get('/penjualan', [AntrianController::class, 'indexPenjualan']);

    Route::get('/penjualan/tambah', [
        AntrianController::class,
        'tambahPenjualan'
    ]);

    Route::post('/penjualan/simpan', [
        AntrianController::class,
        'simpanPenjualan'
    ]);

    Route::get('/penjualan/konfirmasi/{id}', [
    AntrianController::class,
    'konfirmasiPembayaran'
    ]);

    Route::get('/riwayat', [
        AntrianController::class,
        'indexRiwayat'
    ]);

    Route::get('/riwayat/panggil/{id}', [
        AntrianController::class,
        'panggil'
    ]);

    Route::get('/riwayat/selesai/{id}', [
        AntrianController::class,
        'selesai'
    ]);
});