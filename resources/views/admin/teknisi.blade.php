<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Teknisi - Lapor WiFi</title>

    {{-- CSS GLOBAL --}}
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">

    {{-- CSS KHUSUS TEKNISI --}}
    <link rel="stylesheet" href="{{ asset('admin/css/teknisi.css') }}">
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


            {{-- DASHBOARD --}}
            <a href="{{ route('admin.dashboard') }}"
               class="menu-item">

                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                    </svg>
                </span>

                <span>Dashboard</span>
            </a>


            {{-- LAPORAN --}}
            <a href="{{ route('admin.laporan') }}"
               class="menu-item">

                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 4h16v16H4z"></path>
                        <path d="M8 8h8"></path>
                        <path d="M8 12h8"></path>
                        <path d="M8 16h5"></path>
                    </svg>
                </span>

                <span>Laporan</span>
            </a>


            {{-- TEKNISI --}}
            <a href="{{ route('admin.teknisi') }}"
               class="menu-item active">

                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="7" r="4"></circle>
                        <path d="M4 21c0-4 3-7 8-7s8 3 8 7"></path>
                    </svg>
                </span>

                <span>Teknisi</span>
            </a>


            {{-- PELANGGAN --}}
            <a href="{{ route('admin.pelanggan') }}"
               class="menu-item">

                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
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


            {{-- LOGOUT --}}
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


        {{-- SIDEBAR FOOTER --}}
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


    {{-- =========================================================
        MAIN CONTENT
    ========================================================== --}}
    <main class="main-content">


        {{-- =====================================================
            TOPBAR
        ====================================================== --}}
        <header class="topbar">

            <div class="topbar-left">

                {{-- MOBILE MENU --}}
                <button
                    type="button"
                    class="mobile-menu-button"
                    aria-label="Buka menu"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 6h16"></path>
                        <path d="M4 12h16"></path>
                        <path d="M4 18h16"></path>
                    </svg>
                </button>


                {{-- SEARCH --}}
                <div class="search-box">

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="M20 20l-4-4"></path>
                    </svg>

                    <input
                        type="search"
                        id="topSearch"
                        placeholder="Cari teknisi..."
                        aria-label="Cari teknisi"
                    >

                </div>

            </div>


            <div class="topbar-right">

                {{-- NOTIFICATION --}}
                <button
                    type="button"
                    class="notification-button"
                    aria-label="Notifikasi"
                >

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                        <path d="M10 21h4"></path>
                    </svg>

                    <span class="notification-dot"></span>

                </button>


                {{-- PROFILE --}}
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

                    <svg
                        class="profile-arrow"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <path d="M6 9l6 6 6-6"></path>
                    </svg>

                </div>

            </div>

        </header>


        {{-- =====================================================
            PAGE CONTENT
        ====================================================== --}}
        <section class="page-content">


            {{-- BREADCRUMB --}}
            <div class="breadcrumb">
                Dashboard / Teknisi
            </div>


            {{-- PAGE HEADER --}}
            <div class="page-header">

                <div>

                    <h1>
                        Kelola Teknisi
                    </h1>

                    <p>
                        Kelola data dan aktivitas teknisi yang tersedia.
                    </p>

                </div>


                <button
                    type="button"
                    class="add-technician-button"
                    id="addTechnicianButton"
                >

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 5v14"></path>
                        <path d="M5 12h14"></path>
                    </svg>

                    Tambah Teknisi

                </button>

            </div>


            {{-- =================================================
                STATISTIC
            ================================================== --}}
            <div class="technician-stat-grid">


                {{-- TOTAL TEKNISI --}}
                <div class="technician-stat-card">

                    <div class="technician-stat-icon purple">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="7" r="4"></circle>
                            <path d="M4 21c0-4 3-7 8-7s8 3 8 7"></path>
                        </svg>

                    </div>

                    <div>

                        <span>
                            Total Teknisi
                        </span>

                        <strong>
                            {{ $teknisis->count() }}
                        </strong>

                    </div>

                </div>


                {{-- TEKNISI TERSEDIA --}}
                <div class="technician-stat-card">

                    <div class="technician-stat-icon green">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="8"></circle>
                            <path d="M8 12l3 3 5-6"></path>
                        </svg>

                    </div>

                    <div>

                        <span>
                            Teknisi Tersedia
                        </span>

                        <strong>
                            {{ $teknisis->where('status', 'Tersedia')->count() }}
                        </strong>

                    </div>

                </div>


                {{-- SEDANG BERTUGAS --}}
                <div class="technician-stat-card">

                    <div class="technician-stat-icon orange">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="8"></circle>
                            <path d="M12 7v5l3 2"></path>
                        </svg>

                    </div>

                    <div>

                        <span>
                            Sedang Bertugas
                        </span>

                        <strong>
                            {{ $teknisis->where('status', 'Sibuk')->count() }}
                        </strong>

                    </div>

                </div>


                {{-- STATUS AKTIF --}}
                <div class="technician-stat-card">

                    <div class="technician-stat-icon blue">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5 12l4 4L19 6"></path>
                        </svg>

                    </div>

                    <div>

                        <span>
                            Status Aktif
                        </span>

                        <strong>
                            {{ $teknisis->count() }}
                        </strong>

                    </div>

                </div>

            </div>


            {{-- =================================================
                TECHNICIAN CARD
            ================================================== --}}
            <div class="technician-card">


                {{-- CARD HEADER --}}
                <div class="technician-card-header">

                    <div>

                        <h3>
                            Daftar Teknisi
                        </h3>

                        <p>
                            Daftar seluruh teknisi yang terdaftar.
                        </p>

                    </div>

                </div>


                {{-- =================================================
                    FILTER
                ================================================== --}}
                <div class="technician-filter">


                    {{-- SEARCH --}}
                    <div class="technician-search">

                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="M20 20l-4-4"></path>
                        </svg>

                        <input
                            type="search"
                            id="technicianSearch"
                            placeholder="Cari nama atau nomor HP..."
                            aria-label="Cari teknisi berdasarkan nama atau nomor HP"
                        >

                    </div>


                    {{-- STATUS --}}
                    <select
                        class="technician-status-filter"
                        id="technicianStatusFilter"
                        aria-label="Filter status teknisi"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        <option value="Tersedia">
                            Tersedia
                        </option>

                        <option value="Sibuk">
                            Sibuk
                        </option>

                    </select>

                </div>


                {{-- =================================================
                    TABLE
                ================================================== --}}
                <div class="technician-table-wrapper">

                    <table class="technician-table">

                        <thead>

                            <tr>

                                <th>
                                    ID
                                </th>

                                <th>
                                    Teknisi
                                </th>

                                <th>
                                    No. HP
                                </th>

                                <th>
                                    Keahlian
                                </th>

                                <th>
                                    Laporan Aktif
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <tbody id="technicianTable">

                            @forelse ($teknisis as $teknisi)

                                @php
                                    $laporanAktif = 0;

                                    if (isset($teknisi->perbaikans)) {
                                        $laporanAktif = $teknisi->perbaikans
                                            ->where('status', 'Diproses')
                                            ->count();
                                    }
                                @endphp


                                <tr
                                    data-status="{{ $teknisi->status ?? '' }}"
                                >


                                    {{-- ID --}}
                                    <td>

                                        <strong>
                                            #T{{ str_pad($teknisi->id, 3, '0', STR_PAD_LEFT) }}
                                        </strong>

                                    </td>


                                    {{-- TEKNISI --}}
                                    <td>

                                        <div class="technician-info">

                                            <div class="technician-table-avatar">

                                                {{ strtoupper(
                                                    substr(
                                                        $teknisi->nama ?? $teknisi->name ?? 'T',
                                                        0,
                                                        1
                                                    )
                                                ) }}

                                            </div>


                                            <div>

                                                <strong>
                                                    {{ $teknisi->nama ?? $teknisi->name ?? 'Tanpa Nama' }}
                                                </strong>

                                                <span>
                                                    Bergabung
                                                    {{ optional($teknisi->created_at)->format('Y') ?? '-' }}
                                                </span>

                                            </div>

                                        </div>

                                    </td>


                                    {{-- NO HP --}}
                                    <td>
                                        {{ $teknisi->no_hp ?? $teknisi->phone ?? '-' }}
                                    </td>


                                    {{-- KEAHLIAN --}}
                                    <td>

                                        <div class="skill-list">

                                            @if(!empty($teknisi->spesialisasi))

                                                @php
                                                    $skills = preg_split(
                                                        '/[,|]/',
                                                        $teknisi->spesialisasi
                                                    );
                                                @endphp


                                                @foreach($skills as $skill)

                                                    @if(trim($skill) !== '')

                                                        <span>
                                                            {{ trim($skill) }}
                                                        </span>

                                                    @endif

                                                @endforeach

                                            @else

                                                <span>
                                                    -
                                                </span>

                                            @endif

                                        </div>

                                    </td>


                                    {{-- LAPORAN AKTIF --}}
                                    <td>

                                        @if($laporanAktif > 0)

                                            <span class="active-report-count">
                                                {{ $laporanAktif }}
                                                {{ $laporanAktif == 1 ? 'Laporan' : 'Laporan' }}
                                            </span>

                                        @else

                                            <span class="available-report">
                                                Tidak ada
                                            </span>

                                        @endif

                                    </td>


                                    {{-- STATUS --}}
                                    <td>

                                        @if(($teknisi->status ?? '') === 'Tersedia')

                                            <span class="technician-status active">
                                                Tersedia
                                            </span>

                                        @else

                                            <span class="technician-status busy">
                                                {{ $teknisi->status ?? 'Sibuk' }}
                                            </span>

                                        @endif

                                    </td>


                                    {{-- AKSI --}}
                                    <td>

                                        <a
                                            href="{{ route('admin.teknisi', ['id' => $teknisi->id]) }}"
                                            class="detail-technician-button"
                                        >
                                            Detail
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="7"
                                        style="text-align:center;"
                                    >
                                        Belum ada data teknisi.
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- =================================================
                    PAGINATION
                ================================================== --}}
                <div class="technician-pagination">

                    <div class="technician-pagination-info">

                        Menampilkan

                        <strong>
                            {{ $teknisis->count() }}
                        </strong>

                        dari

                        <strong>
                            {{ $teknisis->count() }}
                        </strong>

                        teknisi

                    </div>


                    <div class="technician-pagination-buttons">

                        <button
                            type="button"
                            class="tech-page disabled"
                            disabled
                            aria-label="Halaman sebelumnya"
                        >

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M15 18l-6-6 6-6"></path>
                            </svg>

                        </button>


                        <button
                            type="button"
                            class="tech-page active"
                            aria-current="page"
                        >
                            1
                        </button>


                        <button
                            type="button"
                            class="tech-page disabled"
                            disabled
                            aria-label="Halaman berikutnya"
                        >

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M9 18l6-6-6-6"></path>
                            </svg>

                        </button>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>


