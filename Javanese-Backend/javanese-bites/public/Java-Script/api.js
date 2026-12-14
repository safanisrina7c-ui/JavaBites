(() => {
    const usesLiveServer = window.location.port === "5500" || window.location.protocol === "file:";
    const apiOrigin = usesLiveServer
        ? `${window.location.protocol === "file:" ? "http:" : window.location.protocol}//${window.location.hostname || "127.0.0.1"}:8000`
        : window.location.origin;
    const apiBase = `${apiOrigin}/api`;

    async function request(url) {
        const response = await fetch(url, {
            headers: { Accept: "application/json" }
        });

        if (!response.ok) {
            throw new Error(`Permintaan API gagal (${response.status}).`);
        }

        return response.json();
    }

    window.JavaneseBitesApi = {
        getDisplayCategory(food) {
            return food.category || "Kuliner";
        },

        async getKuliners(filters = {}) {
            const url = new URL(`${apiBase}/kuliners`);
            Object.entries(filters).forEach(([key, value]) => {
                if (value !== undefined && value !== null && value !== "") {
                    url.searchParams.set(key, value);
                }
            });

            return request(url);
        },

        async getKuliner(id) {
            return request(`${apiBase}/kuliners/${encodeURIComponent(id)}`);
        },

        async getKulinerBySlug(slug) {
            return request(`${apiBase}/kuliners/slug/${encodeURIComponent(slug)}`);
        },

        async getRegions(filters = {}) {
            const url = new URL(`${apiBase}/daerahs`);
            Object.entries(filters).forEach(([key, value]) => {
                if (value !== undefined && value !== null && value !== "") {
                    url.searchParams.set(key, value);
                }
            });

            return request(url);
        },

        async getProvinces() {
            return request(`${apiBase}/provinsis`);
        }
    };
})();
