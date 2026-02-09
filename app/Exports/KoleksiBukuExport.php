<?php

namespace App\Exports;

use App\Models\KoleksiBuku;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class KoleksiBukuExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    protected $startDate;
    protected $endDate;
    protected $kategori;
    protected $templateOnly;

    public function __construct($startDate = null, $endDate = null, $kategori = null, $templateOnly = false)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->kategori = $kategori;
        $this->templateOnly = $templateOnly;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // If template only, return empty collection (only headers will be shown)
        if ($this->templateOnly) {
            return collect([]);
        }

        $query = KoleksiBuku::query();

        // Apply filters if provided
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [$this->startDate, $this->endDate]);
        }

        if ($this->kategori) {
            $query->where('kategori', $this->kategori);
        }

        return $query->select(
            'judul',
            'penulis',
            'penerbit',
            'tahun_terbit',
            'isbn',
            'kategori',
            'jumlah_halaman',
            'deskripsi',
            'stok',
            'kondisi'
        )->get();
    }

    /**
     * Set the heading row
     */
    public function headings(): array
    {
        return [
            'Judul Buku',
            'Penulis',
            'Penerbit',
            'Tahun Terbit',
            'ISBN',
            'Kategori',
            'Jumlah Halaman',
            'Deskripsi',
            'Stok',
            'Kondisi'
        ];
    }

    /**
     * Set column widths
     */
    public function columnWidths(): array
    {
        return [
            'A' => 25,     // Judul
            'B' => 15,     // Penulis
            'C' => 15,     // Penerbit
            'D' => 12,     // Tahun Terbit
            'E' => 15,     // ISBN
            'F' => 15,     // Kategori
            'G' => 15,     // Jumlah Halaman
            'H' => 20,     // Deskripsi
            'I' => 8,      // Stok
            'J' => 12,     // Kondisi
        ];
    }

    /**
     * Style the sheet
     */
    public function styles($sheet)
    {
        $sheet->getStyle('1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1D4ED8'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);

        // Apply alignment to data rows
        $sheet->getStyle('A:J')->applyFromArray([
            'alignment' => [
                'vertical' => Alignment::VERTICAL_TOP,
                'wrapText' => true,
            ],
        ]);

        // Set height for header row
        $sheet->getRowDimension(1)->setRowHeight(25);

        // Add borders to all cells with data
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A1:J' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC'],
                ],
            ],
        ]);

        // Alternate row colors
        for ($i = 2; $i <= $lastRow; $i++) {
            if ($i % 2 == 0) {
                $sheet->getStyle('A' . $i . ':J' . $i)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F3F4F6'],
                    ],
                ]);
            }
        }

        return $sheet->getStyle('A:J');
    }
}
