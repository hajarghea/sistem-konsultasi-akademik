@extends('layouts.app')

@section('title', 'Data Dosen & Jadwal Bimbingan')

@section('content')
<div class="card shadow border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">📅 Data Dosen & Jadwal Bimbingan</h5>
        <button type="button" class="btn btn-primary btn-sm fw-bold px-3" data-bs-toggle="modal" data-bs-target="#modalTambahDosen">
            + Tambah Dosen & Jadwal
        </button>
    </div>
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover border align-middle mb-0">
                <thead class="table-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>NIP</th>
                        <th>Nama Dosen</th>
                        <th>Email</th>
                        <th>Hari Bimbingan</th>
                        <th>Jam Operasional</th>
                        <th>Kuota</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dosens as $index => $dosen)
                        <tr>
                            <td class="text-center">{{ $dosens->firstItem() + $index }}</td>
                            <td class="fw-bold">{{ $dosen->nip }}</td>
                            <td>{{ $dosen->nama }}</td>
                            <td>{{ $dosen->email }}</td>
                            <td class="text-center">
                                <span class="badge bg-info-subtle text-info border px-2 py-1">
                                    📅 {{ $dosen->hari_bimbingan }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success-subtle text-success border px-2 py-1">
                                    ⏰ {{ $dosen->jam_bimbingan }}
                                </span>
                            </td>
                            <td class="text-center fw-bold">{{ $dosen->kuota_mahasiswa }} Mhs</td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm text-white" data-bs-toggle="modal" data-bs-target="#modalEditDosen{{ $dosen->id }}">
                                    Edit
                                </button>

                                <form action="{{ route('data-dosen.destroy', $dosen->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data dosen ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data dosen dan jadwal bimbingan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $dosens->links() }}
        </div>
    </div>
</div>

<!-- Modal Edit Dosen -->
@foreach ($dosens as $dosen)
    <div class="modal fade" id="modalEditDosen{{ $dosen->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('data-dosen.update', $dosen->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title fw-bold">Edit Data Dosen</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">NIP</label>
                            <input type="text" name="nip" class="form-control" value="{{ $dosen->nip }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Dosen</label>
                            <input type="text" name="nama" class="form-control" value="{{ $dosen->nama }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $dosen->email }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hari Bimbingan</label>
                            <input type="text" name="hari_bimbingan" class="form-control" value="{{ $dosen->hari_bimbingan }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jam Bimbingan</label>
                            <input type="text" name="jam_bimbingan" class="form-control" value="{{ $dosen->jam_bimbingan }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kuota Mahasiswa</label>
                            <input type="number" name="kuota_mahasiswa" class="form-control" value="{{ $dosen->kuota_mahasiswa }}" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning text-white">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<!-- Modal Tambah Dosen -->
<div class="modal fade" id="modalTambahDosen" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('data-dosen.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Tambah Dosen & Jadwal</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">NIP</label>
                        <input type="text" name="nip" class="form-control" placeholder="198501152010121001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Dosen</label>
                        <input type="text" name="nama" class="form-control" placeholder="Dr. Budi Santoso, M.Kom" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="budi@kampus.ac.id" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hari Bimbingan</label>
                        <input type="text" name="hari_bimbingan" class="form-control" placeholder="Senin & Rabu" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jam Bimbingan</label>
                        <input type="text" name="jam_bimbingan" class="form-control" placeholder="09:00 - 12:00 WIB" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kuota Mahasiswa</label>
                        <input type="number" name="kuota_mahasiswa" class="form-control" value="10" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection