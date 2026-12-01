<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LogoutController::class, 'logout']);

Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'admin']);

    //routing crud Barang
    Route::get('/admin/barang', [AdminController::class, 'barang']);
    Route::get('/admin/barang/tambah', [AdminController::class, 'tambah_barang']);
    Route::get('/admin/barang/edit/{id}', [AdminController::class, 'edit_barang']);
    Route::get('/admin/barang/delete/{id}', [AdminController::class, 'delete_barang']);
    Route::post('/admin/barang/simpan', [AdminController::class, 'simpan_barang']);
    Route::post('/admin/barang/update/{id}', [AdminController::class, 'update_barang']);

    Route::get('/admin/laporan', [LaporanController::class, 'index']);
    Route::get('/admin/laporan/barang', [LaporanController::class, 'cetak_barang']);
});
