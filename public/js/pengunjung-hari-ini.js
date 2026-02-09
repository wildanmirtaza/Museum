// Pengunjung Hari Ini - JavaScript
// Initialize Bootstrap tooltips and collapse toggle
document.addEventListener("DOMContentLoaded", function () {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="tooltip"]'),
    );
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Toggle icon rotation
    const collapseEl = document.getElementById("quickAddCollapse");
    const toggleIcon = document.getElementById("toggleIcon");

    if (collapseEl && toggleIcon) {
        collapseEl.addEventListener("show.bs.collapse", function () {
            toggleIcon.classList.remove("fa-chevron-down");
            toggleIcon.classList.add("fa-chevron-up");
        });

        collapseEl.addEventListener("hide.bs.collapse", function () {
            toggleIcon.classList.remove("fa-chevron-up");
            toggleIcon.classList.add("fa-chevron-down");
        });
    }
});

// Color mapping for categories
const categoryColors = {
    paud: "primary",
    sd: "success",
    smp: "info",
    sma: "warning",
    wna: "danger",
    umum: "secondary",
    penelitian: "dark",
};

// Open Institusi Modal
function openInstitusiModal(kategori, label, color) {
    try {
        document.getElementById("institusi-kategori").value = kategori;
        document.getElementById("institusi-nama").value = "";

        const quickInput = document.getElementById(`quick-${kategori}`);
        const jumlah = quickInput ? quickInput.value : 1;
        document.getElementById("institusi-jumlah").value = jumlah;

        // Determine label based on category
        const isWNA = kategori === "wna";
        const inputLabel = isWNA ? "Input Negara" : "Input Institusi";
        const formLabel = isWNA ? "Nama Negara" : "Nama Institusi";
        const formText = isWNA
            ? "Masukkan nama negara"
            : "Nama lengkap sekolah/institusi/organisasi";
        const placeholder = isWNA
            ? "Contoh: Malaysia, China"
            : "Contoh: SD 2 Sukodono, SMP Negeri 1 Surabaya";

        // Update modal styling
        const modalHeader = document.getElementById("institusiModalHeader");
        const modalTitle = document.getElementById("institusiModalTitle");
        const submitBtn = document.getElementById("institusiSubmitBtn");
        const institusiFormLabel =
            document.getElementById("institusiFormLabel");
        const institusiFormText = document.getElementById("institusiFormText");
        const institusiNama = document.getElementById("institusi-nama");
        const modalLabelSpan = document.getElementById("institusiModalLabel");

        modalHeader.className = `modal-header border-0 bg-${color} bg-opacity-10`;
        modalLabelSpan.textContent = inputLabel;
        modalTitle.querySelector("i").className =
            `fas fa-${isWNA ? "globe" : "school"} me-2 text-${color}`;
        institusiFormLabel.textContent = formLabel;
        institusiFormText.textContent = formText;
        institusiNama.placeholder = placeholder;
        submitBtn.className = `btn btn-${color}`;
        submitBtn.innerHTML = `<i class="fas fa-save me-1"></i>Simpan`;

        if (typeof bootstrap === "undefined") {
            console.error("Bootstrap is not loaded!");
            alert("Error: Bootstrap tidak ter-load. Silakan refresh halaman.");
            return;
        }

        const modalElement = document.getElementById("institusiModal");
        if (!modalElement) {
            console.error("Modal element not found!");
            return;
        }

        const modal = new bootstrap.Modal(modalElement);
        modal.show();
    } catch (error) {
        console.error("Error opening modal:", error);
        alert("Terjadi kesalahan: " + error.message);
    }
}

// Open Gratis Modal
function openGratisModal() {
    document.getElementById("gratis-institusi").value = "";
    document.getElementById("gratis-jumlah").value = 1;

    if (typeof bootstrap === "undefined") {
        alert("Error: Bootstrap tidak ter-load. Silakan refresh halaman.");
        return;
    }

    const modalElement = document.getElementById("gratisModal");
    if (!modalElement) return;
    const modal = new bootstrap.Modal(modalElement);
    modal.show();
}

// Submit Institusi
async function submitInstitusi() {
    const kategori = document.getElementById("institusi-kategori").value;
    const institusi = document.getElementById("institusi-nama").value.trim();
    const jumlah = parseInt(document.getElementById("institusi-jumlah").value);

    if (!institusi) {
        showToast("Nama institusi harus diisi", "warning");
        return;
    }

    if (jumlah < 1) {
        showToast("Jumlah minimal 1", "warning");
        return;
    }

    try {
        const response = await fetch("/pengunjung/quick-add-with-detail", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]',
                ).content,
            },
            body: JSON.stringify({
                kategori,
                jumlah,
                institusi,
            }),
        });

        const result = await response.json();

        if (result.success) {
            bootstrap.Modal.getInstance(
                document.getElementById("institusiModal"),
            ).hide();
            // show toast then reload to ensure data consistent and visible
            showToast(result.message, "success");
            setTimeout(() => {
                window.location.reload();
            }, 800);
        } else {
            showToast(result.message, "danger");
        }
    } catch (error) {
        showToast("Terjadi kesalahan: " + error.message, "danger");
    }
}

