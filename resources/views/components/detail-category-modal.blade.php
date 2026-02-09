<!-- Detail Modal untuk Lihat/Edit Institusi Per Kategori -->
<div class="modal fade" id="detailCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0 bg-info bg-opacity-10">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-list-alt text-info me-2"></i>
                    Detail <span id="category-name-title">Kategori</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Summary Info -->
                <div class="alert alert-info mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-calendar me-2"></i>
                            <strong>Tanggal:</strong> <span id="detail-tanggal"></span>
                        </div>
                        <div>
                            <i class="fas fa-users me-2"></i>
                            <strong>Total:</strong> <span id="detail-total" class="badge bg-primary fs-6 ms-2">0</span>
                        </div>
                    </div>
                </div>

                <!-- Detail List -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="fw-bold">
                                    <span id="detail-header-label">Institusi</span>
                                </th>
                                <th class="text-center fw-bold">
                                    Jumlah
                                </th>
                                <th class="fw-bold">
                                    Waktu
                                </th>
                                @auth
                                    @if (auth()->user()->isAdmin())
                                        <th class="text-center fw-bold">Aksi</th>
                                    @endif
                                @endauth
                            </tr>
                        </thead>
                        <tbody id="detail-tbody">
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Detail Modal -->
<div class="modal fade" id="editDetailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0 bg-warning bg-opacity-10">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-edit text-warning me-2"></i>Edit Detail Institusi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editDetailForm" onsubmit="submitEditDetail(event)">
                <div class="modal-body">
                    <input type="hidden" id="edit-detail-id">
                    <input type="hidden" id="edit-detail-kategori">

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-building text-info me-1"></i><span id="form-label-text">Institusi</span> *
                        </label>
                        <input type="text" class="form-control" id="edit-detail-institusi" placeholder="" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-users text-success me-1"></i>Jumlah *
                        </label>
                        <input type="number" class="form-control" id="edit-detail-jumlah" min="1" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0 bg-danger bg-opacity-10">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-trash text-danger me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Apakah Anda yakin ingin menghapus detail ini?</p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Batal
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash me-1"></i>Hapus
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        let currentCategoryData = {
            tanggal: null,
            kategori: null
        };

        // Open detail category modal
        async function openDetailCategory(tanggal, kategori) {
            const categoryNames = {
                'paud': 'PAUD',
                'sd': 'SD',
                'smp': 'SMP',
                'sma': 'SMA',
                'wna': 'WNA',
                'umum': 'Umum',
                'penelitian': 'Penelitian',
                'gratis': 'Gratis'
            };

            currentCategoryData = {
                tanggal,
                kategori
            };

            // Set title and header label based on category
            document.getElementById('category-name-title').textContent = categoryNames[kategori] || kategori
                .toUpperCase();
            document.getElementById('detail-header-label').textContent = kategori === 'wna' ? 'Negara' : 'Institusi';
            document.getElementById('form-label-text').textContent = kategori === 'wna' ? 'Negara' : 'Institusi';
            document.getElementById('edit-detail-institusi').placeholder = kategori === 'wna' ?
                'Contoh: Indonesia, Malaysia, China' : 'Contoh: SD Negeri 1, SMP Maju Jaya'

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('detailCategoryModal'));
            modal.show();

            // Load data
            try {
                const response = await fetch(`/pengunjung/details?tanggal=${tanggal}&kategori=${kategori}`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (result.success) {
                    displayCategoryDetails(result);
                } else {
                    // Jika pengunjung tidak ditemukan, tampilkan empty state tanpa error
                    // karena ini bisa terjadi jika semua detail sudah dihapus
                    const tbody = document.getElementById('detail-tbody');
                    tbody.innerHTML = `
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p>Belum ada detail</p>
                        </td>
                    </tr>
                `;
                    document.getElementById('detail-tanggal').textContent = new Date(tanggal).toLocaleDateString(
                        'id-ID', {
                            day: 'numeric',
                            month: 'long',
                            year: 'numeric'
                        });
                    document.getElementById('detail-total').textContent = '0';
                }
            } catch (error) {
                console.error('Error loading details:', error);
                showToast('Terjadi kesalahan saat memuat data', 'danger');
            }
        }

        // Display category details
        function displayCategoryDetails(data) {
            document.getElementById('detail-tanggal').textContent = new Date(data.tanggal).toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
            document.getElementById('detail-total').textContent = data.total;

            const tbody = document.getElementById('detail-tbody');
            tbody.innerHTML = '';

            if (data.details.length === 0) {
                tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">
                        <i class="fas fa-inbox fa-2x mb-2"></i>
                        <p>Belum ada detail institusi</p>
                    </td>
                </tr>
            `;
                return;
            }

            data.details.forEach(detail => {
                const isAdmin = {{ auth()->check() && auth()->user()->isAdmin() ? 'true' : 'false' }};

                // Format waktu
                const createdAt = detail.created_at ? new Date(detail.created_at).toLocaleString('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                }) : '-';

                const row = `
                <tr id="detail-row-${detail.id}">
                    <td>
                        ${detail.institusi}
                    </td>
                    <td class="text-center">
                        <span class="badge bg-success rounded-pill fs-6 px-3 py-2">${detail.jumlah}</span>
                    </td>
                    <td>
                        <small class="text-muted">
                            ${createdAt}
                        </small>
                    </td>
                    ${isAdmin ? `
                                                                                                        <td class="text-center">
                                                                                                            <div class="btn-group btn-group-sm" role="group">
                                                                                                                <button class="btn btn-warning" onclick="editDetail(${detail.id}, '${detail.institusi}', ${detail.jumlah}, '${data.kategori}')">
                                                                                                                    <i class="fas fa-edit"></i>
                                                                                                                </button>
                                                                                                                <button class="btn btn-danger" onclick="deleteDetail(${detail.id}, '${data.kategori}', '${data.tanggal}')">
                                                                                                                    <i class="fas fa-trash"></i>
                                                                                                                </button>
                                                                                                            </div>
                                                                                                        </td>
                                                                                                        ` : ''}
                </tr>
            `;
                tbody.innerHTML += row;
            });

            // Note: Main table update sudah dilakukan di edit/delete handlers
            // Tidak perlu update lagi di sini untuk mencegah race condition
        }

        // Edit detail
        function editDetail(id, institusi, jumlah, kategori) {
            document.getElementById('edit-detail-id').value = id;
            document.getElementById('edit-detail-kategori').value = kategori;
            document.getElementById('edit-detail-institusi').value = institusi;
            document.getElementById('edit-detail-jumlah').value = jumlah;

            // Gunakan getOrCreateInstance untuk menghindari multiple instances
            const modalEl = document.getElementById('editDetailModal');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        }

        // Submit edit detail
        async function submitEditDetail(e) {
            e.preventDefault();

            const id = document.getElementById('edit-detail-id').value;
            const institusi = document.getElementById('edit-detail-institusi').value.trim();
            const jumlah = document.getElementById('edit-detail-jumlah').value;
            const kategori = document.getElementById('edit-detail-kategori').value;

            if (!institusi) {
                showToast('Institusi harus diisi', 'warning');
                return;
            }

            try {
                const response = await fetch(`/pengunjung/detail/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        institusi,
                        jumlah: parseInt(jumlah),
                        kategori
                    })
                });

                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    throw new Error('Server mengembalikan response yang tidak valid.');
                }

                const result = await response.json();

                if (response.ok && result.success) {
                    // Tutup modal edit dengan proper cleanup
                    const editModalEl = document.getElementById('editDetailModal');
                    const editModal = bootstrap.Modal.getInstance(editModalEl);
                    if (editModal) {
                        editModal.hide();
                    }

                    // Hapus backdrop yang mungkin tertinggal
                    setTimeout(() => {
                        const backdrops = document.querySelectorAll('.modal-backdrop');
                        backdrops.forEach(backdrop => backdrop.remove());
                        document.body.classList.remove('modal-open');
                        document.body.style.removeProperty('overflow');
                        document.body.style.removeProperty('padding-right');
                    }, 100);

                    showToast(result.message || 'Detail berhasil diupdate!', 'success');

                    // Update main table dengan data terbaru - langsung fetch dan update
                    (async () => {
                        try {
                            const response = await fetch(
                                `/pengunjung/data?tanggal=${currentCategoryData.tanggal}`, {
                                    headers: {
                                        'Accept': 'application/json'
                                    }
                                });
                            const pengunjungData = await response.json();

                            // Data fetched successfully

                            if (pengunjungData.success) {
                                // Update cell kategori - cari dari parent table dulu
                                let categoryCell = document.getElementById(`data-${kategori}`);
                                if (!categoryCell) {
                                    // Coba cari dengan querySelector
                                    categoryCell = document.querySelector(`[id="data-${kategori}"]`);
                                }

                                if (categoryCell) {
                                    const value = pengunjungData[kategori] || 0;
                                    if (value > 0) {
                                        categoryCell.innerHTML =
                                            `<button class="btn btn-sm btn-link text-decoration-none p-0" onclick="openDetailCategory('${currentCategoryData.tanggal}', '${kategori}')">${value}</button>`;
                                    } else {
                                        categoryCell.textContent = '0';
                                    }
                                }

                                // Update total
                                let totalCell = document.getElementById('data-total');
                                if (!totalCell) {
                                    totalCell = document.querySelector('[id="data-total"]');
                                }

                                if (totalCell) {
                                    totalCell.textContent = pengunjungData.total;
                                }
                            }
                        } catch (e) {
                            console.error('Error updating main table:', e);
                        }
                    })();

                    // Reload detail modal
                    setTimeout(() => {
                        openDetailCategory(currentCategoryData.tanggal, currentCategoryData.kategori);
                    }, 300);
                } else {
                    showToast(result.message || 'Gagal mengupdate detail', 'danger');
                }
            } catch (error) {
                console.error('Edit detail error:', error);
                showToast('Terjadi kesalahan: ' + error.message, 'danger');
            }
        }

        // Delete detail
        // Store delete data untuk diproses saat user mengkonfirmasi
        let pendingDeleteData = {
            id: null,
            kategori: null,
            tanggal: null
        };

        function openDeleteConfirmModal(id, kategori, tanggal) {
            pendingDeleteData = {
                id,
                kategori,
                tanggal
            };
            const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
            modal.show();
        }

        // Handle delete confirmation
        function initDeleteConfirmation() {
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            if (confirmBtn) {
                confirmBtn.addEventListener('click', async function() {
                    const {
                        id,
                        kategori,
                        tanggal
                    } = pendingDeleteData;

                    // Close the confirmation modal
                    const deleteModal = bootstrap.Modal.getInstance(document.getElementById(
                        'deleteConfirmModal'));
                    if (deleteModal) {
                        deleteModal.hide();
                    }

                    try {
                        const response = await fetch(`/pengunjung/detail/${id}?kategori=${kategori}`, {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        });

                        const contentType = response.headers.get('content-type');
                        if (!contentType || !contentType.includes('application/json')) {
                            throw new Error('Server mengembalikan response yang tidak valid.');
                        }

                        const result = await response.json();

                        if (response.ok && result.success) {
                            showToast(result.message || 'Detail berhasil dihapus!', 'success');

                            // Tutup detail modal LANGSUNG - ini penting
                            const detailModalEl = document.getElementById('detailCategoryModal');
                            if (detailModalEl) {
                                const detailModal = bootstrap.Modal.getInstance(detailModalEl);
                                if (detailModal) {
                                    detailModal.hide();
                                }
                            }

                            // Hapus backdrop yang mungkin tertinggal
                            setTimeout(() => {
                                const backdrops = document.querySelectorAll('.modal-backdrop');
                                backdrops.forEach(backdrop => backdrop.remove());
                                document.body.classList.remove('modal-open');
                                document.body.style.removeProperty('overflow');
                                document.body.style.removeProperty('padding-right');
                            }, 50);

                            // Update main table dengan data terbaru - SETELAH modal ditutup
                            setTimeout(async () => {
                                try {
                                    const response = await fetch(
                                        `/pengunjung/data?tanggal=${tanggal}`, {
                                            headers: {
                                                'Accept': 'application/json'
                                            }
                                        });
                                    const pengunjungData = await response.json();

                                    // Update table with new data

                                    if (pengunjungData.success) {
                                        // Update cell kategori
                                        let categoryCell = document.getElementById(
                                            `data-${kategori}`);
                                        if (!categoryCell) {
                                            categoryCell = document.querySelector(
                                                `[id="data-${kategori}"]`);
                                        }

                                        if (categoryCell) {
                                            const value = pengunjungData[kategori] || 0;
                                            if (value > 0) {
                                                categoryCell.innerHTML =
                                                    `<button class="btn btn-sm btn-link text-decoration-none p-0" onclick="openDetailCategory('${tanggal}', '${kategori}')">${value}</button>`;
                                            } else {
                                                categoryCell.textContent = '0';
                                            }
                                        }

                                        // Update total
                                        let totalCell = document.getElementById('data-total');
                                        if (!totalCell) {
                                            totalCell = document.querySelector('[id="data-total"]');
                                        }

                                        if (totalCell) {
                                            totalCell.textContent = pengunjungData.total;
                                        }
                                    }
                                } catch (e) {
                                    console.error('Error updating main table (delete):', e);
                                }
                            }, 200);
                        } else {
                            showToast(result.message || 'Gagal menghapus detail', 'danger');
                        }
                    } catch (error) {
                        console.error('Delete detail error:', error);
                        showToast('Terjadi kesalahan: ' + error.message, 'danger');
                    }
                });
            }
        }

        // Initialize delete confirmation handler setelah DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initDeleteConfirmation);
        } else {
            initDeleteConfirmation();
        }

        async function deleteDetail(id, kategori, tanggal) {
            openDeleteConfirmModal(id, kategori, tanggal);
        }
    </script>
@endpush
