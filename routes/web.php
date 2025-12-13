<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PemasokController;
use App\Http\Controllers\BarangMasukController;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('users', UserController::class);

Route::get('get-barang', [BarangController::class, 'getBarang'])->name('get.barang');
Route::resource('barang', BarangController::class);

Route::get('get-pemasok', [PemasokController::class, 'getPemasok'])->name('get.pemasok');
Route::resource('pemasok', PemasokController::class);

Route::resource('barang-masuk', BarangMasukController::class);
Route::get('get-barang-masuk', [BarangMasukController::class, 'getBarangMasuk'])->name('get.barang-masuk');
Route::get('print-barang-masuk', [BarangMasukController::class, 'printPdf'])->name('barang-masuk.print-pdf');
Route::get('print-barang-masuk-excel', [BarangMasukController::class, 'printExcel'])->name('barang-masuk.print-excel');

Route::get('print-barang-masuk-doc', [BarangMasukController::class, 'printDoc'])->name('barang-masuk.print-doc');

