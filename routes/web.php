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
    Route::get('/catatan', [CatatanController::class, 'index'])->name('catatan.index');
    Route::get('/catatan/tambah', [CatatanController::class, 'create'])->name('catatan.create');
    Route::post('/catatan', [CatatanController::class, 'store'])->name('catatan.store');
    Route::get('/catatan/{id}', [CatatanController::class, 'show'])->name('catatan.show');
});

Route::middleware(['auth', 'peran:konselor'])->group(function () {
    Route::get('/konselor', function () {
        return 'Halaman khusus konselor';
    })->name('konselor.index');
});

require __DIR__.'/auth.php';
