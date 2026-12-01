@extends('layouts.app')

@section('title', 'Jadwal Konsultasi')

@section('content')
<style>
    /* STYLING PRESISI KALENDER GRID (7 KOLOM TETAP) */
    .calendar-container {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 4px;
        text-align: center;
    }

    .calendar-header-day {
        font-weight: 600;
        font-size: 0.8rem;
        color: #6c757d;
        padding-bottom: 6px;
    }

    /* Tombol Tanggal Bulat Presisi */
    .btn-date {
        width: 100%;
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50% !important;
        font-size: 0.85rem;
        font-weight: 500;
        padding: 0 !important;
        border: none;
        position: relative;
        transition: all 0.2s ease-in-out;
    }

    .btn-date:hover {
        background-color: #e9ecef;
    }

    /* TANGGAL YANG MEMILIKI AGENDA JADWAL (Latar Soft Blue + Titik Indikator) */
    .btn-date.has-agenda {
        background-color: #e7f1ff !important;
        color: #0d6efd !important;
        font-weight: 700;
        border: 1px solid #b6d4fe !important;
    }

    /* Titik Indikator Kecil di Bawah Angka Tanggal Beragenda */
    .btn-date.has-agenda::after {
        content: '';
        position: absolute;
        bottom: 3px;
        width: 4px;
        height: 4px;
        background-color: #0d6efd;
        border-radius: 50%;
    }

    /* TANGGAL AKTIF / DIPILIH OLEH USER */
    .btn-date.active-date {
        background-color: #0d6efd !important;
        color: #ffffff !important;
        font-weight: bold;
        border: none !important;
    }

    .btn-date.active-date::after {
        background-color: #ffffff !important;
    }

    .calendar-empty-slot {
        aspect-ratio: 1;
    }
</style>

