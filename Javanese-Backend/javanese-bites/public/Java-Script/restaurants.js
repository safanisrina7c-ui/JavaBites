(() => {
    const locationButton = document.querySelector("#find-nearby");
    const locationStatus = document.querySelector("#location-status");
    const nearbyLinks = document.querySelector("#nearby-links");

    locationButton.addEventListener("click", () => {
        if (!("geolocation" in navigator)) {
            locationStatus.textContent = "Browser ini tidak mendukung akses lokasi. Kamu tetap dapat membuka rekomendasi berdasarkan kota.";
            return;
        }

        locationButton.disabled = true;
        locationStatus.textContent = "Meminta izin lokasi dari browser...";
        navigator.geolocation.getCurrentPosition((position) => {
            const coordinates = `${position.coords.latitude},${position.coords.longitude}`;
            const mapBase = "https://www.google.com/maps/search/";
            document.querySelector("#nearby-restaurants").href = `${mapBase}restoran/@${coordinates},14z`;
            document.querySelector("#nearby-umkm").href = `${mapBase}UMKM+kuliner/@${coordinates},14z`;
            nearbyLinks.hidden = false;
            locationStatus.textContent = "Lokasi ditemukan. Pilih kategori untuk melihat hasil di Google Maps.";
            locationButton.disabled = false;
        }, (error) => {
            const messages = {
                1: "Izin lokasi ditolak. Aktifkan izin lokasi atau gunakan pencarian tempat populer per kota.",
                2: "Lokasi tidak dapat ditentukan. Coba lagi atau gunakan pencarian populer per kota.",
                3: "Permintaan lokasi terlalu lama. Periksa koneksi dan coba lagi."
            };
            locationStatus.textContent = messages[error.code] || "Lokasi gagal diperoleh. Silakan coba lagi.";
            locationButton.disabled = false;
        }, { enableHighAccuracy: false, timeout: 10000, maximumAge: 300000 });
    });
})();
