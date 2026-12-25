<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atur Ulang Password - Quin Salon</title>
    <link rel="stylesheet" href="{{ asset('assets/admin/compiled/css/app.css') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <style>
        body { min-height: 100vh; display: grid; place-items: center; background: #f6f4f0; color: #302a25; padding: 24px; }
        .qs-reset-card { width: min(460px, 100%); background: #fffefd; border: 1px solid #e8e2da; border-radius: 18px; padding: 32px; box-shadow: 0 14px 40px rgba(48, 42, 37, .08); }
        .qs-reset-card h1 { font-size: 1.5rem; margin-bottom: 8px; }
    </style>
</head>
<body>
    <main class="qs-reset-card">
        <h1>Atur Ulang Password</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $request->email) }}" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password Baru</label>
                <input type="password" id="password" name="password" class="form-control" required autocomplete="new-password">
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-primary w-100">Simpan Password</button>
        </form>
    </main>
</body>
</html>
