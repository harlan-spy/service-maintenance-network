<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pelanggan - Lapor WiFi</title>

    {{-- CSS GLOBAL --}}
    <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">

    {{-- CSS KHUSUS PELANGGAN --}}
    <link rel="stylesheet" href="{{ asset('admin/css/pelanggan.css') }}">
</head>

<body>

<div class="admin-layout">

    {{-- =====================================================
        SIDEBAR
    ====================================================== --}}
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
                    <svg viewBox="0 0 24 24">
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
                    <svg viewBox="0 0 24 24">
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
               class="menu-item">

                <span class="menu-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="7" r="4"></circle>
                        <path d="M4 21c0-4 3-7 8-7s8 3 8 7"></path>
                    </svg>
                </span>

                <span>Teknisi</span>
            </a>


            {{-- PELANGGAN --}}
            <a href="{{ route('admin.pelanggan') }}"
               class="menu-item active">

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


            {{-- LOGOUT --}}
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="menu-item logout-item"
                        style="width:100%; border:0; background:none; cursor:pointer; text-align:left;">

                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M10 17l5-5-5-5"></path>
                            <path d="M15 12H3"></path>
                            <path d="M21 3v18"></path>
                        </svg>
                    </span>

                    <span>Logout</span>
                </button>
            </form>

        </nav>


        {{-- SIDEBAR USER --}}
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


    {{-- =====================================================
        MAIN CONTENT
    ====================================================== --}}
    <main class="main-content">


        {{-- =================================================
            TOPBAR
        ================================================== --}}
        <header class="topbar">

            <div class="topbar-left">

                {{-- MOBILE MENU --}}
                <button class="mobile-menu-button"
                        type="button">

                    <svg viewBox="0 0 24 24">
                        <path d="M4 6h16"></path>
                        <path d="M4 12h16"></path>
                        <path d="M4 18h16"></path>
                    </svg>

                </button>


                {{-- SEARCH --}}
                <div class="search-box">

                    <svg viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="M20 20l-4-4"></path>
                    </svg>

                    <input
                        type="text"
                        id="topbarSearch"
                        placeholder="Cari pelanggan..."
                    >

                </div>

            </div>


            <div class="topbar-right">

                {{-- NOTIFICATION --}}
                <button class="notification-button"
                        type="button">

                    <svg viewBox="0 0 24 24">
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

                    <svg class="profile-arrow"
                         viewBox="0 0 24 24">

                        <path d="M6 9l6 6 6-6"></path>

                    </svg>

                </div>

            </div>

        </header>


        {{-- =================================================
            PAGE CONTENT
        ================================================== --}}
        <section class="page-content">


            {{-- BREADCRUMB --}}
            <div class="breadcrumb">
                Dashboard / Pelanggan
            </div>


            {{-- PAGE HEADER --}}
            <div class="page-header">

                <div>

                    <h1>
                        Kelola Pelanggan
                    </h1>

                    <p>
                        Kelola data pelanggan yang terdaftar pada sistem.
                    </p>

                </div>


                <button class="add-customer-button"
                        type="button">

                    <svg viewBox="0 0 24 24">
                        <path d="M12 5v14"></path>
                        <path d="M5 12h14"></path>
                    </svg>

                    Tambah Pelanggan

                </button>

            </div>


            {{-- =================================================
                STATISTICS
            ================================================== --}}
            <div class="customer-stat-grid">


                {{-- TOTAL PELANGGAN --}}
                <div class="customer-stat-card">

                    <div class="customer-stat-icon purple">

                        <svg viewBox="0 0 24 24">
                            <circle cx="9" cy="8" r="3"></circle>
                            <circle cx="17" cy="9" r="2.5"></circle>
                            <path d="M3 20c0-3.5 2.5-6 6-6s6 2.5 6 6"></path>
                            <path d="M15 14c3.5 0 6 2 6 6"></path>
                        </svg>

                    </div>

                    <div>

                        <span>
                            Total Pelanggan
                        </span>

                        <strong>
                            {{ $totalCustomers ?? 0 }}
                        </strong>

                    </div>

                </div>


                {{-- PELANGGAN AKTIF --}}
                <div class="customer-stat-card">

                    <div class="customer-stat-icon green">

                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="8"></circle>
                            <path d="M8 12l3 3 5-6"></path>
                        </svg>

                    </div>

                    <div>

                        <span>
                            Pelanggan Aktif
                        </span>

                        <strong>
                            {{ $activeCustomers ?? 0 }}
                        </strong>

                    </div>

                </div>


                {{-- PELANGGAN BARU --}}
                <div class="customer-stat-card">

                    <div class="customer-stat-icon orange">

                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M12 2v3"></path>
                            <path d="M12 14v8"></path>
                        </svg>

                    </div>

                    <div>

                        <span>
                            Pelanggan Baru
                        </span>

                        <strong>
                            {{ $newCustomers ?? 0 }}
                        </strong>

                    </div>

                </div>


                {{-- AKTIVITAS BULAN INI --}}
                <div class="customer-stat-card">

                    <div class="customer-stat-icon blue">

                        <svg viewBox="0 0 24 24">
                            <path d="M4 18V6"></path>
                            <path d="M4 18h16"></path>
                            <path d="M7 15l4-4 3 2 5-6"></path>
                        </svg>

                    </div>

                    <div>

                        <span>
                            Aktivitas Bulan Ini
                        </span>

                        <strong>
                            {{ $monthlyActivity ?? 0 }}
                        </strong>

                    </div>

                </div>

            </div>


            {{-- =================================================
                CUSTOMER CARD
            ================================================== --}}
            <div class="customer-card">


                {{-- CARD HEADER --}}
                <div class="customer-card-header">

                    <div>

                        <h3>
                            Daftar Pelanggan
                        </h3>

                        <p>
                            Data seluruh pelanggan yang terdaftar.
                        </p>

                    </div>

                </div>


                {{-- =================================================
                    FILTER
                ================================================== --}}
                <div class="customer-filter">


                    {{-- SEARCH --}}
                    <div class="customer-search">

                        <svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="M20 20l-4-4"></path>
                        </svg>

                        <input
                            type="text"
                            id="customerSearch"
                            placeholder="Cari nama, email, atau nomor HP..."
                        >

                    </div>


                    {{-- STATUS --}}
                    <select
                        class="customer-status-filter"
                        id="customerStatusFilter"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        <option value="active">
                            Aktif
                        </option>

                        <option value="inactive">
                            Tidak Aktif
                        </option>

                    </select>

                </div>


                {{-- =================================================
                    CUSTOMER TABLE
                ================================================== --}}
                <div class="customer-table-wrapper">

                    <table class="customer-table">

                        <thead>

                            <tr>

                                <th>
                                    ID
                                </th>

                                <th>
                                    Pelanggan
                                </th>

                                <th>
                                    Email
                                </th>

                                <th>
                                    No. HP
                                </th>

                                <th>
                                    Alamat
                                </th>

                                <th>
                                    Status
                                </th>

                                <th>
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <tbody id="customerTable">

                            @forelse($pelanggans ?? [] as $pelanggan)

                                <tr
                                    data-status="{{ strtolower($pelanggan->status ?? '') }}"
                                >

                                    {{-- ID --}}
                                    <td>

                                        <strong>
                                            #P{{ str_pad($pelanggan->id, 3, '0', STR_PAD_LEFT) }}
                                        </strong>

                                    </td>


                                    {{-- PELANGGAN --}}
                                    <td>

                                        <div class="customer-info">

                                            <div class="customer-table-avatar">

                                                {{ strtoupper(
                                                    substr(
                                                        $pelanggan->name ?? 'U',
                                                        0,
                                                        1
                                                    )
                                                ) }}

                                            </div>

                                            <div>

                                                <strong>
                                                    {{ $pelanggan->name ?? 'User' }}
                                                </strong>

                                                <span>
                                                    Terdaftar
                                                    {{ optional($pelanggan->created_at)->format('Y') ?? '-' }}
                                                </span>

                                            </div>

                                        </div>

                                    </td>


                                    {{-- EMAIL --}}
                                    <td>
                                        {{ $pelanggan->email ?? '-' }}
                                    </td>


                                    {{-- NOMOR HP --}}
                                    <td>
                                        {{ $pelanggan->phone ?? $pelanggan->no_hp ?? '-' }}
                                    </td>


                                    {{-- ALAMAT --}}
                                    <td>
                                        {{ $pelanggan->address ?? $pelanggan->alamat ?? '-' }}
                                    </td>


                                    {{-- STATUS --}}
                                    <td>

                                        @php
                                            $status = strtolower($pelanggan->status ?? '');
                                        @endphp

                                        @if($status === 'active' || $status === 'aktif')

                                            <span class="customer-status active">
                                                Aktif
                                            </span>

                                        @else

                                            <span class="customer-status inactive">
                                                Tidak Aktif
                                            </span>

                                        @endif

                                    </td>


                                    {{-- AKSI --}}
                                    <td>

                                        <a
                                            href="{{ route('admin.detail-pelanggan', ['id' => $pelanggan->id]) }}"
                                            class="detail-customer-button"
                                        >
                                            Detail
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="7"
                                        style="text-align:center; padding:40px;"
                                    >
                                        Belum ada pelanggan.
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- =================================================
                    PAGINATION
                ================================================== --}}
                @if(isset($pelanggans) && method_exists($pelanggans, 'hasPages') && $pelanggans->hasPages())

                    <div class="customer-pagination">


                        {{-- INFO --}}
                        <div class="customer-pagination-info">

                            Menampilkan

                            <strong>
                                {{ $pelanggans->firstItem() ?? 0 }}
                                –
                                {{ $pelanggans->lastItem() ?? 0 }}
                            </strong>

                            dari

                            <strong>
                                {{ $pelanggans->total() }}
                            </strong>

                            pelanggan

                        </div>


                        {{-- BUTTON --}}
                        <div class="customer-pagination-buttons">


                            {{-- PREVIOUS --}}
                            @if($pelanggans->onFirstPage())

                                <button
                                    type="button"
                                    class="customer-page disabled"
                                    disabled
                                >

                                    <svg viewBox="0 0 24 24">
                                        <path d="M15 18l-6-6 6-6"></path>
                                    </svg>

                                </button>

                            @else

                                <a
                                    href="{{ $pelanggans->previousPageUrl() }}"
                                    class="customer-page"
                                >

                                    <svg viewBox="0 0 24 24">
                                        <path d="M15 18l-6-6 6-6"></path>
                                    </svg>

                                </a>

                            @endif


                            {{-- NUMBER --}}
                            @foreach(
                                $pelanggans->getUrlRange(
                                    max(1, $pelanggans->currentPage() - 2),
                                    min($pelanggans->lastPage(), $pelanggans->currentPage() + 2)
                                )
                                as $page => $url
                            )

                                @if($page == $pelanggans->currentPage())

                                    <button
                                        type="button"
                                        class="customer-page active"
                                    >
                                        {{ $page }}
                                    </button>

                                @else

                                    <a
                                        href="{{ $url }}"
                                        class="customer-page"
                                    >
                                        {{ $page }}
                                    </a>

                                @endif

                            @endforeach


                            {{-- NEXT --}}
                            @if($pelanggans->hasMorePages())

                                <a
                                    href="{{ $pelanggans->nextPageUrl() }}"
                                    class="customer-page"
                                >

                                    <svg viewBox="0 0 24 24">
                                        <path d="M9 18l6-6-6-6"></path>
                                    </svg>

                                </a>

                            @else

                                <button
                                    type="button"
                                    class="customer-page disabled"
                                    disabled
                                >

                                    <svg viewBox="0 0 24 24">
                                        <path d="M9 18l6-6-6-6"></path>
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


