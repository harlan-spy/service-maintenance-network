<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Laporan - Lapor WiFi</title>

    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/detail-laporan.css') }}">
</head>

<body>

<div class="admin-layout">

    {{-- =========================================================
        SIDEBAR
    ========================================================== --}}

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


            {{-- Dashboard --}}

            <a href="{{ route('admin.dashboard') }}" class="menu-item">

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">

                        <rect x="3" y="3" width="7" height="7"></rect>

                        <rect x="14" y="3" width="7" height="7"></rect>

                        <rect x="3" y="14" width="7" height="7"></rect>

                        <rect x="14" y="14" width="7" height="7"></rect>

                    </svg>

                </span>

                <span>
                    Dashboard
                </span>

            </a>


            {{-- Laporan --}}

            <a href="{{ route('admin.laporan') }}" class="menu-item active">

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">

                        <path d="M4 4h16v16H4z"></path>

                        <path d="M8 8h8"></path>

                        <path d="M8 12h8"></path>

                        <path d="M8 16h5"></path>

                    </svg>

                </span>

                <span>
                    Laporan
                </span>

            </a>


            {{-- Teknisi --}}

            <a href="{{ route('admin.teknisi') }}" class="menu-item">

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">

                        <circle cx="12" cy="7" r="4"></circle>

                        <path d="M4 21c0-4 3-7 8-7s8 3 8 7"></path>

                    </svg>

                </span>

                <span>
                    Teknisi
                </span>

            </a>


            {{-- Pelanggan --}}

            <a href="{{ route('admin.pelanggan') }}" class="menu-item">

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">

                        <circle cx="9" cy="8" r="3"></circle>

                        <circle cx="17" cy="9" r="2.5"></circle>

                        <path d="M3 20c0-3.5 2.5-6 6-6s6 2.5 6 6"></path>

                        <path d="M15 14c3.5 0 6 2 6 6"></path>

                    </svg>

                </span>

                <span>
                    Pelanggan
                </span>

            </a>


            <p class="menu-title account-title">
                AKUN
            </p>


            {{-- Logout --}}

            <form action="{{ route('logout') }}" method="POST">

                @csrf

                <button
                    type="submit"
                    class="menu-item logout-item"
                    style="border: none; background: none; width: 100%; text-align: left; cursor: pointer;"
                >

                    <span class="menu-icon">

                        <svg viewBox="0 0 24 24">

                            <path d="M10 17l5-5-5-5"></path>

                            <path d="M15 12H3"></path>

                            <path d="M21 3v18"></path>

                        </svg>

                    </span>

                    <span>
                        Logout
                    </span>

                </button>

            </form>

        </nav>


        {{-- Sidebar Footer --}}

        <div class="sidebar-footer">

            <div class="sidebar-user">

                <div class="user-avatar">
                    A
                </div>

                <div>

                    <strong>
                        Admin
                    </strong>

                    <span>
                        Administrator
                    </span>

                </div>

            </div>

        </div>

    </aside>


    {{-- =========================================================
        MAIN CONTENT
    ========================================================== --}}

    <main class="main-content">


        {{-- TOPBAR --}}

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
                        placeholder="Cari laporan..."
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
                        A
                    </div>

                    <div class="profile-info">

                        <strong>
                            Admin
                        </strong>

                        <span>
                            Administrator
                        </span>

                    </div>

                    <svg
                        class="profile-arrow"
                        viewBox="0 0 24 24"
                    >

                        <path d="M6 9l6 6 6-6"></path>

                    </svg>

                </div>

            </div>

        </header>


        {{-- =========================================================
            PAGE CONTENT
        ========================================================== --}}

        <section class="page-content">


            {{-- BREADCRUMB --}}

            <div class="breadcrumb">

                Dashboard /
                Laporan /
                Detail

            </div>


            {{-- PAGE HEADER --}}

            <div class="detail-page-header">

                <div>

                    <a
                        href="{{ route('admin.laporan') }}"
                        class="back-button"
                    >

                        <svg viewBox="0 0 24 24">

                            <path d="M15 18l-6-6 6-6"></path>

                        </svg>

                        Kembali ke Laporan

                    </a>


                    <h1>
                        Detail Laporan
                    </h1>


                    <p>
                        Informasi lengkap mengenai laporan maintenance pelanggan.
                    </p>

                </div>


                <div class="detail-id">

                    <span>
                        ID Laporan
                    </span>

                    <strong>
                        #LAP-{{ str_pad($laporan->id, 3, '0', STR_PAD_LEFT) }}
                    </strong>

                </div>

            </div>


            {{-- =====================================================
                STATUS
            ====================================================== --}}

            @php

                $statusClass = match ($laporan->status) {

                    'Menunggu' => 'waiting',

                    'Diproses' => 'process',

                    'Selesai' => 'completed',

                    default => 'waiting',

                };

            @endphp


            <div class="detail-status-banner">

                <div class="status-banner-left">

                    <div class="status-banner-icon">

                        <svg viewBox="0 0 24 24">

                            <circle
                                cx="12"
                                cy="12"
                                r="9"
                            ></circle>

                            <path d="M12 7v5l3 2"></path>

                        </svg>

                    </div>


                    <div>

                        <span>
                            Status Laporan
                        </span>

                        <strong>
                            {{ $laporan->status }}
                        </strong>

                    </div>

                </div>


                <span class="report-status {{ $statusClass }}">
                    {{ $laporan->status }}
                </span>

            </div>


            {{-- =====================================================
                MAIN DETAIL GRID
            ====================================================== --}}

            <div class="detail-grid">


                {{-- =================================================
                    LEFT COLUMN
                ================================================== --}}

                <div class="detail-left">


                    {{-- DATA LAPORAN --}}

                    <div class="detail-card">

                        <div class="detail-card-header">

                            <div>

                                <h3>
                                    Informasi Laporan
                                </h3>

                                <p>
                                    Detail masalah yang dilaporkan pelanggan.
                                </p>

                            </div>

                        </div>


                        <div class="information-grid">


                            <div class="information-item">

                                <span>
                                    Judul Laporan
                                </span>

                                <strong>
                                    {{ $laporan->judul }}
                                </strong>

                            </div>


                            <div class="information-item">

                                <span>
                                    Tanggal Laporan
                                </span>

                                <strong>

                                    {{ $laporan->created_at
                                        ? $laporan->created_at->format('d F Y')
                                        : '-' }}

                                </strong>

                            </div>


                            <div class="information-item">

                                <span>
                                    Waktu Laporan
                                </span>

                                <strong>

                                    {{ $laporan->created_at
                                        ? $laporan->created_at->format('H:i') . ' WIB'
                                        : '-' }}

                                </strong>

                            </div>


                            <div class="information-item">

                                <span>
                                    Perangkat
                                </span>

                                <strong>
                                    {{ $laporan->perangkat }}
                                </strong>

                            </div>


                        </div>


                        <div class="description-box">

                            <span>
                                Deskripsi Gangguan
                            </span>

                            <p>
                                {{ $laporan->deskripsi }}
                            </p>

                        </div>

                    </div>


                    {{-- DATA PELANGGAN --}}

                    <div class="detail-card">

                        <div class="detail-card-header">

                            <div>

                                <h3>
                                    Informasi Pelanggan
                                </h3>

                                <p>
                                    Data pelanggan yang membuat laporan.
                                </p>

                            </div>

                        </div>


                        <div class="customer-detail">

                            <div class="large-customer-avatar">

                                {{ strtoupper(
                                    substr(
                                        $laporan->user->name ?? 'U',
                                        0,
                                        1
                                    )
                                ) }}

                            </div>


                            <div class="customer-main-info">

                                <h3>
                                    {{ $laporan->user->name ?? 'Tidak diketahui' }}
                                </h3>

                                <span>

                                    Pelanggan #{{ str_pad(
                                        $laporan->user_id,
                                        3,
                                        '0',
                                        STR_PAD_LEFT
                                    ) }}

                                </span>

                            </div>

                        </div>


                        <div class="customer-information-grid">


                            <div class="information-item">

                                <span>
                                    Email
                                </span>

                                <strong>
                                    {{ $laporan->user->email ?? '-' }}
                                </strong>

                            </div>


                            <div class="information-item">

                                <span>
                                    No. HP
                                </span>

                                <strong>

                                    {{ $laporan->user->no_hp
                                        ?? $laporan->user->phone
                                        ?? '-' }}

                                </strong>

                            </div>


                            <div class="information-item full">

                                <span>
                                    Alamat
                                </span>

                                <strong>
                                    {{ $laporan->alamat }}
                                </strong>

                            </div>


                        </div>

                    </div>


                    {{-- RIWAYAT --}}

                    <div class="detail-card">

                        <div class="detail-card-header">

                            <div>

                                <h3>
                                    Riwayat Laporan
                                </h3>

                                <p>
                                    Perjalanan laporan dari dibuat sampai selesai.
                                </p>

                            </div>

                        </div>


                        <div class="timeline">


                            {{-- LAPORAN DIBUAT --}}

                            <div class="timeline-item active">

                                <div class="timeline-dot"></div>


                                <div class="timeline-content">

                                    <strong>
                                        Laporan dibuat
                                    </strong>

                                    <span>

                                        {{ $laporan->created_at
                                            ? $laporan->created_at->format('d F Y, H:i') . ' WIB'
                                            : '-' }}

                                    </span>

                                    <p>
                                        Pelanggan membuat laporan gangguan.
                                    </p>

                                </div>

                            </div>


                            {{-- MENUNGGU --}}

                            <div class="timeline-item
                                {{ in_array(
                                    $laporan->status,
                                    ['Menunggu', 'Diproses', 'Selesai']
                                )
                                    ? 'active'
                                    : ''
                                }}"
                            >

                                <div class="timeline-dot"></div>


                                <div class="timeline-content">

                                    <strong>
                                        Menunggu teknisi
                                    </strong>

                                    <span>

                                        {{ $laporan->status === 'Menunggu'
                                            ? 'Sedang menunggu penugasan teknisi'
                                            : 'Selesai'
                                        }}

                                    </span>

                                    <p>
                                        Laporan menunggu penugasan teknisi.
                                    </p>

                                </div>

                            </div>


                            {{-- TEKNISI --}}

                            <div class="timeline-item
                                {{ in_array(
                                    $laporan->status,
                                    ['Diproses', 'Selesai']
                                )
                                    ? 'active'
                                    : ''
                                }}"
                            >

                                <div class="timeline-dot"></div>


                                <div class="timeline-content">

                                    <strong>
                                        Teknisi ditugaskan
                                    </strong>

                                    <span>

                                        @if(
                                            $laporan->perbaikans
                                            && $laporan->perbaikans->count()
                                        )

                                            {{ $laporan->perbaikans->first()->teknisi->nama
                                                ?? 'Teknisi ditugaskan'
                                            }}

                                        @elseif($laporan->status === 'Menunggu')

                                            Belum dilakukan

                                        @else

                                            Teknisi ditugaskan

                                        @endif

                                    </span>

                                </div>

                            </div>


                            {{-- SELESAI --}}

                            <div class="timeline-item
                                {{ $laporan->status === 'Selesai'
                                    ? 'active'
                                    : ''
                                }}"
                            >

                                <div class="timeline-dot"></div>


                                <div class="timeline-content">

                                    <strong>
                                        Laporan selesai
                                    </strong>

                                    <span>

                                        {{ $laporan->status === 'Selesai'
                                            ? 'Laporan telah selesai'
                                            : 'Belum dilakukan'
                                        }}

                                    </span>

                                </div>

                            </div>


                        </div>

                    </div>

                </div>


                {{-- =================================================
                    RIGHT COLUMN
                ================================================== --}}

                <div class="detail-right">


                    {{-- ASSIGN TECHNICIAN --}}

                    <div class="detail-card assignment-card">

                        <div class="detail-card-header">

                            <div>

                                <h3>
                                    Tugaskan Teknisi
                                </h3>

                                <p>
                                    Pilih teknisi untuk menangani laporan.
                                </p>

                            </div>

                        </div>


                        <div class="assignment-content">

                            <form
                                action="{{ route('admin.teknisi.assign', $laporan->id) }}"
                                method="POST"
                            >

                                @csrf


                                <label for="technician">
                                    Pilih Teknisi
                                </label>


                                <select
                                    id="technician"
                                    name="teknisi_id"
                                    required
                                >

                                    <option value="">
                                        Pilih teknisi...
                                    </option>


                                    @forelse($teknisis as $teknisi)

                                        <option
                                            value="{{ $teknisi->id }}"
                                            @if(
                                                $laporan->perbaikans
                                                && $laporan->perbaikans->count()
                                                && $laporan->perbaikans->first()->teknisi_id == $teknisi->id
                                            )
                                                selected
                                            @endif
                                        >

                                            {{ $teknisi->nama }}

                                            @if($teknisi->spesialisasi)
                                                - {{ $teknisi->spesialisasi }}
                                            @endif

                                            @if($teknisi->status === 'Sibuk')
                                                (Sibuk)
                                            @else
                                                (Tersedia)
                                            @endif

                                        </option>

                                    @empty

                                        <option value="" disabled>
                                            Belum ada teknisi tersedia
                                        </option>

                                    @endforelse

                                </select>


                                <button
                                    type="submit"
                                    class="assign-button"
                                >

                                    <svg viewBox="0 0 24 24">

                                        <path d="M5 12h14"></path>

                                        <path d="M13 6l6 6-6 6"></path>

                                    </svg>

                                    Tugaskan Teknisi

                                </button>

                            </form>

                        </div>

                    </div>


                    {{-- INFORMASI TAMBAHAN --}}

                    <div class="detail-card">

                        <div class="detail-card-header">

                            <div>

                                <h3>
                                    Informasi Tambahan
                                </h3>

                                <p>
                                    Informasi pendukung laporan.
                                </p>

                            </div>

                        </div>


                        <div class="additional-info">


                            <div class="additional-row">

                                <span>
                                    Prioritas
                                </span>

                                <strong class="priority-normal">
                                    {{ $laporan->prioritas }}
                                </strong>

                            </div>


                            <div class="additional-row">

                                <span>
                                    Durasi Menunggu
                                </span>

                                <strong>

                                    @if($laporan->status === 'Menunggu')

                                        {{ $laporan->created_at
                                            ? $laporan->created_at->diffForHumans()
                                            : '-'
                                        }}

                                    @else

                                        -

                                    @endif

                                </strong>

                            </div>


                            <div class="additional-row">

                                <span>
                                    Teknisi
                                </span>

                                <strong>

                                    @if(
                                        $laporan->perbaikans
                                        && $laporan->perbaikans->count()
                                    )

                                        {{ $laporan->perbaikans->first()->teknisi->nama
                                            ?? 'Belum ditugaskan'
                                        }}

                                    @else

                                        Belum ditugaskan

                                    @endif

                                </strong>

                            </div>


                            <div class="additional-row">

                                <span>
                                    Terakhir diperbarui
                                </span>

                                <strong>

                                    {{ $laporan->updated_at
                                        ? $laporan->updated_at->format('d M Y')
                                        : '-'
                                    }}

                                </strong>

                            </div>


                        </div>

                    </div>


                    {{-- CATATAN ADMIN --}}

                    <div class="detail-card">

                        <div class="detail-card-header">

                            <div>

                                <h3>
                                    Catatan Admin
                                </h3>

                                <p>
                                    Catatan internal untuk laporan.
                                </p>

                            </div>

                        </div>


                        <textarea
                            class="admin-note"
                            placeholder="Tambahkan catatan..."
                        ></textarea>


                        <button
                            type="button"
                            class="save-note-button"
                        >
                            Simpan Catatan
                        </button>

                    </div>


                </div>

            </div>

        </section>

    </main>

</div>

</body>

</html>