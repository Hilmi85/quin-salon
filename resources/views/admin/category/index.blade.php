@extends('admin.layouts.master')
@section('title', 'Kategori')
@section('html-class', 'admin-lock-zoom')
@section('viewport', 'width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no')
@section('main-class', 'admin-main-pin-footer')

@section('content')
<div class="page-content">
    <x-admin.page-header
        eyebrow="Katalog · Kategori"
        title="Data Kategori"
        description="Kategori menentukan menu navigasi dan pengelompokan katalog seperti pakaian adat, karnaval, pernikahan, aksesoris, dan jasa."
    >
        <a href="{{ route('catalog') }}" class="btn btn-light border" target="_blank" rel="noopener">
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
            Lihat katalog
        </a>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Tambah Kategori
        </a>
    </x-admin.page-header>

    <section class="admin-panel" aria-labelledby="category-list-title">
        <header class="admin-panel__head">
            <div>
                <h2 class="admin-panel__title" id="category-list-title">Daftar kategori</h2>
                <p class="admin-panel__sub">Urutan, jumlah item, dan tampilan navigasi tiap kategori.</p>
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
                :action="route('categories.index')"
                :paginator="$categories"
                search-placeholder="Nama, slug, atau deskripsi"
                search-id="categories-search"
                per-page-id="categories-per-page"
                filter-id="categories-filters"
            >
                <div class="admin-table-filter-field">
                    <label for="categories-status" class="form-label">Status</label>
                    <select id="categories-status" name="is_active" class="form-select">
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
                            <th scope="col">Nama kategori</th>
                            <th scope="col">Slug</th>
                            <th scope="col">Item</th>
                            <th scope="col">Navbar</th>
                            <th scope="col" class="admin-col-status-lg">Status</th>
                            <th scope="col" class="admin-col-actions text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="admin-cell-no" data-label="Urutan">
                                    <span class="admin-code">{{ $category->sort_order }}</span>
                                </td>
                                <td data-primary data-label="Nama kategori">
                                    <span class="admin-cell-name">{{ $category->cat_name }}</span>
                                    @if($category->description)
                                        <span class="admin-cell-sub">{{ \Illuminate\Support\Str::limit($category->description, 70) }}</span>
                                    @endif
                                </td>
                                <td data-label="Slug"><span class="admin-code">{{ $category->slug }}</span></td>
                                <td data-label="Item">
                                    <span class="admin-cell-name">{{ $category->items_count }}</span>
                                    <span class="admin-cell-sub">item terdaftar</span>
                                </td>
                                <td data-label="Navbar">
                                    <span class="admin-state {{ $category->show_in_navbar ? 'is-info' : 'is-inactive' }}">
                                        <span class="admin-state__dot" aria-hidden="true"></span>
                                        {{ $category->show_in_navbar ? 'Tampil' : 'Tidak' }}
                                    </span>
                                </td>
                                <td data-label="Status">
                                    <x-admin.active-status
                                        :active="$category->is_active"
                                        active-description="Ditampilkan di situs."
                                        inactive-description="Disembunyikan dari situs."
                                    />
                                </td>
                                <td data-label="Aksi" data-actions>
                                    <div class="admin-row-actions">
                                        <a
                                            href="{{ route('categories.edit', $category) }}"
                                            class="admin-icon-btn is-edit"
                                            title="Edit {{ $category->cat_name }}"
                                            aria-label="Edit {{ $category->cat_name }}"
                                        >
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>

                                        <form action="{{ route('categories.destroy', $category) }}" method="POST" data-confirm="Yakin ingin menghapus kategori ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="admin-icon-btn is-delete"
                                                title="Hapus {{ $category->cat_name }}"
                                                aria-label="Hapus {{ $category->cat_name }}"
                                            >
                                                <i class="bi bi-trash3" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-admin.table-empty colspan="7" message="Belum ada data kategori.">
                                <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                    Tambah kategori pertama
                                </a>
                            </x-admin.table-empty>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-admin.table-pagination :paginator="$categories" />
        </div>
    </section>
</div>
@endsection
