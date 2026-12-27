<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Quin Salon')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('description', $site['about_text'] ?? 'Quin Salon menyediakan persewaan pakaian adat, karnaval, aksesoris, serta jasa rias.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f8f7f0">

    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $site['site_name'] ?? 'Quin Salon' }}">
    <meta property="og:title" content="@yield('title', 'Quin Salon')">
    <meta property="og:description" content="@yield('description', $site['about_text'] ?? 'Quin Salon menyediakan persewaan pakaian adat, karnaval, aksesoris, serta jasa rias.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('img_item_upload/default.jpg'))">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preload" href="{{ asset('assets/customer/fonts/jakarta-var.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/customer/fonts/fraunces-var.woff2') }}" as="font" type="font/woff2" crossorigin>

    <style>
        @font-face {
            font-family: "Plus Jakarta Sans";
            font-style: normal;
            font-weight: 400 800;
            font-display: swap;
            src: url("{{ asset('assets/customer/fonts/jakarta-var.woff2') }}") format("woff2");
        }

        @font-face {
            font-family: "Bricolage Grotesque";
            font-style: normal;
            font-weight: 500 800;
            font-display: swap;
            src: url("{{ asset('assets/customer/fonts/bricolage-grotesque-var.woff2') }}") format("woff2");
        }

        @font-face {
            font-family: "Fraunces";
            font-style: normal;
            font-weight: 400 700;
            font-display: swap;
            src: url("{{ asset('assets/customer/fonts/fraunces-var.woff2') }}") format("woff2");
        }

        @font-face {
            font-family: "Fraunces";
            font-style: italic;
            font-weight: 400 600;
            font-display: swap;
            src: url("{{ asset('assets/customer/fonts/fraunces-italic-var.woff2') }}") format("woff2");
        }
    </style>

    @php
        $customerStylesheet = request()->routeIs('home')
            ? 'assets/customer/css/customer.home.head.min.css'
            : 'assets/customer/css/customer.bundle.head.min.css';
    @endphp
    <link href="{{ asset($customerStylesheet) }}?v={{ filemtime(public_path($customerStylesheet)) }}" rel="stylesheet">

    @stack('styles')
    @stack('preloads')
</head>
