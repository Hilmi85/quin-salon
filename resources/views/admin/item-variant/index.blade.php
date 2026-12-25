@extends('admin.layouts.master')
@section('title', 'Data Varian Item')

@section('content')
<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3>Data Varian Item</h3>
            <p class="text-muted mb-0">Kelola ukuran, warna, harga, dan stok untuk item fisik seperti pakaian dan aksesoris.</p>
        </div>
        <a href="{{ route('item-variants.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Tambah Varian
        </a>
    </div>
</div>

<div class="page-content">
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Varian</h4>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <x-admin.table-controls
                    :action="route('item-variants.index')"
                    :paginator="$variants"
                    search-placeholder="SKU, ukuran, warna, atau nama item"
                    search-id="variants-search"
                    per-page-id="variants-per-page"
                    filter-id="variants-filters"
                >
                    <div class="admin-table-filter-field">
                        <label for="variants-item" class="form-label">Item</label>
                        <select id="variants-item" name="item_id" class="form-select">
                            <option value="">Semua item</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" @selected((int) request('item_id') === (int) $item->id)>{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="admin-table-filter-field">
                        <label for="variants-status" class="form-label">Status</label>
                        <select id="variants-status" name="is_active" class="form-select">
                            <option value="">Semua status</option>
                            <option value="1" @selected(request('is_active') === '1')>Aktif</option>
                            <option value="0" @selected(request('is_active') === '0')>Tidak Aktif</option>
                        </select>
                    </div>
                </x-admin.table-controls>

                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Item</th>
                                <th>SKU</th>
                                <th>Ukuran</th>
                                <th>Warna</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($variants as $index => $variant)
                                <tr>
                                    <td>{{ $variants->firstItem() + $index }}</td>
                                    <td>
                                        <span class="fw-semibold">{{ $variant->item->name ?? '-' }}</span>
                                        <small class="text-muted d-block">{{ $variant->item->category->cat_name ?? '' }}</small>
                                    </td>
                                    <td><code>{{ $variant->sku_code ?: '-' }}</code></td>
                                    <td>{{ $variant->size ?: '-' }}</td>
                                    <td>{{ $variant->color ?: '-' }}</td>
                                    <td>Rp{{ number_format($variant->price, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $variant->stock > 0 ? 'success' : 'secondary' }}">{{ $variant->stock }}</span>
                                    </td>
                                    <td>
                                        <x-admin.active-status
                                            :active="$variant->is_active"
                                            active-description="Tersedia untuk dipilih."
                                            inactive-description="Disembunyikan dari publik."
                                        />
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-2">
                                            <a href="{{ route('item-variants.edit', $variant) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('item-variants.destroy', $variant) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus varian ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <x-admin.table-empty colspan="9" message="Belum ada varian item." />
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-admin.table-pagination :paginator="$variants" />
            </div>
        </div>
    </section>
</div>
@endsection
