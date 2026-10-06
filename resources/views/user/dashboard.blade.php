<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Service Maintenance</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

<div class="app-layout">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            <div class="brand-mark">W</div>
            <div>
                <strong>Network</strong>
                <p>Service</p>
            </div>
        </div>

        <div class="sidebar-user">
            <div class="sidebar-avatar" id="sidebarAvatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'P',0,1)) }}
            </div>

            <div>
                <strong id="sidebarName">{{ auth()->user()->name ?? 'Pengguna' }}</strong>
                <span>Pengguna</span>
            </div>
        </div>

        <nav class="sidebar-nav">

            <span class="nav-title">MENU UTAMA</span>

            <a href="{{ route('user.dashboard') }}" class="nav-link active">
                <span>⌂</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('user.buat-laporan') }}" class="nav-link">
                <span>＋</span>
                <span>Buat Laporan</span>
            </a>

            <a href="{{ route('user.laporan') }}" class="nav-link">
                <span>▤</span>
                <span>Laporan Saya</span>
            </a>

            <span class="nav-title nav-title-space">AKUN</span>

            <a href="{{ route('user.profil') }}" class="nav-link">
                <span>♙</span>
                <span>Profil</span>
            </a>

        </nav>

        <div class="sidebar-bottom">

           <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit" class="logout-button">
        <span>↪</span>
        <span>Keluar</span>
    </button>
</form>

        </div>

    </aside>

    <!-- Main -->
    <main class="main-content">

        <header class="topbar">

            <div>
                <span class="page-label">MENU UTAMA</span>
                <h1>Dashboard</h1>
            </div>

            <a href="{{ route('user.profil') }}" class="top-profile">

                <div class="top-avatar" id="topAvatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'P',0,1)) }}
                </div>

                <div>
                    <strong id="topName">{{ auth()->user()->name ?? 'Pengguna' }}</strong>
                    <span>Akun Saya</span>
                </div>

            </a>

        </header>

        <!-- Welcome -->
        <section class="welcome-card">

            <div class="welcome-text">

                <span class="welcome-label">SELAMAT DATANG 👋</span>

                <h2>
                    Halo,
                    <span id="welcomeName">{{ auth()->user()->name ?? 'Pengguna' }}</span>
                </h2>

                <p>
                    Ada kendala dengan jaringan WiFi?
                    Buat laporan dan kami akan membantu menanganinya.
                </p>

                <a href="{{ route('user.buat-laporan') }}" class="primary-button">
                    ＋ Buat Laporan Baru
                </a>

            </div>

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

        <!-- Statistik -->
        <section class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon blue">▤</div>
                <div>
                    <span>Total Laporan</span>
                    <strong id="totalReports">{{ $totalReports ?? 0 }}</strong>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">◷</div>
                <div>
                    <span>Menunggu</span>
                    <strong id="waitingReports">{{ $waitingReports ?? 0 }}</strong>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">↻</div>
                <div>
                    <span>Diproses</span>
                    <strong id="processReports">{{ $processReports ?? 0 }}</strong>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">✓</div>
                <div>
                    <span>Selesai</span>
                    <strong id="completedReports">{{ $completedReports ?? 0 }}</strong>
                </div>
            </div>

        </section>

        <!-- Konten -->
        <section class="dashboard-grid">

            <!-- Laporan Terbaru -->
            <div class="content-card recent-card">

                <div class="card-header">

                    <div>
                        <span class="section-label">AKTIVITAS</span>
                        <h2>Laporan Terbaru</h2>
                    </div>

                    <a href="{{ route('user.laporan') }}">Lihat Semua →</a>

                </div>

                <div id="recentReports" class="recent-list">

                    @forelse($recentReports ?? [] as $laporan)

                        <div class="recent-item">

                            <div class="recent-icon">
                                📄
                            </div>

                            <div class="recent-content">

                                <strong>{{ $laporan->judul }}</strong>

                                <span>
                                    {{ $laporan->status }} •
                                    {{ $laporan->created_at->format('d M Y') }}
                                </span>

                            </div>

                        </div>

                    @empty

                        <div class="recent-item">

                            <div class="recent-content">

                                <strong>Belum ada laporan</strong>

                                <span>Silakan buat laporan pertama Anda.</span>

                            </div>

                        </div>

                    @endforelse

                </div>

            </div>

            <!-- Status Guide -->
            <div class="content-card guide-card">

                <div class="card-header">

                    <div>
                        <span class="section-label">INFORMASI</span>
                        <h2>Status Laporan</h2>
                    </div>

                </div>

                <div class="status-guide">

                    <div class="guide-item">

                        <span class="guide-dot waiting"></span>

                        <div>
                            <strong>Menunggu</strong>
                            <p>Laporan sedang menunggu pemeriksaan admin.</p>
                        </div>

                    </div>

                    <div class="guide-item">

                        <span class="guide-dot process"></span>

                        <div>
                            <strong>Diproses</strong>
                            <p>Teknisi sedang menangani kendala Anda.</p>
                        </div>

                    </div>

                    <div class="guide-item">

                        <span class="guide-dot completed"></span>

                        <div>
                            <strong>Selesai</strong>
                            <p>Kendala telah selesai ditangani.</p>
                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>