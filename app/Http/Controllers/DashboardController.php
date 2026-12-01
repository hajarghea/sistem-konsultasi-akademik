<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung data statistik (Mendukung variasi penulisan status dari Mobile App & Web)
        $menunggu      = Konsultasi::whereIn('status', ['menunggu', 'pending', 'Menunggu Konfirmasi'])->count();
        $hariIni       = Konsultasi::whereDate('tanggal', today())->count();
        $selesai       = Konsultasi::whereIn('status', ['selesai', 'disetujui', 'approved'])->count();

        // Variabel alias untuk mendukung Blade view versi lama/baru
        $totalMenunggu = $menunggu;
        $totalHariIni  = $hariIni;
        $totalSelesai  = $selesai;

        // Ambil 5 permintaan konsultasi terbaru
        $konsultasiTerbaru = Konsultasi::latest()
            ->take(5)
            ->get();

        // Ambil jadwal konsultasi mendatπang (Mendukung status dari Mobile App)
        $jadwalMendatang = Konsultasi::whereDate('tanggal', '>=', today())
            ->whereIn('status', ['disetujui', 'pending', 'menunggu', 'Menunggu Konfirmasi', 'dijadwalkan'])
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->take(5)
            ->get();`

        // Alias agar selaras dengan $jadwalPengingat di Blade
        $jadwalPengingat = $jadwalMendatang;

        return view('dosen.dashboard', compact(
            'menunggu', 
            'hariIni', 
            'selesai', 
            'totalMenunggu',
            'totalHariIni',
            'totalSelesai',
            'konsultasiTerbaru', 
            'jadwalMendatang',
            'jadwalPengingat'
        ));
    }
}