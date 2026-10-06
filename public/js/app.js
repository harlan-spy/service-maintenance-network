document.addEventListener("DOMContentLoaded", () => {
    setupLogout();
    setupPasswordToggle();
    setupMobileMenu();
    setupAlert();
    setupConfirmDelete();
    setupFormLoading();
});


/* =========================================================
   LOGOUT
   ========================================================= */

function setupLogout() {
    const logoutForms = document.querySelectorAll('form[action*="logout"]');

    logoutForms.forEach((form) => {
        form.addEventListener("submit", function () {
            const button = form.querySelector("button");

            if (button) {
                button.disabled = true;
                button.style.opacity = "0.7";
            }
        });
    });
}


/* =========================================================
   SHOW / HIDE PASSWORD
   ========================================================= */

function setupPasswordToggle() {
    const toggleButtons = document.querySelectorAll("[data-toggle-password]");

    toggleButtons.forEach((button) => {
        button.addEventListener("click", function () {
            const targetId = button.getAttribute("data-toggle-password");
            const input = document.getElementById(targetId);

            if (!input) {
                return;
            }

            if (input.type === "password") {
                input.type = "text";
                button.textContent = "Sembunyikan";
            } else {
                input.type = "password";
                button.textContent = "Tampilkan";
            }
        });
    });
}


/* =========================================================
   MOBILE MENU
   ========================================================= */

function setupMobileMenu() {
    const menuButton = document.querySelector("[data-menu-toggle]");
    const menu = document.querySelector("[data-mobile-menu]");

    if (!menuButton || !menu) {
        return;
    }

    menuButton.addEventListener("click", function () {
        menu.classList.toggle("active");
        menuButton.classList.toggle("active");
    });
}


/* =========================================================
   ALERT / NOTIFICATION
   ========================================================= */

function setupAlert() {
    const alerts = document.querySelectorAll(".alert");

    alerts.forEach((alert) => {
        const closeButton = alert.querySelector(".alert-close");

        if (closeButton) {
            closeButton.addEventListener("click", function () {
                alert.remove();
            });
        }

        setTimeout(() => {
            if (document.body.contains(alert)) {
                alert.style.opacity = "0";

                setTimeout(() => {
                    if (document.body.contains(alert)) {
                        alert.remove();
                    }
                }, 300);
            }
        }, 5000);
    });
}


/* =========================================================
   KONFIRMASI HAPUS
   ========================================================= */

function setupConfirmDelete() {
    const deleteForms = document.querySelectorAll(
        'form[data-confirm-delete]'
    );

    deleteForms.forEach((form) => {
        form.addEventListener("submit", function (event) {
            const message =
                form.getAttribute("data-confirm-delete") ||
                "Apakah kamu yakin ingin menghapus data ini?";

            if (!confirm(message)) {
                event.preventDefault();
            }
        });
    });
}


/* =========================================================
   LOADING SAAT SUBMIT FORM
   ========================================================= */

function setupFormLoading() {
    const forms = document.querySelectorAll("form");

    forms.forEach((form) => {
        form.addEventListener("submit", function () {
            const submitButton = form.querySelector(
                'button[type="submit"], input[type="submit"]'
            );

            if (!submitButton) {
                return;
            }

            /*
             * Jangan ubah form logout menjadi loading text.
             * Laravel tetap menerima submit seperti biasa.
             */
            if (form.action.includes("/logout")) {
                return;
            }

            submitButton.disabled = true;
            submitButton.style.opacity = "0.7";
            submitButton.style.cursor = "not-allowed";
        });
    });
}