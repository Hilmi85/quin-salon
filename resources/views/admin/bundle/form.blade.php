@extends('admin.layouts.master')

@section('title', $bundle->exists ? 'Edit Paket Bundling' : 'Tambah Paket Bundling')

@section('content')
@php
    $isEdit = $bundle->exists;
@endphp

<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3>{{ $isEdit ? 'Edit Paket Bundling' : 'Tambah Paket Bundling' }}</h3>
            <p class="text-muted mb-0">Pilih item yang termasuk dalam paket beserta jumlahnya.</p>
        </div>
        <a href="{{ route('bundles.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="page-content">
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Form Paket</h4>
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

                <form action="{{ $isEdit ? route('bundles.update', $bundle) : route('bundles.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if($isEdit)
                        @method('PUT')
                    @endif

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="bundle_code" class="form-label">Kode Paket <span class="text-danger">*</span></label>
                            <input type="text" id="bundle_code" name="bundle_code" class="form-control @error('bundle_code') is-invalid @enderror" value="{{ old('bundle_code', $bundle->bundle_code) }}" placeholder="contoh: PAKET_WISUDA" required>
                            @error('bundle_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-8">
                            <label for="bundle_name" class="form-label">Nama Paket <span class="text-danger">*</span></label>
                            <input type="text" id="bundle_name" name="bundle_name" class="form-control @error('bundle_name') is-invalid @enderror" value="{{ old('bundle_name', $bundle->bundle_name) }}" required>
                            @error('bundle_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="package_category" class="form-label">Kategori Paket</label>
                            <input type="text" id="package_category" name="package_category" class="form-control @error('package_category') is-invalid @enderror" value="{{ old('package_category', $bundle->package_category) }}" placeholder="Contoh: Pernikahan">
                            @error('package_category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="price" class="form-label">Harga Paket <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" id="price" name="price" min="0" step="1000" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', (float) $bundle->price) }}" required>
                            </div>
                            @error('price')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="rental_duration_days" class="form-label">Durasi Sewa (hari)</label>
                            <input type="number" id="rental_duration_days" name="rental_duration_days" min="1" max="365" class="form-control @error('rental_duration_days') is-invalid @enderror" value="{{ old('rental_duration_days', $bundle->rental_duration_days) }}">
                            @error('rental_duration_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">Deskripsi Paket</label>
                            <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $bundle->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="image" class="form-label">Gambar Paket</label>
                            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control @error('image') is-invalid @enderror">
                            <small class="text-muted">JPG, PNG, atau WEBP. Maksimal 5 MB.</small>
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-3">
                            <span class="form-label d-block">Gambar Saat Ini</span>
                            <img src="{{ $bundle->exists ? $bundle->image_url : asset('img_item_upload/default.jpg') }}" alt="Gambar paket" class="rounded border object-fit-cover" width="120" height="120">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label d-block">Status</label>
                            <div class="form-check form-switch mt-2">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" @checked(old('is_active', $bundle->is_active ?? true))>
                                <label class="form-check-label" for="is_active">Aktif</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Isi Paket <span class="text-danger">*</span></label>
                            @error('bundle_items')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                            @error('bundle_items.*')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

                            <div class="table-responsive border rounded">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 70px;">Pilih</th>
                                            <th>Item</th>
                                            <th>Kategori</th>
                                            <th>Harga</th>
                                            <th style="width: 130px;">Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($items as $item)
                                            @php
                                                $isSelected = in_array($item->id, $selectedItems, true);
                                                $quantity = (int) ($selectedQuantities[$item->id] ?? 1);
                                            @endphp
                                            <tr>
                                                <td>
                                                    <input
                                                        type="checkbox"
                                                        class="form-check-input"
                                                        id="bundle-item-{{ $item->id }}"
                                                        name="bundle_items[]"
                                                        value="{{ $item->id }}"
                                                        @checked($isSelected)
                                                    >
                                                </td>
                                                <td>
                                                    <label for="bundle-item-{{ $item->id }}" class="fw-semibold mb-0">{{ $item->name }}</label>
                                                    @if(! $item->is_active)
                                                        <small class="text-muted d-block">Nonaktif</small>
                                                    @endif
                                                </td>
                                                <td>{{ $item->category->cat_name ?? '-' }}</td>
                                                <td>Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                                <td>
                                                    <input type="number" name="item_quantities[{{ $item->id }}]" min="1" max="999" class="form-control form-control-sm" value="{{ max(1, $quantity) }}">
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">Belum ada item aktif untuk dipilih.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Paket' }}
                        </button>
                        <a href="{{ route('bundles.index') }}" class="btn btn-light border">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection
