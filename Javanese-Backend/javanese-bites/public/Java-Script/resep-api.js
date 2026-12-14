    (() => {
        const fallbackRecipeImage = "https://images.unsplash.com/photo-1567337710282-00832b415979?auto=format&fit=crop&w=1100&q=85";
        const params = new URLSearchParams(window.location.search);
        const reference = params.get("hidangan");
        if (!reference) return;

        const content = document.querySelector("#recipe-content");
        const notFound = document.querySelector("#not-found");
        content.hidden = false;
        notFound.style.display = "none";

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

        const loadRecipe = /^\d+$/.test(reference)
            ? JavaneseBitesApi.getKuliner(reference)
            : JavaneseBitesApi.getKulinerBySlug(reference);

        loadRecipe.then(({ data: food }) => {
            const location = [
                food.location?.district,
                food.location?.province
            ].filter(Boolean).join(", ");
            const recipe = food.recipe || {};
            const title = document.querySelector("#recipe-title");
            const recipeSummary = document.querySelector("#recipe-summary");

            title.textContent = food.name;
            document.title = `${food.name} — Resep Javanese Bites`;
            document.querySelector("#recipe-location").textContent = location ? `📍 ${location}` : "";
            document.querySelector("#recipe-back-link").href = `cerita.html?hidangan=${encodeURIComponent(food.id)}`;
            const image = document.querySelector("#recipe-image");
            image.src = food.image_url || fallbackRecipeImage;
            image.alt = food.name;
            const details = [
                recipe.prep_minutes !== null && recipe.prep_minutes !== undefined ? `Persiapan ${recipe.prep_minutes} menit` : "",
                recipe.cook_minutes !== null && recipe.cook_minutes !== undefined ? `Memasak ${recipe.cook_minutes} menit` : "",
                recipe.servings ? `${recipe.servings} porsi` : ""
            ].filter(Boolean);
            recipeSummary.textContent = details.join(" · ");
            recipeSummary.hidden = details.length === 0;
            renderList(document.querySelector("#recipe-ingredients"), recipe.ingredients, "Bahan belum tersedia.");
            renderList(document.querySelector("#recipe-steps"), recipe.steps, "Cara pembuatan belum tersedia.");
        }).catch(() => {
            content.hidden = true;
            notFound.style.display = "block";
            notFound.querySelector("p").textContent = "Hidangan tidak ditemukan atau data belum bisa dimuat. Pastikan koneksi backend tersedia.";
        });
    })();
