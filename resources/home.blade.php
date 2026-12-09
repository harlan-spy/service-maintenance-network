<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Service Maintenance - Lapor WiFi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>

<body>

<div class="app-layout">

    {{-- =========================================================
        SIDEBAR
    ========================================================== --}}
    <aside class="sidebar">

        <div class="sidebar-brand">
            <div class="brand-mark">
                W
            </div>

            <div>
                <strong>Service</strong>
                <span>Maintenance</span>
            </div>
        </div>

        <div class="sidebar-user">

            <div class="sidebar-avatar">
                G
            </div>

            <div>
                <strong>Guest</strong>
                <span>Pengunjung</span>
            </div>

        </div>

        <nav class="sidebar-nav">

            <span class="nav-title">
                MENU UTAMA
            </span>

            <a href="{{ route('home') }}" class="nav-link active">
                <span>⌂</span>
                <span>Beranda</span>
            </a>

            <a href="{{ route('login') }}" class="nav-link">
                <span>↪</span>
                <span>Login</span>
            </a>

            <a href="{{ route('register') }}" class="nav-link">
                <span>＋</span>
                <span>Daftar</span>
            </a>

            <span class="nav-title nav-title-space">
                INFORMASI
            </span>

            <div class="nav-link" style="cursor: default;">
                <span>✓</span>
                <span>Layanan WiFi</span>
            </div>

        </nav>

        <div class="sidebar-bottom">

            <a
                href="{{ route('login') }}"
                class="logout-button"
                style="text-decoration: none;"
            >
                <span>↪</span>
                <span>Masuk ke Akun</span>
            </a>

        </div>

    </aside>


    {{-- =========================================================
        MAIN CONTENT
    ========================================================== --}}
    <main class="main-content">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div>

                <span class="page-label">
                    SERVICE MAINTENANCE
                </span>

                <h1>
                    Beranda
                </h1>

            </div>

            <a
                href="{{ route('login') }}"
                class="top-profile"
                style="text-decoration: none;"
            >

                <div class="top-avatar">
                    G
                </div>

                <div>

                    <strong>
                        Guest
                    </strong>

                    <span>
                        Masuk ke Akun
                    </span>

                </div>

            </a>

        </header>


        {{-- =========================================================
            WELCOME
        ========================================================== --}}
        <section class="welcome-card">

            <div class="welcome-text">

                <span class="welcome-label">
                    SELAMAT DATANG 👋
                </span>

                <h2>
                    Layanan
                    <span>
                        Service Maintenance
                    </span>
                </h2>

                <p>
                    Mengalami kendala dengan jaringan WiFi?
                    Laporkan gangguan Anda dengan mudah dan
                    pantau proses penanganannya melalui sistem
                    Service Maintenance.
                </p>

                <div style="
                    display: flex;
                    gap: 12px;
                    flex-wrap: wrap;
                    margin-top: 24px;
                ">

                    <a
                        href="{{ route('login') }}"
                        class="primary-button"
                        style="text-decoration: none;"
                    >
                        ↪ Login untuk Melapor
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="primary-button"
                        style="
                            text-decoration: none;
                            background: transparent;
                            color: inherit;
                            border: 1px solid currentColor;
                        "
                    >
                        ＋ Buat Akun
                    </a>

                </div>

            </div>


            {{-- ILUSTRASI ROUTER --}}
            <div class="welcome-illustration">

                <div class="router">

                    <div class="router-light"></div>
                    <div class="router-light"></div>
                    <div class="router-light"></div>

                    <div class="router-antenna"></div>
                    <div class="router-antenna second"></div>

                </div>

                <div class="signal signal-one"></div>
                <div class="signal signal-two"></div>
                <div class="signal signal-three"></div>

            </div>

        </section>


        {{-- =========================================================
            INFORMASI LAYANAN
        ========================================================== --}}
        <section class="stats-grid">

            <div class="stat-card">

                <div class="stat-icon blue">
                    ✓
                </div>

                <div>

                    <span>
                        Pelaporan
                    </span>

                    <strong>
                        Mudah
                    </strong>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon orange">
                    ◷
                </div>

                <div>

                    <span>
                        Pemeriksaan
                    </span>

                    <strong>
                        Cepat
                    </strong>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon purple">
                    ↻
                </div>

                <div>

                    <span>
                        Proses
                    </span>

                    <strong>
                        Terpantau
                    </strong>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon green">
                    ✓
                </div>

                <div>

                    <span>
                        Penyelesaian
                    </span>

                    <strong>
                        Terdata
                    </strong>

                </div>

            </div>

        </section>


        {{-- =========================================================
            KONTEN
        ========================================================== --}}
        <section class="dashboard-grid">


            {{-- CARA MENGGUNAKAN --}}
            <div class="content-card recent-card">

                <div class="card-header">

                    <div>

                        <span class="section-label">
                            CARA MENGGUNAKAN
                        </span>

                        <h2>
                            Buat Laporan
                        </h2>

                    </div>

                </div>


                <div class="recent-list">


                    <div class="recent-item">

                        <div class="recent-icon">
                            1
                        </div>

                        <div class="recent-content">

                            <strong>
                                Buat akun
                            </strong>

                            <span>
                                Daftarkan akun Anda terlebih dahulu
                                untuk menggunakan layanan pelaporan.
                            </span>

                        </div>

                    </div>


                    <div class="recent-item">

                        <div class="recent-icon">
                            2
                        </div>

                        <div class="recent-content">

                            <strong>
                                Login
                            </strong>

                            <span>
                                Masuk menggunakan akun yang sudah
                                Anda daftarkan.
                            </span>

                        </div>

                    </div>


                    <div class="recent-item">

                        <div class="recent-icon">
                            3
                        </div>

                        <div class="recent-content">

                            <strong>
                                Kirim laporan
                            </strong>

                            <span>
                                Isi detail gangguan WiFi dan kirim
                                laporan kepada admin.
                            </span>

                        </div>

                    </div>


                    <div class="recent-item">

                        <div class="recent-icon">
                            4
                        </div>

                        <div class="recent-content">

                            <strong>
                                Pantau laporan
                            </strong>

                            <span>
                                Lihat status laporan Anda melalui
                                halaman Laporan Saya.
                            </span>

                        </div>

                    </div>


                </div>

            </div>


            {{-- STATUS LAPORAN --}}
            <div class="content-card guide-card">

                <div class="card-header">

                    <div>

                        <span class="section-label">
                            INFORMASI
                        </span>

                        <h2>
                            Status Laporan
                        </h2>

                    </div>

                </div>


                <div class="status-guide">


                    <div class="guide-item">

                        <span class="guide-dot waiting"></span>

                        <div>

                            <strong>
                                Menunggu
                            </strong>

                            <p>
                                Laporan sudah diterima dan sedang
                                menunggu pemeriksaan admin.
                            </p>

                        </div>

                    </div>


                    <div class="guide-item">

                        <span class="guide-dot process"></span>

                        <div>

                            <strong>
                                Diproses
                            </strong>

                            <p>
                                Laporan sedang ditangani sesuai
                                proses maintenance.
                            </p>

                        </div>

                    </div>


                    <div class="guide-item">

                        <span class="guide-dot completed"></span>

                        <div>

                            <strong>
                                Selesai
                            </strong>

                            <p>
                                Gangguan telah selesai ditangani
                                dan laporan dinyatakan selesai.
                            </p>

                        </div>

                    </div>


                </div>

            </div>

        </section>


        {{-- =========================================================
            LOGIN / REGISTER CTA
        ========================================================== --}}
        <section
            class="content-card"
            style="
                margin-top: 24px;
                text-align: center;
                padding: 32px;
            "
        >

            <span class="section-label">
                BUTUH BANTUAN?
            </span>

            <h2 style="margin-top: 8px;">
                Mulai gunakan layanan kami
            </h2>

            <p style="margin: 10px 0 24px;">
                Login untuk membuat laporan dan memantau
                status penanganan gangguan WiFi Anda.
            </p>

            <div
                style="
                    display: flex;
                    justify-content: center;
                    gap: 12px;
                    flex-wrap: wrap;
                "
            >

                <a
                    href="{{ route('login') }}"
                    class="primary-button"
                    style="text-decoration: none;"
                >
                    Login
                </a>

                <a
                    href="{{ route('register') }}"
                    class="primary-button"
                    style="
                        text-decoration: none;
                        background: transparent;
                        color: inherit;
                        border: 1px solid currentColor;
                    "
                >
                    Daftar Sekarang
                </a>

            </div>

        </section>

    </main>

</div>


<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>