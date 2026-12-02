<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokumentasiController;
use App\Http\Controllers\EvaluasiController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProgresController;
use App\Http\Controllers\RealisasiController;
use App\Http\Controllers\TargetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view()->exists('welcome') ? view('welcome') : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // UC-01: Lihat Dashboard (Administrator, Operator Bidang, Pimpinan)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // UC-08: Cetak dan Ekspor Laporan (Administrator, Operator Bidang, Pimpinan)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

    // Akses Lihat / Baca Modul Operasional & Dokumentasi (Administrator, Operator Bidang, Pimpinan)
    Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::get('/target', [TargetController::class, 'index'])->name('target.index');
    Route::get('/progres', [ProgresController::class, 'index'])->name('progres.index');
    Route::get('/realisasi', [RealisasiController::class, 'index'])->name('realisasi.index');

    Route::get('/dokumentasi', [DokumentasiController::class, 'index'])->name('dokumentasi.index');
    Route::get('/dokumentasi/create', [DokumentasiController::class, 'create'])
        ->middleware('role:administrator|operator')
        ->name('dokumentasi.create');
    Route::get('/dokumentasi/{id}/edit', [DokumentasiController::class, 'edit'])
        ->middleware('role:administrator|operator')
        ->name('dokumentasi.edit');
    Route::get('/dokumentasi/{id}', [DokumentasiController::class, 'show'])->name('dokumentasi.show');

    // UC-02 s.d. UC-05 & UC-07 Aksi Tulis/Ubah/Hapus: Administrator & Operator Bidang saja
    Route::middleware('role:administrator|operator')->group(function () {
        Route::get('/kegiatan/create', [KegiatanController::class, 'create'])->name('kegiatan.create');
        Route::post('/kegiatan', [KegiatanController::class, 'store'])->name('kegiatan.store');
        Route::get('/kegiatan/{id}/edit', [KegiatanController::class, 'edit'])->name('kegiatan.edit');
        Route::put('/kegiatan/{id}', [KegiatanController::class, 'update'])->name('kegiatan.update');
        Route::patch('/kegiatan/{id}', [KegiatanController::class, 'update']);
        Route::delete('/kegiatan/{id}', [KegiatanController::class, 'destroy'])->name('kegiatan.destroy');

        Route::get('/target/create', [TargetController::class, 'create'])->name('target.create');
        Route::post('/target', [TargetController::class, 'store'])->name('target.store');
        Route::get('/target/{id}/edit', [TargetController::class, 'edit'])->name('target.edit');
        Route::put('/target/{id}', [TargetController::class, 'update'])->name('target.update');
        Route::patch('/target/{id}', [TargetController::class, 'update']);
        Route::delete('/target/{id}', [TargetController::class, 'destroy'])->name('target.destroy');

        Route::get('/progres/create', [ProgresController::class, 'create'])->name('progres.create');
        Route::post('/progres', [ProgresController::class, 'store'])->name('progres.store');
        Route::get('/progres/{id}/edit', [ProgresController::class, 'edit'])->name('progres.edit');
        Route::put('/progres/{id}', [ProgresController::class, 'update'])->name('progres.update');
        Route::patch('/progres/{id}', [ProgresController::class, 'update']);
        Route::delete('/progres/{id}', [ProgresController::class, 'destroy'])->name('progres.destroy');

        Route::get('/realisasi/create', [RealisasiController::class, 'create'])->name('realisasi.create');
        Route::post('/realisasi', [RealisasiController::class, 'store'])->name('realisasi.store');
        Route::get('/realisasi/{id}/edit', [RealisasiController::class, 'edit'])->name('realisasi.edit');
        Route::put('/realisasi/{id}', [RealisasiController::class, 'update'])->name('realisasi.update');
        Route::patch('/realisasi/{id}', [RealisasiController::class, 'update']);
        Route::delete('/realisasi/{id}', [RealisasiController::class, 'destroy'])->name('realisasi.destroy');

        Route::post('/dokumentasi', [DokumentasiController::class, 'store'])->name('dokumentasi.store');
        Route::put('/dokumentasi/{id}', [DokumentasiController::class, 'update'])->name('dokumentasi.update');
        Route::patch('/dokumentasi/{id}', [DokumentasiController::class, 'update']);
        Route::delete('/dokumentasi/{id}', [DokumentasiController::class, 'destroy'])->name('dokumentasi.destroy');
    });

    // Route Detail ({id}) diletakkan setelah /{id}/edit agar tidak bentrok
    Route::get('/kegiatan/{id}', [KegiatanController::class, 'show'])->name('kegiatan.show');
    Route::get('/target/{id}', [TargetController::class, 'show'])->name('target.show');
    Route::get('/progres/{id}', [ProgresController::class, 'show'])->name('progres.show');
    Route::get('/realisasi/{id}', [RealisasiController::class, 'show'])->name('realisasi.show');

    // UC-06: Lihat dan Catat Evaluasi (Administrator & Pimpinan)
    Route::get('/evaluasi', [EvaluasiController::class, 'index'])->name('evaluasi.index');
    Route::middleware('role:administrator|pimpinan')->group(function () {
        Route::get('/evaluasi/create', [EvaluasiController::class, 'create'])->name('evaluasi.create');
        Route::post('/evaluasi', [EvaluasiController::class, 'store'])->name('evaluasi.store');
        Route::get('/evaluasi/{id}/edit', [EvaluasiController::class, 'edit'])->name('evaluasi.edit');
        Route::put('/evaluasi/{id}', [EvaluasiController::class, 'update'])->name('evaluasi.update');
        Route::patch('/evaluasi/{id}', [EvaluasiController::class, 'update']);
        Route::delete('/evaluasi/{id}', [EvaluasiController::class, 'destroy'])->name('evaluasi.destroy');
    });
    Route::get('/evaluasi/{id}', [EvaluasiController::class, 'show'])->name('evaluasi.show');
});