<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AirMinumanController;

// Dashboard utama langsung ke Air Minuman (tanpa login).
Route::get('/', [AirMinumanController::class, 'index']);

// Halaman Buat List.
Route::get('/buat-list', [AirMinumanController::class, 'buat']);
Route::post('/simpan-list', [AirMinumanController::class, 'simpan'])->name('air.simpan');

// Halaman List Belum Bayar & Sudah Bayar.
Route::get('/belum-bayar', [AirMinumanController::class, 'belum']);
Route::get('/sudah-bayar', [AirMinumanController::class, 'sudah']);

// Ubah status bayar (AJAX dari tombol di card).
Route::post('/ubah-status/{id}', [AirMinumanController::class, 'ubahStatus'])->name('air.status');
// Bersihkan list berdasarkan status.
Route::post('/bersihkan-belum', [AirMinumanController::class, 'bersihkanBelum'])->name('air.bersih.belum');
Route::post('/bersihkan-sudah', [AirMinumanController::class, 'bersihkanSudah'])->name('air.bersih.sudah');
