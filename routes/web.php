<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/barang', [BarangController::class, 'index'])->name('index');
Route::post('/barang/store', [BarangController::class, 'store'])->name('barang.store');
Route::put('/barang/update/{id}', [BarangController::class, 'update'])->name('barang.update');
Route::delete('/barang/destroy/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');