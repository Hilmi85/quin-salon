@extends('customer.layouts.master')

@section('title', $bundle->bundle_name . ' - Paket ' . ($bundle->package_category ?: 'Persewaan') . ' | ' . ($site['site_name'] ?? 'Quin Salon'))
@section('description', \Illuminate\Support\Str::limit(strip_tags($bundle->description ?: 'Detail paket ' . $bundle->bundle_name . ' di Quin Salon.'), 155))
@section('og_image', $bundle->image_url)

@section('content')
@php
    $bundleItems = collect($bundle->bundleItems ?? []);
    $waUrl = $waService->bundleInquiry($bundle);
    $formatPrice = fn ($value, $unit = null) => 'Rp' . number_format((float) ($value ?? 0), 0, ',', '.') . ($unit ? ' ' . $unit : '');
    $referrer = request()->headers->get('referer');
    $sameOriginReferrer = $referrer && parse_url($referrer, PHP_URL_HOST) === request()->getHost();
    $backUrl = $sameOriginReferrer && $referrer !== url()->current() ? $referrer : route('catalog.bundles');
@endphp

<section class="container-fluid customer-hero qs-detail-hero position-relative overflow-hidden">
    <div class="container position-relative">
        <div class="qs-detail-topbar">
            <a
                href="{{ $backUrl }}"
                class="qs-detail-back"
                data-history-back
            >
                <i class="fa fa-arrow-left" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>

            <nav aria-label="breadcrumb" class="qs-detail-breadcrumb">
                <ol class="breadcrumb mb-0">
                    {{-- <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li> --}}
                    <li class="breadcrumb-item"><a href="{{ route('catalog.bundles') }}">Paket Bundling</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $bundle->bundle_name }}</li>
                </ol>
            </nav>
        </div>

        <div class="qs-detail-hero-grid">
            <div class="qs-detail-hero-copy qs-reveal is-visible">
                <span class="badge badge-glass">
                    {{-- <i class="fa fa-gift me-2" aria-hidden="true"></i>{{ $bundle->package_category ?: 'Paket Persewaan' }} --}}
                </span>
                <h1 class="display-5 mb-0">{{ $bundle->bundle_name }}</h1>
            </div>

            {{-- <p class="qs-detail-hero-meta mb-0">Kode paket: {{ $bundle->bundle_code }}</p> --}}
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
                                src="{{ $bundle->image_url }}"
                                @if($bundle->image_srcset) srcset="{{ $bundle->image_srcset }}" sizes="(max-width: 991.98px) 92vw, 42vw" @endif
                                width="{{ $bundle->image_dimensions['width'] }}"
                                height="{{ $bundle->image_dimensions['height'] }}"
                                alt="{{ $bundle->bundle_name }}"
                                decoding="async"
                                data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
                        >
                        <span class="qs-detail-media-tag">
                            <i class="fa fa-gift" aria-hidden="true"></i>
                            Paket persewaan
                        </span>
                        <span class="qs-detail-plate-index" aria-hidden="true">N° {{ str_pad($bundleItems->count(), 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <span class="qs-detail-media-caption">
                        <span>Quin Salon — Paket {{ $bundle->package_category ?: 'Persewaan' }}</span>
                        <span>{{ $bundleItems->count() }} komponen</span>
                    </span>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="qs-detail-panel qs-reveal is-visible">
                    <span class="catalog-chip mb-3">{{ $bundle->package_category ?: 'Paket' }}</span>
                    <h2 class="qs-panel-title">Informasi paket</h2>

                    <p class="text-soft lh-comfy mb-4 qs-desc-multiline">
                        {{ $bundle->description ?: 'Paket persewaan Quin Salon. Hubungi admin untuk detail komponen dan ketersediaan.' }}
                    </p>

                    <div class="qs-price-panel">
                        <small>Harga paket</small>
                        <h2>{{ $formatPrice($bundle->price) }}</h2>
                        @if($bundle->rental_duration_days)
                            <span class="qs-price-unit">Durasi {{ $bundle->rental_duration_days }} hari</span>
                        @endif
                    </div>

                    <dl class="qs-meta-list">
                        <div class="qs-meta-row">
                            <dt>Jumlah komponen</dt>
                            <dd>{{ $bundleItems->count() }} item</dd>
                        </div>
                        <div class="qs-meta-row">
                            <dt>Kategori paket</dt>
                            <dd>{{ $bundle->package_category ?: '-' }}</dd>
                        </div>
                        @if($bundle->rental_duration_days)
                            <div class="qs-meta-row">
                                <dt>Durasi sewa</dt>
                                <dd>{{ $bundle->rental_duration_days }} hari</dd>
                            </div>
                        @endif
                    </dl>

                    <x-customer.pick-button
                        variant="detail"
                        class="mt-4"
                        :pick-id="'bundle-' . $bundle->id"
                        pick-type="bundle"
                        :name="$bundle->bundle_name"
                        :price="$bundle->price"
                        :unit="$bundle->rental_duration_days ? 'per ' . $bundle->rental_duration_days . ' hari' : null"
                        :url="route('catalog.bundle', $bundle)"
                        :image="$bundle->image_url"
                        :meta="$bundle->package_category ?: 'Paket'"
                        label="Tambah ke daftar pilihan"
                    />

                    @if($waUrl)
                        <a
                            href="{{ $waUrl }}"
                            class="btn btn-wa btn-lg w-100 qs-cta-wa mt-4"
                            data-bundle-inquiry="{{ $bundle->id }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <i class="fab fa-whatsapp" aria-hidden="true"></i>
                            Sewa / Tanya Ketersediaan Paket
                        </a>
                        {{-- <p class="text-soft small text-center mt-3 mb-0">
                            Pesan WhatsApp otomatis berisi nama paket, harga, kategori, link, foto, dan daftar komponen.
                        </p> --}}

                        <ul class="qs-assurance">
                            <li><i class="fa fa-circle-check" aria-hidden="true"></i>Tanpa daftar akun</li>
                            <li><i class="fa fa-circle-check" aria-hidden="true"></i>Balasan langsung dari admin</li>
                            <li><i class="fa fa-circle-check" aria-hidden="true"></i>Detail komponen lengkap</li>
                        </ul>
                    @else
                        <div class="alert alert-warning mb-0 mt-4">
                            Nomor WhatsApp admin belum diatur. Silakan hubungi admin melalui kontak pada bagian bawah halaman.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if($bundleItems->isNotEmpty())
            <div class="qs-bundle-wrap">
                <div class="qs-subhead qs-reveal">
                    <div>
                        {{-- <span class="section-eyebrow mb-2">Isi paket</span> --}}
                        <h2 class="section-title mb-0">Komponen dalam paket ini</h2>
                    </div>
                    <p class="text-soft small mb-0">{{ $bundleItems->count() }} komponen siap dipakai dalam satu paket.</p>
                </div>

                <div class="qs-bundle-list qs-stagger">
                    @foreach($bundleItems as $bundleItem)
                        @php $item = $bundleItem->item; @endphp
                        @if($item)
                            <a href="{{ $item->publicUrl() }}" class="qs-bundle-row">
                                <span class="qs-bundle-index" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="qs-bundle-thumb">
                                    <img
                                        src="{{ $item->image_url }}"
                                        width="{{ $item->image_dimensions['width'] }}"
                                        height="{{ $item->image_dimensions['height'] }}"
                                        alt="{{ $item->name }}"
                                        loading="lazy"
                                        decoding="async"
                                        data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
                                    >
                                </span>
                                <span class="qs-bundle-info">
                                    <small>{{ $item->category->cat_name ?? 'Item' }}</small>
                                    <strong>{{ $item->name }}</strong>
                                    <span class="qs-bundle-qty"><i class="fa fa-box" aria-hidden="true"></i>Jumlah {{ $bundleItem->quantity }}x</span>
                                </span>
                                <span class="qs-variant-price">{{ $formatPrice($item->price, $item->price_unit) }}</span>
                                <span class="qs-bundle-arrow" aria-hidden="true"><i class="fa fa-arrow-right"></i></span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

@if($waUrl)
    <div class="qs-sticky-cta" role="region" aria-label="Aksi cepat sewa paket">
        <div class="qs-sticky-price">
            <small>Harga paket</small>
            <strong>{{ $formatPrice($bundle->price) }}</strong>
        </div>
        <a href="{{ $waUrl }}" class="btn btn-wa" target="_blank" rel="noopener noreferrer">
            <i class="fab fa-whatsapp" aria-hidden="true"></i>
            Sewa Paket
        </a>
    </div>
@endif
@endsection
