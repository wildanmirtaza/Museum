@extends('layouts.app')

@section('title', 'Edit Buku - Museum')
@section('breadcrumb', 'Edit Buku')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-2">
                        <i class="fas fa-edit text-warning me-2"></i>Edit Data Buku
                    </h2>
                    <p class="text-muted mb-0">Perbarui informasi buku</p>
                </div>
                <a href="{{ route('koleksi-buku.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('koleksi-buku.update', $koleksiBuku) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Judul -->
                            <div class="col-md-12 mb-4">
                                <label for="judul" class="form-label fw-bold">
                                    <i class="fas fa-book text-primary me-1"></i>
                                    Judul Buku <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('judul') is-invalid @enderror"
                                    id="judul" name="judul" value="{{ old('judul', $koleksiBuku->judul) }}"
                                    placeholder="Judul lengkap buku" required>
                                @error('judul')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Penulis -->
                            <div class="col-md-6 mb-4">
                                <label for="penulis" class="form-label fw-bold">
                                    <i class="fas fa-user-edit text-info me-1"></i>
                                    Penulis <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('penulis') is-invalid @enderror"
                                    id="penulis" name="penulis" value="{{ old('penulis', $koleksiBuku->penulis) }}"
                                    placeholder="Nama penulis" required>
                                @error('penulis')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Penerbit -->
                            <div class="col-md-6 mb-4">
                                <label for="penerbit" class="form-label fw-bold">
                                    <i class="fas fa-building text-success me-1"></i>
                                    Penerbit <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('penerbit') is-invalid @enderror"
                                    id="penerbit" name="penerbit" value="{{ old('penerbit', $koleksiBuku->penerbit) }}"
                                    placeholder="Nama penerbit" required>
                                @error('penerbit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Tahun Terbit -->
                            <div class="col-md-4 mb-4">
                                <label for="tahun_terbit" class="form-label fw-bold">
                                    <i class="fas fa-calendar text-warning me-1"></i>
                                    Tahun Terbit <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control @error('tahun_terbit') is-invalid @enderror"
                                    id="tahun_terbit" name="tahun_terbit"
                                    value="{{ old('tahun_terbit', $koleksiBuku->tahun_terbit) }}" placeholder="2024"
                                    min="1900" max="{{ date('Y') + 1 }}" required>
                                @error('tahun_terbit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- ISBN -->
                            <div class="col-md-4 mb-4">
                                <label for="isbn" class="form-label fw-bold">
                                    <i class="fas fa-barcode text-secondary me-1"></i>
                                    ISBN
                                </label>
                                <input type="text" class="form-control @error('isbn') is-invalid @enderror"
                                    id="isbn" name="isbn" value="{{ old('isbn', $koleksiBuku->isbn) }}"
                                    placeholder="978-xxx-xxx-xxx-x">
                                @error('isbn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Kategori -->
                            <div class="col-md-4 mb-4">
                                <label for="kategori" class="form-label fw-bold">
                                    <i class="fas fa-tag text-info me-1"></i>
                                    Kategori <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('kategori') is-invalid @enderror"
                                    id="kategori" name="kategori" value="{{ old('kategori', $koleksiBuku->kategori) }}"
                                    placeholder="Sejarah, Seni, dll" required>
                                @error('kategori')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Jumlah Halaman -->
                            <div class="col-md-4 mb-4">
                                <label for="jumlah_halaman" class="form-label fw-bold">
                                    <i class="fas fa-file-alt text-secondary me-1"></i>
                                    Jumlah Halaman
                                </label>
                                <input type="number" class="form-control @error('jumlah_halaman') is-invalid @enderror"
                                    id="jumlah_halaman" name="jumlah_halaman"
                                    value="{{ old('jumlah_halaman', $koleksiBuku->jumlah_halaman) }}" placeholder="0"
                                    min="1">
                                @error('jumlah_halaman')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Stok -->
                            <div class="col-md-2 mb-4">
                                <label for="stok" class="form-label fw-bold">
                                    <i class="fas fa-boxes text-success me-1"></i>
                                    Stok <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control @error('stok') is-invalid @enderror"
                                    id="stok" name="stok" value="{{ old('stok', $koleksiBuku->stok) }}"
                                    placeholder="1" min="0" required>
                                @error('stok')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Kondisi -->
                            <div class="col-md-2 mb-4">
                                <label for="kondisi" class="form-label fw-bold">
                                    <i class="fas fa-check-circle text-success me-1"></i>
                                    Kondisi <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('kondisi') is-invalid @enderror" id="kondisi"
                                    name="kondisi" required>
                                    <option value="Baik"
                                        {{ old('kondisi', $koleksiBuku->kondisi) == 'Baik' ? 'selected' : '' }}>Baik
                                    </option>
                                    <option value="Cukup"
                                        {{ old('kondisi', $koleksiBuku->kondisi) == 'Cukup' ? 'selected' : '' }}>Cukup
                                    </option>
                                    <option value="Rusak"
                                        {{ old('kondisi', $koleksiBuku->kondisi) == 'Rusak' ? 'selected' : '' }}>Rusak
                                    </option>
                                </select>
                                @error('kondisi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Deskripsi -->
                            <div class="col-md-12 mb-4">
                                <label for="deskripsi" class="form-label fw-bold">
                                    <i class="fas fa-align-left text-secondary me-1"></i>
                                    Deskripsi
                                </label>
                                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi"
                                    rows="4" placeholder="Deskripsi singkat tentang buku (opsional)">{{ old('deskripsi', $koleksiBuku->deskripsi) }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('koleksi-buku.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="fas fa-save me-1"></i>Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
