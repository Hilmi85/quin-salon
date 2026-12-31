@extends('customer.layouts.master')

@section('title', 'Kontak & Lokasi - ' . ($site['site_name'] ?? 'Quin Salon'))
@section('description', 'Hubungi Quin Salon melalui WhatsApp, Instagram, TikTok, email, atau kunjungi langsung lokasi kami. Lihat peta lokasi dan jam operasional.')

@section('content')
@php
    $siteName = $site['site_name'] ?? 'Quin Salon';
    $openingHours = $site['opening_hours'] ?? 'Senin - Sabtu, 08.00 - 20.00 WIB';

    $waGeneralUrl = $waService->generalInquiry();
    $waNumber = $waService->adminNumber();
    $waLocal = $waNumber ? preg_replace('/^62/', '0', $waNumber) : null;
    $waDisplay = $waLocal ? implode('-', str_split($waLocal, 4)) : null;

    $address = filled($site['address'] ?? null) ? $site['address'] : 'Sebani, Gadingrejo, Kota Pasuruan';
    $mapsUrl = $site['maps_url'] ?? null;
    $mapQuery = rawurlencode($address . ', Indonesia');
    $mapLink = filled($mapsUrl)
        ? $mapsUrl
        : 'https://www.google.com/maps/search/?api=1&query=' . $mapQuery;

    $mapsCoordinates = null;

    if (filled($mapsUrl) && preg_match('/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/', $mapsUrl, $matches)) {
        $mapsCoordinates = $matches[1] . ',' . $matches[2];
    }

    $mapEmbedUrl = filled($mapsCoordinates)
        ? 'https://www.google.com/maps?q=' . rawurlencode($mapsCoordinates) . '&z=17&output=embed'
        : 'https://www.google.com/maps?q=' . $mapQuery . '&output=embed';

    /*
     * Peta statis lokal untuk layar kecil (mobile & tablet).
     * Iframe Google Maps lintas-domain bisa terpotong pada emulasi perangkat
     * Chrome 159/160 (viewport OOPIF terbagi oleh devicePixelRatio), sehingga
     * peta ditampilkan sebagai gambar statis penuh dan diketuk untuk membuka
     * Google Maps. Iframe interaktif tetap dipakai di desktop (>= 992px).
     */
    $staticMapAsset = 'assets/customer/img/peta-lokasi-quin-salon.webp';
    $useStaticMap = false;

    if (filled($mapsCoordinates) && is_file(public_path($staticMapAsset))) {
        [$mapLat, $mapLng] = array_map('floatval', explode(',', $mapsCoordinates));

        $useStaticMap = abs($mapLat - (-7.6492846)) <= 0.002
            && abs($mapLng - 112.8903835) <= 0.002;
    }

    $instagramUrl = $site['instagram_url'] ?? null;
    $tiktokUrl = $site['tiktok_url'] ?? null;
    $email = $site['email'] ?? null;

    $socialHandle = function (?string $url): ?string {
        if (! filled($url)) {
            return null;
        }

        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');

        if ($path === '') {
            return null;
        }

        return '@' . ltrim($path, '@');
    };
@endphp

<section class="container-fluid customer-hero qs-contact-hero position-relative overflow-hidden">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="qs-contact-crumbs">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kontak</li>
            </ol>
        </nav>

        <div class="qs-contact-hero-grid">
            <div class="qs-contact-hero-copy qs-reveal is-visible">
                <div class="qs-contact-kicker">
                    {{-- <span class="qs-contact-kicker-line" aria-hidden="true"></span>
                    <span class="qs-contact-eyebrow">Kontak &amp; Lokasi</span> --}}
                </div>

                <h1 class="qs-contact-title">Mampir, <em>chat</em>, atau <em>kepoin</em> kami dulu.</h1>
            </div>

            <p class="qs-contact-desc qs-reveal is-visible">
                Ada pertanyaan soal koleksi, ukuran, atau jadwal sewa? Tim {{ $siteName }} siap membantu.
            </p>
        </div>
    </div>
</section>

