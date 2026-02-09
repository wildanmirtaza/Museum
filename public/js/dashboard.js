// Chart Configuration
const CHART_CONFIG = {
    colors: {
        primary: "#3b82f6",
        success: "#10b981",
        danger: "#ef4444",
        warning: "#f59e0b",
        info: "#06b6d4",
        pink: "#ec4899",
        purple: "#8b5cf6",
    },
    categoryColors: {
        PAUD: { border: "#ec4899", bg: "rgba(236, 72, 153, 0.1)" },
        SD: { border: "#3b82f6", bg: "rgba(59, 130, 246, 0.1)" },
        SMP: { border: "#10b981", bg: "rgba(16, 185, 129, 0.1)" },
        SMA: { border: "#f59e0b", bg: "rgba(245, 158, 11, 0.1)" },
        WNA: { border: "#8b5cf6", bg: "rgba(139, 92, 246, 0.1)" },
        Umum: { border: "#06b6d4", bg: "rgba(6, 182, 212, 0.1)" },
        Penelitian: { border: "#ef4444", bg: "rgba(239, 68, 68, 0.1)" },
    },
};

/**
 * Initialize Dashboard Chart
 * @param {Array} chartData - Data from server
 */
function initDashboardChart(chartData) {
    if (!chartData || chartData.length === 0) {
        console.warn("No chart data available");
        return;
    }

    try {
        const labels = chartData.map((item) => item.tanggal_formatted);
        const datasets = buildChartDatasets(chartData);

        const ctx = document.getElementById("visitorsChart");
        if (!ctx) return;

        window.dashboardChart = new Chart(ctx.getContext("2d"), {
            type: "line",
            data: {
                labels: labels,
                datasets: [datasets.total],
            },
            options: getChartOptions(),
        });

        // Store datasets for switching
        window.chartDatasets = datasets;
    } catch (error) {
        console.error("Error initializing chart:", error);
    }
}

/**
 * Build Chart Datasets
 * @param {Array} chartData
 * @returns {Object}
 */
function buildChartDatasets(chartData) {
    const baseConfig = {
        tension: 0.4,
        fill: true,
    };

    return {
        total: {
            label: "Total Pengunjung",
            data: chartData.map((item) => item.total),
            borderColor: CHART_CONFIG.colors.primary,
            backgroundColor: "rgba(59, 130, 246, 0.1)",
            ...baseConfig,
            borderWidth: 3,
            pointRadius: 4,
            pointHoverRadius: 6,
        },
        kategori: [
            createCategoryDataset("PAUD", chartData),
            createCategoryDataset("SD", chartData),
            createCategoryDataset("SMP", chartData),
            createCategoryDataset("SMA", chartData),
            createCategoryDataset("WNA", chartData),
            createCategoryDataset("Umum", chartData),
            createCategoryDataset("Penelitian", chartData),
        ],
    };
}

/**
 * Create Category Dataset
 * @param {String} category
 * @param {Array} chartData
 * @returns {Object}
 */
function createCategoryDataset(category, chartData) {
    const colors = CHART_CONFIG.categoryColors[category];
    return {
        label: category,
        data: chartData.map((item) => item[category.toLowerCase()]),
        borderColor: colors.border,
        backgroundColor: colors.bg,
        tension: 0.4,
        fill: true,
    };
}

/**
 * Get Chart Options
 * @returns {Object}
 */
function getChartOptions() {
    return {
        responsive: true,
        maintainAspectRatio: true,
        interaction: {
            mode: "index",
            intersect: false,
        },
        plugins: {
            legend: {
                position: "top",
                labels: {
                    usePointStyle: true,
                    padding: 15,
                    font: {
                        size: 12,
                        weight: "500",
                    },
                },
            },
            tooltip: {
                backgroundColor: "rgba(0, 0, 0, 0.8)",
                padding: 12,
                titleFont: { size: 13, weight: "bold" },
                bodyFont: { size: 12 },
            },
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0,
                    font: { size: 11 },
                },
                grid: {
                    color: "rgba(0, 0, 0, 0.05)",
                },
            },
            x: {
                ticks: {
                    font: { size: 10 },
                    maxRotation: 45,
                    minRotation: 45,
                },
                grid: { display: false },
            },
        },
    };
}

/**
 * Switch Chart View
 * @param {String} view - 'total' or 'kategori'
 */
function switchChartView(view) {
    if (!window.dashboardChart) return;

    const btnTotal = document.getElementById("btnTotal");
    const btnKategori = document.getElementById("btnKategori");

    if (view === "total") {
        window.dashboardChart.data.datasets = [window.chartDatasets.total];
        updateButtonState(btnTotal, true);
        updateButtonState(btnKategori, false);
    } else {
        window.dashboardChart.data.datasets = window.chartDatasets.kategori;
        updateButtonState(btnKategori, true);
        updateButtonState(btnTotal, false);
    }

    window.dashboardChart.update();
}

/**
 * Update Button State
 * @param {Element} button
 * @param {Boolean} isActive
 */
function updateButtonState(button, isActive) {
    if (isActive) {
        button.classList.remove("btn-outline-primary");
        button.classList.add("btn-primary");
    } else {
        button.classList.remove("btn-primary");
        button.classList.add("btn-outline-primary");
    }
}

// Initialize chart when DOM is ready
document.addEventListener("DOMContentLoaded", function () {
    const chartDataElement = document.getElementById("chartDataJson");
    if (chartDataElement) {
        try {
            const chartData = JSON.parse(chartDataElement.textContent);
            initDashboardChart(chartData);
        } catch (error) {
            console.error("Error parsing chart data:", error);
        }
    }
});
