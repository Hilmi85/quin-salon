@extends('customer.layouts.master')

@section('title', $item->name . ' - ' . ($item->category->cat_name ?? 'Katalog') . ' | ' . ($site['site_name'] ?? 'Quin Salon'))
@section('description', \Illuminate\Support\Str::limit(strip_tags($item->description ?: 'Detail ' . $item->name . ' di Quin Salon.'), 155))
@section('og_type', 'product')
@section('og_image', $item->image_url)

@section('content')
@php
    $referrer = request()->headers->get('referer');
    $sameOriginReferrer = $referrer && parse_url($referrer, PHP_URL_HOST) === request()->getHost();
    $backUrl = $sameOriginReferrer && $referrer !== url()->current() ? $referrer : route('catalog');
    $isService = \App\Support\ItemOptions::isService($item->item_type);
    $typeLabel = \App\Support\ItemOptions::label($item->item_type);
    $typeIcon = \App\Support\ItemOptions::icon($item->item_type);
    $waUrl = $waService->itemInquiry($item);
    $formatPrice = fn ($value, $unit = null) => 'Rp' . number_format((float) ($value ?? 0), 0, ',', '.') . ($unit ? ' ' . $unit : '');
@endphp

<section class="container-fluid customer-hero qs-detail-hero qs-page-catalog-item position-relative overflow-hidden">
    <div class="container position-relative">
        <div class="qs-detail-topbar">
            <a
                href="{{ $backUrl }}"
                class="qs-detail-back"
                onclick="if (document.referrer && document.referrer.indexOf(location.origin) === 0 && window.history.length > 1) { window.history.back(); return false; }"
            >
                <i class="fa fa-arrow-left" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>

            <nav aria-label="breadcrumb" class="qs-detail-breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('catalog') }}">Katalog</a></li>
                    @if($item->category)
                        <li class="breadcrumb-item"><a href="{{ route('catalog.category', $item->category->slug) }}">{{ $item->category->cat_name }}</a></li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $item->name }}</li>
                </ol>
            </nav>
        </div>

        <div class="qs-detail-hero-grid">
            <div class="qs-detail-hero-copy qs-reveal is-visible">
                <div class="qs-detail-kicker">
                    <span class="qs-detail-kicker-line" aria-hidden="true"></span>
                    <span class="qs-detail-eyebrow">{{ $typeLabel }}</span>
                </div>
                <h1 class="display-5 mb-0">{{ $item->name }}</h1>
            </div>

            <p class="qs-detail-hero-meta mb-0">
                {{ $item->category->cat_name ?? 'Koleksi Quin Salon' }}
                @if($item->adat_category) &middot; {{ $item->adat_category }} @endif
            </p>
        </div>
    </div>
</section>

