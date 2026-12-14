(() => {
    const slider = document.querySelector("#home-food-grid");

    if (!slider) return;

    const createSlider = () => {
        // Ambil kartu kuliner yang dibuat oleh home.js
        const cards = [...slider.querySelectorAll(":scope > .food-card")];

        if (!cards.length) return;

        // Hindari membuat carousel berulang kali
        if (slider.querySelector(".food-slider-track")) return;

        // Buat wadah animasi
        const track = document.createElement("div");
        track.className = "food-slider-track";

        // Kelompok kartu pertama
        const firstGroup = document.createElement("div");
        firstGroup.className = "food-slider-group";

        cards.forEach((card) => {
            firstGroup.appendChild(card);
        });

        // Kelompok kedua adalah salinan kelompok pertama
        const secondGroup = document.createElement("div");
        secondGroup.className = "food-slider-group";
        secondGroup.setAttribute("aria-hidden", "true");

        cards.forEach((card) => {
            const clone = card.cloneNode(true);
            clone.querySelectorAll("a").forEach((link) => {
                link.setAttribute("tabindex", "-1");
            });
            secondGroup.appendChild(clone);
        });

        track.append(firstGroup, secondGroup);
        slider.replaceChildren(track);
    };

    // Tunggu sampai data kuliner dari API selesai dimuat
    const observer = new MutationObserver(() => {
        if (slider.querySelector(":scope > .food-card")) {
            createSlider();
            observer.disconnect();
        }
    });

    observer.observe(slider, {
        childList: true,
        subtree: false
    });

    // Jika kartu sudah tersedia saat script dijalankan
    createSlider();
})();
