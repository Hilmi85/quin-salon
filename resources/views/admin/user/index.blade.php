@extends('admin.layouts.master')
@section('title', 'Data User')

@section('content')

<div class="page-content">
    <x-admin.page-header
        eyebrow="Pengguna | Akun"
        title="Data User"
        description=""
    >
        <a href="{{ route('roles.index') }}" class="btn btn-light border">
            <i class="bi bi-shield-lock" aria-hidden="true"></i>
            Kelola role
        </a>
        <a href="{{ route('users.create', ['return_to' => request()->fullUrl()]) }}" class="btn btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Tambah User
        </a>
    </x-admin.page-header>


    <section class="admin-panel" aria-labelledby="user-list-title">
        {{-- <header class="admin-panel__head">
            <div>
                <h2 class="admin-panel__title" id="user-list-title">Daftar user</h2>
                <p class="admin-panel__sub">Akun beserta role dan kontak yang terdaftar.</p>
            </div>
        </header> --}}

        <div class="admin-panel__body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="status">
                    <i class="bi bi-check-circle me-1" aria-hidden="true"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            <x-admin.table-controls
                :action="route('users.index')"
                :paginator="$users"
                search-placeholder="Username, nama, email, HP, atau alamat"
                search-id="users-search"
                per-page-id="users-per-page"
                filter-id="users-filters"
            >
                <div class="admin-table-filter-field">
                    <label for="users-role" class="form-label">Role</label>
                    <select id="users-role" name="role_id" class="form-select">
                        <option value="">Semua role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" @selected((int) request('role_id') === (int) $role->id)>
                                {{ ucfirst($role->role_name) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </x-admin.table-controls>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th scope="col" class="admin-col-no">No</th>
                            <th scope="col">User</th>
                            <th scope="col">Kontak</th>
                            <th scope="col" class="admin-table-hide-md">Alamat</th>
                            <th scope="col">Role</th>
                            <th scope="col" class="admin-col-actions text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                            <tr>
                                <td class="admin-cell-no">{{ $users->firstItem() + $index }}</td>
                                <td data-primary>
                                    <div class="admin-item-cell">
                                        <span class="admin-thumb admin-thumb--initial" aria-hidden="true">{{ strtoupper(substr($user->fullname ?: $user->username ?: 'U', 0, 1)) }}</span>
                                        <span>
                                            <span class="admin-cell-name">
                                                {{ $user->fullname }}
                                                @if(auth()->id() === $user->id)
                                                    <span class="admin-state is-info ms-1">Anda</span>
                                                @endif
                                            </span>
                                            <span class="admin-cell-sub">{{ $user->username ? '@' . $user->username : 'Tanpa username' }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td data-label="Kontak">
                                    <span class="admin-cell-name">{{ $user->email ?: '-' }}</span>
                                    <span class="admin-cell-sub">{{ $user->phone ?: 'Tanpa nomor telepon' }}</span>
                                </td>
                                <td class="admin-table-hide-md" data-label="Alamat">
                                    @if($user->address)
                                        <span class="admin-cell-sub admin-cell-sub--flush">{{ \Illuminate\Support\Str::limit($user->address, 46) }}</span>
                                    @else
                                        <span class="admin-muted">-</span>
                                    @endif
                                </td>
                                <td data-label="Role">
                                    <span class="admin-state is-info text-capitalize">
                                        <span class="admin-state__dot" aria-hidden="true"></span>
                                        {{ $user->role->role_name ?? '-' }}
                                    </span>
                                </td>
                                <td data-label="Aksi" data-actions>
                                    <div class="admin-row-actions">
                                        <a
                                            href="{{ route('users.edit', ['user' => $user, 'return_to' => request()->fullUrl()]) }}"
                                            class="admin-icon-btn is-edit"
                                            title="Edit {{ $user->fullname }}"
                                            aria-label="Edit {{ $user->fullname }}"
                                        >
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>

                                        @if(auth()->id() !== $user->id)
                                            <form action="{{ route('users.destroy', $user) }}" method="POST" data-confirm="Yakin ingin menghapus user ini?">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="return_to" value="{{ request()->fullUrl() }}">
                                                <button
                                                    type="submit"
                                                    class="admin-icon-btn is-delete"
                                                    title="Hapus {{ $user->fullname }}"
                                                    aria-label="Hapus {{ $user->fullname }}"
                                                >
                                                    <i class="bi bi-trash3" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="admin-icon-btn is-toggle-off" role="img" title="Akun yang sedang digunakan tidak dapat dihapus" aria-label="Akun yang sedang digunakan tidak dapat dihapus">
                                                <i class="bi bi-lock" aria-hidden="true"></i>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-admin.table-empty colspan="6" message="Belum ada data user." description="Tambahkan akun baru untuk mengelola panel administrasi.">
                                <a href="{{ route('users.create', ['return_to' => request()->fullUrl()]) }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                    Tambah user pertama
                                </a>
                            </x-admin.table-empty>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-admin.table-pagination :paginator="$users" />
        </div>
    </section>
</div>
@endsection
