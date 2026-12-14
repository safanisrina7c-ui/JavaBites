(() => {
    const regionContainer = document.querySelector("#home-region-chips");
    const foodGrid = document.querySelector("#home-food-grid");
    const searchForm = document.querySelector("#home-search-form");
    const searchInput = document.querySelector("#home-search-input");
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
    const localImages = new Map([
        ["gudeg", "http://127.0.0.1:8000/gambar%20makanan/jawa%20tengah/gudeg%20jogja.jpg"],
        ["bakso malang", "http://127.0.0.1:8000/gambar%20makanan/jawa%20timur/bakso%20malang.jpg"],
        ["seblak", "http://127.0.0.1:8000/gambar%20makanan/jawa%20barat/seblak.jpg"]
    ]);

    const getLocation = (food) => [food.location?.district, food.location?.province].filter(Boolean).join(", ");

    const showLoadError = (element, message) => {
        const note = document.createElement("p");
        note.className = "loading-note error-note";
        note.textContent = message;
        element.replaceChildren(note);
    };

    const createFoodCard = (food, index) => {
        const card = document.createElement("article");
        card.className = "food-card";
        const imageWrapper = document.createElement("div");
        imageWrapper.className = "food-image";
        const image = document.createElement("img");
        image.src = food.image_url || localImages.get(food.name.toLocaleLowerCase("id")) ||
            `https://images.unsplash.com/${imageIds[index % imageIds.length]}?auto=format&fit=crop&w=800&q=85`;
        image.alt = food.name;
        image.loading = "lazy";
        const category = document.createElement("span");
        category.className = "food-label";
        category.textContent = JavaneseBitesApi.getDisplayCategory(food);
        imageWrapper.append(image, category);

        const details = document.createElement("div");
        details.className = "food-details";
        const meta = document.createElement("div");
        meta.className = "food-meta";
        meta.textContent = getLocation(food) ? `📍 ${getLocation(food)}` : "Kuliner khas Jawa";
        const title = document.createElement("h3");
        title.textContent = food.name;
        const description = document.createElement("p");
        description.className = "history-copy";
        description.textContent = food.description || food.history || "Cerita kuliner belum tersedia.";
        const link = document.createElement("a");
        link.className = "recipe-link";
        link.href = `cerita.html?hidangan=${encodeURIComponent(food.id)}`;
        link.textContent = "Lihat detail →";
        details.append(meta, title, description, link);
        card.append(imageWrapper, details);
        return card;
    };

    Promise.all([
        JavaneseBitesApi.getRegions(),
        JavaneseBitesApi.getKuliners({ per_page: 50 })
    ]).then(([regionResult, foodResult]) => {
        const regionsByName = new Map();
        (regionResult.data || []).forEach((region) => {
            const key = `${region.province_id || ""}|${region.name.toLocaleLowerCase("id")}`;
            const existing = regionsByName.get(key);
            if (!existing || region.culinary_count > existing.culinary_count) {
                regionsByName.set(key, region);
            }
        });
        const regions = [...regionsByName.values()].sort((first, second) =>
            second.culinary_count - first.culinary_count || first.name.localeCompare(second.name, "id")
        );
        const foods = foodResult.data || [];
        if (regions.length) {
            regionContainer.replaceChildren(...regions.slice(0, 10).map((region) => {
                const link = document.createElement("a");
                link.className = "region-chip";
                link.href = `pencarian.html?kota=${encodeURIComponent(region.name)}`;
                link.textContent = region.name;
                return link;
            }));
        } else {
            showLoadError(regionContainer, "Belum ada data daerah di database.");
        }
       if (foods.length) {
            const popularFoods = foods.slice(0, 6);

            foodGrid.replaceChildren(
        ...popularFoods.map((food, index) =>
            createFoodCard(food, index)
        )
    );
        } else {
            showLoadError(foodGrid, "Belum ada data kuliner di database.");
        }
    }).catch(() => {
        showLoadError(regionContainer, "Daerah belum dapat dimuat. Periksa koneksi backend Laravel.");
        showLoadError(foodGrid, "Kuliner belum dapat dimuat. Periksa koneksi backend Laravel.");
    });

    searchForm.addEventListener("submit", (event) => {
        event.preventDefault();
        const query = searchInput.value.trim();
        window.location.href = `kuliner.html${query ? `?q=${encodeURIComponent(query)}` : ""}`;
    });
})();
