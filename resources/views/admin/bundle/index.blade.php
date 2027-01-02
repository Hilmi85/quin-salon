@extends('admin.layouts.master')
@section('title', 'Data Paket Bundling')
@section('html-class', 'admin-lock-zoom')
@section('viewport', 'width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no')
@section('main-class', 'admin-main-pin-footer')

@section('content')

<div class="page-content">
    <x-admin.page-header
        eyebrow="Katalog | Paket"
        title="Data Paket Bundling"
        description=""
    >
        <a href="{{ route('catalog') }}" class="btn btn-light border" target="_blank" rel="noopener">
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
            Lihat katalog
        </a>
        <a href="{{ route('bundles.create', ['return_to' => request()->fullUrl()]) }}" class="btn btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Tambah Paket
        </a>
    </x-admin.page-header>


    <section class="admin-panel" aria-labelledby="bundle-list-title">
        {{-- <header class="admin-panel__head">
            <div>
                <h2 class="admin-panel__title" id="bundle-list-title">Daftar paket</h2>
                <p class="admin-panel__sub">Gambar, isi, harga, dan durasi sewa tiap paket.</p>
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
                :action="route('bundles.index')"
                :paginator="$bundles"
                search-placeholder="Kode, nama, kategori, atau deskripsi"
                search-id="bundles-search"
                per-page-id="bundles-per-page"
                filter-id="bundles-filters"
            >
                <div class="admin-table-filter-field">
                    <label for="bundles-status" class="form-label">Status</label>
                    <select id="bundles-status" name="is_active" class="form-select">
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
                            <th scope="col">Paket</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Isi</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Durasi</th>
                            <th scope="col" class="admin-col-status-sm">Status</th>
                            <th scope="col" class="admin-col-actions text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bundles as $index => $bundle)
                            <tr>
                                <td class="admin-cell-no" data-label="No">{{ $bundles->firstItem() + $index }}</td>
                                <td data-thumb data-label="Gambar">
                                    <img
                                        src="{{ $bundle->image_url }}"
                                        @if($bundle->image_srcset) srcset="{{ $bundle->image_srcset }}" sizes="52px" @endif
                                        alt="{{ $bundle->bundle_name }}"
                                        width="52"
                                        height="52"
                                        class="admin-thumb"
                                        loading="lazy"
                                        decoding="async"
                                        data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
                                    >
                                </td>
                                <td data-primary data-label="Paket">
                                    <span class="admin-cell-name">{{ $bundle->bundle_name }}</span>
                                    <span class="admin-cell-sub"><span class="admin-code">{{ $bundle->bundle_code }}</span></span>
                                </td>
                                <td data-label="Kategori">
                                    <span class="admin-cell-name">{{ $bundle->package_category ?: '-' }}</span>
                                </td>
                                <td data-label="Isi">
                                    <span class="admin-state is-info">
                                        <span class="admin-state__dot" aria-hidden="true"></span>
                                        {{ $bundle->bundle_items_count }} item
                                    </span>
                                    @if($bundle->bundleItems->take(2)->isNotEmpty())
                                        <span class="admin-cell-sub">{{ $bundle->bundleItems->take(2)->map(fn ($bi) => $bi->item?->name)->filter()->implode(', ') }}</span>
                                    @endif
                                </td>
                                <td data-label="Harga">
                                    <span class="admin-price">Rp{{ number_format($bundle->price, 0, ',', '.') }}</span>
                                </td>
                                <td data-label="Durasi">
                                    <span class="admin-cell-name">{{ $bundle->rental_duration_days ? $bundle->rental_duration_days . ' hari' : '-' }}</span>
                                </td>
                                <td data-label="Status">
                                    <x-admin.active-status
                                        :active="$bundle->is_active"
                                        active-description="Tampil di halaman publik."
                                        inactive-description="Disembunyikan dari publik."
                                    />
                                </td>
                                <td data-label="Aksi" data-actions>
                                    <div class="admin-row-actions">
                                        <a
                                            href="{{ route('bundles.edit', ['bundle' => $bundle, 'return_to' => request()->fullUrl()]) }}"
                                            class="admin-icon-btn is-edit"
                                            title="Edit {{ $bundle->bundle_name }}"
                                            aria-label="Edit {{ $bundle->bundle_name }}"
                                        >
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>

                                        <form action="{{ route('bundles.destroy', $bundle) }}" method="POST" data-confirm="Yakin ingin menghapus paket ini?">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="return_to" value="{{ request()->fullUrl() }}">
                                            <button
                                                type="submit"
                                                class="admin-icon-btn is-delete"
                                                title="Hapus {{ $bundle->bundle_name }}"
                                                aria-label="Hapus {{ $bundle->bundle_name }}"
                                            >
                                                <i class="bi bi-trash3" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-admin.table-empty colspan="9" message="Belum ada paket bundling." description="Buat paket berisi beberapa item untuk memudahkan pelanggan menyewa sekaligus.">
                                <a href="{{ route('bundles.create', ['return_to' => request()->fullUrl()]) }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                    Tambah paket pertama
                                </a>
                            </x-admin.table-empty>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-admin.table-pagination :paginator="$bundles" />
        </div>
    </section>
</div>
@endsection
