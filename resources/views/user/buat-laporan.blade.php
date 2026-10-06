<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Laporan - Service Maintenance</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buat-laporan.css') }}">
</head>

<body>

<div class="app-layout">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            <div class="brand-mark">W</div>

            <div>
                <strong>Netwrok</strong>
                <span>Service</span>
            </div>
        </div>

        <div class="sidebar-user">
            <div class="sidebar-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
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

            <a href="{{ route('user.buat-laporan') }}" class="nav-link active">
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
                <h1>Buat Laporan</h1>
            </div>

            <a href="{{ route('user.profil') }}" class="top-profile">

                <div class="top-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
                </div>

                <div>
                    <strong>{{ auth()->user()->name ?? 'Pengguna' }}</strong>
                    <span>Akun Saya</span>
                </div>

            </a>

        </header>


        <div class="form-layout">

            <!-- Form -->
            <section class="content-card report-form-card">

                <div class="form-card-heading">

                    <div class="heading-icon">＋</div>

                    <div>
                        <span class="section-label">LAPORAN KENDALA</span>

                        <h2>Sampaikan Kendala Anda</h2>

                        <p>
                            Isi informasi kendala dengan lengkap agar dapat ditangani dengan tepat.
                        </p>
                    </div>

                </div>


                <form
                    action="{{ route('user.buat-laporan.store') }}"
                    method="POST"
                    id="reportForm">

                    @csrf

                    <div class="form-row">

                        <div class="form-group">

                            <label for="alamat">Lokasi</label>

                            <input
                                type="text"
                                id="alamat"
                                name="alamat"
                                value="{{ old('alamat') }}"
                                placeholder="Contoh: Ruang Lab Komputer"
                                required>

                        </div>


                        <div class="form-group">

                            <label for="judul">Jenis Kendala</label>

                            <select
                                id="judul"
                                name="judul"
                                required>

                                <option value="">
                                    Pilih jenis kendala
                                </option>

                                <option
                                    value="Tidak ada koneksi"
                                    {{ old('judul') == 'Tidak ada koneksi' ? 'selected' : '' }}>
                                    Tidak ada koneksi
                                </option>

                                <option
                                    value="Internet lambat"
                                    {{ old('judul') == 'Internet lambat' ? 'selected' : '' }}>
                                    Internet lambat
                                </option>

                                <option
                                    value="WiFi tidak terdeteksi"
                                    {{ old('judul') == 'WiFi tidak terdeteksi' ? 'selected' : '' }}>
                                    WiFi tidak terdeteksi
                                </option>

                                <option
                                    value="Koneksi terputus"
                                    {{ old('judul') == 'Koneksi terputus' ? 'selected' : '' }}>
                                    Koneksi terputus
                                </option>

                                <option
                                    value="Lainnya"
                                    {{ old('judul') == 'Lainnya' ? 'selected' : '' }}>
                                    Lainnya
                                </option>

                            </select>

                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group">

                            <label for="prioritas">Prioritas</label>

                            <select
                                id="prioritas"
                                name="prioritas"
                                required>

                                <option value="">
                                    Pilih prioritas
                                </option>

                                <option
                                    value="Rendah"
                                    {{ old('prioritas') == 'Rendah' ? 'selected' : '' }}>
                                    Rendah
                                </option>

                                <option
                                    value="Sedang"
                                    {{ old('prioritas') == 'Sedang' ? 'selected' : '' }}>
                                    Sedang
                                </option>

                                <option
                                    value="Tinggi"
                                    {{ old('prioritas') == 'Tinggi' ? 'selected' : '' }}>
                                    Tinggi
                                </option>

                            </select>

                        </div>


                        <div class="form-group">

                            <label for="perangkat">Perangkat</label>

                            <input
                                type="text"
                                id="perangkat"
                                name="perangkat"
                                value="{{ old('perangkat') }}"
                                placeholder="Contoh: Access Point / Laptop"
                                required>

                        </div>

                    </div>


                    <div class="form-group">

                        <label for="deskripsi">
                            Deskripsi Kendala
                        </label>

                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="6"
                            placeholder="Jelaskan kendala yang terjadi secara detail..."
                            required>{{ old('deskripsi') }}</textarea>

                        <span class="field-help">
                            Jelaskan kapan kendala terjadi dan kondisi jaringan saat mengalami masalah.
                        </span>

                    </div>


                    @if ($errors->any())

                        <div class="form-message error">

                            <ul>

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif


                    @if (session('success'))

                        <div class="form-message success">
                            {{ session('success') }}
                        </div>

                    @endif


                    <div class="form-actions">

                        <a
                            href="{{ route('user.dashboard') }}"
                            class="secondary-button">

                            Batal

                        </a>


                        <button
                            type="submit"
                            class="primary-button">

                            Kirim Laporan

                        </button>

                    </div>

                </form>

            </section>


            <!-- Tips -->
            <aside class="content-card tips-card">

                <div class="tips-icon">i</div>

                <h2>Tips Membuat Laporan</h2>


                <div class="tip-item">

                    <span>01</span>

                    <p>
                        Tulis lokasi dengan jelas agar teknisi mudah menemukan perangkat.
                    </p>

                </div>


                <div class="tip-item">

                    <span>02</span>

                    <p>
                        Pilih jenis kendala yang paling sesuai dengan kondisi jaringan.
                    </p>

                </div>


                <div class="tip-item">

                    <span>03</span>

                    <p>
                        Berikan deskripsi sedetail mungkin mengenai masalah yang terjadi.
                    </p>

                </div>


                <div class="tips-note">

                    <strong>Perlu diperhatikan</strong>

                    <p>
                        Laporan akan diteruskan kepada admin untuk diperiksa sebelum ditugaskan kepada teknisi.
                    </p>

                </div>

            </aside>

        </div>

    </main>

</div>


<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>