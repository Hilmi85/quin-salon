@extends('customer.layouts.master')

@section('title', ($site['site_name'] ?? 'Quin Salon') . ' - Sewa Pakaian Adat, Karnaval, Pernikahan, dan Jasa Rias')

@section('content')
@php
    $popularItems = collect($popularItems ?? []);
    $featuredBundles = collect($featuredBundles ?? []);
    $categoryList = collect($categories ?? []);
    $heroItem = $popularItems->first();
    $heroImage = $heroItem ? $heroItem->image_url : \App\Support\ItemImage::url(null);
    $heroImageSrcset = $heroItem ? $heroItem->image_srcset : \App\Support\ItemImage::srcset(null);
    $heroImageDimensions = $heroItem ? $heroItem->image_dimensions : \App\Support\ItemImage::dimensions(null);
    $heroBannerItems = $popularItems->take(4)->values();
    if ($heroBannerItems->isEmpty()) {
        $heroBannerItems = collect([(object) [
            'image_url' => $heroImage,
            'image_srcset' => $heroImageSrcset,
        ]]);
    }
    $heroBannerSlides = collect(range(0, 3))
        ->map(fn ($index) => $heroBannerItems[$index % $heroBannerItems->count()]);
    $heroBannerSlides->push($heroBannerSlides->first());
    $heroShowcaseItems = $popularItems->take(4)->values();
    if ($heroShowcaseItems->isEmpty()) {
        $heroShowcaseItems = collect([(object) [
            'id' => null,
            'name' => 'Koleksi Quin Salon',
            'image_url' => $heroImage,
            'image_srcset' => $heroImageSrcset,
            'image_dimensions' => $heroImageDimensions,
            'price' => null,
            'price_unit' => null,
            'category' => null,
        ]]);
    }
    $heroShowcaseCount = $heroShowcaseItems->count();
    $waGeneralUrl = $waService->generalInquiry();
    $formatPrice = fn ($value, $unit = null) => 'Rp' . number_format((float) ($value ?? 0), 0, ',', '.') . ($unit ? ' ' . $unit : '');
    $openingHours = $site['opening_hours'] ?? 'Senin - Sabtu, 08.00 - 20.00 WIB';
    $siteName = $site['site_name'] ?? 'Quin Salon';

    $benefits = [
        [
            'icon' => 'fa-user-group',
            'title' => 'Tanpa daftar akun',
            'text' => 'Telusuri katalog, pilih item atau paket, lalu lanjutkan percakapan dengan admin melalui WhatsApp.',
        ],
        [
            'icon' => 'fa-sliders',
            'title' => 'Detail item jelas',
            'text' => 'Harga sewa dan satuan durasi ditampilkan langsung pada halaman item.',
        ],
        $featuredBundles->isNotEmpty()
            ? [
                'icon' => 'fa-bag-shopping',
                'title' => 'Paket praktis',
                'text' => 'Beberapa item dirangkai dalam satu paket untuk melengkapi kebutuhan acara Anda.',
            ]
            : [
                'icon' => 'fa-shirt',
                'title' => 'Koleksi terpadu',
                'text' => 'Pakaian adat, karnaval, pernikahan, aksesoris, dan jasa rias tersedia dalam satu katalog.',
            ],
        [
            'icon' => 'fa-clock-rotate-left',
            'title' => 'Konsultasi langsung',
            'text' => 'Tanyakan ketersediaan item dan jadwal sewa pada jam operasional yang tertera.',
        ],
    ];
@endphp

@push('preloads')
    <link rel="preload" as="image" href="{{ $heroImage }}" @if($heroImageSrcset) imagesrcset="{{ $heroImageSrcset }}" imagesizes="(max-width: 991px) 92vw, 42vw" @endif media="(min-width: 992px)" fetchpriority="high">
    @foreach($heroBannerSlides->unique('image_url') as $heroBannerSlide)
        <link rel="preload" as="image" href="{{ $heroBannerSlide->image_url }}" @if($heroBannerSlide->image_srcset) imagesrcset="{{ $heroBannerSlide->image_srcset }}" imagesizes="(max-width: 767.98px) 92vw, 1px" @endif media="(max-width: 767.98px)">
    @endforeach
