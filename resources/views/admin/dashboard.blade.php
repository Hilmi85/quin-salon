@extends('admin.layouts.master')
@section('title', 'Dashboard')

@section('css')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/admin-dashboard.css') }}?v={{ filemtime(public_path('assets/admin/css/admin-dashboard.css')) }}">
@endsection

@section('content')
@php
    $adminName = Auth::user()->fullname ?: Auth::user()->username ?: 'Administrator';
    $today = now('Asia/Jakarta')->locale('id');
    $navActiveCount = $categoryBreakdown
        ->where('is_active', true)
        ->where('show_in_navbar', true)
        ->count();
    $categoryActiveCount = max(1, (int) $stats['categories_active']);
    $percent = fn ($active, $total) => $total > 0
        ? max(0, min(100, (int) round(($active / $total) * 100)))
        : 0;

    $statCards = [
        [
            'label' => 'Kategori aktif',
            'value' => $stats['categories_active'],
            'sub' => 'dari ' . $stats['categories_total'] . ' kategori',
            'icon' => 'bi-grid',
            'tone' => 'sky',
            'percent' => $percent($stats['categories_active'], $stats['categories_total']),
        ],
        [
            'label' => 'Item aktif',
            'value' => $stats['items_active'],
            'sub' => 'dari ' . $stats['items_total'] . ' item',
            'icon' => 'bi-bag',
            'tone' => 'emerald',
            'percent' => $percent($stats['items_active'], $stats['items_total']),
        ],
        [
            'label' => 'Paket aktif',
            'value' => $stats['bundles_active'],
            'sub' => 'dari ' . $stats['bundles_total'] . ' paket',
            'icon' => 'bi-box-seam',
            'tone' => 'amber',
            'percent' => $percent($stats['bundles_active'], $stats['bundles_total']),
        ],
        [
            'label' => 'Tampil di navbar',
            'value' => $navActiveCount,
            'sub' => 'kategori aktif di menu',
            'icon' => 'bi-broadcast',
            'tone' => 'rose',
            'percent' => $percent($navActiveCount, $categoryActiveCount),
        ],
    ];

    $maxCategoryCount = max(1, (int) ($categoryBreakdown->max('items_count') ?? 0));
@endphp

