<?php

use App\Http\Controllers\DosenController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;

Route::get('/mhs', [MahasiswaController::class, 'mhs']);
Route::get('/halaman-dosen', [MahasiswaController::class, 'dosen']);

Route::get('/matakuliah', [MatakuliahController::class, 'index']);

Route::get('/', [DosenController::class, 'home'])->name("home");
Route::get('/input', [DosenController::class, 'input'])->name("input");
Route::post('/simpanData', [DosenController::class, 'simpanData'])->name("simpanData");
Route::delete('/hapusData/{id}', [DosenController::class, 'hapusData'])->name("hapusData");
Route::get('/isidatadosen/{id}/edit', [DosenController::class, 'edit'])->name('isidatadosen.edit');

// Route untuk menyimpan perubahan data update
Route::put('/isidatadosen/{id}', [DosenController::class, 'updateData'])->name('isidatadosen.updateData');



