<?php

use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\KunjunganController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/siswa');
Route::resource('siswa', SiswaController::class)->except('show');
Route::resource('obat', ObatController::class)->except('show');
Route::resource('kunjungan', KunjunganController::class)->except('show');