<div class="page-content admin-dashboard">
    <section class="qd-hero" aria-labelledby="qd-dashboard-title">
        <div class="qd-hero-copy">
            <span class="qd-hero-eyebrow">
                <i class="bi bi-person" aria-hidden="true"></i>
                Halo, {{ $adminName }}
            </span>
            <h1 class="qd-hero-title" id="qd-dashboard-title">Dashboard</h1>
            <p class="qd-hero-desc">Ringkasan katalog dan informasi persewaan Quin Salon.</p>
            <div class="qd-hero-meta">
                {{-- <span class="qd-hero-pill">
                    <i class="bi bi-person-circle" aria-hidden="true"></i>
                    Halo, {{ $adminName }}
                </span> --}}
                <span class="qd-hero-pill">
                    <i class="bi bi-clock" aria-hidden="true"></i>
                    {{ $today->translatedFormat('l, j F Y') }}
                </span>
            </div>
        </div>

        <div class="qd-hero-actions">
            <a href="{{ route('home') }}" class="qd-btn qd-btn-ghost" target="_blank" rel="noopener">
                <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                Lihat situs
            </a>
            <a href="{{ route('items.create') }}" class="qd-btn qd-btn-solid">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                Tambah Item
            </a>
        </div>
    </section>

    @if(! filled($whatsappNumber))
        <div class="qd-alert" role="status">
            <span class="qd-alert-icon" aria-hidden="true">
                <i class="bi bi-exclamation-triangle"></i>
            </span>
            <div class="qd-alert-copy">
                <strong>Nomor WhatsApp admin belum diatur.</strong>
                <p>Tombol Sewa tidak akan tampil di halaman publik.</p>
            </div>
            <a href="{{ route('settings.edit') }}" class="qd-alert-link">
                Atur sekarang
                <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    @endif

    <section class="qd-stats" aria-label="Statistik katalog">
        @foreach($statCards as $stat)
            <article class="qd-stat is-{{ $stat['tone'] }}">
                <div class="qd-stat-head">
                    <span class="qd-stat-icon" aria-hidden="true">
                        <i class="bi {{ $stat['icon'] }}"></i>
                    </span>
                    <span class="qd-stat-label">{{ $stat['label'] }}</span>
                </div>
                <div class="qd-stat-value-row">
                    <strong class="qd-stat-value">{{ number_format($stat['value'], 0, ',', '.') }}</strong>
                    <span class="qd-stat-badge">{{ $stat['percent'] }}%</span>
                </div>
                <span class="qd-stat-sub">{{ $stat['sub'] }}</span>
                <span class="qd-stat-meter" aria-hidden="true">
                    <span data-bar-width="{{ $stat['percent'] }}%"></span>
                </span>
            </article>
        @endforeach
    </section>

    <div class="qd-grid">
        <section class="qd-card qd-items-card" aria-labelledby="qd-recent-items-title">
            <header class="qd-card-head">
                <div class="qd-card-title">
                    <span class="qd-card-icon is-emerald" aria-hidden="true">
                        <i class="bi bi-bag"></i>
                    </span>
                    <div>
                        <h2 id="qd-recent-items-title">Item terbaru</h2>
                        <p>Baru ditambahkan atau diperbarui.</p>
                    </div>
                </div>
                <a href="{{ route('items.index') }}" class="qd-more">
                    Semua item
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </header>

            <ul class="qd-item-list">
                @forelse($recentItems as $item)
                    <li>
                        <a href="{{ route('items.edit', $item) }}" class="qd-item-row">
                            <img
                                src="{{ $item->image_url }}"
                                @if($item->image_srcset) srcset="{{ $item->image_srcset }}" sizes="52px" @endif
                                alt="{{ $item->name }}"
                                width="52"
                                height="52"
                                class="qd-item-thumb"
                                loading="lazy"
                                decoding="async"
                                data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
                            >
                            <span class="qd-item-main">
                                <strong>{{ $item->name }}</strong>
                                <small>{{ $item->category->cat_name ?? '-' }} &middot; {{ \App\Support\ItemOptions::label($item->item_type) }}</small>
                            </span>
                            <span class="qd-item-price">
                                Rp{{ number_format($item->price, 0, ',', '.') }}
                                @if($item->price_unit)<small>{{ $item->price_unit }}</small>@endif
                            </span>
                            <span class="qd-status {{ $item->is_active ? 'is-on' : 'is-off' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            <i class="bi bi-chevron-right qd-row-arrow" aria-hidden="true"></i>
                        </a>
                    </li>
                @empty
                    <li class="qd-empty">Belum ada item.</li>
                @endforelse
            </ul>
        </section>

        <div class="qd-side">
            <section class="qd-card qd-cat-card" aria-labelledby="qd-cat-title">
                <header class="qd-card-head">
                    <div class="qd-card-title">
                        <span class="qd-card-icon is-sky" aria-hidden="true">
                            <i class="bi bi-grid"></i>
                        </span>
                        <div>
                            <h2 id="qd-cat-title">Sebaran kategori</h2>
                            <p>Jumlah item per kategori.</p>
                        </div>
                    </div>
                    <a href="{{ route('categories.index') }}" class="qd-more">
                        Kelola
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </header>

                <ul class="qd-cat-list">
                    @forelse($categoryBreakdown as $category)
                        <li class="qd-cat-row">
                            <span class="qd-cat-head">
                                <span class="qd-cat-name">
                                    <span class="qd-cat-dot" aria-hidden="true"></span>
                                    {{ $category->cat_name }}
                                </span>
                                <strong>{{ $category->items_count }} item</strong>
                            </span>
                            <span class="qd-cat-bar" aria-hidden="true">
                                <span data-bar-width="{{ $category->items_count > 0 ? max(6, (int) round(($category->items_count / $maxCategoryCount) * 100)) : 0 }}%"></span>
                            </span>
                        </li>
                    @empty
                        <li class="qd-empty">Belum ada kategori.</li>
                    @endforelse
                </ul>
            </section>

            <section class="qd-card qd-bundle-card" aria-labelledby="qd-bundle-title">
                <header class="qd-card-head">
                    <div class="qd-card-title">
                        <span class="qd-card-icon is-amber" aria-hidden="true">
                            <i class="bi bi-box2-heart"></i>
                        </span>
                        <div>
                            <h2 id="qd-bundle-title">Paket terbaru</h2>
                            <p>Paket siap sewa.</p>
                        </div>
                    </div>
                    <a href="{{ route('bundles.index') }}" class="qd-more">
                        Semua paket
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </header>

                <ul class="qd-bundle-list">
                    @forelse($recentBundles as $bundle)
                        <li>
                            <a href="{{ route('bundles.edit', $bundle) }}" class="qd-bundle-row">
                                <span class="qd-bundle-badge" aria-hidden="true">
                                    <i class="bi bi-box2-heart"></i>
                                </span>
                                <span class="qd-bundle-main">
                                    <strong>{{ $bundle->bundle_name }}</strong>
                                    <small>{{ $bundle->bundle_items_count }} komponen</small>
                                </span>
                                <span class="qd-status {{ $bundle->is_active ? 'is-on' : 'is-off' }}">{{ $bundle->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                <i class="bi bi-chevron-right qd-row-arrow" aria-hidden="true"></i>
                            </a>
                        </li>
                    @empty
                        <li class="qd-empty">Belum ada paket.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>
</div>
@endsection
