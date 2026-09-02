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
        Schema::table('konsultasis', function (Blueprint $table) {
            // Mengubah tipe kolom status menjadi VARCHAR(50)
            $table->string('status', 50)->default('Menunggu Konfirmasi')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('konsultasis', function (Blueprint $table) {
            // Mengembalikan struktur jika di-rollback
            $table->string('status', 255)->change();
        });
    }
};