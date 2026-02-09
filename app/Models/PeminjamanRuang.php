<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeminjamanRuang extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_ruang';

    protected $fillable = [
        'nama_peminjam',
        'tanggal_pinjam',
        'dasar_peminjaman',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
    ];
}
