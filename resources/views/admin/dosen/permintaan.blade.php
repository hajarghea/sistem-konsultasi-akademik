@extends('layouts.app')

@section('title', 'Permintaan Konsultasi')

@section('content')
<div class="container-fluid p-0">
    <h4 class="fw-bold text-dark mb-4">Permintaan Konsultasi</h4>

    <!-- Filter & Search -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <form action="" method="GET" class="row g-3 align-items-center">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">🔍</span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari mahasiswa...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex align-items-center gap-2">
                        <label class="fw-semibold text-muted mb-0 me-1">Filter:</label>
                        <select name="filter" class="form-select">
                            <option value="semua">Semua</option>
                            <option value="menunggu">Menunggu</option>
                            <option value="diterima">Diterima</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Card 1: Ahmad Fauzan -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-1 text-dark">👤 Ahmad Fauzan</h5>
            <p class="text-muted small mb-0">NIM: 202300101</p>
            <hr class="my-3 opacity-25">
            <div class="mb-3">
                <p class="mb-1"><strong>Topik:</strong> Konsultasi KRS</p>
                <p class="text-muted small mb-0"><strong>Pengajuan:</strong> 14 Agustus 2026</p>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <button class="btn btn-outline-danger btn-sm px-3">Tolak</button>
                <button class="btn btn-outline-secondary btn-sm px-3">Lihat Detail</button>
                <button class="btn btn-primary btn-sm px-3">Terima</button>
            </div>
        </div>
    </div>

    <!-- Card 2: Budi Santoso -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-1 text-dark">👤 Budi Santoso</h5>
            <p class="text-muted small mb-0">NIM: 202300102</p>
            <hr class="my-3 opacity-25">
            <div class="mb-3">
                <p class="mb-1"><strong>Topik:</strong> Konsultasi Skripsi</p>
                <p class="text-muted small mb-0"><strong>Pengajuan:</strong> 14 Agustus 2026</p>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <button class="btn btn-outline-danger btn-sm px-3">Tolak</button>
                <button class="btn btn-outline-secondary btn-sm px-3">Lihat Detail</button>
                <button class="btn btn-primary btn-sm px-3">Terima</button>
            </div>
        </div>
    </div>
</div>
@endsection