<section class="container-fluid qs-detail-section section-cream">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-5">
                <div class="qs-detail-media-wrap qs-reveal is-visible">
                    <div class="qs-detail-media">
                        <img
                            src="{{ $item->image_url }}"
                            @if($item->image_srcset) srcset="{{ $item->image_srcset }}" sizes="(max-width: 991.98px) 92vw, 42vw" @endif
                            width="{{ $item->image_dimensions['width'] }}"
                            height="{{ $item->image_dimensions['height'] }}"
                            alt="{{ $item->name }}"
                            decoding="async"
                            onerror="this.onerror=null;this.removeAttribute('srcset');this.removeAttribute('sizes');this.src='{{ asset('img_item_upload/default.jpg') }}';"
                        >
                        <span class="qs-detail-media-tag">
                            <i class="fa {{ $typeIcon }}" aria-hidden="true"></i>
                            {{ $typeLabel }}
                        </span>
                        <span class="qs-detail-plate-index" aria-hidden="true">N° 01</span>
                    </div>
                    <span class="qs-detail-media-caption">
                        <span>Quin Salon — Koleksi {{ $item->category->cat_name ?? 'Pilihan' }}</span>
                        <span>{{ $item->adat_category ?: 'Lookbook' }}</span>
                    </span>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="qs-detail-panel qs-reveal">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="catalog-chip">{{ $item->category->cat_name ?? 'Item' }}</span>
                        @if($item->gender)
                            <span class="catalog-chip catalog-chip-primary"><i class="fa fa-user-group me-1" aria-hidden="true"></i>{{ $item->gender }}</span>
                        @endif
                        @if($isService)
                            <span class="catalog-chip catalog-chip-success"><i class="fa fa-wand-magic-sparkles me-1" aria-hidden="true"></i>Layanan</span>
                        @else
                            <span class="catalog-chip catalog-chip-warning"><i class="fa fa-clock-rotate-left me-1" aria-hidden="true"></i>Konfirmasi stok</span>
                        @endif
                    </div>

                    <h2 class="qs-panel-title">{{ $isService ? 'Informasi layanan' : 'Informasi penyewaan' }}</h2>

                    <p class="text-soft lh-comfy mb-4">
                        {{ $item->description ?: 'Belum ada deskripsi untuk item ini. Silakan hubungi admin untuk informasi lebih lanjut.' }}
                    </p>

                    <div class="qs-price-panel">
                        <small>Harga {{ $isService ? 'layanan' : 'sewa' }}</small>
                        <h2>{{ $formatPrice($item->price, $item->price_unit) }}</h2>
                        <span class="qs-price-unit">Konfirmasi ketersediaan melalui WhatsApp admin.</span>
                    </div>

                    <dl class="qs-meta-list">
                        <div class="qs-meta-row">
                            <dt>Kategori</dt>
                            <dd>{{ $item->category->cat_name ?? '-' }}</dd>
                        </div>
                        <div class="qs-meta-row">
                            <dt>Tema / Adat</dt>
                            <dd>{{ $item->adat_category ?: '-' }}</dd>
                        </div>
                        <div class="qs-meta-row">
                            <dt>Untuk</dt>
                            <dd>{{ $item->gender ?: 'Umum' }}</dd>
                        </div>
                        <div class="qs-meta-row">
                            <dt>Satuan harga</dt>
                            <dd>{{ $item->price_unit ?: 'Sesuai admin' }}</dd>
                        </div>
                    </dl>

                    @if($waUrl)
                        <a
                            href="{{ $waUrl }}"
                            class="btn btn-wa btn-lg w-100 qs-cta-wa mt-4"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <i class="fab fa-whatsapp" aria-hidden="true"></i>
                            Sewa / Tanya Ketersediaan
                        </a>
                        <p class="text-soft small text-center mt-3 mb-0">
                            Pesan WhatsApp otomatis berisi nama item, harga, kategori, link, dan foto item ini.
                        </p>

                        <ul class="qs-assurance">
                            <li><i class="fa fa-circle-check" aria-hidden="true"></i>Tanpa daftar akun</li>
                            <li><i class="fa fa-circle-check" aria-hidden="true"></i>Balasan langsung dari admin</li>
                            <li><i class="fa fa-circle-check" aria-hidden="true"></i>Bisa tanya ukuran &amp; stok</li>
                        </ul>
                    @else
                        <div class="alert alert-warning mb-0 mt-4">
                            Nomor WhatsApp admin belum diatur. Silakan hubungi admin melalui kontak pada bagian bawah halaman.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- @if(isset($relatedItems) && $relatedItems->isNotEmpty())
            <div class="qs-related-wrap">
                <div class="qs-subhead qs-reveal">
                    <div>
                        <span class="section-eyebrow mb-2">Item lainnya</span>
                        <h2 class="section-title mb-0">Dari kategori yang sama</h2>
                    </div>
                </div>

                <div class="row g-4 g-lg-5 qs-stagger">
                    @foreach($relatedItems as $related)
                        @php $relatedWaUrl = $waService->itemInquiry($related); @endphp
                        <div class="col-6 col-lg-4">
                            <article class="qs-item-card qs-item-card-compact">
                                <a href="{{ route('catalog.item', $related) }}" class="qs-item-card-link">
                                    <div class="qs-item-media">
                                        <img
                                            src="{{ $related->image_url }}"
                                            width="{{ $related->image_dimensions['width'] }}"
                                            height="{{ $related->image_dimensions['height'] }}"
                                            alt="{{ $related->name }}"
                                            loading="lazy"
                                            decoding="async"
                                            onerror="this.onerror=null;this.src='{{ asset('img_item_upload/default.jpg') }}';"
                                        >
                                        <span class="qs-item-plate">N° {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                    <div class="qs-item-body">
                                        <h3 class="qs-item-title">{{ $related->name }}</h3>
                                        <div class="qs-item-foot">
                                            <span class="qs-item-price">{{ $formatPrice($related->price, $related->price_unit) }}</span>
                                            <span class="qs-item-arrow" aria-hidden="true"><i class="fa fa-arrow-right"></i></span>
                                        </div>
                                    </div>
                                </a>

                                @if($relatedWaUrl)
                                    <a
                                        href="{{ $relatedWaUrl }}"
                                        class="qs-item-wa"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Tanya ketersediaan {{ $related->name }} via WhatsApp"
                                    >
                                        <i class="fab fa-whatsapp" aria-hidden="true"></i>
                                        <span class="qs-item-wa-label">Tanya</span>
                                    </a>
                                @endif
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif --}}
    </div>
</section>

@if($waUrl)
    <div class="qs-sticky-cta" role="region" aria-label="Aksi cepat sewa">
        <div class="qs-sticky-price">
            <small>Harga {{ $isService ? 'layanan' : 'sewa' }}</small>
            <strong>{{ $formatPrice($item->price, $item->price_unit) }}</strong>
        </div>
        <a href="{{ $waUrl }}" class="btn btn-wa" target="_blank" rel="noopener noreferrer">
            <i class="fab fa-whatsapp" aria-hidden="true"></i>
            Sewa via WhatsApp
        </a>
    </div>
@endif
@endsection
