<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Tugas Saya - Lapor WiFi</title>

    <link
        rel="stylesheet"
        href="{{ asset('teknisi/css/teknisi.css') }}"
    >

</head>

<body>

<div class="layout">

    <!-- =====================================================
         SIDEBAR
    ====================================================== -->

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


        <!-- NAVIGATION -->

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
                class="nav-item active"
            >

                <span class="nav-icon">
                    ✓
                </span>

                <span>
                    Tugas Saya
                </span>

                <span class="notification">
                    {{ $perbaikans->where('status', 'Menunggu')->count() }}
                </span>

            </a>


            <!-- RIWAYAT -->

            <a
                href="{{ route('teknisi.riwayat') }}"
                class="nav-item"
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


        <!-- CURRENT USER -->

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


    <!-- =====================================================
         MAIN CONTENT
    ====================================================== -->

    <main class="main-content">


        <!-- =================================================
             TOPBAR
        ================================================== -->

        <header class="topbar">

            <div class="topbar-title">

                <p>
                    PANEL TEKNISI
                </p>

                <h1>
                    Tugas Saya
                </h1>

            </div>


            <!-- PROFILE -->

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


        <!-- =================================================
             CONTENT
        ================================================== -->

        <section class="page-section task-page">


            <!-- HEADING -->

            <div class="section-heading">

                <span class="section-label">
                    MAINTENANCE
                </span>

                <h2>
                    Daftar Tugas
                </h2>

                <p>
                    Semua laporan WiFi yang diberikan kepada kamu.
                </p>

            </div>


            <!-- =================================================
                 SEARCH + FILTER
            ================================================== -->

            <div class="task-controls">


                <!-- SEARCH -->

                <div class="task-search">

                    <span class="search-icon">
                        ⌕
                    </span>

                    <input
                        type="text"
                        id="taskSearch"
                        placeholder="Cari tugas atau lokasi..."
                    >

                </div>


                <!-- FILTER -->

                <select id="taskFilter">

                    <option value="all">
                        Semua Status
                    </option>

                    <option value="menunggu">
                        Menunggu
                    </option>

                    <option value="dikerjakan">
                        Dikerjakan
                    </option>

                    <option value="selesai">
                        Selesai
                    </option>

                </select>

            </div>


            <!-- =================================================
                 TASK LIST
            ================================================== -->

            <div
                class="task-list"
                id="taskList"
            >

                @forelse($perbaikans as $perbaikan)

                    @php

                        $statusDatabase = strtolower(
                            $perbaikan->status ?? ''
                        );

                        if ($statusDatabase === 'diproses') {

                            $statusFilter = 'dikerjakan';
                            $statusText = 'Dikerjakan';
                            $statusClass = 'process';

                        } elseif ($statusDatabase === 'selesai') {

                            $statusFilter = 'selesai';
                            $statusText = 'Selesai';
                            $statusClass = 'completed';

                        } else {

                            $statusFilter = 'menunggu';
                            $statusText = 'Menunggu';
                            $statusClass = 'waiting';

                        }


                        $laporan = $perbaikan->laporan;


                        $judul = $laporan->judul
                            ?? $laporan->masalah
                            ?? 'Laporan WiFi';


                        $deskripsi = $laporan->deskripsi
                            ?? $laporan->keterangan
                            ?? 'Tidak ada deskripsi laporan.';


                        $lokasi = $laporan->lokasi
                            ?? $laporan->alamat
                            ?? 'Lokasi tidak tersedia';


                        $namaUser = optional($laporan->user)->name
                            ?? optional($laporan->user)->nama
                            ?? 'Pelanggan';

                    @endphp


                    <!-- =================================================
                         TASK
                    ================================================== -->

                    <article
                        class="task-card"
                        data-status="{{ $statusFilter }}"
                    >

                        <div class="task-card-header">

                            <span class="task-id">
                                LP{{ str_pad(
                                    $laporan->id ?? $perbaikan->id,
                                    4,
                                    '0',
                                    STR_PAD_LEFT
                                ) }}
                            </span>

                            <span class="task-status {{ $statusClass }}">
                                {{ $statusText }}
                            </span>

                        </div>


                        <h3>
                            {{ $judul }}
                        </h3>


                        <p class="task-description">
                            {{ $deskripsi }}
                        </p>


                        <div class="task-info">

                            <span>
                                📍 {{ $lokasi }}
                            </span>

                            <span>
                                👤 {{ $namaUser }}
                            </span>

                            <span>

                                🕐

                                {{ optional($perbaikan->created_at)->format('d M Y') }}

                                •

                                {{ optional($perbaikan->created_at)->format('H\:i') }}

                            </span>

                        </div>


                        <!-- =================================================
                             TOMBOL TUGAS
                        ================================================== -->

                        @if($statusDatabase === 'menunggu')

                            <button
                                type="button"
                                class="task-button"
                                onclick="ambilTugas(this)"
                            >
                                Ambil Tugas
                            </button>


                        @elseif($statusDatabase === 'diproses')

                            <form
                                method="POST"
                                action="{{ route('teknisi.tugas.selesai', $perbaikan->id) }}"
                            >

                                @csrf

                                <button
                                    type="submit"
                                    class="task-button"
                                >
                                    Tandai Selesai
                                </button>

                            </form>


                        @else

                            <button
                                type="button"
                                class="task-button done"
                                disabled
                            >
                                ✓ Selesai
                            </button>

                        @endif

                    </article>


                @empty

                    <!-- =================================================
                         BELUM ADA TUGAS
                    ================================================== -->

                    <div class="task-empty">

                        <h3>
                            Belum ada tugas
                        </h3>

                        <p>
                            Saat ini belum ada laporan yang diberikan kepada kamu.
                        </p>

                    </div>

                @endforelse

            </div>


            <!-- =================================================
                 EMPTY STATE
            ================================================== -->

            <div
                class="task-empty"
                id="taskEmpty"
                style="display: none;"
            >

                <h3>
                    Tugas tidak ditemukan
                </h3>

                <p>
                    Tidak ada tugas yang sesuai dengan pencarian.
                </p>

            </div>

        </section>


        <!-- =================================================
             FOOTER
        ================================================== -->

        <footer>
            Lapor WiFi • Teknisi Panel
        </footer>

    </main>

