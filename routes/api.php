<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenKonsultasiController; // 🟢 UBAH KE DosenKonsultasiController
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes - Mobile Application (Expo Go)
|--------------------------------------------------------------------------
*/

// Route Login untuk Expo Go
Route::post('/login', function (Request $request) {
    return response()->json([
        'success' => true,
        'message' => 'Login berhasil',
        'data'    => [
            'nim'  => $request->nim,
            'nama' => 'Mahasiswa'
        ]
    ], 200);
});

// 🟢 PERAIBKAN: Arahkan semua endpoint ke DosenKonsultasiController
Route::get('/permintaan-konsultasi', [DosenKonsultasiController::class, 'apiIndex']);

Route::post('/permintaan-konsultasi', [DosenKonsultasiController::class, 'storeApi']);

Route::post('/permintaan-konsultasi/{id}/selesai', [DosenKonsultasiController::class, 'selesaiApi']);