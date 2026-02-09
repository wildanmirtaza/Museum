<?php

namespace App\Imports;

use App\Models\PeminjamanRuang;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class PeminjamanRuangImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public $rowCount = 0;

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Menangani berbagai variasi nama kolom header
        $namaPeminjam = $row['nama_peminjam'] ?? $row['peminjam'] ?? $row['nama'] ?? null;
        $tanggalRaw = $row['tanggal_pinjam'] ?? $row['tanggal_peminjaman'] ?? $row['tanggal'] ?? null;
        $dasarPeminjaman = $row['dasar_peminjaman'] ?? $row['dasar'] ?? null;
        $keterangan = $row['keterangan'] ?? $row['ket'] ?? null;

        // Lewati jika kolom wajib (nama peminjam atau tanggal) kosong
        if (empty($namaPeminjam) || empty($tanggalRaw)) {
            return null;
        }

        try {
            // Menangani format tanggal
            if (is_numeric($tanggalRaw)) {
                // Jika formatnya angka (format serial Excel)
                $tanggalPinjam = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($tanggalRaw);
            } else {
                // Mencoba memparsing teks tanggal
                $tanggalPinjam = Carbon::parse($tanggalRaw);
            }
        } catch (\Exception $e) {
            // Gunakan tanggal hari ini jika gagal memparsing, atau bisa juga dicatat errornya
            $tanggalPinjam = now();
        }

        $this->rowCount++;

        return new PeminjamanRuang([
            'nama_peminjam'     => $namaPeminjam,
            'tanggal_pinjam'    => $tanggalPinjam,
            'dasar_peminjaman'  => $dasarPeminjaman,
            'keterangan'        => $keterangan,
        ]);
    }
}
