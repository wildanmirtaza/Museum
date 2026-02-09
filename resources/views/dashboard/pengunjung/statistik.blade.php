@extends('layouts.app')

@section('title', 'Statistik Institusi - Museum')
@section('breadcrumb', 'Statistik Institusi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <style>
        .summary-card {
            border-radius: 12px;
            padding: 1.5rem;
            color: white;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .summary-value {
            font-size: 2rem;
            font-weight: bold;
            margin: 0.5rem 0;
        }

        .kategori-table {
            border-radius: 12px;
            overflow: hidden;
        }

        .kategori-header {
            background: linear-gradient(135deg, #1e3a8a, #1e40af);
            color: white;
            padding: 1rem;
            font-weight: 600;
            border-radius: 12px 12px 0 0;
        }
    </style>
@endpush

@section('content')
    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-2">
                Statistik Institusi
            </h2>
            <p class="text-muted mb-0">Analisa kunjungan institusi ke museum</p>
        </div>
        <div class="col-md-4 text-end">
            <div class="d-inline-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#filterModal">
                    <i class="fas fa-filter me-1"></i>Filter
                </button>
                <button class="btn btn-success" onclick="exportInstitusi()">
                    <i class="fas fa-file-export me-1"></i>Export Excel
                </button>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    @if ($statistikPerKategori && $statistikPerKategori->count() > 0)
        <div class="row g-4 mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="summary-card shadow-lg" style="background: linear-gradient(135deg, #3b82f6, #1e40af);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="position-relative" style="z-index: 1;">
                            <div class="text-white-50">Total Institusi</div>
                            <div class="summary-value">{{ $totalInstitusi ?? 0 }}</div>
                            <div class="small opacity-75">Institusi unik</div>
                        </div>
                        <i class="fas fa-building fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="summary-card shadow-lg" style="background: linear-gradient(135deg, #10b981, #047857);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="position-relative" style="z-index: 1;">
                            <div class="text-white-50">Total Kunjungan</div>
                            <div class="summary-value">{{ $totalKunjungan ?? 0 }}</div>
                            <div class="small opacity-75">Semua periode</div>
                        </div>
                        <i class="fas fa-calendar-check fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="summary-card shadow-lg" style="background: linear-gradient(135deg, #8b5cf6, #6d28d9);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="position-relative" style="z-index: 1;">
                            <div class="text-white-50">Total Pengunjung</div>
                            <div class="summary-value">{{ $totalPengunjung ?? 0 }}</div>
                            <div class="small opacity-75">Semua kategori</div>
                        </div>
                        <i class="fas fa-users fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="summary-card shadow-lg" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="position-relative" style="z-index: 1;">
                            <div class="text-white-50">Kategori</div>
                            <div class="summary-value">{{ $statistikPerKategori->count() }}</div>
                            <div class="small opacity-75">Tipe institusi</div>
                        </div>
                        <i class="fas fa-layer-group fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Per Kategori -->
        @foreach ($statistikPerKategori as $kategori => $items)
            <div class="card border-0 shadow-sm kategori-table mb-4">
                <div class="kategori-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <i class="fas fa-layer-group me-2"></i>{{ strtoupper($kategori) }}
                        </div>
                        <div class="d-flex gap-2 align-items-center">
                            <span class="badge bg-white text-primary">
                                <i class="fas fa-calendar-alt me-1"></i>
                                Periode:
                                {{ \Carbon\Carbon::parse($startDate)->locale('id')->translatedFormat('j F Y') }}
                                -
                                {{ \Carbon\Carbon::parse($endDate)->locale('id')->translatedFormat('j F Y') }}
                            </span>
                            <span class="badge bg-white text-primary">{{ $items->count() }}
                                {{ $kategori === 'wna' ? 'negara' : 'institusi' }}</span>
                        </div>
                    </div>
                </div>
                <div class="table-responsive mb-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">#</th>
                                <th>{{ $kategori === 'wna' ? 'Nama Negara' : 'Nama Institusi' }}</th>
                                <th class="text-center" width="15%">Pengunjung</th>
                                <th class="text-center" width="12%">Frekuensi</th>
                                <th class="text-center" width="15%">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $index => $item)
                                <tr>
                                    <td>
                                        <span class="badge bg-primary bg-opacity-75">{{ $index + 1 }}</span>
                                    </td>
                                    <td>{{ $item->institusi }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-info bg-opacity-75">{{ $item->total_pengunjung ?? 0 }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span
                                            class="badge bg-success bg-opacity-75">{{ $item->frekuensi_kunjungan ?? 0 }}x</span>
                                    </td>
                                    <td class="text-center">
                                        <small
                                            class="text-muted">{{ number_format($item->rata_rata_per_kunjungan ?? 0, 1) }}</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    @else
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Belum ada data.</strong> <a href="{{ url('/pengunjung-hari-ini') }}" class="alert-link">Input data
                pengunjung</a> untuk melihat statistik.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter Modal -->
    <div class="modal fade" id="filterModal" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Filter Statistik
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ url('/statistik-institusi') }}" method="GET">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="kategori">
                                <option value="">Semua Kategori</option>
                                <option value="paud" {{ $kategori == 'paud' ? 'selected' : '' }}>PAUD</option>
                                <option value="sd" {{ $kategori == 'sd' ? 'selected' : '' }}>SD</option>
                                <option value="smp" {{ $kategori == 'smp' ? 'selected' : '' }}>SMP</option>
                                <option value="sma" {{ $kategori == 'sma' ? 'selected' : '' }}>SMA</option>
                                <option value="wna" {{ $kategori == 'wna' ? 'selected' : '' }}>WNA</option>
                                <option value="umum" {{ $kategori == 'umum' ? 'selected' : '' }}>Umum</option>
                                <option value="penelitian" {{ $kategori == 'penelitian' ? 'selected' : '' }}>Penelitian
                                </option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Dari Tanggal</label>
                            <input type="date" class="form-control" name="start_date" value="{{ $startDate }}">
                        </div>
                        <div class="mb-0">
                            <label class="form-label">Sampai Tanggal</label>
                            <input type="date" class="form-control" name="end_date" value="{{ $endDate }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="resetFilter()">
                            <i class="fas fa-undo me-1"></i>Reset
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check me-1"></i>Terapkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function resetFilter() {
            window.location.href = '{{ url('/statistik-institusi') }}';
        }

        function exportInstitusi() {
            let url = '{{ url('/pengunjung/export-institusi') }}';
            const params = new URLSearchParams();
            if ('{{ $startDate }}') params.append('start_date', '{{ $startDate }}');
            if ('{{ $endDate }}') params.append('end_date', '{{ $endDate }}');
            // Jangan kirim parameter kategori - export semua kategori
            window.location.href = url + (params.toString() ? '?' + params : '');
        }
    </script>
@endpush
