@extends('admin.layouts.master')
@section('title', 'Pengaturan Situs')

@section('content')
@php
    $value = fn (string $key, string $default = '') => old($key, $settings[$key] ?? $default);
@endphp

<div class="page-content">
    <x-admin.page-header
        eyebrow="Sistem · Pengaturan"
        title="Pengaturan Situs"
        description="Atur identitas, kontak WhatsApp, konten beranda, dan template pesan otomatis."
    >
        <a href="{{ route('home') }}" class="btn btn-light border" target="_blank" rel="noopener">
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
            Lihat situs
        </a>
        <button type="submit" form="settings-form" class="btn btn-primary">
            <i class="bi bi-check2-circle" aria-hidden="true"></i>
            Simpan Pengaturan
        </button>
    </x-admin.page-header>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="status">
            <i class="bi bi-check-circle me-1" aria-hidden="true"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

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

    <form id="settings-form" action="{{ route('settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="admin-settings-layout">
            <aside class="admin-settings-nav" aria-label="Navigasi bagian pengaturan">
                <nav class="admin-settings-nav__card">
                    <a href="#setting-identity" class="admin-settings-nav__link is-active" data-settings-link>
                        <i class="bi bi-shop" aria-hidden="true"></i>
                        Identitas &amp; kontak
                    </a>
                    <a href="#setting-home" class="admin-settings-nav__link" data-settings-link>
                        <i class="bi bi-house-heart" aria-hidden="true"></i>
                        Konten beranda
                    </a>
                    <a href="#setting-whatsapp" class="admin-settings-nav__link" data-settings-link>
                        <i class="bi bi-whatsapp" aria-hidden="true"></i>
                        Template WhatsApp
                    </a>
                </nav>

                <div class="admin-side-card">
                    <h2 class="admin-side-card__title">
                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                        Catatan
                    </h2>
                    <p class="admin-side-card__note">
                        Nomor WhatsApp wajib diisi agar tombol Sewa muncul di halaman publik.
                        Kosongkan template untuk memakai pesan bawaan sistem.
                    </p>
                </div>
            </aside>

            <div class="admin-settings-main">
                <section class="admin-form-card" id="setting-identity" aria-labelledby="setting-identity-title">
                    <header class="admin-form-card__head">
                        <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-shop"></i></span>
                        <div>
                            <h2 id="setting-identity-title">Identitas &amp; kontak</h2>
                            <p>Informasi toko yang tampil di navbar, footer, dan halaman kontak.</p>
                        </div>
                    </header>

                    <div class="admin-form-card__body">
                        <div class="admin-form-grid">
                            <div class="admin-field">
                                <label for="site_name" class="form-label">Nama Situs</label>
                                <input type="text" id="site_name" name="site_name" class="form-control" value="{{ $value('site_name', 'Quin Salon') }}">
                            </div>

                            <div class="admin-field">
                                <label for="contact_name" class="form-label">Nama Admin</label>
                                <input type="text" id="contact_name" name="contact_name" class="form-control" value="{{ $value('contact_name', 'Admin Quin Salon') }}">
                                <span class="admin-field__hint">Dipakai sebagai sapaan di pesan WhatsApp.</span>
                            </div>

                            <div class="admin-field">
                                <label for="whatsapp_number" class="form-label">Nomor WhatsApp Admin</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-whatsapp" aria-hidden="true"></i></span>
                                    <input type="text" id="whatsapp_number" name="whatsapp_number" class="form-control" value="{{ $value('whatsapp_number') }}" placeholder="081234567890 atau 6281234567890">
                                </div>
                                <span class="admin-field__hint">Gunakan format Indonesia; nomor dinormalisasi ke awalan 62. Tombol Sewa membutuhkan nomor ini.</span>
                            </div>

                            <div class="admin-field">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                                    <input type="email" id="email" name="email" class="form-control" value="{{ $value('email') }}" placeholder="nama@email.com">
                                </div>
                            </div>

                            <div class="admin-field">
                                <label for="address" class="form-label">Alamat</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                                    <input type="text" id="address" name="address" class="form-control" value="{{ $value('address') }}" placeholder="Kota / alamat lengkap">
                                </div>
                            </div>

                            <div class="admin-field">
                                <label for="opening_hours" class="form-label">Jam Buka / Operasional</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-clock" aria-hidden="true"></i></span>
                                    <input type="text" id="opening_hours" name="opening_hours" class="form-control" value="{{ $value('opening_hours') }}" placeholder="Contoh: 08.00 - 20.00 WIB">
                                </div>
                            </div>

                            <div class="admin-field">
                                <label for="instagram_url" class="form-label">URL Instagram</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-instagram" aria-hidden="true"></i></span>
                                    <input type="url" id="instagram_url" name="instagram_url" class="form-control" value="{{ $value('instagram_url') }}" placeholder="https://instagram.com/...">
                                </div>
                            </div>

                            <div class="admin-field">
                                <label for="tiktok_url" class="form-label">URL TikTok</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-tiktok" aria-hidden="true"></i></span>
                                    <input type="url" id="tiktok_url" name="tiktok_url" class="form-control" value="{{ $value('tiktok_url') }}" placeholder="https://tiktok.com/@...">
                                </div>
                            </div>

                            <div class="admin-field span-2">
                                <label for="facebook_url" class="form-label">URL Facebook</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-facebook" aria-hidden="true"></i></span>
                                    <input type="url" id="facebook_url" name="facebook_url" class="form-control" value="{{ $value('facebook_url') }}" placeholder="https://facebook.com/...">
                                </div>
                            </div>

                            <div class="admin-field span-2">
                                <label for="maps_url" class="form-label">URL Google Maps</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                                    <input type="url" id="maps_url" name="maps_url" class="form-control" value="{{ $value('maps_url') }}" placeholder="https://www.google.com/maps/place/..." maxlength="2048">
                                </div>
                                <span class="admin-field__hint">Dipakai untuk menampilkan peta dan tombol “Buka rute” di halaman kontak.</span>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="admin-form-card" id="setting-home" aria-labelledby="setting-home-title">
                    <header class="admin-form-card__head">
                        <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-house-heart"></i></span>
                        <div>
                            <h2 id="setting-home-title">Konten beranda</h2>
                            <p>Judul utama dan pengantar yang menyambut pelanggan di halaman depan.</p>
                        </div>
                    </header>

                    <div class="admin-form-card__body">
                        <div class="admin-form-grid">
                            <div class="admin-field span-2">
                                <label for="hero_title" class="form-label">Judul Hero</label>
                                <input type="text" id="hero_title" name="hero_title" class="form-control" value="{{ $value('hero_title') }}" placeholder="Contoh: Sewa Busana Adat Tanpa Ribet">
                            </div>

                            <div class="admin-field span-2">
                                <label for="hero_subtitle" class="form-label">Subjudul Hero</label>
                                <textarea id="hero_subtitle" name="hero_subtitle" rows="2" class="form-control" placeholder="Kalimat singkat pendamping judul utama.">{{ $value('hero_subtitle') }}</textarea>
                            </div>

                            <div class="admin-field span-2">
                                <label for="about_text" class="form-label">Tentang Quin Salon</label>
                                <textarea id="about_text" name="about_text" rows="3" class="form-control" placeholder="Ceritakan singkat tentang Quin Salon.">{{ $value('about_text') }}</textarea>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="admin-form-card" id="setting-whatsapp" aria-labelledby="setting-whatsapp-title">
                    <header class="admin-form-card__head">
                        <span class="admin-form-card__icon" aria-hidden="true"><i class="bi bi-whatsapp"></i></span>
                        <div>
                            <h2 id="setting-whatsapp-title">Template pesan WhatsApp</h2>
                            <p>Pesan otomatis yang dikirim saat pelanggan menekan tombol Sewa atau Hubungi Admin.</p>
                        </div>
                    </header>

                    <div class="admin-form-card__body">
                        <div class="admin-form-hint-grid mb-3">
                            <div class="admin-upload-hint">
                                <i class="bi bi-bag" aria-hidden="true"></i>
                                <span>
                                    <strong class="d-block mb-1">Placeholder item</strong>
                                    <span class="admin-template-tokens">
                                        <code>{contact_name}</code>
                                        <code>{item_name}</code>
                                        <code>{item_price}</code>
                                        <code>{item_category}</code>
                                        <code>{item_link}</code>
                                        <code>{item_image}</code>
                                        <code>{item_description}</code>
                                    </span>
                                </span>
                            </div>

                            <div class="admin-upload-hint">
                                <i class="bi bi-box-seam" aria-hidden="true"></i>
                                <span>
                                    <strong class="d-block mb-1">Placeholder paket</strong>
                                    <span class="admin-template-tokens">
                                        <code>{bundle_name}</code>
                                        <code>{bundle_price}</code>
                                        <code>{bundle_category}</code>
                                        <code>{bundle_link}</code>
                                        <code>{bundle_image}</code>
                                        <code>{bundle_items}</code>
                                    </span>
                                </span>
                            </div>
                        </div>

                        <div class="admin-form-grid">
                            <div class="admin-field">
                                <label for="whatsapp_item_template" class="form-label">Pesan Tombol Sewa Item</label>
                                <textarea id="whatsapp_item_template" name="whatsapp_item_template" rows="9" class="form-control admin-template-textarea">{{ $value('whatsapp_item_template', \App\Services\WhatsappRentalService::DEFAULT_ITEM_TEMPLATE) }}</textarea>
                            </div>

                            <div class="admin-field">
                                <label for="whatsapp_bundle_template" class="form-label">Pesan Tombol Sewa Paket</label>
                                <textarea id="whatsapp_bundle_template" name="whatsapp_bundle_template" rows="9" class="form-control admin-template-textarea">{{ $value('whatsapp_bundle_template', \App\Services\WhatsappRentalService::DEFAULT_BUNDLE_TEMPLATE) }}</textarea>
                            </div>

                            <div class="admin-field span-2">
                                <label for="whatsapp_general_template" class="form-label">Pesan Umum (Hubungi Admin)</label>
                                <textarea id="whatsapp_general_template" name="whatsapp_general_template" rows="2" class="form-control admin-template-textarea">{{ $value('whatsapp_general_template', \App\Services\WhatsappRentalService::DEFAULT_GENERAL_TEMPLATE) }}</textarea>
                                <span class="admin-field__hint">Kosongkan salah satu kolom untuk memakai template bawaan sistem.</span>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="admin-form-actions">
                    <p class="admin-form-actions__note">
                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                        Semua perubahan langsung berlaku di situs publik setelah disimpan.
                    </p>

                    <div class="admin-form-actions__buttons">
                        <a href="{{ route('dashboard') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2-circle" aria-hidden="true"></i>
                            Simpan Pengaturan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('script')
<script>
    (function () {
        const links = Array.from(document.querySelectorAll('[data-settings-link]'));
        const sections = links
            .map(function (link) {
                return document.querySelector(link.getAttribute('href'));
            })
            .filter(Boolean);

        if (!links.length || !sections.length) {
            return;
        }

        function setActive(id) {
            links.forEach(function (link) {
                link.classList.toggle('is-active', link.getAttribute('href') === '#' + id);
            });
        }

        links.forEach(function (link) {
            link.addEventListener('click', function () {
                setActive(this.getAttribute('href').slice(1));
            });
        });

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        setActive(entry.target.id);
                    }
                });
            }, {
                rootMargin: '-20% 0px -65% 0px',
                threshold: 0
            });

            sections.forEach(function (section) {
                observer.observe(section);
            });
        }
    })();
</script>
@endsection