<div class="container-fluid p-0">
    <!-- Header -->
    <div class="mb-4">
        <h4 class="fw-bold text-dark mb-1">📅 Jadwal Konsultasi</h4>
        <p class="text-muted mb-0">Lihat dan kelola seluruh agenda bimbingan yang telah terjadwal.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            ✨ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- KALENDER MINI (KIRI) -->
        <div class="col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 p-3">
                <!-- Navigasi Bulan -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button class="btn btn-sm btn-light border rounded-circle" id="prevMonth" style="width: 28px; height: 28px; padding: 0;">&lt;</button>
                    <span class="fw-bold text-dark" id="monthYearTitle">Bulan Tahun</span>
                    <button class="btn btn-sm btn-light border rounded-circle" id="nextMonth" style="width: 28px; height: 28px; padding: 0;">&gt;</button>
                </div>

                <!-- Header Hari (7 Kolom Sejajar) -->
                <div class="calendar-container mb-1">
                    <div class="calendar-header-day">Sen</div>
                    <div class="calendar-header-day">Sel</div>
                    <div class="calendar-header-day">Rab</div>
                    <div class="calendar-header-day">Kam</div>
                    <div class="calendar-header-day">Jum</div>
                    <div class="calendar-header-day">Sab</div>
                    <div class="calendar-header-day">Min</div>
                </div>

                <!-- Grid Tanggal Digenerate JS (7 Kolom Sejajar) -->
                <div class="calendar-container" id="calendarGrid">
                    <!-- Tanggal digenerate otomatis -->
                </div>

                <hr class="my-3 text-muted opacity-25">

                <!-- Legenda Penjelasan Warna -->
                <div class="d-flex flex-column gap-2 small">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background-color: #e7f1ff; border: 1px solid #0d6efd;"></span>
                        <span class="text-secondary">Ada Agenda</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle bg-primary d-inline-block" style="width: 10px; height: 10px;"></span>
                        <span class="text-secondary">Tanggal Dipilih</span>
                    </div>
                    <button class="btn btn-sm btn-outline-secondary w-100 mt-2 fw-semibold" id="resetFilterBtn">
                        🔄 Tampilkan Semua Jadwal
                    </button>
                </div>
            </div>
        </div>

        <!-- AGENDA TERJADWAL (KANAN) -->
        <div class="col-md-8 col-lg-9">
            <div class="card border-0 shadow-sm rounded-3 p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0">📆 Agenda Terjadwal</h5>
                    <span class="badge bg-light text-dark border px-3 py-2 fw-normal" id="selectedDateLabel">
                        Menampilkan Semua Tanggal
                    </span>
                </div>

                <div class="d-flex flex-column gap-3" id="agendaList">
                    @forelse($jadwal as $item)
                        @php
                            // Format tanggal dipastikan YYYY-MM-DD
                            $cleanTanggal = \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d');
                        @endphp
                        <div class="card border-0 bg-light rounded-3 agenda-item" data-tanggal="{{ $cleanTanggal }}">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-3">
                                        <!-- Jam -->
                                        <div class="border-end pe-3 text-center style-jam">
                                            <div class="fw-bold text-dark fs-5">{{ $item->jam_mulai }}</div>
                                            <div class="text-muted small">{{ $item->jam_selesai }}</div>
                                        </div>
                                        
                                        <!-- Detail Mahasiswa -->
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">👤 {{ $item->nama_mahasiswa }}</h6>
                                            <p class="text-muted small mb-1">
                                                <strong>Topik:</strong> {{ $item->topik }}
                                            </p>
                                            <span class="text-secondary small">
                                                📍 <strong>Lokasi/Metode:</strong> {{ $item->lokasi ?? '-' }} ({{ $cleanTanggal }})
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Badge Metode -->
                                    <div>
                                        @if(strtolower($item->metode) == 'online')
                                            <span class="badge bg-success px-3 py-2 rounded-pill">Online</span>
                                        @else
                                            <span class="badge bg-primary px-3 py-2 rounded-pill">Tatap Muka</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- AKSI TOMBOL PENOLAKAN & RESCHEDULE -->
                                <div class="d-flex justify-content-end gap-2 mt-3 pt-2 border-top">
                                    <button class="btn btn-outline-danger btn-sm px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#tolakJadwalModal{{ $item->id }}">
                                        ✖ Tolak 
                                    </button>
                                    <button class="btn btn-outline-primary btn-sm px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#editJadwalModal{{ $item->id }}">
                                        📅 Ubah Jadwal
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- MODAL TOLAK JADWAL -->
                        <div class="modal fade" id="tolakJadwalModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg rounded-3">
                                    <div class="modal-header border-bottom-0">
                                        <h5 class="modal-title fw-bold text-danger">🔴 Penolakan Jadwal Bimbingan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('permintaan.tolak', $item->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body p-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold text-dark small">Catatan Penolakan <span class="text-danger">*</span></label>
                                                <textarea class="form-control" name="catatan_dosen" rows="3" placeholder="Masukkan alasan pembatalan/penolakan..." required>{{ $item->catatan_dosen }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0 d-flex justify-content-end gap-2">
                                            <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger px-4 fw-semibold">✖ Batalkan Jadwal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- MODAL UBAH JADWAL -->
                        <div class="modal fade" id="editJadwalModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg rounded-3">
                                    <div class="modal-header border-bottom-0">
                                        <h5 class="modal-title fw-bold text-primary">📅 Ubah Jadwal Bimbingan</h5>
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
                                                <input type="date" class="form-control" name="tanggal" value="{{ $cleanTanggal }}" required>
                                            </div>
                                            <div class="row g-2 mb-3">
                                                <div class="col-6">
                                                    <label class="form-label fw-semibold text-dark small">Jam Mulai</label>
                                                    <input type="time" class="form-control" name="jam_mulai" value="{{ $item->jam_mulai }}" required>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label fw-semibold text-dark small">Jam Selesai</label>
                                                    <input type="time" class="form-control" name="jam_selesai" value="{{ $item->jam_selesai }}" required>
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
                                                <input type="text" class="form-control" name="lokasi" value="{{ $item->lokasi }}" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label fw-semibold text-dark small">Catatan Perubahan</label>
                                                <textarea class="form-control" name="catatan_dosen" rows="2">{{ $item->catatan_dosen }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0 d-flex justify-content-end gap-2">
                                            <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary px-4 fw-semibold">✔ Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-info text-center py-4 mb-0" id="emptyAlert">
                            Belum ada agenda bimbingan yang dijadwalkan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT FILTER KALENDER INTERAKTIF REAL-TIME -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarGrid = document.getElementById('calendarGrid');
    const selectedDateLabel = document.getElementById('selectedDateLabel');
    const resetFilterBtn = document.getElementById('resetFilterBtn');
    const agendaItems = document.querySelectorAll('.agenda-item');

    // Ambil daftar tanggal yang memiliki agenda dari database/HTML
    const datesWithAgenda = new Set();
    const allDatesArray = [];

    agendaItems.forEach(item => {
        let rawDate = item.dataset.tanggal;
        if (rawDate) {
            // Ambil hanya bagian YYYY-MM-DD
            let cleanDate = rawDate.split(' ')[0];
            datesWithAgenda.add(cleanDate);
            allDatesArray.push(cleanDate);
        }
    });

    // DINAMIS REAL-TIME: Ambil bulan dan tahun berjalan
    const today = new Date();
    let currentYear = today.getFullYear();
    let currentMonth = today.getMonth();

    // Jika ada agenda, prioritaskan menampilkan bulan dari agenda pertama
    if (allDatesArray.length > 0) {
        const parts = allDatesArray[0].split('-');
        if (parts.length === 3) {
            currentYear = parseInt(parts[0]);
            currentMonth = parseInt(parts[1]) - 1;
        }
    }

    const monthNames = [
        "Januari", "Februari", "Maret", "April", "Mei", "Juni", 
        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
    ];

    function renderCalendar(year, month) {
        calendarGrid.innerHTML = '';
        document.getElementById('monthYearTitle').innerText = `${monthNames[month]} ${year}`;

        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        // Koreksi offset hari (Senin = 0, Minggu = 6)
        let startingDay = (firstDay === 0) ? 6 : firstDay - 1;

        // Slot kosong sebelum tanggal 1
        for (let i = 0; i < startingDay; i++) {
            const emptySlot = document.createElement('div');
            emptySlot.classList.add('calendar-empty-slot');
            calendarGrid.appendChild(emptySlot);
        }

        // Render angka tanggal
        for (let day = 1; day <= daysInMonth; day++) {
            const formattedDay = String(day).padStart(2, '0');
            const formattedMonth = String(month + 1).padStart(2, '0');
            const dateString = `${year}-${formattedMonth}-${formattedDay}`;

            const dayBtn = document.createElement('button');
            dayBtn.classList.add('btn', 'btn-light', 'btn-date');
            dayBtn.innerText = day;
            dayBtn.dataset.date = dateString;

            // Beri penanda blok/highlight jika tanggal ini ada dalam daftar agenda
            if (datesWithAgenda.has(dateString)) {
                dayBtn.classList.add('has-agenda');
            }

            // Event Klik Filter Tanggal
            dayBtn.addEventListener('click', function () {
                document.querySelectorAll('.btn-date').forEach(btn => {
                    btn.classList.remove('active-date');
                });

                this.classList.add('active-date');
                filterAgenda(dateString);
            });

            calendarGrid.appendChild(dayBtn);
        }
    }

    // Fungsi Filter Daftar Agenda
    function filterAgenda(selectedDate) {
        selectedDateLabel.innerText = `Menampilkan Tanggal: ${selectedDate}`;
        let visibleCount = 0;

        agendaItems.forEach(item => {
            let itemDate = item.dataset.tanggal.split(' ')[0];
            if (itemDate === selectedDate) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        // Pesan jika tanggal tidak ada agenda
        let noDataMsg = document.getElementById('noDataMsg');
        if (visibleCount === 0) {
            if (!noDataMsg) {
                noDataMsg = document.createElement('div');
                noDataMsg.id = 'noDataMsg';
                noDataMsg.className = 'alert alert-warning text-center py-3 my-2';
                noDataMsg.innerText = 'Tidak ada agenda bimbingan pada tanggal ini.';
                document.getElementById('agendaList').appendChild(noDataMsg);
            }
        } else if (noDataMsg) {
            noDataMsg.remove();
        }
    }

    // Reset Filter
    resetFilterBtn.addEventListener('click', function () {
        document.querySelectorAll('.btn-date').forEach(btn => {
            btn.classList.remove('active-date');
        });
        selectedDateLabel.innerText = 'Menampilkan Semua Tanggal';
        agendaItems.forEach(item => item.style.display = 'block');

        const noDataMsg = document.getElementById('noDataMsg');
        if (noDataMsg) noDataMsg.remove();
    });

    // Navigasi Bulan
    document.getElementById('prevMonth').addEventListener('click', function () {
        currentMonth--;
        if (currentMonth < 0) { currentMonth = 11; currentYear--; }
        renderCalendar(currentYear, currentMonth);
    });

    document.getElementById('nextMonth').addEventListener('click', function () {
        currentMonth++;
        if (currentMonth > 11) { currentMonth = 0; currentYear++; }
        renderCalendar(currentYear, currentMonth);
    });

    // Inisialisasi awal
    renderCalendar(currentYear, currentMonth);
});
</script>
@endsection