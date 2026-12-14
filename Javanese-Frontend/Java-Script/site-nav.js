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

    if (profileTrigger) {
        const session = window.JavaneseBitesApi?.getAuthSession();

        if (session?.role === "admin") {
            profileTrigger.href = "admin.html";
            profileTrigger.querySelector("#profile-label").textContent = "Admin";
        } else if (session?.role === "user") {
            profileTrigger.href = "profile.html";
            profileTrigger.querySelector("#profile-label").textContent =
                session.user?.name || "Profil";
        } else {
            profileTrigger.href = "login.html";
        }
    }
})();
