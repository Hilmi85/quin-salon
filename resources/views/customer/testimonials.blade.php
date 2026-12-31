@extends('customer.layouts.master')

@php
    $siteName = $site['site_name'] ?? 'Quin Salon';
    $waGeneralUrl = $waService->generalInquiry();
    $totalTestimonials = method_exists($testimonials, 'total') ? $testimonials->total() : collect($testimonials)->count();
@endphp

@section('title', 'Testimoni & Galeri Pelanggan - ' . $siteName)
@section('description', 'Cerita, ulasan, dan galeri foto pelanggan ' . $siteName . ' setelah menyewa pakaian, memakai jasa rias, atau merawat diri di Quin Salon.')

@section('content')
<section class="container-fluid customer-hero qs-catalog-hero qs-testimonial-hero position-relative overflow-hidden">
    <div class="container position-relative">
        <nav aria-label="breadcrumb" class="qs-catalog-crumbs">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Testimoni</li>
            </ol>
        </nav>

        <div class="qs-catalog-hero-grid">
            <div class="qs-catalog-hero-copy qs-reveal is-visible">
                <h1 class="qs-catalog-title">Testimoni &amp; Galeri Pelanggan</h1>

                <div class="qs-catalog-hero-foot">
                    <p class="qs-catalog-desc">
                        Momen nyata pelanggan {{ $siteName }} setelah menyewa pakaian, memakai jasa rias, atau menikmati layanan perawatan. Ketuk foto untuk melihat lebih dekat.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid qs-catalog-section qs-testimonial-section section-cream">
    <div class="container">
        <div class="qs-result-head">
            <div>
                <h2 class="visually-hidden">Daftar testimoni pelanggan</h2>
                <p class="qs-result-count mb-0">
                    <strong>{{ number_format($totalTestimonials, 0, ',', '.') }}</strong> cerita pelanggan
                    @if(method_exists($testimonials, 'hasPages') && $testimonials->hasPages())
                        <span class="qs-result-range">· Menampilkan {{ number_format($testimonials->firstItem(), 0, ',', '.') }}–{{ number_format($testimonials->lastItem(), 0, ',', '.') }}</span>
                    @endif
                </p>
            </div>

            @if($waGeneralUrl)
                <a href="{{ $waGeneralUrl }}" class="btn btn-brand-outline" target="_blank" rel="noopener noreferrer">
                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                    Ceritakan pengalaman Anda
                </a>
            @endif
        </div>

        @if($testimonials->isEmpty())
            <div class="qs-empty qs-reveal">
                <div class="empty-icon"><i class="fa fa-star" aria-hidden="true"></i></div>
                <span class="section-eyebrow qs-empty-eyebrow">Testimoni</span>
                <h2 class="h4 fw-bold mb-2">Belum ada cerita pelanggan</h2>
                <p class="text-soft mb-4">Jadilah yang pertama berbagi pengalaman setelah menggunakan layanan {{ $siteName }}.</p>
                <div class="qs-empty-actions">
                    <a href="{{ route('catalog') }}" class="btn btn-brand">Lihat katalog</a>
                    @if($waGeneralUrl)
                        <a href="{{ $waGeneralUrl }}" class="btn btn-wa" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-whatsapp" aria-hidden="true"></i>
                            Kirim cerita
                        </a>
                    @endif
                </div>
            </div>
        @else
            @include('customer._testimonials', ['testimonials' => $testimonials])

            @if($testimonials->hasPages())
                <div class="d-flex justify-content-center qs-reveal qs-pagination-wrap">
                    {{ $testimonials->links() }}
                </div>
            @endif
        @endif

        @include('customer._testimonial-form')
    </div>
</section>
@endsection
