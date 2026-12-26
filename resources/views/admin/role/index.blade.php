@extends('admin.layouts.master')
@section('title', 'Data Role')

@section('content')
@php
    $totalRoles = $roles->count();
@endphp

<div class="page-content">
    <x-admin.page-header
        eyebrow="Pengguna · Role"
        title="Data Role"
        description="Kelola role pengguna pada sistem Quin Salon, seperti admin dan customer."
    >
        <a href="{{ route('users.index') }}" class="btn btn-light border">
            <i class="bi bi-people" aria-hidden="true"></i>
            Data user
        </a>
        <a href="{{ route('roles.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Tambah Role
        </a>
    </x-admin.page-header>


    <section class="admin-panel" aria-labelledby="role-list-title">
        <header class="admin-panel__head">
            <div>
                <h2 class="admin-panel__title" id="role-list-title">Daftar role</h2>
                <p class="admin-panel__sub">Nama role dan deskripsi tanggung jawabnya.</p>
            </div>
        </header>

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

            @if($totalRoles > 0)
                <div class="admin-side-card admin-side-card--note mb-3">
                    <p class="admin-side-card__note">
                        <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                        Untuk sistem terbaru Quin Salon, role utama yang digunakan adalah
                        <strong>admin</strong> dan <strong>customer</strong>.
                    </p>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 56px;">No</th>
                            <th scope="col">Nama role</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col" style="width: 120px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roles as $index => $role)
                            <tr>
                                <td class="admin-cell-no">{{ $index + 1 }}</td>
                                <td data-primary>
                                    <span class="admin-item-cell">
                                        <span class="admin-thumb admin-thumb--icon" aria-hidden="true">
                                            <i class="bi {{ in_array(strtolower($role->role_name), ['admin', 'administrator'], true) ? 'bi-shield-check' : 'bi-person' }}"></i>
                                        </span>
                                        <span class="admin-cell-name text-capitalize">{{ $role->role_name }}</span>
                                    </span>
                                </td>
                                <td data-label="Deskripsi">
                                    <span class="admin-cell-sub admin-cell-sub--flush">{{ $role->description ?: 'Belum ada deskripsi.' }}</span>
                                </td>
                                <td data-label="Aksi" data-actions>
                                    <div class="admin-row-actions">
                                        <a
                                            href="{{ route('roles.edit', $role->id) }}"
                                            class="admin-icon-btn is-edit"
                                            title="Edit role {{ $role->role_name }}"
                                            aria-label="Edit role {{ $role->role_name }}"
                                        >
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>

                                        <form action="{{ route('roles.destroy', $role->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus role ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="admin-icon-btn is-delete"
                                                title="Hapus role {{ $role->role_name }}"
                                                aria-label="Hapus role {{ $role->role_name }}"
                                            >
                                                <i class="bi bi-trash3" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-admin.table-empty colspan="4" message="Belum ada data role." description="Tambahkan role untuk mengatur hak akses pengguna.">
                                <a href="{{ route('roles.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                                    Tambah role pertama
                                </a>
                            </x-admin.table-empty>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
@endsection
