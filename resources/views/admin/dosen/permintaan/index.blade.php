@extends('layouts.app')

@section('title', 'Permintaan Konsultasi')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">📩 Permintaan Konsultasi</h4>
            <p class="text-muted mb-0">Kelola bimbingan dengan memberikan catatan penolakan atau catatan penerimaan jadwal.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            ✨ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex flex-column gap-3">
        @forelse($konsultasi as $item)
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h5 class="fw-bold text-dark mb-1">👤 {{ $item->nama_mahasiswa }}</h5>
                            <span class="text-muted small fw-semibold">NIM: {{ $item->nim }} | Prodi: {{ $item->program_studi }}</span>
                        </div>
                        
                        <div>
                            <!-- LOGIKA STATUS BADGE -->
                            @php $status = strtolower($item->status ?? 'menunggu konfirmasi'); @endphp

                            @if(in_array($status, ['menunggu', 'pending', 'menunggu konfirmasi', 'menunggu response']))
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-semibold">🟡 Menunggu Response</span>
                            @elseif(in_array($status, ['dijadwalkan', 'disetujui', 'approved']))
                                <span class="badge bg-success px-3 py-2 rounded-pill fw-semibold">🟢 Dijadwalkan</span>
                            @elseif($status == 'reschedule')
                                <span class="badge bg-info text-dark px-3 py-2 rounded-pill fw-semibold">🟧 Rescheduled</span>
                            @elseif($status == 'ditolak')
                                <span class="badge bg-danger px-3 py-2 rounded-pill fw-semibold">🔴 Ditolak</span>
                            @elseif($status == 'selesai')
                                <span class="badge bg-secondary px-3 py-2 rounded-pill fw-semibold">⚪ Selesai</span>
                            @else
                                <span class="badge bg-secondary px-3 py-2 rounded-pill fw-semibold">⚪ {{ ucfirst($item->status) }}</span>
                            @endif
                        </div>
                    </div>
                    
                    <hr class="my-3 text-muted opacity-25">

                    <div class="row text-secondary mb-3 fs-6">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <strong>Topik:</strong> {{ $item->topik }}
                        </div>
                        <div class="col-md-6">
                            <strong>Waktu Bimbingan:</strong> 
                            <!-- 🟢 PERBAIKAN LOGIKA: Menampilkan Tanggal & Jam jika terisi di database -->
                            @if(!empty($item->tanggal))
                                <span class="text-dark fw-semibold">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }} 
                                    ({{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }})
                                </span>
                            @else
                                <span class="text-muted fst-italic">Belum Diatur</span>
                            @endif
                        </div>
                    </div>

                    @if(!empty($item->catatan_dosen))
                        <div class="alert {{ strtolower($item->status) == 'ditolak' ? 'alert-danger' : 'alert-success' }} border-0 mb-3 small">
                            <strong>📌 Catatan Dosen:</strong> {{ $item->catatan_dosen }}
                        </div>
                    @endif

                    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                        <!-- Tombol Detail -->
                        <button class="btn btn-outline-secondary px-3 py-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}">
                            👁 Detail
                        </button>

                        @php $st = strtolower($item->status ?? ''); @endphp

                        <!-- KONDISI 1: JIKA STATUS MASIH MENUNGGU KONFIRMASI / RESPONSE -->
                        @if(in_array($st, ['menunggu', 'pending', 'menunggu konfirmasi', 'menunggu response']))
                            <!-- Tombol Tolak -->
                            <button class="btn btn-outline-danger px-3 py-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#tolakModal{{ $item->id }}">
                                ✖ Tolak dengan Catatan
                            </button>

                            <!-- Tombol Konfirmasi Terima -->
                            <form action="{{ route('permintaan.terima', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui permintaan bimbingan ini sesuai jadwal?')">
                                @csrf
                                <button type="submit" class="btn btn-success px-3 py-1 fw-semibold">
                                    ✔ Konfirmasi Terima
                                </button>
                            </form>

                            <!-- Tombol Reschedule -->
                            <button class="btn btn-primary px-3 py-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#jadwalModal{{ $item->id }}">
                                📅 Terima & Reschedule
                            </button>

                        <!-- KONDISI 2: JIKA STATUS SUDAH SELESAI ATAU DITOLAK -->
                        @elseif(in_array($st, ['selesai', 'ditolak']))
                            <form action="{{ route('permintaan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data bimbingan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger px-3 py-1 fw-semibold">
                                    🗑 Hapus Data
                                </button>
                            </form>

                        <!-- KONDISI 3: JIKA STATUS SUDAH DIJADWALKAN / DISETUJUI / RESCHEDULE -->
                        @else
                            <span class="badge bg-light text-success border border-success px-3 py-2 align-self-center">
                                ✓ Sudah Dikonfirmasi
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- MODAL DETAIL -->
            <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-3">
                        <div class="modal-header border-bottom-0">
                            <h5 class="modal-title fw-bold text-dark">Detail Permintaan Bimbingan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="p-3 bg-light rounded-3 mb-3 border">
                                <h5 class="fw-bold text-dark mb-1">👤 {{ $item->nama_mahasiswa }}</h5>
                                <div class="text-secondary small">
                                    <div><strong>NIM:</strong> {{ $item->nim }}</div>
                                    <div><strong>Program Studi:</strong> {{ $item->program_studi }}</div>
                                    <div><strong>Semester:</strong> {{ $item->semester ?? '6' }}</div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold text-dark small mb-1">Topik Konsultasi</label>
                                <p class="mb-0 text-secondary fw-semibold">{{ $item->topik }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold text-dark small mb-1">Keluhan / Pertanyaan Mahasiswa</label>
                                <div class="p-3 bg-light border-start border-4 border-primary rounded-2 text-dark fst-italic fs-6">
                                    "{{ $item->keluhan ?? '-' }}"
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MODAL TOLAK -->
            <div class="modal fade" id="tolakModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-3">
                        <div class="modal-header border-bottom-0">
                            <h5 class="modal-title fw-bold text-danger">🔴 Penolakan Bimbingan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('permintaan.tolak', $item->id) }}" method="POST">
                            @csrf
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-dark small">Catatan Penolakan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="catatan_dosen" rows="3" required>{{ $item->catatan_dosen }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-top-0 d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger px-4 fw-semibold">✖ Konfirmasi Tolak</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL TERIMA & RESCHEDULE -->
            <div class="modal fade" id="jadwalModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-3">
                        <div class="modal-header border-bottom-0">
                            <h5 class="modal-title fw-bold text-primary">📅 Terima & Reschedule Jadwal</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('permintaan.jadwal', $item->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="nama_mahasiswa" value="{{ $item->nama_mahasiswa }}">
                            <input type="hidden" name="nim" value="{{ $item->nim }}">
                            <input type="hidden" name="program_studi" value="{{ $item->program_studi }}">
                            <input type="hidden" name="topik" value="{{ $item->topik }}">
                            <input type="hidden" name="keluhan" value="{{ $item->keluhan }}">

                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-dark small">Tanggal Konsultasi Baru</label>
                                    <input type="date" class="form-control" name="tanggal" value="{{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d') : now()->toDateString() }}" required>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label fw-semibold text-dark small">Jam Mulai</label>
                                        <input type="time" class="form-control" name="jam_mulai" step="1" value="{{ $item->jam_mulai ? substr($item->jam_mulai, 0, 5) : '09:00' }}" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-semibold text-dark small">Jam Selesai</label>
                                        <input type="time" class="form-control" name="jam_selesai" step="1" value="{{ $item->jam_selesai ? substr($item->jam_selesai, 0, 5) : '10:00' }}" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-dark small d-block">Metode Konsultasi</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="metode" value="Tatap Muka" {{ ($item->metode ?? 'Tatap Muka') == 'Tatap Muka' ? 'checked' : '' }}>
                                        <label class="form-check-label text-dark">🏫 Tatap Muka</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="metode" value="Online" {{ ($item->metode ?? '') == 'Online' ? 'checked' : '' }}>
                                        <label class="form-check-label text-dark">💻 Online</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-dark small">Lokasi / Link Meeting</label>
                                    <input type="text" class="form-control" name="lokasi" value="{{ $item->lokasi ?? 'Ruang Dosen 203' }}" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label fw-semibold text-dark small">Catatan Reschedule</label>
                                    <textarea class="form-control" name="catatan_dosen" rows="2" placeholder="Alasan/instruksi jadwal baru...">{{ $item->catatan_dosen }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-top-0 d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary px-4 fw-semibold">💾 Simpan Jadwal Baru</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-info text-center py-4">Belum ada permintaan konsultasi.</div>
        @endforelse
    </div>
</div>
@endsection