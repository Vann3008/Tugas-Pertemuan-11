<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PeminjamanController;

// API Penjualan
Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);

// API Peminjaman Perpustakaan
Route::get('/inner', [PeminjamanController::class, 'apiInner']);
Route::get('/left', [PeminjamanController::class, 'apiLeft']);
Route::get('/right', [PeminjamanController::class, 'apiRight']);
Route::get('/aktif', [PeminjamanController::class, 'apiAktif']);
Route::get('/jumlah', [PeminjamanController::class, 'apiJumlah']);