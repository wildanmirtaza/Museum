@extends('layouts.app')

@section('title', 'Dashboard - Museum')
@section('breadcrumb', 'Dashboard')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold">Dashboard Museum</h2>
        <p class="text-muted">Sistem manajemen data pengunjung museum</p>
    </div>

    <!-- Stats Overview -->
    <div class="row g-3 mb-4">
        <x-stat-card title="Pengunjung Hari Ini" :value="$pengunjungHariIni" icon="calendar-day" color="primary" />

        <x-stat-card title="Total Pengunjung" :value="$totalPengunjung" icon="users" color="info" />
    </div>

    <!-- Chart Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            Grafik Pengunjung Harian (30 Hari Terakhir)
                        </h5>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-primary" id="btnTotal"
                                onclick="switchChartView('total')">
                                <i class="fas fa-chart-line me-1"></i>Total
                            </button>
                            <button type="button" class="btn btn-outline-primary" id="btnKategori"
                                onclick="switchChartView('kategori')">
                                <i class="fas fa-layer-group me-1"></i>Per Kategori
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body chart-container">
                    @if ($chartData->count() > 0)
                        <canvas id="visitorsChart"></canvas>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Tidak ada data pengunjung untuk ditampilkan
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden JSON Data for JavaScript -->
    <script type="application/json" id="chartDataJson">
        {!! $chartData->toJson() !!}
    </script>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="{{ asset('js/dashboard.js') }}"></script>
@endpush
