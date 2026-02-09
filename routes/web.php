<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengunjungController;
use App\Http\Controllers\PeminjamanRuangController;
use App\Http\Controllers\KoleksiBukuController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect('/login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Protected Routes - Semua halaman memerlukan login dan admin role
Route::middleware(['auth', 'admin'])->group(function () {
    // Dashboard Routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pengunjung Routes
    Route::prefix('pengunjung')->name('pengunjung.')->group(function () {
        Route::get('/hari-ini', [PengunjungController::class, 'hariIni'])->name('hari-ini');
        Route::get('/riwayat', [PengunjungController::class, 'index'])->name('index'); // Replaces /riwayat-pengunjung
        Route::get('/statistik', [PengunjungController::class, 'statistik'])->name('statistik'); // Replaces /statistik-institusi
        
        // API/Ajax Routes
        Route::get('/details', [PengunjungController::class, 'getDetailsByCategory'])->name('details');
        Route::get('/data', [PengunjungController::class, 'getPengunjungByTanggal'])->name('data');
        Route::post('/quick-add', [PengunjungController::class, 'quickIncrement'])->name('quick-add');
        Route::post('/quick-add-with-detail', [PengunjungController::class, 'quickIncrementWithDetail'])->name('quick-add-detail');
        Route::post('/quick-minus', [PengunjungController::class, 'quickDecrement'])->name('quick-minus');
        Route::post('/quick-add-gratis', [PengunjungController::class, 'quickAddGratis'])->name('quick-add-gratis');
        Route::post('/quick-minus-gratis', [PengunjungController::class, 'quickMinusGratis'])->name('quick-minus-gratis');
        Route::post('/update-gratis', [PengunjungController::class, 'updateGratis'])->name('update-gratis');
        Route::put('/detail/{id}', [PengunjungController::class, 'updateDetail'])->name('detail.update');
        Route::delete('/detail/{id}', [PengunjungController::class, 'deleteDetail'])->name('detail.destroy');
        
        // Export/Import
        Route::get('/template', [PengunjungController::class, 'downloadTemplate'])->name('template');
        Route::get('/export', [PengunjungController::class, 'export'])->name('export');
        Route::get('/export-institusi', [PengunjungController::class, 'exportInstitusi'])->name('export-institusi');
        Route::post('/import', [PengunjungController::class, 'import'])->name('import');
    });
    
    // Standard Resource Routes for Pengunjung (store, update, destroy)
    Route::resource('pengunjung', PengunjungController::class)->except(['index', 'create', 'show', 'edit']);

    // Legacy Redirects (Optional, to keep old links working if any)
    Route::redirect('/riwayat-pengunjung', '/pengunjung/riwayat');
    Route::redirect('/statistik-institusi', '/pengunjung/statistik');
    Route::redirect('/pengunjung-hari-ini', '/pengunjung/hari-ini');

    // Peminjaman Ruang Routes
    Route::prefix('peminjaman-ruang')->name('peminjaman-ruang.')->group(function () {
        Route::get('/template', [PeminjamanRuangController::class, 'downloadTemplate'])->name('template');
        Route::get('/export', [PeminjamanRuangController::class, 'export'])->name('export');
        Route::post('/import', [PeminjamanRuangController::class, 'import'])->name('import');
    });
    Route::resource('peminjaman-ruang', PeminjamanRuangController::class);

    // Koleksi Buku Routes
    Route::prefix('koleksi-buku')->name('koleksi-buku.')->group(function () {
        Route::get('/template', [KoleksiBukuController::class, 'downloadTemplate'])->name('template');
        Route::get('/export', [KoleksiBukuController::class, 'export'])->name('export');
        Route::post('/import', [KoleksiBukuController::class, 'import'])->name('import');
    });
    Route::resource('koleksi-buku', KoleksiBukuController::class);

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
});
