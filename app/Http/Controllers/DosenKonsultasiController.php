<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use Illuminate\Http\Request;

class DosenKonsultasiController extends Controller
{
    // Menampilkan daftar pengajuan konsultasi di Web Dosen
    public function index()
    {
        $konsultasi = Konsultasi::orderBy('created_at', 'desc')->get();
        

        return view('admin.dosen.permintaan.index', compact('konsultasi')); 
    }

    // Menerima pengajuan dari Expo Go (POST API)
    public function storeApi(Request $request)
    {
        $request->validate([
            'nama_mahasiswa' => 'required|string',
            'nim'            => 'required|string',
            'program_studi'  => 'required|string',
            'topik'          => 'required|string',
        ]);

        $konsultasi = Konsultasi::create([
            'nama_mahasiswa' => $request->nama_mahasiswa,
            'nim'            => $request->nim,
            'program_studi'  => $request->program_studi,
            'semester'       => $request->semester ?? 6,
            'dosen_nama'     => $request->dosen_nama ?? null,
            'nip'            => $request->nip ?? null,
            'topik'          => $request->topik,
            'keluhan'        => $request->keluhan ?? '-',
            'status'         => $request->status ?? 'Menunggu Konfirmasi',
            'tanggal'        => $request->tanggal ?? now()->format('Y-m-d'),
            'jam_mulai'      => $request->jam_mulai ?? $request->jam ?? '10:00',
            'jam_selesai'    => $request->jam_selesai ?? '12:00',
            'metode'         => $request->metode ?? 'Offline',
            'lokasi'         => $request->lokasi ?? 'Ruang Dosen',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Permintaan konsultasi berhasil dikirim ke database',
            'data'    => $konsultasi
        ], 201);
    }

    // Menerima jadwal dari Web Dosen
    public function updateJadwal(Request $request, $id)
    {
        $request->validate([
            'tanggal'     => 'required|date',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required',
        ]);

        $konsultasi = Konsultasi::findOrFail($id);
        $konsultasi->update([
            'tanggal'       => $request->tanggal,
            'jam_mulai'     => $request->jam_mulai,
            'jam_selesai'   => $request->jam_selesai,
            'metode'        => $request->metode ?? 'Tatap Muka',
            'lokasi'        => $request->lokasi ?? 'Ruang Dosen',
            'catatan_dosen' => $request->catatan_dosen,
            'status'        => 'dijadwalkan',
        ]);

        return redirect()->back()->with('success', 'Jadwal konsultasi berhasil dikonfirmasi!');
    }

    // Memproses penolakan bimbingan
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan_dosen' => 'required|string',
        ]);

        $konsultasi = Konsultasi::findOrFail($id);
        $konsultasi->update([
            'catatan_dosen' => $request->catatan_dosen,
            'status'        => 'ditolak',
        ]);

        return redirect()->back()->with('success', 'Permintaan konsultasi telah ditolak.');
    }
}