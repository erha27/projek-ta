<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:staf_tu,kepala_sekolah,guru'])->group(function () {
    Route::get('jadwal/sekolah', [\App\Http\Controllers\JadwalController::class, 'sekolah'])->name('jadwal.sekolah');
    Route::get('jadwal', [\App\Http\Controllers\JadwalController::class, 'index'])->name('jadwal.index');
    Route::get('perangkingan', [\App\Http\Controllers\PerangkinganController::class, 'index'])->name('perangkingan.index');
    Route::get('histori', [\App\Http\Controllers\HistoriController::class, 'index'])->name('histori.index');
    Route::get('histori/detail', [\App\Http\Controllers\HistoriController::class, 'show'])
        ->name('histori.show');
});

// Route Khusus Admin (Staf TU)
Route::middleware(['auth', 'role:staf_tu'])->group(function () {
    Route::delete('histori/delete', [\App\Http\Controllers\HistoriController::class, 'destroy'])->name('histori.destroy');
    
    Route::resource('guru', \App\Http\Controllers\GuruController::class);
    Route::resource('mapel', \App\Http\Controllers\MapelController::class);
    Route::resource('kelas', \App\Http\Controllers\KelasController::class);
    Route::get('jadwal/check-conflict', [\App\Http\Controllers\JadwalController::class, 'checkConflict'])->name('jadwal.check-conflict');
    Route::resource('jadwal', \App\Http\Controllers\JadwalController::class)->except(['index', 'show']);

    // Route SPK - Master Data Kriteria
    Route::resource('kriteria', \App\Http\Controllers\KriteriaController::class);
    Route::resource('bobot_gap', \App\Http\Controllers\BobotGapController::class);
    Route::resource('penilaian', \App\Http\Controllers\PenilaianController::class)->except(['create', 'store', 'show', 'destroy']);
    
    // Fitur Reset dan Simpan Histori
    Route::post('perangkingan/simpan-histori', [\App\Http\Controllers\PerangkinganController::class, 'simpanHistori'])->name('perangkingan.simpan-histori');
    Route::post('perangkingan/reset', [\App\Http\Controllers\PerangkinganController::class, 'reset'])->name('perangkingan.reset');
});

require __DIR__.'/auth.php';
