@extends('layouts.app')

@section('title', 'Data Dosen & Jadwal Bimbingan')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">📅 Data Dosen & Jadwal Bimbingan</h4>
            <p class="text-muted mb-0">Kelola informasi dosen, kuota bimbingan, dan jam operasional.</p>
        </div>
        <button class="btn btn-primary fw-semibold px-3 py-2" data-bs-toggle="modal" data-bs-target="#tambahDosenModal">
            + Tambah Dosen & Jadwal
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            ✨ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr class="text-nowrap fw-bold fs-7">
                            <th class="ps-4">No</th>
                            <th>NIP</th>
                            <th>Nama Dosen</th>
                            <th>Email</th>
                            <th>Hari Bimbingan</th>
                            <th>Jam Operasional</th>
                            <th>Kuota</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dosen as $index => $item)
                            <tr>
                                <td class="ps-4 text-muted fw-semibold">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark">{{ $item->nip }}</td>
                                <td class="fw-semibold text-dark">{{ $item->nama }}</td>
                                <td class="text-secondary">{{ $item->email }}</td>
                                <td>
                                    <span class="badge bg-info text-dark px-2 py-1 fs-7 fw-normal">
                                        🗓 {{ $item->hari_bimbingan }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success border border-success px-2 py-1 fs-7 fw-normal">
                                        ⏰ {{ $item->jam_bimbingan }}
                                    </span>
                                </td>
                                <td class="fw-bold text-dark">{{ $item->kuota_mahasiswa }} Mhs</td>
                                <td class="text-center pe-4">
                                    <div class="d-flex justify-content-center gap-1">
                                        <button class="btn btn-warning btn-sm fw-semibold text-white px-2 py-1">Edit</button>
                                        <form action="{{ route('data-dosen.destroy', $item->id ?? 1) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm fw-semibold px-2 py-1">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Belum ada data dosen.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH DOSEN -->
<div class="modal fade" id="tambahDosenModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold text-dark">➕ Tambah Dosen & Jadwal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('data-dosen.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small">NIP</label>
                        <input type="text" class="form-control" name="nip" placeholder="Contoh: 191817161514" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small">Nama Dosen (dengan Gelar)</label>
                        <input type="text" class="form-control" name="nama" placeholder="Contoh: Dr. Budi Santoso, M.Kom" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small">Email</label>
                        <input type="email" class="form-control" name="email" placeholder="budi123@gmail.com" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold text-dark small">Hari Bimbingan</label>
                            <input type="text" class="form-control" name="hari_bimbingan" placeholder="senin - rabu" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold text-dark small">Jam Operasional</label>
                            <input type="text" class="form-control" name="jam_bimbingan" placeholder="08.00 - 16.00" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold text-dark small">Kuota Mahasiswa</label>
                        <input type="number" class="form-control" name="kuota_mahasiswa" placeholder="10" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection