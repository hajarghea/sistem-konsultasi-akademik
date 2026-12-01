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


// ==========================================================
// HALAMAN UTAMA
// ==========================================================

// Redirect halaman utama ke halaman login
Route::get('/', function () {
    return redirect()->route('admin.login');
});


// ==========================================================
// AUTH ADMIN / DOSEN
// ==========================================================

// Halaman login
Route::get(
    '/admin/login',
    [AdminAuthController::class, 'showLoginForm']
)->name('admin.login');

// Proses login
Route::post(
    '/admin/login',
    [AdminAuthController::class, 'login']
);

// Logout
Route::post(
    '/admin/logout',
    [AdminAuthController::class, 'logout']
)->name('admin.logout');


// ==========================================================
// DASHBOARD
// ==========================================================

Route::get(
    '/dashboard',
    [AdminAuthController::class, 'dashboard']
)->name('dashboard');


// ==========================================================
// PERMINTAAN KONSULTASI
// ==========================================================

// Menampilkan daftar permintaan konsultasi
Route::get(
    '/permintaan-konsultasi',
    [KonsultasiController::class, 'index']
)->name('permintaan.index');


// Menyimpan permintaan konsultasi baru
Route::post(
    '/permintaan-konsultasi',
    [KonsultasiController::class, 'store']
)->name('permintaan.store');


// ==========================================================
// KONFIRMASI TERIMA & RESCHEDULE JADWAL
// ==========================================================

// Tombol: "✔ Konfirmasi Terima" 
// Menerima langsung dan mengarahkan otomatis ke Laman Jadwal
Route::post(
    '/permintaan-konsultasi/{id}/terima',
    [KonsultasiController::class, 'terima']
)->name('permintaan.terima');


// Tombol: "📅 Terima & Reschedule" / "Simpan Jadwal Baru"
Route::post(
    '/permintaan-konsultasi/{id}/jadwal',
    [KonsultasiController::class, 'updateJadwal']
)->name('permintaan.jadwal');


// ==========================================================
// TOLAK PERMINTAAN KONSULTASI
// ==========================================================

// Tombol: "Tolak dengan Catatan"
Route::post(
    '/permintaan-konsultasi/{id}/tolak',
    [KonsultasiController::class, 'tolak']
)->name('permintaan.tolak');


// ==========================================================
// JADWAL KONSULTASI
// ==========================================================

Route::get(
    '/jadwal-konsultasi',
    [KonsultasiController::class, 'jadwal']
)->name('jadwal.index');


// ==========================================================
// MAHASISWA BIMBINGAN
// ==========================================================

Route::get(
    '/mahasiswa-bimbingan',
    [KonsultasiController::class, 'mahasiswa']
)->name('dosen.mahasiswa');


// ==========================================================
// RIWAYAT KONSULTASI
// ==========================================================

Route::get(
    '/riwayat-konsultasi',
    [KonsultasiController::class, 'riwayat']
)->name('riwayat.index');


// Simpan hasil konsultasi (Bisa menerima POST maupun PUT)
Route::match(
    ['post', 'put'],
    '/riwayat-konsultasi/{id}/simpan',
    [KonsultasiController::class, 'updateHasil']
)->name('riwayat.simpan');


// ==========================================================
// PROFIL DOSEN
// ==========================================================

// Menampilkan profil
Route::get(
    '/profil',
    [ProfilController::class, 'index']
)->name('profil.index');


// Update profil
Route::post(
    '/profil/update',
    [ProfilController::class, 'update']
)->name('profil.update');