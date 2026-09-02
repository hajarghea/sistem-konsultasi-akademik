<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $dosen = Dosen::latest()->get();

        if ($dosen->isEmpty()) {
            $dosen = collect([
                (object)[
                    'id' => 1,
                    'nip' => '191817161514',
                    'nama' => 'Dr. Budi Santoso, M.Kom',
                    'email' => 'budi123@gmail.com',
                    'hari_bimbingan' => 'senin - rabu',
                    'jam_bimbingan' => '08.00 - 16.00',
                    'kuota_mahasiswa' => 10
                ]
            ]);
        }

        return view('data-dosen.index', compact('dosen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'nama' => 'required',
            'email' => 'required|email',
            'hari_bimbingan' => 'required',
            'jam_bimbingan' => 'required',
            'kuota_mahasiswa' => 'required|numeric',
        ]);

        Dosen::create([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'email' => $request->email,
            'hari_bimbingan' => $request->hari_bimbingan,
            'jam_bimbingan' => $request->jam_bimbingan,
            'kuota_mahasiswa' => $request->kuota_mahasiswa,
        ]);

        return redirect()->back()->with('success', 'Data Dosen berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $dosen = Dosen::find($id);
        if ($dosen) {
            $dosen->delete();
        }

        return redirect()->back()->with('success', 'Data Dosen berhasil dihapus!');
    }
}