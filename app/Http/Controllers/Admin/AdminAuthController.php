<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Konsultasi; // 🟢 Ditambahkan untuk mengambil data dashboard

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        // 🟢 Jika user sudah login, langsung lempar ke Halaman Dashboard Utama
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        // Jika belum login, tampilkan laman login admin
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // 🟢 Arahkan ke Dashboard Utama (wireframe sidebar) setelah berhasil login
            return redirect()->intended(route('dashboard'))
                             ->with('success', 'Selamat datang kembali!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak cocok.',
        ])->onlyInput('email');
    }

    /**
     * 🟢 DITAMBAHKAN: Menampilkan Halaman Dashboard beserta Statistik & Pengingat Jadwal
     */
    public function dashboard()
    {
        // Ambil data jadwal mendesak / terdekat murni dari database
        $jadwalPengingat = Konsultasi::whereIn('status', ['dijadwalkan', 'disetujui'])
                            ->orderBy('tanggal', 'asc')
                            ->orderBy('jam_mulai', 'asc')
                            ->take(5)
                            ->get();

        // Hitung statistik ringkasan murni dari database
        $totalMenunggu = Konsultasi::whereIn('status', ['menunggu', 'Menunggu Konfirmasi'])->count();
        $totalHariIni  = Konsultasi::whereIn('status', ['dijadwalkan', 'disetujui'])->whereDate('tanggal', date('Y-m-d'))->count();
        $totalSelesai  = Konsultasi::where('status', 'selesai')->count();

        return view('dashboard', compact('jadwalPengingat', 'totalMenunggu', 'totalHariIni', 'totalSelesai'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // 🟢 Kembali ke Laman Login Admin setelah logout
        return redirect()->route('admin.login')->with('success', 'Berhasil keluar sistem.');
    }
}