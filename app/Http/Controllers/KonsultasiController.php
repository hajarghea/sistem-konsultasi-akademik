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
        // Gunakan timezone Asia/Jakarta agar akurat dengan jam lokal
        $sekarang = Carbon::now('Asia/Jakarta');
        $tanggalSekarang = $sekarang->format('Y-m-d');
        $jamSekarang = $sekarang->format('H:i:s');

        Konsultasi::where('status', 'dijadwalkan')
            ->where(function ($query) use ($tanggalSekarang, $jamSekarang) {
                // Tanggal bimbingan sudah lewat
                $query->where('tanggal', '<', $tanggalSekarang)
                    // Atau tanggal hari ini tetapi jam selesai sudah lewat
                    ->orWhere(function ($q) use ($tanggalSekarang, $jamSekarang) {
                        $q->where('tanggal', '=', $tanggalSekarang)
                          ->whereNotNull('jam_selesai')
                          ->where('jam_selesai', '<=', $jamSekarang);
                    });
            })
            ->update(['status' => 'selesai']);
    }

    // 1. HALAMAN PERMINTAAN KONSULTASI
    public function index()
    {
        // Otomatis update status bimbingan yang jam/tanggalnya sudah lewat
        $this->autoUpdateStatusSelesai();

        // Hanya tampilkan yang berstatus 'menunggu' (butuh aksi persetujuan dosen)
        $konsultasi = Konsultasi::where('status', 'menunggu')
            ->latest()
            ->get();

        // Data dummy cadangan jika tabel di database benar-benar kosong
        if ($konsultasi->isEmpty() && Konsultasi::count() == 0) {
            $konsultasi = collect([
                (object)[
                    'id' => 1,
                    'nama_mahasiswa' => 'Bunga Citra',
                    'nim' => '13131415',
                    'program_studi' => 'Sistem Informasi',
                    'semester' => 6,
                    'topik' => 'Bimbingan Seminar Proposal',
                    'keluhan' => 'Ingin berkonsultasi mengenai draf proposal skripsi.',
                    'status' => 'menunggu',
                    'tanggal' => null,
                    'jam_mulai' => null,
                    'jam_selesai' => null,
                    'metode' => null,
                    'lokasi' => null,
                    'catatan_dosen' => null
                ]
            ]);
        }

        return view('admin.dosen.permintaan.index', compact('konsultasi'));
    }

    // 2. PROSES SIMPAN PERMINTAAN KONSULTASI BARU
    public function store(Request $request)
    {
        $request->validate([
            'nama_mahasiswa' => 'required',
            'nim'            => 'required',
            'program_studi'  => 'required',
            'topik'          => 'required',
            'keluhan'        => 'nullable',
        ]);

        Konsultasi::create([
            'nama_mahasiswa' => $request->nama_mahasiswa,
            'nim'            => $request->nim,
            'program_studi'  => $request->program_studi,
            'semester'       => $request->semester ?? 4,
            'topik'          => $request->topik,
            'keluhan'        => $request->keluhan ?? '-',
            'status'         => 'menunggu',
        ]);

        return redirect()->back()->with('success', 'Permintaan bimbingan baru berhasil diajukan!');
    }

    // 3. HALAMAN JADWAL KONSULTASI
    public function jadwal()
    {
        // Jalankan pemeriksaan otomatis sebelum mengambil data
        $this->autoUpdateStatusSelesai();

        $jadwal = Konsultasi::whereIn('status', ['dijadwalkan', 'reschedule'])
                    ->orderBy('tanggal', 'asc')
                    ->orderBy('jam_mulai', 'asc')
                    ->get();

        return view('admin.dosen.jadwal.index', compact('jadwal'));
    }

    // 4. PROSES KONFIRMASI TERIMA & ATUR JADWAL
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
            $item = new Konsultasi();
            $item->nama_mahasiswa = $request->nama_mahasiswa ?? 'Ahmad Fauzan';
            $item->nim = $request->nim ?? '202300101';
            $item->program_studi = $request->program_studi ?? 'Informatika';
            $item->semester = $request->semester ?? 4;
            $item->topik = $request->topik ?? 'Konsultasi Akademik';
            $item->keluhan = $request->keluhan ?? 'Konsultasi rutin bimbingan.';
        }

        $item->status = 'dijadwalkan';
        $item->tanggal = $request->tanggal;
        $item->jam_mulai = $request->jam_mulai;
        $item->jam_selesai = $request->jam_selesai;
        $item->metode = $request->metode;
        $item->lokasi = $request->lokasi;
        $item->catatan_dosen = $request->catatan_dosen;
        $item->save();

        return redirect()->back()->with('success', 'Permintaan diterima! Status berhasil diubah menjadi Dijadwalkan.');
    }

    // 5. PROSES KONFIRMASI TOLAK
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan_dosen' => 'required',
        ]);

        $item = Konsultasi::find($id);

        if (!$item) {
            $item = new Konsultasi();
            $item->nama_mahasiswa = $request->nama_mahasiswa ?? 'Ahmad Fauzan';
            $item->nim = $request->nim ?? '202300101';
            $item->program_studi = $request->program_studi ?? 'Informatika';
            $item->semester = $request->semester ?? 4;
            $item->topik = $request->topik ?? 'Konsultasi Akademik';
            $item->keluhan = $request->keluhan ?? 'Konsultasi rutin bimbingan.';
        }

        $item->status = 'ditolak';
        $item->catatan_dosen = $request->catatan_dosen;
        $item->save();

        return redirect()->back()->with('success', 'Permintaan bimbingan telah ditolak.');
    }

    // 6. HALAMAN MAHASISWA BIMBINGAN
    public function mahasiswa(Request $request)
    {
        $mhsFromDb = Konsultasi::select('nama_mahasiswa', 'nim', 'program_studi', 'semester')
                        ->distinct()
                        ->get();

        if ($mhsFromDb->isEmpty()) {
            $dataMahasiswa = collect([
                (object)[
                    'nama'                => 'Ahmad Fauzan',
                    'nim'                 => '202300101',
                    'prodi'               => 'Informatika',
                    'semester'            => 'Semester 4',
                    'jumlah_bimbingan'   => '8x Pertemuan',
                    'konsultasi_terakhir' => '18 Agustus 2026',
                ],
                (object)[
                    'nama'                => 'Budi Santoso',
                    'nim'                 => '202300102',
                    'prodi'               => 'Sistem Informasi',
                    'semester'            => 'Semester 6',
                    'jumlah_bimbingan'   => '4x Pertemuan',
                    'konsultasi_terakhir' => '18 Agustus 2026',
                ],
                (object)[
                    'nama'                => 'Riris Dian',
                    'nim'                 => '202300103',
                    'prodi'               => 'Informatika',
                    'semester'            => 'Semester 8',
                    'jumlah_bimbingan'   => '12x Pertemuan',
                    'konsultasi_terakhir' => '24 Agustus 2026',
                ],
                (object)[
                    'nama'                => 'lulu hanum',
                    'nim'                 => '202300104',
                    'prodi'               => 'Informatika',
                    'semester'            => 'Semester 4',
                    'jumlah_bimbingan'   => '3x Pertemuan',
                    'konsultasi_terakhir' => '18 Agustus 2026',
                ],
                (object)[
                    'nama'                => 'Bunga Citra',
                    'nim'                 => '202300105',
                    'prodi'               => 'Sistem Informasi',
                    'semester'            => 'Semester 6',
                    'jumlah_bimbingan'   => '5x Pertemuan',
                    'konsultasi_terakhir' => '01 September 2026',
                ],
                (object)[
                    'nama'                => 'lisa mariana',
                    'nim'                 => '202300106',
                    'prodi'               => 'Informatika',
                    'semester'            => 'Semester 4',
                    'jumlah_bimbingan'   => '2x Pertemuan',
                    'konsultasi_terakhir' => '21 September 2026',
                ],
            ]);
        } else {
            $dataMahasiswa = $mhsFromDb->map(function ($item) {
                $totalBimbingan = Konsultasi::where('nama_mahasiswa', $item->nama_mahasiswa)->count();
                $terakhir = Konsultasi::where('nama_mahasiswa', $item->nama_mahasiswa)
                                     ->orderBy('tanggal', 'desc')
                                     ->first();

                return (object)[
                    'nama'                => $item->nama_mahasiswa,
                    'nim'                 => $item->nim ?? '202300100',
                    'prodi'               => $item->program_studi ?? 'Informatika',
                    'semester'            => 'Semester ' . ($item->semester ?? 4),
                    'jumlah_bimbingan'   => $totalBimbingan . 'x Pertemuan',
                    'konsultasi_terakhir' => $terakhir && $terakhir->tanggal ? $terakhir->tanggal : 'Baru Mengajukan',
                ];
            });
        }

        if ($request->has('q') && !empty($request->q)) {
            $search = strtolower($request->q);
            $dataMahasiswa = $dataMahasiswa->filter(function ($item) use ($search) {
                return str_contains(strtolower($item->nama), $search) || str_contains($item->nim, $search);
            });
        }

        return view('admin.dosen.mahasiswa.index', compact('dataMahasiswa'));
    }

    // 7. HALAMAN RIWAYAT KONSULTASI
    public function riwayat()
    {
        // Jalankan pemeriksaan otomatis sebelum mengambil data
        $this->autoUpdateStatusSelesai();

        $riwayat = Konsultasi::whereIn('status', ['selesai', 'ditolak'])
                    ->orderBy('tanggal', 'desc')
                    ->get();

        if ($riwayat->isEmpty() && Konsultasi::count() == 0) {
            $riwayat = collect([
                (object)[
                    'id'             => 1,
                    'nama_mahasiswa' => 'Ahmad Fauzan',
                    'topik'          => 'KRS',
                    'tanggal'        => '2026-08-14',
                    'status'         => 'selesai',
                    'catatan_dosen'  => 'Mahasiswa disarankan mengambil mata kuliah Pemrograman Web dan Basis Data.',
                    'tindak_lanjut'  => 'Melakukan konsultasi kembali setelah KRS disetujui.'
                ],
                (object)[
                    'id'             => 2,
                    'nama_mahasiswa' => 'Budi Santoso',
                    'topik'          => 'Skripsi',
                    'tanggal'        => '2026-08-13',
                    'status'         => 'selesai',
                    'catatan_dosen'  => 'Revisi Bab 1 dan Bab 2 sesuai catatan di draf.',
                    'tindak_lanjut'  => 'Kirim ulang draf proposal minggu depan.'
                ],
                (object)[
                    'id'             => 3,
                    'nama_mahasiswa' => 'Citra Dewi',
                    'topik'          => 'Akademik',
                    'tanggal'        => '2026-08-12',
                    'status'         => 'selesai',
                    'catatan_dosen'  => 'Pengajuan perbaikan nilai semester lalu.',
                    'tindak_lanjut'  => 'Hubungi dosen pengampu mata kuliah terkait.'
                ],
            ]);
        }

        return view('admin.dosen.riwayat.index', compact('riwayat'));
    }

    // 8. PROSES SIMPAN / UPDATE HASIL KONSULTASI
    public function updateHasil(Request $request, $id)
    {
        $request->validate([
            'catatan_dosen' => 'nullable|string',
            'tindak_lanjut' => 'nullable|string',
        ]);

        $item = Konsultasi::find($id);

        if (!$item) {
            $item = new Konsultasi();
            $item->nama_mahasiswa = $request->nama_mahasiswa ?? 'Mahasiswa';
            $item->nim            = '202300100';
            $item->program_studi  = 'Informatika';
            $item->semester       = 4;
            $item->topik          = $request->topik ?? 'Konsultasi';
            $item->keluhan        = '-';
            $item->tanggal        = date('Y-m-d');
            $item->status         = 'selesai';
        }

        $item->catatan_dosen = $request->catatan_dosen;
        $item->tindak_lanjut = $request->tindak_lanjut;

        // Jangan ubah status jika sebelumnya sudah 'ditolak'
        if (strtolower($item->status ?? '') !== 'ditolak') {
            $item->status = 'selesai';
        }

        $item->save();

        return redirect()->back()->with('success', 'Hasil dan catatan bimbingan berhasil disimpan!');
    }
}