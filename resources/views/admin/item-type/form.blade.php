@extends('admin.layouts.master')

@section('title', $itemType->exists ? 'Edit Jenis' : 'Tambah Jenis')

@section('content')
@php
    $isEdit = $itemType->exists;
    $returnUrl = \App\Support\AdminTable::returnUrl(request(), route('item-types.index'), 'item-types');
@endphp

<div class="page-content">
    <x-admin.page-header
        eyebrow="Katalog | Jenis"
        :title="$isEdit ? 'Edit Jenis' : 'Tambah Jenis'"
        description=""
    >
        <a href="{{ $returnUrl }}" class="btn btn-light border">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Kembali
        </a>
        {{-- <button type="submit" form="item-type-form" class="btn btn-primary">
            <i class="bi bi-check2-circle" aria-hidden="true"></i>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jenis' }}
        </button> --}}
    </x-admin.page-header>

    <form
        id="item-type-form"
        class="admin-form-layout"
        action="{{ $isEdit ? route('item-types.update', $itemType) : route('item-types.store') }}"
        method="POST"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif
        <x-admin.return-to :fallback="route('item-types.index')" table-key="item-types" />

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

            <section class="admin-form-card" aria-labelledby="item-type-main-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-collection"></i></span>
                    <div>
                        <h2 id="item-type-main-title">Informasi jenis</h2>
                        <p>Nama jenis akan tampil pada pilihan jenis item di formulir item.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-form-grid">
                        <div class="admin-field">
                            <label for="name" class="form-label">Nama Jenis <span class="admin-field__req">*</span></label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $itemType->name) }}"
                                placeholder="Contoh: Serum Wajah"
                                required
                            >
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="slug" class="form-label">Slug</label>
                            <input
                                type="text"
                                id="slug"
                                name="slug"
                                class="form-control @error('slug') is-invalid @enderror"
                                value="{{ old('slug', $itemType->slug) }}"
                                placeholder="contoh: serum-wajah"
                            >
                            <span class="admin-field__hint">Kosongkan untuk membuat slug otomatis dari nama jenis.</span>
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
                                placeholder="Tuliskan satu atau dua kalimat tentang jenis item ini."
                            >{{ old('description', $itemType->description) }}</textarea>
                            <span class="admin-field__hint">Maksimal 255 karakter. Berguna sebagai catatan internal dan konteks jenis.</span>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </section>

            <section class="admin-form-card" aria-labelledby="item-type-order-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-sort-numeric-down"></i></span>
                    <div>
                        <h2 id="item-type-order-title">Urutan tampil</h2>
                        <p>Menentukan posisi jenis pada daftar pilihan formulir item.</p>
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
                            value="{{ old('sort_order', $itemType->sort_order ?? 0) }}"
                        >
                        <span class="admin-field__hint">Angka kecil tampil lebih dahulu.</span>
                        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </section>
        </div>

        <aside class="admin-form-aside" aria-label="Pengaturan jenis">
            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-broadcast" aria-hidden="true"></i>
                    Publikasi
                </h2>

                <div class="admin-switch">
                    <span class="admin-switch__copy">
                        <strong>Aktif</strong>
                        <small>Nonaktifkan agar jenis tidak ditawarkan pada item baru tanpa menghapus data.</small>
                    </span>
                    <span class="form-check form-switch">
                        <input type="hidden" name="is_active" value="0">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="is_active"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $itemType->is_active ?? true))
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
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Tambahkan jenis baru sebelum mengisi item yang membutuhkannya.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Jenis yang masih dipakai item tidak dapat dihapus.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Gunakan nama yang pendek dan mudah dikenali pelanggan.</li>
                </ul>
            </section>
        </aside>

        <div class="admin-form-actions">
            <p class="admin-form-actions__note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Perubahan jenis langsung tersedia pada formulir item setelah disimpan.
            </p>

            <div class="admin-form-actions__buttons">
                <a href="{{ $returnUrl }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2-circle" aria-hidden="true"></i>
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jenis' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
