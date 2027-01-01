@extends('customer.layouts.master')

@php
    $groupList = collect($catalogGroups ?? []);
    $groupMeta = $catalogGroup ? $groupList->firstWhere('key', $catalogGroup) : null;

    $groupKeyBySlug = [
        'baju-adat' => 'pakaian',
        'baju-karnaval' => 'pakaian',
        'baju-pernikahan' => 'pernikahan',
        'aksesoris' => 'aksesoris',
        'jasa-rias' => 'rias',
    ];
    $activeGroupKey = $catalogGroup ?? ($activeCategory ? ($groupKeyBySlug[$activeCategory->slug] ?? null) : null);

    $pageTitle = $groupMeta['label'] ?? $activeCategory?->cat_name ?? 'Katalog';
    $pageDescription = $groupMeta['description']
        ?? $activeCategory?->description
        ?? 'Pilih kategori pakaian adat, karnaval, pernikahan, aksesoris, atau rias untuk melihat koleksinya. Tombol Tanya terhubung langsung ke WhatsApp admin.';

    $siteName = $site['site_name'] ?? 'Quin Salon';
    $allCatalogUrl = route('catalog');
    $waGeneralUrl = $waService->generalInquiry();
    $formatPrice = fn ($value, $unit = null) => 'Rp' . number_format((float) ($value ?? 0), 0, ',', '.') . ($unit ? ' ' . $unit : '');
@endphp

@section('title', $pageTitle . ' - ' . $siteName)
@section('description', $pageDescription)

