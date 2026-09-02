<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\DosenKonsultasiController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\ProfilController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Bimbingan Akademik
|--------------------------------------------------------------------------
*/

// Redirect Halaman Utama ke Login
Route::get('/', function () {
    return redirect()->route('admin.login');
});

// ==========================================
// ROUTE AUTH ADMIN & DASHBOARD
// ==========================================
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Route Dashboard (Memanggil method dashboard di AdminAuthController)
Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])->name('dashboard');

// ==========================================
// ROUTE PERMINTAAN KONSULTASI & JADWAL
// (Menggunakan DosenKonsultasiController agar sinkron dengan API Expo Go)
// ==========================================
Route::get('/permintaan-konsultasi', [DosenKonsultasiController::class, 'index'])->name('permintaan.index');
Route::post('/permintaan-konsultasi', [DosenKonsultasiController::class, 'storeApi'])->name('permintaan.store');
Route::post('/permintaan-konsultasi/{id}/jadwal', [DosenKonsultasiController::class, 'update'])->name('permintaan.jadwal');
Route::post('/permintaan-konsultasi/{id}/tolak', [DosenKonsultasiController::class, 'update'])->name('permintaan.tolak');

// Route Jadwal Konsultasi
Route::get('/jadwal-konsultasi', [KonsultasiController::class, 'jadwal'])->name('jadwal.index');

// Route Mahasiswa Bimbingan
Route::get('/mahasiswa-bimbingan', [KonsultasiController::class, 'mahasiswa'])->name('dosen.mahasiswa');

// ==========================================
// ROUTE RIWAYAT KONSULTASI
// ==========================================
Route::get('/riwayat-konsultasi', [KonsultasiController::class, 'riwayat'])->name('riwayat.index');

// Menggunakan match agar menerima method POST maupun PUT sekaligus dari modal
Route::match(['post', 'put'], '/riwayat-konsultasi/{id}/simpan', [KonsultasiController::class, 'updateHasil'])->name('riwayat.simpan');

// ==========================================
// ROUTE PROFIL DOSEN
// ==========================================
Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
Route::post('/profil/update', [ProfilController::class, 'update'])->name('profil.update');