@endpush

<section class="container-fluid customer-hero-home qs-home-hero position-relative overflow-hidden">
    <div class="container position-relative">
        <div class="qs-hero-grid">
            <div class="qs-hero-content">
                <div class="qs-hero-kicker qs-reveal is-visible">
                    <span class="qs-hero-kicker-line" aria-hidden="true"></span>
                    <span class="badge badge-glass">
                        <span class="qs-live-dot me-2" aria-hidden="true"></span>
                        Beranda {{ $siteName }}
                    </span>
                </div>

                <h1 class="hero-title mb-3">
                    {{ $site['hero_title'] ?? 'Tampil memukau di setiap momen.' }}
                </h1>

                <p class="hero-copy">
                    {{ $site['hero_subtitle'] ?? 'Sewa pakaian adat, karnaval, pernikahan, aksesoris, dan jasa rias dalam satu tempat. Cek koleksi lalu hubungi admin melalui WhatsApp.' }}
                </p>

                <div class="qs-hero-actions">
                    <a href="{{ route('catalog') }}" class="btn btn-brand btn-lg">
                        Lihat Katalog
                        <i class="fa fa-arrow-right ms-1" aria-hidden="true"></i>
                    </a>

                    @if($waGeneralUrl)
                        <a href="{{ $waGeneralUrl }}" class="btn btn-brand-outline btn-lg" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-whatsapp" aria-hidden="true"></i>
                            Tanya Admin
                        </a>
                    @endif
                </div>

                <div class="qs-hero-proof qs-stagger" aria-label="Ringkasan katalog">
                    <div>
                        <strong><span data-count-to="{{ $totalItems ?? 0 }}">0</span>+</strong>
                        <span>Item aktif</span>
                    </div>

                    <div>
                        <strong><span data-count-to="{{ $totalBundles ?? 0 }}">0</span>+</strong>
                        <span>Paket tersedia</span>
                    </div>

                    <div>
                        <strong><span data-count-to="{{ $totalCategories ?? 0 }}">0</span></strong>
                        <span>Kategori layanan</span>
                    </div>
                </div>
            </div>

            <div class="qs-hero-visual qs-reveal is-visible">
                <div class="qs-hero-banner" aria-hidden="true">
                    <div class="qs-hero-banner-track">
                        @foreach($heroBannerSlides as $heroBannerSlide)
                            <div class="qs-hero-banner-slide">
                                <img
                                    src="{{ $heroBannerSlide->image_url }}"
                                    @if($heroBannerSlide->image_srcset) srcset="{{ $heroBannerSlide->image_srcset }}" sizes="(max-width: 767.98px) 92vw, 1px" @endif
                                    @if(! empty($heroBannerSlide->image_dimensions['width']))
                                        width="{{ $heroBannerSlide->image_dimensions['width'] }}"
                                        height="{{ $heroBannerSlide->image_dimensions['height'] }}"
                                    @endif
                                    alt=""
                                    loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                    @if($loop->first) fetchpriority="high" @endif
                                    decoding="{{ $loop->first ? 'sync' : 'async' }}"
                                    data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
                                >
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="qs-hero-showcase" data-hero-showcase>
                    <span class="qs-hero-edition" aria-hidden="true">Lookbook — Edisi Koleksi</span>

                    <div class="qs-hero-image">
                        @foreach($heroShowcaseItems as $slideItem)
                            @php
                                $hasSlideItem = !empty($slideItem->id);
                                $slideUrl = $hasSlideItem ? $slideItem->publicUrl() : route('catalog');
                                $slideCategory = $slideItem->category->cat_name ?? 'Koleksi Quin Salon';
                                $slidePrice = $hasSlideItem ? $formatPrice($slideItem->price, $slideItem->price_unit) : 'Lihat katalog';
                                $nextSlide = $heroShowcaseItems[($loop->index + 1) % $heroShowcaseCount];
                                $nextHasItem = !empty($nextSlide->id);
                                $nextSlideUrl = $nextHasItem ? $nextSlide->publicUrl() : route('catalog');
                                $nextSlideCategory = $nextSlide->category->cat_name ?? 'Koleksi';
                            @endphp

                            <img
                                class="qs-hero-showcase-slide{{ $loop->first ? ' is-active' : '' }}"
                                src="{{ $slideItem->image_url }}"
                                @if($slideItem->image_srcset) srcset="{{ $slideItem->image_srcset }}" sizes="(max-width: 991px) 92vw, 42vw" @endif
                                @if(! empty($slideItem->image_dimensions['width']))
                                    width="{{ $slideItem->image_dimensions['width'] }}"
                                    height="{{ $slideItem->image_dimensions['height'] }}"
                                @endif
                                alt="{{ $slideItem->name }}"
                                loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                decoding="{{ $loop->first ? 'sync' : 'async' }}"
                                data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
                                data-hero-showcase-slide
                                data-category="{{ $slideCategory }}"
                                data-name="{{ $slideItem->name }}"
                                data-price="{{ $slidePrice }}"
                                data-url="{{ $slideUrl }}"
                                data-secondary-url="{{ $nextSlideUrl }}"
                                data-secondary-image="{{ $nextSlide->image_url }}"
                                data-secondary-srcset="{{ $nextSlide->image_srcset ?? '' }}"
                                data-secondary-name="{{ $nextSlide->name }}"
                                data-secondary-tag="{{ $nextSlideCategory }}"
                            >
                        @endforeach

                        @if($heroShowcaseCount > 1)
                            <div class="qs-hero-dots" role="group" aria-label="Pilih item paling diminati">
                                @foreach($heroShowcaseItems as $slideItem)
                                    <button
                                        type="button"
                                        class="qs-hero-dot{{ $loop->first ? ' is-active' : '' }}"
                                        data-hero-showcase-dot="{{ $loop->index }}"
                                        aria-label="Tampilkan {{ $slideItem->name }}"
                                        aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                    ></button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <span class="qs-hero-image-label">
                        <i class="fa fa-sparkles me-2" aria-hidden="true"></i>Koleksi terpopuler
                    </span>

                    <span class="qs-hero-float">
                        <i class="fab fa-whatsapp" aria-hidden="true"></i>
                        Admin siap bantu
                    </span>

                    @if($heroShowcaseCount > 1)
                        @php
                            $secondarySlide = $heroShowcaseItems[1] ?? $heroShowcaseItems->first();
                            $secondaryHasItem = !empty($secondarySlide->id);
                            $secondarySlideUrl = $secondaryHasItem ? $secondarySlide->publicUrl() : route('catalog');
                        @endphp

                        <a
                            href="{{ $secondarySlideUrl }}"
                            class="qs-hero-secondary d-none d-xl-flex"
                            aria-label="Lihat detail {{ $secondarySlide->name }}"
                            data-hero-showcase-secondary
                        >
                            <img
                                src="{{ $secondarySlide->image_url }}"
                                @if($secondarySlide->image_srcset) srcset="{{ $secondarySlide->image_srcset }}" sizes="18vw" @endif
                                @if(! empty($secondarySlide->image_dimensions['width']))
                                    width="{{ $secondarySlide->image_dimensions['width'] }}"
                                    height="{{ $secondarySlide->image_dimensions['height'] }}"
                                @endif
                                alt="{{ $secondarySlide->name }}"
                                loading="lazy"
                                decoding="async"
                                data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
                                data-hero-showcase-secondary-image
                            >
                            <span class="qs-hero-secondary-tag" data-hero-showcase-secondary-tag>{{ $secondarySlide->category->cat_name ?? 'Koleksi' }}</span>
                        </a>
                    @endif

                    <div class="qs-hero-product">
                        <div>
                            <small data-hero-product-category>{{ $heroItem->category->cat_name ?? 'Koleksi Quin Salon' }}</small>
                            <h2 data-hero-product-name>{{ $heroItem->name ?? 'Temukan gaya untuk acara Anda' }}</h2>
                        </div>

                        <div class="qs-hero-product-price">
                            <small>Mulai dari</small>
                            <strong data-hero-product-price>{{ $heroItem ? $formatPrice($heroItem->price, $heroItem->price_unit) : 'Lihat katalog' }}</strong>
                        </div>

                        @php
                            $heroLinkUrl = !empty($heroItem->id) ? $heroItem->publicUrl() : route('catalog');
                            $heroLinkLabel = !empty($heroItem->id) ? 'Lihat detail ' . $heroItem->name : 'Lihat katalog';
                        @endphp

                        <a href="{{ $heroLinkUrl }}" aria-label="{{ $heroLinkLabel }}" data-hero-product-link>
                            <i class="fa fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@php
    $marqueeItems = ($publicCategories ?? collect())->pluck('cat_name')->filter()->values();
    if ($marqueeItems->isEmpty()) {
        $marqueeItems = collect(['Pakaian Adat', 'Pakaian Karnaval', 'Pakaian Pernikahan', 'Aksesoris', 'Jasa Rias', 'Paket Bundling']);
    }
    $marqueeItems->push('Sewa via WhatsApp');
