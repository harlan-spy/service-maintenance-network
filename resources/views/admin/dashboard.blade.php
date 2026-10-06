<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - Lapor WiFi</title>

    <!-- CSS GLOBAL -->
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">

    <!-- CSS KHUSUS DASHBOARD -->
    <link rel="stylesheet" href="{{ asset('admin/css/dashboard.css') }}">
</head>

<body>

<div class="admin-layout">

    <!-- ================= SIDEBAR ================= -->
    <aside class="sidebar">

        <div class="sidebar-brand">

            <div class="brand-icon">
                LW
            </div>

            <div>
                <h2>Maintenance</h2>
                <span>Admin Panel</span>
            </div>

        </div>


        <nav class="sidebar-menu">

            <p class="menu-title">
                MENU UTAMA
            </p>


            <!-- DASHBOARD -->
            <a href="{{ route('admin.dashboard') }}"
               class="menu-item active">

                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                    </svg>
                </span>

                <span>Dashboard</span>

            </a>


            <!-- LAPORAN -->
            <a href="{{ route('admin.laporan') }}"
               class="menu-item">

                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 4h16v16H4z"></path>
                        <path d="M8 8h8"></path>
                        <path d="M8 12h8"></path>
                        <path d="M8 16h5"></path>
                    </svg>
                </span>

                <span>Laporan</span>

            </a>


            <!-- TEKNISI -->
            <a href="{{ route('admin.teknisi') }}"
               class="menu-item">

                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="7" r="4"></circle>
                        <path d="M4 21c0-4 3-7 8-7s8 3 8 7"></path>
                    </svg>
                </span>

                <span>Teknisi</span>

            </a>


            <!-- PELANGGAN -->
            <a href="{{ route('admin.pelanggan') }}"
               class="menu-item">

                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="9" cy="8" r="3"></circle>
                        <circle cx="17" cy="9" r="2.5"></circle>
                        <path d="M3 20c0-3.5 2.5-6 6-6s6 2.5 6 6"></path>
                        <path d="M15 14c3.5 0 6 2 6 6"></path>
                    </svg>
                </span>

                <span>Pelanggan</span>

            </a>


            <p class="menu-title account-title">
                AKUN
            </p>


            <!-- LOGOUT -->
            <form action="{{ route('logout') }}"
                  method="POST">

                @csrf

                 <button
                    type="submit"
                    class="menu-item logout-item"
                    style="width:100%; border:0; background:none; cursor:pointer; text-align:left;"
                >

                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M10 17l5-5-5-5"></path>
                            <path d="M15 12H3"></path>
                            <path d="M21 3v18"></path>
                        </svg>
                    </span>

                    <span>Logout</span>

                </button>

            </form>

        </nav>


        <!-- SIDEBAR FOOTER -->
        <div class="sidebar-footer">

            <div class="sidebar-user">

                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>

                <div>
                    <strong>
                        {{ auth()->user()->name ?? 'Admin' }}
                    </strong>

                    <span>
                        Administrator
                    </span>
                </div>

            </div>

        </div>

    </aside>



    <!-- ================= MAIN CONTENT ================= -->
    <main class="main-content">


        <!-- ================= TOPBAR ================= -->
        <header class="topbar">

            <div class="topbar-left">

                <button class="mobile-menu-button">

                    <svg viewBox="0 0 24 24">
                        <path d="M4 6h16"></path>
                        <path d="M4 12h16"></path>
                        <path d="M4 18h16"></path>
                    </svg>

                </button>


                <div class="search-box">

                    <svg viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="M20 20l-4-4"></path>
                    </svg>

                    <input
                        type="text"
                        placeholder="Cari laporan, pelanggan, teknisi..."
                    >

                </div>

            </div>


            <div class="topbar-right">

                <button class="notification-button">

                    <svg viewBox="0 0 24 24">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                        <path d="M10 21h4"></path>
                    </svg>

                    <span class="notification-dot"></span>

                </button>


                <div class="topbar-profile">

                    <div class="profile-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>

                    <div class="profile-info">

                        <strong>
                            {{ auth()->user()->name ?? 'Admin' }}
                        </strong>

                        <span>
                            Administrator
                        </span>

                    </div>

                    <svg class="profile-arrow"
                         viewBox="0 0 24 24">

                        <path d="M6 9l6 6 6-6"></path>

                    </svg>

                </div>

            </div>

        </header>



        <!-- ================= PAGE CONTENT ================= -->
        <section class="page-content">


            <!-- BREADCRUMB -->
            <div class="breadcrumb">

                <span>
                    Dashboard
                </span>

            </div>


            <!-- PAGE HEADER -->
            <div class="page-header">

                <div>

                    <h1>
                        Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}
                    </h1>

                    <p>
                        Pantau dan kelola seluruh layanan maintenance WiFi.
                    </p>

                </div>


                <div class="date-box">

                    <svg viewBox="0 0 24 24">
                        <rect x="3"
                              y="4"
                              width="18"
                              height="17"
                              rx="2">
                        </rect>

                        <path d="M16 2v4"></path>
                        <path d="M8 2v4"></path>
                        <path d="M3 10h18"></path>
                    </svg>

                    <span>
                        {{ now()->translatedFormat('d F Y') }}
                    </span>

                </div>

            </div>



            <!-- ================= STATISTIC CARDS ================= -->
            <div class="stat-grid">


                <!-- TOTAL -->
                <div class="stat-card stat-purple">

                    <div class="stat-card-top">

                        <div>

                            <p>
                                Total Laporan
                            </p>

                            <h2>
                                {{ $totalReports }}
                            </h2>

                        </div>


                        <div class="stat-icon">

                            <svg viewBox="0 0 24 24">
                                <path d="M4 4h16v16H4z"></path>
                                <path d="M8 8h8"></path>
                                <path d="M8 12h6"></path>
                                <path d="M8 16h4"></path>
                            </svg>

                        </div>

                    </div>


                    <div class="stat-footer">

                        <span class="stat-up">
                            {{ $totalReports }}
                        </span>

                        <span>
                            total laporan
                        </span>

                    </div>

                </div>



                <!-- WAITING -->
                <div class="stat-card stat-orange">

                    <div class="stat-card-top">

                        <div>

                            <p>
                                Menunggu
                            </p>

                            <h2>
                                {{ $waitingReports }}
                            </h2>

                        </div>


                        <div class="stat-icon">

                            <svg viewBox="0 0 24 24">

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="8">
                                </circle>

                                <path d="M12 7v5l3 2"></path>

                            </svg>

                        </div>

                    </div>


                    <div class="stat-footer">

                        <span class="stat-neutral">
                            Menunggu
                        </span>

                        <span>
                            ditangani
                        </span>

                    </div>

                </div>



                <!-- PROCESS -->
                <div class="stat-card stat-blue">

                    <div class="stat-card-top">

                        <div>

                            <p>
                                Sedang Diproses
                            </p>

                            <h2>
                                {{ $processReports }}
                            </h2>

                        </div>


                        <div class="stat-icon">

                            <svg viewBox="0 0 24 24">

                                <path d="M12 3a9 9 0 1 0 9 9"></path>

                                <path d="M12 3v6l4 2"></path>

                            </svg>

                        </div>

                    </div>


                    <div class="stat-footer">

                        <span class="stat-neutral">
                            Aktif
                        </span>

                        <span>
                            sedang diproses
                        </span>

                    </div>

                </div>



                <!-- DONE -->
                <div class="stat-card stat-green">

                    <div class="stat-card-top">

                        <div>

                            <p>
                                Selesai
                            </p>

                            <h2>
                                {{ $completedReports }}
                            </h2>

                        </div>


                        <div class="stat-icon">

                            <svg viewBox="0 0 24 24">

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="8">
                                </circle>

                                <path d="M8 12l3 3 5-6"></path>

                            </svg>

                        </div>

                    </div>


                    <div class="stat-footer">

                        <span class="stat-up">
                            Selesai
                        </span>

                        <span>
                            ditangani
                        </span>

                    </div>

                </div>

            </div>



            <!-- ================= CHART SECTION ================= -->
            <div class="dashboard-grid">


                <!-- BAR CHART -->
                <div class="dashboard-card chart-card">

                    <div class="card-header">

                        <div>

                            <h3>
                                Grafik Laporan
                            </h3>

                            <p>
                                Jumlah laporan dalam 7 hari terakhir
                            </p>

                        </div>


                        <select>

                            <option>
                                7 Hari
                            </option>

                            <option>
                                30 Hari
                            </option>

                            <option>
                                3 Bulan
                            </option>

                        </select>

                    </div>


                    <div class="chart-area">


                        <div class="chart-y">

                            <span>20</span>
                            <span>15</span>
                            <span>10</span>
                            <span>5</span>
                            <span>0</span>

                        </div>


                        <div class="chart-content">


                            <div class="chart-lines">

                                <div></div>
                                <div></div>
                                <div></div>
                                <div></div>
                                <div></div>

                            </div>


                            <div class="bars">

                                <div class="bar-column">

                                    <div class="bar"
                                         style="height:55%;">
                                    </div>

                                    <span>
                                        Sen
                                    </span>

                                </div>


                                <div class="bar-column">

                                    <div class="bar"
                                         style="height:75%;">
                                    </div>

                                    <span>
                                        Sel
                                    </span>

                                </div>


                                <div class="bar-column">

                                    <div class="bar"
                                         style="height:45%;">
                                    </div>

                                    <span>
                                        Rab
                                    </span>

                                </div>


                                <div class="bar-column">

                                    <div class="bar"
                                         style="height:85%;">
                                    </div>

                                    <span>
                                        Kam
                                    </span>

                                </div>


                                <div class="bar-column">

                                    <div class="bar"
                                         style="height:65%;">
                                    </div>

                                    <span>
                                        Jum
                                    </span>

                                </div>


                                <div class="bar-column">

                                    <div class="bar"
                                         style="height:95%;">
                                    </div>

                                    <span>
                                        Sab
                                    </span>

                                </div>


                                <div class="bar-column">

                                    <div class="bar"
                                         style="height:70%;">
                                    </div>

                                    <span>
                                        Min
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- DONUT -->
                <div class="dashboard-card status-card">

                    <div class="card-header">

                        <div>

                            <h3>
                                Status Laporan
                            </h3>

                            <p>
                                Distribusi status laporan
                            </p>

                        </div>

                    </div>


                    <div class="donut-wrapper">

                        <div class="donut-chart">

                            <div class="donut-center">

                                <strong>
                                    {{ $totalReports }}
                                </strong>

                                <span>
                                    Total
                                </span>

                            </div>

                        </div>

                    </div>


                    <div class="status-legend">


                        <div>

                            <span class="legend-dot waiting-dot"></span>

                            <span>
                                Menunggu
                            </span>

                            <strong>
                                {{ $waitingReports }}
                            </strong>

                        </div>


                        <div>

                            <span class="legend-dot process-dot"></span>

                            <span>
                                Diproses
                            </span>

                            <strong>
                                {{ $processReports }}
                            </strong>

                        </div>


                        <div>

                            <span class="legend-dot done-dot"></span>

                            <span>
                                Selesai
                            </span>

                            <strong>
                                {{ $completedReports }}
                            </strong>

                        </div>

                    </div>

                </div>

            </div>



            <!-- ================= RECENT REPORT ================= -->
            <div class="dashboard-card recent-card">


                <div class="card-header recent-header">

                    <div>

                        <h3>
                            Laporan Terbaru
                        </h3>

                        <p>
                            Daftar laporan maintenance terbaru
                        </p>

                    </div>


                    <a href="{{ route('admin.laporan') }}"
                       class="view-all">

                        Lihat Semua

                    </a>

                </div>



                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>

                                <th>No</th>
                                <th>ID Laporan</th>
                                <th>Pelanggan</th>
                                <th>Gangguan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($laporans as $laporan)

                                <tr>

                                    <!-- NO -->
                                    <td>
                                        {{ $loop->iteration }}
                                    </td>


                                    <!-- ID -->
                                    <td>

                                        <strong>
                                            #LAP-{{ str_pad($laporan->id, 3, '0', STR_PAD_LEFT) }}
                                        </strong>

                                    </td>


                                    <!-- CUSTOMER -->
                                    <td>

                                        <div class="customer-cell">

                                            <div class="customer-avatar">

                                                {{ strtoupper(
                                                    substr(
                                                        $laporan->user->name ?? 'U',
                                                        0,
                                                        1
                                                    )
                                                ) }}

                                            </div>


                                            <span>

                                                {{ $laporan->user->name ?? 'User' }}

                                            </span>

                                        </div>

                                    </td>


                                    <!-- GANGGUAN -->
                                    <td>

                                        {{ $laporan->judul
                                            ?? $laporan->gangguan
                                            ?? '-' }}

                                    </td>


                                    <!-- TANGGAL -->
                                    <td>

                                        {{ $laporan->created_at
                                            ? $laporan->created_at->format('d M Y')
                                            : '-' }}

                                    </td>


                                    <!-- STATUS -->
                                    <td>

                                        @php
                                            $statusClass = match ($laporan->status) {
                                                'Menunggu' => 'waiting',
                                                'Diproses' => 'process',
                                                'Selesai' => 'done',
                                                default => ''
                                            };
                                        @endphp

                                        <span class="status-badge {{ $statusClass }}">

                                            {{ $laporan->status ?? '-' }}

                                        </span>

                                    </td>


                                    <!-- ACTION -->
                                    <td>

                                        <a
                                            href="{{ route('admin.detail-laporan', $laporan->id) }}"
                                            class="detail-button"
                                        >
                                            Detail
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7"
                                        style="text-align: center;">

                                        Belum ada laporan.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

    </main>

</div>

</body>

</html>