<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f7f0">
    <meta name="robots" content="noindex, nofollow">
    <title>Lupa Password - Quin Salon</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/quin-design-tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/extensions/bootstrap-icons/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/auth/css/auth.css') }}?v={{ filemtime(public_path('assets/auth/css/auth.css')) }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
            <span class="auth-meta-index">02</span>
            <span>Bantuan akses</span>
        </div>

        <h1>Lupa Password</h1>
        <p>Masukkan email akun admin. Kami akan mengirimkan tautan untuk mengatur ulang password.</p>

        @if(session('status'))
            <div class="auth-alert is-success" role="status">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="auth-alert" role="alert">
                <ul class="auth-alert-list">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="field">
                <label for="email" class="form-label">Email</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope input-icon" aria-hidden="true"></i>
                    <input type="email" id="email" name="email" class="form-control-custom" value="{{ old('email') }}" placeholder="nama@quinsalon.id" required autofocus autocomplete="email">
                </div>
            </div>
            <button type="submit" class="btn-auth">
                <span>Kirim Tautan Reset</span>
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </button>
        </form>

        <div class="reset-back">
            <a href="{{ route('admin.login') }}">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Kembali ke halaman login
            </a>
        </div>
    </main>
</body>
</html>
