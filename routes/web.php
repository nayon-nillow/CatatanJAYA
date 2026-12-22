<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\UserController;

// Root: jika belum login tampil halaman login, jika sudah arahkan sesuai role.
Route::get('/', function () {
    if (!session('login')) {
        return view('login.login');
    }
    if (session('role') === 'admin') {
        return redirect('/admin');
    }
    return redirect('/kasir');
});

// Proses login dan logout.
Route::post('/login', [LoginController::class, 'proses'])->name('login.proses');
Route::get('/logout', function () {
    Session::flush();
    return redirect('/');
})->name('logout');

Route::get('/kasir', function () {
    return view('dashboard.kasir');
});
Route::get('/kasir/pesanan', [PesananController::class, 'index']);
Route::post('/kasir/pesanan/cari-menu', [PesananController::class, 'cariMenu'])->name('pesanan.cari');
Route::post('/kasir/pesanan/simpan', [PesananController::class, 'store'])->name('pesanan.simpan');
Route::get('/kasir/pesanan/struk/{id}', [PesananController::class, 'cetakStruk']);
Route::get('/kasir/history', [PesananController::class, 'history']);
Route::get('/kasir/history/detail/{id}', [PesananController::class, 'detailHistory']);
Route::get('/kasir/rekap', [RekapController::class, 'index'])->name('rekap');
Route::get('/kasir/rekap/cetak', [RekapController::class, 'cetak'])->name('rekap.cetak');

Route::get('/admin', function () {
    return view('dashboard.admin');
});
Route::get('/admin/user', [UserController::class, 'index']);
Route::post('/admin/user/tambah', [UserController::class, 'store']);
Route::get('/admin/user/edit/{id}', [UserController::class, 'edit']);
Route::post('/admin/user/update', [UserController::class, 'update']);
Route::delete('/admin/user/delete/{id}', [UserController::class, 'destroy']);
Route::get('/admin/menu', [MenuController::class, 'index']);
Route::post('/admin/menu/tambah', [MenuController::class, 'store']);
Route::get('/admin/menu/edit/{id}', [MenuController::class, 'edit']);
Route::post('/admin/menu/update', [MenuController::class, 'update']);
Route::delete('/admin/menu/delete/{id}', [MenuController::class, 'destroy']);
Route::get('/admin/history', [PesananController::class, 'history']);
Route::get('/admin/history/detail/{id}', [PesananController::class, 'detailHistory']);
Route::get('/admin/pesanan/struk/{id}', [PesananController::class, 'cetakStruk']);
Route::get('/admin/rekap', [RekapController::class, 'index'])->name('rekap.admin');
Route::get('/admin/rekap/cetak', [RekapController::class, 'cetak'])->name('rekap.admin.cetak');
