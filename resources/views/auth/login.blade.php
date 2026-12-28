<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8f7f0">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Admin - Quin Salon</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/quin-design-tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/auth/css/auth-icons.css') }}?v={{ filemtime(public_path('assets/auth/css/auth-icons.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/auth/css/auth.css') }}?v={{ filemtime(public_path('assets/auth/css/auth.css')) }}">

    <link rel="preload" href="{{ asset('assets/auth/fonts/jakarta-var.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/auth/fonts/fraunces-var.woff2') }}" as="font" type="font/woff2" crossorigin>
    <style>
        @font-face {
            font-family: "Plus Jakarta Sans";
            font-style: normal;
            font-weight: 400 800;
            font-display: swap;
            src: url("{{ asset('assets/auth/fonts/jakarta-var.woff2') }}") format("woff2");
        }

        @font-face {
            font-family: "Fraunces";
            font-style: normal;
            font-weight: 400 700;
            font-display: swap;
            src: url("{{ asset('assets/auth/fonts/fraunces-var.woff2') }}") format("woff2");
        }

        @font-face {
            font-family: "Fraunces";
            font-style: italic;
            font-weight: 400 600;
            font-display: swap;
            src: url("{{ asset('assets/auth/fonts/fraunces-italic-var.woff2') }}") format("woff2");
        }
    </style>
</head>

<body class="auth-body">
    <main class="login-page">
        <section class="login-shell" aria-label="Login admin Quin Salon">
            <aside class="login-visual" aria-label="Quin Salon">
                <span class="visual-watermark" aria-hidden="true">Q</span>

                <a class="brand-lockup" href="{{ route('home') }}" aria-label="Quin Salon">
                    <span class="brand-mark" aria-hidden="true">Q</span>
                    <span>
                        <span class="brand-name">Quin Salon</span>
                        <span class="brand-caption">Sewa pakaian &amp; aksesoris</span>
                    </span>
                </a>

                <div class="visual-copy">
                    <p class="visual-eyebrow">Panel administrasi &middot; Edisi pengelolaan</p>
                    <h1 class="visual-title">Persiapan yang <em>rapi</em> untuk setiap momen istimewa.</h1>
                    <p class="visual-description">
                        Kelola katalog busana, aksesoris, paket, dan layanan rias Quin Salon dalam satu ruang kerja yang tenang dan mudah dibaca.
                    </p>
                    <ul class="visual-points">
                        <li>
                            <span class="visual-point-index">01</span>
                            <span>Katalog rapi</span>
                            <i class="bi bi-bag-check" aria-hidden="true"></i>
                        </li>
                        <li>
                            <span class="visual-point-index">02</span>
                            <span>Paket bundling</span>
                            <i class="bi bi-box2-heart" aria-hidden="true"></i>
                        </li>
                        <li>
                            <span class="visual-point-index">03</span>
                            <span>Pesan via WhatsApp</span>
                            <i class="bi bi-whatsapp" aria-hidden="true"></i>
                        </li>
                    </ul>
                </div>

                <div class="visual-foot">
                    <span class="visual-note">
                        <span class="visual-dot" aria-hidden="true"></span>
                        Sistem aktif &middot; Administrasi
                    </span>
                    <span class="visual-edition" aria-hidden="true">N° 01 — Atelier</span>
                </div>
            </aside>

            <section class="login-panel" aria-labelledby="login-title">
                <div class="login-card">
                    <div class="mobile-brand" aria-label="Quin Salon">
                        <span class="brand-mark" aria-hidden="true">Q</span>
                        <span>
                            <span class="brand-name">Quin Salon</span>
                            <span class="brand-caption">Panel administrasi</span>
                        </span>
                    </div>

                    <div class="auth-meta">
                        <span class="auth-meta-index">01</span>
                        <span>Masuk admin</span>
                    </div>

                    <p class="form-eyebrow">Panel administrasi</p>
                    <h2 id="login-title" class="login-title">Selamat datang kembali</h2>
                    <p class="login-subtitle">Masuk untuk mengelola koleksi, paket, dan informasi persewaan Quin Salon.</p>

                    @if (session('status'))
                        <div class="auth-alert is-success" role="status">{{ session('status') }}</div>
                    @endif

                    @if (session('session_expired'))
                        <div class="auth-alert" role="alert">
                            <strong>Sesi berakhir.</strong>
                            <span>{{ session('session_expired') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="auth-alert" role="alert">
                            <strong>Belum berhasil masuk.</strong>
                            <span>Periksa kembali email dan password yang kamu masukkan.</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.store') }}">
                        @csrf

                        <div class="field">
                            <label for="email" class="form-label">Email admin</label>
                            <div class="input-wrap">
                                <i class="bi bi-envelope input-icon" aria-hidden="true"></i>
                                <input
                                    id="email"
                                    type="email"
                                    class="form-control-custom @error('email') is-invalid @enderror"
                                    placeholder="Masukkan email admin"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="email"
                                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                            </div>
                            @error('email')
                                <span id="email-error" class="invalid-feedback-custom">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-wrap has-toggle">
                                <i class="bi bi-shield-lock input-icon" aria-hidden="true"></i>
                                <input
                                    id="password"
                                    type="password"
                                    class="form-control-custom @error('password') is-invalid @enderror"
                                    placeholder="Masukkan password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                                <button
                                    class="password-toggle"
                                    type="button"
                                    aria-label="Tampilkan password"
                                    aria-controls="password"
                                    aria-pressed="false"
                                    onclick="togglePasswordField('password', this)">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            @error('password')
                                <span id="password-error" class="invalid-feedback-custom">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="remember-row">
                            <label for="remember" class="remember-label">
                                <input id="remember" type="checkbox" name="remember" value="1" @checked(old('remember'))>
                                <span>Ingat saya di perangkat ini</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}">Lupa password?</a>
                            @endif
                        </div>

                        <button type="submit" class="btn-auth">
                            <span>Masuk ke dashboard</span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </button>
                    </form>

                    <div class="login-footer">
                        <i class="bi bi-shield-lock" aria-hidden="true"></i>
                        <span>Akses terbatas untuk administrator Quin Salon. Jaga kerahasiaan akun kamu.</span>
                    </div>

                    <p class="login-back">
                        <a href="{{ route('home') }}">
                            <i class="bi bi-arrow-left" aria-hidden="true"></i>
                            Kembali ke katalog publik
                        </a>
                    </p>
                </div>
            </section>
        </section>
    </main>

    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });

        function togglePasswordField(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            const isVisible = input.type === 'password';

            input.type = isVisible ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(isVisible));
            button.setAttribute('aria-label', isVisible ? 'Sembunyikan password' : 'Tampilkan password');

            if (icon) {
                icon.classList.toggle('bi-eye', !isVisible);
                icon.classList.toggle('bi-eye-slash', isVisible);
            }
        }
    </script>
</body>
</html>
