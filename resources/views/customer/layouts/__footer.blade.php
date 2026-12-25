@php
    $navCategories = $navCategories ?? collect();
    $site = $site ?? [];
    $waService = $waService ?? app(\App\Services\WhatsappRentalService::class);
    $waGeneralUrl = $waService->generalInquiry();
@endphp

<footer id="kontak" class="footer-brand">
    <div class="container">
        <div class="qs-footer-cta">
            <div>
                <span class="section-eyebrow d-block mb-2">Butuh bantuan memilih?</span>
                <h2 class="mb-2">Tanyakan langsung ketersediaan item kepada admin.</h2>
                <p class="mb-0">Klik tombol WhatsApp, lalu kirim pesan otomatis berisi nama item dan tautannya.</p>
            </div>
            @if($waGeneralUrl)
                <a href="{{ $waGeneralUrl }}" class="btn btn-cream rounded-pill flex-shrink-0" target="_blank" rel="noopener noreferrer">
                    <i class="fab fa-whatsapp me-2" aria-hidden="true"></i>
                    Chat Admin
                </a>
            @endif
        </div>

        <div class="qs-footer-grid">
            <div class="qs-footer-about">
                <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-3 text-decoration-none mb-3">
                    <span class="brand-monogram brand-monogram-light" aria-hidden="true">Q</span>
                    <span>
                        <strong class="footer-title d-block">{{ $site['site_name'] ?? 'Quin Salon' }}</strong>
                        <small class="footer-subtitle">Pakaian & jasa rias</small>
                    </span>
                </a>
                <p class="mb-0">
                    {{ $site['about_text'] ?? 'Persewaan pakaian adat dan karnaval, aksesoris, jasa rias, serta paket acara untuk kebutuhan Anda.' }}
                </p>
            </div>

            <div>
                <h3 class="footer-heading">Jelajahi</h3>
                <nav class="qs-footer-links" aria-label="Navigasi kategori">
                    <a href="{{ route('catalog') }}">Semua katalog</a>
                    @foreach($navCategories->take(4) as $category)
                        <a href="{{ route('catalog.category', $category->slug) }}">{{ $category->cat_name }}</a>
                    @endforeach
                </nav>
            </div>

            <div>
                <h3 class="footer-heading">Cara menyewa</h3>
                <nav class="qs-footer-links" aria-label="Informasi persewaan">
                    <span>1. Pilih item atau paket</span>
                    <span>2. Klik tombol Sewa</span>
                    <span>3. Konfirmasi via WhatsApp</span>
                    <span>{{ $site['opening_hours'] ?? 'Senin - Sabtu, 08.00 - 20.00 WIB' }}</span>
                </nav>
            </div>

            <div>
                <h3 class="footer-heading">Hubungi kami</h3>
                <div class="qs-footer-contact">
                    @if(!empty($site['email']))
                        <a href="mailto:{{ $site['email'] }}">
                            <i class="fa fa-envelope" aria-hidden="true"></i>
                            <span>{{ $site['email'] }}</span>
                        </a>
                    @endif
                    @if($waGeneralUrl)
                        <a href="{{ $waGeneralUrl }}" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-whatsapp" aria-hidden="true"></i>
                            <span>{{ $site['whatsapp_number'] ?? '' }}</span>
                        </a>
                    @endif
                    @if(!empty($site['address']))
                        <span class="d-flex align-items-start gap-2 mt-1">
                            <i class="fa fa-location-dot mt-1" aria-hidden="true"></i>
                            <span>{{ $site['address'] }}</span>
                        </span>
                    @endif
                </div>
                <div class="d-flex gap-2 mt-4">
                    @if(!empty($site['instagram_url']))
                        <a class="footer-social" href="{{ $site['instagram_url'] }}" aria-label="Instagram" title="Instagram" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-instagram" aria-hidden="true"></i>
                        </a>
                    @endif
                    @if(!empty($site['tiktok_url']))
                        <a class="footer-social" href="{{ $site['tiktok_url'] }}" aria-label="TikTok" title="TikTok" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-tiktok" aria-hidden="true"></i>
                        </a>
                    @endif
                    @if(!empty($site['facebook_url']))
                        <a class="footer-social" href="{{ $site['facebook_url'] }}" aria-label="Facebook" title="Facebook" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-facebook-f" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© <span id="currentYear"></span> {{ $site['site_name'] ?? 'Quin Salon' }}. Hak cipta dilindungi.</span>
            <span>Sewa lebih mudah melalui WhatsApp.</span>
        </div>
    </div>
</footer>
