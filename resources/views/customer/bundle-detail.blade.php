@extends('customer.layouts.master')

@section('title', $bundle->bundle_name . ' - Paket ' . ($bundle->package_category ?: 'Persewaan') . ' | ' . ($site['site_name'] ?? 'Quin Salon'))
@section('description', \Illuminate\Support\Str::limit(strip_tags($bundle->description ?: 'Detail paket ' . $bundle->bundle_name . ' di Quin Salon.'), 155))
@section('og_image', $bundle->image_url)

@section('content')
@php
    $bundleItems = collect($bundle->bundleItems ?? []);
    $waUrl = $waService->bundleInquiry($bundle);
    $formatPrice = fn ($value, $unit = null) => 'Rp' . number_format((float) ($value ?? 0), 0, ',', '.') . ($unit ? ' ' . $unit : '');
@endphp

<section class="container-fluid customer-hero py-5 position-relative overflow-hidden">
    <div class="customer-hero-glow position-absolute top-0 start-0 w-100 h-100"></div>

    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-soft text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('home') }}#paket" class="text-white-soft text-decoration-none">Paket</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">{{ $bundle->bundle_name }}</li>
            </ol>
        </nav>

        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <span class="badge badge-glass rounded-pill px-4 py-2 mb-3">
                    <i class="fa fa-gift me-2" aria-hidden="true"></i>{{ $bundle->package_category ?: 'Paket Persewaan' }}
                </span>
                <h1 class="display-5 fw-bold text-white mb-3">{{ $bundle->bundle_name }}</h1>
                <p class="text-white-soft mb-0">Kode paket: {{ $bundle->bundle_code }}</p>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid py-5 section-cream">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card border-0 rounded-brand shadow-brand overflow-hidden">
                    <div class="ratio ratio-4x3 bg-white">
                        <img
                            src="{{ $bundle->image_url }}"
                            class="w-100 h-100 object-fit-cover"
                            alt="{{ $bundle->bundle_name }}"
                            onerror="this.onerror=null;this.src='{{ asset('img_item_upload/default.jpg') }}';"
                        >
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 rounded-brand shadow-brand h-100">
                    <div class="card-body p-4 p-lg-5">
                        <span class="badge badge-soft-brand rounded-pill px-3 py-2 mb-3">{{ $bundle->package_category ?: 'Paket' }}</span>
                        <h2 class="fw-bold text-brand-dark mb-3">{{ $bundle->bundle_name }}</h2>

                        <p class="text-soft lh-comfy mb-4">
                            {{ $bundle->description ?: 'Paket persewaan Quin Salon. Hubungi admin untuk detail komponen dan ketersediaan.' }}
                        </p>

                        <div class="bg-brand-gradient rounded-brand p-4 text-white mb-4">
                            <small class="d-block mb-1">Harga paket</small>
                            <h2 class="fw-bold mb-0">{{ $formatPrice($bundle->price) }}</h2>
                            @if($bundle->rental_duration_days)
                                <small class="d-block mt-1">Durasi {{ $bundle->rental_duration_days }} hari</small>
                            @endif
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <div class="bg-cream-soft border-cream rounded-brand p-3 h-100">
                                    <small class="text-soft d-block mb-1">Jumlah komponen</small>
                                    <strong class="text-brand-dark">{{ $bundleItems->count() }} item</strong>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="bg-cream-soft border-cream rounded-brand p-3 h-100">
                                    <small class="text-soft d-block mb-1">Kategori paket</small>
                                    <strong class="text-brand-dark">{{ $bundle->package_category ?: '-' }}</strong>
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
                                Sewa / Tanya Ketersediaan Paket
                            </a>
                            <p class="text-soft small text-center mt-3 mb-0">
                                Pesan WhatsApp otomatis berisi nama paket, harga, kategori, link, foto, dan daftar komponen.
                            </p>
                        @else
                            <div class="alert alert-warning rounded-brand mb-0">
                                Nomor WhatsApp admin belum diatur. Silakan hubungi admin melalui kontak pada bagian bawah halaman.
                            </div>
                        @endif

                        <p class="text-soft small mb-0 mt-3 text-center">
                            Link paket: <span class="text-brand-dark">{{ route('catalog.bundle', $bundle) }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if($bundleItems->isNotEmpty())
            <div class="mt-5">
                <span class="section-eyebrow d-inline-block mb-2">Isi paket</span>
                <h2 class="section-title fw-bold mb-4">Komponen dalam paket ini</h2>

                <div class="row g-4 qs-stagger">
                    @foreach($bundleItems as $bundleItem)
                        @php $item = $bundleItem->item; @endphp
                        @if($item)
                            <div class="col-md-6 col-xl-4">
                                <div class="card border-0 rounded-brand shadow-brand h-100">
                                    <div class="card-body p-4 d-flex gap-3">
                                        <img
                                            src="{{ $item->image_url }}"
                                            alt="{{ $item->name }}"
                                            width="84"
                                            height="84"
                                            class="rounded-brand object-fit-cover flex-shrink-0"
                                            loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ asset('img_item_upload/default.jpg') }}';"
                                        >
                                        <div class="min-w-0">
                                            <small class="text-soft d-block mb-1">{{ $item->category->cat_name ?? 'Item' }}</small>
                                            <strong class="d-block text-brand-dark mb-1">{{ $item->name }}</strong>
                                            <span class="catalog-chip mb-2">Jumlah {{ $bundleItem->quantity }}x</span>
                                            <a href="{{ route('catalog.item', $item) }}" class="d-block small text-brand fw-bold mt-2">
                                                Lihat detail <i class="fa fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
