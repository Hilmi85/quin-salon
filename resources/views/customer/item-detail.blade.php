@extends('customer.layouts.master')

@section('title', $item->name . ' - ' . ($item->category->cat_name ?? 'Katalog') . ' | ' . ($site['site_name'] ?? 'Quin Salon'))
@section('description', \Illuminate\Support\Str::limit(strip_tags($item->description ?: 'Detail ' . $item->name . ' di Quin Salon.'), 155))
@section('og_type', 'product')
@section('og_image', $item->image_url)

@section('content')
@php
    $isService = \App\Support\ItemOptions::isService($item->item_type);
    $typeLabel = \App\Support\ItemOptions::label($item->item_type);
    $typeIcon = \App\Support\ItemOptions::icon($item->item_type);
    $variants = $item->itemVariants ?? collect();
    $variantsInStock = $variants->where('is_active', true)->where('stock', '>', 0);
    $waUrl = $waService->itemInquiry($item);
    $formatPrice = fn ($value, $unit = null) => 'Rp' . number_format((float) ($value ?? 0), 0, ',', '.') . ($unit ? ' ' . $unit : '');
    $imageSrcset = $item->image_srcset;
@endphp

<section class="container-fluid customer-hero py-5 position-relative overflow-hidden">
    <div class="customer-hero-glow position-absolute top-0 start-0 w-100 h-100"></div>

    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-soft text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('catalog') }}" class="text-white-soft text-decoration-none">Katalog</a></li>
                @if($item->category)
                    <li class="breadcrumb-item"><a href="{{ route('catalog.category', $item->category->slug) }}" class="text-white-soft text-decoration-none">{{ $item->category->cat_name }}</a></li>
                @endif
                <li class="breadcrumb-item active text-white" aria-current="page">{{ $item->name }}</li>
            </ol>
        </nav>

        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <span class="badge badge-glass rounded-pill px-4 py-2 mb-3">
                    <i class="fa {{ $typeIcon }} me-2" aria-hidden="true"></i>{{ $typeLabel }}
                </span>
                <h1 class="display-5 fw-bold text-white mb-3">{{ $item->name }}</h1>
                <p class="text-white-soft mb-0">
                    {{ $item->category->cat_name ?? 'Koleksi Quin Salon' }}
                    @if($item->adat_category) · {{ $item->adat_category }} @endif
                </p>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid py-5 section-cream">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card border-0 rounded-brand shadow-brand overflow-hidden">
                    <div class="ratio ratio-3x4 bg-white">
                        <img
                            src="{{ $item->image_url }}"
                            @if($imageSrcset) srcset="{{ $imageSrcset }}" sizes="(max-width: 991px) 92vw, 40vw" @endif
                            class="w-100 h-100 object-fit-cover"
                            alt="{{ $item->name }}"
                            onerror="this.onerror=null;this.src='{{ asset('img_item_upload/default.jpg') }}';"
                        >
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 rounded-brand shadow-brand h-100">
                    <div class="card-body p-4 p-lg-5">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge badge-soft-brand rounded-pill px-3 py-2">{{ $item->category->cat_name ?? 'Item' }}</span>
                            @if($item->gender)
                                <span class="catalog-chip catalog-chip-primary"><i class="fa fa-user-group me-1"></i>{{ $item->gender }}</span>
                            @endif
                            @if($isService)
                                <span class="catalog-chip catalog-chip-success"><i class="fa fa-wand-magic-sparkles me-1"></i>Layanan</span>
                            @elseif($variantsInStock->count() > 0)
                                <span class="catalog-chip catalog-chip-success"><i class="fa fa-circle-check me-1"></i>Stok tersedia</span>
                            @else
                                <span class="catalog-chip catalog-chip-warning"><i class="fa fa-clock-rotate-left me-1"></i>Konfirmasi stok</span>
                            @endif
                        </div>

                        <h2 class="fw-bold text-brand-dark mb-3">{{ $item->name }}</h2>

                        <p class="text-soft lh-comfy mb-4">
                            {{ $item->description ?: 'Belum ada deskripsi untuk item ini. Silakan hubungi admin untuk informasi lebih lanjut.' }}
                        </p>

                        <div class="bg-brand-gradient rounded-brand p-4 text-white mb-4">
                            <small class="d-block mb-1">Harga {{ $isService ? 'layanan' : 'sewa' }}</small>
                            <h2 class="fw-bold mb-0">
                                {{ $formatPrice($item->price, $item->price_unit) }}
                            </h2>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <div class="bg-cream-soft border-cream rounded-brand p-3 h-100">
                                    <small class="text-soft d-block mb-1">Kategori</small>
                                    <strong class="text-brand-dark">{{ $item->category->cat_name ?? '-' }}</strong>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="bg-cream-soft border-cream rounded-brand p-3 h-100">
                                    <small class="text-soft d-block mb-1">Tema / Adat</small>
                                    <strong class="text-brand-dark">{{ $item->adat_category ?: '-' }}</strong>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="bg-cream-soft border-cream rounded-brand p-3 h-100">
                                    <small class="text-soft d-block mb-1">Untuk</small>
                                    <strong class="text-brand-dark">{{ $item->gender ?: 'Umum' }}</strong>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="bg-cream-soft border-cream rounded-brand p-3 h-100">
                                    <small class="text-soft d-block mb-1">Satuan harga</small>
                                    <strong class="text-brand-dark">{{ $item->price_unit ?: 'Sesuai admin' }}</strong>
                                </div>
                            </div>
                        </div>

                        @if($waUrl)
                            <a
                                href="{{ $waUrl }}"
                                class="btn btn-brand btn-lg rounded-pill w-100 py-3"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <i class="fab fa-whatsapp me-2"></i>
                                Sewa / Tanya Ketersediaan
                            </a>
                            <p class="text-soft small text-center mt-3 mb-0">
                                Pesan WhatsApp otomatis berisi nama item, harga, kategori, link, dan foto item ini.
                            </p>
                        @else
                            <div class="alert alert-warning rounded-brand mb-0">
                                Nomor WhatsApp admin belum diatur. Silakan hubungi admin melalui kontak pada bagian bawah halaman.
                            </div>
                        @endif

                        <p class="text-soft small mb-0 mt-3 text-center">
                            Link produk: <span class="text-brand-dark">{{ route('catalog.item', $item) }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if(!$isService && $variants->count() > 0)
            <div class="card border-0 rounded-brand shadow-brand mt-4">
                <div class="card-header bg-white border-0 pt-4 px-4 px-lg-5">
                    <h3 class="fw-bold text-brand-dark mb-1">Pilihan varian</h3>
                    <p class="text-soft small mb-0">Ketersediaan varian dapat berubah. Konfirmasi melalui WhatsApp sebelum berkunjung.</p>
                </div>
                <div class="card-body px-4 px-lg-5 pb-4">
                    <div class="table-responsive">
                        <table class="table table-soft align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Ukuran</th>
                                    <th>Warna</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($variants as $variant)
                                    <tr>
                                        <td class="fw-semibold">{{ $variant->size ?: '-' }}</td>
                                        <td>{{ $variant->color ?: '-' }}</td>
                                        <td>{{ $formatPrice($variant->price) }}</td>
                                        <td>{{ $variant->stock }}</td>
                                        <td>
                                            @if($variant->stock > 0)
                                                <span class="catalog-chip catalog-chip-success">Tersedia</span>
                                            @else
                                                <span class="catalog-chip catalog-chip-warning">Habis</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        @if(isset($relatedItems) && $relatedItems->isNotEmpty())
            <div class="mt-5">
                <span class="section-eyebrow d-inline-block mb-2">Item lainnya</span>
                <h2 class="section-title fw-bold mb-4">Dari kategori yang sama</h2>

                <div class="row g-4 qs-stagger">
                    @foreach($relatedItems as $related)
                        @php $relatedWaUrl = $waService->itemInquiry($related); @endphp
                        <div class="col-md-6 col-xl-4">
                            <div class="card catalog-card border-0 rounded-brand h-100 overflow-hidden qs-hover-lift">
                                <div class="ratio ratio-4x3 bg-cream-soft qs-hover-zoom">
                                    <img
                                        src="{{ $related->image_url }}"
                                        class="w-100 h-100 object-fit-cover"
                                        alt="{{ $related->name }}"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ asset('img_item_upload/default.jpg') }}';"
                                    >
                                </div>
                                <div class="card-body p-4 d-flex flex-column">
                                    <h3 class="catalog-title-compact fw-bold mb-2">{{ $related->name }}</h3>
                                    <div class="price-text mb-3">{{ $formatPrice($related->price, $related->price_unit) }}</div>
                                    <div class="d-flex gap-2 mt-auto">
                                        <a href="{{ route('catalog.item', $related) }}" class="btn btn-brand-outline rounded-pill flex-fill">Detail</a>
                                        @if($relatedWaUrl)
                                            <a href="{{ $relatedWaUrl }}" class="btn btn-brand rounded-pill flex-fill" target="_blank" rel="noopener noreferrer">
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
        @endif
    </div>
</section>
@endsection
