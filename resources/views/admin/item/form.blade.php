@extends('admin.layouts.master')

@section('title', $item->exists ? 'Edit Item' : 'Tambah Item')

@section('content')
@php
    $isEdit = $item->exists;
    $currentImage = $item->img ? $item->image_url : null;
@endphp

<div class="page-content">
    <x-admin.page-header
        eyebrow="Katalog · Item"
        :title="$isEdit ? 'Edit Item' : 'Tambah Item'"
        description="Lengkapi informasi item, harga, dan gambar yang tampil di katalog publik."
    >
        <a href="{{ route('items.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Kembali
        </a>
        <button type="submit" form="item-form" class="btn btn-primary">
            <i class="bi bi-check2-circle" aria-hidden="true"></i>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Item' }}
        </button>
    </x-admin.page-header>

    <form
        id="item-form"
        class="admin-form-layout"
        action="{{ $isEdit ? route('items.update', $item) : route('items.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="admin-form-main">
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>{{ session('error') }}
                </div>
            @endif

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

            <section class="admin-form-card" aria-labelledby="item-main-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-card-text"></i></span>
                    <div>
                        <h2 id="item-main-title">Informasi dasar</h2>
                        <p>Nama, kategori, dan jenis item yang dilihat pelanggan.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-form-grid">
                        <div class="admin-field span-2">
                            <label for="name" class="form-label">Nama Item <span class="admin-field__req">*</span></label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $item->name) }}"
                                placeholder="Contoh: Kebaya Jawa Putri"
                                required
                            >
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="category_id" class="form-label">Kategori <span class="admin-field__req">*</span></label>
                            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">Pilih kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected((int) old('category_id', $item->category_id) === (int) $category->id)>
                                        {{ $category->cat_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="item_type" class="form-label">Jenis Item <span class="admin-field__req">*</span></label>
                            <select id="item_type" name="item_type" class="form-select @error('item_type') is-invalid @enderror" required>
                                @foreach($itemTypeOptions as $value => $label)
                                    <option value="{{ $value }}" @selected(old('item_type', $item->item_type) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <span class="admin-field__hint">Pilihan jenis dikelola melalui menu <a href="{{ route('item-types.index') }}">Jenis</a>.</span>
                            @error('item_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="adat_category" class="form-label">Tema / Adat</label>
                            <input
                                type="text"
                                id="adat_category"
                                name="adat_category"
                                list="theme-options"
                                class="form-control @error('adat_category') is-invalid @enderror"
                                value="{{ old('adat_category', $item->adat_category) }}"
                                placeholder="Contoh: Jawa"
                            >
                            <datalist id="theme-options">
                                @foreach($themeOptions as $theme)
                                    <option value="{{ $theme }}"></option>
                                @endforeach
                            </datalist>
                            <span class="admin-field__hint">Tema adat membantu pelanggan menemukan koleksi yang sesuai.</span>
                            @error('adat_category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="gender" class="form-label">Peruntukan</label>
                            <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror">
                                <option value="">Umum</option>
                                @foreach($genderOptions as $gender)
                                    <option value="{{ $gender }}" @selected(old('gender', $item->gender) === $gender)>{{ $gender }}</option>
                                @endforeach
                            </select>
                            @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </section>

            <section class="admin-form-card" aria-labelledby="item-price-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-cash-coin"></i></span>
                    <div>
                        <h2 id="item-price-title">Harga &amp; tampilan</h2>
                        <p>Atur harga sewa dan urutan item pada katalog.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-form-grid">
                        <div class="admin-field">
                            <label for="price" class="form-label">Harga <span class="admin-field__req">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input
                                    type="number"
                                    id="price"
                                    name="price"
                                    min="0"
                                    step="1000"
                                    class="form-control @error('price') is-invalid @enderror"
                                    value="{{ old('price', (float) $item->price) }}"
                                    required
                                >
                            </div>
                            @error('price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="price_unit" class="form-label">Satuan Harga</label>
                            <select id="price_unit" name="price_unit" class="form-select @error('price_unit') is-invalid @enderror">
                                <option value="">Tanpa satuan</option>
                                @foreach($priceUnitOptions as $unit)
                                    <option value="{{ $unit }}" @selected(old('price_unit', $item->price_unit) === $unit)>{{ $unit }}</option>
                                @endforeach
                            </select>
                            <span class="admin-field__hint">Contoh: per hari, per 3 hari, atau per paket.</span>
                            @error('price_unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="sort_order" class="form-label">Urutan Tampil</label>
                            <input
                                type="number"
                                id="sort_order"
                                name="sort_order"
                                min="0"
                                max="9999"
                                class="form-control @error('sort_order') is-invalid @enderror"
                                value="{{ old('sort_order', $item->sort_order ?? 0) }}"
                            >
                            <span class="admin-field__hint">Angka kecil tampil lebih dahulu di katalog.</span>
                            @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </section>

            <section class="admin-form-card" aria-labelledby="item-desc-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-text-paragraph"></i></span>
                    <div>
                        <h2 id="item-desc-title">Deskripsi</h2>
                        <p>Ceritakan bahan, kelengkapan, dan informasi penting lainnya.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-field">
                        <label for="description" class="form-label">Deskripsi / Informasi Kebutuhan</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="6"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Jelaskan bahan, kelengkapan, cocok untuk acara apa, dan informasi penting lainnya."
                        >{{ old('description', $item->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </section>

            <section class="admin-form-card" aria-labelledby="item-image-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-image"></i></span>
                    <div>
                        <h2 id="item-image-title">Gambar item</h2>
                        <p>Gunakan foto yang terang dan jelas agar koleksi tampil maksimal.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-field">
                        <label for="img" class="form-label">Unggah gambar</label>
                        <input
                            type="file"
                            id="img"
                            name="img"
                            accept="image/jpeg,image/png,image/webp"
                            class="form-control @error('img') is-invalid @enderror"
                        >
                        @error('img')<div class="invalid-feedback">{{ $message }}</div>@enderror

                        <div class="admin-upload-hint mt-3">
                            <i class="bi bi-info-circle" aria-hidden="true"></i>
                            <span>Format JPG, PNG, atau WEBP dengan ukuran maksimal 5 MB. Gambar dioptimalkan otomatis setelah diunggah.</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <aside class="admin-form-aside" aria-label="Pengaturan tambahan item">
            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-broadcast" aria-hidden="true"></i>
                    Publikasi
                </h2>

                <div class="admin-switch">
                    <span class="admin-switch__copy">
                        <strong>Tampil di katalog</strong>
                        <small>Nonaktifkan untuk menyembunyikan item tanpa menghapus data.</small>
                    </span>
                    <span class="form-check form-switch">
                        <input type="hidden" name="is_active" value="0">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="is_active"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $item->is_active ?? true))
                        >
                        <label class="admin-switch__label" for="is_active">Aktif dan tampil di katalog</label>
                    </span>
                </div>
            </section>

            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-image" aria-hidden="true"></i>
                    Pratinjau gambar
                </h2>

                <div class="admin-media-preview">
                    <img
                        id="item-image-preview"
                        src="{{ $currentImage ?: asset('img_item_upload/default.jpg') }}"
                        @if($item->image_srcset) srcset="{{ $item->image_srcset }}" sizes="(max-width: 767.98px) 86vw, 320px" @endif
                        alt="Pratinjau gambar {{ $item->name ?: 'item' }}"
                        loading="lazy"
                        decoding="async"
                        onerror="this.onerror=null;this.removeAttribute('srcset');this.removeAttribute('sizes');this.src='{{ asset('img_item_upload/default.jpg') }}';"
                    >
                    <span class="admin-media-preview__tag">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                        Pratinjau
                    </span>
                </div>

                <p class="admin-side-card__note mt-3 mb-0">
                    {{ $currentImage ? 'Gambar saat ini. Unggah gambar baru untuk menggantinya.' : 'Belum ada gambar. Item akan memakai gambar default hingga Anda mengunggah foto.' }}
                </p>
            </section>

            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-lightbulb" aria-hidden="true"></i>
                    Tips singkat
                </h2>

                <ul class="admin-side-list">
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Gunakan nama yang spesifik, misalnya “Kebaya Jawa Putri”.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Harga dan satuan sewa tampil langsung di kartu katalog.</li>
                </ul>
            </section>
        </aside>

        <div class="admin-form-actions">
            <p class="admin-form-actions__note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Perubahan langsung tampil di katalog publik setelah disimpan.
            </p>

            <div class="admin-form-actions__buttons">
                <a href="{{ route('items.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2-circle" aria-hidden="true"></i>
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Item' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('script')
<script>
    (function () {
        const input = document.getElementById('img');
        const preview = document.getElementById('item-image-preview');

        if (!input || !preview) {
            return;
        }

        input.addEventListener('change', function () {
            const file = this.files && this.files[0];

            if (!file || !file.type.startsWith('image/')) {
                return;
            }

            const reader = new FileReader();
            reader.onload = function (event) {
                preview.removeAttribute('srcset');
                preview.removeAttribute('sizes');
                preview.src = event.target.result;
            };
            reader.readAsDataURL(file);
        });
    })();
</script>
@endsection
