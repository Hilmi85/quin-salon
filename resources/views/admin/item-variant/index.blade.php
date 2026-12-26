@extends('admin.layouts.master')
@section('title', 'Data Varian Item')

@section('content')

<div class="page-content">
    <x-admin.page-header
        eyebrow="Katalog · Varian"
        title="Data Varian Item"
        description="Kelola ukuran, warna, harga, dan stok untuk item fisik seperti pakaian dan aksesoris."
    >
        <a href="{{ route('items.index') }}" class="btn btn-light border">
            <i class="bi bi-bag" aria-hidden="true"></i>
            Data item
        </a>
        <a href="{{ route('item-variants.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Tambah Varian
        </a>
    </x-admin.page-header>


    <section class="admin-panel" aria-labelledby="variant-list-title">
        <header class="admin-panel__head">
            <div>
                <h2 class="admin-panel__title" id="variant-list-title">Daftar varian</h2>
                <p class="admin-panel__sub">SKU, ukuran, warna, harga, dan ketersediaan stok tiap varian.</p>
            </div>
        </header>

        <div class="admin-panel__body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="status">
                    <i class="bi bi-check-circle me-1" aria-hidden="true"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            <x-admin.table-controls
                :action="route('item-variants.index')"
                :paginator="$variants"
                search-placeholder="SKU, ukuran, warna, atau nama item"
                search-id="variants-search"
                per-page-id="variants-per-page"
                filter-id="variants-filters"
            >
                <div class="admin-table-filter-field">
                    <label for="variants-item" class="form-label">Item</label>
                    <select id="variants-item" name="item_id" class="form-select">
                        <option value="">Semua item</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}" @selected((int) request('item_id') === (int) $item->id)>{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="admin-table-filter-field">
                    <label for="variants-status" class="form-label">Status</label>
                    <select id="variants-status" name="is_active" class="form-select">
                        <option value="">Semua status</option>
                        <option value="1" @selected(request('is_active') === '1')>Aktif</option>
                        <option value="0" @selected(request('is_active') === '0')>Tidak Aktif</option>
                    </select>
                </div>
            </x-admin.table-controls>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 56px;">No</th>
                            <th scope="col">Item</th>
                            <th scope="col">SKU</th>
                            <th scope="col">Ukuran</th>
                            <th scope="col">Warna</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Stok</th>
                            <th scope="col" style="width: 140px;">Status</th>
                            <th scope="col" style="width: 120px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($variants as $index => $variant)
                            <tr>
                                <td class="admin-cell-no">{{ $variants->firstItem() + $index }}</td>
                                <td data-primary>
                                    <span class="admin-cell-name">{{ $variant->item->name ?? '-' }}</span>
                                    <span class="admin-cell-sub">{{ $variant->item->category->cat_name ?? 'Tanpa kategori' }}</span>
                                </td>
                                <td data-label="SKU">
                                    @if($variant->sku_code)
                                        <span class="admin-code">{{ $variant->sku_code }}</span>
                                    @else
                                        <span class="admin-muted">-</span>
                                    @endif
                                </td>
                                <td data-label="Ukuran">
                                    <span class="admin-cell-name">{{ $variant->size ?: '-' }}</span>
                                </td>
                                <td data-label="Warna">
                                    <span class="admin-cell-name">{{ $variant->color ?: '-' }}</span>
                                </td>
                                <td data-label="Harga">
                                    <span class="admin-price">Rp{{ number_format($variant->price, 0, ',', '.') }}</span>
                                </td>
                                <td data-label="Stok">
                                    <span class="admin-state {{ $variant->stock > 0 ? 'is-active' : 'is-warning' }}">
                                        <span class="admin-state__dot" aria-hidden="true"></span>
                                        {{ $variant->stock > 0 ? $variant->stock . ' tersedia' : 'Habis' }}
                                    </span>
                                </td>
                                <td data-label="Status">
                                    <x-admin.active-status
                                        :active="$variant->is_active"
                                        active-description="Tersedia untuk dipilih pelanggan."
                                        inactive-description="Disembunyikan dari publik."
                                    />
                                </td>
                                <td data-label="Aksi" data-actions>
                                    <div class="admin-row-actions">
                                        <a
                                            href="{{ route('item-variants.edit', $variant) }}"
                                            class="admin-icon-btn is-edit"
                                            title="Edit varian {{ $variant->sku_code ?: $variant->item->name ?? '' }}"
                                            aria-label="Edit varian {{ $variant->sku_code ?: $variant->item->name ?? '' }}"
                                        >
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>

                                        <form action="{{ route('item-variants.destroy', $variant) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus varian ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="admin-icon-btn is-delete"
                                                title="Hapus varian"
                                                aria-label="Hapus varian"
                                            >
                                                <i class="bi bi-trash3" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-admin.table-empty colspan="9" message="Belum ada varian item." description="Tambahkan varian untuk mengatur ukuran, warna, harga, dan stok.">
                                <a href="{{ route('item-variants.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                    Tambah varian pertama
                                </a>
                            </x-admin.table-empty>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-admin.table-pagination :paginator="$variants" />
        </div>
    </section>
</div>
@endsection
