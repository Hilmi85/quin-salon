@extends('admin.layouts.master')
@section('title', 'Edit Role')

@section('content')
<div class="page-content">
    <x-admin.page-header
        eyebrow="Pengguna · Role"
        title="Edit Role"
        description="Perbarui nama dan deskripsi role pengguna."
    >
        <a href="{{ route('roles.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Kembali
        </a>
        <button type="submit" form="role-form" class="btn btn-primary">
            <i class="bi bi-check2-circle" aria-hidden="true"></i>
            Simpan Perubahan
        </button>
    </x-admin.page-header>

    <form id="role-form" class="admin-form-layout" action="{{ route('roles.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="admin-form-main">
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

            <section class="admin-form-card" aria-labelledby="role-main-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-shield-lock"></i></span>
                    <div>
                        <h2 id="role-main-title">Informasi role</h2>
                        <p>Nama role dan penjelasan singkat mengenai hak aksesnya.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-form-grid">
                        <div class="admin-field span-2">
                            <label for="role_name" class="form-label">Nama Role <span class="admin-field__req">*</span></label>
                            <input
                                type="text"
                                id="role_name"
                                name="role_name"
                                class="form-control @error('role_name') is-invalid @enderror"
                                value="{{ old('role_name', $role->role_name) }}"
                                placeholder="Masukkan nama role"
                                required
                            >
                            <span class="admin-field__hint">Gunakan huruf kecil tanpa spasi, misalnya <code>admin</code>.</span>
                            @error('role_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field span-2">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea
                                id="description"
                                name="description"
                                rows="4"
                                maxlength="255"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Jelaskan tanggung jawab atau cakupan akses role ini."
                            >{{ old('description', $role->description) }}</textarea>
                            <span class="admin-field__hint">Maksimal 255 karakter.</span>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <aside class="admin-form-aside" aria-label="Ringkasan role">
            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-info-circle" aria-hidden="true"></i>
                    Ringkasan
                </h2>

                <dl class="admin-side-meta">
                    <div>
                        <dt>ID role</dt>
                        <dd>{{ $role->id }}</dd>
                    </div>
                    <div>
                        <dt>Nama saat ini</dt>
                        <dd class="text-capitalize">{{ $role->role_name }}</dd>
                    </div>
                </dl>
            </section>

            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-lightbulb" aria-hidden="true"></i>
                    Tips singkat
                </h2>

                <ul class="admin-side-list">
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Perubahan nama role dapat memengaruhi tampilan hak akses.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Pastikan deskripsi tetap relevan dengan kebijakan akses.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Hindari menghapus role yang masih digunakan user.</li>
                </ul>
            </section>
        </aside>

        <div class="admin-form-actions">
            <p class="admin-form-actions__note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Perubahan role berlaku untuk seluruh pengguna yang memakainya.
            </p>

            <div class="admin-form-actions__buttons">
                <a href="{{ route('roles.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2-circle" aria-hidden="true"></i>
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
