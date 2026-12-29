<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8f7f0">
    <title>Alamat Website Tidak Sesuai | Quin Salon</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/canonical-error.css') }}?v={{ filemtime(public_path('assets/css/canonical-error.css')) }}">
</head>
<body>
    <main>
        <span class="brand-mark" aria-hidden="true">Q</span>
        <span class="code">Alamat berbeda</span>
        <h1>Buka kembali website resmi</h1>
        <p>{{ $message }}</p>
        <a href="{{ $canonicalUrl }}">Buka Quin Salon</a>
    </main>
</body>
</html>
