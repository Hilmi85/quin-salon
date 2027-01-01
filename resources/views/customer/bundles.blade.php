@extends('customer.layouts.master')

@php
    $siteName = $site['site_name'] ?? 'Quin Salon';
    $allBundlesUrl = route('catalog.bundles');
    $waGeneralUrl = $waService->generalInquiry();
    $formatPrice = fn ($value) => 'Rp' . number_format((float) ($value ?? 0), 0, ',', '.');

    $sortOptions = [
        'price_low' => 'Harga terendah',
        'price_high' => 'Harga tertinggi',
        'name_asc' => 'Nama A-Z',
    ];
    $hasActiveFilter = $keyword !== '' || $activePackageCategory !== '' || $sort !== '';
    $bundlesUrlFor = fn (?string $category = null) => route('catalog.bundles', array_filter([
        'kategori' => $category,
        'q' => $keyword !== '' ? $keyword : null,
        'sort' => $sort !== '' ? $sort : null,
    ]));
@endphp

@section('title', 'Paket Bundling - ' . $siteName)
@section('description', 'Pilih paket bundling Quin Salon berisi beberapa item sekaligus untuk kebutuhan acara Anda. Tanyakan ketersediaan langsung melalui WhatsApp admin.')

@section('content')
<section class="container-fluid customer-hero qs-catalog-hero position-relative overflow-hidden">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="qs-catalog-crumbs">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Paket Bundling</li>
            </ol>
        </nav>

        <div class="qs-catalog-hero-grid">
            <div class="qs-catalog-hero-copy qs-reveal is-visible">
                {{-- <div class="qs-catalog-kicker">
                    <span class="qs-catalog-kicker-line" aria-hidden="true"></span>
                    <span class="qs-catalog-eyebrow">Koleksi {{ $siteName }}</span>
                </div> --}}

                <h1 class="qs-catalog-title">Paket Bundling untuk Acara Anda</h1>

                <div class="qs-catalog-hero-foot">
                    <p class="qs-catalog-desc">
                        Beberapa item dirangkai dalam satu paket agar kebutuhan acara lebih praktis. Pilih paket, lihat komponennya, lalu tanyakan ketersediaan melalui WhatsApp admin.
                    </p>

                    {{-- <div class="qs-catalog-hero-actions">
                        <a href="#paket-bundling" class="btn btn-brand btn-lg">
                            <span>Lihat Paket</span>
                            <i class="fa fa-arrow-down" aria-hidden="true"></i>
                        </a>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
</section>

<section id="paket-bundling" class="container-fluid qs-catalog-section">
    <div class="container">
        <div class="">
            {{-- <div class="qs-filter-head">
                <span class="section-eyebrow mb-1">Cari paket</span>
                <p class="qs-filter-note mb-0">Saring paket berdasarkan kategori acara, kata kunci, atau urutan harga.</p>
            </div> --}}

            @if($packageCategories->isNotEmpty())
                <div class="qs-cat-chips" role="navigation" aria-label="Kategori paket">
                    <a
                        href="{{ $bundlesUrlFor(null) }}"
                        class="qs-cat-chip {{ $activePackageCategory === '' ? 'is-active' : '' }}"
                        @if($activePackageCategory === '') aria-current="page" @endif
                    >
                        Semua paket
                    </a>

                    @foreach($packageCategories as $packageCategory)
                        <a
                            href="{{ $bundlesUrlFor($packageCategory) }}"
                            class="qs-cat-chip {{ $activePackageCategory === $packageCategory ? 'is-active' : '' }}"
                            @if($activePackageCategory === $packageCategory) aria-current="page" @endif
                        >
                            {{ $packageCategory }}
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- <form action="{{ $allBundlesUrl }}" method="GET" class="qs-filter-form" role="search">
                @if($activePackageCategory !== '')
                    <input type="hidden" name="kategori" value="{{ $activePackageCategory }}">
                @endif

                <div class="qs-filter-grid qs-filter-grid-bundles">
                    <div class="qs-filter-field qs-filter-field-search">
                        <label for="bundle-search" class="form-label">Kata kunci</label>
                        <input
                            type="search"
                            class="form-control"
                            id="bundle-search"
                            name="q"
                            value="{{ $keyword }}"
                            placeholder="Cari nama paket, kategori, atau isi paket"
                            maxlength="100"
                        >
                    </div>

                    <div class="qs-filter-field">
                        <label for="bundle-sort" class="form-label">Urutkan</label>
                        <select class="form-select" id="bundle-sort" name="sort">
                            <option value="">Paling baru</option>
                            @foreach($sortOptions as $sortValue => $sortLabel)
                                <option value="{{ $sortValue }}" @selected($sort === $sortValue)>{{ $sortLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="qs-filter-field qs-filter-submit">
                        <button type="submit" class="btn btn-brand">
                            <i class="fa fa-magnifying-glass me-2" aria-hidden="true"></i>
                            Cari
                        </button>
                    </div>
                </div>

                @if($hasActiveFilter)
                    <div class="qs-filter-active">
                        <div class="qs-filter-active-list">
                            <span class="qs-filter-active-label">Filter aktif</span>
                            @if($activePackageCategory !== '')
                                <span class="qs-filter-pill"><i class="fa fa-gift" aria-hidden="true"></i>{{ $activePackageCategory }}</span>
                            @endif
                            @if($keyword !== '')
                                <span class="qs-filter-pill"><i class="fa fa-magnifying-glass" aria-hidden="true"></i>{{ $keyword }}</span>
                            @endif
                            @if($sort !== '')
                                <span class="qs-filter-pill"><i class="fa fa-arrow-down-wide-short" aria-hidden="true"></i>{{ $sortOptions[$sort] ?? 'Urutan' }}</span>
                            @endif
                        </div>
                        <a href="{{ $allBundlesUrl }}" class="btn btn-sm btn-brand-outline qs-filter-reset">Reset</a>
                    </div>
                @endif
            </form> --}}
        </div>

        <div class="qs-result-head">
            <div>
                <h2 class="visually-hidden">Daftar paket bundling</h2>
                <p class="qs-result-count mb-0">
                    <strong>{{ number_format($totalBundles, 0, ',', '.') }}</strong> paket ditemukan
                    @if($bundles->hasPages())
                        <span class="qs-result-range">· Menampilkan {{ number_format($bundles->firstItem(), 0, ',', '.') }}–{{ number_format($bundles->lastItem(), 0, ',', '.') }}</span>
                    @endif
                </p>
            </div>
        </div>

        @if($bundles->isEmpty())
            <div class="qs-empty qs-reveal">
                <div class="empty-icon"><i class="fa fa-gift" aria-hidden="true"></i></div>
                <span class="section-eyebrow qs-empty-eyebrow">Paket Bundling</span>
                <h2 class="h4 fw-bold mb-2">{{ $hasActiveFilter ? 'Paket tidak ditemukan' : 'Belum ada paket' }}</h2>
                <p class="text-soft mb-4">
                    {{ $hasActiveFilter
                        ? 'Coba kata kunci lain atau tampilkan semua paket yang tersedia.'
                        : 'Admin belum menambahkan paket bundling. Silakan lihat katalog item atau hubungi admin.' }}
                </p>
                <div class="qs-empty-actions">
                    @if($hasActiveFilter)
                        <a href="{{ $allBundlesUrl }}" class="btn btn-brand">Lihat semua paket</a>
                    @else
                        <a href="{{ route('catalog') }}" class="btn btn-brand">Lihat katalog item</a>
                    @endif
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
                @foreach($bundles as $bundle)
                    @php $bundleWaUrl = $waService->bundleInquiry($bundle); @endphp
                    <div class="col-sm-6 col-lg-4">
                        <article class="qs-item-card">
                            <a href="{{ route('catalog.bundle', $bundle) }}" class="qs-item-card-link">
                                <div class="qs-item-media">
                                    <img
                                        src="{{ $bundle->image_url }}"
                                        @if($bundle->image_srcset) srcset="{{ $bundle->image_srcset }}" sizes="(max-width: 575.98px) 46vw, (max-width: 767.98px) 31vw, (max-width: 991.98px) 29vw, 23vw" @endif
                                        width="{{ $bundle->image_dimensions['width'] }}"
                                        height="{{ $bundle->image_dimensions['height'] }}"
                                        alt="{{ $bundle->bundle_name }}"
                                        loading="{{ $loop->index < 3 ? 'eager' : 'lazy' }}"
                                        @if($loop->first) fetchpriority="high" @endif
                                        decoding="async"
                                        data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
                                    >
                                    <span class="qs-item-plate">Paket {{ str_pad(($bundles->firstItem() ?? 1) + $loop->index, 2, '0', STR_PAD_LEFT) }}</span>
                                    <x-customer.inquiry-count :count="$bundle->inquiry_clicks" />
                                </div>

                                <div class="qs-item-body">
                                    <div class="qs-item-chips">
                                        <span class="catalog-chip"><i class="fa fa-gift me-1" aria-hidden="true"></i>{{ $bundle->package_category ?: 'Paket' }}</span>
                                        @if($bundle->rental_duration_days)
                                            <span class="catalog-chip catalog-chip-primary">{{ $bundle->rental_duration_days }} hari</span>
                                        @endif
                                    </div>

                                    <h3 class="qs-item-title">{{ $bundle->bundle_name }}</h3>
                                    <p class="qs-item-desc">{{ \Illuminate\Support\Str::limit($bundle->description ?: 'Paket persewaan Quin Salon.', 100) }}</p>

                                    <div class="qs-item-foot">
                                        <span class="qs-item-price">
                                            <small>{{ $bundle->bundle_items_count }} komponen</small>
                                            <span class="qs-item-price-amount">{{ $formatPrice($bundle->price) }}</span>
                                        </span>
                                        <span class="qs-item-arrow" aria-hidden="true">
                                            <span class="qs-item-arrow-label">Detail</span>
                                            <i class="fa fa-arrow-right"></i>
                                        </span>
                                    </div>
                                </div>
                            </a>

                            @if($bundleWaUrl)
                                <a
                                    href="{{ $bundleWaUrl }}"
                                    class="qs-item-wa"
                                    data-bundle-inquiry="{{ $bundle->id }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="Tanya ketersediaan paket {{ $bundle->bundle_name }} via WhatsApp"
                                >
                                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                                    <span class="qs-item-wa-label">Tanya</span>
                                </a>
                            @endif

                            <x-customer.pick-button
                                :pick-id="'bundle-' . $bundle->id"
                                pick-type="bundle"
                                :name="$bundle->bundle_name"
                                :price="$bundle->price"
                                :unit="$bundle->rental_duration_days ? 'per ' . $bundle->rental_duration_days . ' hari' : null"
                                :url="route('catalog.bundle', $bundle)"
                                :image="$bundle->image_url"
                                :meta="$bundle->package_category ?: 'Paket'"
                            />
                        </article>
                    </div>
                @endforeach
            </div>

            @if($bundles->hasPages())
                <div class="d-flex justify-content-center qs-reveal qs-pagination-wrap">
                    {{ $bundles->links() }}
                </div>
            @endif
        @endif
    </div>
</section>
@endsection
