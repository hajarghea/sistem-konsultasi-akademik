@extends('layouts.app')

@section('title', 'Mahasiswa Bimbingan')

@section('content')
<!-- Header Halaman -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">👨‍🎓 Mahasiswa Bimbingan</h4>
        <p class="text-muted mb-0">Daftar mahasiswa yang menjadi tanggung jawab bimbingan Anda.</p>
    </div>
    
    <!-- Input Pencarian -->
    <div style="width: 300px;">
        <form action="{{ route('dosen.mahasiswa') }}" method="GET">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0">🔍</span>
                <input type="text" name="q" class="form-control border-start-0 ps-0" placeholder="Cari mahasiswa..." value="{{ request('q') }}">
            </div>
        </form>
    </div>
</div>

<!-- Grid Card Mahasiswa -->
<div class="row g-4">
    @forelse($dataMahasiswa as $item)
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Info Utama & Status -->
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="fw-bold text-dark mb-0">👤 {{ $item->nama }}</h5>
                                <span class="text-muted small">NIM: {{ $item->nim }}</span>
                            </div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small">
                                Aktif
                            </span>
                        </div>

                        <hr class="my-3 text-muted opacity-25">

                        <!-- Details Grid -->
                        <div class="row g-2 small">
                            <div class="col-6">
                                <span class="text-muted d-block">Program Studi</span>
                                <strong class="text-dark">{{ $item->prodi }}</strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Semester</span>
                                <strong class="text-dark">{{ $item->semester }}</strong>
                            </div>
                            <div class="col-6 mt-2">
                                <span class="text-muted d-block">Jumlah Bimbingan</span>
                                <strong class="text-dark">{{ $item->jumlah_bimbingan }}</strong>
                            </div>
                            <div class="col-6 mt-2">
                                <span class="text-muted d-block">Konsultasi Terakhir</span>
                                <strong class="text-dark">{{ $item->konsultasi_terakhir }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center py-4 mb-0">
                Data mahasiswa bimbingan tidak ditemukan.
            </div>
        </div>
    @endforelse
</div>
@endsection