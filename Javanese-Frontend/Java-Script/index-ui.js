    const menuToggle = document.querySelector(".menu-toggle");
    const navLinks = document.querySelector("#nav-links");
    const locationButton = document.querySelector("#find-nearby");
    const locationStatus = document.querySelector("#location-status");
    const nearbyLinks = document.querySelector("#nearby-links");
    locationButton.addEventListener("click", () => {
        if (!("geolocation" in navigator)) {
            locationStatus.textContent = "Browser ini tidak mendukung akses lokasi. Kamu tetap dapat mencari tempat populer berdasarkan kota.";
            return;
        }
        locationButton.disabled = true;
        locationStatus.textContent = "Meminta izin lokasi dari browser...";
        navigator.geolocation.getCurrentPosition((position) => {
            const { latitude, longitude } = position.coords;
            const coordinates = `${latitude},${longitude}`;
            const mapBase = "https://www.google.com/maps/search/";
            const restaurants = document.querySelector("#nearby-restaurants");
            const umkm = document.querySelector("#nearby-umkm");
            restaurants.href = `${mapBase}restoran/@${coordinates},14z`;
            umkm.href = `${mapBase}UMKM+kuliner/@${coordinates},14z`;
            nearbyLinks.hidden = false;
            locationStatus.textContent = "Lokasi ditemukan. Pilih kategori untuk melihat hasil di Google Maps.";
            locationButton.disabled = false;
        }, (error) => {
            const messages = {
                1: "Izin lokasi ditolak. Aktifkan izin lokasi atau gunakan pencarian kuliner populer per kota.",
                2: "Lokasi tidak dapat ditentukan. Coba lagi atau gunakan pencarian kuliner populer per kota.",
                3: "Permintaan lokasi terlalu lama. Periksa koneksi dan coba lagi."
            };
            locationStatus.textContent = messages[error.code] || "Lokasi gagal diperoleh. Silakan coba lagi.";
            locationButton.disabled = false;
        }, { enableHighAccuracy: false, timeout: 10000, maximumAge: 300000 });
    });

    menuToggle.addEventListener("click", () => {
        const isOpen = navLinks.classList.toggle("open");
        menuToggle.setAttribute("aria-expanded", String(isOpen));
        menuToggle.setAttribute("aria-label", isOpen ? "Tutup navigasi" : "Buka navigasi");
    });

    navLinks.addEventListener("click", (event) => {
        if (event.target.closest("a")) {
            navLinks.classList.remove("open");
            menuToggle.setAttribute("aria-expanded", "false");
            menuToggle.setAttribute("aria-label", "Buka navigasi");
        }
    });
