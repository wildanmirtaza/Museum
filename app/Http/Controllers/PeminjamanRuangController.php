<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanRuang;
use App\Http\Requests\StorePeminjamanRuangRequest;
use App\Http\Requests\UpdatePeminjamanRuangRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PeminjamanRuangExport;

class PeminjamanRuangController extends Controller
{
    /**
     * Menampilkan daftar data peminjaman ruang.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'desc');
        $query = PeminjamanRuang::orderBy('tanggal_pinjam', $sort);
        
        // Filter rentang tanggal: menerima tanggal_mulai/tanggal_selesai atau start_date/end_date
        $start = $request->input('tanggal_mulai') ?? $request->input('start_date');
        $end = $request->input('tanggal_selesai') ?? $request->input('end_date');

        if ($start) {
            $query->whereDate('tanggal_pinjam', '>=', $start);
        }

        if ($end) {
            $query->whereDate('tanggal_pinjam', '<=', $end);
        }

        // Pencarian (berdasarkan peminjam, dasar_peminjaman, atau keterangan)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_peminjam', 'like', "%{$search}%")
                    ->orWhere('dasar_peminjaman', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $perPage = (int) $request->input('per_page', 10);
        $peminjaman = $query->paginate($perPage)->appends($request->except('page'));

        // Statistik untuk kartu informasi
        $totalPeminjaman = PeminjamanRuang::count();
        $bulanIniCount = PeminjamanRuang::whereMonth('tanggal_pinjam', Carbon::now()->month)
            ->whereYear('tanggal_pinjam', Carbon::now()->year)
            ->count();
        $mingguIniCount = PeminjamanRuang::whereBetween('tanggal_pinjam', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek(),
        ])->count();
        $hariIniCount = PeminjamanRuang::whereDate('tanggal_pinjam', Carbon::today())->count();

        return view('dashboard.peminjaman-ruang.index', compact(
            'peminjaman',
            'totalPeminjaman',
            'bulanIniCount',
            'mingguIniCount',
            'hariIniCount'
        ));
    }

    /**
     * Menampilkan form untuk membuat data baru.
     */
    public function create()
    {
        return view('dashboard.peminjaman-ruang.create');
    }

    /**
     * Menyimpan data peminjaman baru ke database.
     */
    public function store(StorePeminjamanRuangRequest $request)
    {
        try {
            PeminjamanRuang::create($request->validated());

            return redirect()->route('peminjaman-ruang.index')
                ->with('success', 'Data peminjaman ruang berhasil disimpan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan peminjaman: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Menampilkan detail data tertentu.
     */
    public function show(PeminjamanRuang $peminjamanRuang)
    {
        return view('dashboard.peminjaman-ruang.show', compact('peminjamanRuang'));
    }

    /**
     * Menampilkan form untuk mengedit data.
     */
    public function edit(PeminjamanRuang $peminjamanRuang)
    {
        return view('dashboard.peminjaman-ruang.edit', compact('peminjamanRuang'));
    }

    /**
     * Memperbarui data di database.
     */
    public function update(UpdatePeminjamanRuangRequest $request, PeminjamanRuang $peminjamanRuang)
    {
        try {
            $peminjamanRuang->update($request->validated());

            return redirect()->route('peminjaman-ruang.index')
                ->with('success', 'Data peminjaman ruang berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui peminjaman: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Menghapus data dari database.
     */
    public function destroy(PeminjamanRuang $peminjamanRuang)
    {
        try {
            $peminjamanRuang->delete();

            return redirect()->route('peminjaman-ruang.index')
                ->with('success', 'Data peminjaman ruang berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus peminjaman: ' . $e->getMessage());
        }
    }

    /**
     * Mengekspor data peminjaman ke Excel.
     */
    public function export(Request $request)
    {
        $from = $request->input('tanggal_mulai') ?? $request->input('start_date');
        $to = $request->input('tanggal_selesai') ?? $request->input('end_date');

        $fileName = 'peminjaman_ruang_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new PeminjamanRuangExport($from, $to), $fileName);
    }

    /**
     * Mengimport data peminjaman dari Excel/CSV.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx,csv'
        ]);

        try {
            $import = new \App\Imports\PeminjamanRuangImport();
            Excel::import($import, $request->file('file'));

            if ($import->rowCount > 0) {
                return redirect()->back()->with('success', 'Berhasil mengimport ' . $import->rowCount . ' data peminjaman ruang!');
            } else {
                return redirect()->back()->with('warning', 'Tidak ada data yang diimport. Periksa format file Anda.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengimport data: ' . $e->getMessage());
        }
    }

    /**
     * Mengunduh template untuk keperluan import.
     */
    public function downloadTemplate()
    {
        $path = public_path('templates/Template_Peminjaman_Ruang.xlsx');
        return response()->download($path);
    }
}
