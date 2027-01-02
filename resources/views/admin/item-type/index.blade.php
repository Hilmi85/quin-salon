@extends('admin.layouts.master')
@section('title', 'Jenis')
@section('html-class', 'admin-lock-zoom')
@section('viewport', 'width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no')
@section('main-class', 'admin-main-pin-footer')

@section('content')
<div class="page-content">
    <x-admin.page-header
        eyebrow="Katalog | Jenis"
        title="Data Jenis"
        description=""
    >
        <a href="{{ route('items.index') }}" class="btn btn-light border">
            <i class="bi bi-bag" aria-hidden="true"></i>
            Lihat item
        </a>
        <a href="{{ route('item-types.create', ['return_to' => request()->fullUrl()]) }}" class="btn btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Tambah Jenis
        </a>
    </x-admin.page-header>

    <section class="admin-panel" aria-labelledby="item-type-list-title">
        {{-- <header class="admin-panel__head">
            <div>
                <h2 class="admin-panel__title" id="item-type-list-title">Daftar jenis</h2>
                <p class="admin-panel__sub">Urutan, jumlah item, dan status tiap jenis item.</p>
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
                :action="route('item-types.index')"
                :paginator="$itemTypes"
                search-placeholder="Nama, slug, atau deskripsi"
                search-id="item-types-search"
                per-page-id="item-types-per-page"
                filter-id="item-types-filters"
            >
                <div class="admin-table-filter-field">
                    <label for="item-types-status" class="form-label">Status</label>
                    <select id="item-types-status" name="is_active" class="form-select">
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
                            <th scope="col" class="admin-col-order">Urutan</th>
                            <th scope="col">Nama jenis</th>
                            <th scope="col">Slug</th>
                            <th scope="col">Item</th>
                            <th scope="col" class="admin-col-status-lg">Status</th>
                            <th scope="col" class="admin-col-actions text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($itemTypes as $itemType)
                            <tr>
                                <td class="admin-cell-no" data-label="Urutan">
                                    <span class="admin-code">{{ $itemType->sort_order }}</span>
                                </td>
                                <td data-primary data-label="Nama jenis">
                                    <span class="admin-cell-name">{{ $itemType->name }}</span>
                                    @if($itemType->description)
                                        <span class="admin-cell-sub">{{ \Illuminate\Support\Str::limit($itemType->description, 70) }}</span>
                                    @endif
                                </td>
                                <td data-label="Slug"><span class="admin-code">{{ $itemType->slug }}</span></td>
                                <td data-label="Item">
                                    <span class="admin-cell-name">{{ $itemType->items_count }}</span>
                                    <span class="admin-cell-sub">item terdaftar</span>
                                </td>
                                <td data-label="Status">
                                    <x-admin.active-status
                                        :active="$itemType->is_active"
                                        active-description="Tersedia pada formulir item."
                                        inactive-description="Tidak ditawarkan untuk item baru."
                                    />
                                </td>
                                <td data-label="Aksi" data-actions>
                                    <div class="admin-row-actions">
                                        <a
                                            href="{{ route('item-types.edit', ['itemType' => $itemType, 'return_to' => request()->fullUrl()]) }}"
                                            class="admin-icon-btn is-edit"
                                            title="Edit {{ $itemType->name }}"
                                            aria-label="Edit {{ $itemType->name }}"
                                        >
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>

                                        <form action="{{ route('item-types.destroy', $itemType) }}" method="POST" data-confirm="Yakin ingin menghapus jenis ini?">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="return_to" value="{{ request()->fullUrl() }}">
                                            <button
                                                type="submit"
                                                class="admin-icon-btn is-delete"
                                                title="Hapus {{ $itemType->name }}"
                                                aria-label="Hapus {{ $itemType->name }}"
                                            >
                                                <i class="bi bi-trash3" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-admin.table-empty colspan="6" message="Belum ada data jenis.">
                                <a href="{{ route('item-types.create', ['return_to' => request()->fullUrl()]) }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                    Tambah jenis pertama
                                </a>
                            </x-admin.table-empty>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-admin.table-pagination :paginator="$itemTypes" />
        </div>
    </section>
</div>
@endsection
