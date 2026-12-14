(() => {
    "use strict";

    // =========================================
    // 1. MENGAMBIL PARAMETER KULINER
    // =========================================

    const params = new URLSearchParams(window.location.search);
    const reference = params.get("hidangan");


    // =========================================
    // 2. MENGAMBIL ELEMEN HTML
    // =========================================

    const content = document.querySelector("#story-content");
    const notFound = document.querySelector("#not-found");
    const notFoundMessage = document.querySelector("#not-found-message");

    const title = document.querySelector("#story-title");
    const locationElement = document.querySelector("#story-location");
    const category = document.querySelector("#story-category");

    const history = document.querySelector("#story-text");
    const image = document.querySelector("#story-image");

    const photoCategory = document.querySelector("#photo-category-label");
    const photoLocation = document.querySelector("#photo-location-label");

    const nextRecipe = document.querySelector("#next-recipe");

    const reviewsSection = document.querySelector("#story-reviews");
    const reviewsSummary = document.querySelector("#reviews-summary");
    const reviewList = document.querySelector("#review-list");


    // =========================================
    // 3. GAMBAR CADANGAN
    // =========================================

    const fallbackImage =
        "https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1400&q=85";


    // =========================================
    // 4. VALIDASI ELEMEN HTML
    // =========================================

    const requiredElements = {
        content,
        notFound,
        notFoundMessage,
        title,
        locationElement,
        category,
        history,
        image,
        photoCategory,
        photoLocation,
        nextRecipe,
        reviewsSection,
        reviewsSummary,
        reviewList
    };

    const missingElements = Object.entries(requiredElements)
        .filter(([, element]) => !element)
        .map(([name]) => name);

    if (missingElements.length > 0) {
        console.error(
            "Elemen HTML cerita tidak ditemukan:",
            missingElements
        );
        return;
    }


    // =========================================
    // 5. FUNGSI NOT FOUND
    // =========================================

    function showNotFound(message) {
        content.hidden = true;
        notFound.hidden = false;

        if (message) {
            notFoundMessage.textContent = message;
        }
    }


    // =========================================
    // 6. MENAMPILKAN SEJARAH KULINER
    // =========================================

    function renderHistory(food) {
        const entries = Array.isArray(food.history_entries)
            ? food.history_entries.filter(Boolean)
            : [];

        const historyText = entries.length
            ? entries
            : [food.history || food.description].filter(Boolean);

        if (!historyText.length) {
            historyText.push(
                "Informasi sejarah kuliner ini belum tersedia."
            );
        }

        history.replaceChildren();

        historyText.forEach((text) => {
            const paragraph = document.createElement("p");

            paragraph.textContent = text;

            history.appendChild(paragraph);
        });
    }


    // =========================================
    // 7. MENAMPILKAN ULASAN
    // =========================================

    function renderReviews(food) {
        const reviews = Array.isArray(food.reviews)
            ? food.reviews
            : [];

        reviewList.replaceChildren();

        if (!reviews.length) {
            reviewsSection.hidden = true;
            return;
        }

        const averageRating = Number(food.average_rating || 0);

        reviewsSummary.textContent =
            `${averageRating.toFixed(1)} / 5 · ${food.review_count || reviews.length} ulasan`;

        reviews.forEach((review) => {
            const card = document.createElement("article");
            card.className = "review-card";

            const heading = document.createElement("div");
            heading.className = "review-card-heading";

            const name = document.createElement("strong");
            name.textContent = review.name || "Pengunjung";

            const rating = document.createElement("span");
            rating.className = "review-rating";

            const ratingValue = Math.max(
                0,
                Math.min(5, Math.round(Number(review.rating) || 0))
            );

            rating.textContent =
                "★".repeat(ratingValue) +
                "☆".repeat(5 - ratingValue);

            heading.append(name, rating);
            card.appendChild(heading);

            if (review.comment) {
                const comment = document.createElement("p");

                comment.textContent = review.comment;

                card.appendChild(comment);
            }

            if (review.date) {
                const date = document.createElement("time");
                const parsedDate = new Date(review.date);

                if (!Number.isNaN(parsedDate.getTime())) {
                    date.dateTime = review.date;

                    date.textContent = parsedDate.toLocaleDateString(
                        "id-ID",
                        {
                            day: "numeric",
                            month: "long",
                            year: "numeric"
                        }
                    );

                    card.appendChild(date);
                }
            }

            reviewList.appendChild(card);
        });

        reviewsSection.hidden = false;
    }


    // =========================================
    // 8. MENAMPILKAN DATA KULINER
    // =========================================

    function renderFood(food) {
        if (!food || !food.id) {
            throw new Error("Data kuliner tidak memiliki ID.");
        }

        const foodName = food.name || "Kuliner Tradisional";

        const location = [
            food.location?.district,
            food.location?.province
        ].filter(Boolean).join(", ");

        const displayCategory =
            JavaneseBitesApi.getDisplayCategory(food);

        // -------------------------------------
        // INFORMASI KULINER
        // -------------------------------------

        document.title =
            `Cerita ${foodName} — Javanese Bites`;

        title.textContent = foodName;

        locationElement.textContent = location
            ? `📍 ${location}`
            : "📍 Indonesia";

        category.textContent =
            displayCategory || "Kuliner Tradisional";

        photoCategory.textContent =
            displayCategory || "Kuliner Tradisional";

        photoLocation.textContent =
            location || "Jawa";


        // -------------------------------------
        // FOTO KULINER
        // -------------------------------------

        image.onerror = () => {
            image.onerror = null;
            image.src = fallbackImage;
        };

        image.src = food.image_url || fallbackImage;
        image.alt = `Foto ${foodName}`;


        // -------------------------------------
        // SEJARAH KULINER
        // -------------------------------------

        renderHistory(food);


        // -------------------------------------
        // LINK MENUJU RESEP
        // -------------------------------------

        nextRecipe.href =
            `resep.html?hidangan=${encodeURIComponent(food.id)}`;


        // -------------------------------------
        // ULASAN KULINER
        // -------------------------------------

        renderReviews(food);


        // -------------------------------------
        // TAMPILKAN KONTEN
        // -------------------------------------

        content.hidden = false;
        notFound.hidden = true;
    }


    // =========================================
    // 9. MEMUAT DATA DARI API LARAVEL
    // =========================================

    async function loadStory() {

        // Periksa parameter URL

        if (!reference) {
            showNotFound(
                "Silakan pilih kuliner terlebih dahulu dari halaman Jelajah Kuliner."
            );
            return;
        }


        // Periksa API

        if (!window.JavaneseBitesApi) {
            showNotFound(
                "API belum tersedia. Periksa file Java-Script/api.js."
            );

            console.error(
                "JavaneseBitesApi tidak ditemukan."
            );

            return;
        }


        try {

            // Ambil data berdasarkan ID atau slug

            const request = /^\d+$/.test(reference)
                ? JavaneseBitesApi.getKuliner(reference)
                : JavaneseBitesApi.getKulinerBySlug(reference);

            const response = await request;


            // Periksa hasil API

            if (!response || !response.data) {
                throw new Error(
                    "Data kuliner tidak ditemukan pada respons API."
                );
            }


            // Tampilkan data

            renderFood(response.data);

        } catch (error) {

            console.error(
                "Gagal mengambil data cerita kuliner:",
                error
            );

            showNotFound(
                "Cerita belum bisa dimuat. Periksa koneksi API, parameter kuliner, dan server Laravel."
            );
        }
    }


    // =========================================
    // 10. JALANKAN HALAMAN
    // =========================================

    loadStory();

})();
