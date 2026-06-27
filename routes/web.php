<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JadwalKonsultasiController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// 1. Landing Page - Benar-benar bebas tanpa syarat (Publik)
Route::get('/', function () {
    return view('welcome');
})->name('home')->withoutMiddleware(['auth', 'admin']);



// 3. Rute yang butuh Login (Warga & Admin)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Warga
    Route::get('/dashboard', [JadwalKonsultasiController::class, 'index'])->name('dashboard');
    Route::post('/jadwal-konsultasi', [JadwalKonsultasiController::class, 'store'])->name('jadwal.store');
    Route::post('/profile/update-foto', [App\Http\Controllers\JadwalKonsultasiController::class, 'updateFoto'])->name('profile.foto');
    
    // Dashboard Admin (Proteksi tambahan pakai middleware 'admin')
Route::middleware(['admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // RUTE INI HARUS ADA DI SINI
    Route::get('/riwayat', [AdminController::class, 'riwayat'])->name('admin.riwayat');
    
    Route::post('/jadwal/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.jadwal.update_status');
});

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';