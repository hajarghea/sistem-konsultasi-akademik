<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    use HasFactory;

    protected $table = 'konsultasis';

    protected $fillable = [
        'nama_mahasiswa',
        'nim',
        'program_studi',
        'semester',
        'dosen_nama',   
        'nip',          
        'topik',
        'keluhan',
        'status',
        'tanggal',
        'jam',          
        'jam_mulai',
        'jam_selesai',
        'metode',
        'lokasi',
        'catatan_dosen',
        'tindak_lanjut',
        'mahasiswa_id',
    ];

    /**
     * Konversi tipe data otomatis (Sangat berguna untuk API Mobile)
     */
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'semester' => 'integer',
    ];

    /**
     * Relasi ke Model Mahasiswa
     */
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }
}