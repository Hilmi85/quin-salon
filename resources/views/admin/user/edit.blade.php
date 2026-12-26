@extends('admin.layouts.master')
@section('title', 'Edit User')

@section('content')
@php
    $isSelf = auth()->id() === $user->id;
@endphp

<div class="page-content">
    <x-admin.page-header
        eyebrow="Pengguna · Akun"
        title="Edit User"
        description="Perbarui profil, role, atau kata sandi pengguna."
    >
        <a href="{{ route('users.index') }}" class="btn btn-light border">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Kembali
        </a>
        <button type="submit" form="user-form" class="btn btn-primary">
            <i class="bi bi-check2-circle" aria-hidden="true"></i>
            Simpan Perubahan
        </button>
    </x-admin.page-header>

    <form id="user-form" class="admin-form-layout" action="{{ route('users.update', $user->id) }}" method="POST">
        @method('PUT')
        @csrf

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

            <section class="admin-form-card" aria-labelledby="user-profile-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-person-vcard"></i></span>
                    <div>
                        <h2 id="user-profile-title">Profil pengguna</h2>
                        <p>Identitas akun yang ditampilkan pada panel administrasi.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-form-grid">
                        <div class="admin-field">
                            <label for="fullname" class="form-label">Nama Lengkap <span class="admin-field__req">*</span></label>
                            <input
                                type="text"
                                id="fullname"
                                name="fullname"
                                class="form-control @error('fullname') is-invalid @enderror"
                                value="{{ old('fullname', $user->fullname) }}"
                                placeholder="Nama lengkap pengguna"
                                required
                            >
                            @error('fullname')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="username" class="form-label">Username <span class="admin-field__req">*</span></label>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                class="form-control @error('username') is-invalid @enderror"
                                value="{{ old('username', $user->username) }}"
                                placeholder="Username unik"
                                required
                            >
                            <span class="admin-field__hint">Digunakan untuk masuk ke panel admin.</span>
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="email" class="form-label">Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}"
                                placeholder="nama@email.com"
                            >
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="phone" class="form-label">Nomor Telepon</label>
                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $user->phone) }}"
                                placeholder="Contoh: 081234567890"
                            >
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field span-2">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                class="form-control @error('address') is-invalid @enderror"
                                placeholder="Alamat domisili pengguna"
                            >{{ old('address', $user->address) }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </section>

            <section class="admin-form-card" aria-labelledby="user-security-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-shield-lock"></i></span>
                    <div>
                        <h2 id="user-security-title">Akses &amp; keamanan</h2>
                        <p>Ubah role atau atur ulang kata sandi. Kosongkan password jika tidak diubah.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-form-grid">
                        <div class="admin-field span-2">
                            <label for="role" class="form-label">Role <span class="admin-field__req">*</span></label>
                            <select id="role" name="role_id" class="form-select @error('role_id') is-invalid @enderror" required>
                                <option value="">Pilih role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" @selected((int) old('role_id', $user->role_id) === (int) $role->id)>
                                        {{ ucfirst($role->role_name) }}
                                    </option>
                                @endforeach
                            </select>
                            @if($isSelf)
                                <span class="admin-field__hint">Anda sedang mengubah akun sendiri. Pastikan role tetap memiliki akses admin.</span>
                            @endif
                            @error('role_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="password" class="form-label">Password Baru</label>
                            <div class="input-group">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Kosongkan jika tidak diubah"
                                    autocomplete="new-password"
                                >
                                <button type="button" class="btn btn-light border toggle-password" data-target="password" aria-label="Tampilkan password">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            <span class="admin-field__hint">Minimal 8 karakter. Isi hanya jika ingin mengganti password.</span>
                            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <div class="input-group">
                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="form-control"
                                    placeholder="Ulangi password baru"
                                    autocomplete="new-password"
                                >
                                <button type="button" class="btn btn-light border toggle-password" data-target="password_confirmation" aria-label="Tampilkan konfirmasi password">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <aside class="admin-form-aside" aria-label="Ringkasan akun">
            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-person-circle" aria-hidden="true"></i>
                    Ringkasan akun
                </h2>

                <dl class="admin-side-meta">
                    <div>
                        <dt>Username</dt>
                        <dd>{{ $user->username ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt>Role saat ini</dt>
                        <dd class="text-capitalize">{{ $user->role->role_name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Terdaftar</dt>
                        <dd>{{ $user->created_at?->format('d M Y') ?? '-' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-lightbulb" aria-hidden="true"></i>
                    Tips singkat
                </h2>

                <ul class="admin-side-list">
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Kosongkan password bila tidak ingin menggantinya.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Perbarui email dan nomor telepon agar kontak tetap akurat.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Akun yang sedang digunakan tidak dapat dihapus.</li>
                </ul>
            </section>
        </aside>

        <div class="admin-form-actions">
            <p class="admin-form-actions__note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Perubahan profil dan akses berlaku segera setelah disimpan.
            </p>

            <div class="admin-form-actions__buttons">
                <a href="{{ route('users.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2-circle" aria-hidden="true"></i>
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@section('script')
<script>
    document.querySelectorAll('.toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);

            if (!input) {
                return;
            }

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            this.innerHTML = '<i class="bi bi-eye' + (isHidden ? '-slash' : '') + '" aria-hidden="true"></i>';
            this.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });
</script>
@endsection
