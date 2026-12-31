@php
    $publicCategories = $publicCategories ?? collect();
    $footerCategories = $publicCategories
        ->reject(fn ($category) => in_array($category->slug, \App\Models\Category::DEDICATED_SLUGS, true))
        ->take(5);
    $site = $site ?? [];
    $waService = $waService ?? app(\App\Services\WhatsappRentalService::class);
    $waGeneralUrl = $waService->generalInquiry();
@endphp

<footer id="kontak" class="footer-brand">
    <div class="container">
        <div class="qs-footer-grid">
            <div class="qs-footer-about">
                <a href="{{ route('home') }}" class="qs-footer-brandlink d-inline-flex align-items-center gap-3 text-decoration-none mb-3">
                    <span>
                        <strong class="footer-title d-block">{{ $site['site_name'] ?? 'Quin Salon' }}</strong>
                        <small class="footer-subtitle">Pakaian &amp; jasa rias</small>
                    </span>
                </a>
                <p class="mb-0">
                    {{ $site['about_text'] ?? 'Persewaan pakaian adat, karnaval, pernikahan, aksesoris, jasa rias, serta paket acara untuk kebutuhan Anda.' }}
                </p>
            </div>

            <div class="qs-footer-col">
                <h3 class="footer-heading" id="footer-jelajahi">Jelajahi</h3>
                <nav class="qs-footer-links" aria-labelledby="footer-jelajahi">
                    <a href="{{ route('catalog') }}">Semua katalog</a>
                    @foreach($footerCategories as $category)
                        <a href="{{ $category->publicUrl() }}">{{ $category->cat_name }}</a>
                    @endforeach
                    <a href="{{ route('catalog.skincare') }}">L2 Skincare</a>
                    <a href="{{ route('catalog.treatments') }}">Layanan Perawatan</a>
                    <a href="{{ route('catalog.bundles') }}">Paket bundling</a>
                    <a href="{{ route('home') }}#home-testimoni-title">Testimoni pelanggan</a>
                    <a href="{{ route('contact') }}">Kontak &amp; lokasi</a>
                </nav>
            </div>

            <div class="qs-footer-col">
                <h3 class="footer-heading" id="footer-hubungi">Hubungi kami</h3>
                <div class="qs-footer-contact" role="group" aria-labelledby="footer-hubungi">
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
                @if(!empty($site['instagram_url']) || !empty($site['tiktok_url']) || !empty($site['facebook_url']))
                    <div class="qs-footer-socials d-flex gap-2 mt-4">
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
                @endif
            </div>
        </div>

        <div class="footer-bottom item-center">
            <span>© <span id="currentYear"></span> {{ $site['site_name'] ?? 'Quin Salon' }}. Hak cipta dilindungi.</span>
            <span class="footer-tagline">Sewa lebih mudah melalui WhatsApp.</span>
            <span class="footer-credit">Crafted by QuinCode</span>
        </div>
    </div>
</footer>
