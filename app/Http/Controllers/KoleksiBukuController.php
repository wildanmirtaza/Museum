<?php

namespace App\Http\Controllers;

use App\Models\KoleksiBuku;
use App\Exports\KoleksiBukuExport;
use App\Imports\KoleksiBukuImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class KoleksiBukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = KoleksiBuku::orderBy('created_at', 'desc');

        // Search (by judul, penulis, penerbit, kategori, isbn)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%")
                    ->orWhere('penerbit', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        // Filter by kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        // Filter by kondisi
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->input('kondisi'));
        }

        $perPage = (int) $request->input('per_page', 10);
        $koleksiBuku = $query->paginate($perPage)->appends($request->except('page'));

        // Statistics for cards
        $totalBuku = KoleksiBuku::count();
        $totalStok = KoleksiBuku::sum('stok');
        $kondisiBaik = KoleksiBuku::where('kondisi', 'Baik')->count();
        $kondisiRusak = KoleksiBuku::where('kondisi', 'Rusak')->count();

        // Get unique categories for filter
        $kategoriBuku = KoleksiBuku::select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('dashboard.koleksi-buku.index', compact(
            'koleksiBuku',
            'totalBuku',
            'totalStok',
            'kondisiBaik',
            'kondisiRusak',
            'kategoriBuku'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.koleksi-buku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:100',
            'penerbit' => 'required|string|max:100',
            'tahun_terbit' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'isbn' => 'nullable|string|max:20',
            'kategori' => 'required|string|max:50',
            'jumlah_halaman' => 'nullable|integer|min:1',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:Baik,Cukup,Rusak',
        ]);

        try {
            KoleksiBuku::create($validated);

            return redirect()->route('koleksi-buku.index')
                ->with('success', 'Data buku berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan buku: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(KoleksiBuku $koleksiBuku)
    {
        return view('dashboard.koleksi-buku.show', compact('koleksiBuku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KoleksiBuku $koleksiBuku)
    {
        return view('dashboard.koleksi-buku.edit', compact('koleksiBuku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KoleksiBuku $koleksiBuku)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:100',
            'penerbit' => 'required|string|max:100',
            'tahun_terbit' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'isbn' => 'nullable|string|max:20',
            'kategori' => 'required|string|max:50',
            'jumlah_halaman' => 'nullable|integer|min:1',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:Baik,Cukup,Rusak',
        ]);

        try {
            $koleksiBuku->update($validated);

            return redirect()->route('koleksi-buku.index')
                ->with('success', 'Data buku berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui buku: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KoleksiBuku $koleksiBuku)
    {
        try {
            $koleksiBuku->delete();

            return redirect()->route('koleksi-buku.index')
                ->with('success', 'Data buku berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus buku: ' . $e->getMessage());
        }
    }

    /**
     * Export koleksi buku to Excel
     */
    public function export(Request $request)
    {
        try {
            $fileName = 'koleksi_buku_' . date('Y-m-d_H-i-s') . '.xlsx';

            return Excel::download(
                new KoleksiBukuExport(
                    $request->input('start_date'),
                    $request->input('end_date'),
                    $request->input('kategori')
                ),
                $fileName
            );
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengexport data: ' . $e->getMessage());
        }
    }

    /**
     * Download template for import
     */
    public function downloadTemplate()
    {
        try {
            $fileName = 'template_koleksi_buku.xlsx';

            return Excel::download(
                new KoleksiBukuExport(null, null, null, true),
                $fileName
            );
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal download template: ' . $e->getMessage());
        }
    }



    /**
     * Import koleksi buku from Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file.required' => 'File harus dipilih',
            'file.mimes' => 'File harus berformat .xlsx, .xls, atau .csv',
            'file.max' => 'Ukuran file maksimal 5MB',
        ]);

        try {
            $file = $request->file('file');
            $import = new KoleksiBukuImport();
            $data = Excel::toArray($import, $file);

            $successCount = 0;
            $failCount = 0;
            $errors = [];

            foreach ($data[0] as $rowIndex => $row) {
                if (empty($row['judul_buku'] ?? $row['judul'] ?? null)) {
                    $failCount++;
                    continue;
                }

                try {
                    $import->model($row);
                    $successCount++;
                } catch (\Exception $e) {
                    $failCount++;
                    $errors[] = "Baris " . ($rowIndex + 2) . ": " . $e->getMessage();
                }
            }

            $message = "Import berhasil: {$successCount} buku ditambahkan/diperbarui";
            if ($failCount > 0) {
                $message .= ", {$failCount} baris gagal";
            }

            return redirect()->route('koleksi-buku.index')
                ->with('success', $message)
                ->with('errors', $errors);
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Validasi data gagal: ' . json_encode($e->errors()));
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mengimport data: ' . $e->getMessage());
        }
    }
}
