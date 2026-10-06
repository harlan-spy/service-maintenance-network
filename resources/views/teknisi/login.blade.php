<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Teknisi - Lapor WiFi</title>

    <link rel="stylesheet" href="{{ asset('teknisi/css/login.css') }}">
</head>

<body>

    <div class="login-page">

        <!-- =========================
             PANEL KIRI
        ========================== -->

        <section class="login-left">

            <div class="left-content">

                <!-- BRAND HEADER -->

                <div class="brand-header">

                    <!-- LOGO WIFI -->

                    <div class="logo-box">

                        <div class="wifi-icon">

                            <span class="wifi-arc arc-1"></span>
                            <span class="wifi-arc arc-2"></span>
                            <span class="wifi-arc arc-3"></span>
                            <span class="wifi-dot"></span>

                        </div>

                    </div>

                    <!-- BRAND -->

                    <div class="brand">

                        <h1>
                            Lapor <span>WiFi</span>
                        </h1>

                        <p>
                            TEKNISI PANEL
                        </p>

                    </div>

                </div>


                <!-- TEXT -->

                <div class="welcome">

                    <span class="welcome-label">
                        SERVICE MAINTENANCE
                    </span>

                    <h2>
                        Laporkan Kendala<br>
                        WiFi dengan Mudah
                    </h2>

                    <p>
                        Sampaikan kendala jaringan WiFi Anda
                        dan pantau proses perbaikannya dengan mudah.
                    </p>

                </div>


                <!-- WIFI BESAR -->

                <div class="big-wifi">

                    <span class="big-arc big-arc-1"></span>
                    <span class="big-arc big-arc-2"></span>
                    <span class="big-arc big-arc-3"></span>
                    <span class="big-dot"></span>

                </div>


                <!-- FITUR -->

                <div class="features">

                    <span>
                        • Sistem Pelaporan WiFi
                    </span>

                    <span>
                        • Cepat &amp; Terorganisir
                    </span>

                </div>

            </div>

        </section>


        <!-- =========================
             PANEL KANAN
        ========================== -->

        <section class="login-right">

            <div class="login-form-container">

                <!-- HEADING -->

                <div class="form-heading">

                    <span class="form-label">
                        SELAMAT DATANG KEMBALI
                    </span>

                    <h2>
                        Masuk ke Akun
                    </h2>

                    <p>
                        Silakan masuk untuk melanjutkan ke sistem.
                    </p>

                </div>


                <!-- FORM -->

                <form
                    action="{{ route('teknisi.login.store') }}"
                    method="POST"
                    id="loginForm"
                >

                    @csrf


                    <!-- EMAIL -->

                    <div class="form-group">

                        <label for="email">
                            Email
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon user-icon">
                                ●
                            </span>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="Masukkan email"
                                value="{{ old('email') }}"
                                autocomplete="username"
                                required
                            >

                        </div>

                    </div>


                    <!-- PASSWORD -->

                    <div class="form-group">

                        <label for="password">
                            Password
                        </label>

                        <div class="input-wrapper">

                            <span class="input-icon">
                                •
                            </span>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="show-password"
                                id="showPassword"
                            >
                                Lihat
                            </button>

                        </div>

                    </div>


                    <!-- ERROR -->

                    <div
                        class="login-message"
                        id="loginMessage"
                    >

                        @if ($errors->any())

                            {{ $errors->first() }}

                        @endif

                    </div>


                    <!-- SUCCESS -->

                    @if (session('success'))

                        <div class="login-message">
                            {{ session('success') }}
                        </div>

                    @endif


                    <!-- BUTTON -->

                    <button
                        type="submit"
                        class="login-button"
                        id="loginButton"
                    >

                        <span>
                            Masuk ke Panel
                        </span>

                        <span class="arrow">
                            →
                        </span>

                    </button>

                </form>


                <!-- FOOTER -->

                <div class="login-footer">

                    Lapor WiFi • Teknisi Panel

                </div>

            </div>

        </section>

    </div>


    <!-- JAVASCRIPT -->

    <script src="{{ asset('teknisi/js/login.js') }}"></script>

</body>

</html>