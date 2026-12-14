(() => {
    const requestedArea = new URLSearchParams(window.location.search).get("kota");
    const grid = document.querySelector("#food-grid");
    const emptyState = document.querySelector("#empty-state");
    const resultCount = document.querySelector("#result-count");
    const searchInput = document.querySelector("#food-search");
    const searchForm = document.querySelector("#search-form");
    const pagination = document.querySelector("#food-pagination");
    const pageStatus = document.querySelector("#food-page-status");
    const previousButton = document.querySelector("#previous-food-page");
    const nextButton = document.querySelector("#next-food-page");
    const categoryButtons = [...document.querySelectorAll("[data-result-category]")];
    const cityTitle = document.querySelector("#city-title");
    const cityIntro = document.querySelector("#city-intro");
    const regionKicker = document.querySelector("#region-kicker");
    const banner = document.querySelector("#area-detail-banner");
    const pageSize = 6;
    const imageIds = [
        "photo-1504674900247-0877df9cc836",
        "photo-1540189549336-e6e99c3679fe",
        "photo-1512621776951-a57141f2eefd",
        "photo-1547592180-85f173990554",
        "photo-1555939594-58d7cb561ad1",
        "photo-1512058564366-18510be2db19",
        "photo-1544025162-d76694265947",
        "photo-1529042410759-befb1204b468"
    ];
    let foods = [];
    let currentPage = 1;
    let activeCategory = "Semua";
    let loadError = false;
    const cityName = requestedArea || "";

    if (!requestedArea) {
        cityTitle.textContent = "Kota belum dipilih";
        cityIntro.textContent = "Pilih kota atau kabupaten dari halaman Jelajahi Daerah untuk melihat kuliner khasnya.";
        searchForm.hidden = true;
        grid.hidden = true;
        document.querySelector("#result-category-tabs").hidden = true;
        banner.hidden = true;
        regionKicker.hidden = true;
        emptyState.style.display = "block";
        emptyState.innerHTML = '<a class="recipe-link" href="jelajahi.html">Pilih daerah di halaman Jelajahi Daerah <span aria-hidden="true">→</span></a>';
        return;
    }

    document.title = `Kuliner ${cityName} — Javanese Bites`;
    cityTitle.textContent = `Kuliner khas ${cityName}`;
    document.querySelector("#results-title").textContent = `Rekomendasi kuliner ${cityName}`;

    const createCard = (food, index) => {
        const card = document.createElement("article");
        const location = [food.location?.district, food.location?.province].filter(Boolean).join(", ");
        card.className = "food-card";
        card.dataset.search = `${food.name} ${location} ${food.history || ""} ${food.description || ""}`.toLocaleLowerCase("id");

        const imageWrapper = document.createElement("div");
        imageWrapper.className = "food-image";
        const image = document.createElement("img");
        image.src = food.image_url || `https://images.unsplash.com/${imageIds[index % imageIds.length]}?auto=format&fit=crop&w=800&q=85`;
        image.alt = food.name;
        image.loading = "lazy";
        imageWrapper.append(image);
        const label = document.createElement("span");
        label.className = "food-label";
        label.textContent = JavaneseBitesApi.getDisplayCategory(food);
        imageWrapper.append(label);

        const details = document.createElement("div");
        details.className = "food-details";
        const meta = document.createElement("div");
        meta.className = "food-meta";
        meta.textContent = location ? `📍 ${location}` : "Kuliner khas Jawa";
        const title = document.createElement("h3");
        title.textContent = food.name;
        const history = document.createElement("p");
        history.className = "history";
        history.textContent = food.history || food.description || "Cerita kuliner belum tersedia.";
        const link = document.createElement("a");
        link.className = "recipe-link";
        link.href = `cerita.html?hidangan=${encodeURIComponent(food.id)}`;
        link.textContent = "Baca cerita →";
        details.append(meta, title, history, link);
        card.append(imageWrapper, details);
        return card;
    };

    const applySearch = () => {
        if (loadError) {
            grid.replaceChildren();
            resultCount.textContent = "";
            emptyState.textContent = "Data belum bisa dimuat. Pastikan backend Laravel sedang berjalan.";
            emptyState.style.display = "block";
            pagination.hidden = true;
            return;
        }

        const query = searchInput.value.trim().toLocaleLowerCase("id");
        const filteredFoods = foods.filter((food) => {
            const matchesCategory = activeCategory === "Semua" ||
                JavaneseBitesApi.getDisplayCategory(food).toLocaleLowerCase("id") === activeCategory.toLocaleLowerCase("id");
            const searchable = `${food.name} ${food.location?.district || ""} ${food.location?.province || ""} ${food.history || ""} ${food.description || ""}`
                .toLocaleLowerCase("id");
            return matchesCategory && searchable.includes(query);
        });
        const pageCount = Math.ceil(filteredFoods.length / pageSize);
        currentPage = Math.min(currentPage, Math.max(pageCount, 1));
        const pageFoods = filteredFoods.slice((currentPage - 1) * pageSize, currentPage * pageSize);
        grid.replaceChildren(...pageFoods.map(createCard));
        resultCount.textContent = `${filteredFoods.length} rekomendasi`;
        emptyState.textContent = filteredFoods.length
            ? ""
            : `Belum ada data kuliner untuk ${cityName} yang sesuai dengan filter.`;
        emptyState.style.display = filteredFoods.length === 0 ? "block" : "none";
        pagination.hidden = pageCount <= 1;
        pageStatus.textContent = `Halaman ${currentPage} dari ${Math.max(pageCount, 1)}`;
        previousButton.disabled = currentPage <= 1;
        nextButton.disabled = currentPage >= pageCount;
    };

    Promise.all([
        JavaneseBitesApi.getKuliners({ daerah: requestedArea, per_page: 50 }),
        JavaneseBitesApi.getRegions({ q: requestedArea })
    ]).then(([foodResult, regionResult]) => {
        foods = foodResult.data || [];
        const region = (regionResult.data || [])
            .filter((item) => item.name.toLocaleLowerCase("id") === requestedArea.toLocaleLowerCase("id"))
            .sort((first, second) => second.culinary_count - first.culinary_count)[0];
        if (region) {
            const imageIndex = region.id % imageIds.length;
            banner.style.backgroundImage = `linear-gradient(90deg, rgba(59,33,24,.25), rgba(59,33,24,.08)), url("https://images.unsplash.com/${imageIds[imageIndex]}?auto=format&fit=crop&w=1400&q=85")`;
            regionKicker.textContent = [region.type, region.province].filter(Boolean).join(" · ");
            cityIntro.textContent = `${region.name} tercatat di ${region.province || "Pulau Jawa"}. ${region.culinary_count} kuliner tersedia di katalog.`;
        } else {
            cityIntro.textContent = foods.length
                ? `${foods.length} kuliner dari ${cityName} tersedia di katalog, lengkap dengan kategori dan cerita asalnya.`
                : `Belum ada data daerah ${cityName} di database.`;
        }
        applySearch();
    }).catch(() => {
        loadError = true;
        applySearch();
    });

    searchForm.addEventListener("submit", (event) => {
        event.preventDefault();
        currentPage = 1;
        applySearch();
    });
    searchInput.addEventListener("input", () => {
        currentPage = 1;
        applySearch();
    });
    categoryButtons.forEach((button) => {
        button.addEventListener("click", () => {
            activeCategory = button.dataset.resultCategory;
            currentPage = 1;
            categoryButtons.forEach((item) => {
                const active = item === button;
                item.classList.toggle("active", active);
                item.setAttribute("aria-pressed", String(active));
            });
            applySearch();
        });
    });
    previousButton.addEventListener("click", () => {
        currentPage -= 1;
        applySearch();
    });
    nextButton.addEventListener("click", () => {
        currentPage += 1;
        applySearch();
    });
})();
