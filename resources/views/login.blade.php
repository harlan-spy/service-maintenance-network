<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Lapor WiFi</title>

    <!-- CSS GLOBAL -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">

    <!-- CSS KHUSUS LOGIN -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>

<div class="login-page">

    <!-- ================= LEFT SIDE ================= -->

    <div class="login-showcase">

        <div class="showcase-content">

            <!-- BRAND -->

            <div class="showcase-brand">

                <div class="showcase-logo">
                    LW
                </div>

                <div>
                    <h2>Lapor WiFi</h2>
                    <span>Service Maintenance System</span>
                </div>

            </div>


            <!-- SHOWCASE TEXT -->

            <div class="showcase-text">

                <span class="showcase-label">
                    USER
                </span>

                <h1>
                    Laporkan kendala
                    <span>WiFi</span>
                    dengan lebih mudah.
                </h1>

                <p>
                    Sampaikan kendala jaringan WiFi Anda
                    dan pantau proses penanganannya
                    melalui sistem pelaporan yang mudah
                    dan terorganisir.
                </p>

            </div>


            <!-- FEATURES -->

            <div class="showcase-features">

                <!-- FEATURE 1 -->

                <div class="showcase-feature">

                    <div class="feature-icon">

                        <svg viewBox="0 0 24 24">

                            <path d="M4 4h16v16H4z"></path>
                            <path d="M8 8h8"></path>
                            <path d="M8 12h6"></path>
                            <path d="M8 16h4"></path>

                        </svg>

                    </div>

                    <div>

                        <strong>
                            Buat Laporan
                        </strong>

                        <span>
                            Sampaikan kendala WiFi dengan mudah
                        </span>

                    </div>

                </div>


                <!-- FEATURE 2 -->

                <div class="showcase-feature">

                    <div class="feature-icon">

                        <svg viewBox="0 0 24 24">

                            <circle
                                cx="12"
                                cy="7"
                                r="4">
                            </circle>

                            <path
                                d="M4 21c0-4 3-7 8-7s8 3 8 7">
                            </path>

                        </svg>

                    </div>

                    <div>

                        <strong>
                            Pantau Penanganan
                        </strong>

                        <span>
                            Lihat perkembangan laporan Anda
                        </span>

                    </div>

                </div>


                <!-- FEATURE 3 -->

                <div class="showcase-feature">

                    <div class="feature-icon">

                        <svg viewBox="0 0 24 24">

                            <path d="M4 18V6"></path>
                            <path d="M4 18h16"></path>
                            <path d="M7 15l4-4 3 2 5-6"></path>

                        </svg>

                    </div>

                    <div>

                        <strong>
                            Informasi Terstruktur
                        </strong>

                        <span>
                            Laporan tercatat dan terorganisir
                        </span>

                    </div>

                </div>

            </div>

        </div>


        <!-- FOOTER -->

        <div class="showcase-footer">
            Lapor WiFi &copy; 2026
        </div>

    </div>


    <!-- ================= RIGHT SIDE ================= -->

    <div class="login-section">

        <div class="login-box">


            <!-- MOBILE BRAND -->

            <div class="mobile-login-brand">

                <div class="mobile-brand-logo">
                    LW
                </div>

                <div>

                    <strong>
                        Lapor WiFi
                    </strong>

                    <span>
                        Service Maintenance System
                    </span>

                </div>

            </div>


            <!-- HEADER -->

            <div class="login-header">

                <div class="login-icon">

                    <svg viewBox="0 0 24 24">

                        <path
                            d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z">
                        </path>

                        <path
                            d="M9 12l2 2 4-4">
                        </path>

                    </svg>

                </div>


                <h1>
                    Selamat Datang
                </h1>

                <p>
                    Silakan masuk untuk melanjutkan
                    ke sistem pelaporan WiFi.
                </p>

            </div>


            <!-- FORM LOGIN -->

            <form
                action="{{ route('login.store') }}"
                method="POST"
            >

                @csrf


                <!-- EMAIL -->

                <div class="login-form-group">

                    <label for="email">
                        Email
                    </label>

                    <div class="login-input-wrapper">

                        <svg viewBox="0 0 24 24">

                            <circle
                                cx="12"
                                cy="8"
                                r="4">
                            </circle>

                            <path
                                d="M4 21c0-4 3-7 8-7s8 3 8 7">
                            </path>

                        </svg>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            autocomplete="email"
                            required
                        >

                    </div>

                </div>


                <!-- PASSWORD -->

                <div class="login-form-group">

                    <div class="password-label-row">

                        <label for="password">
                            Password
                        </label>

                    </div>


                    <div class="login-input-wrapper">

                        <svg viewBox="0 0 24 24">

                            <rect
                                x="5"
                                y="10"
                                width="14"
                                height="11"
                                rx="2">
                            </rect>

                            <path
                                d="M8 10V7a4 4 0 0 1 8 0v3">
                            </path>

                        </svg>


                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >


                        <!-- PASSWORD TOGGLE -->

                        <button
                            type="button"
                            class="password-toggle"
                            aria-label="Tampilkan password"
                        >

                            <svg viewBox="0 0 24 24">

                                <path
                                    d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z">
                                </path>

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="2.5">
                                </circle>

                            </svg>

                        </button>

                    </div>

                </div>


                <!-- ERROR MESSAGE -->

                @if ($errors->any())

                    <div class="form-message error">

                        <ul>

                            @foreach ($errors->all() as $error)

                                <li>
                                    {{ $error }}
                                </li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <!-- SUCCESS MESSAGE -->

                @if (session('success'))

                    <div class="form-message success">

                        {{ session('success') }}

                    </div>

                @endif


                <!-- LOGIN BUTTON -->

                <button
                    type="submit"
                    class="login-submit-button"
                >

                    Masuk ke Akun

                    <svg viewBox="0 0 24 24">

                        <path d="M5 12h14"></path>
                        <path d="M13 6l6 6-6 6"></path>

                    </svg>

                </button>

            </form>


            <!-- REGISTER LINK -->

            <p class="auth-switch">

                Belum mempunyai akun?

                <a href="{{ route('register') }}">
                    Daftar sekarang
                </a>

            </p>


            <!-- SECURITY -->

            <div class="login-security">

                <svg viewBox="0 0 24 24">

                    <path
                        d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z">
                    </path>

                    <path
                        d="M9 12l2 2 4-4">
                    </path>

                </svg>

                <span>
                    Sistem aman dan terlindungi
                </span>

            </div>


            <!-- FOOTER -->

            <div class="login-footer">
                Lapor WiFi &copy; 2026
            </div>

        </div>

    </div>

</div>


<!-- PASSWORD TOGGLE -->

<script>

    const passwordInput =
        document.getElementById("password");

    const passwordToggle =
        document.querySelector(".password-toggle");


    if (passwordInput && passwordToggle) {

        passwordToggle.addEventListener("click", function () {

            if (passwordInput.type === "password") {

                passwordInput.type = "text";

                this.setAttribute(
                    "aria-label",
                    "Sembunyikan password"
                );

            } else {

                passwordInput.type = "password";

                this.setAttribute(
                    "aria-label",
                    "Tampilkan password"
                );

            }

        });

    }

</script>


</body>
</html>