<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f7f0">
    <meta name="robots" content="noindex, nofollow">
    <title>Atur Ulang Password - Quin Salon</title>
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
<body class="auth-body auth-reset">
    <main class="auth-sheet">
        <span class="auth-sheet-mark" aria-hidden="true">Q</span>

        <a class="reset-brand" href="{{ route('admin.login') }}" aria-label="Quin Salon">
            <span class="reset-brand-mark" aria-hidden="true">Q</span>
            <span>
                <span class="reset-brand-name">Quin Salon</span>
                <span class="reset-brand-caption">Panel administrasi</span>
            </span>
        </a>

        <div class="auth-meta">
            <span class="auth-meta-index">03</span>
            <span>Keamanan akun</span>
        </div>

        <h1>Atur Ulang Password</h1>
        <p>Buat password baru yang mudah kamu ingat namun tetap kuat.</p>

        @if($errors->any())
            <div class="auth-alert" role="alert">
                <ul class="auth-alert-list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="field">
                <label for="email" class="form-label">Email</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope input-icon" aria-hidden="true"></i>
                    <input type="email" id="email" name="email" class="form-control-custom" value="{{ old('email', $request->email) }}" required autofocus autocomplete="email">
                </div>
            </div>

            <div class="field">
                <label for="password" class="form-label">Password Baru</label>
                <div class="input-wrap has-toggle">
                    <i class="bi bi-shield-lock input-icon" aria-hidden="true"></i>
                    <input type="password" id="password" name="password" class="form-control-custom @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required autocomplete="new-password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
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
                @else
                    <span class="field-hint">Gunakan minimal 8 karakter agar akun tetap aman.</span>
                @enderror
            </div>

            <div class="field">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <div class="input-wrap has-toggle">
                    <i class="bi bi-shield-check input-icon" aria-hidden="true"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control-custom" placeholder="Ulangi password baru" required autocomplete="new-password">
                    <button
                        class="password-toggle"
                        type="button"
                        aria-label="Tampilkan konfirmasi password"
                        aria-controls="password_confirmation"
                        aria-pressed="false"
                        onclick="togglePasswordField('password_confirmation', this)">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-auth">
                <span>Simpan Password</span>
                <i class="bi bi-check2-circle" aria-hidden="true"></i>
            </button>
        </form>

        <div class="reset-back">
            <a href="{{ route('admin.login') }}">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Kembali ke halaman login
            </a>
        </div>
    </main>

    <script>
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
