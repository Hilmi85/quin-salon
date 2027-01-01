@extends('customer.layouts.master')

@section('title', $item->name . ' - L2 Skincare | ' . ($site['site_name'] ?? 'Quin Salon'))
@section('description', \Illuminate\Support\Str::limit(strip_tags($item->description ?: 'Detail produk ' . $item->name . ' L2 Skincare di Quin Salon.'), 155))
@section('og_type', 'product')
@section('og_image', $item->image_url)

@section('content')
@php
    $referrer = request()->headers->get('referer');
    $sameOriginReferrer = $referrer && parse_url($referrer, PHP_URL_HOST) === request()->getHost();
    $backUrl = $sameOriginReferrer && $referrer !== url()->current() ? $referrer : route('catalog.skincare');
    $typeLabel = $item->itemType->name ?? \App\Support\ItemOptions::label($item->item_type);
    $typeIcon = 'fa-spa';
    $waUrl = $waService->skincareInquiry($item);
    $formatPrice = fn ($value, $unit = null) => 'Rp' . number_format((float) ($value ?? 0), 0, ',', '.') . ($unit ? ' ' . $unit : '');
@endphp

<section class="container-fluid customer-hero qs-detail-hero qs-page-catalog-item position-relative overflow-hidden">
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
                    <li class="breadcrumb-item"><a href="{{ route('catalog.skincare') }}">L2 Skincare</a></li>
                    @if($typeLabel)
                        <li class="breadcrumb-item"><a href="{{ route('catalog.skincare', ['jenis' => $item->item_type]) }}">{{ $typeLabel }}</a></li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $item->name }}</li>
                </ol>
            </nav>
        </div>

        <div class="qs-detail-hero-grid">
            <div class="qs-detail-hero-copy qs-reveal is-visible">
                <h1 class="display-5 mb-0">{{ $item->name }}</h1>
            </div>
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
                            data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
                        >
                        <span class="qs-detail-media-tag">
                            <i class="fa {{ $typeIcon }}" aria-hidden="true"></i>
                            {{ $typeLabel }}
                        </span>
                        <span class="qs-detail-plate-index" aria-hidden="true">01</span>
                    </div>
                    <span class="qs-detail-media-caption">
                        <span>Quin Salon — L2 Skincare</span>
                        <span>{{ $item->adat_category ?: 'Daily care' }}</span>
                    </span>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="qs-detail-panel qs-reveal">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="catalog-chip">{{ $item->category->cat_name ?? 'L2 Skincare' }}</span>
                        @if($item->gender)
                            <span class="catalog-chip catalog-chip-primary"><i class="fa fa-user-group me-1" aria-hidden="true"></i>{{ $item->gender }}</span>
                        @endif
                        <span class="catalog-chip catalog-chip-warning"><i class="fa fa-spa me-1" aria-hidden="true"></i>Perawatan kulit</span>
                    </div>

                    <h2 class="qs-panel-title">Informasi produk</h2>

                    <p class="text-soft lh-comfy mb-4 qs-desc-multiline">
                        {{ $item->description ?: 'Belum ada deskripsi untuk produk ini. Silakan hubungi admin untuk informasi lebih lanjut.' }}
                    </p>

                    <div class="qs-price-panel">
                        <small>Harga produk</small>
                        <h2>{{ $formatPrice($item->price, $item->price_unit) }}</h2>
                        <span class="qs-price-unit">Konfirmasi ketersediaan produk melalui WhatsApp admin.</span>
                    </div>

                    <dl class="qs-meta-list">
                        <div class="qs-meta-row">
                            <dt>Kategori</dt>
                            <dd>{{ $item->category->cat_name ?? 'L2 Skincare' }}</dd>
                        </div>
                        <div class="qs-meta-row">
                            <dt>Jenis</dt>
                            <dd>{{ $typeLabel ?: '-' }}</dd>
                        </div>
                        <div class="qs-meta-row">
                            <dt>Fokus</dt>
                            <dd>{{ $item->adat_category ?: '-' }}</dd>
                        </div>
                        <div class="qs-meta-row">
                            <dt>Untuk</dt>
                            <dd>{{ $item->gender ?: 'Semua jenis kulit' }}</dd>
                        </div>
                        <div class="qs-meta-row">
                            <dt>Satuan harga</dt>
                            <dd>{{ $item->price_unit ?: 'Sesuai admin' }}</dd>
                        </div>
                    </dl>

                    <x-customer.pick-button
                        variant="detail"
                        class="mt-4"
                        :pick-id="'item-' . $item->id"
                        pick-type="item"
                        :name="$item->name"
                        :price="$item->price"
                        :unit="$item->price_unit"
                        :url="route('catalog.skincare.detail', $item)"
                        :image="$item->image_url"
                        :meta="$item->category->cat_name ?? 'L2 Skincare'"
                        label="Tambah ke daftar pilihan"
                    />

                    @if($waUrl)
                        <a
                            href="{{ $waUrl }}"
                            class="btn btn-wa btn-lg w-100 qs-cta-wa mt-4"
                            data-item-inquiry="{{ $item->id }}"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <i class="fab fa-whatsapp" aria-hidden="true"></i>
                            Tanya Produk via WhatsApp
                        </a>
                        <p class="text-soft small text-center mt-3 mb-0">
                            Pesan WhatsApp otomatis berisi nama produk, harga, kategori, link, dan foto produk ini.
                        </p>

                        <ul class="qs-assurance">
                            <li><i class="fa fa-circle-check" aria-hidden="true"></i>Tanpa daftar akun</li>
                            <li><i class="fa fa-circle-check" aria-hidden="true"></i>Balasan langsung dari admin</li>
                            <li><i class="fa fa-circle-check" aria-hidden="true"></i>Bisa tanya stok &amp; pemakaian</li>
                        </ul>
                    @else
                        <div class="alert alert-warning mb-0 mt-4">
                            Nomor WhatsApp admin belum diatur. Silakan hubungi admin melalui kontak pada bagian bawah halaman.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@if($waUrl)
    <div class="qs-sticky-cta" role="region" aria-label="Aksi cepat produk">
        <div class="qs-sticky-price">
            <small>Harga produk</small>
            <strong>{{ $formatPrice($item->price, $item->price_unit) }}</strong>
        </div>
        <a href="{{ $waUrl }}" class="btn btn-wa" data-item-inquiry="{{ $item->id }}" target="_blank" rel="noopener noreferrer">
            <i class="fab fa-whatsapp" aria-hidden="true"></i>
            Tanya via WhatsApp
        </a>
    </div>
@endif
@endsection
