// ==========================================
// LOGIN TEKNISI - LAPOR WIFI
// ==========================================


// ==========================================
// ELEMENT
// ==========================================

const loginForm = document.getElementById("loginForm");

const passwordInput = document.getElementById("password");

const showPassword = document.getElementById("showPassword");

const loginMessage = document.getElementById("loginMessage");


// ==========================================
// TAMPIL / SEMBUNYIKAN PASSWORD
// ==========================================

if (showPassword && passwordInput) {

    showPassword.addEventListener("click", function () {

        if (passwordInput.type === "password") {

            passwordInput.type = "text";

            showPassword.textContent = "Sembunyikan";

        } else {

            passwordInput.type = "password";

            showPassword.textContent = "Lihat";
        }

    });

}


// ==========================================
// HAPUS PESAN ERROR SAAT MENGETIK
// ==========================================

const emailInput = document.getElementById("technicianName");

if (emailInput) {

    emailInput.addEventListener("input", function () {

        if (loginMessage) {
            loginMessage.textContent = "";
            loginMessage.classList.remove("show");
        }

    });

}


if (passwordInput) {

    passwordInput.addEventListener("input", function () {

        if (loginMessage) {
            loginMessage.textContent = "";
            loginMessage.classList.remove("show");
        }

    });

}


// ==========================================
// LOGIN FORM
// ==========================================

// JANGAN CEGAH SUBMIT FORM.
//
// Laravel yang akan menangani:
// email
// password
// CSRF
// autentikasi
//
// Jadi TIDAK menggunakan:
// event.preventDefault()
// localStorage
// accounts
// window.location.replace()

if (loginForm) {

    loginForm.addEventListener("submit", function () {

        // Biarkan form dikirim ke Laravel.
        // Tidak ada kode di sini.

    });

}