{{-- =============================================================
    JAVASCRIPT
============================================================= --}}
<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput =
        document.getElementById('technicianSearch');

    const topSearch =
        document.getElementById('topSearch');

    const statusFilter =
        document.getElementById('technicianStatusFilter');

    const table =
        document.getElementById('technicianTable');


    function filterTechnicians() {

        if (!table) {
            return;
        }

        const search =
            searchInput
                ? searchInput.value.trim().toLowerCase()
                : '';

        const status =
            statusFilter
                ? statusFilter.value
                : '';


        const rows =
            table.querySelectorAll('tr[data-status]');


        rows.forEach(function (row) {

            const text =
                row.innerText.toLowerCase();

            const rowStatus =
                row.dataset.status || '';


            let show =
                text.includes(search);


            if (
                status !== '' &&
                rowStatus !== status
            ) {
                show = false;
            }


            row.style.display =
                show ? '' : 'none';

        });

    }


    if (searchInput) {

        searchInput.addEventListener(
            'input',
            filterTechnicians
        );

    }


    if (statusFilter) {

        statusFilter.addEventListener(
            'change',
            filterTechnicians
        );

    }


    if (topSearch) {

        topSearch.addEventListener(
            'input',
            function () {

                if (searchInput) {

                    searchInput.value =
                        this.value;

                    filterTechnicians();

                }

            }
        );

    }


    const addButton =
        document.getElementById('addTechnicianButton');


    if (addButton) {

        addButton.addEventListener(
            'click',
            function () {

                alert(
                    'Fitur Tambah Teknisi belum tersedia.'
                );

            }
        );

    }

});

</script>

</body>
</html>