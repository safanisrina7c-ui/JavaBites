(() => {
    "use strict";

    const API_BASE = "http://127.0.0.1:8000/api";
    const AUTH_KEY = "javanese-bites-auth";

    // ==========================================
    // ELEMENT HTML
    // ==========================================

    const alertBox = document.getElementById("alertBox");
    const transactionList = document.getElementById("transactionList");
    const profileForm = document.getElementById("profileForm");
    const logoutBtn = document.getElementById("logoutBtn");

    const usernameInput = document.getElementById("username");
    const emailInput = document.getElementById("email");
    const passwordInput = document.getElementById("password");
    const passwordConfirmationInput =
        document.getElementById("password_confirmation");

    // ==========================================
    // AUTHENTICATION
    // ==========================================

    function getStoredAuth() {
        const sessionAuth = sessionStorage.getItem(AUTH_KEY);
        const localAuth = localStorage.getItem(AUTH_KEY);

        const storedAuth =
            sessionAuth || localAuth;

        if (!storedAuth) {
            return null;
        }

        try {
            return JSON.parse(storedAuth);
        } catch {
            return storedAuth;
        }
    }

    function getAuthToken() {
        const auth = getStoredAuth();

        if (typeof auth === "string") {
            return auth;
        }

        if (auth && typeof auth === "object") {
            return (
                auth.token ||
                auth.access_token ||
                auth.accessToken ||
                ""
            );
        }

        return (
            sessionStorage.getItem("token") ||
            localStorage.getItem("token") ||
            ""
        );
    }

    function getAuthHeaders() {
        const token = getAuthToken();

        return {
            Accept: "application/json",
            Authorization: `Bearer ${token}`
        };
    }

    function clearAuthentication() {
        // Hapus token autentikasi
        localStorage.removeItem("token");
        sessionStorage.removeItem("token");

        // Hapus data autentikasi Javanese Bites
        localStorage.removeItem(AUTH_KEY);
        sessionStorage.removeItem(AUTH_KEY);

        // Hapus informasi user jika disimpan terpisah
        localStorage.removeItem("user");
        sessionStorage.removeItem("user");

        // Beri tahu halaman lain bahwa status login berubah
        window.dispatchEvent(new Event("authChanged"));
    }

    // ==========================================
    // ALERT
    // ==========================================

    function showAlert(message, isSuccess = true) {
        if (!alertBox) return;

        alertBox.textContent = message;

        alertBox.className = isSuccess
            ? "jb-alert jb-alert-success"
            : "jb-alert jb-alert-error";

        alertBox.style.display = "block";
    }

    // ==========================================
    // FORMAT RUPIAH
    // ==========================================

    function formatRupiah(num) {
        return "Rp " +
            Number(num || 0).toLocaleString("id-ID");
    }

    // ==========================================
    // STATUS TRANSAKSI
    // ==========================================

    function getTransactionStatus(status) {
        const value = String(status || "").toLowerCase();

        if (
            ["paid", "lunas", "success", "settlement"].includes(value)
        ) {
            return {
                label: "Lunas",
                className: "jb-badge-paid"
            };
        }

        if (
            ["pending_payment", "pending", "pending_review"].includes(value)
        ) {
            return {
                label: "Menunggu Pembayaran",
                className: "jb-badge-pending"
            };
        }

        if (value === "expired") {
            return {
                label: "Kedaluwarsa",
                className: "jb-badge-other"
            };
        }

        if (
            ["rejected", "failed", "cancelled", "canceled"].includes(value)
        ) {
            return {
                label: "Ditolak / Gagal",
                className: "jb-badge-other"
            };
        }

        return {
            label: status || "Terdaftar",
            className: "jb-badge-other"
        };
    }

    // ==========================================
    // TRANSAKSI KOSONG
    // ==========================================

    function renderEmptyTransactions(
        message = "Belum ada riwayat transaksi kelas memasak."
    ) {
        if (!transactionList) return;

        transactionList.innerHTML = "";

        const empty = document.createElement("div");
        empty.className = "jb-empty";

        const icon = document.createElement("span");
        icon.className = "jb-empty-icon";
        icon.textContent = "▤";

        const text = document.createElement("p");
        text.textContent = message;

        empty.append(icon, text);
        transactionList.appendChild(empty);
    }

    // ==========================================
    // MENAMPILKAN TRANSAKSI
    // ==========================================

    function renderTransactions(items) {
        if (!transactionList) return;

        transactionList.innerHTML = "";

        if (!Array.isArray(items) || items.length === 0) {
            renderEmptyTransactions();
            return;
        }

        items.forEach((trx) => {
            const status = getTransactionStatus(trx.status);

            const item = document.createElement("article");
            item.className = "jb-trx-item";

            const info = document.createElement("div");
            info.className = "jb-trx-info";

            const meta = document.createElement("p");
            meta.className = "jb-trx-meta";
            meta.textContent =
                `#TRX-${trx.id} • ${trx.date || "-"}`;

            const title = document.createElement("h3");
            title.className = "jb-trx-title";
            title.textContent =
                trx.class_name || "Kelas Memasak";

            const amount = document.createElement("p");
            amount.className = "jb-trx-amount";
            amount.textContent = formatRupiah(trx.amount);

            const badge = document.createElement("span");
            badge.className =
                `jb-badge ${status.className}`;
            badge.textContent = status.label;

            info.append(meta, title, amount);
            item.append(info, badge);

            transactionList.appendChild(item);
        });
    }

    // ==========================================
    // LOAD PROFIL DAN TRANSAKSI
    // ==========================================

    async function loadAccountFromApi() {
        if (!getAuthToken()) {
            renderEmptyTransactions(
                "Silakan masuk ke akun untuk melihat riwayat transaksi."
            );

            return;
        }

        if (transactionList) {
            transactionList.innerHTML = `
                <div class="jb-loading">
                    <span class="jb-loading-dot"></span>
                    Memuat riwayat transaksi...
                </div>
            `;
        }

        try {
            const response = await fetch(
                `${API_BASE}/profile`,
                {
                    method: "GET",
                    headers: getAuthHeaders()
                }
            );

            const data = await response.json();

            if (response.status === 401) {
                clearAuthentication();

                showAlert(
                    "Sesi akun telah berakhir. Silakan login kembali.",
                    false
                );

                renderEmptyTransactions(
                    "Silakan login kembali untuk melihat riwayat transaksi."
                );

                return;
            }

            if (!response.ok) {
                throw new Error(
                    data.message || "Gagal mengambil data profil."
                );
            }

            // DATA PROFIL
            if (data.user) {
                if (usernameInput) {
                    usernameInput.value =
                        data.user.username ||
                        data.user.name ||
                        "";
                }

                if (emailInput) {
                    emailInput.value =
                        data.user.email || "";
                }
            }

            // DATA TRANSAKSI
            renderTransactions(data.transactions || []);

        } catch (error) {
            console.error(
                "Gagal memuat profil:",
                error
            );

            renderEmptyTransactions(
                "Riwayat transaksi gagal dimuat. Silakan coba kembali."
            );
        }
    }

    // ==========================================
    // UPDATE PROFIL
    // ==========================================

    if (profileForm) {
        profileForm.addEventListener("submit", async (event) => {
            event.preventDefault();

            const username = usernameInput.value.trim();
            const email = emailInput.value.trim();

            const password = passwordInput.value;
            const password_confirmation =
                passwordConfirmationInput.value;

            if (password && password !== password_confirmation) {
                showAlert(
                    "Konfirmasi password tidak cocok.",
                    false
                );
                return;
            }

            if (!getAuthToken()) {
                showAlert(
                    "Anda belum masuk ke akun. Silakan login terlebih dahulu.",
                    false
                );
                return;
            }

            const submitButton = profileForm.querySelector(
                'button[type="submit"]'
            );

            if (!submitButton) return;

            const originalLabel = submitButton.textContent;

            submitButton.disabled = true;
            submitButton.textContent = "Menyimpan...";

            try {
                const response = await fetch(
                    `${API_BASE}/profile`,
                    {
                        method: "PUT",

                        headers: {
                            ...getAuthHeaders(),
                            "Content-Type": "application/json"
                        },

                        body: JSON.stringify({
                            username,
                            email,
                            password,
                            password_confirmation
                        })
                    }
                );

                const data = await response.json();

                if (response.status === 401) {
                    clearAuthentication();

                    window.location.replace("index.html");
                    return;
                }

                if (!response.ok) {
                    throw new Error(
                        data.message || "Gagal memperbarui profil."
                    );
                }

                showAlert(
                    data.message || "Profil berhasil diperbarui.",
                    true
                );

                passwordInput.value = "";
                passwordConfirmationInput.value = "";

            } catch (error) {
                console.error(
                    "Update profil gagal:",
                    error
                );

                showAlert(
                    error.message || "Gagal terhubung ke server.",
                    false
                );

            } finally {
                submitButton.disabled = false;
                submitButton.textContent = originalLabel;
            }
        });
    }

    // ==========================================
    // LOGOUT
    // ==========================================

    if (logoutBtn) {
        logoutBtn.addEventListener("click", async () => {
            if (logoutBtn.disabled) return;

            const originalLabel = logoutBtn.textContent;
            const token = getAuthToken();

            logoutBtn.disabled = true;
            logoutBtn.textContent = "Sedang Keluar...";

            try {
                if (token) {
                    const response = await fetch(
                        `${API_BASE}/logout`,
                        {
                            method: "POST",

                            headers: {
                                Accept: "application/json",
                                Authorization: `Bearer ${token}`
                            }
                        }
                    );

                    if (!response.ok) {
                        console.error(
                            "Server gagal mencabut token logout:",
                            response.status
                        );
                    }
                }

            } catch (error) {
                console.error(
                    "Permintaan logout gagal:",
                    error
                );

            } finally {
                // Bersihkan autentikasi lokal
                clearAuthentication();

                // Kembali ke halaman utama
                window.location.replace("index.html");
            }
        });
    }

    // ==========================================
    // JALANKAN SAAT HALAMAN DIBUKA
    // ==========================================

    loadAccountFromApi();

})();
