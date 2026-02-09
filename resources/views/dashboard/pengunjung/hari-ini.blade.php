@extends('layouts.app')

@section('title', 'Pengunjung Hari Ini - Museum')
@section('breadcrumb', 'Pengunjung Hari Ini')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pengunjung-hari-ini.css') }}">
@endpush

@section('content')
    <!-- Header dengan Date Card -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-2">
                Pengunjung Hari Ini
            </h2>
            <p class="text-muted mb-0">Data pengunjung yang berkunjung pada hari ini</p>
        </div>
        <div class="col-md-4">
            <div class="date-info-card text-center">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="fas fa-calendar-day fa-2x"></i>
                    <div class="text-start">
                        <div class="fw-bold fs-5">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('DD MMM YYYY') }}</div>
                        <div class="opacity-75">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Add Section (Admin Only) -->
    @auth
        @if (auth()->user()->isAdmin())
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3 cursor-pointer"
                    onclick="document.getElementById('toggleBtn').click()" style="cursor: pointer;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-plus text-primary"></i>
                            <h5 class="mb-0 fw-bold">Tambah Pengunjung</h5>
                        </div>
                        <button class="btn btn-sm btn-light" type="button" id="toggleBtn" data-bs-toggle="collapse"
                            data-bs-target="#quickAddCollapse" onclick="event.stopPropagation()">
                            <i class="fas fa-chevron-down" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>
                <div class="collapse show" id="quickAddCollapse">
                    <div class="card-body">
                        @php
                            $categories = [
                                ['key' => 'paud', 'label' => 'PAUD', 'color' => 'primary', 'icon' => 'child'],
                                ['key' => 'sd', 'label' => 'SD', 'color' => 'success', 'icon' => 'graduation-cap'],
                                ['key' => 'smp', 'label' => 'SMP', 'color' => 'info', 'icon' => 'book'],
                                ['key' => 'sma', 'label' => 'SMA', 'color' => 'warning', 'icon' => 'book-open'],
                                ['key' => 'wna', 'label' => 'WNA', 'color' => 'danger', 'icon' => 'globe'],
                                ['key' => 'umum', 'label' => 'Umum', 'color' => 'secondary', 'icon' => 'users'],
                                ['key' => 'penelitian', 'label' => 'Penelitian', 'color' => 'dark', 'icon' => 'flask'],
                            ];
                        @endphp
                        <x-quick-add-categories :categories="$categories" />
                    </div>
                </div>
            </div>
        @endif
    @endauth

    <!-- Data Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-bold">
                Data Pengunjung
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center fw-bold">PAUD</th>
                            <th class="text-center fw-bold">SD</th>
                            <th class="text-center fw-bold">SMP</th>
                            <th class="text-center fw-bold">SMA</th>
                            <th class="text-center fw-bold">WNA</th>
                            <th class="text-center fw-bold">Umum</th>
                            <th class="text-center fw-bold">Penelitian</th>
                            <th class="text-center fw-bold">Gratis</th>
                            <th class="text-center fw-bold">Total</th>
                            @auth
                                <th class="text-center fw-bold">Aksi</th>
                            @endauth
                        </tr>
                    </thead>
                    <tbody id="dataTableBody">
                        @php
                            $data = \App\Models\Pengunjung::hariIni()->first();
                        @endphp

                        @if ($data)
                            <tr data-id="{{ $data->id }}" data-tanggal="{{ $data->tanggal }}">
                                @foreach (['paud', 'sd', 'smp', 'sma', 'wna', 'umum', 'penelitian'] as $category)
                                    <td class="text-center" id="data-{{ $category }}">
                                        <x-pengunjung-table-cell :value="$data->$category" :category="$category" :tanggal="$data->tanggal" />
                                    </td>
                                @endforeach
                                <td class="text-center" id="data-gratis">
                                    <x-pengunjung-table-cell :value="$data->gratis" category="gratis" :tanggal="$data->tanggal"
                                        type="gratis" />
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary rounded-pill fs-6 px-3 py-2"
                                        id="data-total">{{ $data->total }}</span>
                                </td>
                                @auth
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-warning" type="button" data-bs-toggle="tooltip"
                                            data-bs-placement="left" title="Untuk mengedit, klik angka pada tabel">
                                            <i class="fas fa-info-circle me-1"></i>Cara Edit
                                        </button>
                                    </td>
                                @endauth
                            </tr>
                        @else
                            <tr id="emptyRow">
                                <td colspan="{{ auth()->check() ? '10' : '9' }}" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                                        <h5>Belum Ada Data</h5>
                                        <p>Gunakan tombol <strong>Tambah Pengunjung</strong> di atas untuk menambahkan
                                            pengunjung
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Input Institusi -->
    <div class="modal fade" id="institusiModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0" id="institusiModalHeader">
                    <h5 class="modal-title fw-bold" id="institusiModalTitle">
                        <i class="fas fa-school me-2"></i><span id="institusiModalLabel">Input Institusi</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="institusi-kategori">

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-building text-primary me-1"></i><span id="institusiFormLabel">Nama
                                Institusi</span> *
                        </label>
                        <input type="text" class="form-control" id="institusi-nama"
                            placeholder="Contoh: SD 2 Sukodono, SMP Negeri 1 Surabaya" required>
                        <div class="form-text" id="institusiFormText">Nama lengkap sekolah/institusi/organisasi</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-users text-success me-1"></i>Jumlah Pengunjung *
                        </label>
                        <input type="number" class="form-control" id="institusi-jumlah" value="1" min="1"
                            required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="button" class="btn btn-primary" id="institusiSubmitBtn" onclick="submitInstitusi()">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Pengunjung Gratis -->
    <div class="modal fade" id="gratisModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0 bg-success bg-opacity-10">
                    <h5 class="modal-title fw-bold">
                        Tambah Pengunjung Gratis
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-building text-info me-1"></i>Institusi *
                        </label>
                        <input type="text" class="form-control" id="gratis-institusi"
                            placeholder="Contoh: Kepolisian, Kabupaten, Sekolah XYZ" required>
                        <small class="text-muted">Nama institusi/lembaga pengunjung</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="fas fa-users text-success me-1"></i>Jumlah *</label>
                        <input type="number" class="form-control" id="gratis-jumlah" value="1" min="1"
                            required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="button" class="btn btn-success" onclick="submitGratis()">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    @include('components.pengunjung-modal')
    @include('components.detail-category-modal')

@endsection

@push('scripts')
    <script>
        // Set auth check for JavaScript
        window.isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
    </script>
    <script src="{{ asset('js/pengunjung-hari-ini.js') }}"></script>