// Submit Pengunjung Gratis
async function submitGratis() {
    const institusi = document.getElementById("gratis-institusi").value.trim();
    const jumlah = parseInt(
        document.getElementById("gratis-jumlah").value || "0",
    );

    if (!institusi) {
        showToast("Institusi harus diisi", "warning");
        return;
    }

    if (jumlah < 1) {
        showToast("Jumlah minimal 1", "warning");
        return;
    }

    try {
        const response = await fetch("/pengunjung/quick-add-gratis", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]',
                ).content,
            },
            body: JSON.stringify({
                institusi,
                jumlah,
            }),
        });

        const result = await response.json();

        if (result.success) {
            const modalEl = document.getElementById("gratisModal");
            if (modalEl) {
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();
            }
            // Reset form
            document.getElementById("gratis-institusi").value = "";
            document.getElementById("gratis-jumlah").value = "1";
            // show toast then reload so the updated data is reflected
            showToast(
                result.message || "Berhasil menambahkan pengunjung gratis",
                "success",
            );
            setTimeout(() => {
                window.location.reload();
            }, 800);
        } else {
            showToast(
                result.message || "Gagal menambahkan pengunjung gratis",
                "danger",
            );
        }
    } catch (error) {
        showToast("Terjadi kesalahan: " + error.message, "danger");
    }
}

// Update Table Function
function updateTable(data) {
    const emptyRow = document.getElementById("emptyRow");
    const tbody = document.getElementById("dataTableBody");

    if (emptyRow) {
        emptyRow.remove();
    }

    let dataRow = tbody.querySelector("tr[data-id]");

    if (!dataRow) {
        const authCheck =
            typeof window.isAuthenticated !== "undefined"
                ? window.isAuthenticated
                : false;
        dataRow = document.createElement("tr");
        dataRow.setAttribute("data-id", data.id);
        dataRow.setAttribute("data-tanggal", data.tanggal);

        const categories = [
            "paud",
            "sd",
            "smp",
            "sma",
            "wna",
            "umum",
            "penelitian",
        ];
        let cells = "";
        categories.forEach((cat) => {
            const val = data[cat];
            cells += `<td class="text-center" id="data-${cat}">${val > 0 ? `<button class="btn btn-sm btn-link text-decoration-none p-0" onclick="openDetailCategory('${data.tanggal}', '${cat}')">${val}</button>` : val}</td>`;
        });

        const gratisValue = data.gratis || 0;
        cells += `<td class="text-center" id="data-gratis">${gratisValue > 0 ? `<button class="btn btn-sm btn-link text-decoration-none p-0" onclick="openDetailCategory('${data.tanggal}', 'gratis')" data-bs-toggle="tooltip" title="Lihat detail Gratis">${gratisValue}</button>` : gratisValue}</td>`;

        const total =
            data.paud +
            data.sd +
            data.smp +
            data.sma +
            data.wna +
            data.umum +
            data.penelitian +
            gratisValue;
        cells += `<td class="text-center"><span class="badge bg-primary rounded-pill fs-6 px-3 py-2" id="data-total">${total}</span></td>`;

        if (authCheck) {
            cells += `<td class="text-center">
                <button class="btn btn-sm btn-warning" onclick="openModalWithData(${data.id}, '${data.tanggal}', ${data.paud}, ${data.sd}, ${data.smp}, ${data.sma}, ${data.wna}, ${data.umum}, ${data.penelitian})">
                    <i class="fas fa-edit me-1"></i>Edit
                </button>
            </td>`;
        }

        dataRow.innerHTML = cells;
        tbody.appendChild(dataRow);
    } else {
        // Update existing row
        const categories = [
            "paud",
            "sd",
            "smp",
            "sma",
            "wna",
            "umum",
            "penelitian",
        ];
        categories.forEach((cat) => {
            const cell = document.getElementById(`data-${cat}`);
            if (cell) {
                const val = data[cat];
                if (val > 0) {
                    cell.innerHTML = `<button class="btn btn-sm btn-link text-decoration-none p-0" onclick="openDetailCategory('${data.tanggal}', '${cat}')" data-bs-toggle="tooltip" title="Lihat detail ${cat.toUpperCase()}">${val}</button>`;
                } else {
                    cell.textContent = val;
                }
            }
        });

        const gratisCell = document.getElementById("data-gratis");
        if (gratisCell) {
            const gratisValue = data.gratis || 0;
            if (gratisValue > 0) {
                gratisCell.innerHTML = `<button class="btn btn-sm btn-link text-decoration-none p-0" onclick="openDetailCategory('${data.tanggal}', 'gratis')" data-bs-toggle="tooltip" title="Lihat detail Gratis">${gratisValue}</button>`;
            } else {
                gratisCell.textContent = gratisValue;
            }
        }

        const total =
            data.paud +
            data.sd +
            data.smp +
            data.sma +
            data.wna +
            data.umum +
            data.penelitian +
            (data.gratis || 0);
        document.getElementById("data-total").textContent = total;
    }

    dataRow.classList.add("flash-update");
    setTimeout(() => dataRow.classList.remove("flash-update"), 1000);
}

// Show Toast Notification
function showToast(message, type) {
    const toastContainer = document.createElement("div");
    toastContainer.className = "position-fixed top-0 end-0 p-3";
    toastContainer.style.zIndex = "9999";

    const toast = document.createElement("div");
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.setAttribute("role", "alert");
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-${type === "success" ? "check-circle" : type === "danger" ? "exclamation-circle" : "info-circle"} me-2"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;

    toastContainer.appendChild(toast);
    document.body.appendChild(toastContainer);

    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();

    toast.addEventListener("hidden.bs.toast", function () {
        toastContainer.remove();
    });
}
