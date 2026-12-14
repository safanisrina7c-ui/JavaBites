(() => {
    const grid = document.querySelector("#article-grid");
    const search = document.querySelector("#article-search");
    const status = document.querySelector("#article-status");
    const empty = document.querySelector("#article-empty");
    const fallbackImages = [
        "photo-1504674900247-0877df9cc836",
        "photo-1540189549336-e6e99c3679fe",
        "photo-1512621776951-a57141f2eefd",
        "photo-1555939594-58d7cb561ad1"
    ];
    let foods = [];

    function renderArticles() {
        const query = search.value.trim().toLocaleLowerCase("id");
        const matches = foods.filter((food) =>
            `${food.name} ${food.history || ""} ${food.description || ""} ${food.location?.district || ""} ${food.location?.province || ""}`
                .toLocaleLowerCase("id")
                .includes(query)
        );

        grid.replaceChildren(...matches.map((food, index) => {
            const card = document.createElement("article");
            card.className = "food-card";

            const imageWrapper = document.createElement("div");
            imageWrapper.className = "food-image";
            const image = document.createElement("img");
            image.src = food.image_url ||
                `https://images.unsplash.com/${fallbackImages[index % fallbackImages.length]}?auto=format&fit=crop&w=800&q=85`;
            image.alt = food.name;
            image.loading = "lazy";
            const label = document.createElement("span");
            label.className = "food-label";
            label.textContent = "Cerita Kuliner";
            imageWrapper.append(image, label);

            const details = document.createElement("div");
            details.className = "food-details";
            const location = [food.location?.district, food.location?.province].filter(Boolean).join(", ");
            const meta = document.createElement("div");
            meta.className = "food-meta";
            meta.textContent = location || "Kuliner khas Jawa";
            const title = document.createElement("h3");
            title.textContent = food.name;
            const summary = document.createElement("p");
            summary.className = "history-copy";
            summary.textContent = food.history || food.description || "Cerita kuliner belum tersedia.";
            const link = document.createElement("a");
            link.className = "recipe-link";
            link.href = `cerita.html?hidangan=${encodeURIComponent(food.id)}`;
            link.textContent = "Baca cerita →";
            details.append(meta, title, summary, link);
            card.append(imageWrapper, details);
            return card;
        }));

        status.textContent = `${matches.length} artikel kuliner ditampilkan.`;
        empty.hidden = matches.length > 0;
    }

    search.addEventListener("input", renderArticles);

    async function loadAllFoods() {
        const firstPage = await JavaneseBitesApi.getKuliners({ per_page: 50 });
        const lastPage = firstPage.meta?.last_page || 1;
        const remainingPages = await Promise.all(
            Array.from({ length: Math.max(lastPage - 1, 0) }, (_, index) =>
                JavaneseBitesApi.getKuliners({ per_page: 50, page: index + 2 })
            )
        );

        return [firstPage, ...remainingPages].flatMap((page) => page.data || []);
    }

    loadAllFoods().then((items) => {
        foods = items;
        renderArticles();
    }).catch(() => {
        status.textContent = "Cerita belum dapat dimuat. Periksa koneksi backend Laravel.";
        empty.hidden = true;
    });
})();
