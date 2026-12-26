@extends('admin.layouts.master')

@section('title', $itemVariant->exists ? 'Edit Varian Item' : 'Tambah Varian Item')

@section('content')
@php
    $isEdit = $itemVariant->exists;
    $sizeOptions = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL', 'All Size'];
@endphp

<div class="page-content">
    <x-admin.page-header
        eyebrow="Katalog · Varian"
        :title="$isEdit ? 'Edit Varian Item' : 'Tambah Varian Item'"
        description="Atur item induk, ukuran, warna, harga, dan stok untuk varian ini."
    >
        <a href="{{ route('item-variants.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Kembali
        </a>
        <button type="submit" form="variant-form" class="btn btn-primary">
            <i class="bi bi-check2-circle" aria-hidden="true"></i>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Varian' }}
        </button>
    </x-admin.page-header>

    <form
        id="variant-form"
        class="admin-form-layout"
        action="{{ $isEdit ? route('item-variants.update', $itemVariant) : route('item-variants.store') }}"
        method="POST"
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

            <section class="admin-form-card" aria-labelledby="variant-main-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-bag"></i></span>
                    <div>
                        <h2 id="variant-main-title">Item induk</h2>
                        <p>Pilih item yang memiliki varian ini.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-form-grid">
                        <div class="admin-field span-2">
                            <label for="item_id" class="form-label">Item <span class="admin-field__req">*</span></label>
                            <select id="item_id" name="item_id" class="form-select @error('item_id') is-invalid @enderror" required>
                                <option value="">Pilih item</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}" @selected((int) old('item_id', $itemVariant->item_id) === (int) $item->id)>
                                        {{ $item->name }} ({{ $item->category->cat_name ?? '-' }})
                                    </option>
                                @endforeach
                            </select>
                            <span class="admin-field__hint">Hanya item fisik yang dapat memiliki varian ukuran atau warna.</span>
                            @error('item_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </section>

            <section class="admin-form-card" aria-labelledby="variant-detail-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-palette"></i></span>
                    <div>
                        <h2 id="variant-detail-title">Detail varian</h2>
                        <p>Kode SKU, ukuran, dan warna untuk membedakan varian satu dengan lainnya.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-form-grid">
                        <div class="admin-field">
                            <label for="sku_code" class="form-label">Kode SKU</label>
                            <input
                                type="text"
                                id="sku_code"
                                name="sku_code"
                                class="form-control @error('sku_code') is-invalid @enderror"
                                value="{{ old('sku_code', $itemVariant->sku_code) }}"
                                placeholder="Otomatis jika kosong"
                            >
                            <span class="admin-field__hint">Biarkan kosong agar sistem membuat SKU otomatis.</span>
                            @error('sku_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="size" class="form-label">Ukuran</label>
                            <input
                                type="text"
                                id="size"
                                name="size"
                                list="size-options"
                                class="form-control @error('size') is-invalid @enderror"
                                value="{{ old('size', $itemVariant->size) }}"
                                placeholder="Contoh: M"
                            >
                            <datalist id="size-options">
                                @foreach($sizeOptions as $size)
                                    <option value="{{ $size }}"></option>
                                @endforeach
                            </datalist>
                            @error('size')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="color" class="form-label">Warna</label>
                            <input
                                type="text"
                                id="color"
                                name="color"
                                class="form-control @error('color') is-invalid @enderror"
                                value="{{ old('color', $itemVariant->color) }}"
                                placeholder="Contoh: Merah Marun"
                            >
                            @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </section>

            <section class="admin-form-card" aria-labelledby="variant-price-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-cash-coin"></i></span>
                    <div>
                        <h2 id="variant-price-title">Harga &amp; stok</h2>
                        <p>Harga sewa dan jumlah stok yang tersedia untuk varian ini.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-form-grid">
                        <div class="admin-field">
                            <label for="price" class="form-label">Harga Varian <span class="admin-field__req">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input
                                    type="number"
                                    id="price"
                                    name="price"
                                    min="0"
                                    step="1000"
                                    class="form-control @error('price') is-invalid @enderror"
                                    value="{{ old('price', (float) $itemVariant->price) }}"
                                    required
                                >
                            </div>
                            @error('price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="stock" class="form-label">Stok <span class="admin-field__req">*</span></label>
                            <input
                                type="number"
                                id="stock"
                                name="stock"
                                min="0"
                                class="form-control @error('stock') is-invalid @enderror"
                                value="{{ old('stock', $itemVariant->stock ?? 0) }}"
                                required
                            >
                            <span class="admin-field__hint">Isi 0 jika stok sedang habis.</span>
                            @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <aside class="admin-form-aside" aria-label="Pengaturan tambahan varian">
            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-broadcast" aria-hidden="true"></i>
                    Publikasi
                </h2>

                <div class="admin-switch">
                    <span class="admin-switch__copy">
                        <strong>Aktif</strong>
                        <small>Varian aktif dapat dipilih pelanggan saat melakukan sewa.</small>
                    </span>
                    <span class="form-check form-switch">
                        <input type="hidden" name="is_active" value="0">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="is_active"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $itemVariant->is_active ?? true))
                        >
                        <label class="admin-switch__label" for="is_active">Aktif</label>
                    </span>
                </div>
            </section>

            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-lightbulb" aria-hidden="true"></i>
                    Tips singkat
                </h2>

                <ul class="admin-side-list">
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Gunakan ukuran standar seperti S, M, L, atau All Size.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Tuliskan warna dengan jelas, misalnya “Merah Marun”.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Perbarui stok secara berkala agar informasi tetap akurat.</li>
                </ul>
            </section>
        </aside>

        <div class="admin-form-actions">
            <p class="admin-form-actions__note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Perubahan varian langsung tampil di halaman detail item setelah disimpan.
            </p>

            <div class="admin-form-actions__buttons">
                <a href="{{ route('item-variants.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2-circle" aria-hidden="true"></i>
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Varian' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
