<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('konsultasis', function (Blueprint $table) {
            $table->id();
            
            // Data Mahasiswa & Permintaan
            $table->string('nama_mahasiswa');
            $table->string('nim');
            $table->string('program_studi');
            $table->integer('semester');
            $table->string('topik');
            $table->text('keluhan');
            
            // Status Permintaan
            $table->enum('status', ['menunggu', 'diterima', 'ditolak', 'dijadwalkan', 'selesai'])->default('menunggu');
            
            // Data Jadwal Konsultasi (diisi saat Dosen mengatur jadwal)
            $table->date('tanggal')->nullable();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->string('metode')->nullable(); // Tatap Muka / Online
            $table->string('lokasi')->nullable(); // Ruang Dosen / Link Zoom/GMeet
            $table->text('catatan_dosen')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konsultasis');
    }
};