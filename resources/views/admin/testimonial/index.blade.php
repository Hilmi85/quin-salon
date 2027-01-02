@extends('admin.layouts.master')
@section('title', 'Data Testimoni')
@section('html-class', 'admin-lock-zoom')
@section('viewport', 'width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no')
@section('main-class', 'admin-main-pin-footer')

@section('content')
<div class="page-content">
    <x-admin.page-header
        eyebrow="Konten | Testimoni"
        title="Data Testimoni Pelanggan"
        description=""
    >
        <a href="{{ route('home') }}#home-testimoni-title" class="btn btn-light border" target="_blank" rel="noopener">
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
            Lihat di beranda
        </a>
        <a href="{{ route('testimonials.create', ['return_to' => request()->fullUrl()]) }}" class="btn btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Tambah Testimoni
        </a>
    </x-admin.page-header>

    <section class="admin-panel" aria-labelledby="testimonial-list-title">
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
                :action="route('testimonials.index')"
                :paginator="$testimonials"
                search-placeholder="Nama, acara, atau isi testimoni"
                search-id="testimonials-search"
                per-page-id="testimonials-per-page"
                filter-id="testimonials-filters"
            >
                <div class="admin-table-filter-field">
                    <label for="testimonials-status" class="form-label">Status</label>
                    <select id="testimonials-status" name="is_active" class="form-select">
                        <option value="">Semua status</option>
                        <option value="1" @selected(request('is_active') === '1')>Aktif</option>
                        <option value="0" @selected(request('is_active') === '0')>Tidak Aktif / Menunggu</option>
                    </select>
                </div>
            </x-admin.table-controls>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th scope="col" class="admin-col-no">No</th>
                            <th scope="col" class="admin-col-thumb">Gambar</th>
                            <th scope="col">Pelanggan</th>
                            <th scope="col">Testimoni</th>
                            <th scope="col">Rating</th>
                            <th scope="col">Urutan</th>
                            <th scope="col" class="admin-col-status-sm">Status</th>
                            <th scope="col" class="admin-col-actions text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($testimonials as $index => $testimonial)
                            <tr>
                                <td class="admin-cell-no" data-label="No">{{ $testimonials->firstItem() + $index }}</td>
                                <td data-thumb data-label="Gambar">
                                    <img
                                        src="{{ $testimonial->image_url }}"
                                        @if($testimonial->image_srcset) srcset="{{ $testimonial->image_srcset }}" sizes="52px" @endif
                                        alt="{{ $testimonial->name }}"
                                        width="52"
                                        height="52"
                                        class="admin-thumb"
                                        loading="lazy"
                                        decoding="async"
                                        data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
                                    >
                                </td>
                                <td data-primary data-label="Pelanggan">
                                    <span class="admin-cell-name">{{ $testimonial->name }}</span>
                                    <span class="admin-cell-sub">{{ $testimonial->event_label ?: 'Tanpa keterangan acara' }}</span>
                                    <span class="admin-cell-sub">{{ $testimonial->created_at_label }}</span>
                                </td>
                                <td data-label="Testimoni">
                                    @if($testimonial->quote)
                                        <span class="admin-cell-name">{{ \Illuminate\Support\Str::limit($testimonial->quote, 90) }}</span>
                                    @else
                                        <span class="admin-cell-sub">Hanya foto galeri</span>
                                    @endif
                                </td>
                                <td data-label="Rating">
                                    <span class="admin-state is-info">
                                        <span class="admin-state__dot" aria-hidden="true"></span>
                                        {{ $testimonial->rating }}/5
                                    </span>
                                </td>
                                <td data-label="Urutan">
                                    <span class="admin-cell-name">{{ $testimonial->sort_order }}</span>
                                </td>
                                <td data-label="Status">
                                    <x-admin.active-status
                                        :active="$testimonial->is_active"
                                        active-description="Tampil di halaman publik."
                                        inactive-description="Disembunyikan dari publik, termasuk kiriman pelanggan yang menunggu persetujuan."
                                    />
                                </td>
                                <td data-label="Aksi" data-actions>
                                    <div class="admin-row-actions">
                                        <a
                                            href="{{ route('testimonials.edit', ['testimonial' => $testimonial, 'return_to' => request()->fullUrl()]) }}"
                                            class="admin-icon-btn is-edit"
                                            title="Edit {{ $testimonial->name }}"
                                            aria-label="Edit {{ $testimonial->name }}"
                                        >
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>

                                        <form action="{{ route('testimonials.destroy', $testimonial) }}" method="POST" data-confirm="Yakin ingin menghapus testimoni ini?">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="return_to" value="{{ request()->fullUrl() }}">
                                            <button
                                                type="submit"
                                                class="admin-icon-btn is-delete"
                                                title="Hapus {{ $testimonial->name }}"
                                                aria-label="Hapus {{ $testimonial->name }}"
                                            >
                                                <i class="bi bi-trash3" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-admin.table-empty colspan="8" message="Belum ada testimoni pelanggan." description="Tambahkan cerita dan foto pelanggan agar tampil di beranda serta halaman testimoni.">
                                <a href="{{ route('testimonials.create', ['return_to' => request()->fullUrl()]) }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                    Tambah testimoni pertama
                                </a>
                            </x-admin.table-empty>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-admin.table-pagination :paginator="$testimonials" />
        </div>
    </section>
</div>
@endsection
