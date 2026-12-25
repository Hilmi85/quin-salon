@extends('admin.layouts.master')
@section('title', 'Pengaturan Situs')

@section('content')
@php
    $value = fn (string $key, string $default = '') => old($key, $settings[$key] ?? $default);
@endphp

<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3>Pengaturan Situs</h3>
            <p class="text-muted mb-0">Atur identitas, kontak WhatsApp, informasi persewaan, dan template pesan otomatis.</p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline-primary" target="_blank" rel="noopener">
            <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Situs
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

        <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="card-title mb-0">Identitas &amp; Kontak</h4>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="site_name" class="form-label">Nama Situs</label>
                            <input type="text" id="site_name" name="site_name" class="form-control" value="{{ $value('site_name', 'Quin Salon') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="contact_name" class="form-label">Nama Admin (dipanggil di pesan WA)</label>
                            <input type="text" id="contact_name" name="contact_name" class="form-control" value="{{ $value('contact_name', 'Admin Quin Salon') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="whatsapp_number" class="form-label">Nomor WhatsApp Admin</label>
                            <input type="text" id="whatsapp_number" name="whatsapp_number" class="form-control" value="{{ $value('whatsapp_number') }}" placeholder="Contoh: 081234567890 atau 6281234567890">
                            <small class="text-muted">Gunakan format Indonesia. Nomor akan dinormalisasi ke awalan 62. Tombol Sewa membutuhkan nomor ini.</small>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="{{ $value('email') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="address" class="form-label">Alamat</label>
                            <input type="text" id="address" name="address" class="form-control" value="{{ $value('address') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="opening_hours" class="form-label">Jam Buka / Operasional</label>
                            <input type="text" id="opening_hours" name="opening_hours" class="form-control" value="{{ $value('opening_hours') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="instagram_url" class="form-label">URL Instagram</label>
                            <input type="url" id="instagram_url" name="instagram_url" class="form-control" value="{{ $value('instagram_url') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="tiktok_url" class="form-label">URL TikTok</label>
                            <input type="url" id="tiktok_url" name="tiktok_url" class="form-control" value="{{ $value('tiktok_url') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="facebook_url" class="form-label">URL Facebook</label>
                            <input type="url" id="facebook_url" name="facebook_url" class="form-control" value="{{ $value('facebook_url') }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="card-title mb-0">Konten Beranda</h4>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="hero_title" class="form-label">Judul Hero</label>
                            <input type="text" id="hero_title" name="hero_title" class="form-control" value="{{ $value('hero_title') }}">
                        </div>
                        <div class="col-12">
                            <label for="hero_subtitle" class="form-label">Subjudul Hero</label>
                            <textarea id="hero_subtitle" name="hero_subtitle" rows="2" class="form-control">{{ $value('hero_subtitle') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label for="about_text" class="form-label">Tentang Quin Salon</label>
                            <textarea id="about_text" name="about_text" rows="3" class="form-control">{{ $value('about_text') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="card-title mb-0">Template Pesan WhatsApp</h4>
                </div>
                <div class="card-body">
                    <p class="text-muted small">
                        Placeholder item: <code>{contact_name}</code>, <code>{item_name}</code>, <code>{item_price}</code>,
                        <code>{item_category}</code>, <code>{item_link}</code>, <code>{item_image}</code>, <code>{item_description}</code>.
                        Placeholder paket: <code>{bundle_name}</code>, <code>{bundle_price}</code>, <code>{bundle_category}</code>,
                        <code>{bundle_link}</code>, <code>{bundle_image}</code>, <code>{bundle_items}</code>.
                        Kosongkan untuk memakai template default.
                    </p>

                    <div class="row g-3">
                        <div class="col-lg-6">
                            <label for="whatsapp_item_template" class="form-label">Pesan Tombol Sewa Item</label>
                            <textarea id="whatsapp_item_template" name="whatsapp_item_template" rows="9" class="form-control">{{ $value('whatsapp_item_template', \App\Services\WhatsappRentalService::DEFAULT_ITEM_TEMPLATE) }}</textarea>
                        </div>
                        <div class="col-lg-6">
                            <label for="whatsapp_bundle_template" class="form-label">Pesan Tombol Sewa Paket</label>
                            <textarea id="whatsapp_bundle_template" name="whatsapp_bundle_template" rows="9" class="form-control">{{ $value('whatsapp_bundle_template', \App\Services\WhatsappRentalService::DEFAULT_BUNDLE_TEMPLATE) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label for="whatsapp_general_template" class="form-label">Pesan Umum (Hubungi Admin)</label>
                            <textarea id="whatsapp_general_template" name="whatsapp_general_template" rows="2" class="form-control">{{ $value('whatsapp_general_template', \App\Services\WhatsappRentalService::DEFAULT_GENERAL_TEMPLATE) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>Simpan Pengaturan
                </button>
                <a href="{{ route('dashboard') }}" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </section>
</div>
@endsection
