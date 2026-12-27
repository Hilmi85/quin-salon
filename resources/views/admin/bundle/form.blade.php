@extends('admin.layouts.master')

@section('title', $bundle->exists ? 'Edit Paket Bundling' : 'Tambah Paket Bundling')

@section('content')
@php
    $isEdit = $bundle->exists;
    $currentImage = $bundle->exists ? $bundle->image_url : null;
@endphp

<div class="page-content">
    <x-admin.page-header
        eyebrow="Katalog · Paket"
        :title="$isEdit ? 'Edit Paket Bundling' : 'Tambah Paket Bundling'"
        description="Susun paket dari beberapa item, lengkapi harga, durasi sewa, dan gambar paket."
    >
        <a href="{{ route('bundles.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Kembali
        </a>
        <button type="submit" form="bundle-form" class="btn btn-primary">
            <i class="bi bi-check2-circle" aria-hidden="true"></i>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Paket' }}
        </button>
    </x-admin.page-header>

    <form
        id="bundle-form"
        class="admin-form-layout"
        action="{{ $isEdit ? route('bundles.update', $bundle) : route('bundles.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="admin-form-main">
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Data belum valid.</strong>
                    <ul class="mb-0 mt-2 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="admin-form-card" aria-labelledby="bundle-main-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-card-text"></i></span>
                    <div>
                        <h2 id="bundle-main-title">Informasi paket</h2>
                        <p>Kode, nama, dan kategori yang tampil pada kartu paket di katalog.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-form-grid">
                        <div class="admin-field">
                            <label for="bundle_code" class="form-label">Kode Paket <span class="admin-field__req">*</span></label>
                            <input
                                type="text"
                                id="bundle_code"
                                name="bundle_code"
                                class="form-control @error('bundle_code') is-invalid @enderror"
                                value="{{ old('bundle_code', $bundle->bundle_code) }}"
                                placeholder="contoh: PAKET_WISUDA"
                                required
                            >
                            <span class="admin-field__hint">Huruf kapital otomatis. Gunakan garis bawah sebagai pemisah.</span>
                            @error('bundle_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="bundle_name" class="form-label">Nama Paket <span class="admin-field__req">*</span></label>
                            <input
                                type="text"
                                id="bundle_name"
                                name="bundle_name"
                                class="form-control @error('bundle_name') is-invalid @enderror"
                                value="{{ old('bundle_name', $bundle->bundle_name) }}"
                                placeholder="Contoh: Paket Pengantin Jawa Lengkap"
                                required
                            >
                            @error('bundle_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="package_category" class="form-label">Kategori Paket</label>
                            <input
                                type="text"
                                id="package_category"
                                name="package_category"
                                class="form-control @error('package_category') is-invalid @enderror"
                                value="{{ old('package_category', $bundle->package_category) }}"
                                placeholder="Contoh: Pernikahan"
                            >
                            @error('package_category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="rental_duration_days" class="form-label">Durasi Sewa (hari)</label>
                            <input
                                type="number"
                                id="rental_duration_days"
                                name="rental_duration_days"
                                min="1"
                                max="365"
                                class="form-control @error('rental_duration_days') is-invalid @enderror"
                                value="{{ old('rental_duration_days', $bundle->rental_duration_days) }}"
                                placeholder="Contoh: 3"
                            >
                            @error('rental_duration_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field span-2">
                            <label for="description" class="form-label">Deskripsi Paket</label>
                            <textarea
                                id="description"
                                name="description"
                                rows="4"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Jelaskan keunggulan paket ini, misalnya kelengkapan aksesoris dan rias."
                            >{{ old('description', $bundle->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </section>

            <section class="admin-form-card" aria-labelledby="bundle-price-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-cash-coin"></i></span>
                    <div>
                        <h2 id="bundle-price-title">Harga paket</h2>
                        <p>Harga sewa keseluruhan paket, terpisah dari harga item satuan.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-field admin-field--narrow">
                        <label for="price" class="form-label">Harga Paket <span class="admin-field__req">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input
                                type="number"
                                id="price"
                                name="price"
                                min="0"
                                step="1000"
                                class="form-control @error('price') is-invalid @enderror"
                                value="{{ old('price', (float) $bundle->price) }}"
                                required
                            >
                        </div>
                        @error('price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>
            </section>

            <section class="admin-form-card" aria-labelledby="bundle-items-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-list-check"></i></span>
                    <div>
                        <h2 id="bundle-items-title">Isi paket</h2>
                        <p>Pilih item yang termasuk dalam paket, lalu tentukan jumlahnya.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    @error('bundle_items')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror
                    @error('bundle_items.*')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror

                    <div class="admin-pick__toolbar">
                        <div class="admin-pick__search">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <input
                                type="search"
                                id="bundle-item-search"
                                class="form-control"
                                placeholder="Cari nama atau kategori item"
                                autocomplete="off"
                            >
                        </div>

                        <span class="admin-pick__count">
                            <i class="bi bi-check2-square" aria-hidden="true"></i>
                            <strong id="bundle-selected-count">{{ count($selectedItems) }}</strong> item dipilih
                        </span>
                    </div>

                    <div class="admin-pick__list">
                        <div class="admin-pick__head" aria-hidden="true">
                            <span></span>
                            <span>Item</span>
                            <span>Kategori</span>
                            <span>Harga</span>
                            <span>Jumlah</span>
                        </div>

                        @forelse($items as $item)
                            @php
                                $isSelected = in_array($item->id, $selectedItems, true);
                                $quantity = (int) ($selectedQuantities[$item->id] ?? 1);
                            @endphp
                            <div
                                class="admin-pick__row {{ $isSelected ? 'is-selected' : '' }}"
                                data-bundle-row
                                data-search-text="{{ strtolower($item->name . ' ' . ($item->category->cat_name ?? '')) }}"
                            >
                                <span class="form-check">
                                    <input
                                        type="checkbox"
                                        class="form-check-input"
                                        id="bundle-item-{{ $item->id }}"
                                        name="bundle_items[]"
                                        value="{{ $item->id }}"
                                        @checked($isSelected)
                                    >
                                </span>

                                <label for="bundle-item-{{ $item->id }}" class="admin-pick__item">
                                    <img
                                        src="{{ $item->image_url }}"
                                        @if($item->image_srcset) srcset="{{ $item->image_srcset }}" sizes="42px" @endif
                                        alt=""
                                        width="42"
                                        height="42"
                                        loading="lazy"
                                        decoding="async"
                                        onerror="this.onerror=null;this.removeAttribute('srcset');this.removeAttribute('sizes');this.src='{{ asset('img_item_upload/default.jpg') }}';"
                                    >
                                    <span>
                                        <strong>{{ $item->name }}</strong>
                                        <small>{{ $item->is_active ? 'Aktif' : 'Nonaktif' }} &middot; urutan {{ $item->sort_order }}</small>
                                    </span>
                                </label>

                                <span class="admin-pick__meta">{{ $item->category->cat_name ?? '-' }}</span>
                                <span class="admin-pick__meta admin-pick__price">Rp{{ number_format($item->price, 0, ',', '.') }}</span>

                                <input
                                    type="number"
                                    name="item_quantities[{{ $item->id }}]"
                                    min="1"
                                    max="999"
                                    class="form-control admin-pick__qty"
                                    value="{{ max(1, $quantity) }}"
                                    aria-label="Jumlah {{ $item->name }}"
                                >
                            </div>
                        @empty
                            <p class="admin-pick__empty mb-0">Belum ada item aktif untuk dipilih. Tambahkan item terlebih dahulu.</p>
                        @endforelse

                        <p class="admin-pick__empty mb-0 d-none" id="bundle-pick-no-result">Tidak ada item yang cocok dengan pencarian.</p>
                    </div>
                </div>
            </section>
        </div>

        <aside class="admin-form-aside" aria-label="Pengaturan tambahan paket">
            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-broadcast" aria-hidden="true"></i>
                    Publikasi
                </h2>

                <div class="admin-switch">
                    <span class="admin-switch__copy">
                        <strong>Tampil di katalog</strong>
                        <small>Nonaktifkan untuk menyembunyikan paket tanpa menghapus data.</small>
                    </span>
                    <span class="form-check form-switch">
                        <input type="hidden" name="is_active" value="0">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="is_active"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $bundle->is_active ?? true))
                        >
                        <label class="admin-switch__label" for="is_active">Aktif dan tampil di katalog</label>
                    </span>
                </div>
            </section>

            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-image" aria-hidden="true"></i>
                    Gambar paket
                </h2>

                <div class="admin-media-preview">
                    <img
                        id="bundle-image-preview"
                        src="{{ $currentImage ?: asset('img_item_upload/default.jpg') }}"
                        @if($bundle->image_srcset) srcset="{{ $bundle->image_srcset }}" sizes="(max-width: 767.98px) 86vw, 320px" @endif
                        alt="Pratinjau gambar {{ $bundle->bundle_name ?: 'paket' }}"
                        loading="lazy"
                        decoding="async"
                        onerror="this.onerror=null;this.removeAttribute('srcset');this.removeAttribute('sizes');this.src='{{ asset('img_item_upload/default.jpg') }}';"
                    >
                    <span class="admin-media-preview__tag">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                        Pratinjau
                    </span>
                </div>

                <div class="admin-field mt-3">
                    <label for="image" class="form-label">Unggah gambar</label>
                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                        class="form-control @error('image') is-invalid @enderror"
                    >
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="admin-upload-hint mt-3">
                    <i class="bi bi-info-circle" aria-hidden="true"></i>
                    <span>Format JPG, PNG, atau WEBP maksimal 5 MB. Biarkan kosong untuk mempertahankan gambar saat ini.</span>
                </div>
            </section>

            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-lightbulb" aria-hidden="true"></i>
                    Tips singkat
                </h2>

                <ul class="admin-side-list">
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Pilih item yang saling melengkapi agar paket terasa bernilai.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Harga paket sebaiknya lebih hemat dibanding membeli satuan.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Gunakan foto paket yang menampilkan keseluruhan koleksi.</li>
                </ul>
            </section>
        </aside>

        <div class="admin-form-actions">
            <p class="admin-form-actions__note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Paket aktif langsung tampil di katalog publik setelah disimpan.
            </p>

            <div class="admin-form-actions__buttons">
                <a href="{{ route('bundles.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2-circle" aria-hidden="true"></i>
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Paket' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('script')
<script>
    (function () {
        const search = document.getElementById('bundle-item-search');
        const rows = Array.from(document.querySelectorAll('[data-bundle-row]'));
        const selectedCount = document.getElementById('bundle-selected-count');
        const noResult = document.getElementById('bundle-pick-no-result');
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('bundle-image-preview');

        function syncRow(row) {
            const checkbox = row.querySelector('input[type="checkbox"]');
            row.classList.toggle('is-selected', !!checkbox && checkbox.checked);
        }

        function syncCount() {
            if (!selectedCount) {
                return;
            }

            const total = rows.filter(function (row) {
                const checkbox = row.querySelector('input[type="checkbox"]');
                return checkbox && checkbox.checked;
            }).length;

            selectedCount.textContent = total;
        }

        rows.forEach(function (row) {
            const checkbox = row.querySelector('input[type="checkbox"]');

            if (!checkbox) {
                return;
            }

            checkbox.addEventListener('change', function () {
                syncRow(row);
                syncCount();
            });

            row.addEventListener('click', function (event) {
                if (event.target === checkbox || event.target.closest('label')) {
                    return;
                }

                if (event.target.closest('input[type="number"]')) {
                    return;
                }

                checkbox.checked = !checkbox.checked;
                syncRow(row);
                syncCount();
            });
        });

        syncCount();

        if (search) {
            search.addEventListener('input', function () {
                const keyword = this.value.trim().toLowerCase();
                let visible = 0;

                rows.forEach(function (row) {
                    const match = !keyword || (row.dataset.searchText || '').includes(keyword);
                    row.classList.toggle('is-hidden', !match);

                    if (match) {
                        visible += 1;
                    }
                });

                if (noResult) {
                    noResult.classList.toggle('d-none', visible > 0 || rows.length === 0);
                }
            });
        }

        if (imageInput && imagePreview) {
            imageInput.addEventListener('change', function () {
                const file = this.files && this.files[0];

                if (!file || !file.type.startsWith('image/')) {
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (event) {
                    imagePreview.removeAttribute('srcset');
                    imagePreview.removeAttribute('sizes');
                    imagePreview.src = event.target.result;
                };
                reader.readAsDataURL(file);
            });
        }
    })();
</script>
@endsection
