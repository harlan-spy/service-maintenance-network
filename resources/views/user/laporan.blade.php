<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saya - Service Maintenance</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/laporan.css') }}">
</head>
<body>

<div class="app-layout">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            <div class="brand-mark">W</div>
            <div>
                <strong>Network</strong>
                <span>Service</span>
            </div>
        </div>

        <div class="sidebar-user">

            <div class="sidebar-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'P',0,1)) }}
            </div>

            <div>
                <strong>{{ auth()->user()->name ?? 'Pengguna' }}</strong>
                <span>Pengguna</span>
            </div>

        </div>

        <nav class="sidebar-nav">

            <span class="nav-title">MENU UTAMA</span>

            <a href="{{ route('user.dashboard') }}" class="nav-link">
                <span>⌂</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('user.buat-laporan') }}" class="nav-link">
                <span>＋</span>
                <span>Buat Laporan</span>
            </a>

            <a href="{{ route('user.laporan') }}" class="nav-link active">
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
                <h1>Laporan Saya</h1>
            </div>

            <a href="{{ route('user.profil') }}" class="top-profile">

                <div class="top-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'P',0,1)) }}
                </div>

                <div>
                    <strong>{{ auth()->user()->name ?? 'Pengguna' }}</strong>
                    <span>Akun Saya</span>
                </div>

            </a>

        </header>

        <!-- Card -->
        <section class="content-card reports-card">

            <div class="reports-heading">

                <div>

                    <span class="section-label">RIWAYAT</span>

                    <h2>Semua Laporan</h2>

                    <p>Pantau seluruh laporan kendala yang pernah Anda buat.</p>

                </div>

                <a href="{{ route('user.buat-laporan') }}" class="primary-button">
                    ＋ Buat Laporan
                </a>

            </div>

            <!-- Filter -->
            <div class="report-filters">

                <div class="search-box">

                    <span>⌕</span>

                    <input
                        type="text"
                        id="reportSearch"
                        placeholder="Cari laporan...">

                </div>

                <select id="statusFilter">

                    <option value="all">Semua Status</option>
                    <option value="Menunggu">Menunggu</option>
                    <option value="Diproses">Diproses</option>
                    <option value="Selesai">Selesai</option>

                </select>

            </div>

            <!-- Daftar Laporan -->
            <div id="reportList" class="report-list">

                @forelse($laporans ?? [] as $laporan)

                    <div class="report-item" data-status="{{ $laporan->status }}">

                        <div class="report-content">

                            <div class="report-header">

                                <strong>{{ $laporan->judul }}</strong>

                                <span class="status-badge status-{{ strtolower($laporan->status) }}">
                                    {{ $laporan->status }}
                                </span>

                            </div>

                            <div class="report-meta">

                                <span>📍 {{ $laporan->alamat }}</span>

                                <span>🖥 {{ $laporan->perangkat }}</span>

                                <span>📅 {{ $laporan->created_at->format('d M Y') }}</span>

                            </div>

                            <p class="report-description">
                                {{ Str::limit($laporan->deskripsi,120) }}
                            </p>

                        </div>

                        <div class="report-action">

                            <a href="{{ route('user.detail-laporan',['id'=>$laporan->id]) }}"
                               class="secondary-button">

                                Detail

                            </a>

                        </div>

                    </div>

                @empty

                    <div class="empty-report">

                        <h3>Belum ada laporan</h3>

                        <p>Silakan buat laporan pertama Anda.</p>

                        <a href="{{ route('user.buat-laporan') }}"
                           class="primary-button">

                            Buat Laporan

                        </a>

                    </div>

                @endforelse

            </div>

        </section>

    </main>

</div>

<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>