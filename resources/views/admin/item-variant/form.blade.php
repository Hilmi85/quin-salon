@extends('admin.layouts.master')

@section('title', $itemVariant->exists ? 'Edit Varian Item' : 'Tambah Varian Item')

@section('content')
@php
    $isEdit = $itemVariant->exists;
    $sizeOptions = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL', 'All Size'];
@endphp

<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3>{{ $isEdit ? 'Edit Varian Item' : 'Tambah Varian Item' }}</h3>
            <p class="text-muted mb-0">Atur ukuran, warna, harga, dan stok varian.</p>
        </div>
        <a href="{{ route('item-variants.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="page-content">
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form Varian</h4>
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

                <form action="{{ $isEdit ? route('item-variants.update', $itemVariant) : route('item-variants.store') }}" method="POST">
                    @csrf
                    @if($isEdit)
                        @method('PUT')
                    @endif

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="item_id" class="form-label">Item <span class="text-danger">*</span></label>
                            <select id="item_id" name="item_id" class="form-select @error('item_id') is-invalid @enderror" required>
                                <option value="">Pilih item</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}" @selected((int) old('item_id', $itemVariant->item_id) === (int) $item->id)>
                                        {{ $item->name }} ({{ $item->category->cat_name ?? '-' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('item_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="sku_code" class="form-label">Kode SKU</label>
                            <input type="text" id="sku_code" name="sku_code" class="form-control @error('sku_code') is-invalid @enderror" value="{{ old('sku_code', $itemVariant->sku_code) }}" placeholder="Otomatis jika kosong">
                            @error('sku_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="size" class="form-label">Ukuran</label>
                            <input type="text" id="size" name="size" list="size-options" class="form-control @error('size') is-invalid @enderror" value="{{ old('size', $itemVariant->size) }}" placeholder="Contoh: M">
                            <datalist id="size-options">
                                @foreach($sizeOptions as $size)
                                    <option value="{{ $size }}"></option>
                                @endforeach
                            </datalist>
                            @error('size')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="color" class="form-label">Warna</label>
                            <input type="text" id="color" name="color" class="form-control @error('color') is-invalid @enderror" value="{{ old('color', $itemVariant->color) }}" placeholder="Contoh: Merah">
                            @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" id="stock" name="stock" min="0" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $itemVariant->stock ?? 0) }}" required>
                            @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="price" class="form-label">Harga Varian <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" id="price" name="price" min="0" step="1000" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', (float) $itemVariant->price) }}" required>
                            </div>
                            @error('price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label d-block">Status</label>
                            <div class="form-check form-switch mt-2">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" @checked(old('is_active', $itemVariant->is_active ?? true))>
                                <label class="form-check-label" for="is_active">Aktif</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Varian' }}
                        </button>
                        <a href="{{ route('item-variants.index') }}" class="btn btn-light border">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
