(() => {
    const page = document.body.dataset.page;
    const imageIds = [
        "photo-1596402184320-417e7178b2cd",
        "photo-1504674900247-0877df9cc836",
        "photo-1540189549336-e6e99c3679fe",
        "photo-1512621776951-a57141f2eefd",
        "photo-1547592180-85f173990554",
        "photo-1512058564366-18510be2db19",
        "photo-1544025162-d76694265947",
        "photo-1529042410759-befb1204b468"
    ];

    const getLocation = (food) => [food.location?.district, food.location?.province].filter(Boolean).join(", ");
    const createFoodCard = (food, index) => {
        const card = document.createElement("article");
        card.className = "food-card";
        const imageWrapper = document.createElement("div");
        imageWrapper.className = "food-image";
        const image = document.createElement("img");
        image.src = food.image_url || `https://images.unsplash.com/${imageIds[index % imageIds.length]}?auto=format&fit=crop&w=800&q=85`;
        image.alt = food.name;
        image.loading = "lazy";
        const label = document.createElement("span");
        label.className = "food-label";
        label.textContent = JavaneseBitesApi.getDisplayCategory(food);
        imageWrapper.append(image, label);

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

    const initializeRegions = () => {
        const groupContainer = document.querySelector("#region-groups");
        const searchInput = document.querySelector("#region-search");
        const provinceSelect = document.querySelector("#province-select");
        const regionSelect = document.querySelector("#region-select");
        const status = document.querySelector("#region-status");
        let allRegions = [];
        let provinces = [];

        const updateRegionOptions = () => {
            const selectedProvince = provinceSelect.value;
            const province = provinces.find((item) => String(item.id) === selectedProvince);
            const regions = allRegions.filter((region) =>
                !selectedProvince || String(region.province_id) === selectedProvince
            );
            const placeholder = document.createElement("option");
            placeholder.value = "";
            placeholder.textContent = province
                ? `Semua kota/kabupaten di ${province.name}`
                : "Semua kota/kabupaten";
            regionSelect.replaceChildren(placeholder, ...regions.map((region) => {
                const option = document.createElement("option");
                option.value = region.id;
                option.textContent = `${region.type || "Daerah"} ${region.name}`;
                return option;
            }));
        };

        const render = () => {
            const query = searchInput.value.trim().toLocaleLowerCase("id");
            const selectedProvince = provinceSelect.value;
            const selectedRegion = regionSelect.value;
            const regions = allRegions.filter((region) => {
                const searchText = `${region.name} ${region.type || ""} ${region.province || ""}`.toLocaleLowerCase("id");
                return searchText.includes(query) &&
                    (!selectedProvince || String(region.province_id) === selectedProvince) &&
                    (!selectedRegion || String(region.id) === selectedRegion);
            });
            const groups = provinces.map((province) => [
                province.name,
                regions.filter((region) => String(region.province_id) === String(province.id))
            ]).filter(([, items]) => items.length);
            groupContainer.replaceChildren(...groups.map(([provinceName, items]) => {
                const section = document.createElement("section");
                section.className = "province-block";
                const heading = document.createElement("h2");
                heading.textContent = provinceName;
                const grid = document.createElement("div");
                grid.className = "area-grid";
                grid.append(...items.map((region, index) => {
                    const link = document.createElement("a");
                    link.className = "area-card";
                    link.href = `pencarian.html?kota=${encodeURIComponent(region.name)}`;
                    link.style.backgroundImage = `url("https://images.unsplash.com/${imageIds[(index + region.id) % imageIds.length]}?auto=format&fit=crop&w=800&q=80")`;
                    const type = document.createElement("span");
                    type.textContent = region.type || "Daerah";
                    const title = document.createElement("h3");
                    title.textContent = region.name;
                    const kuliners = region.kuliners || [];
                    link.append(type, title);

                    if (kuliners.length) {
                        const count = document.createElement("p");
                        count.textContent = `${region.culinary_count} kuliner tersedia`;
                        const list = document.createElement("ul");
                        list.className = "area-food-list";
                        list.setAttribute("aria-label", `Daftar kuliner ${region.name}`);
                        list.append(...kuliners.map((kuliner) => {
                            const item = document.createElement("li");
                            item.textContent = kuliner.name;
                            return item;
                        }));
                        link.append(count, list);
                    } else {
                        const empty = document.createElement("p");
                        empty.className = "area-food-empty";
                        empty.textContent = "Belum ada data kuliner";
                        link.append(empty);
                    }

                    return link;
                }));
                section.append(heading, grid);
                return section;
            }));
            status.textContent = `${regions.length} kota/kabupaten ditampilkan dari ${provinces.length} provinsi.`;
            if (!regions.length) status.textContent = "Tidak ada daerah yang cocok dengan pencarian.";
        };

        Promise.all([JavaneseBitesApi.getRegions(), JavaneseBitesApi.getProvinces()]).then(([regionResult, provinceResult]) => {
            const provinceOrder = ["Jawa Timur", "Jawa Tengah", "Jawa Barat"];
            const provinceByName = new Map((provinceResult.data || []).map((province) => [province.name, province]));
            provinces = provinceOrder.map((name) => provinceByName.get(name)).filter(Boolean);

            if (provinces.length !== provinceOrder.length) {
                status.textContent = "Data provinsi belum lengkap. Jalankan php artisan db:seed --class=JavaProvinceDirectorySeeder.";
                return;
            }

            const provinceIds = new Set(provinces.map((province) => String(province.id)));
            const uniqueRegions = new Map();
            (regionResult.data || []).forEach((region) => {
                if (!provinceIds.has(String(region.province_id))) return;
                const key = `${region.province_id || ""}|${region.type || ""}|${region.name.toLocaleLowerCase("id")}`;
                const existing = uniqueRegions.get(key);
                if (!existing || region.culinary_count > existing.culinary_count) {
                    uniqueRegions.set(key, region);
                }
            });
            allRegions = [...uniqueRegions.values()];
            provinces.forEach((province) => {
                const option = document.createElement("option");
                option.value = province.id;
                option.textContent = province.name;
                provinceSelect.append(option);
            });
            updateRegionOptions();
            render();
        }).catch((error) => {
            status.textContent = `Daftar daerah belum dapat dimuat: ${error.message}`;
        });

        searchInput.addEventListener("input", render);
        provinceSelect.addEventListener("change", () => {
            updateRegionOptions();
            render();
        });
        regionSelect.addEventListener("change", render);
    };

    const initializeCulinary = () => {
        const grid = document.querySelector("#culinary-grid");
        const emptyState = document.querySelector("#culinary-empty");
        const status = document.querySelector("#culinary-status");
        const searchInput = document.querySelector("#culinary-search");
        const regionSelect = document.querySelector("#culinary-region");
        const provinceSelect = document.querySelector("#culinary-province");
        const categoryButtons = [...document.querySelectorAll("[data-category]")];
        const query = new URLSearchParams(window.location.search).get("q") || "";
        let foods = [];
        let regions = [];
        let provinces = [];
        let activeCategory = "Semua";

        searchInput.value = query;

        const render = () => {
            const searchTerm = searchInput.value.trim().toLocaleLowerCase("id");
            const selectedRegion = regionSelect.value;
            const selectedProvince = provinceSelect.value;
            const filtered = foods.filter((food) => {
                const category = JavaneseBitesApi.getDisplayCategory(food);
                const foodRegion = food.location?.district || "";
                const foodProvince = food.location?.province || "";
                const searchable = `${food.name} ${food.description || ""} ${food.history || ""} ${foodRegion} ${foodProvince} ${food.recipe?.ingredients || ""}`.toLocaleLowerCase("id");
                return (activeCategory === "Semua" || category.toLocaleLowerCase("id") === activeCategory.toLocaleLowerCase("id")) &&
                    (!searchTerm || searchable.includes(searchTerm)) &&
                    (!selectedRegion || foodRegion === selectedRegion) &&
                    (!selectedProvince || foodProvince === selectedProvince);
            });
            grid.replaceChildren(...filtered.map(createFoodCard));
            status.textContent = `${filtered.length} kuliner ditampilkan dari database.`;
            emptyState.hidden = filtered.length > 0;
        };

        const loadAllFoods = async () => {
            const first = await JavaneseBitesApi.getKuliners({ per_page: 50 });
            const lastPage = first.meta?.last_page || 1;
            const rest = await Promise.all(Array.from({ length: lastPage - 1 }, (_, index) =>
                JavaneseBitesApi.getKuliners({ per_page: 50, page: index + 2 })
            ));
            return [first, ...rest].flatMap((response) => response.data || []);
        };

        Promise.all([loadAllFoods(), JavaneseBitesApi.getRegions(), JavaneseBitesApi.getProvinces()]).then((results) => {
            foods = results[0];
            const uniqueRegions = new Map();
            (results[1].data || []).forEach((region) => {
                const key = `${region.province_id || ""}|${region.name.toLocaleLowerCase("id")}`;
                const existing = uniqueRegions.get(key);
                if (!existing || region.culinary_count > existing.culinary_count) {
                    uniqueRegions.set(key, region);
                }
            });
            regions = [...uniqueRegions.values()];
            provinces = results[2].data || [];
            regions.forEach((region) => {
                const option = document.createElement("option");
                option.value = region.name;
                option.textContent = region.name;
                regionSelect.append(option);
            });
            provinces.forEach((province) => {
                const option = document.createElement("option");
                option.value = province.name;
                option.textContent = province.name;
                provinceSelect.append(option);
            });
            render();
        }).catch((error) => {
            status.textContent = `Data kuliner belum dapat dimuat: ${error.message}`;
            emptyState.hidden = false;
        });

        [searchInput, regionSelect, provinceSelect].forEach((control) => {
            control.addEventListener(control === searchInput ? "input" : "change", render);
        });
        categoryButtons.forEach((button) => {
            button.addEventListener("click", () => {
                activeCategory = button.dataset.category;
                categoryButtons.forEach((item) => {
                    const active = item === button;
                    item.classList.toggle("active", active);
                    item.setAttribute("aria-pressed", String(active));
                });
                render();
            });
        });
    };

    if (page === "regions") initializeRegions();
    if (page === "culinary") initializeCulinary();
})();
