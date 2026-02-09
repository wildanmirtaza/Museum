<?php

namespace App\Http\Controllers;


use App\Models\Pengunjung;

class DashboardController extends Controller
{
    public function index()
    {
        // Get today's visitor count
        $hariIni = Pengunjung::hariIni()->first();
        $pengunjungHariIni = $hariIni ? $hariIni->total : 0;

        // Get total all visitors (sum of accessor `total` on the collection)
        $totalPengunjung = Pengunjung::get()->sum('total');

        // Get data for chart - last 30 days
        $chartData = Pengunjung::where('tanggal', '>=', now()->subDays(29))
            ->orderBy('tanggal', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'tanggal' => $item->tanggal,
                    'tanggal_formatted' => \Carbon\Carbon::parse($item->tanggal)->format('d M'),
                    'paud' => $item->paud ?? 0,
                    'sd' => $item->sd ?? 0,
                    'smp' => $item->smp ?? 0,
                    'sma' => $item->sma ?? 0,
                    'wna' => $item->wna ?? 0,
                    'umum' => $item->umum ?? 0,
                    'penelitian' => $item->penelitian ?? 0,
                    'total' => $item->total ?? 0,
                ];
            });

        return view('dashboard.index', [
            'pengunjungHariIni' => $pengunjungHariIni,
            'totalPengunjung' => $totalPengunjung,
            'chartData' => $chartData,
        ]);
    }
}
