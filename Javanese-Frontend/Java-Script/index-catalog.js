(() => {
    "use strict";

    const foodGrid = document.querySelector("#food-grid");
    const emptyState = document.querySelector("#empty-state");
    const pagination = document.querySelector("#food-pagination");
    const pageStatus = document.querySelector("#food-page-status");
    const previousButton = document.querySelector("#previous-food-page");
    const nextButton = document.querySelector("#next-food-page");

    const categoryButtons = [
        ...document.querySelectorAll("[data-food-category]")
    ];

    const regionsGrid = document.querySelector("#regions-grid");
    const regionSearch = document.querySelector("#region-search");
    const regionStatus = document.querySelector("#region-status");
    const emptyRegions = document.querySelector("#empty-regions");

    // Pastikan script hanya berjalan pada halaman yang memiliki elemennya.
    if (!foodGrid || !regionsGrid || !window.JavaneseBitesApi) {
        return;
    }

    const PAGE_SIZE = 6;
    const API_ORIGIN = "http://127.0.0.1:8000";

    let foods = [];
    let regions = [];
    let currentPage = 1;
    let activeCategory = "Semua";
    let isLoading = false;

    const normalize = (value) =>
        String(value || "").toLocaleLowerCase("id").trim();

    const getCategory = (food) =>
        JavaneseBitesApi.getDisplayCategory(food) || "Lainnya";

    const getRegionName = (food) =>
        food.location?.district || "Daerah belum tersedia";

    const getProvinceName = (food) =>
        food.location?.province || "Pulau Jawa";

    function getImageUrl(path) {
        if (!path) {
            return "";
        }

        if (/^https?:\/\//i.test(path)) {
            return path;
        }

        return `${API_ORIGIN}/${String(path).replace(/^\/+/, "")}`
            .replace(/ /g, "%20");
    }

    function createImage(path, alt, className) {
        const image = document.createElement("img");

        image.className = className;
        image.alt = alt;
        image.loading = "lazy";

        const imageUrl = getImageUrl(path);

        if (imageUrl) {
            image.src = imageUrl;
            image.addEventListener("error", () => {
                image.style.display = "none";
            }, { once: true });
        } else {
            image.style.display = "none";
        }

        return image;
    }

    function createFoodCard(food, index) {
        const card = document.createElement("article");
        card.className = "food-card";
        card.style.setProperty("--card-index", index);

        const imageWrapper = document.createElement("div");
        imageWrapper.className = "food-image";

        const image = createImage(
            food.image_url || food.foto,
            food.name || "Kuliner Jawa",
            "food-photo"
        );

        imageWrapper.appendChild(image);

        const category = document.createElement("span");
        category.className = "food-label";
        category.textContent = getCategory(food);

        imageWrapper.appendChild(category);

        const details = document.createElement("div");
        details.className = "food-details";

        const location = document.createElement("div");
        location.className = "food-meta";
        location.textContent = `📍 ${getRegionName(food)}, ${getProvinceName(food)}`;

        const title = document.createElement("h3");
        title.textContent = food.name || "Kuliner Jawa";

        const description = document.createElement("p");
        description.className = "history-copy";
        description.textContent =
            food.description || "Cerita kuliner ini segera hadir.";

        const link = document.createElement("a");
        link.className = "recipe-link";
        link.href = `cerita.html?hidangan=${encodeURIComponent(food.id)}`;
        link.textContent = "Baca Cerita →";

        details.append(location, title, description, link);
        card.append(imageWrapper, details);

        return card;
    }

    function getFilteredFoods() {
        if (activeCategory === "Semua") {
            return foods;
        }

        return foods.filter((food) =>
            normalize(getCategory(food)) === normalize(activeCategory)
        );
    }

    function renderFoods() {
        const filteredFoods = getFilteredFoods();
        const totalPages = Math.ceil(filteredFoods.length / PAGE_SIZE);

        currentPage = Math.min(
            currentPage,
            Math.max(totalPages, 1)
        );

        const start = (currentPage - 1) * PAGE_SIZE;
        const pageFoods = filteredFoods.slice(start, start + PAGE_SIZE);

        foodGrid.replaceChildren(
            ...pageFoods.map((food, index) => createFoodCard(food, index))
        );

        const hasFoods = filteredFoods.length > 0;

        emptyState.hidden = hasFoods;

        if (!hasFoods) {
            emptyState.textContent =
                `Belum ada kuliner dalam kategori ${activeCategory}.`;
        }

        if (pagination) {
            pagination.hidden = totalPages <= 1;
        }

        if (pageStatus) {
            pageStatus.textContent =
                `Halaman ${currentPage} dari ${Math.max(totalPages, 1)}`;
        }

        if (previousButton) {
            previousButton.disabled = currentPage <= 1;
        }

        if (nextButton) {
            nextButton.disabled = currentPage >= totalPages;
        }
    }

    function renderRegions() {
        if (!regions.length) {
            regionsGrid.replaceChildren();

            if (emptyRegions) {
                emptyRegions.hidden = false;
                emptyRegions.textContent = "Belum ada data daerah.";
            }

            return;
        }

        const foodCounts = new Map();

        foods.forEach((food) => {
            const district = normalize(getRegionName(food));

            foodCounts.set(
                district,
                (foodCounts.get(district) || 0) + 1
            );
        });

        const sortedRegions = [...regions].sort((a, b) =>
            a.name.localeCompare(b.name, "id")
        );

        const cards = sortedRegions.map((region, index) => {
            const card = document.createElement("a");

            card.className = "region-card region-dynamic";
            card.href =
                `pencarian.html?kota=${encodeURIComponent(region.name)}`;

            const image = createImage(
                region.foto_daerah,
                `Daerah ${region.name}`,
                "region-photo"
            );

            const content = document.createElement("div");

            const province = document.createElement("span");
            province.textContent = region.province || "Pulau Jawa";

            const title = document.createElement("h3");
            title.textContent = region.name;

            const count = document.createElement("p");
            const total = foodCounts.get(normalize(region.name)) || 0;
            count.textContent = `${total} kuliner tersedia`;

            content.append(province, title, count);
            card.append(image, content);

            card.dataset.search =
                normalize(`${region.name} ${region.province}`);

            card.style.setProperty("--card-index", index);

            return card;
        });

        regionsGrid.replaceChildren(...cards);

        if (regionStatus) {
            regionStatus.textContent =
                `${regions.length} daerah berhasil dimuat.`;
            regionStatus.dataset.source = "database";
        }

        filterRegions();
    }

    function filterRegions() {
        const keyword = normalize(regionSearch?.value);
        const cards = [...regionsGrid.querySelectorAll(".region-card")];

        let visibleCount = 0;

        cards.forEach((card) => {
            const matches = card.dataset.search.includes(keyword);

            card.hidden = !matches;

            if (matches) {
                visibleCount++;
            }
        });

        if (emptyRegions) {
            emptyRegions.hidden = visibleCount > 0;
            emptyRegions.textContent = "Daerah tidak ditemukan.";
        }

        if (regionStatus) {
            regionStatus.textContent =
                `${visibleCount} daerah ditampilkan.`;
        }
    }

    async function loadData() {
        if (isLoading) return;

        isLoading = true;

        if (regionStatus) {
            regionStatus.textContent = "Memuat data daerah...";
        }

        try {
            const [firstPage, regionResponse] = await Promise.all([
                JavaneseBitesApi.getKuliners({ per_page: 50, page: 1 }),
                JavaneseBitesApi.getRegions()
            ]);

            const lastPage = Number(firstPage.meta?.last_page || 1);

            const remainingPages = await Promise.all(
                Array.from(
                    { length: Math.max(lastPage - 1, 0) },
                    (_, index) =>
                        JavaneseBitesApi.getKuliners({
                            per_page: 50,
                            page: index + 2
                        })
                )
            );

            foods = [
                ...(firstPage.data || []),
                ...remainingPages.flatMap((page) => page.data || [])
            ];

            regions = regionResponse.data || [];

            renderFoods();
            renderRegions();

        } catch (error) {
            console.error("Gagal memuat data Javanese Bites:", error);

            foodGrid.replaceChildren();

            emptyState.hidden = false;
            emptyState.textContent =
                "Data gagal dimuat. Pastikan Laragon dan Laravel sudah berjalan.";

            if (regionStatus) {
                regionStatus.textContent =
                    "Gagal menghubungkan ke database.";
            }

            if (emptyRegions) {
                emptyRegions.hidden = false;
                emptyRegions.textContent =
                    "Data daerah belum dapat dimuat.";
            }

        } finally {
            isLoading = false;
        }
    }

    categoryButtons.forEach((button) => {
        button.addEventListener("click", () => {
            activeCategory = button.dataset.foodCategory || "Semua";
            currentPage = 1;

            categoryButtons.forEach((item) => {
                const active = item === button;

                item.classList.toggle("active", active);
                item.setAttribute("aria-pressed", String(active));
            });

            renderFoods();
        });
    });

    regionSearch?.addEventListener("input", filterRegions);

    document
        .querySelector("#region-search-form")
        ?.addEventListener("submit", (event) => {
            event.preventDefault();
            filterRegions();
        });

    previousButton?.addEventListener("click", () => {
        if (currentPage > 1) {
            currentPage--;
            renderFoods();
        }
    });

    nextButton?.addEventListener("click", () => {
        const totalPages = Math.ceil(
            getFilteredFoods().length / PAGE_SIZE
        );

        if (currentPage < totalPages) {
            currentPage++;
            renderFoods();
        }
    });

    loadData();
})();