@endphp

<div class="qs-marquee" aria-hidden="true">
    <div class="qs-marquee-track">
        @for($marqueeLoop = 0; $marqueeLoop < 2; $marqueeLoop++)
            <div class="qs-marquee-group">
                @foreach($marqueeItems as $marqueeItem)
                    <span>{{ $marqueeItem }}</span>
                    <i class="fa fa-circle"></i>
                @endforeach
            </div>
        @endfor
    </div>
</div>

<section class="container-fluid qs-categories-section section-cream">
    <div class="container">
        <div class="qs-section-head qs-reveal">
            <div>
                {{-- <span class="section-eyebrow mb-2">Indeks kategori</span> --}}
                <h1 class="section-title mb-2">Mau acara apa <span class="qs-title-accent">hari ini?</span></h1>
                <p class="text-soft mb-0 max-w-760">
                    Pilih kategori untuk melihat koleksi. Setiap halaman item punya tombol Sewa yang langsung terhubung ke WhatsApp admin.
                </p>
            </div>
        </div>

        <div class="qs-category-list qs-stagger">
            @forelse($categoryList as $category)
                <a href="{{ $category->publicUrl() }}" class="qs-category-row">
                    <span class="qs-category-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>

                    <span class="qs-category-body">
                        <strong>{{ $category->cat_name }}</strong>
                        <small>{{ $category->description ?: 'Lihat koleksi ' . strtolower($category->cat_name) . ' yang tersedia.' }}</small>
                    </span>

                    <span class="qs-category-count">{{ $category->items_count }} item</span>

                    <span class="qs-category-arrow" aria-hidden="true"><i class="fa fa-arrow-right"></i></span>
                </a>
            @empty
                <div class="qs-empty">
                    <h2 class="h5 fw-bold mb-1">Kategori belum tersedia</h2>
                    <p class="text-soft mb-0">Silakan hubungi admin untuk informasi koleksi terbaru.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="container-fluid qs-section-sheet qs-featured-section">
    <div class="container">
        <div class="qs-section-head qs-reveal">
            <div>
                {{-- <span class="section-eyebrow mb-2">Koleksi terbaru</span> --}}
                <h2 class="section-title mb-2">Item paling diminati</h2>
                <p class="text-soft mb-0 max-w-760">Diurutkan berdasarkan frekuensi item diklik untuk mengirim pesan ke admin melalui WhatsApp.</p>
            </div>

            <div class="qs-section-aside">
                @if($popularItems->isNotEmpty())
                    <span class="qs-section-count">{{ $popularItems->count() }} item paling diminati</span>
                @endif

                <a href="{{ route('catalog') }}" class="btn btn-brand-outline">
                    Jelajahi katalog
                    <i class="fa fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <div class="row g-4 g-lg-5 qs-stagger">
            @forelse($popularItems as $item)
                @php $itemWaUrl = $waService->itemInquiry($item); @endphp
                <div class="col-sm-6 col-lg-4">
                    <article class="qs-item-card">
                        <a href="{{ $item->publicUrl() }}" class="qs-item-card-link">
                            <div class="qs-item-media">
                                <img
                                    src="{{ $item->image_url }}"
                                    @if($item->image_srcset) srcset="{{ $item->image_srcset }}" sizes="(max-width: 575.98px) 46vw, (max-width: 767.98px) 31vw, (max-width: 991.98px) 29vw, 23vw" @endif
                                    width="{{ $item->image_dimensions['width'] }}"
                                    height="{{ $item->image_dimensions['height'] }}"
                                    alt="{{ $item->name }}"
                                    loading="lazy"
                                    decoding="async"
                                    data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
                                >
                                <span class="qs-item-plate"> {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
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
                                    <span class="qs-item-arrow" aria-hidden="true"><i class="fa fa-arrow-right"></i></span>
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
            @empty
                <div class="col-12">
                    <div class="qs-empty">
                        <div class="empty-icon"><i class="fa fa-shirt" aria-hidden="true"></i></div>
                        <h3 class="h5 fw-bold mb-1">Belum ada item</h3>
                        <p class="text-soft mb-0">Admin belum menambahkan item ke katalog.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

@if($featuredBundles->isNotEmpty())
    <section id="paket" class="container-fluid section-dark qs-bundle-section">
        <div class="container position-relative">
            <div class="qs-section-head qs-section-head-dark qs-reveal">
                <div>
                    <h2 class="section-title mb-2">Paket Bundling</h2>
                    <h2 class="section-title mb-2">Siap Sewa</h2>
                    <p class="qs-on-dark mb-0 max-w-760">Paket berisi beberapa item sekaligus. Bundling pilihan yang sesuai dengan jenis acara kamu. Tanyakan ketersediaan dan detail paket melalui WhatsApp.</p>
                </div>
                <div class="qs-section-aside">
                    {{-- <span class="qs-bundle-note">
                        <i class="fa fa-gift" aria-hidden="true"></i>
                        Satu paket, beberapa item
                    </span> --}}
                    <a href="{{ route('catalog.bundles') }}" class="qs-section-link">
                        Lihat semua paket
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="row g-4 g-lg-5 qs-stagger">
                @foreach($featuredBundles as $bundle)
                    @php $bundleWaUrl = $waService->bundleInquiry($bundle); @endphp
                    <div class="col-sm-6 col-lg-4">
                        <article class="qs-item-card qs-item-card-dark">
                            <a href="{{ route('catalog.bundle', $bundle) }}" class="qs-item-card-link">
                                <div class="qs-item-media">
                                    <img
                                        src="{{ $bundle->image_url }}"
                                        width="{{ $bundle->image_dimensions['width'] }}"
                                        height="{{ $bundle->image_dimensions['height'] }}"
                                        alt="{{ $bundle->bundle_name }}"
                                        loading="lazy"
                                        decoding="async"
                                        data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
                                    >
                                    <span class="qs-item-plate">Paket {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <x-customer.inquiry-count :count="$bundle->inquiry_clicks" />
                                </div>

                                <div class="qs-item-body">
                                    <div class="qs-item-chips">
                                        <span class="catalog-chip"><i class="fa fa-gift me-1"></i>{{ $bundle->package_category ?: 'Paket' }}</span>
                                    </div>
                                    <h3 class="qs-item-title">{{ $bundle->bundle_name }}</h3>
                                    {{-- <p class="qs-item-desc">{{ \Illuminate\Support\Str::limit($bundle->description ?: 'Paket persewaan Quin Salon.', 100) }}</p> --}}

                                    <div class="qs-item-foot">
                                        <span class="qs-item-price">
                                            <small>{{ $bundle->bundle_items_count }} komponen{{ $bundle->rental_duration_days ? ' · ' . $bundle->rental_duration_days . ' hari' : '' }}</small>
                                            <span class="qs-item-price-amount">{{ $formatPrice($bundle->price) }}</span>
                                        </span>
                                        <span class="qs-item-arrow" aria-hidden="true"><i class="fa fa-arrow-right"></i></span>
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
        </div>
    </section>
@endif

<section class="container qs-benefits-section">
    <div class="qs-benefits-head qs-reveal">
        <div>
            {{-- <span class="section-eyebrow mb-2">Pengalaman sewa</span> --}}
            <h2 class="section-title mb-0">Sewa lebih mudah, fokus ke acara.</h2>
        </div>
        <p class="mb-0">
            Tanpa formulir panjang dan tanpa daftar akun. Semua kebutuhan Anda diarahkan langsung ke admin melalui WhatsApp.
        </p>
    </div>

    <div class="qs-benefits-grid qs-stagger">
        @foreach($benefits as $benefit)
            <article class="qs-benefit-card">
                <span class="qs-benefit-icon" aria-hidden="true"><i class="fa {{ $benefit['icon'] }}"></i></span>
                <h3>{{ $benefit['title'] }}</h3>
                <p>{{ $benefit['text'] }}</p>
            </article>
        @endforeach
    </div>
</section>

<section class="container qs-promo-wrap">
    <div class="qs-promo qs-reveal">
        <span class="qs-promo-seal" aria-hidden="true">Q</span>

        <div class="qs-promo-copy">
            {{-- <span class="section-eyebrow mb-2">Konsultasi via WhatsApp</span> --}}
            <h2 class="section-title mb-2">Belum yakin memilih item atau paket?</h2>
            <p class="mb-3">
                Ceritakan tema acara, ukuran, atau tanggal sewa. Admin {{ $siteName }} siap membantu mengecek ketersediaan koleksi dan paket yang paling sesuai.
            </p>

            <ul class="qs-promo-list">
                <li><i class="fa fa-circle-check" aria-hidden="true"></i>Tanpa daftar akun</li>
                <li><i class="fa fa-circle-check" aria-hidden="true"></i>Balasan langsung dari admin</li>
                <li><i class="fa fa-circle-check" aria-hidden="true"></i>Bisa tanya ukuran &amp; stok</li>
            </ul>

            <span class="qs-promo-hours">
                <i class="fa fa-clock-rotate-left" aria-hidden="true"></i>
                {{ $openingHours }}
            </span>
        </div>

        <div class="qs-promo-actions">
            @if($waGeneralUrl)
                <a href="{{ $waGeneralUrl }}" class="btn btn-cream btn-lg" target="_blank" rel="noopener noreferrer">
                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                    Chat WhatsApp Admin
                </a>
            @endif
            <a href="{{ route('contact') }}" class="btn btn-ghost-light btn-lg">
                Lihat kontak &amp; lokasi
            </a>
        </div>
    </div>
</section>

<section class="container-fluid qs-testimonial-section qs-home-testimonials" aria-labelledby="home-testimoni-title">
    <div class="container">
        <div class="qs-section-head qs-reveal">
            <div>
                {{-- <span class="section-eyebrow mb-2">Cerita pelanggan</span> --}}
                <h2 class="section-title mb-2" id="home-testimoni-title">Testimoni &amp; galeri pelanggan</h2>
                <p class="text-soft mb-0 max-w-760">Momen nyata pelanggan {{ $siteName }} setelah menyewa pakaian, memakai jasa rias, dan merawat diri. Ketuk foto untuk memperbesar, atau bagikan cerita Anda sendiri di bawah.</p>
            </div>
        </div>

        @if(session('testimonial_success'))
            <div class="qs-testimonial-form-alert is-success qs-reveal" role="status">
                <i class="fa fa-circle-check" aria-hidden="true"></i>
                <div>
                    <strong>Terima kasih!</strong>
                    <p>{{ session('testimonial_success') }}</p>
                </div>
            </div>
        @endif

        @if($testimonials->isNotEmpty())
            @include('customer._testimonials', ['testimonials' => $testimonials, 'marquee' => true])
        @else
            <div class="qs-testimonial-empty qs-reveal">
                <span class="qs-testimonial-empty-icon" aria-hidden="true"><i class="fa fa-quote-left"></i></span>
                <div>
                    <strong>Belum ada testimoni yang tampil.</strong>
                    <p class="mb-0">Jadilah yang pertama berbagi pengalaman menggunakan layanan {{ $siteName }}.</p>
                </div>
            </div>
        @endif

        @include('customer._testimonial-form')
    </div>
</section>
@endsection
