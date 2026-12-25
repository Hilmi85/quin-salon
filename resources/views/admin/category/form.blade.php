@extends('admin.layouts.master')

@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
@php
    $isEdit = $category->exists;
@endphp

<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3>{{ $isEdit ? 'Edit Kategori' : 'Tambah Kategori' }}</h3>
            <p class="text-muted mb-0">Atur nama, slug, urutan, dan tampilan kategori di navigasi situs.</p>
        </div>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="page-content">
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form Kategori</h4>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Data belum valid.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ $isEdit ? route('categories.update', $category) : route('categories.store') }}" method="POST">
                    @csrf
                    @if($isEdit)
                        @method('PUT')
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="cat_name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" id="cat_name" name="cat_name" class="form-control @error('cat_name') is-invalid @enderror" value="{{ old('cat_name', $category->cat_name) }}" required>
                            @error('cat_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="slug" class="form-label">Slug</label>
                            <input type="text" id="slug" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $category->slug) }}" placeholder="contoh: baju-adat">
                            <small class="text-muted">Kosongkan untuk membuat slug otomatis dari nama kategori.</small>
                            @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">Deskripsi Singkat</label>
                            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror" maxlength="255">{{ old('description', $category->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="sort_order" class="form-label">Urutan Tampil</label>
                            <input type="number" id="sort_order" name="sort_order" min="0" max="9999" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $category->sort_order ?? 0) }}">
                            @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label d-block">Tampilkan di Navbar</label>
                            <div class="form-check form-switch mt-2">
                                <input type="hidden" name="show_in_navbar" value="0">
                                <input type="checkbox" class="form-check-input" id="show_in_navbar" name="show_in_navbar" value="1" @checked(old('show_in_navbar', $category->show_in_navbar ?? true))>
                                <label class="form-check-label" for="show_in_navbar">Ya, tampilkan di navbar</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label d-block">Status</label>
                            <div class="form-check form-switch mt-2">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))>
                                <label class="form-check-label" for="is_active">Aktif</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kategori' }}
                        </button>
                        <a href="{{ route('categories.index') }}" class="btn btn-light border">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
