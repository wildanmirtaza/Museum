@extends('layouts.app')

@section('title', 'Riwayat Pengunjung - Museum')
@section('breadcrumb', 'Riwayat Pengunjung')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/riwayat-pengunjung.css') }}">
@endpush

@section('content')
    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-2">
                Riwayat Pengunjung
            </h2>
            <p class="text-muted mb-0">Data histori pengunjung museum</p>
        </div>
        <div class="col-md-4 text-end">
            @auth
                @if (auth()->user()->isAdmin())
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="fas fa-file-import me-1"></i>Import Excel
                    </button>
                @endif
            @endauth
        </div>
    </div>

    <!-- Summary Cards -->
    @if (isset($startDate) && isset($endDate))
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="summary-card shadow-lg" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="position-relative" style="z-index: 1;">
                            <div class="text-white-50">Total Hari</div>
                            <div class="summary-value">{{ number_format($totalHari) }}</div>
                            <div class="small opacity-75">Dalam periode ini</div>
                        </div>
                        <i class="fas fa-calendar-alt fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-card shadow-lg" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="position-relative" style="z-index: 1;">
                            <div class="text-white-50">Total Pengunjung</div>
                            <div class="summary-value">{{ number_format($totalPengunjung) }}</div>
                            <div class="small opacity-75">Semua kategori</div>
                        </div>
                        <i class="fas fa-users fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-card shadow-lg" style="background: linear-gradient(135deg, #8b5cf6, #6d28d9);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="position-relative" style="z-index: 1;">
                            <div class="text-white-50">Rata-rata/Hari</div>
                            <div class="summary-value">{{ number_format($averagePerDay) }}</div>
                            <div class="small opacity-75">Pengunjung per hari</div>
                        </div>
                        <i class="fas fa-chart-line fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Filter & Search Section -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" id="searchInput"
                            placeholder="Cari berdasarkan tanggal..." onkeyup="searchTable()">
                    </div>
                </div>
                <div class="col-md-2">
                    <select class="form-select" onchange="changePerPage(this.value)">
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 per halaman</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per halaman</option>
                        <option value="31" {{ request('per_page') == 31 ? 'selected' : '' }}>31 per halaman</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per halaman</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per halaman</option>
                    </select>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-primary position-relative me-2" data-bs-toggle="modal"
                        data-bs-target="#filterModal">
                        <i class="fas fa-filter me-1"></i>Filter Periode
                        @if (request('start_date') || request('end_date'))
                            <span
                                class="filter-badge">{{ (request('start_date') ? 1 : 0) + (request('end_date') ? 1 : 0) }}</span>
                        @endif
                    </button>
                    <button class="btn btn-success" onclick="exportExcel()">
                        <i class="fas fa-file-export me-1"></i>Export Excel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0 fw-bold">
                    Data Riwayat
                </h5>
                @if (isset($startDate) && isset($endDate))
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                        <i class="fas fa-calendar-alt me-1"></i>
                        Periode: {{ \Carbon\Carbon::parse($startDate)->locale('id')->translatedFormat('j F Y') }}
                        - {{ \Carbon\Carbon::parse($endDate)->locale('id')->translatedFormat('j F Y') }}
                    </span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th class="fw-bold">Tanggal</th>
                            <th class="text-center fw-bold">PAUD</th>
                            <th class="text-center fw-bold">SD</th>
                            <th class="text-center fw-bold">SMP</th>
                            <th class="text-center fw-bold">SMA</th>
                            <th class="text-center fw-bold">WNA</th>
                            <th class="text-center fw-bold">Umum</th>
                            <th class="text-center fw-bold">Penelitian</th>
                            <th class="text-center fw-bold">Gratis</th>
                            <th class="text-center fw-bold">Total</th>
                            @if (auth()->check() && auth()->user()->isAdmin())
                                <th class="text-center fw-bold">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                            <tr id="row-{{ $item->id }}" data-tanggal="{{ $item->tanggal }}">
                                <td class="fw-bold">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('j F Y') }}
                                </td>
                                <td class="text-center" id="data-paud">
                                    <x-pengunjung-table-cell :value="$item->paud" category="paud" :tanggal="$item->tanggal" />
                                </td>
                                <td class="text-center" id="data-sd">
                                    <x-pengunjung-table-cell :value="$item->sd" category="sd" :tanggal="$item->tanggal" />
                                </td>
                                <td class="text-center" id="data-smp">
                                    <x-pengunjung-table-cell :value="$item->smp" category="smp" :tanggal="$item->tanggal" />
                                </td>
                                <td class="text-center" id="data-sma">
                                    <x-pengunjung-table-cell :value="$item->sma" category="sma" :tanggal="$item->tanggal" />
                                </td>
                                <td class="text-center" id="data-wna">
                                    <x-pengunjung-table-cell :value="$item->wna" category="wna" :tanggal="$item->tanggal" />
                                </td>
                                <td class="text-center" id="data-umum">
                                    <x-pengunjung-table-cell :value="$item->umum" category="umum" :tanggal="$item->tanggal" />
                                </td>
                                <td class="text-center" id="data-penelitian">
                                    <x-pengunjung-table-cell :value="$item->penelitian" category="penelitian" :tanggal="$item->tanggal" />
                                </td>
                                <td class="text-center" id="data-gratis">
                                    <x-pengunjung-table-cell :value="$item->gratis" category="gratis" :tanggal="$item->tanggal"
                                        type="gratis" />
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary rounded-pill fs-6 px-3 py-2"
                                        id="data-total">{{ $item->total }}</span>
                                </td>
                                @if (auth()->check() && auth()->user()->isAdmin())
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-warning" type="button"
                                            data-bs-toggle="tooltip" data-bs-placement="left"
                                            title="Untuk mengedit, klik angka pada tabel">
                                            <i class="fas fa-info-circle me-1"></i>Cara Edit
                                        </button>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->check() && auth()->user()->isAdmin() ? '11' : '10' }}"
                                    class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-calendar-times fa-3x mb-3 opacity-50"></i>
                                        <h5>Belum Ada Data</h5>
                                        @if (request('start_date') || request('end_date'))
                                            <p>Tidak ada data pengunjung pada rentang tanggal yang dipilih</p>
                                            <button class="btn btn-sm btn-primary" onclick="resetFilter()">
                                                <i class="fas fa-times me-1"></i>Hapus Filter
                                            </button>
                                        @else
                                            <p>Belum ada riwayat pengunjung</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if (method_exists($data, 'hasPages') && $data->hasPages())
            <div class="card-footer bg-white border-0">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 py-3">
                    <div class="text-muted small">
                        Menampilkan <strong>{{ $data->firstItem() }}</strong> sampai
                        <strong>{{ $data->lastItem() }}</strong>
                        dari <strong>{{ $data->total() }}</strong> hasil
                    </div>
                    <nav class="pagination-wrapper">
                        {{ $data->links('pagination::bootstrap-5') }}
                    </nav>
                </div>
            </div>
        @endif
    </div>

    <!-- Filter Modal -->
    <div class="modal fade" id="filterModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">
                        Filter Periode
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ url('/riwayat-pengunjung') }}" method="GET">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-calendar-check text-success me-1"></i>Dari Tanggal
                            </label>
                            <input type="date" class="form-control" name="start_date"
                                value="{{ request('start_date') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-calendar-times text-danger me-1"></i>Sampai Tanggal
                            </label>
                            <input type="date" class="form-control" name="end_date"
                                value="{{ request('end_date') }}">
                        </div>

                        @if (request('per_page'))
                            <input type="hidden" name="per_page" value="{{ request('per_page') }}">
                        @endif
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" onclick="resetFilter()">
                            <i class="fas fa-undo me-1"></i>Reset
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check me-1"></i>Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Import Modal -->
    @auth
        @if (auth()->user()->isAdmin())
            <div class="modal fade" id="importModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header border-0 bg-primary bg-opacity-10">
                            <h5 class="modal-title fw-bold">
                                <i class="fas fa-file-import text-primary me-2"></i>Import Data Excel
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ url('/pengunjung/import') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <div class="alert alert-info d-flex align-items-start" role="alert">
                                    <i class="fas fa-info-circle me-2 mt-1"></i>
                                    <div>
                                        <strong>Format File:</strong>
                                        <ul class="mb-0 mt-2">
                                            <li>File harus berformat .xlsx, .xls, atau .csv</li>
                                            <li>Kolom yang diperlukan: <code class="small">tanggal, paud, sd, smp, sma, wna,
                                                    umum, penelitian, gratis</code></li>
                                            <li>Tanggal harus dalam format YYYY-MM-DD</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Pilih File Excel</label>
                                    <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv"
                                        required>
                                </div>

                                <div class="text-center">
                                    <a href="{{ url('/pengunjung/template') }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-download me-1"></i>Download Template
                                    </a>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload me-1"></i>Upload & Import
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endauth

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 bg-danger bg-opacity-10">
                    <h5 class="modal-title fw-bold text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Apakah Anda yakin ingin menghapus data pengunjung pada tanggal:</p>
                    <p class="fw-bold text-danger fs-5" id="deleteTanggal"></p>
                    <p class="text-muted small mb-0">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                        <i class="fas fa-trash me-1"></i>Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    @include('components.pengunjung-modal')
    @include('components.detail-category-modal')

@endsection

@push('scripts')
    <script src="{{ asset('js/riwayat-pengunjung.js') }}"></script>
    <script>
        // Filter Functions
        function resetFilter() {
            window.location.href = '{{ url('/riwayat-pengunjung') }}';
        }

        // Pagination Function
        function changePerPage(perPage) {
            const url = new URL(window.location.href);
            url.searchParams.set('per_page', perPage);
            url.searchParams.set('page', 1);
            window.location.href = url.toString();
        }

        // Toast Notification
        function showToast(message, type) {
            const toastContainer = document.createElement('div');
            toastContainer.className = 'position-fixed top-0 end-0 p-3';
            toastContainer.style.zIndex = '9999';

            const toast = document.createElement('div');
            toast.className = `toast align-items-center text-white bg-${type} border-0`;
            toast.setAttribute('role', 'alert');
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;

            toastContainer.appendChild(toast);
            document.body.appendChild(toastContainer);

            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();

            toast.addEventListener('hidden.bs.toast', function() {
                toastContainer.remove();
            });
        }
    </script>
@endpush
