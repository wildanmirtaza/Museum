<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PengunjungDetail extends Model
{
    use HasFactory;

    protected $table = 'pengunjung_detail';

    protected $fillable = [
        'pengunjung_id',
        'kategori',
        'institusi',
        'jumlah',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'created_at' => 'datetime',
    ];

    /**
     * Relasi ke Pengunjung
     */
    public function pengunjung()
    {
        return $this->belongsTo(Pengunjung::class);
    }

    /**
     * Get top institusi by kategori
     */
    public static function topInstitusiByKategori($kategori, $limit = 10, $startDate = null, $endDate = null)
    {
        $query = self::select('institusi', DB::raw('SUM(jumlah) as total_pengunjung'), DB::raw('COUNT(*) as frekuensi_kunjungan'))
            ->where('kategori', $kategori)
            ->groupBy('institusi')
            ->orderBy('total_pengunjung', 'desc');

        if ($startDate && $endDate) {
            $query->whereHas('pengunjung', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('tanggal', [$startDate, $endDate]);
            });
        }

        return $query->limit($limit)->get();
    }

    /**
     * Get all institusi with statistics
     */
    public static function getAllInstitusiStats($startDate = null, $endDate = null)
    {
        $query = self::select(
            'kategori',
            'institusi',
            DB::raw('SUM(jumlah) as total_pengunjung'),
            DB::raw('COUNT(*) as frekuensi_kunjungan'),
            DB::raw('AVG(jumlah) as rata_rata_per_kunjungan')
        )
            ->groupBy('kategori', 'institusi')
            ->orderBy('kategori')
            ->orderBy('total_pengunjung', 'desc');

        if ($startDate && $endDate) {
            $query->whereHas('pengunjung', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('tanggal', [$startDate, $endDate]);
            });
        }

        return $query->get();
    }
}
