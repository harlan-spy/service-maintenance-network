<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Laporan - Lapor WiFi</title>

    {{-- CSS GLOBAL --}}
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">

    {{-- CSS KHUSUS LAPORAN --}}
    <link rel="stylesheet" href="{{ asset('admin/css/laporan.css') }}">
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
            <a href="{{ route('admin.dashboard') }}"
               class="menu-item">

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">

                        <rect x="3" y="3"
                              width="7"
                              height="7">
                        </rect>

                        <rect x="14" y="3"
                              width="7"
                              height="7">
                        </rect>

                        <rect x="3" y="14"
                              width="7"
                              height="7">
                        </rect>

                        <rect x="14" y="14"
                              width="7"
                              height="7">
                        </rect>

                    </svg>

                </span>

                <span>Dashboard</span>

            </a>


            {{-- Laporan --}}
            <a href="{{ route('admin.laporan') }}"
               class="menu-item active">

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


            {{-- Teknisi --}}
            <a href="{{ route('admin.teknisi') }}"
               class="menu-item">

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">

                        <circle cx="12"
                                cy="7"
                                r="4">
                        </circle>

                        <path d="M4 21c0-4 3-7 8-7s8 3 8 7">
                        </path>

                    </svg>

                </span>

                <span>Teknisi</span>

            </a>


            {{-- Pelanggan --}}
            <a href="{{ route('admin.pelanggan') }}"
               class="menu-item">

                <span class="menu-icon">

                    <svg viewBox="0 0 24 24">

                        <circle cx="9"
                                cy="8"
                                r="3">
                        </circle>

                        <circle cx="17"
                                cy="9"
                                r="2.5">
                        </circle>

                        <path d="M3 20c0-3.5 2.5-6 6-6s6 2.5 6 6">
                        </path>

                        <path d="M15 14c3.5 0 6 2 6 6">
                        </path>

                    </svg>

                </span>

                <span>Pelanggan</span>

            </a>


            <p class="menu-title account-title">
                AKUN
            </p>


            {{-- Logout --}}
            <form action="{{ route('logout') }}"
                  method="POST">

                @csrf

                <button type="submit"
                        class="menu-item logout-item"
                        style="width: 100%; border: 0; background: none; cursor: pointer; text-align: left;">

                    <span class="menu-icon">

                        <svg viewBox="0 0 24 24">

                            <path d="M10 17l5-5-5-5">
                            </path>

                            <path d="M15 12H3">
                            </path>

                            <path d="M21 3v18">
                            </path>

                        </svg>

                    </span>

                    <span>Logout</span>

                </button>

            </form>

        </nav>


        {{-- Sidebar User --}}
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


                {{-- Mobile Menu --}}
                <button type="button"
                        class="mobile-menu-button">

                    <svg viewBox="0 0 24 24">

                        <path d="M4 6h16"></path>

                        <path d="M4 12h16"></path>

                        <path d="M4 18h16"></path>

                    </svg>

                </button>


                {{-- Search --}}
                <div class="search-box">

                    <svg viewBox="0 0 24 24">

                        <circle cx="11"
                                cy="11"
                                r="7">
                        </circle>

                        <path d="M20 20l-4-4">
                        </path>

                    </svg>

                    <input
                        type="text"
                        placeholder="Cari laporan..."
                    >

                </div>

            </div>



            <div class="topbar-right">


                {{-- Notification --}}
                <button type="button"
                        class="notification-button">

                    <svg viewBox="0 0 24 24">

                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9">
                        </path>

                        <path d="M10 21h4">
                        </path>

                    </svg>

                    <span class="notification-dot"></span>

                </button>


                {{-- Profile --}}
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

                        <path d="M6 9l6 6 6-6">
                        </path>

                    </svg>

                </div>

            </div>

        </header>



        {{-- =====================================================
            PAGE CONTENT
        ====================================================== --}}

        <section class="page-content">


            {{-- Breadcrumb --}}
            <div class="breadcrumb">
                Dashboard / Laporan
            </div>



            {{-- Page Header --}}
            <div class="page-header">

                <div>

                    <h1>
                        Kelola Laporan
                    </h1>

                    <p>
                        Kelola dan pantau seluruh laporan maintenance pelanggan.
                    </p>

                </div>


                {{-- EXPORT --}}
                <button type="button"
                        class="export-button"
                        onclick="exportLaporan()">

                    <svg viewBox="0 0 24 24">

                        <path d="M12 3v12">
                        </path>

                        <path d="M7 10l5 5 5-5">
                        </path>

                        <path d="M5 21h14">
                        </path>

                    </svg>

                    Export

                </button>

            </div>



            {{-- =================================================
                FLASH MESSAGE
            ================================================== --}}

            @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

            @endif


            @if(session('error'))

                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>

            @endif



            {{-- =================================================
                STATISTIC
            ================================================== --}}

            <div class="report-stat-grid">


                {{-- Total --}}
                <div class="report-stat-card">

                    <div class="report-stat-icon purple">

                        <svg viewBox="0 0 24 24">

                            <path d="M4 4h16v16H4z">
                            </path>

                            <path d="M8 8h8">
                            </path>

                            <path d="M8 12h8">
                            </path>

                            <path d="M8 16h5">
                            </path>

                        </svg>

                    </div>

                    <div>

                        <span>
                            Total Laporan
                        </span>

                        <strong>
                            {{ $totalReports }}
                        </strong>

                    </div>

                </div>



                {{-- Menunggu --}}
                <div class="report-stat-card">

                    <div class="report-stat-icon orange">

                        <svg viewBox="0 0 24 24">

                            <circle cx="12"
                                    cy="12"
                                    r="8">
                            </circle>

                            <path d="M12 7v5l3 2">
                            </path>

                        </svg>

                    </div>

                    <div>

                        <span>
                            Menunggu
                        </span>

                        <strong>
                            {{ $waitingReports }}
                        </strong>

                    </div>

                </div>



                {{-- Diproses --}}
                <div class="report-stat-card">

                    <div class="report-stat-icon blue">

                        <svg viewBox="0 0 24 24">

                            <path d="M12 3a9 9 0 1 0 9 9">
                            </path>

                            <path d="M12 3v6l4 2">
                            </path>

                        </svg>

                    </div>

                    <div>

                        <span>
                            Diproses
                        </span>

                        <strong>
                            {{ $processReports }}
                        </strong>

                    </div>

                </div>



                {{-- Selesai --}}
                <div class="report-stat-card">

                    <div class="report-stat-icon green">

                        <svg viewBox="0 0 24 24">

                            <circle cx="12"
                                    cy="12"
                                    r="8">
                            </circle>

                            <path d="M8 12l3 3 5-6">
                            </path>

                        </svg>

                    </div>

                    <div>

                        <span>
                            Selesai
                        </span>

                        <strong>
                            {{ $completedReports }}
                        </strong>

                    </div>

                </div>

            </div>



            {{-- =================================================
                REPORT CARD
            ================================================== --}}

            <div class="report-card">


                {{-- Header --}}
                <div class="report-card-header">

                    <div>

                        <h3>
                            Daftar Laporan
                        </h3>

                        <p>
                            Semua laporan maintenance yang masuk.
                        </p>

                    </div>

                </div>



                {{-- =================================================
                    FILTER
                ================================================== --}}

                <div class="report-filter">


                    {{-- Search --}}
                    <div class="report-search">

                        <svg viewBox="0 0 24 24">

                            <circle cx="11"
                                    cy="11"
                                    r="7">
                            </circle>

                            <path d="M20 20l-4-4">
                            </path>

                        </svg>

                        <input
                            type="text"
                            id="searchLaporan"
                            placeholder="Cari ID, nama pelanggan, atau gangguan..."
                        >

                    </div>



                    {{-- Status --}}
                    <select
                        class="status-filter"
                        id="statusFilter"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        <option value="Menunggu">
                            Menunggu
                        </option>

                        <option value="Diproses">
                            Diproses
                        </option>

                        <option value="Selesai">
                            Selesai
                        </option>

                    </select>



                    {{-- Date --}}
                    <select
                        class="date-filter"
                        id="dateFilter"
                    >

                        <option value="">
                            Semua Tanggal
                        </option>

                        <option value="today">
                            Hari Ini
                        </option>

                        <option value="7">
                            7 Hari Terakhir
                        </option>

                        <option value="30">
                            30 Hari Terakhir
                        </option>

                    </select>

                </div>



                {{-- =================================================
                    TABLE
                ================================================== --}}

                <div class="report-table-wrapper">

                    <table class="report-table">

                        <thead>

                            <tr>

                                <th>
                                    ID
                                </th>

                                <th>
                                    Pelanggan
                                </th>

                                <th>
                                    Gangguan
                                </th>

                                <th>
                                    Tanggal
                                </th>

                                <th>
                                    Teknisi
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Aksi
                                </th>

                            </tr>

                        </thead>



                        <tbody id="laporanTable">

                            @forelse($laporans as $laporan)

                                <tr
                                    data-status="{{ $laporan->status }}"
                                    data-date="{{ $laporan->created_at->format('Y-m-d') }}"
                                >


                                    {{-- ID --}}
                                    <td>

                                        <strong>
                                            #LAP-{{ str_pad($laporan->id, 3, '0', STR_PAD_LEFT) }}
                                        </strong>

                                    </td>



                                    {{-- Pelanggan --}}
                                    <td>

                                        <div class="customer-info">

                                            <div class="customer-avatar">

                                                {{ strtoupper(
                                                    substr(
                                                        $laporan->user->name ?? 'U',
                                                        0,
                                                        1
                                                    )
                                                ) }}

                                            </div>

                                            <div>

                                                <strong>
                                                    {{ $laporan->user->name ?? 'User' }}
                                                </strong>

                                                <span>
                                                    {{ $laporan->user->email ?? '-' }}
                                                </span>

                                            </div>

                                        </div>

                                    </td>



                                    {{-- Gangguan --}}
                                    <td>

                                        <div class="problem-info">

                                            <strong>
                                                {{ $laporan->judul }}
                                            </strong>

                                            <span>
                                                {{ $laporan->perangkat }}
                                            </span>

                                        </div>

                                    </td>



                                    {{-- Tanggal --}}
                                    <td>

                                        {{ $laporan->created_at->format('d M Y') }}

                                        <small>
                                            {{ $laporan->created_at->format('H:i') }}
                                        </small>

                                    </td>



                                    {{-- Teknisi --}}
                                    <td>

                                        @if($laporan->teknisi ?? false)

                                            <div class="assigned-technician">

                                                <div class="technician-avatar">

                                                    {{ strtoupper(
                                                        substr(
                                                            $laporan->teknisi->name ?? 'T',
                                                            0,
                                                            1
                                                        )
                                                    ) }}

                                                </div>

                                                <span>
                                                    {{ $laporan->teknisi->name }}
                                                </span>

                                            </div>

                                        @else

                                            <span class="technician-empty">
                                                Belum ditugaskan
                                            </span>

                                        @endif

                                    </td>



                                    {{-- Status --}}
                                    <td>

                                        @if($laporan->status === 'Menunggu')

                                            <span class="report-status waiting">
                                                Menunggu
                                            </span>

                                        @elseif($laporan->status === 'Diproses')

                                            <span class="report-status process">
                                                Diproses
                                            </span>

                                        @elseif($laporan->status === 'Selesai')

                                            <span class="report-status done">
                                                Selesai
                                            </span>

                                        @else

                                            <span class="report-status">
                                                {{ $laporan->status }}
                                            </span>

                                        @endif

                                    </td>



                                    {{-- Aksi --}}
                                    <td>

                                        <a
                                            href="{{ route('admin.detail-laporan', ['id' => $laporan->id]) }}"
                                            class="action-button"
                                        >
                                            Detail
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="7"
                                        style="text-align: center; padding: 40px;"
                                    >

                                        Belum ada laporan.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>



                {{-- =================================================
                    PAGINATION
                ================================================== --}}

                @if($laporans->hasPages())

                    <div class="pagination">

                        <div class="pagination-info">

                            Menampilkan

                            <strong>

                                {{ $laporans->firstItem() ?? 0 }}

                                –

                                {{ $laporans->lastItem() ?? 0 }}

                            </strong>

                            dari

                            <strong>
                                {{ $laporans->total() }}
                            </strong>

                            laporan

                        </div>



                        <div class="pagination-buttons">


                            {{-- Previous --}}
                            @if($laporans->onFirstPage())

                                <button
                                    type="button"
                                    class="page-button disabled"
                                    disabled
                                >

                                    <svg viewBox="0 0 24 24">

                                        <path d="M15 18l-6-6 6-6">
                                        </path>

                                    </svg>

                                </button>

                            @else

                                <a
                                    href="{{ $laporans->previousPageUrl() }}"
                                    class="page-button"
                                >

                                    <svg viewBox="0 0 24 24">

                                        <path d="M15 18l-6-6 6-6">
                                        </path>

                                    </svg>

                                </a>

                            @endif



                            {{-- Pages --}}
                            @foreach(
                                $laporans->getUrlRange(
                                    max(1, $laporans->currentPage() - 2),
                                    min(
                                        $laporans->lastPage(),
                                        $laporans->currentPage() + 2
                                    )
                                )
                                as $page => $url
                            )

                                @if($page == $laporans->currentPage())

                                    <button
                                        type="button"
                                        class="page-button active"
                                    >
                                        {{ $page }}
                                    </button>

                                @else

                                    <a
                                        href="{{ $url }}"
                                        class="page-button"
                                    >
                                        {{ $page }}
                                    </a>

                                @endif

                            @endforeach



                            {{-- Next --}}
                            @if($laporans->hasMorePages())

                                <a
                                    href="{{ $laporans->nextPageUrl() }}"
                                    class="page-button"
                                >

                                    <svg viewBox="0 0 24 24">

                                        <path d="M9 18l6-6-6-6">
                                        </path>

                                    </svg>

                                </a>

                            @else

                                <button
                                    type="button"
                                    class="page-button disabled"
                                    disabled
                                >

                                    <svg viewBox="0 0 24 24">

                                        <path d="M9 18l6-6-6-6">
                                        </path>

                                    </svg>

                                </button>

                            @endif

                        </div>

                    </div>

                @endif

            </div>

        </section>

    </main>