</div>


<!-- =====================================================
     JAVASCRIPT UTAMA
====================================================== -->

<script src="{{ asset('teknisi/js/teknisi.js') }}"></script>


<script>

    /* =====================================================
       AMBIL TUGAS
    ====================================================== */

    function ambilTugas(button) {

        const card =
            button.closest(".task-card");

        const status =
            card.querySelector(".task-status");


        // Ubah status data

        card.dataset.status =
            "dikerjakan";


        // Ubah tulisan status

        status.textContent =
            "Dikerjakan";


        // Ubah class status

        status.className =
            "task-status process";


        // Ubah tombol

        button.textContent =
            "Tandai Selesai";


        // Hapus fungsi onclick lama

        button.onclick = null;


        // Jalankan filter lagi

        filterTasks();

    }


    /* =====================================================
       SEARCH + FILTER
    ====================================================== */

    const search =
        document.getElementById("taskSearch");

    const filter =
        document.getElementById("taskFilter");

    const empty =
        document.getElementById("taskEmpty");


    function filterTasks() {

        const keyword =
            search.value
                .toLowerCase()
                .trim();


        const selected =
            filter.value;


        let visible =
            0;


        document
            .querySelectorAll(".task-card")
            .forEach(function(card) {

                const text =
                    card.textContent
                        .toLowerCase();


                const status =
                    card.dataset.status;


                const matchText =
                    text.includes(keyword);


                const matchStatus =
                    selected === "all" ||
                    status === selected;


                if (
                    matchText &&
                    matchStatus
                ) {

                    card.style.display =
                        "block";

                    visible++;

                } else {

                    card.style.display =
                        "none";

                }

            });


        // Tampilkan empty state jika tidak ada

        empty.style.display =
            visible === 0
                ? "block"
                : "none";

    }


    /* =====================================================
       EVENT SEARCH
    ====================================================== */

    search.addEventListener(
        "input",
        filterTasks
    );


    /* =====================================================
       EVENT FILTER
    ====================================================== */

    filter.addEventListener(
        "change",
        filterTasks
    );

</script>

</body>

</html>