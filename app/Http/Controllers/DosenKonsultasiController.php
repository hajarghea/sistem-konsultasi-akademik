<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use Illuminate\Http\Request;

class DosenKonsultasiController extends Controller
{
    // =========================================================
    // MENAMPILKAN DAFTAR PENGAJUAN KONSULTASI DI WEB DOSEN
    // =========================================================
    public function index()
    {
        $konsultasi = Konsultasi::whereIn('status', [
            'menunggu', 
            'pending', 
            'Menunggu Konfirmasi',
            'menunggu konfirmasi',
            'Menunggu Response'
        ])
        ->orderBy('created_at', 'desc')
        ->get();

        return view(
            'admin.dosen.permintaan.index',
            compact('konsultasi')
        );
    }


    // =========================================================
    // API - MENGAMBIL DAFTAR KONSULTASI UNTUK EXPO GO
    // =========================================================
    public function apiIndex()
    {
        $konsultasi = Konsultasi::orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar konsultasi berhasil diambil',
            'data'    => $konsultasi
        ], 200);
    }


    // =========================================================
    // API - MENERIMA PERMINTAAN KONSULTASI DARI EXPO GO
    // =========================================================
    public function storeApi(Request $request)
    {
        $request->validate([
            'nama_mahasiswa' => 'required|string',
            'nim'            => 'required|string',
            'program_studi'  => 'required|string',
            'topik'          => 'required|string',
        ]);

        // 🟢 PERBAIKAN FORMAT WAKTU: Ubah koma (,) menjadi titik dua (:) agar MySQL tipe TIME tidak error
        $rawJamMulai   = $request->jam_mulai ?? $request->jam ?? '10:00';
        $rawJamSelesai = $request->jam_selesai ?? '12:00';

        $jamMulai   = str_replace(',', ':', $rawJamMulai);
        $jamSelesai = str_replace(',', ':', $rawJamSelesai);

        $konsultasi = Konsultasi::create([
            'nama_mahasiswa' => $request->nama_mahasiswa,
            'nim'            => $request->nim,
            'program_studi'  => $request->program_studi,
            'semester'       => $request->semester ?? 3,

            'dosen_nama'     => $request->dosen_nama ?? null,
            'nip'            => $request->nip ?? null,

            'topik'          => $request->topik,
            'keluhan'        => $request->keluhan ?? '-',

            'status'         => $request->status ?? 'Menunggu Konfirmasi',

            'tanggal'        => $request->tanggal ?? $request->tanggal_konsultasi ?? now()->format('Y-m-d'),

            // 🟢 GUNAKAN VARIABEL YANG SUDAH DISTERILKAN HASIL CLEANING FORMAT KOMA
            'jam_mulai'      => $jamMulai,

            'jam_selesai'    => $jamSelesai,

            'metode'         => $request->metode ?? 'Tatap Muka',

            'lokasi'         => $request->lokasi ?? 'Ruang Dosen',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Permintaan konsultasi berhasil dikirim ke database',
            'data'    => $konsultasi
        ], 201);
    }


    // =========================================================
    // API - MENYELESAIKAN KONSULTASI DARI EXPO GO
    // =========================================================
    public function selesaiApi($id)
    {
        try {
            $konsultasi = Konsultasi::find($id);

            if (!$konsultasi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data konsultasi tidak ditemukan.'
                ], 404);
            }

            $konsultasi->update([
                'status' => 'selesai'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Konsultasi berhasil diselesaikan!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status: ' . $e->getMessage()
            ], 500);
        }
    }


    // =========================================================
    // TERIMA LANGSUNG PERMINTAAN KONSULTASI (SESUAI JADWAL AWAL)
    // =========================================================
    public function terima($id)
    {
        $konsultasi = Konsultasi::findOrFail($id);

        $konsultasi->update([
            'status' => 'disetujui',
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Permintaan konsultasi berhasil disetujui sesuai jadwal!'
            );
    }


    // =========================================================
    // UPDATE / RESCHEDULE
    // MENERIMA DAN MENGATUR ULANG JADWAL DARI WEB DOSEN
    // =========================================================
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_konsultasi' => 'nullable|date',
            'tanggal'            => 'nullable|date',

            'jam_mulai'          => 'required',
            'jam_selesai'        => 'required',

            'metode'             => 'required',

            'lokasi_link'        => 'nullable|string',
            'lokasi'             => 'nullable|string',

            'catatan'            => 'nullable|string',
            'catatan_dosen'      => 'nullable|string',
        ]);

        $konsultasi = Konsultasi::findOrFail($id);

        $tanggal = $request->tanggal_konsultasi ?? $request->tanggal;
        $lokasi = $request->lokasi_link ?? $request->lokasi;
        $catatan = $request->catatan ?? $request->catatan_dosen;

        $konsultasi->update([
            'tanggal'       => $tanggal,
            'jam_mulai'     => str_replace(',', ':', $request->jam_mulai),
            'jam_selesai'   => str_replace(',', ':', $request->jam_selesai),
            'metode'        => $request->metode,
            'lokasi'        => $lokasi,
            'catatan_dosen' => $catatan,
            'status'        => 'reschedule',
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Jadwal konsultasi berhasil di-reschedule dan diperbarui!'
            );
    }


    // =========================================================
    // MENERIMA JADWAL DENGAN METHOD LAMA
    // =========================================================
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
            'jam_mulai'     => str_replace(',', ':', $request->jam_mulai),
            'jam_selesai'   => str_replace(',', ':', $request->jam_selesai),
            'metode'        => $request->metode ?? 'Tatap Muka',
            'lokasi'        => $request->lokasi ?? 'Ruang Dosen',
            'catatan_dosen' => $request->catatan_dosen,
            'status'        => 'dijadwalkan',
        ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'Jadwal konsultasi berhasil dikonfirmasi!'
            );
    }


    // =========================================================
    // MENOLAK PERMINTAAN KONSULTASI
    // =========================================================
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

        return redirect()
            ->back()
            ->with(
                'success',
                'Permintaan konsultasi telah ditolak.'
            );
    }


    // =========================================================
    // MENGHAPUS DATA KONSULTASI
    // =========================================================
    public function destroy($id)
    {
        $konsultasi = Konsultasi::findOrFail($id);
        $konsultasi->delete();

        return redirect()
            ->back()
            ->with(
                'success',
                'Data konsultasi berhasil dihapus!'
            );
    }
}