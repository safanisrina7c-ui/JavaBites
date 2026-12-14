(function () {
    const contentEl = document.getElementById("admin-content");
    const titleEl = document.getElementById("section-title");
    const eyebrowEl = document.getElementById("section-eyebrow");
    const descEl = document.getElementById("section-description");
    const actionEl = document.getElementById("section-action");
    const alertEl = document.getElementById("admin-alert");

    if (!contentEl) return;

    const api = window.API || window.JavaneseBitesApi || null;
    const authStorageKey = "javanese-bites-auth";
    const loginPageUrl = "admin-login.html";

    function redirectToAdminLogin() {
        window.location.replace(loginPageUrl);
    }

    function hasValidAdminSession() {
        try {
            const session =
                typeof api?.getAuthSession === "function"
                    ? api.getAuthSession()
                    : JSON.parse(sessionStorage.getItem(authStorageKey) || "null");
            return Boolean(session && session.token && session.role === "admin");
        } catch {
            return false;
        }
    }

    function getApiBase() {
        const usesLiveServer =
            ["5500", "5501"].includes(window.location.port) ||
            window.location.protocol === "file:";
        const origin = usesLiveServer
            ? `${window.location.protocol === "file:" ? "http:" : window.location.protocol}//${window.location.hostname || "127.0.0.1"}:8000`
            : window.location.origin;
        return `${origin}/api`;
    }

    const SECTIONS = {
        dashboard: {
            code: "01",
            title: "Dashboard Overview",
            eyebrow: "Javanese Bites · Admin Workspace",
            desc: "Pantau statistik kuliner Jawa dan akses seluruh kategori data dari satu tempat.",
            canCreate: false
        },
        kuliners: {
            code: "02",
            title: "Manajemen Kuliner",
            eyebrow: "Kategori · Kuliner",
            endpoint: "admin/kuliners",
            desc: "Lihat semua data kuliner Jawa, tambah data baru, atau edit informasi kuliner secara langsung.",
            canCreate: true,
            createLabel: "+ Tambah Kuliner",
            fields: [
                {
                    key: "nama_kuliner",
                    label: "Nama Kuliner",
                    type: "text",
                    required: true,
                    apiKeys: ["nama_kuliner", "nama", "name"]
                },
                {
                    key: "id_kategori",
                    label: "Kategori",
                    type: "select",
                    optionsSource: "kategoris",
                    required: true,
                    apiKeys: ["id_kategori", "kategori_id"],
                    displayKeys: ["kategori.nama_kategori", "kategori.nama", "kategori"]
                },
                {
                    key: "id_daerah",
                    label: "Daerah",
                    type: "select",
                    optionsSource: "daerahs",
                    required: true,
                    apiKeys: ["id_daerah", "daerah_id"],
                    displayKeys: ["daerah.nama_daerah", "daerah.nama", "daerah"]
                },
                {
                    key: "deskripsi",
                    label: "Deskripsi",
                    type: "textarea",
                    required: false,
                    apiKeys: ["deskripsi", "description"]
                },
                {
                    key: "sejarah",
                    label: "Sejarah",
                    type: "textarea",
                    required: false,
                    apiKeys: ["sejarah", "history"]
                }
            ]
        },

        reseps: {
            code: "03",
            title: "Manajemen Resep",
            eyebrow: "Kategori · Resep",
            endpoint: "admin/reseps",
            desc: "Kelola resep kuliner Jawa, bahan, cara pembuatan, waktu, dan porsi.",
            canCreate: true,
            createLabel: "+ Tambah Resep",
            fields: [
                {
                    key: "id_kuliner",
                    label: "Kuliner",
                    type: "select",
                    optionsSource: "kuliners",
                    required: true,
                    apiKeys: ["id_kuliner", "kuliner_id", "kuliner.id_kuliner"],
                    displayKeys: ["nama_kuliner", "kuliner.nama_kuliner", "kuliner.nama"]
                },
                {
                    key: "bahan",
                    label: "Bahan (format per baris: Nama Bahan | Jumlah)",
                    type: "textarea",
                    required: true,
                    apiKeys: ["bahan", "ingredients"]
                },
                {
                    key: "cara_pembuatan",
                    label: "Cara Pembuatan (1 baris = 1 langkah)",
                    type: "textarea",
                    required: true,
                    apiKeys: ["cara_pembuatan", "langkah", "steps"]
                },
                {
                    key: "waktu_persiapan",
                    label: "Waktu Persiapan (menit)",
                    type: "number",
                    required: false,
                    apiKeys: ["waktu_persiapan"]
                },
                {
                    key: "waktu_memasak",
                    label: "Waktu Memasak (menit)",
                    type: "number",
                    required: false,
                    apiKeys: ["waktu_memasak"]
                },
                {
                    key: "porsi",
                    label: "Porsi",
                    type: "number",
                    required: false,
                    apiKeys: ["porsi"]
                }
            ]
        },

        kategoris: {
            code: "04",
            title: "Manajemen Kategori",
            eyebrow: "Kategori · Kategori Kuliner",
            endpoint: "admin/kategoris",
            desc: "Atur kategori hidangan seperti Makanan Utama, Jajanan Pasar, Minuman, dan Sambal.",
            canCreate: true,
            createLabel: "+ Tambah Kategori",
            fields: [
                { key: "nama_kategori", label: "Nama Kategori", type: "text", required: true, apiKeys: ["nama_kategori", "nama", "name"] },
                { key: "deskripsi", label: "Deskripsi", type: "textarea", required: false, apiKeys: ["deskripsi", "description"] }
            ]
        },
        daerahs: {
            code: "05",
            title: "Manajemen Daerah",
            eyebrow: "Kategori · Daerah",
            endpoint: "admin/daerahs",
            desc: "Kelola kota dan kabupaten penghasil kuliner khas di Pulau Jawa.",
            canCreate: true,
            createLabel: "+ Tambah Daerah",
            fields: [
                {
                    key: "id_provinsi",
                    label: "Provinsi",
                    type: "select",
                    optionsSource: "provinsis",
                    required: true,
                    apiKeys: ["id_provinsi", "provinsi_id"],
                    displayKeys: ["nama_provinsi", "provinsi.nama_provinsi"]
                },
                {
                    key: "nama_daerah",
                    label: "Nama Daerah",
                    type: "text",
                    required: true,
                    apiKeys: ["nama_daerah", "nama", "name"]
                },
                {
                    key: "jenis_daerah",
                    label: "Jenis Daerah",
                    type: "select",
                    options: [
                        { value: "Kota", label: "Kota" },
                        { value: "Kabupaten", label: "Kabupaten" }
                    ],
                    required: true,
                    apiKeys: ["jenis_daerah"]
                },
                {
                    key: "foto_daerah",
                    label: "Foto Daerah (JPG/JPEG/PNG/WEBP, maks 2MB)",
                    type: "file",
                    accept: "image/jpeg,image/png,image/webp",
                    required: false,
                    apiKeys: ["foto_url", "foto_daerah"],
                    previewKey: "foto_url"
                }
            ]
        },
        provinsis: {
            code: "06",
            title: "Manajemen Provinsi",
            eyebrow: "Kategori · Provinsi",
            endpoint: "admin/provinsis",
            desc: "Kelola wilayah provinsi utama di Pulau Jawa.",
            canCreate: true,
            createLabel: "+ Tambah Provinsi",
            fields: [
                {
                    key: "nama_provinsi",
                    label: "Nama Provinsi",
                    type: "text",
                    required: true,
                    apiKeys: ["nama_provinsi", "nama", "name"]
                }
            ]
        },
        ulasans: {
            code: "07",
            title: "Manajemen Ulasan",
            eyebrow: "Kategori · Ulasan",
            endpoint: "admin/ulasans",
            desc: "Tinjau, tambah, edit, atau hapus ulasan pengunjung terhadap kuliner.",
            canCreate: true,
            createLabel: "+ Tambah Ulasan",
            fields: [
                {
                    key: "id_kuliner",
                    label: "Kuliner",
                    type: "select",
                    optionsSource: "kuliners",
                    required: true,
                    apiKeys: ["id_kuliner", "kuliner_id", "kuliner.id_kuliner"],
                    displayKeys: ["kuliner.nama_kuliner", "nama_kuliner", "kuliner.nama"]
                },
                {
                    key: "nama_pengguna",
                    label: "Nama Pengguna",
                    type: "text",
                    required: true,
                    apiKeys: ["nama_pengguna", "penulis", "nama_user", "username", "name"]
                },
                {
                    key: "rating",
                    label: "Rating (1 - 5)",
                    type: "number",
                    min: 1,
                    max: 5,
                    required: true,
                    apiKeys: ["rating"]
                },
                {
                    key: "komentar",
                    label: "Komentar / Ulasan",
                    type: "textarea",
                    required: true,
                    apiKeys: ["komentar", "ulasan", "isi"]
                },
                {
                    key: "tanggal_ulasan",
                    label: "Tanggal Ulasan",
                    type: "text",
                    required: false,
                    apiKeys: ["tanggal_ulasan", "created_at"]
                }
            ]
        },
        chefs: {
            code: "08",
            title: "Manajemen Chef",
            eyebrow: "Kategori · Chef",
            endpoint: "chefs",
            desc: "Kelola profil chef dan narasumber kelas memasak kuliner Jawa.",
            canCreate: true,
            createLabel: "+ Tambah Chef",
            fields: [
                { key: "nama_chef", label: "Nama Chef", type: "text", required: true, apiKeys: ["nama_chef", "nama", "name"] },
                { key: "spesialisasi", label: "Spesialisasi", type: "text", required: true, apiKeys: ["spesialisasi", "specialty"] },
                { key: "nama_daerah", label: "Daerah", type: "text", required: false, apiKeys: ["nama_daerah", "daerah"] }
            ]
        },
        users: {
            code: "09",
            title: "Manajemen Pengguna",
            eyebrow: "Kategori · Pengguna",
            endpoint: "admin/users",
            desc: "Kelola akun pengguna terdaftar dan peran akses.",
            canCreate: true,
            createLabel: "+ Tambah Pengguna",
            fields: [
                { key: "name", label: "Nama Lengkap", type: "text", required: true, apiKeys: ["name", "nama", "username"] },
                { key: "email", label: "Email", type: "text", required: true, apiKeys: ["email"] },
                { key: "role", label: "Peran", type: "text", required: true, apiKeys: ["role"] }
            ]
        },
        payments: {
            code: "10",
            title: "Verifikasi Pembayaran",
            eyebrow: "Kategori · Pembayaran",
            endpoint: "admin/class-payments",
            desc: "Periksa dan perbarui status pembayaran kelas memasak atau pesanan mitra.",
            canCreate: false,
            fields: [
                { key: "kode", label: "Kode Transaksi", type: "text", required: true, apiKeys: ["kode", "code", "order_id", "id"] },
                { key: "pelanggan", label: "Nama Pelanggan", type: "text", required: true, apiKeys: ["pelanggan", "user_name", "nama"] },
                { key: "nominal", label: "Nominal", type: "text", required: true, apiKeys: ["nominal", "amount", "total"] },
                { key: "status", label: "Status", type: "text", required: true, apiKeys: ["status"] }
            ]
        },
        profile: {
            code: "11",
            title: "Pengaturan Admin",
            eyebrow: "Kategori · Pengaturan",
            endpoint: "admin/profile",
            desc: "Perbarui informasi profil administrator dan preferensi workspace.",
            canCreate: false,
            fields: [
                { key: "name", label: "Nama Admin", type: "text", required: true, apiKeys: ["name", "nama", "username"] },
                { key: "email", label: "Email Admin", type: "text", required: true, apiKeys: ["email"] },
                { key: "role", label: "Peran / Catatan", type: "text", required: false, apiKeys: ["role", "catatan"] }
            ]
        },
        support: {
            code: "12",
            title: "Pesan Bantuan",
            eyebrow: "Kategori · Bantuan",
            endpoint: "admin/support-messages",
            desc: "Tinjau pesan pengguna dan kirim balasan yang tersimpan dalam database.",
            canCreate: false,
            fields: []
        }
    };

    const SEED_DATA = {
        kuliners: [
            {
                id: 1,
                nama_kuliner: "Bakso Malang",
                id_kategori: 1,
                _display_id_kategori: "Makanan Utama",
                id_daerah: 2,
                _display_id_daerah: "Malang",
                deskripsi: "Hidangan bakso kuah kaldu sapi hangat dengan aneka isian.",
                sejarah: "Berkembang pesat di Malang dan populer di seluruh Jawa."
            },
            {
                id: 2,
                nama_kuliner: "Rawon Surabaya",
                id_kategori: 1,
                _display_id_kategori: "Makanan Utama",
                id_daerah: 1,
                _display_id_daerah: "Surabaya",
                deskripsi: "Sup daging berkuah hitam pekat dari kluwek dengan tauge pendek dan sambal.",
                sejarah: "Kuliner khas Jawa Timur dengan cita rasa kluwek yang kuat."
            }
        ],
        reseps: [
            {
                id: 1,
                id_kuliner: 2,
                _display_id_kuliner: "Rawon Surabaya",
                bahan: "Daging sapi sandung lamur | 500 gr\nKluwek | 5 buah\nDaun jeruk | 4 lembar\nSerai | 2 batang",
                cara_pembuatan: "Rebus daging sapi hingga empuk.\nHaluskan bumbu dan kluwek lalu tumis hingga harum.\nMasukkan bumbu ke kuah kaldu, masak sampai meresap dan sajikan."
            }
        ],
        kategoris: [
            { id: 1, nama_kategori: "Makanan Utama", deskripsi: "Hidangan utama khas daerah di Pulau Jawa" },
            { id: 2, nama_kategori: "Jajanan Pasar", deskripsi: "Camilan dan kue tradisional" }
        ],
        daerahs: [
            {
                id: 1,
                id_provinsi: 3,
                _display_id_provinsi: "Jawa Timur",
                nama_daerah: "Surabaya",
                jenis_daerah: "Kota",
                foto_daerah: "",
                foto_url: ""
            },
            {
                id: 2,
                id_provinsi: 3,
                _display_id_provinsi: "Jawa Timur",
                nama_daerah: "Malang",
                jenis_daerah: "Kota",
                foto_daerah: "",
                foto_url: ""
            }
        ],
        provinsis: [
            { id: 1, nama_provinsi: "Jawa Barat" },
            { id: 2, nama_provinsi: "DI Yogyakarta" },
            { id: 3, nama_provinsi: "Jawa Timur" }
        ],
        ulasans: [
            {
                id: 1,
                id_kuliner: 2,
                _display_id_kuliner: "Rawon Surabaya",
                nama_pengguna: "Rina Wulandari",
                rating: 5,
                komentar: "Kuahnya gurih pekat dan dagingnya empuk sekali.",
                tanggal_ulasan: "2026-12-01"
            }
        ],
        chefs: [
            { id: 1, nama_chef: "Chef Ratna Sari", spesialisasi: "Kuliner Keraton & Rempah", nama_daerah: "Yogyakarta" }
        ],
        users: [
            { id: 1, name: "Administrator", email: "admin@javanesebites.id", role: "admin" }
        ],
        payments: [
            { id: 1, kode: "INV-JB-1024", pelanggan: "Andi Saputra", nominal: "Rp 150.000", status: "Menunggu Verifikasi" }
        ],
        profile: [
            { id: 1, name: "Administrator", email: "admin@javanesebites.id", role: "admin" }
        ]
    };

    const STORAGE_KEY = "jb_admin_records_v6";

    function cloneSeed() {
        return JSON.parse(JSON.stringify(SEED_DATA));
    }

    function loadCache() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) return cloneSeed();
            return Object.assign(cloneSeed(), JSON.parse(raw));
        } catch {
            return cloneSeed();
        }
    }

    function saveCache(data) {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
        } catch {}
    }

    let cache = loadCache();
    function getByPath(obj, path) {
        if (!obj || !path) return undefined;
        return path.split(".").reduce((acc, part) => (acc && acc[part] !== undefined ? acc[part] : undefined), obj);
    }

    function extractList(payload) {
        if (Array.isArray(payload)) return payload;
        if (Array.isArray(payload?.data)) return payload.data;
        if (Array.isArray(payload?.data?.data)) return payload.data.data;
        if (payload?.data && typeof payload.data === "object" && !payload.data.stats) return [payload.data];
        return null;
    }

    function formatListField(value) {
        if (Array.isArray(value)) {
            return value
                .map((item) => {
                    if (typeof item === "string") return item;
                    if (item && typeof item === "object") {
                        const step = item.instruksi || item.langkah || item.step;
                        if (step) return String(step);
                        const name = item.nama_bahan || item.nama || item.ingredient || "";
                        const amount = item.jumlah || item.amount || "";
                        return amount ? `${name} | ${amount}` : String(name);
                    }
                    return String(item);
                })
                .filter(Boolean)
                .join("\n");
        }
        return value === undefined || value === null ? "" : String(value);
    }

    function normalizeRow(sectionKey, rawItem, index) {
        const cfg = SECTIONS[sectionKey];
        const row = {
            id:
                rawItem?.id_provinsi ??
                rawItem?.id_kota_kabupaten ??
                rawItem?.id_ulasan ??
                rawItem?.id_resep ??
                rawItem?.id_kuliner ??
                rawItem?.id_kategori ??
                rawItem?.id_daerah ??
                rawItem?.id ??
                index + 1
        };

        if (rawItem?.foto_url) {
            row.foto_url = String(rawItem.foto_url);
        }

        (cfg?.fields || []).forEach((f) => {
            if (f.type === "file") {
                const existingUrl = rawItem?.foto_url || rawItem?.foto_daerah || "";
                row[f.key] = existingUrl ? String(existingUrl) : "";
                return;
            }

            let val = "";
            for (const k of f.apiKeys || [f.key]) {
                const candidate = getByPath(rawItem, k);
                if (candidate !== undefined && candidate !== null && candidate !== "") {
                    val =
                        typeof candidate === "object"
                            ? candidate.nama_provinsi ||
                              candidate.nama_kuliner ||
                              candidate.nama_kategori ||
                              candidate.nama_daerah ||
                              candidate.nama ||
                              candidate.name ||
                              ""
                            : formatListField(candidate);
                    break;
                }
            }
            row[f.key] = val;

            if (f.type === "select" && Array.isArray(f.displayKeys)) {
                for (const dk of f.displayKeys) {
                    const labelVal = getByPath(rawItem, dk);
                    if (labelVal !== undefined && labelVal !== null && labelVal !== "") {
                        row[`_display_${f.key}`] = String(labelVal);
                        break;
                    }
                }
            }
        });

        return row;
    }

    async function fetchDashboardData() {
        if (!api?.request) {
            throw new Error("Koneksi API dashboard tidak tersedia.");
        }

        const response = await api.request(`${getApiBase()}/admin/dashboard`);
        if (!response?.data?.stats || !response?.data?.section_counts) {
            throw new Error("Respons statistik dashboard dari API tidak lengkap.");
        }

        return response.data;
    }

    async function fetchSectionRows(sectionKey) {
        const cfg = SECTIONS[sectionKey];
        if (!cfg?.endpoint || !api?.request) {
            return cache[sectionKey] || [];
        }

        try {
            const res = await api.request(`${getApiBase()}/${cfg.endpoint}`);

            if (Array.isArray(res?.kuliners) && res.kuliners.length > 0) {
                cache.kuliners = res.kuliners.map((k, idx) => normalizeRow("kuliners", k, idx));
            }

            if (Array.isArray(res?.provinsis) && res.provinsis.length > 0) {
                cache.provinsis = res.provinsis.map((p, idx) => normalizeRow("provinsis", p, idx));
            }

            const list = extractList(res);
            if (list) {
                const normalized = list.map((item, idx) => normalizeRow(sectionKey, item, idx));
                cache[sectionKey] = normalized;
                saveCache(cache);
                return normalized;
            }
            return cache[sectionKey] || [];
        } catch (err) {
            showAlert(`Menggunakan data cache/lokal (${err.message}).`);
            return cache[sectionKey] || [];
        }
    }

    function buildApiPayload(sectionKey, rawPayload, filesMap, isEdit) {
        const cfg = SECTIONS[sectionKey];
        const hasFile = Object.values(filesMap || {}).some((file) => Boolean(file));

        if (hasFile) {
            const fd = new FormData();
            if (isEdit) {
                fd.append("_method", "PUT");
            }
            Object.entries(rawPayload || {}).forEach(([k, v]) => {
                if (v !== undefined && v !== null && v !== "") {
                    fd.append(k, String(v));
                }
            });
            Object.entries(filesMap || {}).forEach(([k, file]) => {
                if (file) {
                    fd.append(k, file);
                }
            });
            return { isMultipart: true, body: fd };
        }

        const out = Object.assign({}, rawPayload);
        if (sectionKey === "ulasans") {
            delete out.tanggal_ulasan;
        }
        delete out.foto_daerah;

        (cfg?.fields || []).forEach((f) => {
            if ((f.type === "number" || f.type === "select") && out[f.key] !== "" && out[f.key] !== undefined) {
                const num = Number(out[f.key]);
                if (!Number.isNaN(num)) {
                    out[f.key] = num;
                } else if (!f.required) {
                    delete out[f.key];
                }
            }
        });

        return { isMultipart: false, body: JSON.stringify(out) };
    }

    async function saveToApi(sectionKey, payload, filesMap, editId) {
        const cfg = SECTIONS[sectionKey];
        if (!cfg?.endpoint || !api?.request) return null;

        const base = `${getApiBase()}/${cfg.endpoint}`;
        const isEdit = Boolean(editId);
        const url = isEdit ? `${base}/${encodeURIComponent(editId)}` : base;
        const prepared = buildApiPayload(sectionKey, payload, filesMap, isEdit);
        const method = prepared.isMultipart ? "POST" : (isEdit ? "PUT" : "POST");

        try {
            const options = {
                method,
                body: prepared.body
            };
            if (!prepared.isMultipart) {
                options.headers = { "Content-Type": "application/json" };
            }

            const res = await api.request(url, options);
            return res?.data ? normalizeRow(sectionKey, res.data, 0) : null;
        } catch (err) {
            showAlert(`Tersimpan di cache lokal (${err.message}).`);
            return null;
        }
    }

    async function deleteFromApi(sectionKey, id) {
        const cfg = SECTIONS[sectionKey];
        if (!cfg?.endpoint || !api?.request) return;

        try {
            await api.request(`${getApiBase()}/${cfg.endpoint}/${encodeURIComponent(id)}`, {
                method: "DELETE"
            });
        } catch (err) {
            showAlert(`Dihapus dari cache lokal (${err.message}).`);
        }
    }

    function getCurrentSection() {
        const params = new URLSearchParams(window.location.search);
        const raw = (params.get("section") || "dashboard").toLowerCase().trim();
        return SECTIONS[raw] ? raw : "dashboard";
    }

    function escapeHtml(val) {
        return String(val ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;");
    }

    function showAlert(msg) {
        if (!alertEl) return;
        if (!msg) {
            alertEl.hidden = true;
            alertEl.textContent = "";
            return;
        }
        alertEl.hidden = false;
        alertEl.textContent = msg;
    }

    function updateActiveNav(sectionKey) {
        document.querySelectorAll(".side-link[data-section]").forEach((link) => {
            const isMatch = link.dataset.section === sectionKey;
            link.classList.toggle("is-active", isMatch);
            link.classList.toggle("active", isMatch);
            if (isMatch) {
                link.setAttribute("aria-current", "page");
            } else {
                link.removeAttribute("aria-current");
            }
        });
    }

    function renderAllCategoriesGrid(sectionCounts = {}) {
        const items = Object.keys(SECTIONS)
            .filter((k) => k !== "dashboard")
            .map((key) => {
                const cfg = SECTIONS[key];
                const count = sectionCounts[key];
                const countLabel = Number.isFinite(count)
                    ? `${count} Data`
                    : key === "profile"
                        ? "Pengaturan"
                        : "Data tidak tersedia";
                return `
                    <a class="jb-cat-card" href="admin.html?section=${key}">
                        <div class="jb-cat-top">
                            <span class="jb-cat-code">${cfg.code}</span>
                            <span class="jb-cat-count">${countLabel}</span>
                        </div>
                        <h3>${escapeHtml(cfg.title.replace(/^Manajemen\s+/i, ""))}</h3>
                        <p>${escapeHtml(cfg.desc)}</p>
                        <span class="jb-cat-go">Kelola &amp; Edit →</span>
                    </a>
                `;
            })
            .join("");

        return `
            <div class="jb-cat-section">
                <div class="jb-cat-heading">
                    <h2>Semua Kategori &amp; Modul</h2>
                    <p>Pilih kategori di bawah ini untuk melihat isi data maupun melakukan edit.</p>
                </div>
                <div class="jb-cat-grid">${items}</div>
            </div>
        `;
    }

    async function renderDashboard() {
        contentEl.innerHTML = `
            <div class="jb-kpi-row">
                <div class="jb-kpi-card"><span>Total Kuliner</span><strong>—</strong><small>Kuliner terdaftar</small></div>
                <div class="jb-kpi-card"><span>Daerah Unik</span><strong>—</strong><small>Kota dan kabupaten</small></div>
                <div class="jb-kpi-card"><span>Total Resep</span><strong>—</strong><small>Resep kuliner Jawa</small></div>
                <div class="jb-kpi-card"><span>Total Pengguna</span><strong>—</strong><small>Akun pengguna, tidak termasuk admin</small></div>
            </div>
            ${renderAllCategoriesGrid()}
        `;

        try {
            const dashboard = await fetchDashboardData();
            const { stats, section_counts: sectionCounts } = dashboard;
            const values = [
                stats.culinary,
                stats.regions,
                stats.recipes,
                stats.users
            ];

            if (!values.every((value) => Number.isFinite(value))) {
                throw new Error("API mengirim statistik dashboard dengan format yang tidak valid.");
            }

            contentEl.querySelectorAll(".jb-kpi-card strong").forEach((value, index) => {
                value.textContent = String(values[index]);
            });
            contentEl.querySelector(".jb-cat-section").outerHTML =
                renderAllCategoriesGrid(sectionCounts);
            showAlert("");

            if (typeof window.jbRenderDashboardCharts === "function") {
                window.jbRenderDashboardCharts(dashboard.charts);
            }
        } catch (error) {
            showAlert(`Statistik dashboard tidak dapat dimuat dari API: ${error.message}`);

            if (typeof window.jbRenderDashboardCharts === "function") {
                window.jbRenderDashboardCharts(null);
            }
        }
    }

    function getSelectOptions(field) {
        if (Array.isArray(field.options)) {
            return field.options;
        }
        const sourceRows = cache[field.optionsSource] || [];
        return sourceRows.map((item) => {
            const label =
                item.nama_provinsi ||
                item.nama_kuliner ||
                item.nama_kategori ||
                item.nama_daerah ||
                item.nama ||
                item.name ||
                `#${item.id}`;
            return { value: String(item.id), label: `${label} (#${item.id})` };
        });
    }

    function ensureEditorModal() {
        if (document.getElementById("jb-edit-modal")) return;

        const modal = document.createElement("div");
        modal.id = "jb-edit-modal";
        modal.className = "jb-modal-backdrop";
        modal.hidden = true;
        modal.innerHTML = `
            <div class="jb-modal-card" role="dialog" aria-modal="true" aria-labelledby="jb-modal-title">
                <div class="jb-modal-head">
                    <h2 id="jb-modal-title">Edit Data</h2>
                    <button type="button" class="jb-modal-close" id="jb-modal-close" aria-label="Tutup">✕</button>
                </div>
                <form id="jb-edit-form" class="jb-modal-form">
                    <input type="hidden" id="jb-record-id" />
                    <div id="jb-modal-fields" class="jb-modal-fields"></div>
                    <div class="jb-modal-actions">
                        <button type="button" class="jb-btn-secondary" id="jb-modal-cancel">Batal</button>
                        <button type="submit" class="jb-btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        `;
        document.body.appendChild(modal);

        modal.querySelector("#jb-modal-close").addEventListener("click", () => {
            modal.hidden = true;
        });
        modal.querySelector("#jb-modal-cancel").addEventListener("click", () => {
            modal.hidden = true;
        });
        modal.addEventListener("click", (e) => {
            if (e.target === modal) modal.hidden = true;
        });

        modal.querySelector("#jb-edit-form").addEventListener("submit", async (e) => {
            e.preventDefault();
            const sectionKey = getCurrentSection();
            const cfg = SECTIONS[sectionKey];
            if (!cfg?.fields) return;

            const list = cache[sectionKey] || [];
            const idVal = modal.querySelector("#jb-record-id").value;
            const existingItem = idVal ? list.find((r) => String(r.id) === String(idVal)) : null;
            const payload = {};
            const filesMap = {};
            const displayMap = {};

            cfg.fields.forEach((f) => {
                const el = modal.querySelector(`[name="${f.key}"]`);
                if (f.type === "file") {
                    const selectedFile = el?.files?.[0] || null;
                    if (selectedFile) {
                        filesMap[f.key] = selectedFile;
                        displayMap[f.key] = URL.createObjectURL(selectedFile);
                    } else if (existingItem?.[f.key]) {
                        displayMap[f.key] = existingItem[f.key];
                    }
                    return;
                }

                const val = el ? el.value.trim() : "";
                payload[f.key] = val;

                if (f.type === "select" && el && el.tagName === "SELECT") {
                    const optText = el.options[el.selectedIndex]?.text || "";
                    displayMap[`_display_${f.key}`] = optText.replace(/\s*\(#\d+\)$/, "");
                }
            });

            const savedServerRow = await saveToApi(sectionKey, payload, filesMap, idVal || null);
            const finalRow = savedServerRow || Object.assign({}, payload, displayMap);

            if (idVal) {
                const idx = list.findIndex((r) => String(r.id) === String(idVal));
                if (idx !== -1) list[idx] = Object.assign({}, list[idx], finalRow);
            } else {
                const nextId = finalRow.id || (list.reduce((max, r) => Math.max(max, Number(r.id) || 0), 0) + 1);
                list.unshift(Object.assign({ id: nextId }, finalRow));
            }

            cache[sectionKey] = list;
            saveCache(cache);
            modal.hidden = true;
            await renderSection(sectionKey);
        });
    }

    async function openEditorModal(sectionKey, item) {
        await Promise.all([
            fetchSectionRows("kuliners"),
            fetchSectionRows("kategoris"),
            fetchSectionRows("daerahs"),
            fetchSectionRows("provinsis")
        ]);

        ensureEditorModal();
        const cfg = SECTIONS[sectionKey];
        const modal = document.getElementById("jb-edit-modal");
        const isEdit = Boolean(item && item.id != null);

        modal.querySelector("#jb-modal-title").textContent = isEdit
            ? `Edit ${cfg.title.replace(/^Manajemen\s+/i, "")}`
            : `Tambah ${cfg.title.replace(/^Manajemen\s+/i, "")}`;
        modal.querySelector("#jb-record-id").value = isEdit ? String(item.id) : "";

        modal.querySelector("#jb-modal-fields").innerHTML = cfg.fields
            .map((f) => {
                const val = item ? item[f.key] ?? "" : "";
                if (f.type === "file") {
                    const previewSrc = item?.foto_url || (typeof val === "string" && val.startsWith("http") ? val : "");
                    const previewHtml = previewSrc
                        ? `<img src="${escapeHtml(previewSrc)}" alt="Preview" class="jb-thumb-preview" />`
                        : "";
                    return `
                        <label class="jb-field">
                            <span>${escapeHtml(f.label)}</span>
                            <input
                                type="file"
                                name="${escapeHtml(f.key)}"
                                accept="${escapeHtml(f.accept || "image/*")}"
                                ${f.required && !isEdit ? "required" : ""}
                            />
                            ${previewHtml}
                        </label>
                    `;
                }
                if (f.type === "textarea") {
                    return `
                        <label class="jb-field">
                            <span>${escapeHtml(f.label)}</span>
                            <textarea name="${escapeHtml(f.key)}" rows="3" ${f.required ? "required" : ""}>${escapeHtml(val)}</textarea>
                        </label>
                    `;
                }
                if (f.type === "select") {
                    const opts = getSelectOptions(f);
                    const hasCurrent = opts.some((o) => o.value === String(val));
                    const mergedOpts = !hasCurrent && val
                        ? [{ value: String(val), label: `${item[`_display_${f.key}`] || `ID ${val}`} (#${val})` }, ...opts]
                        : opts;

                    const optionsHtml = [
                        `<option value="">-- Pilih ${escapeHtml(f.label)} --</option>`,
                        ...mergedOpts.map(
                            (o) => `<option value="${escapeHtml(o.value)}" ${String(val) === o.value ? "selected" : ""}>${escapeHtml(o.label)}</option>`
                        )
                    ].join("");

                    return `
                        <label class="jb-field">
                            <span>${escapeHtml(f.label)}</span>
                            <select name="${escapeHtml(f.key)}" ${f.required ? "required" : ""}>${optionsHtml}</select>
                        </label>
                    `;
                }

                const minAttr = f.min !== undefined ? `min="${escapeHtml(f.min)}"` : "";
                const maxAttr = f.max !== undefined ? `max="${escapeHtml(f.max)}"` : "";

                return `
                    <label class="jb-field">
                        <span>${escapeHtml(f.label)}</span>
                        <input
                            type="${escapeHtml(f.type)}"
                            name="${escapeHtml(f.key)}"
                            value="${escapeHtml(val)}"
                            ${minAttr}
                            ${maxAttr}
                            ${f.required ? "required" : ""}
                        />
                    </label>
                `;
            })
            .join("");

        modal.hidden = false;
    }

    function renderCellHtml(row, field) {
        if (field.type === "file") {
            const imgUrl = row.foto_url || (typeof row[field.key] === "string" && row[field.key].startsWith("http") ? row[field.key] : "");
            if (imgUrl) {
                return `<img src="${escapeHtml(imgUrl)}" alt="${escapeHtml(row.nama_daerah || "Foto")}" class="jb-table-thumb" />`;
            }
            return escapeHtml(row[field.key] || "-");
        }
        if (field.type === "select") {
            const label = row[`_display_${field.key}`];
            return escapeHtml(label || (row[field.key] ? `${row[field.key]}` : "-"));
        }
        return escapeHtml(row[field.key] || "-");
    }

    async function renderCrudSection(sectionKey) {
        ensureEditorModal();
        const cfg = SECTIONS[sectionKey];
        const rows = await fetchSectionRows(sectionKey);

        if (actionEl) {
            actionEl.innerHTML = cfg.canCreate
                ? `<button type="button" class="jb-btn-primary" id="jb-btn-create">${escapeHtml(cfg.createLabel || "+ Tambah Data")}</button>`
                : "";
            const createBtn = actionEl.querySelector("#jb-btn-create");
            if (createBtn) {
                createBtn.addEventListener("click", () => openEditorModal(sectionKey, null));
            }
        }

        const headersHtml = cfg.fields.map((f) => `<th>${escapeHtml(f.label)}</th>`).join("");
        const bodyHtml = rows.length
            ? rows
                  .map((row) => {
                      const cells = cfg.fields
                          .map((f) => `<td class="jb-cell-wrap">${renderCellHtml(row, f)}</td>`)
                          .join("");
                      return `
                          <tr>
                              ${cells}
                              <td class="jb-td-actions">
                                  <button type="button" class="jb-btn-edit" data-edit-id="${escapeHtml(row.id)}">Edit</button>
                                  <button type="button" class="jb-btn-delete" data-delete-id="${escapeHtml(row.id)}">Hapus</button>
                              </td>
                          </tr>
                      `;
                  })
                  .join("")
            : `<tr><td colspan="${cfg.fields.length + 1}" class="jb-empty-row">Belum ada data pada kategori ini.</td></tr>`;

        contentEl.innerHTML = `
            <div class="jb-table-card">
                <div class="jb-table-toolbar">
                    <input
                        type="search"
                        id="jb-table-search"
                        class="jb-search-input"
                        placeholder="Cari data ${escapeHtml(cfg.title.replace(/^Manajemen\s+/i, "").toLowerCase())}..."
                        aria-label="Cari data"
                    />
                    <span class="jb-total-badge">${rows.length} data</span>
                </div>
                <div class="jb-table-wrap">
                    <table class="jb-data-table">
                        <thead>
                            <tr>
                                ${headersHtml}
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="jb-table-tbody">${bodyHtml}</tbody>
                    </table>
                </div>
            </div>
        `;

        contentEl.querySelectorAll("[data-edit-id]").forEach((btn) => {
            btn.addEventListener("click", () => {
                const target = rows.find((r) => String(r.id) === String(btn.dataset.editId));
                if (target) openEditorModal(sectionKey, target);
            });
        });

        contentEl.querySelectorAll("[data-delete-id]").forEach((btn) => {
            btn.addEventListener("click", async () => {
                const delId = btn.dataset.deleteId;
                await deleteFromApi(sectionKey, delId);
                cache[sectionKey] = rows.filter((r) => String(r.id) !== String(delId));
                saveCache(cache);
                await renderSection(sectionKey);
            });
        });

        const searchInput = contentEl.querySelector("#jb-table-search");
        if (searchInput) {
            searchInput.addEventListener("input", () => {
                const q = searchInput.value.toLowerCase().trim();
                contentEl.querySelectorAll("#jb-table-tbody tr").forEach((tr) => {
                    const text = tr.textContent.toLowerCase();
                    tr.hidden = q.length > 0 && !text.includes(q);
                });
            });
        }
    }

    function formatSupportDate(value) {
        if (!value) return "-";
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return escapeHtml(value);
        return date.toLocaleString("id-ID", {
            dateStyle: "medium",
            timeStyle: "short"
        });
    }

    function renderSupportReplies(replies) {
        if (!Array.isArray(replies) || replies.length === 0) {
            return `<p class="jb-support-empty-reply">Belum ada balasan admin.</p>`;
        }

        return replies.map((reply) => `
            <article class="jb-support-reply">
                <div class="jb-support-reply-head">
                    <strong>${escapeHtml(reply.admin?.name || "Admin")}</strong>
                    <span>${formatSupportDate(reply.created_at)}</span>
                </div>
                <p>${escapeHtml(reply.pesan)}</p>
            </article>
        `).join("");
    }

    async function renderSupportSection() {
        if (actionEl) actionEl.innerHTML = "";
        contentEl.innerHTML = `
            <div class="jb-support-loading">Memuat pesan bantuan...</div>
        `;

        try {
            const response = await api.request(`${getApiBase()}/admin/support-messages`);
            const messages = extractList(response) || [];

            contentEl.innerHTML = messages.length
                ? `<div class="jb-support-list">${messages.map((message) => `
                    <article class="jb-support-card">
                        <header class="jb-support-head">
                            <div>
                                <span class="jb-support-status">${escapeHtml(message.status || "baru")}</span>
                                <h2>${escapeHtml(message.subjek || "Tanpa subjek")}</h2>
                                <p>${escapeHtml(message.nama || "Pengguna")} · ${escapeHtml(message.email || "-")}</p>
                            </div>
                            <time>${formatSupportDate(message.created_at)}</time>
                        </header>
                        <div class="jb-support-meta">
                            <span>Kategori: ${escapeHtml(message.kategori || "-")}</span>
                            <span>ID Pesan: ${escapeHtml(message.id)}</span>
                        </div>
                        <p class="jb-support-message">${escapeHtml(message.pesan || "-")}</p>
                        <div class="jb-support-replies">
                            <h3>Riwayat Balasan</h3>
                            ${renderSupportReplies(message.balasan)}
                        </div>
                        <form class="jb-support-form" data-reply-id="${escapeHtml(message.id)}">
                            <label for="reply-${escapeHtml(message.id)}">Balas sebagai admin</label>
                            <textarea
                                id="reply-${escapeHtml(message.id)}"
                                name="pesan"
                                rows="4"
                                maxlength="3000"
                                placeholder="Tulis balasan untuk pengguna..."
                                required
                            ></textarea>
                            <button type="submit" class="jb-btn-primary">Kirim Balasan</button>
                        </form>
                    </article>
                `).join("")}</div>`
                : `<div class="jb-support-empty">Belum ada pesan bantuan masuk.</div>`;

            contentEl.querySelectorAll(".jb-support-form").forEach((form) => {
                form.addEventListener("submit", async (event) => {
                    event.preventDefault();
                    const button = form.querySelector("button");
                    const textarea = form.querySelector("textarea");
                    button.disabled = true;
                    button.textContent = "Mengirim...";

                    try {
                        await api.request(
                            `${getApiBase()}/admin/support-messages/${encodeURIComponent(form.dataset.replyId)}/replies`,
                            {
                                method: "POST",
                                headers: { "Content-Type": "application/json" },
                                body: JSON.stringify({ pesan: textarea.value })
                            }
                        );
                        showAlert("");
                        await renderSupportSection();
                    } catch (error) {
                        showAlert(`Balasan gagal dikirim: ${error.message}`);
                        button.disabled = false;
                        button.textContent = "Kirim Balasan";
                    }
                });
            });
        } catch (error) {
            contentEl.innerHTML = `
                <div class="jb-support-empty">Pesan bantuan tidak dapat dimuat.</div>
            `;
            showAlert(`Pesan bantuan tidak dapat dimuat: ${error.message}`);
        }
    }

    async function renderSection(sectionKey) {
        const cfg = SECTIONS[sectionKey] || SECTIONS.dashboard;
        showAlert("");
        updateActiveNav(sectionKey);

        if (eyebrowEl) eyebrowEl.textContent = cfg.eyebrow;
        if (titleEl) titleEl.textContent = cfg.title;
        if (descEl) descEl.textContent = cfg.desc;

        if (sectionKey === "dashboard") {
            if (actionEl) actionEl.innerHTML = "";
            await renderDashboard();
        } else if (sectionKey === "support") {
            await renderSupportSection();
        } else {
            await renderCrudSection(sectionKey);
        }
    }

    function bindAdminLogout() {
        const logoutBtn = document.getElementById("admin-logout");
        if (!logoutBtn) return;

        logoutBtn.addEventListener("click", async () => {
            logoutBtn.disabled = true;
            try {
                if (typeof api?.logout === "function") {
                    await api.logout();
                }
            } catch {
                // Tetap lanjutkan pembersihan sesi dan redirect walau request API gagal
            } finally {
                try {
                    sessionStorage.removeItem(authStorageKey);
                } catch {}
                redirectToAdminLogin();
            }
        });
    }

    document.addEventListener("DOMContentLoaded", () => {
        bindAdminLogout();
        if (!hasValidAdminSession()) {
            redirectToAdminLogin();
            return;
        }
        renderSection(getCurrentSection());
    });

    window.addEventListener("popstate", () => {
        if (!hasValidAdminSession()) {
            redirectToAdminLogin();
            return;
        }
        renderSection(getCurrentSection());
    });

    window.jbRenderAdminSection = renderSection;
})();