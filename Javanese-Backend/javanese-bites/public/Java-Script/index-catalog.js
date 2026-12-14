(() => {
    const grid = document.querySelector("#food-grid");
    const emptyState = document.querySelector("#empty-state");
    const pagination = document.querySelector("#food-pagination");
    const pageStatus = document.querySelector("#food-page-status");
    const previousButton = document.querySelector("#previous-food-page");
    const nextButton = document.querySelector("#next-food-page");
    const categoryButtons = [...document.querySelectorAll("[data-food-category]")];
    const regionsGrid = document.querySelector("#regions-grid");
    const regionSearch = document.querySelector("#region-search");
    const regionStatus = document.querySelector("#region-status");
    const emptyRegions = document.querySelector("#empty-regions");
    const pageSize = 6;
    const foodImageIds = [
        "photo-1512621776951-a57141f2eefd",
        "photo-1504674900247-0877df9cc836",
        "photo-1540189549336-e6e99c3679fe",
        "photo-1490645935967-10de6ba17061",
        "photo-1547592180-85f173990554",
        "photo-1555939594-58d7cb561ad1",
        "photo-1546069901-ba9599a7e63c",
        "photo-1482049016688-2d3e1b311543",
        "photo-1498837167922-ddd27525d352",
        "photo-1504754524776-8f4f37790ca0",
        "photo-1543353071-873f17a7a088",
        "photo-1473093295043-cdd812d0e601",
        "photo-1512058564366-18510be2db19",
        "photo-1555507036-ab1f4038808a",
        "photo-1519708227418-c8fd9a32b7a2",
        "photo-1549931319-a545dcf3bc73",
        "photo-1563805042-7684c019e1cb",
        "photo-1565299624946-b28f40a0ae38",
        "photo-1626082927389-6cd097cdc6ec",
        "photo-1604908176997-125f25cc6f3d",
        "photo-1544025162-d76694265947",
        "photo-1529042410759-befb1204b468",
        "photo-1555396273-367ea4eb4db5",
        "photo-1517248135467-4c7edcad34c4",
        "photo-1552566626-52f8b828add9",
        "photo-1414235077428-338989a2e8c0",
        "photo-1567337710282-00832b415979",
        "photo-1590846406792-0adc7f938f1d"
    ];
    const regionImageIds = [
        "photo-1504674900247-0877df9cc836",
        "photo-1540189549336-e6e99c3679fe",
        "photo-1490645935967-10de6ba17061",
        "photo-1547592180-85f173990554",
        "photo-1512058564366-18510be2db19",
        "photo-1544025162-d76694265947",
        "photo-1529042410759-befb1204b468",
        "photo-1555396273-367ea4eb4db5"
    ];
    const knownFoodImages = new Map([
        ["bakso malang", "http://127.0.0.1:8000/gambar%20makanan/jawa%20timur/bakso%20malang.jpg"],
        ["gudeg", "http://127.0.0.1:8000/gambar%20makanan/jawa%20tengah/gudeg%20jogja.jpg"],
        ["seblak", "http://127.0.0.1:8000/gambar%20makanan/jawa%20barat/seblak.jpg"],
        ["bandrek", "https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=800&q=85"],
        ["es goyobod", "https://images.unsplash.com/photo-1551024709-8f23befc6f87?auto=format&fit=crop&w=800&q=85"],
        ["wedang cemue", "https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=800&q=85"],
        ["wedang tahu", "https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=800&q=85"]
    ]);

    let foods = [];
    let currentPage = 1;
    let activeCategory = "Semua";
    let foodImageIndexes = new Map();
    let loadError = false;

    const getLocation = (food) => [
        food.location?.district,
        food.location?.province
    ].filter(Boolean).join(", ");
    const getCategory = (food) => JavaneseBitesApi.getDisplayCategory(food);

    const createCard = (food) => {
        const card = document.createElement("article");
        const location = getLocation(food);
        const history = food.history || food.description || "Cerita kuliner belum tersedia.";
        card.className = "food-card";
        card.dataset.search = `${food.name} ${location} ${history}`.toLocaleLowerCase("id");

        const imageWrapper = document.createElement("div");
        imageWrapper.className = "food-image";
        const image = document.createElement("img");
        const imageIndex = foodImageIndexes.get(food.id) || 0;
        image.src = food.image_url || knownFoodImages.get(food.name.toLocaleLowerCase("id")) ||
            `https://images.unsplash.com/${foodImageIds[imageIndex % foodImageIds.length]}?auto=format&fit=crop&w=800&q=85`;
        image.alt = food.name;
        image.loading = "lazy";
        imageWrapper.append(image);

        const category = getCategory(food);
        if (category) {
            const label = document.createElement("span");
            label.className = "food-label";
            label.textContent = category;
            imageWrapper.append(label);
        }

        const details = document.createElement("div");
        details.className = "food-details";
        const meta = document.createElement("div");
        meta.className = "food-meta";
        meta.textContent = location ? `📍 ${location}` : "Kuliner khas Jawa";
        const title = document.createElement("h3");
        title.textContent = food.name;
        const historyCopy = document.createElement("p");
        historyCopy.className = "history-copy";
        historyCopy.textContent = history;
        const link = document.createElement("a");
        link.className = "recipe-link";
        link.href = `cerita.html?hidangan=${encodeURIComponent(food.id)}`;
        link.append("Baca Cerita ");
        const arrow = document.createElement("span");
        arrow.setAttribute("aria-hidden", "true");
        arrow.textContent = "→";
        link.append(arrow);

        details.append(meta, title, historyCopy, link);
        card.append(imageWrapper, details);
        return card;
    };

    const getVisibleFoods = () => activeCategory === "Semua"
        ? foods
        : foods.filter((food) => getCategory(food).toLocaleLowerCase("id") === activeCategory.toLocaleLowerCase("id"));

    const renderFoods = () => {
        if (loadError) {
            grid.replaceChildren();
            pagination.hidden = true;
            emptyState.textContent = "Data belum bisa dimuat. Pastikan Laragon dan backend Laravel sedang berjalan.";
            emptyState.style.display = "block";
            return;
        }
        const visibleFoods = getVisibleFoods();
        const pageCount = Math.ceil(visibleFoods.length / pageSize);
        currentPage = Math.min(currentPage, Math.max(pageCount, 1));
        const pageFoods = visibleFoods.slice((currentPage - 1) * pageSize, currentPage * pageSize);
        grid.replaceChildren(...pageFoods.map(createCard));
        emptyState.textContent = visibleFoods.length
            ? ""
            : `Belum ada data untuk kategori ${activeCategory.toLocaleLowerCase("id")}.`;
        emptyState.style.display = visibleFoods.length === 0 ? "block" : "none";
        pagination.hidden = pageCount <= 1;
        pageStatus.textContent = `Halaman ${currentPage} dari ${Math.max(pageCount, 1)}`;
        previousButton.disabled = currentPage <= 1;
        nextButton.disabled = currentPage >= pageCount;
    };

    const applyRegionSearch = () => {
        const query = regionSearch.value.trim().toLocaleLowerCase("id");
        const cards = [...regionsGrid.querySelectorAll(".region-card")];
        let visibleCount = 0;
        cards.forEach((card) => {
            const matches = card.textContent.toLocaleLowerCase("id").includes(query);
            card.hidden = !matches;
            visibleCount += Number(matches);
        });
        emptyRegions.style.display = visibleCount === 0 ? "block" : "none";
        if (regionStatus.dataset.source === "database") {
            regionStatus.textContent = `${visibleCount} daerah ditampilkan`;
        }
    };

    const renderRegions = () => {
        const regions = new Map();
        foods.forEach((food) => {
            const district = food.location?.district;
            if (!district) return;
            const province = food.location?.province || "Pulau Jawa";
            const region = regions.get(district) || { name: district, province, foods: [] };
            region.foods.push(food.name);
            regions.set(district, region);
        });

        const entries = [...regions.values()].sort((first, second) => first.name.localeCompare(second.name, "id"));
        if (!entries.length) return;

        regionsGrid.replaceChildren(...entries.map((region, index) => {
            const link = document.createElement("a");
            link.className = "region-card region-dynamic";
            link.href = `pencarian.html?kota=${encodeURIComponent(region.name)}`;
            link.setAttribute("aria-label", `Lihat ${region.foods.length} kuliner dari ${region.name}, ${region.province}`);

            const image = document.createElement("img");
            image.className = "region-photo";
            image.src = `https://images.unsplash.com/${regionImageIds[index % regionImageIds.length]}?auto=format&fit=crop&w=700&q=80`;
            image.alt = "";
            image.loading = "lazy";

            const content = document.createElement("div");
            const province = document.createElement("span");
            province.textContent = region.province;
            const title = document.createElement("h3");
            title.textContent = region.name;
            const count = document.createElement("p");
            count.textContent = `${region.foods.length} kuliner tersedia`;
            content.append(province, title, count);
            link.append(image, content);
            return link;
        }));

        regionStatus.dataset.source = "database";
        regionStatus.textContent = `${entries.length} daerah ditemukan dari data kuliner.`;
        applyRegionSearch();
    };

    const loadCatalog = async () => {
        const firstPage = await JavaneseBitesApi.getKuliners({ per_page: 50 });
        const lastPage = firstPage.meta?.last_page || 1;
        const remainingPages = await Promise.all(
            Array.from({ length: Math.max(lastPage - 1, 0) }, (_, index) =>
                JavaneseBitesApi.getKuliners({ per_page: 50, page: index + 2 })
            )
        );
        return [firstPage, ...remainingPages].flatMap((page) => page.data || []);
    };

    categoryButtons.forEach((button) => {
        button.addEventListener("click", () => {
            activeCategory = button.dataset.foodCategory;
            currentPage = 1;
            categoryButtons.forEach((item) => {
                const isActive = item === button;
                item.classList.toggle("active", isActive);
                item.setAttribute("aria-pressed", String(isActive));
            });
            renderFoods();
        });
    });

    regionSearch.addEventListener("input", applyRegionSearch);
    document.querySelector("#region-search-form").addEventListener("submit", (event) => {
        event.preventDefault();
        applyRegionSearch();
    });
    previousButton.addEventListener("click", () => {
        currentPage -= 1;
        renderFoods();
    });
    nextButton.addEventListener("click", () => {
        currentPage += 1;
        renderFoods();
    });

    loadCatalog().then((catalog) => {
        foods = catalog;
        foodImageIndexes = new Map(foods.map((food, index) => [food.id, index]));
        renderRegions();
        renderFoods();
    }).catch(() => {
        loadError = true;
        renderFoods();
        regionStatus.dataset.source = "fallback";
        regionStatus.textContent = "Daftar daerah pilihan tersedia; data lengkap memerlukan koneksi backend.";
    });
})();
