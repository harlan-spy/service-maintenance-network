// =====================================================
// LAPOR WIFI - TEKNISI
// DASHBOARD
// =====================================================


// =====================================================
// TAMPILKAN DATA TEKNISI
// =====================================================

function updateTechnician() {

    // Data teknisi sekarang berasal dari Laravel Blade.
    // JS tidak lagi mengambil data dari localStorage.

    const technicianName =
        document.querySelector("[data-tech-name]");

    const technicianCode =
        document.querySelector("[data-tech-code]");

    const technicianInitial =
        document.querySelector("[data-tech-initial]");


    // Tidak melakukan redirect.
    // Tidak mengecek localStorage.


    if (technicianName) {
        // Biarkan nilai dari Blade/Laravel.
    }

    if (technicianCode) {
        // Biarkan nilai dari Blade/Laravel.
    }

    if (technicianInitial) {
        // Biarkan nilai dari Blade/Laravel.
    }
}


// =====================================================
// LOGOUT TEKNISI
// =====================================================

function logoutTechnician() {

    const logoutForm =
        document.getElementById("logoutForm");

    if (logoutForm) {
        logoutForm.submit();
        return;
    }

    // Kalau belum ada form logout,
    // jangan redirect menggunakan GET.
    console.warn(
        "Form logout belum ditemukan."
    );
}


// =====================================================
// JALANKAN
// =====================================================

document.addEventListener(
    "DOMContentLoaded",
    function () {

        updateTechnician();

    }
);