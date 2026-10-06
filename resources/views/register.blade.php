<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Service Maintenance</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>

<body class="auth-page">

<main class="auth-container">

    <!-- Kiri -->
    <section class="auth-visual">

        <div class="visual-content">

            <div class="brand-mark">W</div>

            <span class="visual-label">SERVICE MAINTENANCE</span>

            <h1>
                Buat Akun dan<br>
                Laporkan Kendala.
            </h1>

            <p>
                Daftarkan akun Anda untuk membuat laporan
                dan memantau proses perbaikan jaringan.
            </p>

            <div class="wifi-illustration">

                <div class="wifi-ring ring-one"></div>
                <div class="wifi-ring ring-two"></div>
                <div class="wifi-ring ring-three"></div>
                <div class="wifi-dot"></div>

            </div>

            <div class="visual-bottom">

                <span>● Mudah Digunakan</span>
                <span>● Pantau Status Laporan</span>

            </div>

        </div>

    </section>

    <!-- Kanan -->
    <section class="auth-form-section">

        <div class="auth-form-wrapper register-wrapper">

            <div class="form-heading">

                <span class="heading-small">BUAT AKUN BARU</span>

                <h2>Daftar Akun</h2>

                <p>Lengkapi data berikut untuk membuat akun.</p>

            </div>

            <form action="{{ route('register.store') }}" method="POST">

                @csrf

                <div class="form-group">

                    <label>Nama Lengkap</label>

                    <div class="input-wrapper">

                        <span class="input-icon">N</span>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            required>

                    </div>

                </div>

                <div class="form-group">

                    <label>Email</label>

                    <div class="input-wrapper">

                        <span class="input-icon">@</span>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            required>

                    </div>

                </div>

                <div class="form-group">

                    <label>Nomor Telepon</label>

                    <div class="input-wrapper">

                        <span class="input-icon">T</span>

                        <input
                            type="tel"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="Masukkan nomor telepon"
                            required>

                    </div>

                </div>

                <div class="form-group">

                    <label>Password</label>

                    <div class="input-wrapper">

                        <span class="input-icon">●</span>

                        <input
                            type="password"
                            name="password"
                            placeholder="Minimal 6 karakter"
                            required>

                    </div>

                </div>

                @if($errors->any())

                    <div class="form-message error">

                        <ul>

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                @if(session('success'))

                    <div class="form-message success">

                        {{ session('success') }}

                    </div>

                @endif

                <button type="submit" class="primary-button full-button">

                    Buat Akun

                </button>

            </form>

            <p class="auth-switch">

                Sudah mempunyai akun?

                <a href="{{ route('login') }}">Masuk sekarang</a>

            </p>

        </div>

    </section>

</main>

<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>