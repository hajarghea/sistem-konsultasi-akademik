@extends('layouts.app')

@section('title', 'Profil Dosen')

@section('content')
<!-- Header Halaman -->
<div class="mb-4">
    <h4 class="fw-bold text-dark mb-1">⚙️ Profil Dosen</h4>
    <p class="text-muted mb-0">Kelola informasi data diri, identitas akademik, dan kontak bimbingan Anda.</p>
</div>

<!-- Alert Sukses -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        ✅ {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row g-4">
    <!-- Kartu Ringkasan Profil (Kiri) -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center py-4 rounded-3 bg-white h-100">
            <div class="card-body">
                <!-- AVATAR DENGAN TOMBOL PREVIEW & UPLOAD FOTO -->
                <div class="position-relative d-inline-block mb-3">
                    @if(!empty($dosen->foto))
                        <img id="profilePreview" src="{{ asset('storage/' . $dosen->foto) }}" alt="Foto Profil" class="rounded-circle object-fit-cover shadow-sm" style="width: 100px; height: 100px; border: 3px solid #e2e8f0;">
                    @else
                        <div id="avatarPlaceholder" class="fs-1 bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 100px; height: 100px;">
                            👤
                        </div>
                        <img id="profilePreview" src="" alt="Foto Profil" class="rounded-circle object-fit-cover shadow-sm d-none" style="width: 100px; height: 100px; border: 3px solid #e2e8f0;">
                    @endif

                    <!-- Tombol Kamera (Trigger Input File) -->
                    <label for="fotoInput" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 32px; height: 32px; cursor: pointer; border: 2px solid #ffffff;" title="Ubah Foto Profil">
                        📷
                    </label>
                </div>

                <h5 class="fw-bold text-dark mb-1">{{ $dosen->nama }}</h5>
                <p class="text-muted small mb-2">NIP. {{ $dosen->nip }}</p>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill mb-3">
                    {{ $dosen->jabatan ?? 'Dosen Pembimbing' }}
                </span>

                <hr class="my-3 opacity-25">

                <div class="text-start px-2">
                    <div class="mb-2">
                        <small class="text-muted d-block">Program Studi:</small>
                        <span class="fw-semibold text-dark">{{ $dosen->program_studi }}</span>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Ruang Kerja / Bimbingan:</small>
                        <span class="fw-semibold text-dark">📍 {{ $dosen->ruangan }}</span>
                    </div>
                    <div>
                        <small class="text-muted d-block">Maksimal Bimbingan:</small>
                        <span class="fw-semibold text-dark">👨‍🎓 {{ $dosen->kuota_bimbingan ?? 15 }} Mahasiswa</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Edit Profil (Kanan) -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-3 bg-white">
            <div class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0">Informasi Pribadi & Kontak</h5>
                <!-- Tombol Trigger Edit -->
                <button type="button" id="btn-edit" class="btn btn-outline-primary btn-sm px-3 fw-semibold">
                    ✏️ Edit Profil
                </button>
            </div>
            <div class="card-body pt-0">
                <!-- Tambahan enctype="multipart/form-data" untuk pengiriman berkas gambar -->
                <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Hidden File Input terhubung dengan Tombol Kamera -->
                    <input type="file" name="foto" id="fotoInput" accept="image/*" class="d-none" onchange="previewImage(event)">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Nama Lengkap & Gelar</label>
                            <input type="text" name="nama" class="form-control profil-input" value="{{ $dosen->nama }}" disabled required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">NIP</label>
                            <input type="text" name="nip" class="form-control profil-input" value="{{ $dosen->nip }}" disabled required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Email Akademik</label>
                            <input type="email" name="email" class="form-control profil-input" value="{{ $dosen->email }}" disabled required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">No. WhatsApp / HP</label>
                            <input type="text" name="no_hp" class="form-control profil-input" value="{{ $dosen->no_hp }}" disabled>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Program Studi</label>
                            <input type="text" name="program_studi" class="form-control profil-input" value="{{ $dosen->program_studi }}" disabled required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Ruang Kerja / Konsultasi</label>
                            <input type="text" name="ruangan" class="form-control profil-input" value="{{ $dosen->ruangan }}" disabled>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark">Bio / Catatan Pengantar Dosen</label>
                            <textarea name="bio" class="form-control profil-input" rows="3" disabled>{{ $dosen->bio }}</textarea>
                        </div>

                        <!-- Tombol Batal & Simpan -->
                        <div id="action-buttons" class="col-12 text-end mt-4 d-none gap-2 justify-content-end">
                            <button type="button" id="btn-batal" class="btn btn-light border px-4 fw-semibold">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary px-4 fw-semibold rounded-2">
                                💾 Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Fungsi Preview Foto saat Dipilih dari Komputer
    function previewImage(event) {
        const reader = new FileReader();
        const imageField = document.getElementById('profilePreview');
        const placeholder = document.getElementById('avatarPlaceholder');
        const btnEdit = document.getElementById('btn-edit');

        reader.onload = function () {
            if (reader.readyState === 2) {
                imageField.src = reader.result;
                imageField.classList.remove('d-none');
                if (placeholder) {
                    placeholder.classList.add('d-none');
                }
            }
        }

        if (event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
            // Otomatis aktifkan mode edit / tombol simpan jika foto diganti
            btnEdit.click();
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const btnEdit = document.getElementById('btn-edit');
        const btnBatal = document.getElementById('btn-batal');
        const actionButtons = document.getElementById('action-buttons');
        const inputs = document.querySelectorAll('.profil-input');

        // Saat Klik 'Edit Profil'
        btnEdit.addEventListener('click', function () {
            inputs.forEach(input => input.removeAttribute('disabled'));
            actionButtons.classList.remove('d-none');
            actionButtons.classList.add('d-flex');
            btnEdit.classList.add('d-none');
        });

        // Saat Klik 'Batal'
        btnBatal.addEventListener('click', function () {
            inputs.forEach(input => input.setAttribute('disabled', 'true'));
            actionButtons.classList.remove('d-flex');
            actionButtons.classList.add('d-none');
            btnEdit.classList.remove('d-none');
        });
    });
</script>
@endpush