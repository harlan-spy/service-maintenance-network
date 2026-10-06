<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ganti Akun - Lapor WiFi</title>

    <link
        rel="stylesheet"
        href="{{ asset('teknisi/css/teknisi.css') }}"
    >

    <link
        rel="stylesheet"
        href="{{ asset('teknisi/css/akun.css') }}"
    >

</head>

<body>

<div class="layout">

    <!-- ================= SIDEBAR ================= -->

    <aside class="sidebar">

        <div class="sidebar-logo">

            <div class="wifi-icon">

                <span></span>
                <span></span>
                <span></span>

            </div>

            <div>

                <h2>
                    Lapor <span>WiFi</span>
                </h2>

                <p>
                    TEKNISI PANEL
                </p>

            </div>

        </div>


        <nav class="sidebar-nav">

            <!-- DASHBOARD -->

            <a
                href="{{ route('teknisi.dashboard') }}"
                class="nav-item"
            >

                <span class="nav-icon">⌂</span>

                <span>
                    Dashboard
                </span>

            </a>


            <!-- TUGAS SAYA -->

            <a
                href="{{ route('teknisi.tugas') }}"
                class="nav-item"
            >

                <span class="nav-icon">✓</span>

                <span>
                    Tugas Saya
                </span>

                <span class="notification">
                    {{ $menunggu ?? 0 }}
                </span>

            </a>


            <!-- RIWAYAT -->

            <a
                href="{{ route('teknisi.riwayat') }}"
                class="nav-item"
            >

                <span class="nav-icon">↺</span>

                <span>
                    Riwayat
                </span>

            </a>


            <!-- GANTI AKUN -->

            <a
                href="{{ route('teknisi.akun') }}"
                class="nav-item active"
            >

                <span class="nav-icon">⚙</span>

                <span>
                    Ganti Akun
                </span>

            </a>

        </nav>


        <!-- ================= CURRENT USER ================= -->

        <div class="sidebar-bottom">

            <div class="sidebar-current-user">

                <div
                    class="mini-avatar"
                    data-tech-initial
                >
                    {{ strtoupper(substr($teknisi->nama, 0, 2)) }}
                </div>

                <div>

                    <strong data-tech-name>
                        {{ $teknisi->nama }}
                    </strong>

                    <span data-tech-code>
                        Teknisi #{{ str_pad($teknisi->id, 3, '0', STR_PAD_LEFT) }}
                    </span>

                </div>

            </div>

        </div>

    </aside>


    <!-- ================= MAIN ================= -->

    <main class="main-content">


        <!-- ================= TOPBAR ================= -->

        <header class="topbar">

            <div class="topbar-title">

                <p>
                    PANEL TEKNISI
                </p>

                <h1>
                    Ganti Akun
                </h1>

            </div>


            <div class="technician-profile">

                <div
                    class="profile-avatar"
                    data-tech-initial
                >
                    {{ strtoupper(substr($teknisi->nama, 0, 2)) }}
                </div>

                <div class="profile-info">

                    <strong data-tech-name>
                        {{ $teknisi->nama }}
                    </strong>

                    <span data-tech-code>
                        Teknisi #{{ str_pad($teknisi->id, 3, '0', STR_PAD_LEFT) }}
                    </span>

                </div>

                <span class="profile-arrow">
                    ⌄
                </span>

            </div>

        </header>


        <!-- ================= CONTENT ================= -->

        <section class="page-section">


            <!-- ================= HEADING ================= -->

            <div class="section-heading">

                <span class="section-label">
                    ACCOUNT
                </span>

                <h2>
                    Keluar dari Akun
                </h2>

                <p>
                    Keluar dari akun teknisi yang sedang digunakan
                    untuk menggunakan akun lainnya.
                </p>

            </div>


            <!-- ================= AKUN AKTIF ================= -->

            <div class="account-current-card">

                <div class="account-current-icon">
                    ➜
                </div>

                <div class="account-current-info">

                    <span class="section-label">
                        AKUN YANG SEDANG LOGIN
                    </span>

                    <h3 data-tech-name>
                        {{ $teknisi->nama }}
                    </h3>

                    <p data-tech-code>
                        Teknisi #{{ str_pad($teknisi->id, 3, '0', STR_PAD_LEFT) }}
                    </p>

                </div>

            </div>


            <!-- ================= LOGOUT ================= -->

            <div class="logout-card">

                <h3>
                    Ingin menggunakan akun lain?
                </h3>

                <p>
                    Kamu harus keluar terlebih dahulu.
                    Setelah keluar, kamu akan diarahkan ke halaman
                    login untuk masuk menggunakan akun teknisi lainnya.
                </p>


                <!-- LOGOUT LARAVEL -->

                <form
                    action="{{ route('logout') }}"
                    method="POST"
                >

                    @csrf

                    <button
                        type="submit"
                        class="logout-button"
                    >

                        Keluar & Ganti Akun

                        <span>
                            →
                        </span>

                    </button>

                </form>

            </div>

        </section>


        <!-- ================= FOOTER ================= -->

        <footer>

            Lapor WiFi • Teknisi Panel

        </footer>

    </main>

</div>


<!-- ================= JAVASCRIPT ================= -->

<script
    src="{{ asset('teknisi/js/teknisi.js') }}"
></script>

</body>

</html>