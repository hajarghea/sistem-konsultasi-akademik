<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    protected $fillable = [
        'nim',
        'nama',
        'jurusan',
        'angkatan',
        'dosen_id', // ID Dosen pembimbing/pengampu
    ];

    // Relasi ke Model Dosen
    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    // Relasi ke Model Konsultasi (Satu mahasiswa punya banyak riwayat bimbingan)
    public function konsultasi()
    {
        return $this->hasMany(Konsultasi::class, 'mahasiswa_id');
    }
}