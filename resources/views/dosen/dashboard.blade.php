@extends('layouts.app')

@section('title', 'Dashboard - Sistem Bimbingan Akademik')

@section('content')
<div class="container-fluid p-0">
    <div class="mb-4">
        <h4 class="fw-bold text-dark mb-1">Selamat datang, {{ Auth::user()->name ?? 'Dr. Ahmad' }}!</h4>
        <p class="text-muted mb-0">Kelola konsultasi mahasiswa dengan mudah.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="card-body">
                    <h2 class="fw-bold text-dark mb-1">8</h2>
                    <span class="text-muted fw-semibold">Menunggu</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="card-body">
                    <h2 class="fw-bold text-dark mb-1">3</h2>
                    <span class="text-muted fw-semibold">Hari Ini</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="card-body">
                    <h2 class="fw-bold text-dark mb-1">12</h2>
                    <span class="text-muted fw-semibold">Selesai</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom-0">
            <h5 class="fw-bold text-dark mb-0">Permintaan Konsultasi Terbaru</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <tbody>
                        <tr>
                            <td class="ps-4 fw-semibold text-dark">Ahmad Fauzan</td>
                            <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">Skripsi</span></td>
                            <td class="text-end pe-4 fw-bold text-muted">10:00</td>
                        </tr>
                        <tr>
                            <td class="ps-4 fw-semibold text-dark">Budi Santoso</td>
                            <td><span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2 rounded-pill">KRS</span></td>
                            <td class="text-end pe-4 fw-bold text-muted">13:00</td>
                        </tr>
                        <tr>
                            <td class="ps-4 fw-semibold text-dark">Citra Dewi</td>
                            <td><span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-2 rounded-pill">KHS</span></td>
                            <td class="text-end pe-4 fw-bold text-muted">Besok</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