{{-- =========================================================
    SEARCH & FILTER PELANGGAN
========================================================= --}}
<script>

    document.addEventListener('DOMContentLoaded', function () {

        const searchInput =
            document.getElementById('customerSearch');

        const topbarSearch =
            document.getElementById('topbarSearch');

        const statusFilter =
            document.getElementById('customerStatusFilter');

        const table =
            document.getElementById('customerTable');


        function filterCustomers() {

            if (!table) {
                return;
            }

            const search =
                searchInput
                    ? searchInput.value.toLowerCase().trim()
                    : '';

            const status =
                statusFilter
                    ? statusFilter.value.toLowerCase()
                    : '';


            const rows =
                table.querySelectorAll('tr[data-status]');


            rows.forEach(function (row) {

                const text =
                    row.innerText.toLowerCase();

                const rowStatus =
                    (row.dataset.status || '').toLowerCase();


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


        {{-- SEARCH TABLE --}}
        if (searchInput) {

            searchInput.addEventListener(
                'input',
                filterCustomers
            );

        }


        {{-- STATUS FILTER --}}
        if (statusFilter) {

            statusFilter.addEventListener(
                'change',
                filterCustomers
            );

        }


        {{-- TOPBAR SEARCH --}}
        if (topbarSearch) {

            topbarSearch.addEventListener(
                'input',
                function () {

                    if (searchInput) {

                        searchInput.value =
                            topbarSearch.value;

                        filterCustomers();

                    }

                }
            );

        }

    });

</script>

</body>
</html>