</div>



{{-- =============================================================
    SEARCH & FILTER JAVASCRIPT
============================================================= --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput =
        document.getElementById('searchLaporan');

    const statusFilter =
        document.getElementById('statusFilter');

    const dateFilter =
        document.getElementById('dateFilter');

    const rows =
        document.querySelectorAll(
            '#laporanTable tr[data-status]'
        );


    function filterLaporan() {

        const search =
            searchInput.value
                .trim()
                .toLowerCase();

        const status =
            statusFilter.value;

        const dateValue =
            dateFilter.value;

        const today =
            new Date();


        rows.forEach(function (row) {

            const text =
                row.innerText.toLowerCase();

            const rowStatus =
                row.dataset.status;

            const rowDate =
                new Date(
                    row.dataset.date + 'T00:00:00'
                );


            let show =
                text.includes(search);


            {{-- Filter Status --}}
            if (
                status !== '' &&
                rowStatus !== status
            ) {

                show = false;

            }


            {{-- Filter Tanggal --}}
            if (dateValue !== '') {

                const todayStart =
                    new Date(today);

                todayStart.setHours(
                    0, 0, 0, 0
                );


                const rowDateStart =
                    new Date(rowDate);

                rowDateStart.setHours(
                    0, 0, 0, 0
                );


                if (dateValue === 'today') {

                    const sameDay =
                        todayStart.getTime() ===
                        rowDateStart.getTime();


                    if (!sameDay) {

                        show = false;

                    }

                } else {

                    const days =
                        parseInt(
                            dateValue,
                            10
                        );


                    const diff =
                        Math.floor(

                            (
                                todayStart.getTime() -
                                rowDateStart.getTime()
                            ) /
                            (1000 * 60 * 60 * 24)

                        );


                    if (
                        diff < 0 ||
                        diff > days
                    ) {

                        show = false;

                    }

                }

            }


            row.style.display =
                show ? '' : 'none';

        });

    }


    if (searchInput) {

        searchInput.addEventListener(
            'input',
            filterLaporan
        );

    }


    if (statusFilter) {

        statusFilter.addEventListener(
            'change',
            filterLaporan
        );

    }


    if (dateFilter) {

        dateFilter.addEventListener(
            'change',
            filterLaporan
        );

    }

});



{{-- =============================================================
    EXPORT
============================================================= --}}

function exportLaporan() {

    const table =
        document.querySelector('.report-table');

    if (!table) {
        return;
    }


    let csv = [];


    const rows =
        table.querySelectorAll('tr');


    rows.forEach(function(row) {

        const cols =
            row.querySelectorAll('th, td');

        let rowData = [];


        cols.forEach(function(col) {

            let text =
                col.innerText
                    .replace(/\n/g, ' ')
                    .replace(/"/g, '""')
                    .trim();

            rowData.push('"' + text + '"');

        });


        csv.push(
            rowData.join(',')
        );

    });


    const csvFile =
        new Blob(
            [csv.join('\n')],
            {
                type: 'text/csv;charset=utf-8;'
            }
        );


    const downloadLink =
        document.createElement('a');


    downloadLink.href =
        URL.createObjectURL(csvFile);

    downloadLink.download =
        'laporan-wifi.csv';

    downloadLink.style.display =
        'none';


    document.body.appendChild(
        downloadLink
    );

    downloadLink.click();

    document.body.removeChild(
        downloadLink
    );

}

</script>

</body>
</html>