@extends('layouts.app')

@section('title', 'Detail Peminjaman Ruang - ' . $peminjamanRuang->nama_peminjam)

@push('styles')
    <style>
        .peminjaman-header {
            background: linear-gradient(135deg, #059669, #047857);
            color: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }

        .peminjaman-header h2 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .peminjaman-header .subtitle {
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
        <a href="{{ route('peminjaman-ruang.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>

    <!-- Header -->
    <div class="peminjaman-header">
        <h2>{{ $peminjamanRuang->nama_peminjam }}</h2>
        <p class="subtitle mb-0">
            <i class="fas fa-calendar-day me-2"></i>{{ \Carbon\Carbon::parse($peminjamanRuang->tanggal_pinjam)->translatedFormat('l, d F Y') }}
        </p>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Informasi Utama -->
            <div class="detail-section">
                <h5>Informasi Peminjaman</h5>

                <div class="detail-row">
                    <div class="detail-label">Nama Peminjam</div>
                    <div class="detail-value">{{ $peminjamanRuang->nama_peminjam }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Dasar Peminjaman</div>
                    <div class="detail-value">{{ $peminjamanRuang->dasar_peminjaman }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Tanggal Peminjaman</div>
                    <div class="detail-value">{{ \Carbon\Carbon::parse($peminjamanRuang->tanggal_pinjam)->translatedFormat('d F Y') }}</div>
                </div>
            </div>

            @if ($peminjamanRuang->keterangan)
                <!-- Keterangan -->
                <div class="detail-section">
                    <h5>Keterangan / Keperluan</h5>
                    <p class="detail-value">{{ nl2br(e($peminjamanRuang->keterangan)) }}</p>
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
                            <a href="{{ route('peminjaman-ruang.edit', $peminjamanRuang) }}" class="btn btn-warning action-btn">
                                <i class="fas fa-edit"></i>Edit Peminjaman
                            </a>
                            <button type="button" class="btn btn-danger action-btn"
                                onclick="openDeleteModal('{{ route('peminjaman-ruang.destroy', $peminjamanRuang) }}', '{{ $peminjamanRuang->nama_peminjam }}')">
                                <i class="fas fa-trash"></i>Hapus Peminjaman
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
                    <div class="detail-value">{{ $peminjamanRuang->id }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Dibuat</div>
                    <div class="detail-value">
                        {{ $peminjamanRuang->created_at->format('d M Y H:i') }}
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Diperbarui</div>
                    <div class="detail-value">
                        {{ $peminjamanRuang->updated_at->format('d M Y H:i') }}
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
                    <p>Apakah Anda yakin ingin menghapus data peminjaman atas nama: <strong id="deleteItemName"></strong>?</p>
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
