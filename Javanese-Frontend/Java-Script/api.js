(() => {
    const usesLiveServer =
        ["5500", "5501"].includes(window.location.port) ||
        window.location.protocol === "file:";
    const apiOrigin = usesLiveServer
        ? `${window.location.protocol === "file:" ? "http:" : window.location.protocol}//${window.location.hostname || "127.0.0.1"}:8000`
        : window.location.origin;
    const apiBase = `${apiOrigin}/api`;
    const authStorageKey = "javanese-bites-auth";

    function getAuthSession() {
        try {
            return JSON.parse(sessionStorage.getItem(authStorageKey) || "null");
        } catch {
            return null;
        }
    }

    function saveAuthSession(result, role) {
        const session = result?.data;
        if (!session?.token || !session.user) {
            throw new Error("Respons autentikasi dari server tidak lengkap.");
        }

        sessionStorage.setItem(authStorageKey, JSON.stringify({
            token: session.token,
            user: session.user,
            role
        }));
    }

    function clearAuthSession() {
        sessionStorage.removeItem(authStorageKey);
    }

    async function readResponse(response) {
        const text = await response.text();
        let result = {};

        if (text) {
            try {
                result = JSON.parse(text);
            } catch {
                throw new Error("Respons server bukan JSON yang valid.");
            }
        }

        if (!response.ok) {
            throw new Error(
                result.message || `Permintaan gagal (${response.status}).`
            );
        }

        return result;
    }

    async function request(url, options = {}) {
        const headers = new Headers(options.headers || {});
        const session = getAuthSession();

        headers.set("Accept", "application/json");
        if (session?.token && !headers.has("Authorization")) {
            headers.set("Authorization", `Bearer ${session.token}`);
        }

        return readResponse(await fetch(url, {
            ...options,
            headers
        }));
    }

    function createApiUrl(endpoint, filters = {}) {
        const url = new URL(`${apiBase}/${endpoint}`);
        Object.entries(filters).forEach(([key, value]) => {
            if (value !== undefined && value !== null && value !== "") {
                url.searchParams.set(key, value);
            }
        });
        return url;
    }

    window.JavaneseBitesApi = {
        request,
        getAuthSession,

        getGoogleLoginUrl(role) {
            return role === "user"
                ? `${apiOrigin}/auth/google/user`
                : `${apiOrigin}/auth/google`;
        },

        async loginUser(username, password) {
            const result = await request(`${apiBase}/login`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ username, password })
            });
            saveAuthSession(result, "user");
            return result;
        },

        async loginAdmin(username, password) {
            const result = await request(`${apiBase}/admin/login`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ username, password })
            });
            saveAuthSession(result, "admin");
            return result;
        },

        async registerUser(data) {
            const result = await request(`${apiBase}/register`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(data)
            });
            saveAuthSession(result, "user");
            return result;
        },

        async completeAdminGoogleLogin(code) {
            const result = await request(`${apiBase}/admin/google/exchange`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ code })
            });
            saveAuthSession(result, "admin");
            return result;
        },

        async completeUserGoogleLogin(code) {
            const result = await request(`${apiBase}/google/exchange`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ code })
            });
            saveAuthSession(result, "user");
            return result;
        },

        async getCurrentUser() {
            return request(`${apiBase}/user`);
        },

        async logout() {
            try {
                return await request(`${apiBase}/logout`, {
                    method: "POST"
                });
            } finally {
                clearAuthSession();
            }
        },

        getDisplayCategory(food) {
            return food.category || food.kategori?.nama_kategori || "Kuliner";
        },

        async getKuliners(filters = {}) {
            return request(createApiUrl("kuliners", filters));
        },

        async getKuliner(id) {
            return request(`${apiBase}/kuliners/${encodeURIComponent(id)}`);
        },

        async getKulinerBySlug(slug) {
            return request(
                `${apiBase}/kuliners/slug/${encodeURIComponent(slug)}`
            );
        },

        async getRegions(filters = {}) {
            return request(createApiUrl("daerahs", filters));
        },

        async getProvinces() {
            return request(`${apiBase}/provinsis`);
        },

        async getUlasans(kulinerId) {
            return request(
                `${apiBase}/kuliners/${encodeURIComponent(kulinerId)}/ulasan`
            );
        },

        async kirimUlasan(kulinerId, data) {
            return request(
                `${apiBase}/kuliners/${encodeURIComponent(kulinerId)}/ulasan`,
                {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(data)
                }
            );
        },

        async getFavorits() {
            return request(`${apiBase}/favorits`);
        },

        async addFavorit(kulinerId) {
            return request(
                `${apiBase}/kuliners/${encodeURIComponent(kulinerId)}/favorit`,
                { method: "POST" }
            );
        },

        async removeFavorit(kulinerId) {
            return request(
                `${apiBase}/kuliners/${encodeURIComponent(kulinerId)}/favorit`,
                { method: "DELETE" }
            );
        },

        async createSupportMessage(data) {
            return request(`${apiBase}/support-messages`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(data)
            });
        },

        async getChefs() {
            return request(`${apiBase}/chefs`);
        },

        async getRestorans(filters = {}) {
            return request(createApiUrl("restorans", filters));
        },

        async getUmkms(filters = {}) {
            return request(createApiUrl("umkms", filters));
        }

        
    };
})();