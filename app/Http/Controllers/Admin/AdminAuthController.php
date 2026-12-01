<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Konsultasi;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))
                             ->with('success', 'Selamat datang kembali!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak cocok.',
        ])->onlyInput('email');
    }

    public function dashboard()
    {
        // Ambil data jadwal terdekat dari database
        $jadwalPengingat = Konsultasi::whereIn('status', ['dijadwalkan', 'disetujui'])
                            ->orderBy('tanggal', 'asc')
                            ->orderBy('jam_mulai', 'asc')
                            ->take(5)
                            ->get();

        // Hitung statistik ringkasan
        $totalMenunggu = Konsultasi::whereIn('status', ['menunggu', 'Menunggu Konfirmasi'])->count();
        $totalHariIni  = Konsultasi::whereIn('status', ['dijadwalkan', 'disetujui'])
                            ->whereDate('tanggal', now()->toDateString())
                            ->count();
        $totalSelesai  = Konsultasi::where('status', 'selesai')->count();

        return view('dashboard', compact('jadwalPengingat', 'totalMenunggu', 'totalHariIni', 'totalSelesai'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Berhasil keluar sistem.');
    }
}