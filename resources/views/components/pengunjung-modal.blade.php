<!-- Modal Form Tambah/Edit Data -->
<div class="modal" id="dataModal">
    <div class="modal-overlay" onclick="closeModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Tambah Data Pengunjung</h3>
            <button class="modal-close" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="dataForm" method="POST">
            @csrf
            <input type="hidden" id="methodInput" name="_method" value="POST">
            <input type="hidden" name="tanggal" id="tanggalHidden">

            <div class="modal-body">
                <div class="form-group-modal">
                    <label class="form-label-modal">Tanggal</label>
                    <input type="text" id="tanggalDisplay" class="form-input-modal" readonly
                        style="background-color: #f3f4f6; cursor: not-allowed;">
                </div>

                <div class="form-grid">
                    <div class="form-group-modal">
                        <label class="form-label-modal">PAUD</label>
                        <input type="number" name="paud" id="paud" class="form-input-modal" min="0"
                            value="0">
                    </div>
                    <div class="form-group-modal">
                        <label class="form-label-modal">SD</label>
                        <input type="number" name="sd" id="sd" class="form-input-modal" min="0"
                            value="0">
                    </div>
                    <div class="form-group-modal">
                        <label class="form-label-modal">SMP</label>
                        <input type="number" name="smp" id="smp" class="form-input-modal" min="0"
                            value="0">
                    </div>
                    <div class="form-group-modal">
                        <label class="form-label-modal">SMA</label>
                        <input type="number" name="sma" id="sma" class="form-input-modal" min="0"
                            value="0">
                    </div>
                    <div class="form-group-modal">
                        <label class="form-label-modal">WNA</label>
                        <input type="number" name="wna" id="wna" class="form-input-modal" min="0"
                            value="0">
                    </div>
                    <div class="form-group-modal">
                        <label class="form-label-modal">Umum</label>
                        <input type="number" name="umum" id="umum" class="form-input-modal" min="0"
                            value="0">
                    </div>
                    <div class="form-group-modal">
                        <label class="form-label-modal">Penelitian</label>
                        <input type="number" name="penelitian" id="penelitian" class="form-input-modal" min="0"
                            value="0">
                    </div>
                </div>

                <div class="form-info"
                    style="background: #fef3c7; border: 2px solid #fde047; border-radius: 10px; padding: 15px; margin-top: 20px; display: flex; gap: 10px; align-items: start;">
                    <i class="fas fa-info-circle" style="color: #ca8a04; font-size: 20px;"></i>
                    <div style="color: #78350f; font-size: 14px;">
                        <strong style="display: block; margin-bottom: 5px;">Informasi Pengunjung Gratis:</strong>
                        Data pengunjung gratis tidak dapat diinput melalui form ini.
                        Silakan gunakan tombol <strong>Tambah Pengunjung Gratis</strong> di halaman Pengunjung Hari Ini,
                        dan lihat detailnya dengan klik angka <strong>Gratis</strong> pada tabel.
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-modal btn-submit">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Import Excel -->
<div class="modal" id="importModal">
    <div class="modal-overlay" onclick="closeImportModal()"></div>
    <div class="modal-content modal-import">
        <div class="modal-header">
            <h3>Import Data dari Excel/CSV</h3>
            <button class="modal-close" onclick="closeImportModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form action="{{ url('/pengunjung/import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="import-info">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Format File:</strong>
                        <p>File CSV dengan kolom: tanggal, paud, sd, smp, sma, wna, umum, penelitian</p>
                        <a href="{{ url('/pengunjung/template') }}" class="link-download">
                            <i class="fas fa-download"></i> Download Template CSV
                        </a>
                    </div>
                </div>

                <div class="form-group-modal">
                    <label class="form-label-modal">Pilih File</label>
                    <input type="file" name="file" accept=".csv,.xlsx,.xls" class="form-input-modal" required>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal btn-cancel" onclick="closeImportModal()">Batal</button>
                <button type="submit" class="btn-modal btn-submit">
                    <i class="fas fa-upload"></i> Import Data
                </button>
            </div>
        </form>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('css/pengunjung-modal.css') }}">

<style>
    /* Specific overrides only if needed */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 2000;
        align-items: center;
        justify-content: center;
    }

    .modal.active {
        display: flex;
    }

    .modal-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(4px);
    }

    .modal-content {
        position: relative;
        background: white;
        border-radius: 20px;
        width: 90%;
        max-width: 800px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        animation: modalSlideIn 0.3s ease;
    }

    .modal-import {
        max-width: 600px;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-50px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modal-header {
        padding: 25px 30px;
        border-bottom: 2px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 {
        color: #1e293b;
        font-size: 24px;
        margin: 0;
    }

    .modal-close {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: none;
        background: #fee2e2;
        color: #991b1b;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .modal-close:hover {
        background: #ef4444;
        color: white;
    }

    .modal-body {
        padding: 30px;
    }

    .form-group-modal {
        margin-bottom: 20px;
    }

    .form-label-modal {
        display: block;
        color: #475569;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-input-modal {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .form-input-modal:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
    }

    .modal-footer {
        padding: 20px 30px;
        border-top: 2px solid #e5e7eb;
        display: flex;
        gap: 15px;
        justify-content: flex-end;
    }

    .btn-modal {
        padding: 12px 24px;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-cancel {
        background: #f1f5f9;
        color: #64748b;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
    }

    .btn-submit {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
    }

    .import-info {
        background: #eff6ff;
        border: 2px solid #bfdbfe;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        display: flex;
        gap: 15px;
    }

    .import-info i {
        color: #3b82f6;
        font-size: 24px;
    }

    .import-info strong {
        color: #1e40af;
        display: block;
        margin-bottom: 8px;
    }

    .import-info p {
        color: #475569;
        margin: 5px 0;
        font-size: 14px;
    }

    .link-download {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #3b82f6;
        text-decoration: none;
        font-weight: 600;
        margin-top: 10px;
        font-size: 14px;
    }

    .link-download:hover {
        color: #2563eb;
    }

    @media (max-width: 768px) {
        .modal-content {
            width: 95%;
            max-height: 95vh;
        }

        .form-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .modal-header {
            padding: 20px;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            flex-direction: column;
        }

        .btn-modal {
            width: 100%;
        }
    }
</style>

<script>
    function openModal(id = null) {
        const modal = document.getElementById('dataModal');
        const form = document.getElementById('dataForm');
        const modalTitle = document.getElementById('modalTitle');
        const methodInput = document.getElementById('methodInput');

        if (id) {
            // Edit mode
            modalTitle.textContent = 'Edit Data Pengunjung';
            form.action = `/pengunjung/${id}`;
            methodInput.value = 'PUT';
            // TODO: Load data untuk edit
        } else {
            // Add mode
            modalTitle.textContent = 'Tambah Data Pengunjung';
            form.action = '{{ url('/pengunjung') }}';
            methodInput.value = 'POST';
            form.reset();
            document.getElementById('tanggal').value = new Date().toISOString().split('T')[0];
        }

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function openModalWithData(id, tanggal, paud, sd, smp, sma, wna, umum, penelitian) {
        const modal = document.getElementById('dataModal');
        const form = document.getElementById('dataForm');
        const modalTitle = document.getElementById('modalTitle');
        const methodInput = document.getElementById('methodInput');

        // Set edit mode
        modalTitle.textContent = 'Edit Data Pengunjung';
        form.action = `/pengunjung/${id}`;
        methodInput.value = 'PUT';

        // Format tanggal untuk ditampilkan
        const date = new Date(tanggal);
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember'
        ];
        const formattedDate = `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;

        // Fill form with data
        document.getElementById('tanggalHidden').value = tanggal;
        document.getElementById('tanggalDisplay').value = formattedDate;
        document.getElementById('paud').value = paud;
        document.getElementById('sd').value = sd;
        document.getElementById('smp').value = smp;
        document.getElementById('sma').value = sma;
        document.getElementById('wna').value = wna;
        document.getElementById('umum').value = umum;
        document.getElementById('penelitian').value = penelitian;
        // Note: gratis tidak diinput di sini, gunakan halaman Pengunjung Gratis

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('dataModal');
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    function openImportModal() {
        const modal = document.getElementById('importModal');
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeImportModal() {
        const modal = document.getElementById('importModal');
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
</script>
