<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berkas extends Model
{
    use HasFactory;

    // Nama tabel di database (opsional jika sesuai standar, tapi bagus untuk memastikan)
    protected $table = 'berkas';

    // PENTING: Daftar kolom yang diizinkan untuk diisi via Form (Mass Assignment)
    protected $fillable = [
        'no_lp',
        'nama_korban',
        'rumah_sakit',
        'tanggal_masuk',
        'tanggal_diselesaikan',
        'status',
    ];
}