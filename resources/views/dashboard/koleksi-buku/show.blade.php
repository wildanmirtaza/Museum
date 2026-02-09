@extends('layouts.app')

@section('title', 'Detail Buku - ' . $koleksiBuku->judul)

@push('styles')
    <style>
        .book-header {
            background: linear-gradient(135deg, #1d4ed8, #1e3a8a);
            color: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }

        .book-header h2 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .book-header .subtitle {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .detail-section {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .detail-section h5 {
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #e5e7eb;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 200px 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .detail-row:last-child {
            margin-bottom: 0;
        }

        .detail-label {
            font-weight: 600;
            color: #6b7280;
            font-size: 0.95rem;
        }

        .detail-value {
            color: #1f2937;
            font-size: 0.95rem;
        }

        .badge-stok {
            font-size: 0.85rem;
            padding: 0.5rem 0.75rem;
        }

        .action-buttons {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            font-size: 0.95rem;
        }

        .meta-info {
            font-size: 0.85rem;
            color: #9ca3af;
        }

        @media (max-width: 768px) {
            .detail-row {
                grid-template-columns: 1fr;
                gap: 0.5rem;
            }

            .detail-label {
                font-weight: 700;
                color: #6b7280;
                font-size: 0.9rem;
            }
        }
    </style>
@endpush

@section('content')
    <!-- Back Button -->
    <div class="mb-3">
        <a href="{{ route('koleksi-buku.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>

    <!-- Header -->
    <div class="book-header">
        <h2>{{ $koleksiBuku->judul }}</h2>
        <p class="subtitle mb-0">
            <i class="fas fa-user me-2"></i>{{ $koleksiBuku->penulis }}
        </p>
        @if ($koleksiBuku->isbn)
            <small class="meta-info">ISBN: {{ $koleksiBuku->isbn }}</small>
        @endif
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Informasi Utama -->
            <div class="detail-section">
                <h5>Informasi Utama</h5>

                <div class="detail-row">
                    <div class="detail-label">Judul Buku</div>
                    <div class="detail-value">{{ $koleksiBuku->judul }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Penulis</div>
                    <div class="detail-value">{{ $koleksiBuku->penulis }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Penerbit</div>
                    <div class="detail-value">{{ $koleksiBuku->penerbit }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Tahun Terbit</div>
                    <div class="detail-value">{{ $koleksiBuku->tahun_terbit }}</div>
                </div>

                @if ($koleksiBuku->isbn)
                    <div class="detail-row">
                        <div class="detail-label">ISBN</div>
                        <div class="detail-value">{{ $koleksiBuku->isbn }}</div>
                    </div>
                @endif

                <div class="detail-row">
                    <div class="detail-label">Kategori</div>
                    <div class="detail-value">
                        <span class="badge bg-info">{{ $koleksiBuku->kategori }}</span>
                    </div>
                </div>

                @if ($koleksiBuku->jumlah_halaman)
                    <div class="detail-row">
                        <div class="detail-label">Jumlah Halaman</div>
                        <div class="detail-value">{{ $koleksiBuku->jumlah_halaman }} halaman</div>
                    </div>
                @endif
            </div>

            <!-- Informasi Stok & Kondisi -->
            <div class="detail-section">
                <h5>Stok & Kondisi</h5>

                <div class="detail-row">
                    <div class="detail-label">Stok Tersedia</div>
                    <div class="detail-value">
                        <span class="badge bg-secondary badge-stok">{{ $koleksiBuku->stok }} Eksemplar</span>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Kondisi</div>
                    <div class="detail-value">
                        @if ($koleksiBuku->kondisi == 'Baik')
                            <span class="badge bg-success badge-stok">
                                <i class="fas fa-check-circle me-1"></i>Baik
                            </span>
                        @elseif($koleksiBuku->kondisi == 'Cukup')
                            <span class="badge bg-warning badge-stok">
                                <i class="fas fa-exclamation-circle me-1"></i>Cukup
                            </span>
                        @else
                            <span class="badge bg-danger badge-stok">
                                <i class="fas fa-times-circle me-1"></i>Rusak
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            @if ($koleksiBuku->deskripsi)
                <!-- Deskripsi -->
                <div class="detail-section">
                    <h5>Deskripsi</h5>
                    <p class="detail-value">{{ nl2br(e($koleksiBuku->deskripsi)) }}</p>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Action Buttons -->
            <div class="detail-section">
                <h5>Aksi</h5>
                @auth
                    @if (auth()->user()->isAdmin())
                        <div class="action-buttons d-flex flex-column">
                            <a href="{{ route('koleksi-buku.edit', $koleksiBuku) }}" class="btn btn-warning action-btn">
                                <i class="fas fa-edit"></i>Edit Buku
                            </a>
                            <button type="button" class="btn btn-danger action-btn"
                                onclick="openDeleteModal('{{ route('koleksi-buku.destroy', $koleksiBuku) }}', '{{ $koleksiBuku->judul }}')">
                                <i class="fas fa-trash"></i>Hapus Buku
                            </button>
                        </div>
                    @endif
                @endauth
            </div>

            <!-- Metadata -->
            <div class="detail-section">
                <h5>Informasi Sistem</h5>

                <div class="detail-row">
                    <div class="detail-label">ID</div>
                    <div class="detail-value">{{ $koleksiBuku->id }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Dibuat</div>
                    <div class="detail-value">
                        {{ $koleksiBuku->created_at->format('d M Y H:i') }}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Diperbarui</div>
                    <div class="detail-value">
                        {{ $koleksiBuku->updated_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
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
                    <p class="text-danger small">Aksi ini tidak dapat dibatalkan!</p>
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
@endsection

@push('scripts')
    <script>
        function openDeleteModal(action, itemName) {
            document.getElementById('deleteForm').action = action;
            document.getElementById('deleteItemName').textContent = itemName;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    </script>
@endpush
