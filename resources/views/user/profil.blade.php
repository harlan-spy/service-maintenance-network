<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil - Service Maintenance</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">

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

            <a href="{{ route('user.buat-laporan') }}" class="nav-link">
                <span>＋</span>
                <span>Buat Laporan</span>
            </a>

            <a href="{{ route('user.laporan') }}" class="nav-link">
                <span>▤</span>
                <span>Laporan Saya</span>
            </a>


            <span class="nav-title nav-title-space">AKUN</span>

            <a href="{{ route('user.profil') }}" class="nav-link active">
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

                <span class="page-label">AKUN</span>

                <h1>Profil Saya</h1>

            </div>


            <a href="{{ route('user.profil') }}" class="top-profile">

                <div class="top-avatar">

                    {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}

                </div>

                <div>

                    <strong>
                        {{ auth()->user()->name ?? 'Pengguna' }}
                    </strong>

                    <span>Akun Saya</span>

                </div>

            </a>

        </header>


        <!-- Hero -->
        <section class="profile-hero">

            <div class="profile-hero-background"></div>

            <div class="profile-hero-content">

                <div class="profile-large-avatar">

                    {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}

                </div>


                <div class="profile-hero-info">

                    <span class="profile-role">
                        PENGGUNA
                    </span>

                    <h2>
                        {{ auth()->user()->name ?? 'Pengguna' }}
                    </h2>

                    <p>
                        {{ auth()->user()->email ?? '-' }}
                    </p>

                </div>


                <div class="profile-status">

                    <span class="status-dot"></span>

                    Akun Aktif

                </div>

            </div>

        </section>


        <div class="profile-grid">

            <!-- Form Profil -->
            <section class="content-card profile-form-card">

                <div class="profile-section-heading">

                    <div class="section-heading-icon">
                        ♙
                    </div>

                    <div>

                        <span class="section-label">
                            INFORMASI AKUN
                        </span>

                        <h2>Data Pribadi</h2>

                        <p>
                            Perbarui informasi akun Anda di bawah ini.
                        </p>

                    </div>

                </div>


                <form
                    action="{{ route('user.profil.update') }}"
                    method="POST">

                    @csrf

                    @method('PUT')


                    <div class="form-row">

                        <div class="form-group">

                            <label>
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', auth()->user()->name ?? '') }}"
                                required>

                        </div>


                        <div class="form-group">

                            <label>
                                Nomor Telepon
                            </label>

                            <input
                                type="tel"
                                name="phone"
                                value="{{ old('phone', auth()->user()->phone ?? '') }}"
                                placeholder="Nomor telepon">

                        </div>

                    </div>


                    <div class="form-group">

                        <label>
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email', auth()->user()->email ?? '') }}"
                            required>

                    </div>


                    <div class="password-divider">

                        <span>KEAMANAN AKUN</span>

                    </div>


                    <div class="form-group">

                        <label>
                            Password Baru
                        </label>

                        <input
                            type="password"
                            name="password"
                            placeholder="Kosongkan jika tidak ingin mengganti password">

                        <span class="field-help">
                            Gunakan minimal 6 karakter jika ingin mengganti password.
                        </span>

                    </div>


                    @if(session('success'))

                        <div class="form-message success">

                            {{ session('success') }}

                        </div>

                    @endif


                    @if($errors->any())

                        <div class="form-message error">

                            <ul>

                                @foreach($errors->all() as $error)

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    @endif


                    <div class="profile-actions">

                        <button
                            type="submit"
                            class="primary-button">

                            Simpan Perubahan

                        </button>

                    </div>

                </form>

            </section>


            <!-- Side -->
            <aside class="profile-side">


                <section class="content-card account-card">

                    <div class="side-card-heading">

                        <span class="section-label">
                            AKUN
                        </span>

                        <h2>
                            Informasi Akun
                        </h2>

                    </div>


                    <div class="account-info">


                        <div class="account-info-item">

                            <span>Status</span>

                            <strong class="account-active">

                                <i></i>

                                Aktif

                            </strong>

                        </div>


                        <div class="account-info-item">

                            <span>Tipe Akun</span>

                            <strong>
                                Pengguna
                            </strong>

                        </div>


                        <div class="account-info-item">

                            <span>ID Pengguna</span>

                            <strong>

                                USR{{ str_pad(auth()->user()->id ?? 1, 3, '0', STR_PAD_LEFT) }}

                            </strong>

                        </div>


                    </div>

                </section>


                <section class="content-card profile-help-card">

                    <div class="help-icon">
                        ?
                    </div>

                    <h2>
                        Butuh Bantuan?
                    </h2>

                    <p>

                        Jika mengalami kendala dalam menggunakan sistem pelaporan,
                        silakan hubungi admin.

                    </p>


                    <div class="help-line">

                        <span>●</span>

                        Hubungi Admin

                    </div>

                </section>


            </aside>

        </div>

    </main>

</div>


<script src="{{ asset('js/app.js') }}"></script>

</body>

</html>