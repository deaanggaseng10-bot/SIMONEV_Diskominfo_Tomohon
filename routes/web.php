<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\TargetController;
use App\Http\Controllers\ProgresController;
use App\Http\Controllers\RealisasiController;
use App\Http\Controllers\EvaluasiController;
use App\Http\Controllers\DokumentasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes - SIMONEV DISKOMINFO KOTA TOMOHON
|--------------------------------------------------------------------------
*/

// 1. Halaman Utama / Landing Page (Publik)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// 2. Rute Otentikasi (Login & Logout)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Rute Modul Aplikasi SIMONEV (Diakses Setelah Login)
Route::middleware(['auth'])->group(function () {

    // Dashboard Utama
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Modul Kegiatan
    Route::resource('kegiatan', KegiatanController::class);

    // Modul Target Kegiatan
    Route::resource('target', TargetController::class);

    // Modul Monitoring Progres
    Route::resource('progres', ProgresController::class);

    // Modul Realisasi
    Route::resource('realisasi', RealisasiController::class);

    // Modul Evaluasi
    Route::resource('evaluasi', EvaluasiController::class);

    // Modul Dokumentasi
    Route::resource('dokumentasi', DokumentasiController::class);

    // Modul Laporan & Rekapitulasi
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

});