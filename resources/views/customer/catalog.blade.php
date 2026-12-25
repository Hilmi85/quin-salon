@extends('customer.layouts.master')

@section('title', ($activeCategory?->cat_name ?? 'Katalog') . ' - ' . ($site['site_name'] ?? 'Quin Salon'))
@section('description', $activeCategory?->description ?? 'Jelajahi katalog pakaian adat, karnaval, aksesoris, dan jasa rias Quin Salon.')

@section('content')
@php
    $categoryList = collect($categories ?? []);
    $typeOptions = $typeOptions ?? [];
    $waGeneralUrl = $waService->generalInquiry();
    $formatPrice = fn ($value, $unit = null) => 'Rp' . number_format((float) ($value ?? 0), 0, ',', '.') . ($unit ? ' ' . $unit : '');
    $hasFilter = request()->filled('q') || request()->filled('type') || request()->filled('sort');
@endphp

<section class="container-fluid page-header customer-hero py-5 mb-0 position-relative overflow-hidden">
    <div class="customer-hero-glow position-absolute top-0 start-0 w-100 h-100"></div>

    <div class="container py-4 py-lg-5 position-relative">
        <div class="row justify-content-center text-center">
            <div class="col-lg-9 qs-reveal">
                <span class="badge badge-glass rounded-pill px-4 py-2 mb-3">
                    <i class="fa fa-shirt me-2"></i>{{ $activeCategory?->cat_name ?? 'Katalog Quin Salon' }}
                </span>

                <h1 class="display-5 text-white fw-bold mb-3">
                    {{ $activeCategory?->cat_name ?? 'Temukan Item untuk Acara Anda' }}
                </h1>

                <p class="text-white-soft mx-auto mb-4 max-w-760 lh-comfy">
                    {{ $activeCategory?->description ?? 'Pilih kategori, cari nama item, lalu buka detail untuk melihat harga dan varian. Tombol Sewa langsung terhubung ke WhatsApp admin.' }}
                </p>

                <a href="#katalog-item" class="btn btn-brand rounded-pill px-4 py-3">
                    <i class="fa fa-arrow-down me-2"></i>Lihat Koleksi
                </a>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid py-5 section-cream">
    <div class="container">
        <div class="card border-0 rounded-brand shadow-brand mb-4 qs-reveal">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex flex-wrap gap-2 mb-4" aria-label="Filter kategori">
                    <a
                        href="{{ route('catalog', request()->only(['q', 'type', 'sort'])) }}"
                        class="btn {{ $activeCategory ? 'btn-brand-outline' : 'btn-brand' }} rounded-pill btn-sm px-3"
                    >
                        Semua kategori
                    </a>

                    @foreach($categoryList as $category)
                        <a
                            href="{{ route('catalog.category', ['category' => $category->slug] + request()->only(['q', 'type', 'sort'])) }}"
                            class="btn {{ $activeCategory?->id === $category->id ? 'btn-brand' : 'btn-brand-outline' }} rounded-pill btn-sm px-3"
                        >
                            {{ $category->cat_name }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ $activeCategory ? route('catalog.category', $activeCategory->slug) : route('catalog') }}">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-5">
                            <label for="catalogKeyword" class="form-label fw-bold text-brand-dark">Cari item</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-white border-cream"><i class="fa fa-magnifying-glass text-brand"></i></span>
                                <input
                                    type="search"
                                    id="catalogKeyword"
                                    name="q"
                                    value="{{ request('q') }}"
                                    class="form-control"
                                    placeholder="Nama item, tema adat, atau deskripsi..."
                                >
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <label for="catalogType" class="form-label fw-bold text-brand-dark">Jenis</label>
                            <select id="catalogType" name="type" class="form-select form-select-lg">
                                <option value="">Semua jenis</option>
                                @foreach($typeOptions as $value => $label)
                                    <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 col-lg-2">
                            <label for="catalogSort" class="form-label fw-bold text-brand-dark">Urutkan</label>
                            <select id="catalogSort" name="sort" class="form-select form-select-lg">
                                <option value="">Pilihan</option>
                                <option value="price_low" @selected(request('sort') === 'price_low')>Termurah</option>
                                <option value="price_high" @selected(request('sort') === 'price_high')>Termahal</option>
                                <option value="name_asc" @selected(request('sort') === 'name_asc')>Nama A-Z</option>
                            </select>
                        </div>

                        <div class="col-lg-2 d-grid">
                            <button type="submit" class="btn btn-brand btn-lg rounded-pill">
                                <i class="fa fa-magnifying-glass me-1"></i> Cari
                            </button>
                        </div>
                    </div>

                    @if($hasFilter)
                        <div class="mt-3">
                            <a href="{{ $activeCategory ? route('catalog.category', $activeCategory->slug) : route('catalog') }}" class="btn btn-sm btn-light border rounded-pill">
                                <i class="fa fa-rotate-left me-1"></i>Reset pencarian
                            </a>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <div id="katalog-item" class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="section-eyebrow d-inline-block mb-2">Katalog</span>
                <h2 class="section-title fw-bold mb-1">{{ $activeCategory?->cat_name ?? 'Semua item' }}</h2>
                <p class="text-soft mb-0">{{ number_format($totalItems, 0, ',', '.') }} item ditemukan.</p>
            </div>

            @if($waGeneralUrl)
                <a href="{{ $waGeneralUrl }}" class="btn btn-brand-outline rounded-pill px-4" target="_blank" rel="noopener noreferrer">
                    <i class="fab fa-whatsapp me-2"></i>Tanya admin
                </a>
            @endif
        </div>

        @if($items->isEmpty())
            <div class="card border-0 rounded-brand shadow-brand qs-reveal">
                <div class="card-body text-center p-5">
                    <div class="empty-icon mb-3"><i class="fa fa-shirt"></i></div>
                    <h4 class="fw-bold text-brand-dark mb-2">Belum ada item yang cocok</h4>
                    <p class="text-soft mb-4">Coba ubah kata kunci atau pilih kategori lain.</p>
                    <a href="{{ route('catalog') }}" class="btn btn-brand rounded-pill px-4">Lihat semua katalog</a>
                </div>
            </div>
        @else
            <div class="row g-4 qs-stagger">
                @foreach($items as $item)
                    @php $itemWaUrl = $waService->itemInquiry($item); @endphp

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
                                    @if(\App\Support\ItemOptions::isService($item->item_type))
                                        <span class="catalog-chip catalog-chip-success"><i class="fa fa-wand-magic-sparkles me-1"></i>Layanan</span>
                                    @endif
                                </div>

                                <h3 class="catalog-title-compact fw-bold mb-2">{{ $item->name }}</h3>
                                <p class="catalog-desc-compact text-soft small mb-4">
                                    {{ \Illuminate\Support\Str::limit($item->description ?: 'Belum ada deskripsi item.', 110) }}
                                </p>

                                <div class="bg-cream-soft border-cream rounded-brand p-3 mt-auto mb-3">
                                    <div class="d-flex justify-content-between align-items-end gap-3">
                                        <div>
                                            <small class="text-soft d-block mb-1">Harga</small>
                                            <div class="price-text">{{ $formatPrice($item->price, $item->price_unit) }}</div>
                                        </div>
                                        @if($item->gender)
                                            <div class="text-end">
                                                <small class="text-soft d-block mb-1">Untuk</small>
                                                <strong class="text-brand-dark">{{ $item->gender }}</strong>
                                            </div>
                                        @endif
                                    </div>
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
                @endforeach
            </div>

            @if($items->hasPages())
                <div class="mt-5 d-flex justify-content-center qs-reveal">
                    {{ $items->links() }}
                </div>
            @endif
        @endif
    </div>
</section>
@endsection
