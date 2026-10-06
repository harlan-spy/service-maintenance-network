<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan - Service Maintenance</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/detail-laporan.css') }}">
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
                <h1>Detail Laporan</h1>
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

        <div class="detailReport">

            <div class="detail-top">

                <a href="{{ route('user.laporan') }}" class="back-link">
                    ← Kembali ke Laporan
                </a>

                <div class="detail-status">

                    <span class="status-badge">
                        {{ $laporan->status ?? 'Menunggu' }}
                    </span>

                </div>

            </div>

            <!-- Detail -->
            <section class="content-card detail-main-card">

                <div class="detail-heading">

                    <div>

                        <span class="section-label">DETAIL LAPORAN</span>

                        <h2>{{ $laporan->judul ?? '-' }}</h2>

                        <span class="report-id">
                            LPR-{{ str_pad($laporan->id ?? 0,6,'0',STR_PAD_LEFT) }}
                        </span>

                    </div>

                    <div class="priority-box">

                        <span>Prioritas</span>

                        <strong>{{ $laporan->prioritas ?? 'Sedang' }}</strong>

                    </div>

                </div>

                <div class="detail-info-grid">

                    <div class="info-box">
                        <span>Lokasi</span>
                        <strong>{{ $laporan->alamat ?? '-' }}</strong>
                    </div>

                    <div class="info-box">
                        <span>Jenis Kendala</span>
                        <strong>{{ $laporan->judul ?? '-' }}</strong>
                    </div>

                    <div class="info-box">
                        <span>Perangkat</span>
                        <strong>{{ $laporan->perangkat ?? '-' }}</strong>
                    </div>

                    <div class="info-box">
                        <span>Dibuat</span>
                        <strong>{{ isset($laporan) ? $laporan->created_at->format('d M Y H:i') : '-' }}</strong>
                    </div>

                </div>

                <div class="description-box">

                    <span>Deskripsi Kendala</span>

                    <p>{{ $laporan->deskripsi ?? '-' }}</p>

                </div>

            </section>

            <div class="detail-bottom-grid">

                <!-- Timeline -->
                <section class="content-card timeline-card">

                    <div class="card-header">

                        <div>
                            <span class="section-label">PROSES</span>
                            <h2>Status Perbaikan</h2>
                        </div>

                    </div>

                    <div class="timeline">

                        <div class="timeline-item active">

                            <div class="timeline-marker">✓</div>

                            <div>

                                <strong>Laporan Dibuat</strong>

                                <span>
                                    {{ isset($laporan) ? $laporan->created_at->format('d M Y H:i') : '' }}
                                </span>

                            </div>

                        </div>

                        <div class="timeline-line"></div>

                        <div class="timeline-item {{ in_array($laporan->status ?? '', ['Diproses','Selesai']) ? 'active' : '' }}">

                            <div class="timeline-marker">2</div>

                            <div>

                                <strong>Diproses</strong>

                                <span>
                                    Teknisi sedang menangani laporan.
                                </span>

                            </div>

                        </div>

                        <div class="timeline-line"></div>

                        <div class="timeline-item {{ ($laporan->status ?? '') == 'Selesai' ? 'active' : '' }}">

                            <div class="timeline-marker">3</div>

                            <div>

                                <strong>Selesai</strong>

                                <span>
                                    Kendala telah selesai diperbaiki.
                                </span>

                            </div>

                        </div>

                    </div>

                </section>

                <!-- Teknisi -->
                <section class="content-card technician-card">

                    <div class="card-header">

                        <div>
                            <span class="section-label">PERBAIKAN</span>
                            <h2>Teknisi</h2>
                        </div>

                    </div>

                    @php
                        $perbaikan = $laporan->perbaikans->first() ?? null;
                    @endphp

                    @if($perbaikan && $perbaikan->teknisi)

                        <div class="technician-info">

                            <div class="technician-avatar">
                                {{ strtoupper(substr($perbaikan->teknisi->nama,0,1)) }}
                            </div>

                            <div>

                                <strong>{{ $perbaikan->teknisi->nama }}</strong>

                                <p>{{ $perbaikan->teknisi->spesialisasi }}</p>

                            </div>

                        </div>

                    @else

                        <div class="technician-info">

                            <div class="technician-avatar">?</div>

                            <div>

                                <strong>Belum Ditugaskan</strong>

                                <p>Teknisi akan ditentukan oleh admin.</p>

                            </div>

                        </div>

                    @endif

                    <div class="admin-note">

                        <span>Catatan Admin</span>

                        <p>{{ $perbaikan->perintah_admin ?? 'Belum ada catatan dari admin.' }}</p>

                    </div>

                    @if($perbaikan && $perbaikan->catatan_teknisi)

                        <div class="admin-note">

                            <span>Catatan Teknisi</span>

                            <p>{{ $perbaikan->catatan_teknisi }}</p>

                        </div>

                    @endif

                </section>

            </div>

        </div>

    </main>

</div>

<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>