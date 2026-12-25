@extends('admin.layouts.master')

@section('title', $item->exists ? 'Edit Item' : 'Tambah Item')

@section('content')
@php
    $isEdit = $item->exists;
    $currentImage = $item->img ? $item->image_url : null;
@endphp

<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3>{{ $isEdit ? 'Edit Item' : 'Tambah Item' }}</h3>
            <p class="text-muted mb-0">Isi informasi item, harga, dan gambar yang tampil di katalog publik.</p>
        </div>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="page-content">
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form Item</h4>
            </div>
            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle me-1"></i>{{ session('error') }}
                    </div>
                @endif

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

                <form action="{{ $isEdit ? route('items.update', $item) : route('items.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if($isEdit)
                        @method('PUT')
                    @endif

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="name" class="form-label">Nama Item <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $item->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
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

                        <div class="col-md-4">
                            <label for="item_type" class="form-label">Jenis Item <span class="text-danger">*</span></label>
                            <select id="item_type" name="item_type" class="form-select @error('item_type') is-invalid @enderror" required>
                                @foreach($itemTypeOptions as $value => $label)
                                    <option value="{{ $value }}" @selected(old('item_type', $item->item_type) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('item_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="price" class="form-label">Harga <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" id="price" name="price" min="0" step="1000" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', (float) $item->price) }}" required>
                            </div>
                            @error('price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="price_unit" class="form-label">Satuan Harga</label>
                            <select id="price_unit" name="price_unit" class="form-select @error('price_unit') is-invalid @enderror">
                                <option value="">Tanpa satuan</option>
                                @foreach($priceUnitOptions as $unit)
                                    <option value="{{ $unit }}" @selected(old('price_unit', $item->price_unit) === $unit)>{{ $unit }}</option>
                                @endforeach
                            </select>
                            @error('price_unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="adat_category" class="form-label">Tema / Adat</label>
                            <input type="text" id="adat_category" name="adat_category" list="theme-options" class="form-control @error('adat_category') is-invalid @enderror" value="{{ old('adat_category', $item->adat_category) }}" placeholder="Contoh: Jawa">
                            <datalist id="theme-options">
                                @foreach($themeOptions as $theme)
                                    <option value="{{ $theme }}"></option>
                                @endforeach
                            </datalist>
                            @error('adat_category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="gender" class="form-label">Peruntukan</label>
                            <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror">
                                <option value="">Umum</option>
                                @foreach($genderOptions as $gender)
                                    <option value="{{ $gender }}" @selected(old('gender', $item->gender) === $gender)>{{ $gender }}</option>
                                @endforeach
                            </select>
                            @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="sort_order" class="form-label">Urutan Tampil</label>
                            <input type="number" id="sort_order" name="sort_order" min="0" max="9999" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $item->sort_order ?? 0) }}">
                            @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label d-block">Status</label>
                            <div class="form-check form-switch mt-2">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))>
                                <label class="form-check-label" for="is_active">Aktif dan tampil di katalog</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">Deskripsi / Informasi Kebutuhan</label>
                            <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror" placeholder="Jelaskan bahan, kelengkapan, cocok untuk acara apa, dan informasi penting lainnya.">{{ old('description', $item->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="img" class="form-label">Gambar Item</label>
                            <input type="file" id="img" name="img" accept="image/jpeg,image/png,image/webp" class="form-control @error('img') is-invalid @enderror">
                            <small class="text-muted">JPG, PNG, atau WEBP. Maksimal 5 MB. Gambar akan dioptimasi otomatis.</small>
                            @error('img')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <span class="form-label d-block">Gambar Saat Ini</span>
                            <img
                                src="{{ $currentImage ?: asset('img_item_upload/default.jpg') }}"
                                alt="Gambar {{ $item->name ?: 'item' }}"
                                class="rounded border object-fit-cover"
                                width="140"
                                height="140"
                            >
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Item' }}
                        </button>
                        <a href="{{ route('items.index') }}" class="btn btn-light border">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
