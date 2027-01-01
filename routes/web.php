<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\KartuController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// PUBLIK: verifikasi keaslian KTM lewat QR (signed URL, tidak bisa ditebak/diubah)
Route::get('/verifikasi/{mahasiswa}', [KartuController::class, 'verify'])
    ->middleware(['signed', 'throttle:30,1'])
    ->name('verifikasi');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', SearchController::class)->name('search');

    // Harus di atas resource agar tidak tertangkap {mahasiswa}
    Route::get('/mahasiswa/pdf', [MahasiswaController::class, 'pdf'])->name('mahasiswa.pdf');
    Route::get('/mahasiswa/export', [ExportController::class, 'mahasiswa'])->name('mahasiswa.export');
    Route::get('/mahasiswa/{mahasiswa}/kartu', [KartuController::class, 'show'])->name('mahasiswa.kartu');

    Route::resource('mahasiswa', MahasiswaController::class)->except('destroy');
    Route::resource('prodi', ProdiController::class)->except('destroy');

    // Hanya ADMIN: hapus data + riwayat aktivitas
    Route::middleware('admin')->group(function () {
        Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
        Route::delete('/prodi/{prodi}', [ProdiController::class, 'destroy'])->name('prodi.destroy');
        Route::get('/riwayat', [ActivityLogController::class, 'index'])->name('riwayat');
    });

    // PROFILE (profile.destroy sebelumnya hilang -> halaman /profile error)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
