@extends('layouts.app')

@section('title', 'Permintaan Konsultasi - Sistem Bimbingan Akademik')

@section('content')
<!-- Header Halaman -->
<div class="mb-4">
    <h4 class="fw-bold text-dark mb-1">📩 Permintaan Konsultasi</h4>
    <p class="text-muted mb-0">Kelola, beri catatan penolakan, atau atur ulang jadwal bimbingan.</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        ✨ {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="d-flex flex-column gap-3">
    @forelse($konsultasi as $item)
        <div class="card border-0 shadow-sm rounded-3 bg-white">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-1">👤 {{ $item->nama_mahasiswa }}</h5>
                        <span class="text-muted small fw-semibold">NIM: {{ $item->nim }}</span>
                    </div>
                    
                    @if($item->status == 'menunggu')
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-semibold">🟡 Menunggu Response</span>
                    @elseif($item->status == 'dijadwalkan')
                        <span class="badge bg-primary px-3 py-2 rounded-pill fw-semibold">🔵 Dijadwalkan</span>
                    @elseif($item->status == 'reschedule')
                        <span class="badge bg-info text-dark px-3 py-2 rounded-pill fw-semibold">🟧 Rescheduled</span>
                    @elseif($item->status == 'ditolak')
                        <span class="badge bg-danger px-3 py-2 rounded-pill fw-semibold">🔴 Ditolak</span>
                    @endif
                </div>
                
                <hr class="my-3 text-muted opacity-25">

                <div class="row text-secondary mb-3 fs-6">
                    <div class="col-md-6 mb-2 mb-md-0">
                        <strong>Topik:</strong> {{ $item->topik }}
                    </div>
                    <div class="col-md-6">
                        <strong>Waktu:</strong> {{ $item->tanggal ? $item->tanggal.' ('.$item->jam_mulai.' - '.$item->jam_selesai.')' : 'Belum Disetujui' }}
                    </div>
                </div>

                @if($item->catatan_dosen)
                    <div class="alert alert-light border mb-3 small">
                        <strong>📌 Catatan Dosen:</strong> {{ $item->catatan_dosen }}
                    </div>
                @endif

                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <!-- Tombol Detail -->
                    <button class="btn btn-outline-secondary px-3 py-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}">
                        👁 Detail
                    </button>

                    <!-- Tombol Tolak -->
                    <button class="btn btn-outline-danger px-3 py-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#tolakModal{{ $item->id }}">
                        ✖ Tolak
                    </button>

                    <!-- Tombol Terima / Ubah Jadwal -->
                    <button class="btn btn-success px-4 py-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#jadwalModal{{ $item->id }}">
                        📅 {{ $item->status == 'dijadwalkan' || $item->status == 'reschedule' ? 'Ubah Jadwal' : 'Terima & Atur Jadwal' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL DETAIL -->
        <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-3">
                    <div class="modal-header border-bottom-0">
                        <h5 class="modal-title fw-bold text-dark">Detail Permintaan Konsultasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="p-3 bg-light rounded-3 mb-3 border">
                            <h5 class="fw-bold text-dark mb-1">👤 {{ $item->nama_mahasiswa }}</h5>
                            <div class="text-secondary small">
                                <div><strong>NIM:</strong> {{ $item->nim }}</div>
                                <div><strong>Program Studi:</strong> {{ $item->program_studi }}</div>
                                <div><strong>Semester:</strong> {{ $item->semester }}</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold text-dark small mb-1">Topik Konsultasi</label>
                            <p class="mb-0 text-secondary fw-semibold">{{ $item->topik }}</p>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold text-dark small mb-1">Keluhan / Pertanyaan Mahasiswa</label>
                            <div class="p-3 bg-light border-start border-4 border-primary rounded-2 text-dark fst-italic fs-6">
                                "{{ $item->keluhan }}"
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
                        <h5 class="modal-title fw-bold text-danger">🔴 Tolak Permintaan Konsultasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('permintaan.tolak', $item->id) }}" method="POST">
                        @csrf
                        <div class="modal-body p-4">
                            <p class="text-muted small mb-3">
                                Berikan alasan atau catatan penolakan untuk <strong>{{ $item->nama_mahasiswa }}</strong>:
                            </p>
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark small">Alasan / Catatan Penolakan <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="catatan_dosen" rows="3" placeholder="Contoh: Jadwal bimbingan minggu ini sudah penuh, silakan tentukan tanggal lain." required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-top-0 d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger px-4 fw-semibold">Konfirmasi Tolak</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL TERIMA / UBAH JADWAL -->
        <div class="modal fade" id="jadwalModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-3">
                    <div class="modal-header border-bottom-0">
                        <h5 class="modal-title fw-bold text-dark">
                            📅 {{ $item->status == 'dijadwalkan' || $item->status == 'reschedule' ? 'Ubah Jadwal' : 'Terima & Atur Jadwal' }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('permintaan.jadwal', $item->id) }}" method="POST">
                        @csrf
                        <div class="modal-body p-4">
                            <div class="mb-3 pb-2 border-bottom">
                                <label class="text-muted small mb-0">Mahasiswa</label>
                                <h6 class="fw-bold text-dark mb-0">{{ $item->nama_mahasiswa }} ({{ $item->nim }})</h6>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-dark small">Tanggal Konsultasi</label>
                                <input type="date" class="form-control" name="tanggal" value="{{ $item->tanggal ?? '2026-08-18' }}" required>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-semibold text-dark small">Jam Mulai</label>
                                    <input type="time" class="form-control" name="jam_mulai" value="{{ $item->jam_mulai ?? '09:00' }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold text-dark small">Jam Selesai</label>
                                    <input type="time" class="form-control" name="jam_selesai" value="{{ $item->jam_selesai ?? '10:00' }}" required>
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
                                <label class="form-label fw-semibold text-dark small">Lokasi / Ruangan / Link Meeting</label>
                                <input type="text" class="form-control" name="lokasi" value="{{ $item->lokasi ?? 'Ruang Dosen 203' }}" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-semibold text-dark small">Catatan Tambahan Dosen</label>
                                <textarea class="form-control" name="catatan" rows="3" placeholder="Contoh: Harap membawa draf KHS dan berkas revisi.">{{ $item->catatan_dosen }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-top-0 d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success px-4 fw-semibold">💾 Simpan Jadwal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info text-center py-4 mb-0">Belum ada permintaan konsultasi.</div>
    @endforelse
</div>
@endsection