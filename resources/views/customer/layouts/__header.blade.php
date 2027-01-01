<!DOCTYPE html>
<html lang="id">
<head>
    @php
        $qsDefaultOgImage = asset('assets/customer/img/og-quin-salon.jpg');
        $qsOgImage = trim($__env->yieldContent('og_image')) ?: $qsDefaultOgImage;
        $qsUsesDefaultOgImage = $qsOgImage === $qsDefaultOgImage;
        $qsOgTitle = trim($__env->yieldContent('title')) ?: ($site['site_name'] ?? 'Quin Salon');
        $qsOgDescription = trim($__env->yieldContent('description')) ?: ($site['about_text'] ?? 'Quin Salon menyediakan persewaan pakaian adat, karnaval, pernikahan, aksesoris, serta jasa rias.');
        $qsOgImageAlt = $qsUsesDefaultOgImage
            ? 'Quin Salon — sewa pakaian adat, karnaval, pernikahan, aksesoris, dan jasa rias'
            : $qsOgTitle;
    @endphp
    <meta charset="utf-8">
    <title>@yield('title', 'Quin Salon')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $qsOgDescription }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="item-inquiry-click-url" content="{{ route('catalog.item.inquiry-click', ['item' => '__ITEM__'], false) }}">
    <meta name="bundle-inquiry-click-url" content="{{ route('catalog.bundle.inquiry-click', ['bundle' => '__BUNDLE__'], false) }}">
    <meta name="theme-color" content="#faf6ef">

    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $site['site_name'] ?? 'Quin Salon' }}">
    <meta property="og:title" content="{{ $qsOgTitle }}">
    <meta property="og:description" content="{{ $qsOgDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $qsOgImage }}">
    <meta property="og:image:secure_url" content="{{ $qsOgImage }}">
    @if($qsUsesDefaultOgImage)
        <meta property="og:image:type" content="image/jpeg">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    @endif
    <meta property="og:image:alt" content="{{ $qsOgImageAlt }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $qsOgTitle }}">
    <meta name="twitter:description" content="{{ $qsOgDescription }}">
    <meta name="twitter:image" content="{{ $qsOgImage }}">
    <meta name="twitter:image:alt" content="{{ $qsOgImageAlt }}">

    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">

    <link rel="preload" href="{{ asset('assets/customer/fonts/jakarta-var.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/customer/fonts/fraunces-var.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/customer/fonts/fraunces-italic-var.woff2') }}" as="font" type="font/woff2" crossorigin>

    <link rel="stylesheet" href="{{ asset('assets/customer/css/customer-fonts.css') }}?v={{ filemtime(public_path('assets/customer/css/customer-fonts.css')) }}">

    @php
        $customerStylesheet = request()->routeIs('home')
            ? 'assets/customer/css/customer.home.head.min.css'
            : 'assets/customer/css/customer.bundle.head.min.css';
    @endphp
    <link href="{{ asset($customerStylesheet) }}?v={{ filemtime(public_path($customerStylesheet)) }}" rel="stylesheet">

    @php
        $customerRoseTheme = 'assets/customer/css/customer-rose-theme.css';
    @endphp
    <link href="{{ asset($customerRoseTheme) }}?v={{ filemtime(public_path($customerRoseTheme)) }}" rel="stylesheet">

    @stack('styles')
    @stack('preloads')
</head>
