@extends('customer.layouts.master')

@section('title', ($site['site_name'] ?? 'Quin Salon') . ' - Sewa Pakaian Adat, Karnaval, dan Jasa Rias')

@section('content')
@php
    $featuredItems = collect($featuredItems ?? []);
    $featuredBundles = collect($featuredBundles ?? []);
    $categoryList = collect($categories ?? []);
    $heroItem = $featuredItems->first();
    $heroImage = $heroItem ? $heroItem->image_url : \App\Support\ItemImage::url(null);
    $heroImageSrcset = $heroItem ? $heroItem->image_srcset : \App\Support\ItemImage::srcset(null);
    $heroImageDimensions = $heroItem ? $heroItem->image_dimensions : \App\Support\ItemImage::dimensions(null);
    $waGeneralUrl = $waService->generalInquiry();
    $formatPrice = fn ($value, $unit = null) => 'Rp' . number_format((float) ($value ?? 0), 0, ',', '.') . ($unit ? ' ' . $unit : '');
@endphp

@push('preloads')
    <link rel="preload" as="image" href="{{ $heroImage }}" @if($heroImageSrcset) imagesrcset="{{ $heroImageSrcset }}" imagesizes="(max-width: 991px) 92vw, 40vw" @endif fetchpriority="high">
@endpush

