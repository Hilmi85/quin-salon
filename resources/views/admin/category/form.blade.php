@extends('admin.layouts.master')

@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
@php
    $isEdit = $category->exists;
@endphp

<div class="page-content">
    <x-admin.page-header
        eyebrow="Katalog · Kategori"
        :title="$isEdit ? 'Edit Kategori' : 'Tambah Kategori'"
        description="Atur nama, slug, urutan, dan tampilan kategori di navigasi situs."
    >
        <a href="{{ route('categories.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Kembali
        </a>
        <button type="submit" form="category-form" class="btn btn-primary">
            <i class="bi bi-check2-circle" aria-hidden="true"></i>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kategori' }}
        </button>
    </x-admin.page-header>

    <form
        id="category-form"
        class="admin-form-layout"
        action="{{ $isEdit ? route('categories.update', $category) : route('categories.store') }}"
        method="POST"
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

            <section class="admin-form-card" aria-labelledby="category-main-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-card-heading"></i></span>
                    <div>
                        <h2 id="category-main-title">Informasi kategori</h2>
                        <p>Nama dan deskripsi yang dibaca pelanggan saat menjelajahi katalog.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-form-grid">
                        <div class="admin-field">
                            <label for="cat_name" class="form-label">Nama Kategori <span class="admin-field__req">*</span></label>
                            <input
                                type="text"
                                id="cat_name"
                                name="cat_name"
                                class="form-control @error('cat_name') is-invalid @enderror"
                                value="{{ old('cat_name', $category->cat_name) }}"
                                placeholder="Contoh: Pakaian Adat"
                                required
                            >
                            @error('cat_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="slug" class="form-label">Slug</label>
                            <input
                                type="text"
                                id="slug"
                                name="slug"
                                class="form-control @error('slug') is-invalid @enderror"
                                value="{{ old('slug', $category->slug) }}"
                                placeholder="contoh: pakaian-adat"
                            >
                            <span class="admin-field__hint">Kosongkan untuk membuat slug otomatis dari nama kategori.</span>
                            @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field span-2">
                            <label for="description" class="form-label">Deskripsi Singkat</label>
                            <textarea
                                id="description"
                                name="description"
                                rows="3"
                                maxlength="255"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Tuliskan satu atau dua kalimat tentang isi kategori ini."
                            >{{ old('description', $category->description) }}</textarea>
                            <span class="admin-field__hint">Maksimal 255 karakter. Tampil sebagai penjelasan singkat di halaman katalog.</span>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </section>

            <section class="admin-form-card" aria-labelledby="category-order-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-sort-numeric-down"></i></span>
                    <div>
                        <h2 id="category-order-title">Urutan tampil</h2>
                        <p>Menentukan posisi kategori di navigasi dan filter katalog.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-field admin-field--xs">
                        <label for="sort_order" class="form-label">Urutan Tampil</label>
                        <input
                            type="number"
                            id="sort_order"
                            name="sort_order"
                            min="0"
                            max="9999"
                            class="form-control @error('sort_order') is-invalid @enderror"
                            value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                        >
                        <span class="admin-field__hint">Angka kecil tampil lebih dahulu.</span>
                        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </section>
        </div>

        <aside class="admin-form-aside" aria-label="Pengaturan tampilan kategori">
            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-broadcast" aria-hidden="true"></i>
                    Publikasi
                </h2>

                <div class="admin-switch">
                    <span class="admin-switch__copy">
                        <strong>Aktif</strong>
                        <small>Nonaktifkan untuk menyembunyikan kategori tanpa menghapus data.</small>
                    </span>
                    <span class="form-check form-switch">
                        <input type="hidden" name="is_active" value="0">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="is_active"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $category->is_active ?? true))
                        >
                        <label class="admin-switch__label" for="is_active">Aktif</label>
                    </span>
                </div>

                <div class="admin-switch">
                    <span class="admin-switch__copy">
                        <strong>Tampilkan di navbar</strong>
                        <small>Kategori muncul di menu navigasi situs publik.</small>
                    </span>
                    <span class="form-check form-switch">
                        <input type="hidden" name="show_in_navbar" value="0">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="show_in_navbar"
                            name="show_in_navbar"
                            value="1"
                            @checked(old('show_in_navbar', $category->show_in_navbar ?? true))
                        >
                        <label class="admin-switch__label" for="show_in_navbar">Tampilkan di navbar</label>
                    </span>
                </div>
            </section>

            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-lightbulb" aria-hidden="true"></i>
                    Tips singkat
                </h2>

                <ul class="admin-side-list">
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Gunakan nama kategori yang pendek agar rapi di navbar.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Slug dipakai pada alamat halaman, misalnya <code>/katalog?category=pakaian-adat</code>.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Nonaktifkan kategori yang belum siap ditampilkan.</li>
                </ul>
            </section>
        </aside>

        <div class="admin-form-actions">
            <p class="admin-form-actions__note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Perubahan langsung tampil di situs publik setelah disimpan.
            </p>

            <div class="admin-form-actions__buttons">
                <a href="{{ route('categories.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2-circle" aria-hidden="true"></i>
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kategori' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
