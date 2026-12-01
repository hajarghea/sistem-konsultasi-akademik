<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah 'mahasiswas' menjadi 'mahasiswa'
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('nama');
        });
    }

    public function down(): void
    {
        // Ubah 'mahasiswas' menjadi 'mahasiswa'
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->dropColumn('foto');
        });
    }
};