<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\CatatanController;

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

Route::get('/beranda', [HalamanController::class, 'beranda']);
Route::get('/tentang', [HalamanController::class, 'tentang']);
Route::middleware('auth')->group(function () {
    Route::get('/catatan', [CatatanController::class, 'index']);
    Route::get('/catatan/tambah', [CatatanController::class, 'create']);
    Route::get('/catatan/{id}', [CatatanController::class, 'show']);
    Route::post('/catatan', [CatatanController::class, 'store']);
});

require __DIR__.'/auth.php';
