@extends('admin.layouts.master')
@section('title', 'Data Item')
@section('html-class', 'admin-lock-zoom')
@section('viewport', 'width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no')

@section('content')
@php
    $typeOptions = $itemTypeOptions ?? [];
@endphp

<div class="page-content">
    <x-admin.page-header
        eyebrow="Katalog | Item"
        title="Data Item"
        description=""
    >
        <a href="{{ route('catalog') }}" class="btn btn-light border" target="_blank" rel="noopener">
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
            Lihat katalog
        </a>
        <a href="{{ route('items.create', ['return_to' => request()->fullUrl()]) }}" class="btn btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Tambah Item
        </a>
    </x-admin.page-header>

    <section class="admin-panel" aria-labelledby="item-list-title">
        {{-- <header class="admin-panel__head">
            <div>
                <h2 class="admin-panel__title" id="item-list-title">Daftar item</h2>
                <p class="admin-panel__sub">Gambar, harga, dan status tiap item terlihat sekilas.</p>
            </div>
        </header> --}}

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
                :action="route('items.index')"
                :paginator="$items"
                search-placeholder="Nama item, kategori, tema, atau deskripsi"
                search-id="items-search"
                per-page-id="items-per-page"
                filter-id="items-filters"
            >
                <div class="admin-table-filter-field">
                    <label for="items-category" class="form-label">Kategori</label>
                    <select id="items-category" name="category_id" class="form-select">
                        <option value="">Semua kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) request('category_id') === (int) $category->id)>
                                {{ $category->cat_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="admin-table-filter-field">
                    <label for="items-type" class="form-label">Jenis</label>
                    <select id="items-type" name="item_type" class="form-select">
                        <option value="">Semua jenis</option>
                        @foreach($typeOptions as $value => $label)
                            <option value="{{ $value }}" @selected(request('item_type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="admin-table-filter-field">
                    <label for="items-status" class="form-label">Status</label>
                    <select id="items-status" name="is_active" class="form-select">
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
                            <th scope="col" class="admin-col-no">No</th>
                            <th scope="col" class="admin-col-thumb">Gambar</th>
                            <th scope="col">Nama item</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Jenis</th>
                            <th scope="col">Harga</th>
                            <th scope="col" class="admin-col-status-sm">Status</th>
                            <th scope="col" class="admin-col-actions-wide text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $index => $item)
                            <tr>
                                <td class="admin-cell-no" data-label="No">{{ $items->firstItem() + $index }}</td>
                                <td data-thumb data-label="Gambar">
                                    <img
                                        src="{{ $item->image_url }}"
                                        @if($item->image_srcset) srcset="{{ $item->image_srcset }}" sizes="52px" @endif
                                        alt="{{ $item->name }}"
                                        width="52"
                                        height="52"
                                        class="admin-thumb"
                                        loading="lazy"
                                        decoding="async"
                                        data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
                                    >
                                </td>
                                <td data-primary data-label="Nama item">
                                    <span class="admin-cell-name">{{ $item->name }}</span>
                                    <span class="admin-cell-sub">Urutan tampil {{ $item->sort_order }}</span>
                                </td>
                                <td data-label="Kategori">
                                    <span class="admin-cell-name">{{ $item->category->cat_name ?? '-' }}</span>
                                    @if($item->adat_category)
                                        <span class="admin-cell-sub">{{ $item->adat_category }}</span>
                                    @endif
                                </td>
                                <td data-label="Jenis">
                                    <span class="admin-cell-name">{{ $item->itemType->name ?? \App\Support\ItemOptions::label($item->item_type) }}</span>
                                    @if($item->gender)
                                        <span class="admin-cell-sub">{{ $item->gender }}</span>
                                    @endif
                                </td>
                                <td data-label="Harga">
                                    <span class="admin-price">
                                        Rp{{ number_format($item->price, 0, ',', '.') }}
                                        @if($item->price_unit)<small>{{ $item->price_unit }}</small>@endif
                                    </span>
                                </td>
                                <td data-label="Status">
                                    <x-admin.active-status
                                        :active="$item->is_active"
                                        active-description="Ditampilkan kepada pelanggan."
                                        inactive-description="Disembunyikan dari pelanggan."
                                    />
                                </td>
                                <td data-label="Aksi" data-actions>
                                    <div class="admin-row-actions">
                                        <a
                                            href="{{ route('items.edit', ['item' => $item, 'return_to' => request()->fullUrl()]) }}"
                                            class="admin-icon-btn is-edit"
                                            title="Edit {{ $item->name }}"
                                            aria-label="Edit {{ $item->name }}"
                                        >
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>

                                        @php
                                            $willActivate = ! (bool) $item->is_active;
                                            $statusAction = $willActivate ? 'Aktifkan' : 'Nonaktifkan';
                                        @endphp

                                        <form action="{{ route('items.updateStatus', $item) }}" method="POST" data-confirm="{{ $statusAction }} item ini?">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="admin-icon-btn {{ $willActivate ? 'is-toggle-off' : 'is-toggle-on' }}"
                                                title="{{ $statusAction }} {{ $item->name }}"
                                                aria-label="{{ $statusAction }} {{ $item->name }}"
                                            >
                                                <i class="bi {{ $willActivate ? 'bi-toggle-off' : 'bi-toggle-on' }}" aria-hidden="true"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('items.destroy', $item) }}" method="POST" data-confirm="Yakin ingin menghapus item ini?">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="return_to" value="{{ request()->fullUrl() }}">
                                            <button
                                                type="submit"
                                                class="admin-icon-btn is-delete"
                                                title="Hapus {{ $item->name }}"
                                                aria-label="Hapus {{ $item->name }}"
                                            >
                                                <i class="bi bi-trash3" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-admin.table-empty colspan="8" message="Belum ada data item.">
                                <a href="{{ route('items.create', ['return_to' => request()->fullUrl()]) }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                    Tambah item pertama
                                </a>
                            </x-admin.table-empty>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-admin.table-pagination :paginator="$items" />
        </div>
    </section>
</div>
@endsection
