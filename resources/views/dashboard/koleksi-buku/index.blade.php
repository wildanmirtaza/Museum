@extends('layouts.app')

@section('title', 'Koleksi Buku - Museum')

@push('styles')
    <style>
        .summary-card {
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            color: white;
            position: relative;
            overflow: hidden;
            transition: all 0.25s ease;
        }

        .summary-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.12) !important;
        }

        .summary-card::before {
            content: "";
            position: absolute;
            top: -45%;
            right: -15%;
            width: 180px;
            height: 180px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }

        .summary-value {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0.35rem 0;
        }

        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }

        .action-btn {
            padding: 0.35rem 0.75rem;
            font-size: 0.85rem;
            margin: 0 0.25rem;
        }

        .badge-kondisi {
            padding: 0.35rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Pagination Styling */
        .pagination {
            margin: 0;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .pagination .page-link {
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
            font-size: 0.9rem;
            color: #0d6efd;
            transition: all 0.2s ease;
        }

        .pagination .page-link:hover {
            color: #fff;
            background-color: #0d6efd;
            border-color: #0d6efd;
            transform: translateY(-2px);
        }

        .pagination .page-item.active .page-link {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: #fff;
            box-shadow: 0 2px 8px rgba(13, 110, 253, 0.3);
        }

        .pagination .page-item.disabled .page-link {
            color: #6c757d;
            border-color: #dee2e6;
            cursor: not-allowed;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0;
        }
    </style>
@endpush

@section('content')
    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-2">Koleksi Buku</h2>
            <p class="text-muted mb-0">Kelola data koleksi buku museum</p>
        </div>
        <div class="col-md-6 text-end">
            @auth
                @if (auth()->user()->isAdmin())
                    <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="fas fa-file-import me-2"></i>Import Excel
                    </button>
                    <a href="{{ route('koleksi-buku.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Tambah Buku Baru
                    </a>
                @endif
            @endauth
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="summary-card shadow-sm" style="background: linear-gradient(135deg, #1d4ed8, #1e3a8a);">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="position-relative" style="z-index: 1;">
                        <div class="text-white-50">Total Buku</div>
                        <div class="summary-value">{{ $totalBuku }}</div>
                        <div class="small opacity-75">Judul</div>
                    </div>
                    <i class="fas fa-book fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="summary-card shadow-sm" style="background: linear-gradient(135deg, #059669, #047857);">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="position-relative" style="z-index: 1;">
                        <div class="text-white-50">Total Stok</div>
                        <div class="summary-value">{{ $totalStok }}</div>
                        <div class="small opacity-75">Eksemplar</div>
                    </div>
                    <i class="fas fa-boxes fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="summary-card shadow-sm" style="background: linear-gradient(135deg, #16a34a, #15803d);">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="position-relative" style="z-index: 1;">
                        <div class="text-white-50">Kondisi Baik</div>
                        <div class="summary-value">{{ $kondisiBaik }}</div>
                        <div class="small opacity-75">Buku</div>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="summary-card shadow-sm" style="background: linear-gradient(135deg, #dc2626, #b91c1c);">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="position-relative" style="z-index: 1;">
                        <div class="text-white-50">Kondisi Rusak</div>
                        <div class="summary-value">{{ $kondisiRusak }}</div>
                        <div class="small opacity-75">Buku</div>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Section -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('koleksi-buku.index') }}" id="filterForm">
                <div class="row g-3 align-items-center">
                    <div class="col-md-3">
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" name="search" id="searchInput"
                                placeholder="Cari judul, penulis, penerbit..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="kategori" id="kategoriFilter" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoriBuku as $kat)
                                <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>
                                    {{ $kat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="kondisi" id="kondisiFilter" onchange="this.form.submit()">
                            <option value="">Semua Kondisi</option>
                            <option value="Baik" {{ request('kondisi') == 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Cukup" {{ request('kondisi') == 'Cukup' ? 'selected' : '' }}>Cukup</option>
                            <option value="Rusak" {{ request('kondisi') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="per_page" onchange="this.form.submit()">
                            <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 per halaman
                            </option>
                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per halaman
                            </option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per halaman
                            </option>
                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per halaman
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3 text-end">
                        <div class="d-flex gap-2 justify-content-end">
                            @if (request()->hasAny(['search', 'kategori', 'kondisi']))
                                <a href="{{ route('koleksi-buku.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>Reset
                                </a>
                            @endif
                            @auth
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('koleksi-buku.export') }}" class="btn btn-success">
                                        <i class="fas fa-file-excel me-1"></i>Export
                                    </a>
                                @endif
                            @endauth
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if ($koleksiBuku->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 4%">No</th>
                                <th style="width: 25%">Judul Buku</th>
                                <th style="width: 15%">Penulis</th>
                                <th style="width: 12%">Penerbit</th>
                                <th style="width: 8%">Tahun</th>
                                <th style="width: 10%">Kategori</th>
                                <th style="width: 8%">Stok</th>
                                <th style="width: 8%">Kondisi</th>
                                <th class="pe-4" style="width: 10%; text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($koleksiBuku as $buku)
                                <tr style="cursor: pointer;"
                                    onclick="viewBook('{{ route('koleksi-buku.show', $buku) }}')">
                                    <td class="ps-4">
                                        {{ ($koleksiBuku->currentPage() - 1) * $koleksiBuku->perPage() + $loop->iteration }}
                                    </td>
                                    <td>
                                        <strong>{{ $buku->judul }}</strong>
                                        @if ($buku->isbn)
                                            <br><small class="text-muted">ISBN: {{ $buku->isbn }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $buku->penulis }}</td>
                                    <td>{{ $buku->penerbit }}</td>
                                    <td>{{ $buku->tahun_terbit }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $buku->kategori }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $buku->stok }}</span>
                                    </td>
                                    <td>
                                        @if ($buku->kondisi == 'Baik')
                                            <span class="badge bg-success badge-kondisi">Baik</span>
                                        @elseif($buku->kondisi == 'Cukup')
                                            <span class="badge bg-warning badge-kondisi">Cukup</span>
                                        @else
                                            <span class="badge bg-danger badge-kondisi">Rusak</span>
                                        @endif
                                    </td>
                                    <td class="pe-4" onclick="event.stopPropagation();">
                                        <div class="d-flex justify-content-center gap-2">
                                            @auth
                                                @if (auth()->user()->isAdmin())
                                                    <a href="{{ route('koleksi-buku.edit', $buku) }}"
                                                        class="btn btn-sm btn-warning action-btn" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-danger action-btn"
                                                        onclick="openDeleteModal('{{ route('koleksi-buku.destroy', $buku) }}', '{{ $buku->judul }}')"
                                                        title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endif
                                            @endauth
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if (method_exists($koleksiBuku, 'hasPages') && $koleksiBuku->hasPages())
                    <div class="card-footer bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 py-3">
                            <div class="text-muted small">
                                Menampilkan <strong>{{ $koleksiBuku->firstItem() }}</strong> sampai
                                <strong>{{ $koleksiBuku->lastItem() }}</strong>
                                dari <strong>{{ $koleksiBuku->total() }}</strong> hasil
                            </div>
                            <nav class="pagination-wrapper">
                                {{ $koleksiBuku->links('pagination::bootstrap-5') }}
                            </nav>
                        </div>
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-book-open text-muted fa-3x mb-3"></i>
                    <p class="text-muted">Tidak ada data buku</p>
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('koleksi-buku.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i>Tambah Buku Pertama
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus buku: <strong id="deleteItemName"></strong>?</p>
                </div>
                <div class="modal-footer">
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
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
                                <i class="fas fa-file-import text-primary me-2"></i>Import Koleksi Buku
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('koleksi-buku.import') }}" method="POST" enctype="multipart/form-data"
                            id="importForm">
                            @csrf
                            <div class="modal-body">
                                <div class="alert alert-info d-flex align-items-start" role="alert">
                                    <i class="fas fa-info-circle me-2 mt-1"></i>
                                    <div>
                                        <strong>Format File:</strong>
                                        <ul class="mb-0 mt-2">
                                            <li>File harus berformat .xlsx, .xls, atau .csv</li>
                                            <li>Kolom yang diperlukan: <code class="small">Judul Buku/Judul</code></li>
                                            <li>Kolom opsional: Penulis, Penerbit, Tahun Terbit, ISBN, Kategori, Jumlah Halaman,
                                                Deskripsi, Stok, Kondisi</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Pilih File Excel</label>
                                    <div class="input-group">
                                        <input type="file" class="form-control" id="fileInput" name="file"
                                            accept=".xlsx,.xls,.csv" required>
                                    </div>
                                    <small class="text-muted d-block mt-2">Ukuran maksimal: 5MB</small>
                                </div>

                                <div class="text-center">
                                    <a href="{{ route('koleksi-buku.template') }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-download me-1"></i>Download Template
                                    </a>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary" id="importSubmitBtn">
                                    <i class="fas fa-upload me-1"></i>Upload & Import
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endauth
@endsection

@push('scripts')
    <script>
        function openDeleteModal(action, itemName) {
            document.getElementById('deleteForm').action = action;
            document.getElementById('deleteItemName').textContent = itemName;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        function viewBook(url) {
            window.location.href = url;
        }
    </script>
@endpush
