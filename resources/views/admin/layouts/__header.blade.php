<!DOCTYPE html>
<html lang="id" class="@yield('html-class')">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="@yield('viewport', 'width=device-width, initial-scale=1.0')">
    <meta name="theme-color" content="#f8f7f0">
    <meta name="description" content="Panel administrasi Quin Salon untuk mengelola katalog, paket, pengaturan situs, pengguna, dan peran.">
    <title>@yield('title', 'Admin') | Quin Salon</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preload" href="{{ asset('assets/admin/fonts/jakarta-var.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/admin/fonts/fraunces-var.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/admin/fonts/fraunces-italic-var.woff2') }}" as="font" type="font/woff2" crossorigin>

    <style>
        @font-face {
            font-family: "Plus Jakarta Sans";
            font-style: normal;
            font-weight: 400 800;
            font-display: swap;
            src: url("{{ asset('assets/admin/fonts/jakarta-var.woff2') }}") format("woff2");
        }

        @font-face {
            font-family: "Fraunces";
            font-style: normal;
            font-weight: 400 700;
            font-display: swap;
            src: url("{{ asset('assets/admin/fonts/fraunces-var.woff2') }}") format("woff2");
        }

        @font-face {
            font-family: "Fraunces";
            font-style: italic;
            font-weight: 400 600;
            font-display: swap;
            src: url("{{ asset('assets/admin/fonts/fraunces-italic-var.woff2') }}") format("woff2");
        }
    </style>

    <link rel="stylesheet" href="{{ asset('assets/admin/css/admin.head.min.css') }}?v={{ filemtime(public_path('assets/admin/css/admin.head.min.css')) }}">
    @yield('css')
</head>
