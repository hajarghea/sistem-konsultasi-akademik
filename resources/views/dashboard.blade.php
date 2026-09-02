@extends('layouts.app')

@section('title', 'Dashboard - Sistem Bimbingan Akademik')

@section('content')
<div class="container-fluid p-0">
    <!-- Header Ucapan Selamat Datang -->
    <div class="mb-4">
        <h4 class="fw-bold text-dark mb-1">Selamat datang, {{ Auth::user()->name ?? 'Dosen' }}!</h4>
        <p class="text-muted mb-0">Kelola konsultasi mahasiswa dengan mudah.</p>
    </div>

    <!-- 3 Kartu Statistik Ringkasan Dinamis -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="card-body">
                    <h2 class="fw-bold text-dark mb-1">{{ $totalMenunggu ?? $menunggu ?? 0 }}</h2>
                    <span class="text-muted fw-semibold">Menunggu</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="card-body">
                    <h2 class="fw-bold text-dark mb-1">{{ $totalHariIni ?? $hariIni ?? 0 }}</h2>
                    <span class="text-muted fw-semibold">Hari Ini</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center py-3">
                <div class="card-body">
                    <h2 class="fw-bold text-dark mb-1">{{ $totalSelesai ?? $selesai ?? 0 }}</h2>
                    <span class="text-muted fw-semibold">Selesai</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Pengingat Jadwal Konsultasi Mendatang (Murni dari Database) -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold text-dark mb-0">⏰ Pengingat Jadwal Konsultasi Mendatang</h5>
            <a href="{{ route('jadwal.index') }}" class="btn btn-sm btn-link text-decoration-none fw-semibold">
                Lihat Semua Jadwal &rarr;
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <tbody>
                        @php
                            $listJadwal = $jadwalPengingat ?? $jadwalMendatang ?? [];
                        @endphp

                        @forelse($listJadwal as $item)
                            <tr>
                                <td class="ps-4 fw-semibold text-dark">
                                    {{ $item->nama_mahasiswa }}
                                    <div class="small text-muted fw-normal">
                                        📍 {{ $item->metode ?? 'Tatap Muka' }} ({{ $item->lokasi ?? '-' }})
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">
                                        {{ $item->topik }}
                                    </span>
                                </td>
                                <td class="text-end pe-4 fw-bold text-dark">
                                    <div>{{ !empty($item->jam_mulai) ? \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') : '-' }}</div>
                                    <small class="text-muted fw-normal">
                                        {{ isset($item->tanggal) ? \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d') : '-' }}
                                    </small>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    Belum ada pengingat jadwal konsultasi terdekat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection