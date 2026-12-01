<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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
            'foto'            => $user->foto ?? null,
        ];

        return view('admin.dosen.profil.index', compact('dosen'));
    }

    // Proses Update Profil
    public function update(Request $request)
    {
        // 1. Validasi seluruh input termasuk foto
        $request->validate([
            'nama'          => 'required|string|max:255',
            'nip'           => 'required|string|max:50',
            'email'         => 'required|email|max:255',
            'no_hp'         => 'nullable|string|max:20',
            'program_studi' => 'required|string|max:255',
            'ruangan'       => 'nullable|string|max:255',
            'bio'           => 'nullable|string',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();

        if ($user) {
            $dataToUpdate = [
                'name'          => $request->nama,
                'nip'           => $request->nip,
                'email'         => $request->email,
                'no_hp'         => $request->no_hp,
                'program_studi' => $request->program_studi,
                'ruangan'       => $request->ruangan,
                'bio'           => $request->bio,
            ];

            // 2. Cek jika ada unggahan foto baru
            if ($request->hasFile('foto')) {
                // Hapus foto lama jika ada di storage
                if ($user->foto && Storage::exists('public/' . $user->foto)) {
                    Storage::delete('public/' . $user->foto);
                }

                // Simpan foto baru ke folder storage/app/public/profil-dosen
                $path = $request->file('foto')->store('profil-dosen', 'public');
                $dataToUpdate['foto'] = $path;
            }

            // 3. Simpan perubahan ke database
            $user->update($dataToUpdate);
        }

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}