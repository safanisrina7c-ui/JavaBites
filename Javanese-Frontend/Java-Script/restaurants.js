(() => {
    "use strict";

    // =========================================
    // ELEMEN HTML
    // =========================================

    const provinceFilter = document.querySelector("#province-filter");
    const provinceHint = document.querySelector("#province-hint");

    const searchInput = document.querySelector("#place-search");
    const typeFilter = document.querySelector("#place-type");
    const placeGrid = document.querySelector("#place-grid");

    const mapNotice = document.querySelector("#map-notice");
    const mapElement = document.querySelector("#restaurant-map");

    const originInput = document.querySelector("#origin-address");
    const locationButton = document.querySelector("#find-nearby");
    const locationStatus = document.querySelector("#location-status");

    const nearbyLinks = document.querySelector("#nearby-links");
    const nearbyRestaurants = document.querySelector("#nearby-restaurants");
    const nearbyUmkm = document.querySelector("#nearby-umkm");


    // =========================================
    // DATA PROVINSI
    // =========================================

    const provinces = {
        "1": {
            name: "Jawa Timur",
            center: [-7.8, 112.0],
            zoom: 8
        },

        "2": {
            name: "Jawa Tengah",
            center: [-7.3, 110.1],
            zoom: 8
        },

        "3": {
            name: "Jawa Barat",
            center: [-6.9, 107.6],
            zoom: 8
        }
    };


    // =========================================
    // STATE
    // =========================================

    let allPlaces = [];
    let selectedProvince = "";
    let userOrigin = "";

    let map = null;
    let markerLayer = null;

    let isLoading = false;


    // =========================================
    // FUNGSI BANTUAN
    // =========================================

    function escapeHTML(value) {
        return String(value ?? "").replace(/[&<>"']/g, (character) => {
            const entities = {
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;"
            };

            return entities[character];
        });
    }


    function normalizeResponse(response) {
        if (Array.isArray(response)) {
            return response;
        }

        if (Array.isArray(response?.data)) {
            return response.data;
        }

        if (Array.isArray(response?.data?.data)) {
            return response.data.data;
        }

        return [];
    }


    function getPlaceName(place) {
        return place.nama_restoran
            || place.nama_umkm
            || place.name
            || place.nama
            || "Tempat Kuliner";
    }


    function getPlaceAddress(place) {
        return place.alamat
            || place.address
            || place.alamat_lengkap
            || "Alamat belum tersedia";
    }


    function getPlaceRegion(place) {
        return place.region
            || place.nama_daerah
            || place.nama_kota
            || "Daerah belum tersedia";
    }


    function getPlaceProvinceId(place) {
        return String(
            place.province_id
            ?? place.id_provinsi
            ?? ""
        );
    }


    function getCoordinates(place) {
        const latitude = Number(place.latitude);
        const longitude = Number(place.longitude);

        if (
            !Number.isFinite(latitude)
            || !Number.isFinite(longitude)
            || latitude === 0
            || longitude === 0
        ) {
            return null;
        }

        if (
            latitude < -90
            || latitude > 90
            || longitude < -180
            || longitude > 180
        ) {
            return null;
        }

        return [latitude, longitude];
    }


    function getDestination(place) {
        const coordinates = getCoordinates(place);

        if (coordinates) {
            return `${coordinates[0]},${coordinates[1]}`;
        }

        return getPlaceAddress(place);
    }


    function getDirectionsURL(place) {
        const destination = getDestination(place);

        const params = new URLSearchParams({
            api: "1",
            destination: destination,
            travelmode: "driving"
        });

        if (userOrigin) {
            params.set("origin", userOrigin);
        }

        return `https://www.google.com/maps/dir/?${params.toString()}`;
    }


    function getPlaceType(place) {
        return place.type === "umkm" ? "umkm" : "restoran";
    }


    function setMapNotice(message) {
        if (mapNotice) {
            mapNotice.textContent = message;
        }
    }


    // =========================================
    // INISIALISASI PETA
    // =========================================

    function initializeMap() {
        if (!mapElement) {
            return;
        }

        if (typeof L === "undefined") {
            setMapNotice(
                "Peta tidak dapat dimuat. Periksa koneksi internet."
            );
            return;
        }

        map = L.map("restaurant-map", {
            scrollWheelZoom: true
        }).setView([-7.5, 110], 7);

        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            maxZoom: 19
        }).addTo(map);

        markerLayer = L.layerGroup().addTo(map);

        setMapNotice(
            "Pilih provinsi untuk melihat persebaran restoran dan UMKM."
        );

        setTimeout(() => {
            map.invalidateSize();
        }, 200);
    }


    // =========================================
    // MENGAMBIL DATA API
    // =========================================

    async function loadPlaces() {
        if (isLoading) {
            return;
        }

        isLoading = true;

        if (placeGrid) {
            placeGrid.innerHTML = `
                <div class="place-loading">
                    Memuat data restoran dan UMKM...
                </div>
            `;
        }

        try {
            if (
                typeof JavaneseBitesApi === "undefined"
                || typeof JavaneseBitesApi.getRestorans !== "function"
                || typeof JavaneseBitesApi.getUmkms !== "function"
            ) {
                throw new Error("Fungsi API restoran dan UMKM tidak ditemukan.");
            }

            const [restaurantResponse, umkmResponse] = await Promise.all([
                JavaneseBitesApi.getRestorans(),
                JavaneseBitesApi.getUmkms()
            ]);

            const restaurants = normalizeResponse(restaurantResponse);
            const umkms = normalizeResponse(umkmResponse);

            const restaurantPlaces = restaurants.map((place) => ({
                ...place,
                type: "restoran"
            }));

            const umkmPlaces = umkms.map((place) => ({
                ...place,
                type: "umkm"
            }));

            allPlaces = [
                ...restaurantPlaces,
                ...umkmPlaces
            ];

            renderPlaces();

        } catch (error) {
            console.error("Gagal mengambil data restoran dan UMKM:", error);

            if (placeGrid) {
                placeGrid.innerHTML = `
                    <div class="place-empty-state">
                        <span>⚠️</span>
                        <h3>Data Tidak Berhasil Dimuat</h3>
                        <p>
                            Periksa koneksi backend Laravel dan coba muat ulang halaman.
                        </p>
                    </div>
                `;
            }

            setMapNotice("Data tempat kuliner gagal dimuat.");

        } finally {
            isLoading = false;
        }
    }


    // =========================================
    // FILTER DATA
    // =========================================

    function getFilteredPlaces() {
        if (!selectedProvince) {
            return [];
        }

        const keyword = (searchInput?.value || "")
            .trim()
            .toLowerCase();

        const selectedType = typeFilter?.value || "all";

        return allPlaces.filter((place) => {
            const provinceMatch =
                getPlaceProvinceId(place) === selectedProvince;

            const typeMatch =
                selectedType === "all"
                || getPlaceType(place) === selectedType;

            const searchableText = [
                getPlaceName(place),
                getPlaceAddress(place),
                getPlaceRegion(place),
                place.province,
                place.nama_provinsi
            ].join(" ").toLowerCase();

            const searchMatch =
                !keyword || searchableText.includes(keyword);

            return provinceMatch && typeMatch && searchMatch;
        });
    }


    // =========================================
    // MENAMPILKAN KARTU (DENGAN RATING GOOGLE MAPS)
    // =========================================

    function renderPlaces() {
        if (!placeGrid) {
            return;
        }

        if (!selectedProvince) {
            placeGrid.innerHTML = `
                <div class="place-empty-state">
                    <span>📍</span>
                    <h3>Pilih Provinsi Terlebih Dahulu</h3>
                    <p>
                        Silakan pilih provinsi untuk melihat restoran dan UMKM.
                    </p>
                </div>
            `;

            return;
        }

        const places = getFilteredPlaces();

        if (provinceHint) {
            provinceHint.textContent =
                `Menampilkan data restoran dan UMKM di ${provinces[selectedProvince].name}.`;
        }

        if (places.length === 0) {
            placeGrid.innerHTML = `
                <div class="place-empty-state">
                    <span>🔎</span>
                    <h3>Tempat Tidak Ditemukan</h3>
                    <p>
                        Tidak ada tempat yang cocok dengan pencarian atau filter kamu.
                        Coba kata kunci lain.
                    </p>
                </div>
            `;

            updateMap([]);
            return;
        }

        placeGrid.innerHTML = places.map((place) => {
            const name = escapeHTML(getPlaceName(place));
            const address = escapeHTML(getPlaceAddress(place));
            const region = escapeHTML(getPlaceRegion(place));

            const type = getPlaceType(place);
            const typeLabel = type === "umkm" ? "UMKM" : "Restoran";

            // Mengambil rating dari database jika ada, jika tidak gunakan default 4.5
            const rating = place.rating || place.google_rating || "4.5";

            const directionsURL = getDirectionsURL(place);

            const googleMapsURL = place.google_maps_url
                || place.link_google_maps
                || directionsURL;

            return `
                <article class="static-place-card dynamic-place-card">

                    <div class="place-card-content">

                        <span class="place-type-label ${type}">
                            ${typeLabel}
                        </span>

                        <h3>${name}</h3>

                        <!-- RATING GOOGLE MAPS -->
                        <div class="rating-badge" style="color: #d97706; font-size: 0.9rem; margin-bottom: 6px; font-weight: 500;">
                            ⭐ ${escapeHTML(rating)} <span style="color: #666; font-size: 0.8rem;">(Google Maps)</span>
                        </div>

                        <p class="place-region">
                            📍 ${region}
                        </p>

                        <p class="place-address">
                            ${address}
                        </p>

                        <div class="place-card-actions">

                            <a
                                class="map-link"
                                href="${escapeHTML(googleMapsURL)}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Lihat lokasi ↗
                            </a>

                            <a
                                class="map-link"
                                href="${escapeHTML(directionsURL)}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Petunjuk arah ↗
                            </a>

                        </div>

                    </div>

                </article>
            `;
        }).join("");

        updateMap(places);
    }


    // =========================================
    // MEMPERBARUI PETA
    // =========================================

    function updateMap(places = getFilteredPlaces()) {
        if (!map || !markerLayer) {
            return;
        }

        markerLayer.clearLayers();

        if (!selectedProvince) {
            map.setView([-7.5, 110], 7);

            setMapNotice(
                "Pilih provinsi untuk melihat lokasi restoran dan UMKM."
            );

            return;
        }

        const province = provinces[selectedProvince];

        map.setView(province.center, province.zoom);

        let markerCount = 0;

        places.forEach((place) => {
            const coordinates = getCoordinates(place);

            if (!coordinates) {
                return;
            }

            const name = escapeHTML(getPlaceName(place));
            const region = escapeHTML(getPlaceRegion(place));
            const type = getPlaceType(place) === "umkm" ? "UMKM" : "Restoran";
            const rating = place.rating || place.google_rating || "4.5";

            const marker = L.marker(coordinates);

            marker.bindPopup(`
                <div class="map-popup">
                    <strong>${name}</strong>
                    <p>${type} · <span>⭐ ${rating}</span> · ${region}</p>
                    <a
                        href="${escapeHTML(getDirectionsURL(place))}"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Petunjuk arah
                    </a>
                </div>
            `);

            marker.addTo(markerLayer);
            markerCount++;
        });

        if (markerCount > 0) {
            setMapNotice(
                `${markerCount} lokasi ditampilkan pada peta ${province.name}.`
            );
        } else {
            setMapNotice(
                `Peta ${province.name} sudah ditampilkan. Pin lokasi akan muncul setelah koordinat tempat tersedia di database.`
            );
        }
    }


    // =========================================
    // PILIH PROVINSI
    // =========================================

    if (provinceFilter) {
        provinceFilter.addEventListener("change", () => {
            selectedProvince = provinceFilter.value;

            const hasProvince = Boolean(selectedProvince);

            if (searchInput) {
                searchInput.disabled = !hasProvince;
                searchInput.value = "";
            }

            if (typeFilter) {
                typeFilter.disabled = !hasProvince;
                typeFilter.value = "all";
            }

            if (!hasProvince) {
                if (provinceHint) {
                    provinceHint.textContent =
                        "Pilih provinsi terlebih dahulu untuk melihat restoran dan UMKM.";
                }

                renderPlaces();
                updateMap([]);

                return;
            }

            renderPlaces();
        });
    }


    // =========================================
    // PENCARIAN DAN FILTER JENIS
    // =========================================

    if (searchInput) {
        searchInput.addEventListener("input", renderPlaces);
    }

    if (typeFilter) {
        typeFilter.addEventListener("change", renderPlaces);
    }


    // =========================================
    // ALAMAT ASAL DAN GOOGLE MAPS
    // =========================================

    function updateNearbyLinks() {
        if (!nearbyLinks || !nearbyRestaurants || !nearbyUmkm) {
            return;
        }

        if (!userOrigin) {
            nearbyLinks.hidden = true;
            return;
        }

        nearbyRestaurants.href =
            `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent("Restoran dekat " + userOrigin)}`;

        nearbyUmkm.href =
            `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent("UMKM kuliner dekat " + userOrigin)}`;

        nearbyLinks.hidden = false;
    }


    if (originInput) {
        originInput.addEventListener("change", () => {
            userOrigin = originInput.value.trim();

            updateNearbyLinks();

            if (selectedProvince) {
                renderPlaces();
            }
        });

        originInput.addEventListener("input", () => {
            userOrigin = originInput.value.trim();
            updateNearbyLinks();
        });
    }


    // =========================================
    // GPS PENGGUNA
    // =========================================

    if (locationButton) {
        locationButton.addEventListener("click", () => {
            if (!navigator.geolocation) {
                if (locationStatus) {
                    locationStatus.textContent =
                        "Browser kamu tidak mendukung fitur lokasi.";
                }

                return;
            }

            if (locationStatus) {
                locationStatus.textContent =
                    "Sedang mengambil lokasi perangkat...";
            }

            locationButton.disabled = true;

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;

                    userOrigin = `${latitude},${longitude}`;

                    if (originInput) {
                        originInput.value =
                            `${latitude}, ${longitude}`;
                    }

                    if (locationStatus) {
                        locationStatus.textContent =
                            "Lokasi berhasil digunakan sebagai titik awal perjalanan.";
                    }

                    locationButton.disabled = false;

                    updateNearbyLinks();

                    if (selectedProvince) {
                        renderPlaces();
                    }
                },

                (error) => {
                    let message =
                        "Lokasi tidak dapat diperoleh. Periksa izin lokasi browser.";

                    if (error.code === error.PERMISSION_DENIED) {
                        message =
                            "Izin lokasi ditolak. Kamu bisa memasukkan alamat secara manual.";
                    }

                    if (error.code === error.TIMEOUT) {
                        message =
                            "Pengambilan lokasi terlalu lama. Silakan coba lagi.";
                    }

                    if (locationStatus) {
                        locationStatus.textContent = message;
                    }

                    locationButton.disabled = false;
                },

                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0
                }
            );
        });
    }


    // =========================================
    // MULAI APLIKASI
    // =========================================

    initializeMap();
    loadPlaces();

})();