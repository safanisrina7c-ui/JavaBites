(() => {
    const params = new URLSearchParams(window.location.search);
    const reference = params.get("hidangan");

    if (!reference) return;

    const content = document.querySelector("#recipe-content");
    const notFound = document.querySelector("#not-found");

    content.hidden = false;
    notFound.style.display = "none";

    let currentFoodId = null;
    let selectedRating = 0;

    const renderList = (element, value, emptyMessage) => {
        element.replaceChildren();

        const items = (Array.isArray(value) ? value : String(value || "").split(/\r?\n/))
            .map((item) => {
                if (item && typeof item === "object") {
                    return item.name
                        ? [item.name, item.amount].filter(Boolean).join(" — ")
                        : item.instruction;
                }

                return String(item);
            })
            .map((item) => String(item || "").replace(/^\s*(?:[-*]|\d+[.)])\s*/, "").trim())
            .filter(Boolean);

        (items.length ? items : [emptyMessage]).forEach((text) => {
            const item = document.createElement("li");
            item.textContent = text;
            element.append(item);
        });
    };

    // FORMAT RATING
    function createStars(rating) {
        const rounded = Math.round(Number(rating) || 0);

        return "★".repeat(rounded) + "☆".repeat(5 - rounded);
    }

    // MENAMPILKAN ULASAN
    async function loadReviews() {
        const list = document.querySelector("#review-list");
        const average = document.querySelector("#average-rating");
        const averageStars = document.querySelector("#average-stars");
        const count = document.querySelector("#review-count");

        list.replaceChildren();

        try {
            const result = await JavaneseBitesApi.getUlasans(currentFoodId);
            const reviews = Array.isArray(result.data) ? result.data : [];

            if (reviews.length === 0) {
                average.textContent = "0.0";
                averageStars.textContent = "☆☆☆☆☆";
                count.textContent = "Belum ada ulasan";

                const empty = document.createElement("p");
                empty.className = "review-empty";
                empty.textContent = "Belum ada ulasan. Jadilah pengunjung pertama yang memberikan ulasan!";
                list.append(empty);

                return;
            }

            const totalRating = reviews.reduce(
                (total, review) => total + Number(review.rating || 0),
                0
            );

            const averageValue = totalRating / reviews.length;

            average.textContent = averageValue.toFixed(1);
            averageStars.textContent = createStars(averageValue);
            count.textContent = `${reviews.length} ulasan`;

            reviews.forEach((review) => {
                const card = document.createElement("article");
                card.className = "review-card";

                const name = document.createElement("h3");
                name.textContent = review.nama_pengguna || "Pengunjung";

                const stars = document.createElement("div");
                stars.className = "review-stars";
                stars.textContent = createStars(review.rating);

                const comment = document.createElement("p");
                comment.textContent = review.komentar || "Pengunjung tidak menambahkan komentar.";

                const date = document.createElement("span");
                date.className = "review-date";

                if (review.tanggal_ulasan) {
                    const parsedDate = new Date(
                        review.tanggal_ulasan.replace(" ", "T")
                    );

                    date.textContent = Number.isNaN(parsedDate.getTime())
                        ? ""
                        : parsedDate.toLocaleDateString("id-ID", {
                            day: "numeric",
                            month: "long",
                            year: "numeric"
                        });
                }

                card.append(name, stars, comment, date);
                list.append(card);
            });

        } catch (error) {
            const message = document.createElement("p");
            message.className = "review-empty";
            message.textContent = "Ulasan belum dapat dimuat. Silakan coba lagi.";
            list.append(message);

            console.error("Gagal memuat ulasan:", error);
        }
    }

    // PILIH BINTANG
    const ratingButtons = document.querySelectorAll(
        "#rating-input button"
    );

    const ratingField = document.querySelector("#review-rating");

    ratingButtons.forEach((button) => {
        button.addEventListener("click", () => {
            selectedRating = Number(button.dataset.rating);
            ratingField.value = selectedRating;

            ratingButtons.forEach((item) => {
                const active =
                    Number(item.dataset.rating) <= selectedRating;

                item.textContent = active ? "★" : "☆";
                item.classList.toggle("active", active);
            });
        });
    });

    // KIRIM ULASAN
    const reviewForm = document.querySelector("#review-form");

    reviewForm.addEventListener("submit", async (event) => {
        event.preventDefault();

        const name = document.querySelector("#review-name").value.trim();
        const comment = document.querySelector("#review-comment").value.trim();
        const message = document.querySelector("#review-message");
        const submitButton = document.querySelector("#review-submit");

        if (!name) {
            message.textContent = "Nama harus diisi.";
            return;
        }

        if (selectedRating < 1 || selectedRating > 5) {
            message.textContent = "Silakan pilih rating bintang terlebih dahulu.";
            return;
        }

        submitButton.disabled = true;
        submitButton.textContent = "Mengirim...";
        message.textContent = "";

        try {
            await JavaneseBitesApi.kirimUlasan(currentFoodId, {
                nama_pengguna: name,
                rating: selectedRating,
                komentar: comment || null
            });

            message.textContent = "Ulasan berhasil dikirim. Terima kasih!";
            reviewForm.reset();

            selectedRating = 0;
            ratingField.value = "";

            ratingButtons.forEach((button) => {
                button.textContent = "☆";
                button.classList.remove("active");
            });

            await loadReviews();

        } catch (error) {
            message.textContent = error.message || "Ulasan gagal dikirim.";
            console.error("Gagal mengirim ulasan:", error);

        } finally {
            submitButton.disabled = false;
            submitButton.textContent = "Kirim Ulasan";
        }
    });

    // MEMUAT RESEP
    const loadRecipe = /^\d+$/.test(reference)
        ? JavaneseBitesApi.getKuliner(reference)
        : JavaneseBitesApi.getKulinerBySlug(reference);

    loadRecipe.then(async ({ data: food }) => {
        const location = [
            food.location?.district,
            food.location?.province
        ].filter(Boolean).join(", ");

        const recipe = food.recipe || {};

        const title = document.querySelector("#recipe-title");
        const recipeSummary = document.querySelector("#recipe-summary");

        currentFoodId = food.id;

        title.textContent = food.name;
        document.title = `${food.name} — Resep Javanese Bites`;

        document.querySelector("#recipe-location").textContent =
            location ? `📍 ${location}` : "";

        document.querySelector("#recipe-back-link").href =
            `cerita.html?hidangan=${encodeURIComponent(food.id)}`;

        const image = document.querySelector("#recipe-image");

        image.src = food.image_url || "";
        image.alt = food.name;

        image.onerror = () => {
            image.style.display = "none";
        };

        const details = [
            recipe.prep_minutes !== null && recipe.prep_minutes !== undefined
                ? `Persiapan ${recipe.prep_minutes} menit` : "",
            recipe.cook_minutes !== null && recipe.cook_minutes !== undefined
                ? `Memasak ${recipe.cook_minutes} menit` : "",
            recipe.servings ? `${recipe.servings} porsi` : ""
        ].filter(Boolean);

        recipeSummary.textContent = details.join(" · ");
        recipeSummary.hidden = details.length === 0;

        renderList(
            document.querySelector("#recipe-ingredients"),
            recipe.ingredients,
            "Bahan belum tersedia."
        );

        renderList(
            document.querySelector("#recipe-steps"),
            recipe.steps,
            "Cara pembuatan belum tersedia."
        );

        await loadReviews();

    }).catch(() => {
        content.hidden = true;
        notFound.style.display = "block";

        notFound.querySelector("p").textContent =
            "Hidangan tidak ditemukan atau data belum bisa dimuat. Pastikan koneksi backend tersedia.";
    });
})();
