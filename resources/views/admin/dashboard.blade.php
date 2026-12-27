@extends('admin.layouts.master')
@section('title', 'Dashboard')

@section('content')
<div class="page-content">
    <x-admin.page-header
        eyebrow="Ikhtisar katalog"
        title="Dashboard"
        description="Ringkasan katalog dan informasi persewaan Quin Salon."
    >
        <a href="{{ route('home') }}" class="btn btn-light border" target="_blank" rel="noopener">
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
            Lihat situs
        </a>
        <a href="{{ route('items.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Tambah Item
        </a>
    </x-admin.page-header>

    @if(! filled($whatsappNumber))
        <div class="alert alert-warning mb-4">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Nomor WhatsApp admin belum diatur. Tombol Sewa tidak akan tampil di halaman publik.
            <a href="{{ route('settings.edit') }}" class="alert-link ms-1">Atur sekarang</a>.
        </div>
    @endif

    <section class="dash-stats" aria-label="Statistik katalog">
        @foreach([
            ['label' => 'Kategori aktif', 'value' => $stats['categories_active'], 'sub' => 'dari ' . $stats['categories_total'] . ' kategori'],
            ['label' => 'Item aktif', 'value' => $stats['items_active'], 'sub' => 'dari ' . $stats['items_total'] . ' item'],
            ['label' => 'Paket aktif', 'value' => $stats['bundles_active'], 'sub' => 'dari ' . $stats['bundles_total'] . ' paket'],
        ] as $stat)
            <div class="dash-stat">
                <span class="dash-stat-label">{{ $stat['label'] }}</span>
                <strong class="dash-stat-value">{{ number_format($stat['value'], 0, ',', '.') }}</strong>
                <span class="dash-stat-sub">{{ $stat['sub'] }}</span>
            </div>
        @endforeach
    </section>

    <div class="dash-grid">
        <section class="dash-block">
            <header class="dash-block-head">
                <div>
                    <h2>Item terbaru</h2>
                    <p>Baru ditambahkan atau diperbarui.</p>
                </div>
                <a href="{{ route('items.index') }}" class="dash-more">
                    Semua item <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </header>

            <ul class="dash-list">
                @forelse($recentItems as $item)
                    <li>
                        <a href="{{ route('items.edit', $item) }}" class="dash-row">
                            <img src="{{ $item->image_url }}" @if($item->image_srcset) srcset="{{ $item->image_srcset }}" sizes="48px" @endif alt="{{ $item->name }}" width="48" height="48" class="dash-row-thumb" loading="lazy" decoding="async" onerror="this.onerror=null;this.removeAttribute('srcset');this.removeAttribute('sizes');this.src='{{ asset('img_item_upload/default.jpg') }}';">
                            <span class="dash-row-main">
                                <strong>{{ $item->name }}</strong>
                                <small>{{ $item->category->cat_name ?? '-' }} &middot; {{ \App\Support\ItemOptions::label($item->item_type) }}</small>
                            </span>
                            <span class="dash-row-price">
                                Rp{{ number_format($item->price, 0, ',', '.') }}
                                @if($item->price_unit)<small>{{ $item->price_unit }}</small>@endif
                            </span>
                            <span class="dash-status {{ $item->is_active ? 'is-on' : 'is-off' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            <i class="bi bi-chevron-right dash-row-arrow" aria-hidden="true"></i>
                        </a>
                    </li>
                @empty
                    <li class="dash-empty">Belum ada item.</li>
                @endforelse
            </ul>
        </section>

        <div class="dash-side">
            <section class="dash-block">
                <header class="dash-block-head">
                    <div>
                        <h2>Sebaran kategori</h2>
                    </div>
                    <a href="{{ route('categories.index') }}" class="dash-more">
                        Kelola <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </header>

                @php $maxCategoryCount = max(1, (int) ($categoryBreakdown->max('items_count') ?? 0)); @endphp
                <ul class="dash-bars">
                    @forelse($categoryBreakdown as $category)
                        <li class="dash-bar-row">
                            <span class="dash-bar-top">
                                <span>{{ $category->cat_name }}</span>
                                <strong>{{ $category->items_count }} item</strong>
                            </span>
                            <span class="dash-bar" aria-hidden="true">
                                <span style="width: {{ max(6, (int) round(($category->items_count / $maxCategoryCount) * 100)) }}%"></span>
                            </span>
                        </li>
                    @empty
                        <li class="dash-empty">Belum ada kategori.</li>
                    @endforelse
                </ul>
            </section>

            <section class="dash-block">
                <header class="dash-block-head">
                    <div>
                        <h2>Paket terbaru</h2>
                    </div>
                    <a href="{{ route('bundles.index') }}" class="dash-more">
                        Semua paket <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </header>

                <ul class="dash-list">
                    @forelse($recentBundles as $bundle)
                        <li>
                            <a href="{{ route('bundles.edit', $bundle) }}" class="dash-row dash-row-compact">
                                <span class="dash-row-main">
                                    <strong>{{ $bundle->bundle_name }}</strong>
                                    <small>{{ $bundle->bundle_items_count }} komponen</small>
                                </span>
                                <span class="dash-status {{ $bundle->is_active ? 'is-on' : 'is-off' }}">{{ $bundle->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                <i class="bi bi-chevron-right dash-row-arrow" aria-hidden="true"></i>
                            </a>
                        </li>
                    @empty
                        <li class="dash-empty">Belum ada paket.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>
</div>
@endsection
