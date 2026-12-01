<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KonsultasiController extends Controller
{
    // Helper privat untuk memperbarui status konsultasi yang sudah melewati waktunya
    private function autoUpdateStatusSelesai()
    {
        $sekarang = Carbon::now('Asia/Jakarta');
        $tanggalSekarang = $sekarang->format('Y-m-d');
        $jamSekarang = $sekarang->format('H:i:s');

        Konsultasi::whereIn('status', ['dijadwalkan', 'disetujui', 'approved', 'reschedule'])
            ->where(function ($nestedQuery) use ($tanggalSekarang, $jamSekarang) {
                $nestedQuery->where('tanggal', '<', $tanggalSekarang)
                    ->orWhere(function ($q) use ($tanggalSekarang, $jamSekarang) {
                        $q->where('tanggal', '=', $tanggalSekarang)
                          ->whereNotNull('jam_selesai')
                          ->where('jam_selesai', '<=', $jamSekarang);
                    });
            })
            ->update(['status' => 'selesai']);
    }

    // ==========================================
    // API UNTUK APLIKASI MOBILE (REACT NATIVE)
    // ==========================================

    // 1. GET ALL KONSULTASI (FOR MOBILE)
    public function apiIndex()
    {
        $this->autoUpdateStatusSelesai();

        $data = Konsultasi::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Data konsultasi berhasil diambil',
            'data'    => $data
        ], 200);
    }

    // 2. STORE KONSULTASI BARU (FROM MOBILE)
    public function storeApi(Request $request)
    {
        $request->validate([
            'topik'   => 'required',
            'keluhan' => 'nullable',
        ]);

        $user = auth()->user() ?? $request->user();

        $konsultasi = Konsultasi::create([
            'nama_mahasiswa' => $user->name ?? $request->nama_mahasiswa ?? 'Mahasiswa',
            'nim'            => $user->nim ?? $request->nim ?? '12345',
            'program_studi'  => $user->program_studi ?? $request->program_studi ?? 'Teknik Informatika',
            'semester'       => $user->semester ?? $request->semester ?? 4,
            'topik'          => $request->topik,
            'keluhan'        => $request->keluhan ?? '-',
            'status'         => 'menunggu konfirmasi',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Permintaan bimbingan berhasil diajukan',
            'data'    => $konsultasi
        ], 201);
    }

    // 3. SET SELESAI KONSULTASI (FROM MOBILE BUTTON "YA, SELESAI")
    public function selesaiApi($id)
    {
        try {
            $item = Konsultasi::find($id);

            if (!$item) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data konsultasi tidak ditemukan.'
                ], 404);
            }

            $item->status = 'selesai';
            $item->save();

            return response()->json([
                'success' => true,
                'message' => 'Konsultasi berhasil diselesaikan!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status: ' . $e->getMessage()
            ], 500);
        }
    }


    // ==========================================
    // ROUTE VIEW & PROSES WEB ADMIN (DOSEN)
    // ==========================================

    public function index()
    {
        $this->autoUpdateStatusSelesai();

        $konsultasi = Konsultasi::whereIn('status', [
            'menunggu', 
            'pending', 
            'Menunggu Konfirmasi', 
            'menunggu konfirmasi',
            'Menunggu Response'
        ])
        ->latest()
        ->get();

        return view('admin.dosen.permintaan.index', compact('konsultasi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'topik'   => 'required',
            'keluhan' => 'nullable',
        ]);

        $user = auth()->user() ?? $request->user();

        Konsultasi::create([
            'nama_mahasiswa' => $user->name ?? $request->nama_mahasiswa,
            'nim'            => $user->nim ?? $request->nim,
            'program_studi'  => $user->program_studi ?? $request->program_studi ?? 'Teknik Informatika',
            'semester'       => $user->semester ?? $request->semester ?? 4,
            'topik'          => $request->topik,
            'keluhan'        => $request->keluhan ?? '-',
            'status'         => 'menunggu konfirmasi',
        ]);

        return redirect()->back()->with('success', 'Permintaan bimbingan baru berhasil diajukan!');
    }

    public function jadwal()
    {
        $this->autoUpdateStatusSelesai();

        $jadwal = Konsultasi::whereIn('status', ['dijadwalkan', 'disetujui', 'approved', 'reschedule'])
                    ->orderBy('tanggal', 'asc')
                    ->orderBy('jam_mulai', 'asc')
                    ->get();

        return view('admin.dosen.jadwal.index', compact('jadwal'));
    }

    public function terima($id)
    {
        $item = Konsultasi::find($id);

        if (!$item) {
            return redirect()->back()->with('error', 'Data bimbingan tidak ditemukan.');
        }

        $item->status = 'dijadwalkan';

        if (!$item->tanggal) {
            $item->tanggal = Carbon::now('Asia/Jakarta')->addDay()->format('Y-m-d');
            $item->jam_mulai = '09:00';
            $item->jam_selesai = '10:00';
            $item->metode = 'Tatap Muka';
            $item->lokasi = 'Ruang Dosen';
        }

        $item->save();

        return redirect()->route('jadwal.index')->with('success', 'Permintaan bimbingan berhasil disetujui dan masuk ke Jadwal!');
    }

    public function updateJadwal(Request $request, $id)
    {
        $request->validate([
            'tanggal'     => 'required',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required',
            'metode'      => 'required',
            'lokasi'      => 'required',
        ]);

        $item = Konsultasi::find($id);

        if (!$item) {
            return redirect()->back()->with('error', 'Data konsultasi tidak ditemukan.');
        }

        $item->status = 'dijadwalkan';
        $item->tanggal = $request->tanggal;
        $item->jam_mulai = $request->jam_mulai;
        $item->jam_selesai = $request->jam_selesai;
        $item->metode = $request->metode;
        $item->lokasi = $request->lokasi;
        $item->catatan_dosen = $request->catatan_dosen;
        $item->save();

        return redirect()->route('jadwal.index')->with('success', 'Permintaan diterima! Jadwal baru berhasil disimpan.');
    }

    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan_dosen' => 'required',
        ]);

        $item = Konsultasi::find($id);

        if (!$item) {
            return redirect()->back()->with('error', 'Data konsultasi tidak ditemukan.');
        }

        $item->status = 'ditolak';
        $item->catatan_dosen = $request->catatan_dosen;
        $item->save();

        return redirect()->back()->with('success', 'Permintaan bimbingan telah ditolak.');
    }

    public function mahasiswa(Request $request)
    {
        $dataMahasiswa = Konsultasi::select('nama_mahasiswa', 'nim', 'program_studi', 'semester')
                        ->distinct()
                        ->get()
                        ->map(function ($item) {
                            $totalBimbingan = Konsultasi::where('nama_mahasiswa', $item->nama_mahasiswa)->count();
                            $terakhir = Konsultasi::where('nama_mahasiswa', $item->nama_mahasiswa)
                                                 ->orderBy('tanggal', 'desc')
                                                 ->first();

                            return (object)[
                                'nama'                => $item->nama_mahasiswa,
                                'nim'                 => $item->nim ?? '-',
                                'prodi'               => $item->program_studi ?? 'Informatika',
                                'semester'            => 'Semester ' . ($item->semester ?? 4),
                                'jumlah_bimbingan'   => $totalBimbingan . 'x Pertemuan',
                                'konsultasi_terakhir' => $terakhir && $terakhir->tanggal ? $terakhir->tanggal : 'Baru Mengajukan',
                            ];
                        });

        if ($request->has('q') && !empty($request->q)) {
            $search = strtolower($request->q);
            $dataMahasiswa = $dataMahasiswa->filter(function ($item) use ($search) {
                return str_contains(strtolower($item->nama), $search) || str_contains($item->nim, $search);
            });
        }

        return view('admin.dosen.mahasiswa.index', compact('dataMahasiswa'));
    }

    public function riwayat()
    {
        $this->autoUpdateStatusSelesai();

        $riwayat = Konsultasi::whereIn('status', ['selesai', 'ditolak'])
                    ->orderBy('tanggal', 'desc')
                    ->get();

        return view('admin.dosen.riwayat.index', compact('riwayat'));
    }

    public function updateHasil(Request $request, $id)
    {
        $request->validate([
            'catatan_dosen' => 'nullable|string',
            'tindak_lanjut' => 'nullable|string',
        ]);

        $item = Konsultasi::findOrFail($id);

        $item->catatan_dosen = $request->catatan_dosen;
        $item->tindak_lanjut = $request->tindak_lanjut;

        if (strtolower($item->status ?? '') !== 'ditolak') {
            $item->status = 'selesai';
        }

        $item->save();

        return redirect()->back()->with('success', 'Hasil dan catatan bimbingan berhasil disimpan!');
    }
}