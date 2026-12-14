(() => {
    "use strict";

    // =========================================
    // 1. ELEMEN HTML
    // =========================================

    const articleGrid = document.getElementById("article-grid");
    const articleSearch = document.getElementById("article-search");
    const articleStatus = document.getElementById("article-status");
    const articleEmpty = document.getElementById("article-empty");

    const categoryContainer = document.getElementById("article-categories");

    const articleList = document.getElementById("article-list");
    const articleDetail = document.getElementById("article-detail");
    const detailContent = document.getElementById("article-detail-content");

    if (
        !articleGrid ||
        !articleSearch ||
        !articleStatus ||
        !articleEmpty ||
        !categoryContainer ||
        !articleList ||
        !articleDetail ||
        !detailContent
    ) {
        return;
    }

    // =========================================
    // 2. DATA ARTIKEL
    // =========================================

    const articles = [

        // -------------------------------------
        // ARTIKEL 1
        // -------------------------------------

        {
            id: "nasi-boran",

            title: "Nasi Boran: Mengenal Kuliner Khas Lamongan",

            category: "Sejarah",

            location: "Lamongan, Jawa Timur",

            image: "https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1000&q=85",

            summary:
                "Mengenal nasi boran sebagai salah satu kuliner tradisional Lamongan yang memiliki hubungan erat dengan kehidupan masyarakat setempat.",

            content: [

                {
                    heading: "Mengenal Nasi Boran",

                    paragraphs: [
                        "Nasi boran merupakan salah satu makanan tradisional yang dikenal sebagai kuliner khas Kabupaten Lamongan, Jawa Timur. Kuliner ini menjadi bagian dari kekayaan makanan daerah yang terus dikenal oleh masyarakat.",
                        "Keberadaan nasi boran tidak hanya berkaitan dengan makanan, tetapi juga dengan aktivitas ekonomi dan kehidupan sosial masyarakat setempat."
                    ]
                },

                {
                    heading: "Peran Pedagang Nasi Boran",

                    paragraphs: [
                        "Penelitian mengenai karakteristik pedagang nasi boran yang diterbitkan dalam Jurnal Swara Bhumi Universitas Negeri Surabaya pada tahun 2015 membahas keberadaan pedagang nasi boran dari aspek sosial, ekonomi, dan budaya.",
                        "Keberadaan pedagang yang mempertahankan usaha secara turun-temurun menjadi salah satu bagian penting dalam menjaga keberlanjutan kuliner tradisional ini."
                    ]
                },

                {
                    heading: "Kuliner sebagai Identitas Daerah",

                    paragraphs: [
                        "Nasi boran menunjukkan bahwa makanan tradisional memiliki hubungan erat dengan kehidupan masyarakat. Para pedagang turut berperan dalam mempertahankan keberadaan makanan khas daerah.",
                        "Melalui pengenalan dan dokumentasi kuliner seperti nasi boran, generasi berikutnya dapat mengenal kekayaan makanan tradisional dari daerahnya."
                    ]
                }

            ],

            sources: [
                {
                    title: "Kajian tentang Karakteristik Pedagang Nasi Boran dan Eksistensinya di Lamongan",

                    author: "Universitas Negeri Surabaya",

                    year: "2015",

                    publisher: "Jurnal Swara Bhumi, Vol. 3 No. 3",

                    url: "https://ejournal.unesa.ac.id/index.php/swara-bhumi/article/view/13129"
                }
            ]
        },

        // -------------------------------------
        // ARTIKEL 2
        // -------------------------------------

        {
            id: "rujak-cingur",

            title: "Rujak Cingur: Warisan Kuliner dan Identitas Surabaya",

            category: "Budaya",

            location: "Surabaya, Jawa Timur",

            image: "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1000&q=85",

            summary:
                "Mengenal rujak cingur sebagai kuliner ikonis Surabaya dan hubungannya dengan identitas budaya masyarakat.",

            content: [

                {
                    heading: "Rujak Cingur dan Kota Surabaya",

                    paragraphs: [
                        "Rujak cingur merupakan salah satu makanan tradisional yang sangat dikenal di Surabaya, Jawa Timur. Hidangan ini menjadi bagian dari kekayaan kuliner daerah dan dikenal melalui perpaduan bahan serta bumbu khasnya.",
                        "Keberadaan rujak cingur tidak hanya dikenal sebagai makanan sehari-hari, tetapi juga memiliki hubungan dengan identitas budaya masyarakat Surabaya."
                    ]
                },

                {
                    heading: "Perjalanan Sejarah Rujak Cingur",

                    paragraphs: [
                        "Penelitian berjudul Rujak Cingur: Narasi Historis Warisan Budaya Kuliner Populer Masyarakat Urban Surabaya membahas perjalanan rujak cingur sebagai bagian dari memori kolektif masyarakat Surabaya.",
                        "Penelitian tersebut menjelaskan bahwa belum terdapat catatan pasti mengenai kapan rujak cingur mulai menjadi makanan khas Surabaya. Oleh karena itu, sejarahnya perlu dipahami berdasarkan bukti dan catatan yang tersedia."
                    ]
                },

                {
                    heading: "Menjaga Warisan Kuliner",

                    paragraphs: [
                        "Rujak cingur menjadi contoh bahwa makanan tradisional dapat merepresentasikan cita rasa lokal, kebiasaan masyarakat, dan identitas sebuah kota.",
                        "Mengenalkan rujak cingur kepada generasi muda merupakan salah satu cara untuk menjaga keberadaan kuliner tradisional."
                    ]
                }

            ],

            sources: [
                {
                    title: "Rujak Cingur: Narasi Historis Warisan Budaya Kuliner Populer Masyarakat Urban Surabaya",

                    author: "Ikhsan Rosyid Mujahidul Anwari",

                    year: "2023",

                    publisher: "Talenta Conference Series: Local Wisdom, Social, and Arts",

                    url: "https://talentaconfseries.usu.ac.id/index.php/lwsa/article/view/1728"
                }
            ]
        },

        // -------------------------------------
        // ARTIKEL 3
        // -------------------------------------

        {
            id: "pecel-semanggi",

            title: "Pecel Semanggi: Mengenal dan Melestarikan Kuliner Surabaya",

            category: "Pelestarian",

            location: "Surabaya, Jawa Timur",

            image: "https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1000&q=85",

            summary:
                "Mengenal pecel semanggi, bahan utamanya, proses pengolahan, serta pentingnya menjaga keberadaan kuliner khas Surabaya.",

            content: [

                {
                    heading: "Apa Itu Pecel Semanggi?",

                    paragraphs: [
                        "Pecel semanggi merupakan salah satu kuliner khas Surabaya yang menggunakan daun semanggi sebagai bahan utama. Hidangan ini dikenal dengan cara penyajiannya yang sederhana dan saus khas berbahan dasar ketela rambat.",
                        "Kuliner ini menjadi salah satu bagian dari kekayaan gastronomi tradisional masyarakat Surabaya."
                    ]
                },

                {
                    heading: "Proses dan Keunikan Kuliner",

                    paragraphs: [
                        "Penelitian yang diterbitkan dalam jurnal ARTIKA tahun 2021 membahas pecel semanggi sebagai kuliner khas Surabaya yang perlu dikenalkan dan dilestarikan.",
                        "Penelitian tersebut mendokumentasikan proses pembuatan pecel semanggi mulai dari pemetikan daun semanggi, pengolahan, hingga pemasaran kepada konsumen."
                    ]
                },

                {
                    heading: "Tantangan Pelestarian",

                    paragraphs: [
                        "Keberadaan penjual semanggi di Surabaya menghadapi tantangan dalam mempertahankan keberlanjutan usaha dan memperkenalkan kuliner kepada masyarakat yang lebih luas.",
                        "Pengenalan melalui dokumentasi, edukasi, dan media digital dapat menjadi salah satu upaya untuk membantu masyarakat mengenal kuliner tradisional ini."
                    ]
                }

            ],

            sources: [
                {
                    title: "Perancangan Photobook Untuk Melestarikan Kuliner Pecel Semanggi Khas Kota Surabaya",

                    author: "Briantito Adiwena, Angga Hendrawan, dan Shisi M. Rizky K. A.",

                    year: "2021",

                    publisher: "Jurnal ARTIKA, Vol. 5 No. 1",

                    url: "https://ejournal.ikado.ac.id/index.php/artika/article/view/393/"
                },

                {
                    title: "Strategi Mempertahankan Semanggi sebagai Warisan Gastronomi Surabaya",

                    author: "Ken Kurniawan Sutanto dkk.",

                    year: "2024",

                    publisher: "Jurnal Hospitality dan Pariwisata",

                    url: "https://journal.ubm.ac.id/index.php/hospitality-pariwisata/article/view/4868/0"
                }
            ]
        }

    ];

    // =========================================
    // 3. VARIABEL FILTER
    // =========================================

    let selectedCategory = "Semua";

    // =========================================
    // 4. FUNGSI PENGAMAN TEKS HTML
    // =========================================

    function escapeHTML(value) {

        return String(value).replace(/[&<>"']/g, character => {

            const entities = {
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;"
            };

            return entities[character];

        });

    }

    // =========================================
    // 5. TAMPILKAN DAFTAR ARTIKEL
    // =========================================

    function renderArticles() {

        const keyword = articleSearch.value
            .trim()
            .toLocaleLowerCase("id");

        const filteredArticles = articles.filter(article => {

            const searchableContent = [

                article.title,
                article.category,
                article.location,
                article.summary

            ].join(" ").toLocaleLowerCase("id");

            const matchesKeyword =
                searchableContent.includes(keyword);

            const matchesCategory =
                selectedCategory === "Semua" ||
                article.category === selectedCategory;

            return matchesKeyword && matchesCategory;

        });

        articleGrid.innerHTML = filteredArticles.map(article => `

            <article class="article-card">

                <div class="article-card-image">

                    <img
                        src="${escapeHTML(article.image)}"
                        alt="${escapeHTML(article.title)}"
                        loading="lazy"
                    >

                </div>

                <div class="article-card-content">

                    <span class="article-card-category">
                        ${escapeHTML(article.category)}
                    </span>

                    <h3>
                        ${escapeHTML(article.title)}
                    </h3>

                    <p>
                        ${escapeHTML(article.summary)}
                    </p>

                    <div class="article-card-footer">

                        <span class="article-card-date">
                            ${escapeHTML(article.location)}
                        </span>

                        <a
                            class="article-read-link"
                            href="artikel.html?id=${encodeURIComponent(article.id)}"
                        >
                            Baca Selengkapnya →
                        </a>

                    </div>

                </div>

            </article>

        `).join("");

        articleStatus.textContent =
            `${filteredArticles.length} artikel ditemukan.`;

        articleEmpty.hidden =
            filteredArticles.length !== 0;

    }

    // =========================================
    // 6. FILTER KATEGORI
    // =========================================

    categoryContainer.addEventListener("click", event => {

        const button = event.target.closest("[data-category]");

        if (!button) return;

        selectedCategory = button.dataset.category;

        categoryContainer
            .querySelectorAll(".category-btn")
            .forEach(categoryButton => {

                categoryButton.classList.toggle(
                    "active",
                    categoryButton === button
                );

            });

        renderArticles();

    });

    // =========================================
    // 7. FITUR PENCARIAN
    // =========================================

    articleSearch.addEventListener("input", renderArticles);

    // =========================================
    // 8. TAMPILKAN DETAIL ARTIKEL
    // =========================================

    function renderArticleDetail(article) {

        articleList.hidden = true;

        detailSection.hidden = false;

        detailContent.innerHTML = `

            <a href="artikel.html" class="article-back">
                ← Kembali ke semua artikel
            </a>

            <article class="article-detail">

                <span class="article-card-category">
                    ${escapeHTML(article.category)}
                </span>

                <h1>
                    ${escapeHTML(article.title)}
                </h1>

                <div class="article-detail-meta">
                    ${escapeHTML(article.location)}
                    · Javanese Bites Editorial
                </div>

                <img
                    class="article-detail-image"
                    src="${escapeHTML(article.image)}"
                    alt="${escapeHTML(article.title)}"
                >

                <div class="article-detail-body">

                    <p>
                        <strong>
                            ${escapeHTML(article.summary)}
                        </strong>
                    </p>

                    ${article.content.map(section => `

                        <section>

                            <h2>
                                ${escapeHTML(section.heading)}
                            </h2>

                            ${section.paragraphs.map(paragraph => `

                                <p>
                                    ${escapeHTML(paragraph)}
                                </p>

                            `).join("")}

                        </section>

                    `).join("")}

                </div>

                <div class="article-sources">

                    <h2>Sumber Referensi</h2>

                    <ol>

                        ${article.sources.map(source => `

                            <li>

                                <strong>
                                    ${escapeHTML(source.title)}
                                </strong>

                                <br>

                                ${escapeHTML(source.author)}
                                (${escapeHTML(source.year)}).

                                <br>

                                <em>
                                    ${escapeHTML(source.publisher)}
                                </em>

                                <br>

                                <a
                                    href="${escapeHTML(source.url)}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    Buka sumber asli ↗
                                </a>

                            </li>

                        `).join("")}

                    </ol>

                </div>

                <p class="article-disclaimer">
                    Artikel ini merupakan rangkuman edukatif.
                    Pembaca dapat membuka sumber referensi asli
                    untuk memperoleh informasi lebih lengkap.
                </p>

            </article>

        `;

        document.title =
            `${article.title} — Javanese Bites`;

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

    }

    // =========================================
    // 9. BACA ARTIKEL DARI URL
    // =========================================

    function checkArticleURL() {

        const urlParams = new URLSearchParams(
            window.location.search
        );

        const articleId = urlParams.get("id");

        if (!articleId) {

            renderArticles();

            return;

        }

        const selectedArticle = articles.find(
            article => article.id === articleId
        );

        if (selectedArticle) {

            renderArticleDetail(selectedArticle);

        } else {

            renderArticles();

            articleStatus.textContent =
                "Artikel yang kamu cari tidak ditemukan.";

        }

    }

    // =========================================
    // 10. JALANKAN HALAMAN
    // =========================================

    checkArticleURL();

})();
