<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->onDelete('cascade');
            $table->string('topik');                  // Contoh: Bimbingan KRS / Pengajuan Skripsi
            $table->text('catatan_mahasiswa');        // Keluhan atau pertanyaan mahasiswa
            $table->text('tanggapan_dosen')->nullable(); // Balasan dari dosen
            $table->string('file_lampiran')->nullable(); // File pendukung
            $table->enum('status', ['pending', 'revisi', 'disetujui'])->default('pending');
            $table->dateTime('jadwal_temu')->nullable(); // Jika ada agenda tatap muka
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi');
    }
};