<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaDewanController;
use App\Http\Controllers\AlatKelengkapanController;
use App\Http\Controllers\DapilController;
use App\Http\Controllers\FraksiController;
use App\Http\Controllers\JabatanAlatKelengkapanController;
use App\Http\Controllers\JabatanKomisiController;
use App\Http\Controllers\JabatanUmumController;
use App\Http\Controllers\KategoriArsipController;
use App\Http\Controllers\KeanggotaanAlatKelengkapanController;
use App\Http\Controllers\KomisiController;
use App\Http\Controllers\SuaraSahController;
use App\Http\Controllers\ArsipController;

// CRUD API Resource Routes
Route::apiResource('anggota-dewan', AnggotaDewanController::class);
Route::apiResource('alat-kelengkapan', AlatKelengkapanController::class);
Route::apiResource('dapil', DapilController::class);
Route::apiResource('fraksi', FraksiController::class);
Route::apiResource('jabatan-alat-kelengkapan', JabatanAlatKelengkapanController::class);
Route::apiResource('jabatan-komisi', JabatanKomisiController::class);
Route::apiResource('jabatan-umum', JabatanUmumController::class);
Route::apiResource('kategori-arsip', KategoriArsipController::class);
Route::apiResource('keanggotaan-alat-kelengkapan', KeanggotaanAlatKelengkapanController::class);
Route::apiResource('komisi', KomisiController::class);
Route::apiResource('suara-sah', SuaraSahController::class);

// Admin: full akses arsip
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::apiResource('arsip', ArsipController::class);
});

// Dewan: hanya bisa lihat & upload file sendiri
Route::middleware(['auth', 'role:dewan'])->group(function () {
    Route::get('arsip', [ArsipController::class, 'index']);
    Route::get('arsip/{id}', [ArsipController::class, 'show']);
    Route::post('arsip/upload', [ArsipController::class, 'upload']);
    Route::get('arsip/{id}/download', [ArsipController::class, 'download']);
});
