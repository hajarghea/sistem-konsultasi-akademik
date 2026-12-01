<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Konsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DosenMahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $dosenId = Auth::user()->dosen_id ?? 1; 

        $query = Mahasiswa::with(['konsultasi' => function($q) {
            $q->latest();
        }])->where('dosen_id', $dosenId);

        // Fitur Pencarian berdasarkan nama atau NIM
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('nim', 'like', "%{$q}%");
            });
        }

        $mahasiswaList = $query->paginate(10);

        // Transformasi data agar sesuai dengan atribut yang digunakan pada Blade View
        $dataMahasiswa = $mahasiswaList->through(function ($mhs) {
            $konsultasiTerakhir = $mhs->konsultasi->first();
            
            return (object) [
                'id'                 => $mhs->id,
                'nama'               => $mhs->nama,
                'nim'                => $mhs->nim,
                'foto'               => $mhs->foto ?? null, // Mengambil kolom foto dari database
                'prodi'              => $mhs->jurusan ?? $mhs->prodi ?? 'Sistem Informasi',
                'semester'           => $mhs->semester ? 'Semester ' . $mhs->semester : 'Semester 4',
                'jumlah_bimbingan'   => $mhs->konsultasi->count() . 'x Pertemuan',
                'konsultasi_terakhir'=> $konsultasiTerakhir && $konsultasiTerakhir->jadwal_temu 
                                        ? $konsultasiTerakhir->jadwal_temu 
                                        : 'Belum Ada',
            ];
        });

        return view('dosen.mahasiswa.index', compact('dataMahasiswa'));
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
            'foto'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('mahasiswa', 'public');
        }

        // 1. Simpan Data Mahasiswa
        $mahasiswa = Mahasiswa::create([
            'nim'      => $request->nim,
            'nama'     => $request->nama,
            'jurusan'  => $request->jurusan,
            'angkatan' => $request->angkatan,
            'foto'     => $fotoPath,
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
            'foto'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $dataUpdate = [
            'nim'      => $request->nim,
            'nama'     => $request->nama,
            'jurusan'  => $request->jurusan,
            'angkatan' => $request->angkatan,
        ];

        if ($request->hasFile('foto')) {
            $dataUpdate['foto'] = $request->file('foto')->store('mahasiswa', 'public');
        }

        // Update data mahasiswa
        $mahasiswa->update($dataUpdate);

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