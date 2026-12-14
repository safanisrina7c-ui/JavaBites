document.addEventListener("DOMContentLoaded", async function () {
    const detail = document.getElementById("chef-detail");
    const chefId = new URLSearchParams(window.location.search).get("id");

    function showMessage(title, message) {
        const container = document.createElement("div");
        container.className = "chef-detail-loading";

        const heading = document.createElement("h1");
        heading.textContent = title;

        const paragraph = document.createElement("p");
        paragraph.textContent = message;

        container.append(heading, paragraph);
        detail.replaceChildren(container);
    }

    function addText(parent, tagName, className, text) {
        const element = document.createElement(tagName);
        element.className = className;
        element.textContent = text;
        parent.appendChild(element);
        return element;
    }

    function addFact(list, label, value) {
        const item = document.createElement("li");
        const labelElement = document.createElement("strong");
        labelElement.textContent = label + ": ";
        item.append(labelElement, document.createTextNode(value || "-"));
        list.appendChild(item);
    }

    function createFallbackPhoto() {
        const fallback = document.createElement("div");
        fallback.className = "chef-detail-photo-fallback";
        fallback.textContent = "👨‍🍳";
        return fallback;
    }

    if (!chefId || !/^\d+$/.test(chefId)) {
        showMessage("Profil chef tidak ditemukan", "Silakan pilih chef dari halaman daftar chef.");
        return;
    }

    try {
        const response = await JavaneseBitesApi.getChefs();
        const chef = response?.success && Array.isArray(response.data)
            ? response.data.find((item) => String(item.id) === chefId)
            : null;

        if (!chef) {
            showMessage("Profil chef tidak ditemukan", "Chef ini tidak tersedia atau sudah tidak aktif.");
            return;
        }

        detail.replaceChildren();

        const profile = document.createElement("div");
        profile.className = "chef-detail-profile";

        const photo = chef.photo_url
            ? document.createElement("img")
            : createFallbackPhoto();

        if (photo.tagName === "IMG") {
            photo.className = "chef-detail-photo";
            photo.src = chef.photo_url;
            photo.alt = "Foto Chef " + chef.name;
            photo.onerror = function () {
                photo.replaceWith(createFallbackPhoto());
            };
        }

        const name = addText(profile, "h1", "chef-detail-name", "Chef " + chef.name);
        name.id = "chef-name";
        profile.insertBefore(photo, name);

        const bio = addText(
            profile,
            "p",
            "chef-detail-bio",
            chef.bio || "Chef Javanese Bites yang berpengalaman di bidang kuliner."
        );

        const facts = document.createElement("ul");
        facts.className = "chef-detail-facts";
        addFact(facts, "Keahlian", chef.expertise);
        addFact(
            facts,
            "Pengalaman",
            chef.experience_years === null || chef.experience_years === undefined
                ? "-"
                : chef.experience_years + " tahun"
        );
        addFact(facts, "Spesialisasi", chef.specialization);
        profile.append(bio, facts);

        const information = document.createElement("div");
        information.className = "chef-detail-information";
        addText(information, "h2", "", "Tentang Chef");
        addText(
            information,
            "p",
            "chef-detail-description",
            chef.description || "Deskripsi chef belum tersedia."
        );

        const dishesSection = document.createElement("section");
        dishesSection.className = "chef-detail-dishes";
        addText(dishesSection, "h2", "", "Masakan Unggulan");

        const dishes = Array.isArray(chef.featured_dishes)
            ? chef.featured_dishes
            : typeof chef.featured_dishes === "string"
                ? chef.featured_dishes.split(/\r?\n/).map((dish) => dish.trim()).filter(Boolean)
                : [];

        if (dishes.length) {
            const dishList = document.createElement("ul");
            dishes.forEach((dish) => {
                const item = document.createElement("li");
                item.textContent = dish;
                dishList.appendChild(item);
            });
            dishesSection.appendChild(dishList);
        } else {
            addText(dishesSection, "p", "chef-detail-empty", "Masakan unggulan belum tersedia.");
        }

        detail.append(profile, information, dishesSection);
        document.title = "Chef " + chef.name + " - Javanese Bites";
    } catch (error) {
        console.error("Gagal mengambil profil chef:", error);
        showMessage(
            "Profil chef tidak dapat dimuat",
            "Periksa koneksi server Laravel dan coba muat ulang halaman."
        );
    }
});
