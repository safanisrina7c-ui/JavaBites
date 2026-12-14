    const cities = {
        yogyakarta: {
            name: "Yogyakarta",
            intro: "Temukan kuliner khas Yogyakarta dan sekitarnya. Rekomendasi di halaman ini dipilih berdasarkan asal hidangannya, lengkap dengan cerita singkat dan resep.",
            foods: [
                { name: "Gudeg", key: "gudeg", place: "Yogyakarta", image: "photo-1626082927389-6cd097cdc6ec", history: "Gudeg lekat dengan identitas kuliner Yogyakarta. Nangka muda dimasak lama bersama santan dan bumbu, lalu kerap disajikan dengan nasi, areh, serta krecek." },
                { name: "Sate Klathak", key: "sate-klathak", place: "Bantul, Yogyakarta", image: "photo-1529042410759-befb1204b468", history: "Sate klathak dikenal dari kawasan Jejeran, Bantul. Penggunaan jeruji besi sebagai tusuk dan bumbu sederhana menjadi ciri khas sajian kambing ini." },
                { name: "Ayam Goreng Kalasan", key: "ayam-goreng-kalasan", place: "Kalasan, Sleman", image: "photo-1562960114-5f6b8e3c2b22", history: "Hidangan ayam dari kawasan Kalasan ini dimasak dengan bumbu dan santan sebelum digoreng, menghasilkan rasa gurih dengan sentuhan manis." },
                { name: "Bakpia", key: "bakpia", place: "Yogyakarta", image: "photo-1608198093002-ad4e005484c1", history: "Bakpia berkembang menjadi kudapan dan buah tangan yang lekat dengan Yogyakarta. Kue berbentuk bulat ini memiliki kulit berlapis dengan beragam isian." },
                { name: "Brongkos", key: "brongkos", place: "Yogyakarta", image: "photo-1547592180-85f173990554", history: "Brongkos adalah masakan berkuah santan dan kluwek dalam tradisi kuliner Yogyakarta, dengan isian yang dapat berupa daging, tahu, atau kacang tolo." }
            ]
        },
        surakarta: {
            name: "Surakarta (Solo)",
            intro: "Jelajahi hidangan yang dikenal dari Surakarta. Setiap rekomendasi menampilkan asal dan sejarah singkat kuliner khas Solo.",
            foods: [
                { name: "Nasi Liwet Solo", key: "nasi-liwet-solo", place: "Surakarta", image: "photo-1512058564366-18510be2db19", history: "Nasi liwet Solo dikenal sebagai nasi gurih bersantan yang disajikan bersama sayur labu, suwiran ayam, dan areh." },
                { name: "Selat Solo", key: "selat-solo", place: "Surakarta", image: "photo-1547592180-85f173990554", history: "Selat Solo memadukan daging dan sayuran dengan kuah serta saus bercita rasa manis-gurih, sebuah sajian khas yang tumbuh dalam tradisi kota Solo." },
                { name: "Serabi Notosuman", key: "serabi-notosuman", place: "Surakarta", image: "photo-1563805042-7684c019e1cb", history: "Serabi Notosuman adalah kudapan khas Solo yang dikenal dengan teksturnya lembut dan aroma santan, dimasak di atas wajan kecil." },
                { name: "Timlo Solo", key: "timlo-solo", place: "Surakarta", image: "photo-1547592180-85f173990554", history: "Timlo Solo merupakan sup bening yang disajikan hangat dengan isian seperti ayam, telur, dan sosis Solo." },
                { name: "Tengkleng", key: "tengkleng", place: "Surakarta", image: "photo-1547592180-85f173990554", history: "Tengkleng dikenal sebagai olahan tulang atau daging kambing berkuah rempah yang populer dalam kuliner Solo." }
            ]
        },
        semarang: {
            name: "Semarang",
            intro: "Lihat rekomendasi makanan yang berasal dari Semarang, dari hidangan rebung hingga sajian ikan dan kudapan tradisional.",
            foods: [
                { name: "Lumpia Semarang", key: "lumpia", place: "Semarang", image: "photo-1544025162-d76694265947", history: "Lumpia Semarang tumbuh dari pertemuan tradisi kuliner Tionghoa dan Jawa. Isian rebung menjadi salah satu ciri yang populer." },
                { name: "Tahu Gimbal", key: "tahu-gimbal", place: "Semarang", image: "photo-1547592180-85f173990554", history: "Tahu gimbal memadukan tahu, lontong, sayuran, dan gimbal udang dengan saus kacang petis yang khas Semarang." },
                { name: "Bandeng Presto", key: "bandeng-presto", place: "Semarang", image: "photo-1519708227418-c8fd9a32b7a2", history: "Bandeng presto menjadi salah satu olahan dan oleh-oleh populer Semarang. Ikan dimasak bertekanan hingga durinya lebih lunak." },
                { name: "Wingko Babat", key: "wingko-babat", place: "Semarang", image: "photo-1608198093002-ad4e005484c1", history: "Wingko Babat adalah kue panggang berbahan kelapa dan ketan yang populer sebagai buah tangan di Semarang." },
                { name: "Soto Bangkong", key: "soto-bangkong", place: "Semarang", image: "photo-1547592180-85f173990554", history: "Soto Bangkong dikenal sebagai variasi soto ayam Semarang dengan kuah bening berbumbu, ayam suwir, dan pelengkap." }
            ]
        },
        surabaya: {
            name: "Surabaya",
            intro: "Jelajahi sajian khas Surabaya. Semua rekomendasi berikut berasal dari tradisi kuliner Kota Pahlawan dan sekitarnya.",
            foods: [
                { name: "Rawon", key: "rawon", place: "Surabaya, Jawa Timur", image: "photo-1547592180-85f173990554", history: "Rawon merupakan hidangan berkuah khas Jawa Timur. Kluwek memberi warna gelap dan aroma khas pada sup daging yang biasa disajikan dengan nasi." },
                { name: "Rujak Cingur", key: "rujak-cingur", place: "Surabaya", image: "photo-1547592180-85f173990554", history: "Rujak cingur memadukan sayuran, buah, tahu, tempe, dan cingur dengan bumbu petis yang menjadi ciri kuat kuliner Surabaya." },
                { name: "Lontong Balap", key: "lontong-balap", place: "Surabaya", image: "photo-1547592180-85f173990554", history: "Lontong balap adalah sajian Surabaya berisi lontong, tauge, tahu, dan lentho dengan kuah gurih, biasanya disajikan bersama sambal." },
                { name: "Tahu Tek", key: "tahu-tek", place: "Surabaya", image: "photo-1547592180-85f173990554", history: "Tahu tek merupakan hidangan jalanan Surabaya berisi tahu goreng, lontong, dan sayuran dengan saus kacang bercampur petis." },
                { name: "Semanggi Surabaya", key: "semanggi-surabaya", place: "Surabaya", image: "photo-1547592180-85f173990554", history: "Semanggi Surabaya dikenal dengan daun semanggi rebus, saus kental, dan kerupuk puli sebagai pelengkap sajian tradisional." }
            ]
        },
        bandung: {
            name: "Bandung",
            intro: "Kenali jajanan dan masakan Sunda yang populer di Bandung, dengan cerita singkat dan resep rumahan.",
            foods: [
                { name: "Batagor", key: "batagor", place: "Bandung", image: "photo-1544025162-d76694265947", history: "Batagor adalah singkatan dari bakso tahu goreng. Tahu dan adonan ikan digoreng, lalu disajikan dengan saus kacang, kecap, dan jeruk limau." },
                { name: "Karedok", key: "karedok", place: "Bandung", image: "photo-1512621776951-a57141f2eefd", history: "Karedok dikenal sebagai sajian sayuran mentah khas Sunda dengan saus kacang berbumbu kencur dan kencur yang segar." }
            ]
        },
        malang: {
            name: "Malang",
            intro: "Temukan masakan rumahan dan jajanan yang lekat dengan tradisi kuliner Malang.",
            foods: [
                { name: "Orem-orem", key: "orem-orem", place: "Malang", image: "photo-1547592180-85f173990554", history: "Orem-orem Malang berisi irisan tempe dan ketupat dengan kuah santan berbumbu, biasanya disajikan bersama tauge." },
                { name: "Bakso Malang", key: "bakso-malang", place: "Malang", image: "photo-1547592180-85f173990554", history: "Bakso Malang dikenal dengan beragam pelengkap seperti bakso, pangsit, tahu, dan siomay dalam kuah kaldu hangat." }
            ]
        },
        madiun: {
            name: "Madiun",
            intro: "Jelajahi sajian Madiun yang akrab dengan bumbu pecel dan kudapan tradisional.",
            foods: [
                { name: "Pecel Madiun", key: "pecel-madiun", place: "Madiun", image: "photo-1512621776951-a57141f2eefd", history: "Pecel Madiun menyajikan sayuran rebus dengan sambal kacang yang dikenal beraroma daun jeruk dan kencur." },
                { name: "Brem Madiun", key: "brem-madiun", place: "Madiun", image: "photo-1608198093002-ad4e005484c1", history: "Brem padat Madiun merupakan kudapan fermentasi beras ketan yang populer sebagai buah tangan, dengan rasa manis dan sensasi lumer." }
            ]
        },
        pekalongan: {
            name: "Pekalongan",
            intro: "Kenali masakan pesisir Pekalongan melalui sajian nasi megono dan tauto yang kaya bumbu.",
            foods: [
                { name: "Nasi Megono", key: "nasi-megono", place: "Pekalongan", image: "photo-1512058564366-18510be2db19", history: "Nasi megono disajikan dengan cacahan nangka muda berbumbu kelapa dan rempah, salah satu sajian yang dikenal dari Pekalongan." },
                { name: "Tauto Pekalongan", key: "tauto-pekalongan", place: "Pekalongan", image: "photo-1547592180-85f173990554", history: "Tauto Pekalongan adalah soto daging dengan kuah berbumbu dan sentuhan tauco yang memberi rasa gurih khas." }
            ]
        },
        tegal: {
            name: "Tegal",
            intro: "Nikmati inspirasi kuliner Tegal, dari jajanan sederhana hingga sajian berkuah khas pesisir.",
            foods: [
                { name: "Tahu Aci", key: "tahu-aci", place: "Tegal", image: "photo-1544025162-d76694265947", history: "Tahu aci Tegal memadukan tahu kuning dengan adonan aci berbumbu yang digoreng hingga bagian luarnya renyah." },
                { name: "Soto Tauco Tegal", key: "soto-tauco-tegal", place: "Tegal", image: "photo-1547592180-85f173990554", history: "Soto tauco Tegal memiliki kuah gurih dengan tauco dan biasa disajikan bersama daging, tauge, serta pelengkap." }
            ]
        },
        cirebon: {
            name: "Cirebon",
            intro: "Temukan sajian khas Cirebon yang memadukan tradisi pesisir, kuah rempah, dan aneka pelengkap.",
            foods: [
                { name: "Empal Gentong", key: "empal-gentong", place: "Cirebon", image: "photo-1547592180-85f173990554", history: "Empal gentong adalah hidangan daging berkuah santan dan rempah yang secara tradisional dimasak dalam gentong." },
                { name: "Nasi Jamblang", key: "nasi-jamblang", place: "Cirebon", image: "photo-1512058564366-18510be2db19", history: "Nasi jamblang dikenal dengan nasi berbungkus daun jati yang disantap bersama pilihan lauk dan sambal." }
            ]
        }
    };

    const requestedArea = new URLSearchParams(window.location.search).get("kota");
    const cityKey = requestedArea?.toLocaleLowerCase("id");
    const city = cities[cityKey];
    const cityName = city?.name || requestedArea;
    const grid = document.querySelector("#food-grid");
    const searchForm = document.querySelector("#search-form");
    const searchInput = document.querySelector("#food-search");
    const emptyState = document.querySelector("#empty-state");
    const resultCount = document.querySelector("#result-count");

    if (!requestedArea) {
        document.querySelector("#city-title").textContent = "Kota belum dipilih";
        document.querySelector("#city-intro").textContent = "Pilih salah satu kota di beranda untuk melihat rekomendasi makanan khas daerahnya.";
        searchForm.hidden = true;
        grid.hidden = true;
        document.querySelector("#result-category-tabs").hidden = true;
        emptyState.style.display = "block";
        emptyState.innerHTML = '<a class="recipe-link" href="jelajahi.html">Pilih kota di halaman Jelajahi Daerah <span aria-hidden="true">→</span></a>';
    } else {
        document.title = `Kuliner ${cityName} — Javanese Bites`;
        document.querySelector("#city-title").textContent = `Kuliner khas ${cityName}`;
        document.querySelector("#city-intro").textContent = city?.intro ||
            `Temukan makanan, jajanan, dan minuman khas ${cityName} berdasarkan data kuliner yang tersedia.`;
        document.querySelector("#results-title").textContent = `Rekomendasi kuliner ${cityName}`;

        (city?.foods || []).forEach((food) => {
            const card = document.createElement("article");
            card.className = "food-card";
            card.dataset.search = `${food.name} ${food.place} ${food.history}`.toLocaleLowerCase("id");
            const imageWrapper = document.createElement("div");
            imageWrapper.className = "food-image";
            const image = document.createElement("img");
            image.src = `https://images.unsplash.com/${food.image}?auto=format&fit=crop&w=800&q=80`;
            image.alt = food.name;
            image.loading = "lazy";
            imageWrapper.append(image);
            const details = document.createElement("div");
            details.className = "food-details";
            const meta = document.createElement("div");
            meta.className = "food-meta";
            meta.textContent = `📍 ${food.place}`;
            const title = document.createElement("h3");
            title.textContent = food.name;
            const history = document.createElement("p");
            history.className = "history";
            history.textContent = food.history;
            const link = document.createElement("a");
            link.className = "recipe-link";
            link.href = `cerita.html?hidangan=${encodeURIComponent(food.key)}`;
            link.append("Baca cerita ");
            const arrow = document.createElement("span");
            arrow.setAttribute("aria-hidden", "true");
            arrow.textContent = "→";
            link.append(arrow);
            details.append(meta, title, history, link);
            card.append(imageWrapper, details);
            grid.append(card);
        });
        updateResults();
    }

    function updateResults() {
        const query = searchInput.value.trim().toLocaleLowerCase("id");
        const cards = [...grid.querySelectorAll(".food-card")];
        let visible = 0;
        cards.forEach((card) => {
            card.hidden = !card.dataset.search.includes(query);
            if (!card.hidden) visible += 1;
        });
        resultCount.textContent = `${visible} rekomendasi`;
        emptyState.style.display = visible === 0 ? "block" : "none";
    }

    searchForm.addEventListener("submit", (event) => {
        event.preventDefault();
        updateResults();
    });
    searchInput.addEventListener("input", updateResults);
