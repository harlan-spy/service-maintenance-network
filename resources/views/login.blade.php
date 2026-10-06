<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Service Maintenance</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body class="auth-page">

<main class="auth-container">

    <!-- Kiri -->
    <section class="auth-visual">

        <div class="visual-content">

            <div class="brand-mark">W</div>

            <span class="visual-label">SERVICE MAINTENANCE</span>

            <h1>
                Laporkan Kendala<br>
                WiFi dengan Mudah.
            </h1>

            <p>
                Sampaikan kendala jaringan WiFi Anda dan
                pantau proses perbaikannya dengan mudah.
            </p>

            <div class="wifi-illustration">

                <div class="wifi-ring ring-one"></div>
                <div class="wifi-ring ring-two"></div>
                <div class="wifi-ring ring-three"></div>
                <div class="wifi-dot"></div>

            </div>

            <div class="visual-bottom">

                <span>● Sistem Pelaporan WiFi</span>
                <span>● Cepat & Terorganisir</span>

            </div>

        </div>

    </section>

    <!-- Kanan -->
    <section class="auth-form-section">

        <div class="auth-form-wrapper">

            <div class="mobile-brand">

                <div class="brand-mark">W</div>

                <span>Service Maintenance</span>

            </div>

            <div class="form-heading">

                <span class="heading-small">SELAMAT DATANG KEMBALI</span>

                <h2>Masuk ke Akun</h2>

                <p>Silakan masuk untuk melanjutkan ke sistem.</p>

            </div>

            <form action="{{ route('login.store') }}" method="POST">

                @csrf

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

                    <label>Password</label>

                    <div class="input-wrapper">

                        <span class="input-icon">●</span>

                        <input
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            required>

                    </div>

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
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <button type="submit" class="primary-button full-button">
                    Masuk
                </button>

            </form>


            <p class="auth-switch">

                Belum mempunyai akun?

                <a href="{{ route('register') }}">Daftar sekarang</a>

            </p>

        </div>

    </section>

</main>

<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>