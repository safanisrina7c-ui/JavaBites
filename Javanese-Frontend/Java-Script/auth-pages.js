(() => {
    const query = new URLSearchParams(window.location.search);
    const googleCode = query.get("oauth_code");
    const googleError = query.get("oauth_error");
    const authMessage = document.querySelector("#auth-message");
    const form = document.querySelector("[data-auth-form]");
    const isAdminLogin = form?.dataset.authForm === "admin";

    document.querySelectorAll("[data-google-login]").forEach((link) => {
        link.href = JavaneseBitesApi.getGoogleLoginUrl(
            link.dataset.googleLogin
        );
    });

    if (googleCode && authMessage) {
        window.history.replaceState({}, "", window.location.pathname);
        const completeGoogleLogin = isAdminLogin
            ? JavaneseBitesApi.completeAdminGoogleLogin
            : JavaneseBitesApi.completeUserGoogleLogin;

        completeGoogleLogin(googleCode)
            .then(() => {
                window.location.replace(isAdminLogin ? "admin.html" : "profile.html");
            })
            .catch((error) => {
                authMessage.textContent = error.message;
                authMessage.hidden = false;
            });
    } else if (googleError && authMessage) {
        authMessage.textContent = googleError;
        authMessage.hidden = false;
    }

    if (form) {
        form.addEventListener("submit", async (event) => {
            event.preventDefault();

            const message = authMessage;
            const submit = form.querySelector('button[type="submit"]');
            const values = Object.fromEntries(new FormData(form));

            message.textContent = "";
            message.hidden = true;
            submit.disabled = true;

            try {
                let result;

                if (form.dataset.authForm === "register") {
                    result = await JavaneseBitesApi.registerUser(values);
                    window.location.href = "profile.html";
                } else if (form.dataset.authForm === "admin") {
                    result = await JavaneseBitesApi.loginAdmin(
                        values.username,
                        values.password
                    );
                    window.location.href = "admin.html";
                } else {
                    result = await JavaneseBitesApi.loginUser(
                        values.username,
                        values.password
                    );
                    window.location.href = "profile.html";
                }

                if (result?.message) {
                    message.textContent = result.message;
                }
            } catch (error) {
                message.textContent = error.message;
                message.hidden = false;
            } finally {
                submit.disabled = false;
            }
        });
    }

    const profile = document.querySelector("[data-user-profile]");

    if (profile) {
        const session = JavaneseBitesApi.getAuthSession();

        if (!session?.token || session.role !== "user") {
            window.location.replace("login.html");
            return;
        }

        const redirectTimer = window.setTimeout(() => {
            window.location.replace("beranda.html");
        }, 4000);

        profile.querySelector("[data-logout]").addEventListener("click", async () => {
            const button = profile.querySelector("[data-logout]");
            window.clearTimeout(redirectTimer);
            button.disabled = true;

            try {
                await JavaneseBitesApi.logout();
                window.location.replace("beranda.html");
            } catch (error) {
                button.disabled = false;
                const message = document.querySelector("#auth-message");
                message.textContent = error.message;
                message.hidden = false;
            }
        });
    }
})();
