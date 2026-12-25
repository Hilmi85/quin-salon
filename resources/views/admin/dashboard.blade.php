@extends('admin.layouts.master')
@section('title', 'Dashboard')

@section('content')
<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3>Dashboard</h3>
            <p class="text-muted mb-0">
                Ringkasan katalog dan informasi persewaan Quin Salon.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('home') }}" class="btn btn-outline-primary" target="_blank" rel="noopener">
                <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Situs
            </a>
            <a href="{{ route('items.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Tambah Item
            </a>
        </div>
    </div>
</div>

<div class="page-content">
    @if(! filled($whatsappNumber))
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Nomor WhatsApp admin belum diatur. Tombol Sewa tidak akan tampil di halaman publik.
            <a href="{{ route('settings.edit') }}" class="alert-link ms-1">Atur sekarang</a>.
        </div>
    @endif

    <section class="section">
        <div class="row g-3">
            @foreach([
                ['label' => 'Kategori Aktif', 'value' => $stats['categories_active'], 'sub' => 'dari ' . $stats['categories_total'] . ' kategori', 'icon' => 'bi-tags-fill', 'color' => 'primary'],
                ['label' => 'Item Aktif', 'value' => $stats['items_active'], 'sub' => 'dari ' . $stats['items_total'] . ' item', 'icon' => 'bi-bag-fill', 'color' => 'success'],
                ['label' => 'Paket Aktif', 'value' => $stats['bundles_active'], 'sub' => 'dari ' . $stats['bundles_total'] . ' paket', 'icon' => 'bi-box2-heart-fill', 'color' => 'info'],
                ['label' => 'Varian & Stok', 'value' => $stats['variants_total'], 'sub' => number_format($stats['variants_stock'], 0, ',', '.') . ' total stok', 'icon' => 'bi-grid-3x3-gap-fill', 'color' => 'warning'],
            ] as $card)
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-start justify-content-between gap-3">
                            <div>
                                <span class="text-muted small d-block mb-1">{{ $card['label'] }}</span>
                                <h3 class="fw-bold mb-1">{{ number_format($card['value'], 0, ',', '.') }}</h3>
                                <small class="text-muted">{{ $card['sub'] }}</small>
                            </div>
                            <span class="btn btn-icon-soft rounded-circle bg-{{ $card['color'] }}-subtle text-{{ $card['color'] }}">
                                <i class="bi {{ $card['icon'] }}"></i>
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="row g-4">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Item Terbaru</h4>
                        <a href="{{ route('items.index') }}" class="btn btn-sm btn-outline-primary">Semua item</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Kategori</th>
                                        <th>Harga</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentItems as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" width="44" height="44" class="rounded object-fit-cover" loading="lazy">
                                                    <div>
                                                        <a href="{{ route('items.edit', $item) }}" class="fw-semibold text-decoration-none">{{ $item->name }}</a>
                                                        <small class="text-muted d-block">{{ \App\Support\ItemOptions::label($item->item_type) }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $item->category->cat_name ?? '-' }}</td>
                                            <td>
                                                Rp{{ number_format($item->price, 0, ',', '.') }}
                                                @if($item->price_unit)<small class="text-muted d-block">{{ $item->price_unit }}</small>@endif
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $item->is_active ? 'success' : 'secondary' }}">
                                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">Belum ada item.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card mb-4">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Sebaran Kategori</h4>
                    </div>
                    <div class="card-body">
                        @forelse($categoryBreakdown as $category)
                            <div class="d-flex justify-content-between align-items-center py-2 {{ $loop->last ? '' : 'border-bottom' }}">
                                <div>
                                    <span class="fw-semibold">{{ $category->cat_name }}</span>
                                    <small class="text-muted d-block">{{ $category->slug }}</small>
                                </div>
                                <span class="badge bg-light text-dark border">{{ $category->items_count }} item</span>
                            </div>
                        @empty
                            <p class="text-muted mb-0">Belum ada kategori.</p>
                        @endforelse
                    </div>
                </div>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Paket Terbaru</h4>
                        <a href="{{ route('bundles.index') }}" class="btn btn-sm btn-outline-primary">Semua paket</a>
                    </div>
                    <div class="card-body">
                        @forelse($recentBundles as $bundle)
                            <div class="d-flex justify-content-between align-items-center py-2 {{ $loop->last ? '' : 'border-bottom' }}">
                                <div>
                                    <a href="{{ route('bundles.edit', $bundle) }}" class="fw-semibold text-decoration-none">{{ $bundle->bundle_name }}</a>
                                    <small class="text-muted d-block">{{ $bundle->bundle_items_count }} komponen</small>
                                </div>
                                <span class="badge bg-{{ $bundle->is_active ? 'success' : 'secondary' }}">
                                    {{ $bundle->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                        @empty
                            <p class="text-muted mb-0">Belum ada paket.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
