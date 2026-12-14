    (() => {
        const reference = new URLSearchParams(window.location.search).get("hidangan");
        const content = document.querySelector("#story-content");
        const notFound = document.querySelector("#not-found");

        if (!reference) {
            content.hidden = true;
            notFound.style.display = "block";
            return;
        }

        const request = /^\d+$/.test(reference)
            ? JavaneseBitesApi.getKuliner(reference)
            : JavaneseBitesApi.getKulinerBySlug(reference);

        request.then(({ data: food }) => {
            const location = [
                food.location?.district,
                food.location?.province
            ].filter(Boolean).join(", ");

            document.title = `Cerita ${food.name} — Javanese Bites`;
            document.querySelector("#story-title").textContent = food.name;
            document.querySelector("#story-location").textContent = location ? `📍 ${location}` : "";
            document.querySelector("#story-category").textContent = JavaneseBitesApi.getDisplayCategory(food);
            const history = document.querySelector("#story-text");
            const historyEntries = food.history_entries?.length
                ? food.history_entries
                : [food.history || food.description].filter(Boolean);
            history.replaceChildren(...(historyEntries.length ? historyEntries : ["Cerita kuliner belum tersedia."]).map((entry) => {
                const paragraph = document.createElement("p");
                paragraph.textContent = entry;
                return paragraph;
            }));

            const reviews = food.reviews || [];
            if (reviews.length) {
                const reviewsSection = document.querySelector("#story-reviews");
                const summary = document.querySelector("#reviews-summary");
                summary.textContent = `${Number(food.average_rating || 0).toFixed(1)} / 5 · ${food.review_count || reviews.length} ulasan`;
                document.querySelector("#review-list").replaceChildren(...reviews.map((review) => {
                    const article = document.createElement("article");
                    article.className = "review-card";
                    const heading = document.createElement("div");
                    heading.className = "review-card-heading";
                    const name = document.createElement("strong");
                    name.textContent = review.name || "Pengunjung";
                    const rating = document.createElement("span");
                    rating.className = "review-rating";
                    rating.textContent = `${"★".repeat(Math.max(0, Math.min(5, Number(review.rating) || 0)))}${"☆".repeat(5 - Math.max(0, Math.min(5, Number(review.rating) || 0)))}`;
                    rating.setAttribute("aria-label", `Rating ${review.rating} dari 5`);
                    heading.append(name, rating);
                    article.append(heading);
                    if (review.comment) {
                        const comment = document.createElement("p");
                        comment.textContent = review.comment;
                        article.append(comment);
                    }
                    if (review.date) {
                        const date = document.createElement("time");
                        date.dateTime = review.date;
                        date.textContent = new Date(review.date).toLocaleDateString("id-ID", {
                            year: "numeric",
                            month: "long",
                            day: "numeric"
                        });
                        article.append(date);
                    }
                    return article;
                }));
                reviewsSection.hidden = false;
            }
            const image = document.querySelector("#story-image");
            image.src = food.image_url || (
                food.name.toLocaleLowerCase("id") === "gudeg"
                    ? "http://127.0.0.1:8000/gambar%20makanan/jawa%20tengah/gudeg%20jogja.jpg"
                    : "https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=85"
            );
            image.alt = food.name;
            document.querySelector("#next-recipe").href = `resep.html?hidangan=${encodeURIComponent(food.id)}`;
        }).catch(() => {
            content.hidden = true;
            notFound.style.display = "block";
            document.querySelector("#not-found-message").textContent =
                "Cerita belum bisa dimuat. Pastikan Laragon dan backend Laravel sedang berjalan.";
        });
    })();
