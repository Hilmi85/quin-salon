<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8f7f0">
    <title>Alamat Website Tidak Sesuai | Quin Salon</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --primary: #64765b;
            --primary-hover: #52634b;
            --primary-dark: #3f4e3c;
            --accent: #c6ad82;
            --ink: #343a35;
            --muted: #626a60;
            --paper: #ffffff;
            --canvas: #f8f7f0;
            --line: #e4e7df;
            --font-body: "Plus Jakarta Sans", "Segoe UI", system-ui, -apple-system, sans-serif;
            --font-display: "Bricolage Grotesque", "Plus Jakarta Sans", "Segoe UI", sans-serif;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            display: grid;
            min-width: 320px;
            min-height: 100vh;
            min-height: 100svh;
            margin: 0;
            padding: clamp(1rem, 4vw, 2.5rem);
            place-items: center;
            color: var(--ink);
            background:
                radial-gradient(circle at 100% 0%, rgba(100, 118, 91, 0.16), transparent 36%),
                radial-gradient(circle at 0% 100%, rgba(100, 118, 91, 0.12), transparent 38%),
                var(--canvas);
            font-family: var(--font-body);
            font-size: 1rem;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        main {
            position: relative;
            width: min(560px, 100%);
            padding: clamp(1.8rem, 5vw, 2.6rem);
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 1.7rem;
            background:
                radial-gradient(circle at 100% 0%, rgba(100, 118, 91, 0.1), transparent 44%),
                var(--paper);
            box-shadow: 0 40px 80px -46px rgba(52, 58, 53, 0.55);
            text-align: center;
        }

        main::before {
            position: absolute;
            top: 0;
            right: 0;
            left: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent) 45%, var(--primary));
            content: "";
        }

        .brand-mark {
            display: grid;
            width: 46px;
            height: 46px;
            margin: 0 auto 1.2rem;
            place-items: center;
            border: 1px solid rgba(100, 118, 91, 0.6);
            border-radius: 50%;
            background: linear-gradient(140deg, var(--primary-hover), var(--primary-dark));
            color: #ffffff;
            font-family: var(--font-display);
            font-size: 1.3rem;
            font-weight: 600;
            line-height: 1;
        }

        .code {
            display: inline-block;
            margin-bottom: 12px;
            padding: 7px 12px;
            border: 1px solid rgba(100, 118, 91, 0.18);
            border-radius: 999px;
            background: rgba(100, 118, 91, 0.08);
            color: var(--primary-dark);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.04em;
        }

        h1 {
            margin: 0 0 14px;
            color: var(--ink);
            font-family: var(--font-display);
            font-size: clamp(1.7rem, 5vw, 2.3rem);
            font-weight: 600;
            line-height: 1.12;
            letter-spacing: -0.015em;
        }

        p {
            max-width: 45ch;
            margin: 0 auto 24px;
            color: var(--muted);
            font-size: 0.94rem;
            line-height: 1.65;
        }

        a {
            display: inline-flex;
            min-height: 54px;
            align-items: center;
            justify-content: center;
            padding: 13px 22px;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--primary-hover), var(--primary-dark));
            color: #ffffff;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        a:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 32px -18px rgba(100, 118, 91, 0.75);
        }

        a:focus-visible {
            outline: 3px solid rgba(100, 118, 91, 0.65);
            outline-offset: 3px;
        }

        @media (max-width: 575.98px) {
            main {
                padding: 1.5rem 1.2rem;
                border-radius: 1.35rem;
            }

            a {
                width: 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
            }
        }
    </style>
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
