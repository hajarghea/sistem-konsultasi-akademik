<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    // Halaman Utama Profil Dosen
    public function index()
    {
        $user = Auth::user();

        // Mengambil data dinamis dari user login, dengan fallback jika data kolom belum terisi
        $dosen = (object) [
            'nama'            => $user->name ?? 'Budi Santoso, M.Kom.',
            'nip'             => $user->nip ?? '198503152010121003',
            'email'           => $user->email ?? 'budi,san@univ.ac.id',
            'no_hp'           => $user->no_hp ?? '081234567890',
            'program_studi'   => $user->program_studi ?? 'Teknik Informatika',
            'jabatan'         => $user->jabatan ?? 'Lektor Kepala',
            'ruangan'         => $user->ruangan ?? 'Gedung F, Ruang 203',
            'kuota_bimbingan' => $user->kuota_bimbingan ?? 15,
            'bio'             => $user->bio ?? 'Dosen Pembimbing Akademik & Peneliti di Bidang Kecerdasan Buatan dan Rekayasa Perangkat Lunak.',
        ];

        return view('admin.dosen.profil.index', compact('dosen'));
    }

    // Proses Update Profil
    public function update(Request $request)
    {
        // 1. Validasi seluruh input termasuk NIP & Program Studi
        $request->validate([
            'nama'          => 'required|string|max:255',
            'nip'           => 'required|string|max:50',
            'email'         => 'required|email|max:255',
            'no_hp'         => 'nullable|string|max:20',
            'program_studi' => 'required|string|max:255',
            'ruangan'       => 'nullable|string|max:255',
            'bio'           => 'nullable|string',
        ]);

        // 2. Simpan perubahan ke database user yang sedang login
        $user = Auth::user();

        if ($user) {
            $user->update([
                'name'          => $request->nama,
                'nip'           => $request->nip,
                'email'         => $request->email,
                'no_hp'         => $request->no_hp,
                'program_studi' => $request->program_studi,
                'ruangan'       => $request->ruangan,
                'bio'           => $request->bio,
            ]);
        }

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}