
(() => {
    "use strict";

    const API_URL = "http://127.0.0.1:8000";
    const page = document.body.dataset.page;

    // =====================================================
    // FUNGSI UMUM
    // =====================================================

    function formatRupiah(amount) {
        return new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            maximumFractionDigits: 0
        }).format(Number(amount) || 0);
    }

    function escapeHTML(value) {
        return String(value ?? "").replace(/[&<>"']/g, character => ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        })[character]);
    }

    function getLocalDateTimeMinimum() {
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        return now.toISOString().slice(0, 16);
    }

    // =====================================================
    // HALAMAN JELAJAHI DAERAH
    // =====================================================

    if (page === "regions") {
        const searchInput = document.getElementById("region-search");
        const provinceSelect = document.getElementById("province-select");
        const regionSelect = document.getElementById("region-select");
        const regionGroups = document.getElementById("region-groups");
        const status = document.getElementById("region-status");

        if (
            !searchInput ||
            !provinceSelect ||
            !regionSelect ||
            !regionGroups ||
            !status
        ) {
            console.error("Elemen halaman daerah tidak lengkap.");
            return;
        }

        let allRegions = [];
        let allProvinces = [];

        async function initializeRegions() {
            try {
                status.textContent = "Mengambil data dari database...";

                const [regionResponse, provinceResponse] =
                    await Promise.all([
                        JavaneseBitesApi.getRegions(),
                        JavaneseBitesApi.getProvinces()
                    ]);

                allRegions = regionResponse.data || [];
                allProvinces = provinceResponse.data || [];

                fillProvinceOptions();
                fillRegionOptions(allRegions);
                renderRegions(allRegions);

                status.textContent =
                    `Berhasil memuat ${allRegions.length} daerah.`;

            } catch (error) {
                console.error("Gagal mengambil data daerah:", error);

                status.textContent =
                    "Gagal menghubungkan ke database. Pastikan server berjalan.";
            }
        }

        function fillProvinceOptions() {
            provinceSelect.replaceChildren();

            const defaultOption = document.createElement("option");
            defaultOption.value = "";
            defaultOption.textContent = "Semua provinsi";
            provinceSelect.appendChild(defaultOption);

            allProvinces.forEach(province => {
                const option = document.createElement("option");
                option.value = province.id;
                option.textContent = province.name;
                provinceSelect.appendChild(option);
            });
        }

        function fillRegionOptions(regions) {
            regionSelect.replaceChildren();

            const defaultOption = document.createElement("option");
            defaultOption.value = "";
            defaultOption.textContent = "Semua kota/kabupaten";
            regionSelect.appendChild(defaultOption);

            regions.forEach(region => {
                const option = document.createElement("option");
                option.value = region.id;
                option.textContent = region.name;
                regionSelect.appendChild(option);
            });
        }

        function renderRegions(regions) {
            regionGroups.replaceChildren();

            if (!regions.length) {
                regionGroups.textContent = "Daerah tidak ditemukan.";
                return;
            }

            const grouped = {};

            regions.forEach(region => {
                const provinceName =
                    region.province || "Provinsi lainnya";

                if (!grouped[provinceName]) {
                    grouped[provinceName] = [];
                }

                grouped[provinceName].push(region);
            });

            Object.entries(grouped).forEach(
                ([provinceName, provinceRegions]) => {
                    const section = document.createElement("section");
                    section.className = "region-group";

                    const heading = document.createElement("h2");
                    heading.textContent = provinceName;

                    const grid = document.createElement("div");
                    grid.className = "area-grid";

                    provinceRegions.forEach(region => {
                        const link = document.createElement("a");

                        link.className = "area-card";
                        link.href =
                            `pencarian.html?kota=${encodeURIComponent(region.name)}`;

                        if (region.foto_daerah) {
                            const imageUrl =
                                `${API_URL}/${encodeURI(region.foto_daerah)}`;

                            link.style.backgroundImage =
                                `url("${imageUrl}")`;
                        }

                        const type = document.createElement("span");
                        type.textContent = region.type || "Daerah";

                        const title = document.createElement("h3");
                        title.textContent = region.name;

                        link.append(type, title);
                        grid.appendChild(link);
                    });

                    section.append(heading, grid);
                    regionGroups.appendChild(section);
                }
            );
        }

        function applyFilters() {
            const keyword =
                searchInput.value.toLocaleLowerCase("id").trim();

            const provinceId = provinceSelect.value;
            const regionId = regionSelect.value;

            const filtered = allRegions.filter(region => {
                const matchesName =
                    String(region.name || "")
                        .toLocaleLowerCase("id")
                        .includes(keyword);

                const matchesProvince =
                    !provinceId ||
                    String(region.province_id) === provinceId;

                const matchesRegion =
                    !regionId ||
                    String(region.id) === regionId;

                return (
                    matchesName &&
                    matchesProvince &&
                    matchesRegion
                );
            });

            renderRegions(filtered);

            status.textContent =
                `Menampilkan ${filtered.length} daerah.`;
        }

        searchInput.addEventListener("input", applyFilters);

        provinceSelect.addEventListener("change", () => {
            const provinceId = provinceSelect.value;

            const filteredRegions = provinceId
                ? allRegions.filter(region =>
                    String(region.province_id) === provinceId
                )
                : allRegions;

            fillRegionOptions(filteredRegions);
            regionSelect.value = "";

            applyFilters();
        });

        regionSelect.addEventListener("change", applyFilters);

        initializeRegions();
        return;
    }

    // =====================================================
    // HALAMAN KULINER POPULER
    // =====================================================

    if (page !== "culinary") return;

    const grid = document.getElementById("culinary-grid");
    const emptyState = document.getElementById("culinary-empty");
    const status = document.getElementById("culinary-status");
    const searchInput = document.getElementById("culinary-search");
    const regionSelect = document.getElementById("culinary-region");
    const provinceSelect = document.getElementById("culinary-province");

    const categoryButtons = [
        ...document.querySelectorAll(".category-tab[data-category]")
    ];

    // =====================================================
    // ELEMEN MODAL BOOKING
    // =====================================================

    const bookingBackdrop =
        document.getElementById("booking-modal-backdrop");

    const bookingCloseBtn =
        document.getElementById("booking-close-btn");

    const bookingCancelBtn =
        document.getElementById("booking-cancel-btn");

    const bookingForm =
        document.getElementById("booking-form");

    const bookingSubmitBtn =
        document.getElementById("booking-submit-btn");

    const bookingModalTitle =
        document.getElementById("booking-modal-title");

    const bookingUserName =
        document.getElementById("booking-user-name");

    const bookingPhone =
        document.getElementById("booking-phone");

    const bookingFoodName =
        document.getElementById("booking-food-name");

    const bookingProvinceField =
        document.getElementById("booking-province-field");

    const bookingDistrictField =
        document.getElementById("booking-district-field");

    const bookingChef =
        document.getElementById("booking-chef");

    const bookingLocationMode =
        document.getElementById("booking-location-mode");

    const bookingPackage =
        document.getElementById("booking-package");

    const bookingSchedulesContainer =
        document.getElementById("booking-schedules-container");

    const bookingNotes =
        document.getElementById("booking-notes");

    const bookingRegionLabel =
        document.getElementById("booking-region-label");

    const bookingModeLabel =
        document.getElementById("booking-mode-label");

    const bookingExtraLabel =
        document.getElementById("booking-extra-label");

    const bookingTotalLabel =
        document.getElementById("booking-total-label");

    const bookingFeedback =
        document.getElementById("booking-feedback");

    if (
        !grid ||
        !emptyState ||
        !status ||
        !searchInput ||
        !regionSelect ||
        !provinceSelect
    ) {
        console.error(
            "Elemen katalog kuliner tidak lengkap. Periksa kuliner.html."
        );
        return;
    }

    // =====================================================
    // STATE KATALOG
    // =====================================================

    const pageSize = 9;
    const params = new URLSearchParams(window.location.search);

    let foods = [];
    let regions = [];
    let provinces = [];

    let currentPage = 1;
    let activeCategory = "Semua";

    let selectedBookingFood = null;
    let selectedCookingClass = null;

    let cookingClasses = [];
    let lastCalculatedTotal = 0;

    let favoriteIds = new Set();
    let favoritesLoaded = false;
    let favoriteSessionVerified = false;

    // =====================================================
    // DATA LOKASI KULINER
    // =====================================================

    function getDistrict(food) {
        return food?.location?.district || "";
    }

    function getProvince(food) {
        return food?.location?.province || "";
    }

    function getLocation(food) {
        const district = getDistrict(food);
        const province = getProvince(food);

        if (district && province) {
            return `${district}, ${province}`;
        }

        return district || province || "Lokasi tidak tersedia";
    }

    function getCategory(food) {
        return JavaneseBitesApi.getDisplayCategory(food) || "Lainnya";
    }

    // =====================================================
    // GAMBAR KULINER
    // =====================================================

    const knownFoodImages = new Map([
        [
            "bakso malang",
            `${API_URL}/gambar%20makanan/jawa%20timur/bakso%20malang.jpg`
        ],
        [
            "gudeg",
            `${API_URL}/gambar%20makanan/jawa%20tengah/gudeg%20jogja.jpg`
        ],
        [
            "seblak",
            `${API_URL}/gambar%20makanan/jawa%20barat/seblak.jpg`
        ]
    ]);

    const fallbackImages = [
        "photo-1504674900247-0877df9cc836",
        "photo-1540189549336-e6e99c3679fe",
        "photo-1512621776951-a57141f2eefd",
        "photo-1547592180-85f173990554",
        "photo-1555939594-58d7cb561ad1",
        "photo-1512058564366-18510be2db19"
    ];

    function getFoodImage(food, index) {
        const foodName =
            String(food.name || "").toLocaleLowerCase("id");

        const knownImage = knownFoodImages.get(foodName);

        return (
            food.image_url ||
            knownImage ||
            `https://images.unsplash.com/${fallbackImages[index % fallbackImages.length]}?auto=format&fit=crop&w=800&q=85`
        );
    }

    // =====================================================
    // DATA KELAS MEMASAK
    // =====================================================

    function findCookingClassForFood(food) {
        return cookingClasses.find(item =>
            Number(item.id_kuliner) === Number(food.id)
        ) || null;
    }

    function populateBookingOptions(food) {
        if (!bookingChef || !bookingPackage) {
            return false;
        }

        selectedCookingClass = findCookingClassForFood(food);

        bookingChef.replaceChildren();
        bookingPackage.replaceChildren();

        if (!selectedCookingClass) {
            const chefOption = document.createElement("option");
            chefOption.value = "";
            chefOption.textContent = "Chef belum tersedia";

            const packageOption = document.createElement("option");
            packageOption.value = "";
            packageOption.textContent = "Paket belum tersedia";

            bookingChef.appendChild(chefOption);
            bookingPackage.appendChild(packageOption);

            return false;
        }

        const chefOption = document.createElement("option");

        chefOption.value = selectedCookingClass.chef_id;
        chefOption.textContent =
            selectedCookingClass.chef_name || "Chef";

        bookingChef.appendChild(chefOption);

        const placeholder = document.createElement("option");
        placeholder.value = "";
        placeholder.textContent = "Pilih paket pertemuan";
        placeholder.selected = true;

        bookingPackage.appendChild(placeholder);

        const packageOption = document.createElement("option");

        packageOption.value =
            selectedCookingClass.class_package_id;

        packageOption.dataset.meetings =
            selectedCookingClass.meeting_count;

        packageOption.dataset.priceAtChef =
            selectedCookingClass.price_at_chef ??
            selectedCookingClass.price ??
            0;

        packageOption.dataset.priceHomeService =
            selectedCookingClass.price_home_service ??
            selectedCookingClass.price ??
            0;

        packageOption.textContent =
            `${selectedCookingClass.meeting_count} Pertemuan`;

        bookingPackage.appendChild(packageOption);

        if (bookingRegionLabel) {
            bookingRegionLabel.textContent = getLocation(food);
        }

        return true;
    }

    // =====================================================
    // MODAL BOOKING
    // =====================================================

    function showBookingFeedback(message) {
        if (!bookingFeedback) return;

        bookingFeedback.hidden = false;
        bookingFeedback.innerHTML = message;
    }

    function clearBookingFeedback() {
        if (!bookingFeedback) return;

        bookingFeedback.hidden = true;
        bookingFeedback.replaceChildren();
    }

    function renderBookingSchedules() {
        if (!bookingSchedulesContainer || !bookingPackage) {
            return;
        }

        bookingSchedulesContainer.replaceChildren();

        const packageOption =
            bookingPackage.options[bookingPackage.selectedIndex];

        const meetingCount = Number(
            packageOption?.dataset?.meetings || 0
        );

        if (!meetingCount) {
            bookingSchedulesContainer.textContent =
                "Pilih paket pertemuan terlebih dahulu.";

            return;
        }

        const minimumDateTime = getLocalDateTimeMinimum();

        for (let i = 1; i <= meetingCount; i++) {
            const wrapper = document.createElement("div");
            wrapper.className = "booking-schedule-item";

            const label = document.createElement("label");
            label.textContent = `Jadwal Pertemuan ${i}`;

            const input = document.createElement("input");

            input.type = "datetime-local";
            input.className = "booking-meeting-date";
            input.required = true;
            input.min = minimumDateTime;
            input.dataset.meetingNumber = String(i);

            label.appendChild(input);
            wrapper.appendChild(label);

            bookingSchedulesContainer.appendChild(wrapper);
        }
    }

    function updateBookingSummary() {
        if (
            !bookingPackage ||
            !bookingLocationMode ||
            !bookingTotalLabel
        ) {
            return;
        }

        const packageOption =
            bookingPackage.options[bookingPackage.selectedIndex];

        const modeOption =
            bookingLocationMode.options[
                bookingLocationMode.selectedIndex
            ];

        const priceAtChef = Number(
            packageOption?.dataset?.priceAtChef || 0
        );

        const priceHomeService = Number(
            packageOption?.dataset?.priceHomeService || 0
        );

        const isHomeService =
            modeOption?.value === "chef_to_user";

        const totalPrice = isHomeService
            ? priceHomeService
            : priceAtChef;

        const extraTotal = Math.max(
            priceHomeService - priceAtChef,
            0
        );

        lastCalculatedTotal = totalPrice;

        if (bookingModeLabel) {
            bookingModeLabel.textContent = isHomeService
                ? "Chef ke Rumah User"
                : "User ke Rumah Chef";
        }

        if (bookingExtraLabel) {
            bookingExtraLabel.textContent =
                formatRupiah(isHomeService ? extraTotal : 0);
        }

        bookingTotalLabel.textContent =
            formatRupiah(totalPrice);

        if (bookingNotes) {
            bookingNotes.required = isHomeService;

            bookingNotes.placeholder = isHomeService
                ? "Masukkan alamat lengkap rumah untuk lokasi kelas."
                : "Catatan tambahan (opsional).";
        }
    }

    function setFieldValue(element, value) {
        if (!element) return;

        if ("value" in element) {
            element.value = value || "";
        } else {
            element.textContent = value || "";
        }
    }

    function openBookingModal(food) {
        if (!bookingBackdrop || !bookingForm) {
            alert("Modal booking tidak ditemukan. Periksa kuliner.html.");
            return;
        }

        selectedBookingFood = food;

        clearBookingFeedback();

        if (bookingModalTitle) {
            bookingModalTitle.textContent =
                `Booking Kelas Memasak ${food.name}`;
        }

        setFieldValue(bookingFoodName, food.name);
        setFieldValue(bookingProvinceField, getProvince(food));
        setFieldValue(bookingDistrictField, getDistrict(food));

        if (!populateBookingOptions(food)) {
            showBookingFeedback(
                "<strong>Kelas memasak untuk kuliner ini belum tersedia.</strong>"
            );
            return;
        }

        if (bookingPackage) {
            bookingPackage.value = "";
        }

        if (bookingNotes) {
            bookingNotes.value = "";
            bookingNotes.required = false;
        }

        if (bookingLocationMode) {
            bookingLocationMode.value = "user_to_chef";
        }

        renderBookingSchedules();
        updateBookingSummary();

        bookingBackdrop.hidden = false;
    }

    function closeBookingModal() {
        if (!bookingBackdrop) return;

        bookingBackdrop.hidden = true;
    }

    // =====================================================
    // MIDTRANS
    // =====================================================

    function openSnapPopup(snapToken, bookingInfo) {
        if (
            typeof window.snap === "undefined" ||
            typeof window.snap.pay !== "function"
        ) {
            throw new Error(
                "Skrip Midtrans Snap belum termuat. Periksa data-client-key di kuliner.html."
            );
        }

        window.snap.pay(snapToken, {
            onSuccess(result) {
                showBookingFeedback(
                    `<strong>Transaksi berhasil dikirim.</strong><br>` +
                    `Order ID: <strong>${escapeHTML(result.order_id || bookingInfo.orderId || "-")}</strong><br>` +
                    `Kuliner: <strong>${escapeHTML(bookingInfo.food_name)}</strong><br>` +
                    `Total: <strong>${formatRupiah(bookingInfo.gross_amount)}</strong><br>` +
                    `<small>Silakan periksa status pembayaran pada riwayat booking.</small>`
                );
            },

            onPending(result) {
                showBookingFeedback(
                    `<strong>Pembayaran menunggu diselesaikan.</strong><br>` +
                    `Order ID: <strong>${escapeHTML(result.order_id || bookingInfo.orderId || "-")}</strong><br>` +
                    "Selesaikan instruksi pembayaran pada metode yang dipilih."
                );
            },

            onError(result) {
                console.error("Midtrans Snap onError:", result);

                showBookingFeedback(
                    "<strong>Pembayaran mengalami kendala.</strong><br>" +
                    "Periksa status pembayaran sebelum mencoba kembali."
                );
            },

            onClose() {
                showBookingFeedback(
                    "<strong>Popup pembayaran ditutup.</strong><br>" +
                    "Periksa status pembayaran sebelum mencoba membayar kembali."
                );
            }
        });
    }

    // =====================================================
    // EVENT MODAL BOOKING
    // =====================================================

    if (bookingPackage) {
        bookingPackage.addEventListener("change", () => {
            renderBookingSchedules();
            updateBookingSummary();
        });
    }

    if (bookingLocationMode) {
        bookingLocationMode.addEventListener(
            "change",
            updateBookingSummary
        );
    }

    if (bookingCloseBtn) {
        bookingCloseBtn.addEventListener(
            "click",
            closeBookingModal
        );
    }

    if (bookingCancelBtn) {
        bookingCancelBtn.addEventListener(
            "click",
            closeBookingModal
        );
    }

    if (bookingBackdrop) {
        bookingBackdrop.addEventListener("click", event => {
            if (event.target === bookingBackdrop) {
                closeBookingModal();
            }
        });
    }

    document.addEventListener("keydown", event => {
        if (
            event.key === "Escape" &&
            bookingBackdrop &&
            !bookingBackdrop.hidden
        ) {
            closeBookingModal();
        }
    });

   
    // =====================================================
    // PROSES BOOKING DAN PEMBAYARAN
    // =====================================================

    if (bookingForm) {
        bookingForm.addEventListener("submit", async event => {
            event.preventDefault();

            // 1. Periksa data kelas
            if (!selectedBookingFood || !selectedCookingClass) {
                showBookingFeedback(
                    "<strong>Data kelas memasak belum tersedia.</strong>"
                );
                return;
            }

            if (!bookingForm.reportValidity()) {
                return;
            }

            if (
                !bookingPackage ||
                !bookingLocationMode ||
                !bookingSchedulesContainer
            ) {
                showBookingFeedback(
                    "<strong>Elemen formulir booking tidak lengkap.</strong>"
                );
                return;
            }

            updateBookingSummary();

            // 2. Periksa paket
            const packageOption =
                bookingPackage.options[
                    bookingPackage.selectedIndex
                ];

            if (!packageOption || !packageOption.value) {
                showBookingFeedback(
                    "<strong>Pilih paket pertemuan terlebih dahulu.</strong>"
                );
                return;
            }

            const meetingCount = Number(
                packageOption.dataset.meetings || 0
            );

            if (meetingCount < 1) {
                showBookingFeedback(
                    "<strong>Jumlah pertemuan paket tidak valid.</strong>"
                );
                return;
            }

            // 3. Periksa lokasi kelas
            const isHomeService =
                bookingLocationMode.value === "chef_to_user";

            if (
                isHomeService &&
                (!bookingNotes || !bookingNotes.value.trim())
            ) {
                showBookingFeedback(
                    "<strong>Alamat rumah wajib diisi untuk layanan chef ke rumah.</strong>"
                );

                bookingNotes?.focus();
                return;
            }

            // 4. Periksa nomor telepon
            const participantPhone =
                bookingPhone?.value.trim() || "";

            if (!participantPhone) {
                showBookingFeedback(
                    "<strong>Nomor WhatsApp / HP wajib diisi.</strong>"
                );

                bookingPhone?.focus();
                return;
            }

            if (!/^[0-9+\-\s]{9,20}$/.test(participantPhone)) {
                showBookingFeedback(
                    "<strong>Format nomor WhatsApp / HP tidak valid.</strong>"
                );

                bookingPhone?.focus();
                return;
            }

            // 5. Ambil seluruh jadwal pertemuan
            const meetingInputs = [
                ...bookingSchedulesContainer.querySelectorAll(
                    ".booking-meeting-date"
                )
            ];

            if (meetingInputs.length !== meetingCount) {
                showBookingFeedback(
                    "<strong>Jumlah jadwal tidak sesuai dengan paket.</strong>"
                );
                return;
            }

            const schedules = meetingInputs.map((input, index) => ({
                meeting_number: index + 1,
                starts_at: input.value
                    ? input.value.replace("T", " ") + ":00"
                    : ""
            }));

            if (schedules.some(item => !item.starts_at)) {
                showBookingFeedback(
                    "<strong>Lengkapi tanggal dan jam seluruh pertemuan.</strong>"
                );
                return;
            }

            // 6. Pastikan jadwal tidak sama
            const uniqueSchedules = new Set(
                schedules.map(item => item.starts_at)
            );

            if (uniqueSchedules.size !== schedules.length) {
                showBookingFeedback(
                    "<strong>Jadwal setiap pertemuan harus berbeda.</strong>"
                );
                return;
            }

            // 7. Pastikan jadwal tidak berada di masa lalu
            const minimumDateTime = getLocalDateTimeMinimum();

            const invalidSchedule = meetingInputs.some(input =>
                input.value < minimumDateTime
            );

            if (invalidSchedule) {
                showBookingFeedback(
                    "<strong>Jadwal tidak boleh berada di waktu yang sudah lewat.</strong>"
                );
                return;
            }

            // 8. Siapkan data untuk backend
            const payload = {
                class_package_id: Number(
                    selectedCookingClass.class_package_id
                ),

                chef_id: Number(
                    selectedCookingClass.chef_id
                ),

                phone: participantPhone,

                location_type: isHomeService
                    ? "HOME_SERVICE"
                    : "AT_CHEF",

                user_address: isHomeService
                    ? bookingNotes.value.trim()
                    : null,

                schedules: schedules.map(item => ({
                    starts_at: item.starts_at
                }))
            };

            // 9. Nonaktifkan tombol selama proses
            if (bookingSubmitBtn) {
                bookingSubmitBtn.disabled = true;
                bookingSubmitBtn.textContent =
                    "Memproses booking...";
            }

            try {
                // =========================================
                // LANGKAH 1: MEMBUAT PENDAFTARAN KELAS
                // =========================================

                const enrollmentResult =
                    await JavaneseBitesApi.request(
                        `${API_URL}/api/class-enrollments`,
                        {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify(payload)
                        }
                    );

                if (!enrollmentResult.success) {
                    throw new Error(
                        enrollmentResult.message ||
                        "Pendaftaran kelas gagal dibuat."
                    );
                }

                const paymentId =
                    enrollmentResult.data?.payment_id;

                if (!paymentId) {
                    throw new Error(
                        "ID pembayaran tidak ditemukan."
                    );
                }

                // =========================================
                // LANGKAH 2: MEMINTA SNAP TOKEN
                // =========================================

                if (bookingSubmitBtn) {
                    bookingSubmitBtn.textContent =
                        "Menyiapkan pembayaran...";
                }

                const paymentResult =
                    await JavaneseBitesApi.request(
                        `${API_URL}/api/class-payments/${paymentId}/snap`,
                        {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json"
                            }
                        }
                    );

                if (!paymentResult.success) {
                    throw new Error(
                        paymentResult.message ||
                        "Gagal menyiapkan pembayaran."
                    );
                }

                const snapToken =
                    paymentResult.data?.snap_token;

                const orderId =
                    paymentResult.data?.order_id || "";

                if (!snapToken) {
                    throw new Error(
                        "Token pembayaran Midtrans tidak ditemukan."
                    );
                }

                // =========================================
                // LANGKAH 3: MEMBUKA MIDTRANS SNAP
                // =========================================

                openSnapPopup(snapToken, {
                    food_name: selectedBookingFood.name,
                    gross_amount: enrollmentResult.data?.amount ??
                        lastCalculatedTotal,
                    orderId: orderId
                });

            } catch (error) {
                console.error(
                    "Proses booking dan pembayaran gagal:",
                    error
                );

                showBookingFeedback(
                    `<strong>Booking atau pembayaran gagal:</strong> ` +
                    escapeHTML(
                        error.message || "Terjadi kesalahan."
                    )
                );

            } finally {
                if (bookingSubmitBtn) {
                    bookingSubmitBtn.disabled = false;
                    bookingSubmitBtn.textContent =
                        "Konfirmasi & Bayar";
                }
            }
        });
    }

    // =====================================================
    // STATUS LOGIN
    // =====================================================

    function isUserLoggedIn() {
        if (favoriteSessionVerified) {
            return true;
        }

        if (
            typeof JavaneseBitesApi !== "undefined" &&
            typeof JavaneseBitesApi.getAuthSession === "function"
        ) {
            try {
                const session = JavaneseBitesApi.getAuthSession();

                if (session && (session.token || session.user)) {
                    return true;
                }
            } catch (error) {
                console.warn("Tidak dapat membaca sesi login:", error);
            }
        }

        const rawAuth =
            sessionStorage.getItem("javanese-bites-auth") ||
            localStorage.getItem("javanese-bites-auth");

        if (!rawAuth) return false;

        try {
            const parsed = JSON.parse(rawAuth);
            return Boolean(parsed && (parsed.token || parsed.user));
        } catch {
            return false;
        }
    }

    function showLoginMessage(container) {
        if (!container) return;

        container.replaceChildren();

        const message = document.createElement("span");
        message.textContent = "Anda harus login terlebih dahulu.";

        const loginLink = document.createElement("a");
        loginLink.href = "login.html";
        loginLink.textContent = " Login sekarang";

        container.append(message, loginLink);
        container.hidden = false;
    }

    // =====================================================
    // FAVORIT DATABASE MYSQL
    // =====================================================

    async function loadFavoriteIds() {
        favoriteIds.clear();
        favoritesLoaded = false;
        favoriteSessionVerified = false;

        try {
            // Coba endpoint favorit menggunakan session Laravel.
            // Jika belum login, kegagalan di sini tidak menghentikan katalog.

            const response =
                await JavaneseBitesApi.getFavorits();

            if (!Array.isArray(response.data)) {
                throw new Error(
                    "Format data favorit tidak sesuai."
                );
            }

            favoriteIds = new Set(
                response.data
                    .map(item =>
                        item.id_kuliner ??
                        item.kuliner?.id_kuliner
                    )
                    .filter(id => id !== undefined && id !== null)
                    .map(String)
            );

            favoritesLoaded = true;
            favoriteSessionVerified = true;

        } catch (error) {
            favoriteIds.clear();
            favoritesLoaded = false;
            favoriteSessionVerified = false;

            console.warn(
                "Data favorit belum dapat dimuat. Katalog tetap dilanjutkan:",
                error
            );
        }
    }

    // =====================================================
    // FILTER PROVINSI DAN DAERAH
    // =====================================================

    function fillProvinceOptions() {
        provinceSelect.replaceChildren();

        const defaultOption = document.createElement("option");
        defaultOption.value = "";
        defaultOption.textContent = "Semua provinsi";

        provinceSelect.appendChild(defaultOption);

        provinces.forEach(province => {
            const option = document.createElement("option");

            option.value = province.id;
            option.textContent = province.name;

            provinceSelect.appendChild(option);
        });
    }

    function fillRegionOptions() {
        const selectedProvince = provinceSelect.value;

        const availableRegions = selectedProvince
            ? regions.filter(region =>
                String(region.province_id) === selectedProvince
            )
            : regions;

        regionSelect.replaceChildren();

        const defaultOption = document.createElement("option");
        defaultOption.value = "";
        defaultOption.textContent = "Semua daerah";

        regionSelect.appendChild(defaultOption);

        availableRegions.forEach(region => {
            const option = document.createElement("option");

            option.value = region.id;
            option.textContent = region.name;

            regionSelect.appendChild(option);
        });
    }

    function getRegionId(food) {
        const district =
            getDistrict(food).toLocaleLowerCase("id");

        const province =
            getProvince(food).toLocaleLowerCase("id");

        const matchedRegion = regions.find(region => {
            const regionName =
                String(region.name || "").toLocaleLowerCase("id");

            const provinceName =
                String(region.province || "").toLocaleLowerCase("id");

            return (
                regionName === district &&
                (!province || provinceName === province)
            );
        }) || regions.find(region =>
            String(region.name || "")
                .toLocaleLowerCase("id") === district
        );

        return matchedRegion
            ? String(matchedRegion.id)
            : "";
    }

    // =====================================================
    // FILTER KULINER
    // =====================================================

    function matchesFilters(food) {
        const keyword =
            searchInput.value.toLocaleLowerCase("id").trim();

        const selectedProvince = provinceSelect.value;
        const selectedRegion = regionSelect.value;

        const categoryMatches =
            activeCategory === "Semua" ||
            getCategory(food).toLocaleLowerCase("id") ===
            activeCategory.toLocaleLowerCase("id");

        const searchableText = [
            food.name,
            food.description,
            getDistrict(food),
            getProvince(food),
            getCategory(food)
        ]
            .join(" ")
            .toLocaleLowerCase("id");

        const searchMatches =
            !keyword || searchableText.includes(keyword);

        const regionId = getRegionId(food);

        const regionMatches =
            !selectedRegion || regionId === selectedRegion;

        const selectedProvinceName = provinces.find(item =>
            String(item.id) === selectedProvince
        )?.name?.toLocaleLowerCase("id") || "";

        const province =
            getProvince(food).toLocaleLowerCase("id");

        const provinceMatches =
            !selectedProvince ||
            province === selectedProvinceName;

        return (
            categoryMatches &&
            searchMatches &&
            regionMatches &&
            provinceMatches
        );
    }

    // =====================================================
    // MEMBUAT KARTU KULINER
    // =====================================================

    function createCard(food, index) {
        const card = document.createElement("article");

        card.className = "food-card culinary-card";
        card.dataset.id = food.id;

        // Gambar.

        const imageWrapper = document.createElement("div");
        imageWrapper.className = "food-image";

        const image = document.createElement("img");

        image.src = getFoodImage(food, index);
        image.alt = food.name || "Kuliner Jawa";
        image.loading = "lazy";

        image.onerror = () => {
            image.onerror = null;

            image.src =
                `https://images.unsplash.com/${fallbackImages[index % fallbackImages.length]}?auto=format&fit=crop&w=800&q=85`;
        };

        // Kategori.

        const category = document.createElement("span");

        category.className = "food-label";
        category.textContent = getCategory(food);

        // Tombol favorit.

        const isLiked =
            favoriteIds.has(String(food.id));

        const likeBtn = document.createElement("button");

        likeBtn.type = "button";
        likeBtn.className =
            `like-btn ${isLiked ? "active" : ""}`;

        likeBtn.setAttribute(
            "aria-label",
            isLiked
                ? "Hapus dari favorit"
                : "Tambahkan ke favorit"
        );

        likeBtn.dataset.id = food.id;
        likeBtn.textContent = "❤️";

        imageWrapper.append(image, category, likeBtn);

        // Detail kuliner.

        const details = document.createElement("div");
        details.className = "food-details";

        const meta = document.createElement("div");

        meta.className = "food-meta";
        meta.textContent = `📍 ${getLocation(food)}`;

        const cookingClass =
            findCookingClassForFood(food);

        const chefMeta = document.createElement("p");

        chefMeta.className = "chef-availability-meta";

        chefMeta.textContent = cookingClass
            ? `${cookingClass.title || "Kelas memasak"} bersama ${cookingClass.chef_name || "Chef"}`
            : "Kelas memasak belum tersedia";

        const title = document.createElement("h3");

        title.textContent = food.name || "Kuliner Jawa";

        const description = document.createElement("p");

        description.className = "history-copy";

        description.textContent =
            food.description ||
            "Deskripsi kuliner ini belum tersedia.";

        // Tombol tindakan.

        const actions = document.createElement("div");
        actions.className = "card-actions";

        const link = document.createElement("a");

        link.className = "recipe-link";
        link.href =
            `cerita.html?hidangan=${encodeURIComponent(food.id)}`;

        link.textContent = "Baca selengkapnya →";

        const bookingBtn = document.createElement("button");

        bookingBtn.type = "button";
        bookingBtn.className =
            "recipe-link booking-action-btn";

        bookingBtn.dataset.id = food.id;
        bookingBtn.textContent = "Booking";
        bookingBtn.disabled = !cookingClass;

        const statusMsg = document.createElement("p");

        statusMsg.className = "booking-status-msg";
        statusMsg.hidden = true;

        bookingBtn.addEventListener("click", () => {
            if (!cookingClass) return;

            if (!isUserLoggedIn()) {
                showLoginMessage(statusMsg);
                return;
            }

            statusMsg.hidden = true;
            openBookingModal(food);
        });

        actions.append(link, bookingBtn, statusMsg);

        details.append(
            meta,
            title,
            chefMeta,
            description,
            actions
        );

        card.append(imageWrapper, details);

        return card;
    }

    // =====================================================
    // EVENT FAVORIT
    // =====================================================

    document.addEventListener("click", async event => {
        const likeBtn = event.target.closest(".like-btn");

        if (!likeBtn) return;

        event.preventDefault();

        if (likeBtn.disabled) return;

        if (!isUserLoggedIn()) {
            alert(
                "Silakan login terlebih dahulu untuk menggunakan fitur favorit."
            );

            window.location.href = "login.html";
            return;
        }

        if (!favoritesLoaded) {
            alert(
                "Data favorit belum dapat dimuat. Silakan muat ulang halaman."
            );
            return;
        }

        const foodId = String(likeBtn.dataset.id);
        const isCurrentlyLiked = favoriteIds.has(foodId);

        likeBtn.disabled = true;

        try {
            if (isCurrentlyLiked) {
                await JavaneseBitesApi.removeFavorit(foodId);
                favoriteIds.delete(foodId);
            } else {
                await JavaneseBitesApi.addFavorit(foodId);
                favoriteIds.add(foodId);
            }

            likeBtn.classList.toggle(
                "active",
                !isCurrentlyLiked
            );

            likeBtn.setAttribute(
                "aria-label",
                isCurrentlyLiked
                    ? "Tambahkan ke favorit"
                    : "Hapus dari favorit"
            );

        } catch (error) {
            console.error(
                "Gagal memperbarui favorit:",
                error
            );

            alert(
                error.message ||
                "Favorit gagal diperbarui."
            );

        } finally {
            likeBtn.disabled = false;
        }
    });

    // =====================================================
    // PAGINATION
    // =====================================================

    function renderPagination(totalPages) {
        let pagination =
            document.getElementById("culinary-pagination");

        if (!pagination) {
            pagination = document.createElement("div");

            pagination.id = "culinary-pagination";
            pagination.className = "culinary-pagination";

            grid.insertAdjacentElement(
                "afterend",
                pagination
            );
        }

        pagination.replaceChildren();
        pagination.hidden = totalPages <= 1;

        if (totalPages <= 1) return;

        const previous = document.createElement("button");

        previous.type = "button";
        previous.className = "page-button";
        previous.textContent = "← Sebelumnya";
        previous.disabled = currentPage <= 1;

        previous.addEventListener("click", () => {
            currentPage--;

            renderFoods();

            grid.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        });

        const pageLabel = document.createElement("span");

        pageLabel.className = "page-status";

        pageLabel.textContent =
            `Halaman ${currentPage} dari ${totalPages}`;

        const next = document.createElement("button");

        next.type = "button";
        next.className = "page-button";
        next.textContent = "Selanjutnya →";
        next.disabled = currentPage >= totalPages;

        next.addEventListener("click", () => {
            currentPage++;

            renderFoods();

            grid.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        });

        pagination.append(
            previous,
            pageLabel,
            next
        );
    }

    // =====================================================
    // RENDER KATALOG KULINER
    // =====================================================

    function renderFoods() {
        const filteredFoods =
            foods.filter(matchesFilters);

        const totalPages =
            Math.ceil(filteredFoods.length / pageSize);

        currentPage = Math.min(
            currentPage,
            Math.max(totalPages, 1)
        );

        const start =
            (currentPage - 1) * pageSize;

        const visibleFoods =
            filteredFoods.slice(start, start + pageSize);

        grid.replaceChildren(
            ...visibleFoods.map((food, index) =>
                createCard(food, start + index)
            )
        );

        emptyState.hidden =
            filteredFoods.length > 0;

        emptyState.style.display =
            filteredFoods.length ? "none" : "block";

        emptyState.textContent = foods.length
            ? "Kuliner tidak ditemukan. Coba ubah kata kunci atau filter."
            : "Belum ada data kuliner yang tersedia.";

        status.textContent =
            `Menampilkan ${filteredFoods.length} dari ${foods.length} kuliner.`;

        renderPagination(totalPages);
    }

    // =====================================================
    // MENGAMBIL SELURUH DATA KULINER
    // =====================================================

    async function loadAllFoods() {
        const firstPage =
            await JavaneseBitesApi.getKuliners({
                per_page: 50
            });

        const lastPage = Number(
            firstPage.meta?.last_page || 1
        );

        const remainingPages = await Promise.all(
            Array.from(
                {
                    length: Math.max(lastPage - 1, 0)
                },
                (_, index) =>
                    JavaneseBitesApi.getKuliners({
                        per_page: 50,
                        page: index + 2
                    })
            )
        );

        return [firstPage, ...remainingPages].flatMap(
            pageItem => pageItem.data || []
        );
    }

    // =====================================================
    // EVENT FILTER KATEGORI
    // =====================================================

    categoryButtons.forEach(button => {
        button.addEventListener("click", () => {
            activeCategory =
                button.dataset.category || "Semua";

            currentPage = 1;

            categoryButtons.forEach(item => {
                const active = item === button;

                item.classList.toggle("active", active);

                item.setAttribute(
                    "aria-pressed",
                    String(active)
                );
            });

            renderFoods();
        });
    });

    searchInput.addEventListener("input", () => {
        currentPage = 1;
        renderFoods();
    });

    provinceSelect.addEventListener("change", () => {
        fillRegionOptions();

        regionSelect.value = "";
        currentPage = 1;

        renderFoods();
    });

    regionSelect.addEventListener("change", () => {
        currentPage = 1;
        renderFoods();
    });

    // =====================================================
    // INISIALISASI KATALOG DAN KELAS MEMASAK
    // =====================================================

    async function initializeCatalog() {
        try {
            status.textContent =
                "Memuat kuliner dari database...";

            // Ambil data katalog dan wilayah.

            const [
                foodData,
                regionResult,
                provinceResult
            ] = await Promise.all([
                loadAllFoods(),
                JavaneseBitesApi.getRegions(),
                JavaneseBitesApi.getProvinces()
            ]);

            foods = foodData;
            regions = regionResult.data || [];
            provinces = provinceResult.data || [];

            // Ambil data kelas memasak secara terpisah.
            // Jika gagal, katalog kuliner tetap ditampilkan.

            try {
                const classResult =
                    await JavaneseBitesApi.request(
                        `${API_URL}/api/cooking-classes`
                    );

                cookingClasses =
                    classResult.data || [];

                console.log(
                    "Data kelas memasak berhasil dimuat:",
                    cookingClasses
                );

            } catch (classError) {
                console.error(
                    "Gagal memuat data kelas memasak:",
                    classError
                );

                cookingClasses = [];
            }

            // Favorit tidak boleh menggagalkan katalog.

            await loadFavoriteIds();

            fillProvinceOptions();
            fillRegionOptions();

            const query = params.get("q");

            if (query) {
                searchInput.value = query;
            }

            renderFoods();

            status.textContent =
                `Berhasil memuat ${foods.length} kuliner.`;

        } catch (error) {
            console.error(
                "Gagal memuat katalog kuliner:",
                error
            );

            status.textContent =
                "Gagal menghubungkan ke database. Pastikan server berjalan.";

            grid.replaceChildren();

            emptyState.hidden = false;
            emptyState.style.display = "block";

            emptyState.textContent =
                "Data kuliner belum dapat dimuat. Periksa koneksi server.";
        }
    }

    initializeCatalog();

})();
