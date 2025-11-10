<?php

use App\Http\Controllers\BukuTamuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('biodata');
});
Route::get('/biodata', function () {
    return view('biodata');
});
Route::get('/kelas', function () {
    return view('kelas');
});
Route::get('/aplikasi', function () {
    return view('aplikasi');
});
Route::get('/organisasi', function () {
    return view('organisasi');
});
Route::get('/tamu', [BukuTamuController::class, 'index'])->name('kunjungan');

Route::get('/kunjungan', function () {
    return view('kunjungan');
});
Route::post('/bukutamu', [BukuTamuController::class, 'store'])->name('bukutamu.store');
Route::post('/bukutamu', [BukuTamuController::class, 'destroy'])->name('bukutamu.destroy');
