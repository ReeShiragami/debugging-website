<?php

use App\Http\Controllers\Web\AbsensiController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\OperasionalWebController;
use App\Http\Controllers\Web\SantriController;
use App\Http\Middleware\EnsureWebRole;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SIPAR Web Routes — Full-Stack Laravel Blade (Tanpa Modul Pembayaran)
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/demo/{username}', [AuthController::class, 'demoLogin'])->name('login.demo');

Route::middleware(['auth', EnsureWebRole::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Beranda / Portal otomatis sesuai peran (Pengurus, Pengasuh, Walisantri)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Absensi Barcode / QR Code (Pengurus & Pengasuh lihat)
    Route::middleware(EnsureWebRole::class . ':pengurus_putra_1,pengurus_putra_2,pengurus_putri_1,pengasuh')->group(function () {
        Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
        Route::get('/absensi/kartu', [AbsensiController::class, 'cards'])->name('absensi.cards');

        Route::get('/santri', [SantriController::class, 'index'])->name('santri.index');
        Route::get('/santri/export', [SantriController::class, 'exportCsv'])->name('santri.export');

        Route::get('/perizinan', [OperasionalWebController::class, 'perizinanIndex'])->name('perizinan.index');
        Route::get('/perpulangan', [OperasionalWebController::class, 'perpulanganIndex'])->name('perpulangan.index');
        Route::get('/pelanggaran', [OperasionalWebController::class, 'pelanggaranIndex'])->name('pelanggaran.index');
        Route::get('/tabungan', [OperasionalWebController::class, 'tabunganIndex'])->name('tabungan.index');
        Route::get('/laporan', [OperasionalWebController::class, 'laporanIndex'])->name('laporan.index');
        Route::get('/kalender', [OperasionalWebController::class, 'kalenderIndex'])->name('kalender.index');
    });

    // Mutasi Operasional (khusus Pengurus)
    Route::middleware(EnsureWebRole::class . ':pengurus_putra_1,pengurus_putra_2,pengurus_putri_1')->group(function () {
        Route::post('/absensi/scan', [AbsensiController::class, 'scan'])->name('absensi.scan');
        Route::post('/absensi/manual', [AbsensiController::class, 'manual'])->name('absensi.manual');
        Route::post('/absensi/tutup-sesi', [AbsensiController::class, 'closeSession'])->name('absensi.close');

        Route::post('/santri', [SantriController::class, 'store'])->name('santri.store');
        Route::put('/santri/{id}', [SantriController::class, 'update'])->name('santri.update');
        Route::patch('/santri/{id}/alumni', [SantriController::class, 'toggleAlumni'])->name('santri.alumni');
        Route::delete('/santri/{id}', [SantriController::class, 'destroy'])->name('santri.destroy');

        Route::post('/perizinan', [OperasionalWebController::class, 'perizinanStore'])->name('perizinan.store');
        Route::delete('/perizinan/{id}', [OperasionalWebController::class, 'perizinanDestroy'])->name('perizinan.destroy');

        Route::post('/perpulangan', [OperasionalWebController::class, 'perpulanganStore'])->name('perpulangan.store');
        Route::patch('/perpulangan/{id}/kembali', [OperasionalWebController::class, 'perpulanganReturn'])->name('perpulangan.return');

        Route::post('/pelanggaran', [OperasionalWebController::class, 'pelanggaranStore'])->name('pelanggaran.store');
        Route::delete('/pelanggaran/{id}', [OperasionalWebController::class, 'pelanggaranDestroy'])->name('pelanggaran.destroy');

        Route::post('/tabungan', [OperasionalWebController::class, 'tabunganStore'])->name('tabungan.store');
    });

    // Kalender Kegiatan (ubah khusus Pengurus Putra 1)
    Route::put('/kalender', [OperasionalWebController::class, 'kalenderUpdate'])
        ->middleware(EnsureWebRole::class . ':pengurus_putra_1')
        ->name('kalender.update');

    // Persetujuan Keputusan (khusus Pengasuh)
    Route::patch('/keputusan/{id}', [OperasionalWebController::class, 'keputusanDecide'])
        ->middleware(EnsureWebRole::class . ':pengasuh')
        ->name('keputusan.decide');
});
