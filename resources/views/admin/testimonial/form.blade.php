@extends('admin.layouts.master')

@section('title', $testimonial->exists ? 'Edit Testimoni' : 'Tambah Testimoni')

@section('content')
@php
    $isEdit = $testimonial->exists;
    $currentImage = $isEdit && $testimonial->image_path ? $testimonial->image_url : null;
    $currentRating = (int) old('rating', $testimonial->rating ?: 5);
    $returnUrl = \App\Support\AdminTable::returnUrl(request(), route('testimonials.index'), 'testimonials');
@endphp

<div class="page-content">
    <x-admin.page-header
        eyebrow="Konten | Testimoni"
        :title="$isEdit ? 'Edit Testimoni' : 'Tambah Testimoni'"
        description=""
    >
        <a href="{{ $returnUrl }}" class="btn btn-light border">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Kembali
        </a>
    </x-admin.page-header>

    <form
        id="testimonial-form"
        class="admin-form-layout"
        action="{{ $isEdit ? route('testimonials.update', $testimonial) : route('testimonials.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif
        <x-admin.return-to :fallback="route('testimonials.index')" table-key="testimonials" />

        <div class="admin-form-main">
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Data belum valid.</strong>
                    <ul class="mb-2 mt-2 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="admin-form-card" aria-labelledby="testimonial-main-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-card-text"></i></span>
                    <div>
                        <h2 id="testimonial-main-title">Informasi pelanggan</h2>
                        <p>Nama singkat, acara, dan penilaian yang tampil pada kartu testimoni.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-form-grid">
                        <div class="admin-field">
                            <label for="name" class="form-label">Nama Singkat Pelanggan <span class="admin-field__req">*</span></label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                maxlength="80"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $testimonial->name) }}"
                                placeholder="Contoh: Rina"
                                required
                            >
                            <span class="admin-field__hint">Gunakan nama panggilan atau inisial agar privasi pelanggan tetap terjaga.</span>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="event_label" class="form-label">Acara / Layanan</label>
                            <input
                                type="text"
                                id="event_label"
                                name="event_label"
                                maxlength="80"
                                class="form-control @error('event_label') is-invalid @enderror"
                                value="{{ old('event_label', $testimonial->event_label) }}"
                                placeholder="Contoh: Pernikahan Adat Jawa"
                            >
                            @error('event_label')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="rating" class="form-label">Rating <span class="admin-field__req">*</span></label>
                            <select id="rating" name="rating" class="form-select @error('rating') is-invalid @enderror" required>
                                @foreach([5 => '5 — Sangat puas', 4 => '4 — Puas', 3 => '3 — Cukup', 2 => '2 — Kurang', 1 => '1 — Kecewa'] as $value => $label)
                                    <option value="{{ $value }}" @selected($currentRating === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="admin-field">
                            <label for="sort_order" class="form-label">Urutan Tampil</label>
                            <input
                                type="number"
                                id="sort_order"
                                name="sort_order"
                                min="0"
                                max="9999"
                                class="form-control @error('sort_order') is-invalid @enderror"
                                value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}"
                                placeholder="0"
                            >
                            <span class="admin-field__hint">Angka kecil tampil lebih dulu.</span>
                            @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </section>

            <section class="admin-form-card" aria-labelledby="testimonial-quote-title">
                <header class="admin-form-card__head">
                    <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-card-text"></i></span>
                    <div>
                        <h2 id="testimonial-quote-title">Cerita pelanggan</h2>
                        <p>Kosongkan jika hanya ingin menampilkan foto galeri tanpa ulasan.</p>
                    </div>
                </header>

                <div class="admin-form-card__body">
                    <div class="admin-field">
                        <label for="quote" class="form-label">Isi Testimoni</label>
                        <textarea
                            id="quote"
                            name="quote"
                            rows="5"
                            maxlength="600"
                            class="form-control @error('quote') is-invalid @enderror"
                            placeholder="Tuliskan pengalaman pelanggan selama menyewa atau menggunakan layanan Quin Salon."
                        >{{ old('quote', $testimonial->quote) }}</textarea>
                        <span class="admin-field__hint">Maksimal 600 karakter. Isi minimal salah satu: testimoni atau foto pelanggan.</span>
                        @error('quote')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </section>
        </div>

        <aside class="admin-form-aside" aria-label="Pengaturan tambahan testimoni">
            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-broadcast" aria-hidden="true"></i>
                    Publikasi
                </h2>

                <div class="admin-switch">
                    <span class="admin-switch__copy">
                        <strong>Tampil di halaman publik</strong>
                        <small>Nonaktifkan untuk menyembunyikan testimoni tanpa menghapus data.</small>
                    </span>
                    <span class="form-check form-switch">
                        <input type="hidden" name="is_active" value="0">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="is_active"
                            name="is_active"
                            value="1"
                            @checked(old('is_active', $testimonial->is_active ?? true))
                        >
                        <label class="admin-switch__label" for="is_active">Aktif dan tampil di beranda</label>
                    </span>
                </div>
            </section>

            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-image" aria-hidden="true"></i>
                    Foto pelanggan
                </h2>

                <div class="admin-media-preview">
                    <img
                        id="testimonial-image-preview"
                        src="{{ $currentImage ?: asset('img_item_upload/default.jpg') }}"
                        @if($testimonial->exists && $testimonial->image_srcset) srcset="{{ $testimonial->image_srcset }}" sizes="(max-width: 767.98px) 86vw, 320px" @endif
                        alt="Pratinjau foto {{ $testimonial->name ?: 'pelanggan' }}"
                        loading="lazy"
                        decoding="async"
                        data-image-fallback="{{ asset('img_item_upload/default.jpg') }}"
                    >
                    <span class="admin-media-preview__tag">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                        Pratinjau
                    </span>
                </div>

                <div class="admin-field mt-3">
                    <label for="testimonial_image" class="form-label">Unggah foto</label>
                    <input
                        type="file"
                        id="testimonial_image"
                        name="image"
                        accept="image/jpeg,image/png,image/webp"
                        class="form-control @error('image') is-invalid @enderror"
                    >
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="admin-upload-hint mt-3">
                    <i class="bi bi-info-circle" aria-hidden="true"></i>
                    <span>Format JPG, PNG, atau WEBP maksimal 5 MB. Gambar otomatis dioptimalkan (WebP &amp; ukuran responsif). Biarkan kosong untuk mempertahankan gambar saat ini.</span>
                </div>
            </section>

            <section class="admin-side-card">
                <h2 class="admin-side-card__title">
                    <i class="bi bi-lightbulb" aria-hidden="true"></i>
                    Tips singkat
                </h2>

                <ul class="admin-side-list">
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Gunakan foto hasil rias atau sewa yang terang dan jelas.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Cukup nama panggilan dan jenis acara untuk menjaga privasi pelanggan.</li>
                    <li><i class="bi bi-check2" aria-hidden="true"></i>Testimoni aktif langsung tampil di beranda dan halaman testimoni.</li>
                </ul>
            </section>
        </aside>

        <div class="admin-form-actions">
            <p class="admin-form-actions__note">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Testimoni aktif langsung tampil di halaman publik setelah disimpan.
            </p>

            <div class="admin-form-actions__buttons">
                <a href="{{ $returnUrl }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2-circle" aria-hidden="true"></i>
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Testimoni' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