<section class="container-fluid qs-contact-section section-cream">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-5">
                <div class="qs-contact-intro qs-reveal">
                    {{-- <span class="section-eyebrow mb-2">Langsung terhubung</span>
                    <h2 class="section-title mb-2">Pilih cara paling nyaman.</h2> --}}
                    {{-- <p class="text-soft mb-0">
                        Balasan tercepat lewat WhatsApp. Ikuti sosial media kami untuk melihat koleksi terbaru.
                    </p> --}}
                </div>

                <div class="contact-channels qs-reveal">
                    @if($waGeneralUrl)
                        <a href="{{ $waGeneralUrl }}" class="contact-channel contact-channel-wa" target="_blank" rel="noopener noreferrer">
                            <span class="contact-channel-icon">
                                <i class="fab fa-whatsapp" aria-hidden="true"></i>
                            </span>
                            <span class="contact-channel-body">
                                <strong>WhatsApp</strong>
                                <span>{{ $waDisplay ? $waDisplay . ' · balasan tercepat' : 'Chat langsung ke admin' }}</span>
                            </span>
                            <i class="fa fa-arrow-up-right-from-square contact-channel-arrow" aria-hidden="true"></i>
                        </a>
                    @endif

                    @if($instagramUrl)
                        <a href="{{ $instagramUrl }}" class="contact-channel" target="_blank" rel="noopener noreferrer">
                            <span class="contact-channel-icon">
                                <i class="fab fa-instagram" aria-hidden="true"></i>
                            </span>
                            <span class="contact-channel-body">
                                <strong>Instagram</strong>
                                <span>{{ $socialHandle($instagramUrl) ?? 'Lihat koleksi dan aktivitas terbaru' }}</span>
                            </span>
                            <i class="fa fa-arrow-up-right-from-square contact-channel-arrow" aria-hidden="true"></i>
                        </a>
                    @endif

                    @if($tiktokUrl)
                        <a href="{{ $tiktokUrl }}" class="contact-channel" target="_blank" rel="noopener noreferrer">
                            <span class="contact-channel-icon">
                                <i class="fab fa-tiktok" aria-hidden="true"></i>
                            </span>
                            <span class="contact-channel-body">
                                <strong>TikTok</strong>
                                <span>{{ $socialHandle($tiktokUrl) ?? 'Tonton video koleksi dan behind the scene' }}</span>
                            </span>
                            <i class="fa fa-arrow-up-right-from-square contact-channel-arrow" aria-hidden="true"></i>
                        </a>
                    @endif

                    @if($email)
                        <a href="mailto:{{ $email }}" class="contact-channel">
                            <span class="contact-channel-icon">
                                <i class="fa fa-envelope" aria-hidden="true"></i>
                            </span>
                            <span class="contact-channel-body">
                                <strong>Email</strong>
                                <span>{{ $email }}</span>
                            </span>
                            <i class="fa fa-arrow-right contact-channel-arrow" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-map qs-reveal" data-qs-map>
                    <div class="qs-map-stage">
                        <button
                            type="button"
                            class="qs-map-facade{{ $useStaticMap ? ' qs-map-facade--static' : '' }}"
                            data-map-src="{{ $mapEmbedUrl }}"
                            data-map-link="{{ $mapLink }}"
                            data-map-title="Peta lokasi {{ $siteName }}"
                            aria-label="Tampilkan peta lokasi {{ $siteName }}"
                        >
                            <i class="fa fa-location-dot" aria-hidden="true"></i>
                            <strong>Tampilkan peta lokasi</strong>
                            <span>Ketuk untuk memuat Google Maps</span>
                            @if($useStaticMap)
                                <span class="qs-map-action" aria-hidden="true">Buka di Google Maps</span>
                            @endif
                        </button>
                        @if($useStaticMap)
                            <a
                                class="qs-map-credit"
                                href="https://www.openstreetmap.org/copyright"
                                target="_blank"
                                rel="noopener noreferrer"
                            >© OpenStreetMap contributors</a>
                        @endif
                    </div>
                    <noscript>
                        <iframe
                            src="{{ $mapEmbedUrl }}"
                            title="Peta lokasi {{ $siteName }}"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    </noscript>

                    <div class="contact-map-card">
                        <div class="contact-map-copy">
                            <small>Kunjungi kami</small>
                            <strong>{{ $address }}</strong>
                            <span class="contact-map-hours">
                                <i class="fa fa-clock-rotate-left" aria-hidden="true"></i>
                                <span>Jam operasional: {{ $openingHours }}</span>
                            </span>
                        </div>

                        <a href="{{ $mapLink }}" class="contact-map-link" target="_blank" rel="noopener noreferrer">
                            Buka rute
                            <i class="fa fa-arrow-up-right-from-square" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
