<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Konsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DosenMahasiswaController extends Controller
{
    public function index()
    {
        $dosenId = Auth::user()->dosen_id ?? 1; 

        // Mengambil data mahasiswa beserta konsultasi terbarunya
        $mahasiswa = Mahasiswa::with(['konsultasi' => function($query) {
            $query->latest();
        }])->where('dosen_id', $dosenId)->paginate(10);

        return view('dosen.mahasiswa.index', compact('mahasiswa'));
    }

    public function create()
    {
        return view('dosen.mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'          => 'required|unique:mahasiswa,nim',
            'nama'         => 'required|string|max:255',
            'jurusan'      => 'required|string',
            'angkatan'     => 'required|numeric',
            'tanggal_temu' => 'nullable|date',
            'jam_temu'     => 'nullable',
        ]);

        // 1. Simpan Data Mahasiswa
        $mahasiswa = Mahasiswa::create([
            'nim'      => $request->nim,
            'nama'     => $request->nama,
            'jurusan'  => $request->jurusan,
            'angkatan' => $request->angkatan,
            'dosen_id' => Auth::user()->dosen_id ?? 1,
        ]);

        // 2. Simpan Jadwal Konsultasi (jika tanggal diisi)
        if ($request->filled('tanggal_temu')) {
            $jam = $request->filled('jam_temu') ? $request->jam_temu : '09:00';
            $jadwalTemu = $request->tanggal_temu . ' ' . $jam;

            Konsultasi::create([
                'mahasiswa_id'      => $mahasiswa->id,
                'topik'             => 'Konsultasi Perdana',
                'catatan_mahasiswa' => 'Jadwal konsultasi ditentukan oleh dosen.',
                'status'            => 'pending',
                'jadwal_temu'       => $jadwalTemu,
            ]);
        }

        return redirect()->route('dosen.mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function show($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('dosen.mahasiswa.show', compact('mahasiswa'));
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::with(['konsultasi' => function($q) {
            $q->latest();
        }])->findOrFail($id);

        return view('dosen.mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $request->validate([
            'nim'          => 'required|unique:mahasiswa,nim,' . $mahasiswa->id,
            'nama'         => 'required|string|max:255',
            'jurusan'      => 'required|string',
            'angkatan'     => 'required|numeric',
            'tanggal_temu' => 'nullable|date',
            'jam_temu'     => 'nullable',
        ]);

        // Update data mahasiswa
        $mahasiswa->update([
            'nim'      => $request->nim,
            'nama'     => $request->nama,
            'jurusan'  => $request->jurusan,
            'angkatan' => $request->angkatan,
        ]);

        // Update atau buat jadwal konsultasi baru jika tanggal diisi
        if ($request->filled('tanggal_temu')) {
            $jam = $request->filled('jam_temu') ? $request->jam_temu : '09:00';
            $jadwalTemu = $request->tanggal_temu . ' ' . $jam;

            $latestKonsultasi = $mahasiswa->konsultasi()->latest()->first();

            if ($latestKonsultasi) {
                $latestKonsultasi->update([
                    'jadwal_temu' => $jadwalTemu,
                ]);
            } else {
                Konsultasi::create([
                    'mahasiswa_id'      => $mahasiswa->id,
                    'topik'             => 'Konsultasi Perdana',
                    'catatan_mahasiswa' => 'Jadwal konsultasi ditentukan oleh dosen.',
                    'status'            => 'pending',
                    'jadwal_temu'       => $jadwalTemu,
                ]);
            }
        }

        return redirect()->route('dosen.mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return redirect()->route('dosen.mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}