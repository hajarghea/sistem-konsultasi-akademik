<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenKonsultasiController;

/*
|--------------------------------------------------------------------------
| API Routes - Mobile Application (Expo Go)
|--------------------------------------------------------------------------
*/

// Route GET data permintaan untuk aplikasi mobile
Route::get('/permintaan-konsultasi', [DosenKonsultasiController::class, 'apiIndex']);

// Route POST pengajuan dari Expo Go ke method storeApi
Route::post('/permintaan-konsultasi', [DosenKonsultasiController::class, 'storeApi']);