<?php

namespace App\Exports;

use App\Models\PeminjamanRuang;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PeminjamanRuangExport implements FromArray, WithTitle, WithStyles
{
    protected $from;
    protected $to;

    public function __construct($from = null, $to = null)
    {
        $this->from = $from;
        $this->to = $to;
    }

    /**
     * @return array
     */
    public function array(): array
    {
        $query = PeminjamanRuang::query()->orderBy('tanggal_pinjam', 'asc');

        if ($this->from) {
            $query->whereDate('tanggal_pinjam', '>=', $this->from);
        }

        if ($this->to) {
            $query->whereDate('tanggal_pinjam', '<=', $this->to);
        }

        $data = $query->get();

        // Build array with headers
        $array = [
            ['Tanggal Peminjaman', 'Peminjam', 'Dasar Peminjaman', 'Keterangan'],
        ];

        // Add data rows
        foreach ($data as $item) {
            $array[] = [
                $item->tanggal_pinjam ? $item->tanggal_pinjam->format('d-m-Y') : null,
                $item->nama_peminjam,
                $item->dasar_peminjaman,
                $item->keterangan ?? '-',
            ];
        }

        // Add summary row if data exists
        if ($data->count() > 0) {
            $array[] = [];
            $array[] = [
                'TOTAL',
                $data->count() . ' data',
                '',
                '',
            ];
        }

        return $array;
    }

    public function title(): string
    {
        return 'Peminjaman Ruang';
    }

    public function styles($worksheet)
    {
        // Header styling
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '10b981']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ];

        // Apply header style to first row
        $worksheet->getStyle('A1:D1')->applyFromArray($headerStyle);

        // Set column widths
        $worksheet->getColumnDimension('A')->setWidth(18);
        $worksheet->getColumnDimension('B')->setWidth(25);
        $worksheet->getColumnDimension('C')->setWidth(30);
        $worksheet->getColumnDimension('D')->setWidth(35);

        // Apply borders and center alignment to all data rows
        $highestRow = $worksheet->getHighestRow();
        for ($row = 2; $row <= $highestRow; $row++) {
            $worksheet->getStyle('A' . $row . ':D' . $row)->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            // Center align tanggal column
            $worksheet->getStyle('A' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Left align text columns
            $worksheet->getStyle('B' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $worksheet->getStyle('C' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $worksheet->getStyle('D' . $row)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_LEFT);

            // Style summary row (TOTAL)
            if ($worksheet->getCell('A' . $row)->getValue() === 'TOTAL') {
                $worksheet->getStyle('A' . $row . ':D' . $row)->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'e5e7eb']
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER
                    ],
                ]);
            }

            // Alternating row colors
            if ($row > 1 && $worksheet->getCell('A' . $row)->getValue() !== 'TOTAL') {
                if ($row % 2 == 0) {
                    $worksheet->getStyle('A' . $row . ':D' . $row)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('f3f4f6');
                }
            }
        }
    }
}
