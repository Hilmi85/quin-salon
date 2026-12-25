@extends('admin.layouts.master')
@section('title', 'Kategori')

@section('content')
<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3>Data Kategori</h3>
            <p class="text-muted mb-0">
                Kategori menentukan menu navigasi dan pengelompokan katalog seperti baju adat, baju karnaval, aksesoris, jasa rias, dan jasa lainnya.
            </p>
        </div>
        <div>
            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Tambah Kategori
            </a>
        </div>
    </div>
</div>

<div class="page-content">
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Kategori</h4>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <x-admin.table-controls
                    :action="route('categories.index')"
                    :paginator="$categories"
                    search-placeholder="Nama, slug, atau deskripsi"
                    search-id="categories-search"
                    per-page-id="categories-per-page"
                    filter-id="categories-filters"
                >
                    <div class="admin-table-filter-field">
                        <label for="categories-status" class="form-label">Status</label>
                        <select id="categories-status" name="is_active" class="form-select">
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
                                <th>Urutan</th>
                                <th>Nama Kategori</th>
                                <th>Slug</th>
                                <th>Item</th>
                                <th>Navbar</th>
                                <th>Status</th>
                                <th style="width: 170px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr>
                                    <td>{{ $category->sort_order }}</td>
                                    <td>
                                        <span class="fw-semibold">{{ $category->cat_name }}</span>
                                        @if($category->description)
                                            <small class="text-muted d-block">{{ \Illuminate\Support\Str::limit($category->description, 70) }}</small>
                                        @endif
                                    </td>
                                    <td><code>{{ $category->slug }}</code></td>
                                    <td>{{ $category->items_count }}</td>
                                    <td>
                                        <span class="badge bg-{{ $category->show_in_navbar ? 'info' : 'secondary' }}">{{ $category->show_in_navbar ? 'Tampil' : 'Tidak' }}</span>
                                    </td>
                                    <td>
                                        <x-admin.active-status
                                            :active="$category->is_active"
                                            active-description="Ditampilkan di situs."
                                            inactive-description="Disembunyikan dari situs."
                                        />
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-2">
                                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                                <x-admin.table-empty colspan="7" message="Belum ada data kategori." />
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-admin.table-pagination :paginator="$categories" />
            </div>
        </div>
    </section>
</div>
@endsection