<section class="container-fluid customer-hero-home position-relative overflow-hidden">
    <div class="customer-hero-glow position-absolute top-0 start-0 w-100 h-100"></div>

    <div class="container position-relative">
        <div class="row g-5 align-items-center">
            <div class="col-lg-7">
                <span class="badge badge-glass rounded-pill px-3 py-2 mb-4">
                    <span class="qs-live-dot me-2" aria-hidden="true"></span>
                    Katalog persewaan Quin Salon
                </span>

                <h1 class="hero-title text-white fw-bold mb-4">
                    {{ $site['hero_title'] ?? 'Tampil memukau di setiap momen.' }}
                </h1>

                <p class="hero-copy text-white-soft mb-4">
                    {{ $site['hero_subtitle'] ?? 'Sewa pakaian adat, karnaval, aksesoris, dan jasa rias dalam satu tempat. Cek koleksi lalu hubungi admin melalui WhatsApp.' }}
                </p>

                <div class="d-flex flex-wrap gap-2 mb-5">
                    <a href="{{ route('catalog') }}" class="btn btn-cream rounded-pill px-4 py-3">
                        Lihat Katalog
                        <i class="fa fa-arrow-right ms-2" aria-hidden="true"></i>
                    </a>

                    @if($waGeneralUrl)
                        <a href="{{ $waGeneralUrl }}" class="btn btn-ghost-light rounded-pill px-4 py-3" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-whatsapp me-2" aria-hidden="true"></i>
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

            <div class="col-lg-5">
                <div class="qs-hero-showcase">
                    <div class="qs-hero-image">
                        <img
                            src="{{ $heroImage }}"
                            @if($heroImageSrcset) srcset="{{ $heroImageSrcset }}" sizes="(max-width: 991px) 92vw, 40vw" @endif
                            width="{{ $heroImageDimensions['width'] }}"
                            height="{{ $heroImageDimensions['height'] }}"
                            alt="{{ $heroItem->name ?? 'Koleksi Quin Salon' }}"
                            loading="eager"
                            fetchpriority="high"
                            onerror="this.onerror=null;this.src='{{ asset('img_item_upload/default.jpg') }}';"
                        >
                        <span class="qs-hero-image-label">
                            <i class="fa fa-sparkles me-2" aria-hidden="true"></i>Koleksi pilihan
                        </span>
                    </div>

                    <div class="qs-hero-product">
                        <div>
                            <small>{{ $heroItem->category->cat_name ?? 'Koleksi Quin Salon' }}</small>
                            <h2>{{ $heroItem->name ?? 'Temukan gaya untuk acara Anda' }}</h2>
                        </div>

                        <div class="qs-hero-product-price">
                            <small>Mulai dari</small>
                            <strong>{{ $heroItem ? $formatPrice($heroItem->price, $heroItem->price_unit) : 'Lihat katalog' }}</strong>
                        </div>

                        @if($heroItem)
                            <a href="{{ route('catalog.item', $heroItem) }}" aria-label="Lihat detail {{ $heroItem->name }}">
                                <i class="fa fa-arrow-up-right-from-square" aria-hidden="true"></i>
                            </a>
                        @else
                            <a href="{{ route('catalog') }}" aria-label="Lihat katalog">
                                <i class="fa fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-4 py-lg-5">
    <div class="row g-3 qs-stagger">
        <div class="col-md-4">
            <div class="card card-soft border-0 rounded-brand h-100">
                <div class="card-body p-4 d-flex gap-3">
                    <span class="btn btn-icon-soft rounded-circle flex-shrink-0"><i class="fa fa-clock-rotate-left"></i></span>
                    <div>
                        <strong class="d-block text-brand-dark mb-1">Jam operasional</strong>
                        <span class="text-soft small">{{ $site['opening_hours'] ?? 'Senin - Sabtu, 08.00 - 20.00 WIB' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-soft border-0 rounded-brand h-100">
                <div class="card-body p-4 d-flex gap-3">
                    <span class="btn btn-icon-soft rounded-circle flex-shrink-0"><i class="fa fa-location-dot"></i></span>
                    <div>
                        <strong class="d-block text-brand-dark mb-1">Lokasi</strong>
                        <span class="text-soft small">{{ $site['address'] ?? 'Jombang, Jawa Timur' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-soft border-0 rounded-brand h-100">
                <div class="card-body p-4 d-flex gap-3">
                    <span class="btn btn-icon-soft rounded-circle flex-shrink-0"><i class="fab fa-whatsapp"></i></span>
                    <div>
                        <strong class="d-block text-brand-dark mb-1">Pemesanan</strong>
                        <span class="text-soft small">Konfirmasi ketersediaan langsung melalui WhatsApp admin.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid py-5 section-cream">
    <div class="container">
        <div class="row align-items-end mb-4">
            <div class="col-lg-8">
                <span class="section-eyebrow d-inline-block mb-2">Informasi persewaan</span>
                <h2 class="section-title fw-bold mb-2">Layanan yang tersedia</h2>
                <p class="text-soft mb-0 max-w-760">
                    Pilih kategori di bawah untuk melihat koleksi. Setiap halaman item memiliki tombol Sewa yang langsung terhubung ke WhatsApp admin.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('catalog') }}" class="btn btn-brand-outline rounded-pill px-4">
                    Semua katalog
                    <i class="fa fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>

        <div class="row g-4 qs-stagger">
            @forelse($categoryList as $category)
                <div class="col-md-6 col-xl-4">
                    <a href="{{ route('catalog.category', $category->slug) }}" class="text-decoration-none">
                        <div class="card card-soft rounded-brand border-0 h-100 qs-hover-lift">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="btn btn-icon-soft rounded-circle">
                                        <i class="fa {{ str_contains($category->slug, 'rias') ? 'fa-wand-magic-sparkles' : (str_contains($category->slug, 'aksesoris') ? 'fa-crown' : (str_contains($category->slug, 'jasa') ? 'fa-hand-sparkles' : 'fa-shirt')) }}"></i>
                                    </span>
                                    <span class="badge badge-soft-brand rounded-pill">{{ $category->items_count }} item</span>
                                </div>

                                <h3 class="h5 fw-bold text-brand-dark mb-2">{{ $category->cat_name }}</h3>
                                <p class="text-soft small mb-3">{{ $category->description ?: 'Lihat koleksi ' . strtolower($category->cat_name) . ' yang tersedia.' }}</p>

                                <span class="text-brand fw-bold small">
                                    Buka kategori <i class="fa fa-arrow-right ms-1"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="card rounded-brand border-0 shadow-brand">
                        <div class="card-body text-center p-5 text-soft">
                            Kategori belum tersedia. Silakan hubungi admin.
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="row align-items-end mb-4">
        <div class="col-lg-8">
            <span class="section-eyebrow d-inline-block mb-2">Koleksi terbaru</span>
            <h2 class="section-title fw-bold mb-2">Item pilihan</h2>
            <p class="text-soft mb-0 max-w-760">Harga dan ketersediaan mengikuti data yang dikelola admin. Klik detail atau langsung tanyakan melalui WhatsApp.</p>
        </div>
    </div>

    <div class="row g-4 qs-stagger">
        @forelse($featuredItems as $item)
            @php
                $itemWaUrl = $waService->itemInquiry($item);
            @endphp

            <div class="col-md-6 col-xl-4">
                <div class="card catalog-card border-0 rounded-brand h-100 overflow-hidden qs-hover-lift">
                    <div class="ratio ratio-4x3 bg-cream-soft qs-hover-zoom">
                        <img
                            src="{{ $item->image_url }}"
                            @if($item->image_srcset) srcset="{{ $item->image_srcset }}" sizes="(max-width: 767px) 92vw, (max-width: 1199px) 46vw, 31vw" @endif
                            class="w-100 h-100 object-fit-cover"
                            alt="{{ $item->name }}"
                            loading="lazy"
                            decoding="async"
                            onerror="this.onerror=null;this.src='{{ asset('img_item_upload/default.jpg') }}';"
                        >
                    </div>

                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="catalog-chip"><i class="fa fa-tag me-1"></i>{{ $item->category->cat_name ?? 'Item' }}</span>
                            @if($item->adat_category)
                                <span class="catalog-chip catalog-chip-primary"><i class="fa fa-location-dot me-1"></i>{{ $item->adat_category }}</span>
                            @endif
                        </div>

                        <h3 class="catalog-title-compact fw-bold mb-2">{{ $item->name }}</h3>
                        <p class="catalog-desc-compact text-soft small mb-4">
                            {{ \Illuminate\Support\Str::limit($item->description ?: 'Belum ada deskripsi item.', 100) }}
                        </p>

                        <div class="bg-cream-soft border-cream rounded-brand p-3 mt-auto mb-3">
                            <small class="text-soft d-block mb-1">Harga sewa</small>
                            <div class="price-text">{{ $formatPrice($item->price, $item->price_unit) }}</div>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('catalog.item', $item) }}" class="btn btn-brand-outline rounded-pill flex-fill">Detail</a>
                            @if($itemWaUrl)
                                <a href="{{ $itemWaUrl }}" class="btn btn-brand rounded-pill flex-fill" target="_blank" rel="noopener noreferrer">
                                    <i class="fab fa-whatsapp me-1"></i>Sewa
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card rounded-brand border-0 shadow-brand">
                    <div class="card-body text-center p-5">
                        <div class="empty-icon mb-3"><i class="fa fa-shirt"></i></div>
                        <h4 class="fw-bold text-brand-dark mb-2">Belum ada item</h4>
                        <p class="text-soft mb-0">Admin belum menambahkan item ke katalog.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>

