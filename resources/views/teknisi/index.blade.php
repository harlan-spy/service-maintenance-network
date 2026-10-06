<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Teknisi - Lapor WiFi</title>

    <link
        rel="stylesheet"
        href="{{ asset('teknisi/css/teknisi.css') }}"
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


        <!-- ================= NAVIGATION ================= -->

        <nav class="sidebar-nav">

            <!-- DASHBOARD -->

            <a
                href="{{ route('teknisi.dashboard') }}"
                class="nav-item active"
            >
                <span class="nav-icon">⌂</span>
                <span>Dashboard</span>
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
                    {{ $dikerjakan }}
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


            <!-- AKUN -->

            <a
                href="{{ route('teknisi.akun') }}"
                class="nav-item"
            >

                <span class="nav-icon">⚙</span>

                <span>
                    Ganti Akun
                </span>

            </a>

        </nav>


        <!-- ================= USER ================= -->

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
                    Dashboard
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


            <!-- ================= WELCOME ================= -->

            <div class="welcome-box">

                <div>

                    <span class="section-label">
                        SELAMAT DATANG
                    </span>

                    <h2>

                        Halo,

                        <span data-tech-name>
                            {{ $teknisi->nama }}
                        </span>

                        👋

                    </h2>

                    <p>
                        Berikut ringkasan tugas maintenance WiFi kamu hari ini.
                    </p>

                </div>


                <div class="welcome-icon">
                    ☁
                </div>

            </div>


            <!-- ================= STATISTIK ================= -->

            <div class="stats-grid">


                <!-- TOTAL TUGAS -->

                <div class="stat-card">

                    <div class="stat-icon total">
                        #
                    </div>

                    <div class="stat-info">

                        <span>
                            Total Tugas
                        </span>

                        <strong>
                            {{ $totalTugas }}
                        </strong>

                    </div>

                </div>


                <!-- MENUNGGU -->

                <div class="stat-card">

                    <div class="stat-icon incoming">
                        !
                    </div>

                    <div class="stat-info">

                        <span>
                            Menunggu
                        </span>

                        <strong>
                            {{ $menunggu }}
                        </strong>

                    </div>

                </div>


                <!-- DIKERJAKAN -->

                <div class="stat-card">

                    <div class="stat-icon process">
                        ↻
                    </div>

                    <div class="stat-info">

                        <span>
                            Dikerjakan
                        </span>

                        <strong>
                            {{ $dikerjakan }}
                        </strong>

                    </div>

                </div>


                <!-- SELESAI -->

                <div class="stat-card">

                    <div class="stat-icon completed">
                        ✓
                    </div>

                    <div class="stat-info">

                        <span>
                            Selesai
                        </span>

                        <strong>
                            {{ $selesai }}
                        </strong>

                    </div>

                </div>

            </div>


            <!-- ================= TUGAS TERBARU ================= -->

            <div class="content-card">

                <div class="card-header">

                    <div>

                        <h2>
                            Tugas Terbaru
                        </h2>

                    </div>


                    <a
                        href="{{ route('teknisi.tugas') }}"
                        class="view-all"
                    >
                        Lihat Semua →
                    </a>

                </div>


                <div class="task-list">


                    @forelse ($tugasTerbaru as $perbaikan)

                        <div class="task-item">


                            <div class="task-number">

                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}

                            </div>


                            <div class="task-content">


                                <div class="task-top">

                                    <h3>

                                        {{ $perbaikan->laporan->judul }}

                                    </h3>


                                    @if ($perbaikan->status === 'Menunggu')

                                        <span class="status-badge waiting">
                                            Menunggu
                                        </span>

                                    @elseif ($perbaikan->status === 'Diproses')

                                        <span class="status-badge process-status">
                                            Dikerjakan
                                        </span>

                                    @elseif ($perbaikan->status === 'Selesai')

                                        <span class="status-badge completed">
                                            Selesai
                                        </span>

                                    @else

                                        <span class="status-badge">
                                            {{ $perbaikan->status }}
                                        </span>

                                    @endif

                                </div>


                                <p>

                                    LP{{ str_pad($perbaikan->laporan->id, 4, '0', STR_PAD_LEFT) }}

                                    •

                                    {{ $perbaikan->laporan->alamat }}

                                </p>


                                <div class="task-meta">

                                    <span>

                                        👤

                                        {{ $perbaikan->laporan->user->name }}

                                    </span>


                                    <span>

                                        {{ $perbaikan->created_at->format('d M Y • H:i') }}

                                    </span>

                                </div>


                            </div>


                            <a
                                href="{{ route('teknisi.tugas') }}"
                                class="task-button"
                            >
                                Lihat
                            </a>


                        </div>

                    @empty


                        <div class="task-item">

                            <div class="task-number">
                                —
                            </div>

                            <div class="task-content">

                                <div class="task-top">

                                    <h3>
                                        Belum ada tugas
                                    </h3>

                                </div>

                                <p>
                                    Belum ada laporan yang ditugaskan kepada kamu.
                                </p>

                            </div>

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