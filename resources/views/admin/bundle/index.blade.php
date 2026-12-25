@extends('admin.layouts.master')
@section('title', 'Data Paket Bundling')

@section('content')
<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3>Data Paket Bundling</h3>
            <p class="text-muted mb-0">Kelola paket berisi beberapa item yang ditampilkan di halaman publik dengan tombol Sewa via WhatsApp.</p>
        </div>
        <a href="{{ route('bundles.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Tambah Paket
        </a>
    </div>
</div>

<div class="page-content">
    <section class="section">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-1"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Paket</h4>
            </div>
            <div class="card-body">
                <x-admin.table-controls
                    :action="route('bundles.index')"
                    :paginator="$bundles"
                    search-placeholder="Kode, nama, kategori, atau deskripsi"
                    search-id="bundles-search"
                    per-page-id="bundles-per-page"
                    filter-id="bundles-filters"
                >
                    <div class="admin-table-filter-field">
                        <label for="bundles-status" class="form-label">Status</label>
                        <select id="bundles-status" name="is_active" class="form-select">
                            <option value="">Semua status</option>
                            <option value="1" @selected(request('is_active') === '1')>Aktif</option>
                            <option value="0" @selected(request('is_active') === '0')>Tidak Aktif</option>
                        </select>
                    </div>
                </x-admin.table-controls>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Paket</th>
                                <th>Kategori</th>
                                <th>Isi</th>
                                <th>Harga</th>
                                <th>Durasi</th>
                                <th>Status</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bundles as $index => $bundle)
                                <tr>
                                    <td>{{ $bundles->firstItem() + $index }}</td>
                                    <td>
                                        <img src="{{ $bundle->image_url }}" alt="{{ $bundle->bundle_name }}" width="60" height="60" class="rounded object-fit-cover" loading="lazy">
                                    </td>
                                    <td>
                                        <span class="fw-semibold d-block">{{ $bundle->bundle_name }}</span>
                                        <code class="small">{{ $bundle->bundle_code }}</code>
                                    </td>
                                    <td>{{ $bundle->package_category ?: '-' }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $bundle->bundle_items_count }} item</span>
                                        @if($bundle->bundleItems->take(3)->isNotEmpty())
                                            <small class="text-muted d-block mt-1">
                                                {{ $bundle->bundleItems->take(3)->map(fn ($bi) => $bi->item?->name)->filter()->implode(', ') }}
                                            </small>
                                        @endif
                                    </td>
                                    <td>Rp{{ number_format($bundle->price, 0, ',', '.') }}</td>
                                    <td>{{ $bundle->rental_duration_days ? $bundle->rental_duration_days . ' hari' : '-' }}</td>
                                    <td>
                                        <x-admin.active-status
                                            :active="$bundle->is_active"
                                            active-description="Tampil di halaman publik."
                                            inactive-description="Disembunyikan dari publik."
                                        />
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-2">
                                            <a href="{{ route('bundles.edit', $bundle) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('bundles.destroy', $bundle) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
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
                                <x-admin.table-empty colspan="9" message="Belum ada paket bundling." />
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-admin.table-pagination :paginator="$bundles" />
            </div>
        </div>
    </section>
</div>
@endsection
