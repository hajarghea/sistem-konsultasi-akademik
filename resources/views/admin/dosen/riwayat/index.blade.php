@extends('layouts.app')

@section('title', 'Riwayat Konsultasi')

@section('content')
<!-- Header Halaman -->
<div class="mb-4">
    <h4 class="fw-bold text-dark mb-1">📝 Riwayat Konsultasi</h4>
    <p class="text-muted mb-0">Daftar riwayat bimbingan yang telah dilaksanakan beserta catatannya.</p>
</div>

<!-- Alert Sukses -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        ✨ {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Alert Error Validasi -->
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        ⚠️ {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Tabel Riwayat Konsultasi -->
<div class="card border-0 shadow-sm rounded-3 bg-white">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4 py-3">Mahasiswa</th>
                        <th class="py-3">Topik</th>
                        <th class="py-3">Tanggal</th>
                        <th class="py-3">Status</th>
                        <th class="text-end pe-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $item)
                        <tr>
                            <td class="ps-4 fw-semibold text-dark">{{ $item->nama_mahasiswa }}</td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary border px-3 py-1 rounded-pill">
                                    {{ $item->topik }}
                                </span>
                            </td>
                            <td class="text-muted">
                                {{ !empty($item->tanggal) ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') : '-' }}
                            </td>
                            <td>
                                @if(strtolower($item->status) == 'ditolak')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1 rounded-pill">
                                        ✖ Ditolak
                                    </span>
                                @elseif(in_array(strtolower($item->status), ['selesai', 'disetujui']))
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill">
                                        ✅ Selesai
                                    </span>
                                @else
                                    <span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-1 rounded-pill">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-outline-primary rounded-2 px-3 fw-semibold" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalHasil{{ $item->id }}">
                                    Detail / Edit
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat konsultasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL DETAIL HASIL KONSULTASI -->
@foreach($riwayat as $item)
    <div class="modal fade" id="modalHasil{{ $item->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-3">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark">Hasil Konsultasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <form action="{{ route('riwayat.simpan', $item->id) }}" method="POST">
                    @csrf
                    
                    <!-- Input Hidden untuk memastikan data tetap terbawa ke Controller -->
                    <input type="hidden" name="nama_mahasiswa" value="{{ $item->nama_mahasiswa }}">
                    <input type="hidden" name="topik" value="{{ $item->topik }}">

                    <div class="modal-body py-3">
                        <div class="mb-3">
                            <label class="text-muted small d-block">Mahasiswa:</label>
                            <strong class="fs-6 text-dark">{{ $item->nama_mahasiswa }}</strong>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted small d-block">Topik:</label>
                            <strong class="fs-6 text-dark">{{ $item->topik }}</strong>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted small d-block">Tanggal:</label>
                            <strong class="fs-6 text-dark">
                                {{ !empty($item->tanggal) ? \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') : '-' }}
                            </strong>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark small">Catatan Dosen:</label>
                            <textarea name="catatan_dosen" class="form-control" rows="3" placeholder="Masukkan saran/catatan bimbingan...">{{ old('catatan_dosen', $item->catatan_dosen) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark small">Tindak Lanjut:</label>
                            <textarea name="tindak_lanjut" class="form-control" rows="2" placeholder="Langkah selanjutnya bagi mahasiswa...">{{ old('tindak_lanjut', $item->tindak_lanjut) }}</textarea>
                        </div>

                        <div class="mb-2">
                            <label class="text-muted small d-block">Status:</label>
                            @if(strtolower($item->status) == 'ditolak')
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                    ✖ Ditolak
                                </span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                    ✅ Selesai
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light rounded-2 px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-2 px-4 fw-semibold">💾 Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@endsection