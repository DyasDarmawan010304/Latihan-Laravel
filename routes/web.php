<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HalamanController;

Route::get('/halo', function () {
    return 'Halo, selamat datang di aplikasi Laravel!';
});

Route::get('/beranda', [HalamanController::class, 'beranda']);
Route::get('/tentang', [HalamanController::class, 'tentang']);
Route::get('/sapa/{nama}', [HalamanController::class, 'sapa']);
Route::get('/catatan', [HalamanController::class, 'daftarCatatan']);
Route::get('/catatan/tambah', [HalamanController::class, 'formCatatan']);
Route::post('/catatan', [HalamanController::class, 'simpanCatatan']);