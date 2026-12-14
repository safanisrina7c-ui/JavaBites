(function () {
    const shell = document.getElementById("admin-shell");
    const sidebarToggle = document.getElementById("sidebar-toggle");
    const mobileToggle = document.getElementById("mobile-nav-toggle");
    const backdrop = document.getElementById("admin-backdrop");
    const contentEl = document.getElementById("admin-content");

    let monthlyFavoritesChart = null;
    let regionFavoritesChart = null;

    if (sidebarToggle && shell) {
        sidebarToggle.addEventListener("click", () => {
            const collapsed = shell.classList.toggle("is-collapsed");
            sidebarToggle.setAttribute("aria-expanded", String(!collapsed));
            setTimeout(() => {
                if (monthlyFavoritesChart) monthlyFavoritesChart.resize();
                if (regionFavoritesChart) regionFavoritesChart.resize();
            }, 260);
        });
    }

    function setMobileOpen(open) {
        if (!shell || !backdrop) return;
        shell.classList.toggle("is-open", open);
        backdrop.hidden = !open;
    }

    if (mobileToggle) {
        mobileToggle.addEventListener("click", () => {
            setMobileOpen(!shell.classList.contains("is-open"));
        });
    }

    if (backdrop) {
        backdrop.addEventListener("click", () => setMobileOpen(false));
    }

    function isDashboardActive() {
        const params = new URLSearchParams(window.location.search);
        const section = (params.get("section") || "dashboard").toLowerCase().trim();
        return section === "dashboard";
    }

    function destroyCharts() {
        if (monthlyFavoritesChart) {
            monthlyFavoritesChart.destroy();
            monthlyFavoritesChart = null;
        }
        if (regionFavoritesChart) {
            regionFavoritesChart.destroy();
            regionFavoritesChart = null;
        }
    }

    function formatMonthLabel(value) {
        const match = /^(\d{4})-(\d{2})$/.exec(value);
        if (!match) return value;

        return new Intl.DateTimeFormat("id-ID", { month: "short" }).format(
            new Date(Number(match[1]), Number(match[2]) - 1, 1)
        );
    }

    function renderDashboardCharts(data) {
        if (!contentEl) return;

        if (!isDashboardActive()) {
            document.getElementById("jb-dashboard-charts")?.remove();
            destroyCharts();
            return;
        }

        let wrapper = document.getElementById("jb-dashboard-charts");
        if (!wrapper) {
            wrapper = document.createElement("div");
            wrapper.id = "jb-dashboard-charts";
            wrapper.className = "jb-dashboard-charts";
            wrapper.innerHTML = `
                <div class="jb-chart-card">
                    <div class="jb-chart-head">
                        <div>
                            <h2>Favorit Kuliner per Bulan</h2>
                            <p>Favorit yang ditambahkan ke database dalam enam bulan terakhir</p>
                        </div>
                        <span class="jb-chart-tag">Diagram Garis</span>
                    </div>
                    <div class="jb-chart-box">
                        <canvas id="popularFoodLineChart"></canvas>
                        <p class="jb-chart-empty" id="monthly-favorites-empty" hidden></p>
                    </div>
                </div>

                <div class="jb-chart-card">
                    <div class="jb-chart-head">
                        <div>
                            <h2>Favorit Berdasarkan Daerah</h2>
                            <p>Distribusi kuliner favorit menurut daerah asalnya</p>
                        </div>
                        <span class="jb-chart-tag">Diagram Bulat</span>
                    </div>
                    <div class="jb-chart-box">
                        <canvas id="visitedRegionPieChart"></canvas>
                        <p class="jb-chart-empty" id="region-favorites-empty" hidden></p>
                    </div>
                </div>
            `;

            const firstChild = contentEl.firstElementChild;
            if (firstChild && firstChild.nextElementSibling) {
                contentEl.insertBefore(wrapper, firstChild.nextElementSibling);
            } else {
                contentEl.appendChild(wrapper);
            }
        }

        destroyCharts();

        const monthlyData = data?.favorites_by_month;
        const regionData = data?.favorites_by_region;
        const monthlyCanvas = document.getElementById("popularFoodLineChart");
        const regionCanvas = document.getElementById("visitedRegionPieChart");
        const monthlyEmpty = document.getElementById("monthly-favorites-empty");
        const regionEmpty = document.getElementById("region-favorites-empty");
        const chartUnavailable = typeof Chart === "undefined";

        const hasMonthlyFavorites = Array.isArray(monthlyData?.series)
            && monthlyData.series.some((series) =>
                Array.isArray(series.data) && series.data.some((value) => value > 0)
            );
        const hasRegionFavorites = Array.isArray(regionData?.values)
            && regionData.values.some((value) => value > 0);

        monthlyEmpty.textContent = chartUnavailable
            ? "Grafik tidak tersedia karena pustaka grafik gagal dimuat."
            : "Belum ada data favorit pada enam bulan terakhir.";
        monthlyEmpty.hidden = hasMonthlyFavorites && !chartUnavailable;
        monthlyCanvas.hidden = chartUnavailable || !hasMonthlyFavorites;

        regionEmpty.textContent = chartUnavailable
            ? "Grafik tidak tersedia karena pustaka grafik gagal dimuat."
            : "Belum ada data favorit kuliner.";
        regionEmpty.hidden = hasRegionFavorites && !chartUnavailable;
        regionCanvas.hidden = chartUnavailable || !hasRegionFavorites;

        if (chartUnavailable) return;

        if (hasMonthlyFavorites) {
            monthlyFavoritesChart = new Chart(monthlyCanvas.getContext("2d"), {
                type: "line",
                data: {
                    labels: (monthlyData.labels || []).map(formatMonthLabel),
                    datasets: monthlyData.series.map((series, index) => ({
                        label: series.label,
                        data: series.data,
                        borderColor: ["#102538", "#c89b54", "#2b7a78"][index % 3],
                        backgroundColor: "transparent",
                        tension: 0.35,
                        pointRadius: 4
                    }))
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: "bottom",
                            labels: { boxWidth: 12, padding: 14 }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                            grid: { color: "#eef2f6" }
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        if (hasRegionFavorites) {
            regionFavoritesChart = new Chart(regionCanvas.getContext("2d"), {
                type: "doughnut",
                data: {
                    labels: regionData.labels,
                    datasets: [
                        {
                            data: regionData.values,
                            backgroundColor: [
                                "#102538",
                                "#c89b54",
                                "#2b7a78",
                                "#5c7cfa",
                                "#79a89a",
                                "#cbd5e1"
                            ],
                            borderColor: "#ffffff",
                            borderWidth: 2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: "52%",
                    plugins: {
                        legend: {
                            position: "bottom",
                            labels: { boxWidth: 12, padding: 12 }
                        }
                    }
                }
            });
        }
    }

    window.jbRenderDashboardCharts = renderDashboardCharts;
})();
