<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HalamanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/halo', function () {
    return 'Halo, selamat datang di aplikasi Laravel!';
});

Route::get('/beranda', [HalamanController::class, 'beranda']);
Route::get('/tentang', [HalamanController::class, 'tentang']);
Route::get('/sapa/{nama}', [HalamanController::class, 'sapa']);
Route::get('/catatan', [HalamanController::class, 'daftarCatatan']);
Route::get('/catatan/tambah', [HalamanController::class, 'formCatatan']);
Route::get('/catatan/{id}', [HalamanController::class, 'detailCatatan'])->middleware('auth');
Route::post('/catatan', [HalamanController::class, 'simpanCatatan']);
Route::get('/catatan', [HalamanController::class, 'daftarCatatan'])->middleware('auth');

require __DIR__.'/auth.php';
