document.addEventListener(
    "DOMContentLoaded",
    async function () {

        const chefList =
            document.getElementById("chef-list");

        const prevButton =
            document.getElementById("chef-prev");

        const nextButton =
            document.getElementById("chef-next");

        const chefCounter =
            document.getElementById("chef-counter");


        /* ==================================
           UPDATE TOMBOL SLIDER
        ================================== */

        function updateSlider() {

            const maxScroll =
                chefList.scrollWidth -
                chefList.clientWidth;

            prevButton.disabled =
                chefList.scrollLeft <= 2;

            nextButton.disabled =
                maxScroll <= 2 ||
                chefList.scrollLeft >= maxScroll - 2;

        }


        /* ==================================
           GESER KARTU CHEF
        ================================== */

        function slideChef(direction) {

            const card =
                chefList.querySelector(".chef-card");

            if (!card) return;

            const gap = 25;

            const distance =
                card.getBoundingClientRect().width + gap;

            chefList.scrollBy({
                left: distance * direction,
                behavior: "smooth"
            });

        }


        prevButton.addEventListener(
            "click",
            function () {
                slideChef(-1);
            }
        );

        nextButton.addEventListener(
            "click",
            function () {
                slideChef(1);
            }
        );

        chefList.addEventListener(
            "scroll",
            updateSlider
        );

        window.addEventListener(
            "resize",
            updateSlider
        );


        /* ==================================
           MEMBUAT DETAIL CHEF
        ================================== */

        function createDetail(icon, label, value) {

            const detail =
                document.createElement("div");

            detail.className = "chef-detail";


            const detailIcon =
                document.createElement("span");

            detailIcon.className =
                "chef-detail-icon";

            detailIcon.textContent = icon;


            const detailText =
                document.createElement("span");


            const strong =
                document.createElement("strong");

            strong.textContent = label + ": ";


            detailText.appendChild(strong);

            detailText.appendChild(
                document.createTextNode(
                    value ?? "-"
                )
            );


            detail.append(
                detailIcon,
                detailText
            );

            return detail;

        }


        /* ==================================
           FOTO CADANGAN
        ================================== */

        function createFallback() {

            const fallback =
                document.createElement("div");

            fallback.className =
                "chef-avatar-fallback";

            fallback.textContent = "👨‍🍳";

            return fallback;

        }


        /* ==================================
           AMBIL DATA CHEF DARI LARAVEL
        ================================== */

        try {

            const response =
                await JavaneseBitesApi.getChefs();


            if (
                !response ||
                !response.success ||
                !Array.isArray(response.data) ||
                response.data.length === 0
            ) {

                chefList.innerHTML = `
                    <div class="chef-empty">
                        <h2>Belum Ada Chef</h2>

                        <p>
                            Informasi chef belum tersedia.
                        </p>
                    </div>
                `;

                chefCounter.textContent = "0 Chef";

                return;

            }


            /* ==================================
               URUTAN 7 CHEF
            ================================== */

            const chefOrder = [

                "Aksa Dirgantara",
                "Elvano Adikara",
                "Arsen Maheswara",
                "Rayyan Alistair",
                "Naura Alesha",
                "Aleena Maharani",
                "Senja Kirana"

            ];


            const chefs = [...response.data].sort(
                (a, b) => {

                    const indexA =
                        chefOrder.indexOf(a.name);

                    const indexB =
                        chefOrder.indexOf(b.name);


                    if (
                        indexA === -1 &&
                        indexB === -1
                    ) {
                        return 0;
                    }

                    if (indexA === -1) return 1;

                    if (indexB === -1) return -1;

                    return indexA - indexB;

                }
            );


            const totalChef = chefs.length;

            chefList.innerHTML = "";


            /* ==================================
               TAMPILKAN SEMUA CHEF
            ================================== */

            chefs.forEach(function (chef) {

                const card =
                    document.createElement("article");

                card.className = "chef-card";


                /* FOTO CHEF */

                const photoWrapper =
                    document.createElement("div");

                photoWrapper.className =
                    "chef-photo-wrapper";


                if (chef.photo_url) {

                    const photo =
                        document.createElement("img");

                    photo.className =
                        "chef-avatar";

                    photo.src =
                        chef.photo_url;

                    photo.alt =
                        "Chef " + chef.name;

                    photo.loading = "lazy";


                    photo.onerror = function () {

                        photo.replaceWith(
                            createFallback()
                        );

                    };


                    photoWrapper.appendChild(photo);

                } else {

                    photoWrapper.appendChild(
                        createFallback()
                    );

                }


                /* NAMA CHEF */

                const name =
                    document.createElement("h3");

                name.textContent =
                    "Chef " + chef.name;


                /* PEMBATAS */

                const divider =
                    document.createElement("div");

                divider.className =
                    "chef-divider";


                /* BIOGRAFI */

                const bio =
                    document.createElement("p");

                bio.className =
                    "chef-bio";

                bio.textContent =
                    chef.bio ||
                    "Chef Javanese Bites yang memiliki pengalaman dalam dunia kuliner.";


                /* DETAIL CHEF */

                const details =
                    document.createElement("div");

                details.className =
                    "chef-details";


                details.append(

                    createDetail(
                        "✦",
                        "Keahlian",
                        chef.expertise
                    ),

                    createDetail(
                        "▦",
                        "Pengalaman",
                        chef.experience_years + " tahun"
                    ),

                    createDetail(
                        "★",
                        "Spesialisasi",
                        chef.specialization
                    )

                );

                const profileLink =
                    document.createElement("a");

                profileLink.className =
                    "chef-profile-link";

                profileLink.href =
                    "chef-detail.html?id=" +
                    encodeURIComponent(chef.id);

                profileLink.textContent =
                    "Lihat profil chef";


                /* GABUNGKAN KARTU */

                card.append(
                    photoWrapper,
                    name,
                    divider,
                    bio,
                    details,
                    profileLink
                );


                chefList.appendChild(card);

            });


            /* ==================================
               COUNTER CHEF
            ================================== */

            chefCounter.textContent =
                "Menampilkan " +
                totalChef +
                " Chef Javanese Bites";


            /* ==================================
               UPDATE SLIDER
            ================================== */

            requestAnimationFrame(function () {
                updateSlider();
            });


        } catch (error) {

            console.error(
                "Gagal mengambil data chef:",
                error
            );


            chefList.innerHTML = `
                <div class="chef-empty">

                    <h2>
                        Data Chef Tidak Dapat Dimuat
                    </h2>

                    <p>
                        Periksa koneksi server Laravel
                        dan API chef kamu.
                    </p>

                </div>
            `;


            chefCounter.textContent =
                "Gagal memuat data chef";

        }

    }

);