@if($featuredBundles->isNotEmpty())
    <section id="paket" class="container-fluid py-5 section-cream">
        <div class="container">
            <div class="row align-items-end mb-4">
                <div class="col-lg-8">
                    <span class="section-eyebrow d-inline-block mb-2">Paket bundling</span>
                    <h2 class="section-title fw-bold mb-2">Paket siap sewa</h2>
                    <p class="text-soft mb-0 max-w-760">Paket berisi beberapa item sekaligus. Tanyakan ketersediaan dan detail paket melalui WhatsApp.</p>
                </div>
            </div>

            <div class="row g-4 qs-stagger">
                @foreach($featuredBundles as $bundle)
                    @php $bundleWaUrl = $waService->bundleInquiry($bundle); @endphp
                    <div class="col-md-6 col-xl-4">
                        <div class="card catalog-card border-0 rounded-brand h-100 overflow-hidden qs-hover-lift">
                            <div class="ratio ratio-4x3 bg-cream-soft qs-hover-zoom">
                                <img
                                    src="{{ $bundle->image_url }}"
                                    class="w-100 h-100 object-fit-cover"
                                    alt="{{ $bundle->bundle_name }}"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset('img_item_upload/default.jpg') }}';"
                                >
                            </div>

                            <div class="card-body p-4 d-flex flex-column">
                                <span class="catalog-chip mb-3"><i class="fa fa-gift me-1"></i>{{ $bundle->package_category ?: 'Paket' }}</span>
                                <h3 class="catalog-title-compact fw-bold mb-2">{{ $bundle->bundle_name }}</h3>
                                <p class="catalog-desc-compact text-soft small mb-3">{{ \Illuminate\Support\Str::limit($bundle->description ?: 'Paket persewaan Quin Salon.', 110) }}</p>

                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    <span class="catalog-chip">{{ $bundle->bundle_items_count }} komponen</span>
                                    @if($bundle->rental_duration_days)
                                        <span class="catalog-chip catalog-chip-primary">{{ $bundle->rental_duration_days }} hari</span>
                                    @endif
                                </div>

                                <div class="bg-cream-soft border-cream rounded-brand p-3 mt-auto mb-3">
                                    <small class="text-soft d-block mb-1">Harga paket</small>
                                    <div class="price-text">{{ $formatPrice($bundle->price) }}</div>
                                </div>

                                <div class="d-flex gap-2">
                                    <a href="{{ route('catalog.bundle', $bundle) }}" class="btn btn-brand-outline rounded-pill flex-fill">Detail</a>
                                    @if($bundleWaUrl)
                                        <a href="{{ $bundleWaUrl }}" class="btn btn-brand rounded-pill flex-fill" target="_blank" rel="noopener noreferrer">
                                            <i class="fab fa-whatsapp me-1"></i>Sewa
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<section class="container py-5">
    <div class="row g-5 align-items-center">
        <div class="col-lg-5">
            <span class="section-eyebrow d-inline-block mb-2">Alur sewa</span>
            <h2 class="section-title fw-bold mb-3">Tiga langkah, langsung terhubung ke admin.</h2>
            <p class="text-soft mb-4">
                Tidak perlu membuat akun. Telusuri katalog, buka detail item, lalu kirim pertanyaan ketersediaan melalui WhatsApp dengan satu klik.
            </p>
            @if($waGeneralUrl)
                <a href="{{ $waGeneralUrl }}" class="btn btn-brand rounded-pill px-4 py-3" target="_blank" rel="noopener noreferrer">
                    <i class="fab fa-whatsapp me-2"></i>Mulai Chat Admin
                </a>
            @endif
        </div>

        <div class="col-lg-7">
            <div class="row g-3 qs-stagger">
                @foreach([
                    ['icon' => 'fa-shirt', 'title' => 'Pilih item atau paket', 'text' => 'Gunakan kategori, pencarian, atau paket bundling untuk menemukan kebutuhan acara.'],
                    ['icon' => 'fa-circle-info', 'title' => 'Periksa detail', 'text' => 'Lihat harga, satuan sewa, varian ukuran, dan informasi item pada halaman detail.'],
                    ['icon' => 'fa-wand-magic-sparkles', 'title' => 'Konfirmasi via WhatsApp', 'text' => 'Tombol Sewa mengirim nama item, link produk, dan pertanyaan ketersediaan secara otomatis.'],
                ] as $index => $step)
                    <div class="col-12">
                        <div class="card card-soft border-0 rounded-brand">
                            <div class="card-body p-4 d-flex gap-3 align-items-start">
                                <span class="badge badge-brand rounded-pill">{{ $index + 1 }}</span>
                                <span class="btn btn-icon-soft rounded-circle flex-shrink-0"><i class="fa {{ $step['icon'] }}"></i></span>
                                <div>
                                    <strong class="d-block text-brand-dark mb-1">{{ $step['title'] }}</strong>
                                    <span class="text-soft small">{{ $step['text'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
