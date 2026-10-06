<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat - Lapor WiFi</title>

    <link
        rel="stylesheet"
        href="{{ asset('teknisi/css/teknisi.css') }}"
    >
</head>

<body>

<div class="layout">

    <!-- ================= SIDEBAR ================= -->
    <aside class="sidebar">

        <!-- LOGO -->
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


        <!-- ================= NAVIGATION ================= -->
        <nav class="sidebar-nav">

            <!-- DASHBOARD -->
            <a
                href="{{ route('teknisi.dashboard') }}"
                class="nav-item"
            >
                <span class="nav-icon">
                    ⌂
                </span>

                <span>
                    Dashboard
                </span>
            </a>


            <!-- TUGAS SAYA -->
            <a
                href="{{ route('teknisi.tugas') }}"
                class="nav-item"
            >
                <span class="nav-icon">
                    ✓
                </span>

                <span>
                    Tugas Saya
                </span>

                <span class="notification">
                    0
                </span>
            </a>


            <!-- RIWAYAT -->
            <a
                href="{{ route('teknisi.riwayat') }}"
                class="nav-item active"
            >
                <span class="nav-icon">
                    ↺
                </span>

                <span>
                    Riwayat
                </span>
            </a>


            <!-- GANTI AKUN -->
            <a
                href="{{ route('teknisi.akun') }}"
                class="nav-item"
            >
                <span class="nav-icon">
                    ⚙
                </span>

                <span>
                    Ganti Akun
                </span>
            </a>

        </nav>


        <!-- ================= CURRENT USER ================= -->
        <div class="sidebar-bottom">

            <div class="sidebar-current-user">

                <div class="mini-avatar">
                    {{ strtoupper(substr($teknisi->nama, 0, 2)) }}
                </div>

                <div>

                    <strong>
                        {{ $teknisi->nama }}
                    </strong>

                    <span>
                        Teknisi #{{ str_pad($teknisi->id, 3, '0', STR_PAD_LEFT) }}
                    </span>

                </div>

            </div>

        </div>

    </aside>


    <!-- ================= MAIN CONTENT ================= -->
    <main class="main-content">


        <!-- ================= TOPBAR ================= -->
        <header class="topbar">

            <div class="topbar-title">

                <p>
                    PANEL TEKNISI
                </p>

                <h1>
                    Riwayat
                </h1>

            </div>


            <!-- PROFILE -->
            <div class="technician-profile">

                <div class="profile-avatar">
                    {{ strtoupper(substr($teknisi->nama, 0, 2)) }}
                </div>

                <div class="profile-info">

                    <strong>
                        {{ $teknisi->nama }}
                    </strong>

                    <span>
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
                    HISTORY
                </span>

                <h2>
                    Riwayat Tugas
                </h2>

                <p>
                    Daftar laporan yang sudah diselesaikan.
                </p>

            </div>


            <!-- ================= HISTORY TABLE ================= -->
            <div class="content-card">

                <div class="history-table">


                    <!-- HEADER -->
                    <div class="history-row history-head">

                        <span>
                            ID LAPORAN
                        </span>

                        <span>
                            MASALAH
                        </span>

                        <span>
                            LOKASI
                        </span>

                        <span>
                            TANGGAL
                        </span>

                        <span>
                            STATUS
                        </span>

                    </div>


                    <!-- ================= DATA DATABASE ================= -->

                    @forelse ($perbaikans as $perbaikan)

                        <div class="history-row">

                            <strong>
                                LP{{ str_pad($perbaikan->laporan->id, 4, '0', STR_PAD_LEFT) }}
                            </strong>

                            <span>
                                {{ $perbaikan->laporan->judul }}
                            </span>

                            <span>
                                {{ $perbaikan->laporan->alamat }}
                            </span>

                            <span>
                                {{ $perbaikan->updated_at->format('d M Y') }}
                            </span>

                            <span class="status-badge completed-status">
                                {{ $perbaikan->status }}
                            </span>

                        </div>

                    @empty

                        <!-- ================= EMPTY STATE ================= -->

                        <div class="history-row">

                            <span>
                                Belum ada riwayat tugas.
                            </span>

                        </div>

                    @endforelse


                </div>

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