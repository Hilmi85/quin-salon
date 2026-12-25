<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password - Quin Salon</title>
    <link rel="stylesheet" href="{{ asset('assets/admin/compiled/css/app.css') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <style>
        body { min-height: 100vh; display: grid; place-items: center; background: #f6f4f0; color: #302a25; padding: 24px; }
        .qs-reset-card { width: min(460px, 100%); background: #fffefd; border: 1px solid #e8e2da; border-radius: 18px; padding: 32px; box-shadow: 0 14px 40px rgba(48, 42, 37, .08); }
        .qs-reset-card h1 { font-size: 1.5rem; margin-bottom: 8px; }
        .qs-reset-card p { color: #81786f; font-size: .925rem; }
    </style>
</head>
<body>
    <main class="qs-reset-card">
        <h1>Lupa Password</h1>
        <p>Masukkan email akun admin. Kami akan mengirimkan tautan untuk mengatur ulang password.</p>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
            </div>
            <button type="submit" class="btn btn-primary w-100">Kirim Tautan Reset</button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('admin.login') }}" class="small text-decoration-none">Kembali ke halaman login</a>
        </div>
    </main>
</body>
</html>
