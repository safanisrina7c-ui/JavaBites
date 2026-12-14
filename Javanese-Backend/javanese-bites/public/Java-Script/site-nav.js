(() => {
    const menuToggle = document.querySelector(".menu-toggle");
    const utilityMenu = document.querySelector("#utility-menu");
    const profileTrigger = document.querySelector("#profile-trigger");

    if (menuToggle && utilityMenu) {
        const closeUtilityMenu = () => {
            utilityMenu.hidden = true;
            menuToggle.setAttribute("aria-expanded", "false");
            menuToggle.setAttribute("aria-label", "Buka menu lainnya");
        };

        menuToggle.addEventListener("click", () => {
            utilityMenu.hidden = !utilityMenu.hidden;
            const isOpen = !utilityMenu.hidden;
            menuToggle.setAttribute("aria-expanded", String(isOpen));
            menuToggle.setAttribute("aria-label", isOpen ? "Tutup menu lainnya" : "Buka menu lainnya");
        });

        utilityMenu.addEventListener("click", (event) => {
            if (event.target.closest("a")) {
                closeUtilityMenu();
            }
        });

        document.addEventListener("click", (event) => {
            if (!utilityMenu.hidden && !utilityMenu.contains(event.target) && !menuToggle.contains(event.target)) {
                closeUtilityMenu();
            }
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && !utilityMenu.hidden) {
                closeUtilityMenu();
                menuToggle.focus();
            }
        });
    }

    if (profileTrigger) profileTrigger.href = "http://127.0.0.1:8000/user/login";
})();
