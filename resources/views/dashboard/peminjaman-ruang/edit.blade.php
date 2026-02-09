@extends('layouts.app')

@section('title', 'Edit Peminjaman Ruang - Museum')
@section('breadcrumb', 'Edit Peminjaman Ruang')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-2">
                        <i class="fas fa-edit text-warning me-2"></i>Edit Peminjaman Ruang
                    </h2>
                    <p class="text-muted mb-0">Perbarui data peminjaman ruang</p>
                </div>
                <a href="{{ route('peminjaman-ruang.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('peminjaman-ruang.update', $peminjamanRuang) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Tanggal Pinjam -->
                            <div class="col-md-6 mb-4">
                                <label for="tanggal_pinjam" class="form-label fw-bold">
                                    <i class="fas fa-calendar text-danger me-1"></i>
                                    Tanggal Peminjaman <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                                    id="tanggal_pinjam" name="tanggal_pinjam"
                                    value="{{ old('tanggal_pinjam', $peminjamanRuang->tanggal_pinjam->format('Y-m-d')) }}"
                                    required>
                                @error('tanggal_pinjam')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nama Peminjam -->
                            <div class="col-md-6 mb-4">
                                <label for="nama_peminjam" class="form-label fw-bold">
                                    <i class="fas fa-user text-info me-1"></i>
                                    Peminjam <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('nama_peminjam') is-invalid @enderror"
                                    id="nama_peminjam" name="nama_peminjam"
                                    value="{{ old('nama_peminjam', $peminjamanRuang->nama_peminjam) }}"
                                    placeholder="Nama lengkap peminjam" required>
                                @error('nama_peminjam')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Dasar Peminjaman -->
                        <div class="mb-4">
                            <label for="dasar_peminjaman" class="form-label fw-bold">
                                <i class="fas fa-file-signature text-info me-1"></i>
                                Dasar Peminjaman <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('dasar_peminjaman') is-invalid @enderror" id="dasar_peminjaman"
                                name="dasar_peminjaman" rows="3" placeholder="Contoh: Surat tugas, agenda kegiatan, acara seminar..."
                                required>{{ old('dasar_peminjaman', $peminjamanRuang->dasar_peminjaman) }}</textarea>
                            @error('dasar_peminjaman')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-4">
                            <label for="keterangan" class="form-label fw-bold">
                                <i class="fas fa-sticky-note text-warning me-1"></i>
                                Keterangan
                            </label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan"
                                rows="2" placeholder="Catatan tambahan (opsional)">{{ old('keterangan', $peminjamanRuang->keterangan) }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('peminjaman-ruang.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-1"></i>Perbarui
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