@section('content')
<section class="container-fluid customer-hero qs-catalog-hero position-relative overflow-hidden">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="qs-catalog-crumbs">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                @if($catalogGroup || $activeCategory)
                    <li class="breadcrumb-item"><a href="{{ $allCatalogUrl }}">Katalog</a></li>
                    {{-- <li class="breadcrumb-item active" aria-current="page">{{ $pageTitle }}</li> --}}
                @else
                    <li class="breadcrumb-item active" aria-current="page">Katalog</li>
                @endif
            </ol>
        </nav>

        <div class="qs-catalog-hero-grid">
            <div class="qs-catalog-hero-copy qs-reveal is-visible">
                {{-- <div class="qs-catalog-kicker">
                    <span class="qs-catalog-kicker-line" aria-hidden="true"></span>
                    <span class="qs-catalog-eyebrow">Koleksi {{ $siteName }}</span>
                </div> --}}

                <h1 class="qs-catalog-title">
                    {{ $catalogGroup || $activeCategory ? $pageTitle : 'Temukan Item untuk Acara Anda' }}
                </h1>

                <div class="qs-catalog-hero-foot">
                    <p class="qs-catalog-desc">{{ $pageDescription }}</p>

                    {{-- <div class="qs-catalog-hero-actions">
                        <a href="#katalog-item" class="btn btn-brand btn-lg">
                            <span>Lihat Koleksi</span>
                            <i class="fa fa-arrow-down" aria-hidden="true"></i>
                        </a>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid qs-catalog-section section-cream">
    <div class="container">
        <div class="qs-cat-chips qs-reveal" role="navigation" aria-label="Kategori katalog">
            <a
                href="{{ $allCatalogUrl }}"
                class="qs-cat-chip {{ ! $catalogGroup && ! $activeCategory ? 'is-active' : '' }}"
                @if(! $catalogGroup && ! $activeCategory) aria-current="page" @endif
            >
                Semua item
            </a>

            @foreach($groupList as $group)
                <a
                    href="{{ route($group['route']) }}"
                    class="qs-cat-chip {{ $activeGroupKey === $group['key'] ? 'is-active' : '' }}"
                    @if($activeGroupKey === $group['key']) aria-current="page" @endif
                >
                    {{ $group['label'] }}
                </a>
            @endforeach
        </div>

        <div id="katalog-item" class="qs-result-head">
            <div>
                <h2 class="visually-hidden">{{ $catalogGroup || $activeCategory ? $pageTitle : 'Semua item' }}</h2>
                {{-- <span class="section-eyebrow mb-2">{{ $catalogGroup || $activeCategory ? 'Kategori' : 'Katalog' }}</span>
                <h2 class="section-title mb-1">{{ $catalogGroup || $activeCategory ? $pageTitle : 'Semua item' }}</h2> --}}
                <p class="qs-result-count mb-0">
                    <strong>{{ number_format($totalItems, 0, ',', '.') }}</strong> item ditemukan
                    @if($items->hasPages())
                        <span class="qs-result-range">· Menampilkan {{ number_format($items->firstItem(), 0, ',', '.') }}–{{ number_format($items->lastItem(), 0, ',', '.') }}</span>
                    @endif
                </p>
            </div>

            {{-- @if($waGeneralUrl)
                <a href="{{ $waGeneralUrl }}" class="btn btn-brand-outline" target="_blank" rel="noopener noreferrer">
                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                    Tanya admin
                </a>
            @endif --}}
        </div>

        @if($items->isEmpty())
            <div class="qs-empty qs-reveal">
                <div class="empty-icon"><i class="fa fa-shirt" aria-hidden="true"></i></div>
                <span class="section-eyebrow qs-empty-eyebrow">Katalog</span>
                <h2 class="h4 fw-bold mb-2">Belum ada item</h2>
                <p class="text-soft mb-4">Admin belum menambahkan item pada kategori ini.</p>
                <div class="qs-empty-actions">
                    <a href="{{ $allCatalogUrl }}" class="btn btn-brand">Lihat semua item</a>
                    @if($waGeneralUrl)
                        <a href="{{ $waGeneralUrl }}" class="btn btn-wa" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-whatsapp" aria-hidden="true"></i>
                            Tanya admin
                        </a>
                    @endif
                </div>
            </div>
        @else
            <div class="row g-4 g-lg-5 qs-stagger">
                @foreach($items as $item)
                    @php $itemWaUrl = $waService->itemInquiry($item); @endphp
                    <div class="col-sm-6 col-lg-4">
                        <article class="qs-item-card">
                            <a href="{{ route('catalog.item', $item) }}" class="qs-item-card-link">
                                <div class="qs-item-media">
                                    <img
                                        src="{{ $item->image_url }}"
                                        @if($item->image_srcset) srcset="{{ $item->image_srcset }}" sizes="(max-width: 575.98px) 46vw, (max-width: 767.98px) 31vw, (max-width: 991.98px) 29vw, 23vw" @endif
                                        width="{{ $item->image_dimensions['width'] }}"
                                        height="{{ $item->image_dimensions['height'] }}"
                                        alt="{{ $item->name }}"
                                        loading="{{ $loop->index < 3 ? 'eager' : 'lazy' }}"
                                        @if($loop->first) fetchpriority="high" @endif
                                        decoding="async"
                                        data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
                                    >
                                    <span class="qs-item-plate">{{ str_pad(($items->firstItem() ?? 1) + $loop->index, 2, '0', STR_PAD_LEFT) }}</span>
                                    <x-customer.inquiry-count :count="$item->inquiry_clicks" />
                                </div>

                                <div class="qs-item-body">
                                    <div class="qs-item-chips">
                                        <span class="catalog-chip">{{ $item->category->cat_name ?? 'Item' }}</span>
                                        @if($item->adat_category)
                                            <span class="catalog-chip catalog-chip-primary">{{ $item->adat_category }}</span>
                                        @endif
                                    </div>

                                    <h3 class="qs-item-title">{{ $item->name }}</h3>

                                    <div class="qs-item-foot">
                                        <span class="qs-item-price">
                                            <span class="qs-item-price-line">
                                                <span class="qs-item-price-amount">{{ $formatPrice($item->price) }}</span>
                                                @if($item->price_unit)
                                                    <span class="qs-item-price-unit">{{ $item->price_unit }}</span>
                                                @endif
                                            </span>
                                        </span>
                                        <span class="qs-item-arrow" aria-hidden="true">
                                            <span class="qs-item-arrow-label">Detail</span>
                                            <i class="fa fa-arrow-right"></i>
                                        </span>
                                    </div>
                                </div>
                            </a>

                            @if($itemWaUrl)
                                <a
                                    href="{{ $itemWaUrl }}"
                                    class="qs-item-wa"
                                    data-item-inquiry="{{ $item->id }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="Tanya ketersediaan {{ $item->name }} via WhatsApp"
                                >
                                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                                    <span class="qs-item-wa-label">Tanya</span>
                                </a>
                            @endif

                            <x-customer.pick-button
                                :pick-id="'item-' . $item->id"
                                pick-type="item"
                                :name="$item->name"
                                :price="$item->price"
                                :unit="$item->price_unit"
                                :url="$item->publicUrl()"
                                :image="$item->image_url"
                                :meta="$item->category->cat_name ?? 'Item'"
                            />
                        </article>
                    </div>
                @endforeach
            </div>

            @if($items->hasPages())
                <div class="d-flex justify-content-center qs-reveal qs-pagination-wrap">
                    {{ $items->links() }}
                </div>
            @endif
        @endif
    </div>
</section>
@endsection
