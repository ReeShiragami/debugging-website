<?php

use App\Http\Controllers\Api\AbsensiController;
use App\Http\Controllers\Api\OperasionalController;
use App\Http\Middleware\EnsureGenderScope;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SIPAR REST API Routes (Tanpa Modul Pembayaran)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', EnsureGenderScope::class])->group(function () {
    // Absensi Barcode / QR Code
    Route::post('/absensi/scan', [AbsensiController::class, 'scan'])
        ->middleware(EnsureGenderScope::class . ':pengurus_putra_1,pengurus_putra_2,pengurus_putri_1');
    Route::post('/absensi/manual', [AbsensiController::class, 'manual'])
        ->middleware(EnsureGenderScope::class . ':pengurus_putra_1,pengurus_putra_2,pengurus_putri_1');
    Route::post('/absensi/tutup-sesi', [AbsensiController::class, 'closeSession'])
        ->middleware(EnsureGenderScope::class . ':pengurus_putra_1,pengurus_putra_2,pengurus_putri_1');

    // Tabungan anti-minus
    Route::post('/tabungan/transaksi', [OperasionalController::class, 'tabunganTransaksi'])
        ->middleware(EnsureGenderScope::class . ':pengurus_putra_1,pengurus_putra_2,pengurus_putri_1');

    // Perpulangan wajib sowan
    Route::post('/perpulangan', [OperasionalController::class, 'storePerpulangan'])
        ->middleware(EnsureGenderScope::class . ':pengurus_putra_1,pengurus_putra_2,pengurus_putri_1,pengasuh');

    // Kalender Kegiatan (edit khusus Pengurus Putra 1)
    Route::put('/kalender/{tanggal}', [OperasionalController::class, 'updateKalender'])
        ->middleware(EnsureGenderScope::class . ':pengurus_putra_1');
});
