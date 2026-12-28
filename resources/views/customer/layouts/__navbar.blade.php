@php
    $navCategories = $navCategories ?? collect();
    $site = $site ?? [];
    $waService = $waService ?? app(\App\Services\WhatsappRentalService::class);
    $waGeneralUrl = $waService->generalInquiry();

    $isCatalogMenuActive = request()->routeIs('catalog')
        || request()->routeIs('catalog.pakaian')
        || request()->routeIs('catalog.aksesoris')
        || request()->routeIs('catalog.rias')
        || request()->routeIs('catalog.category')
        || request()->routeIs('catalog.item');
    $isSkincareMenuActive = request()->routeIs('catalog.skincare')
        || (request()->routeIs('catalog.category')
            && request()->route('category')?->slug === 'l2-skincare');
    $isBundleMenuActive = request()->routeIs('catalog.bundles') || request()->routeIs('catalog.bundle');
    $openingHours = $site['opening_hours'] ?? 'Senin - Sabtu, 08.00 - 20.00 WIB';
    $navAddress = $site['address'] ?? 'Sebani, Gadingrejo, Kota Pasuruan';
@endphp

<header class="container-fluid fixed-top px-0 brand-navbar">
    <div class="qs-announcement" role="region" aria-label="Informasi layanan">
        <div class="container qs-announcement-inner">
            <div class="qs-announcement-group">
                <span class="qs-announcement-item">
                    <i class="fa fa-clock-rotate-left" aria-hidden="true"></i>
                    <span><span class="qs-announcement-mobile-prefix">Buka </span>{{ $openingHours }}</span>
                </span>
                <span class="qs-announcement-item qs-announcement-address d-none d-lg-inline-flex">
                    <i class="fa fa-location-dot" aria-hidden="true"></i>
                    <span>{{ $navAddress }}</span>
                </span>
            </div>

            <span class="qs-announcement-note">
                <span class="qs-announcement-dot" aria-hidden="true"></span>
                @if($waGeneralUrl)
                    <span class="d-none d-sm-inline">Pemesanan via WhatsApp</span>
                    <a href="{{ $waGeneralUrl }}" class="qs-announcement-cta" target="_blank" rel="noopener noreferrer">
                        Chat admin
                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </a>
                @else
                    <span>Konsultasi langsung ke admin</span>
                @endif
            </span>
        </div>
    </div>

    <div class="container">
        <nav class="navbar navbar-expand-xl" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="navbar-brand brand-logo d-flex align-items-center gap-3 text-decoration-none">
                <span class="brand-monogram" aria-hidden="true">Q</span>
                <span class="brand-wordmark">
                    <strong class="brand-title d-block">{{ $site['site_name'] ?? 'Quin Salon' }}</strong>
                    <small class="brand-subtitle d-block">Sewa pakaian &amp; aksesoris</small>
                </span>
            </a>

            <div class="d-flex align-items-center gap-2 d-xl-none ms-auto">
                <button
                    class="navbar-toggler border-0 shadow-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse"
                    aria-controls="navbarCollapse"
                    aria-expanded="false"
                    aria-label="Buka navigasi"
                >
                    <span class="fa fa-bars" aria-hidden="true"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="qs-mobile-nav-head d-xl-none">
                    <span class="qs-mobile-nav-eyebrow">Menu utama</span>
                    {{-- <span class="qs-mobile-nav-note">
                        <span class="qs-live-dot" aria-hidden="true"></span>
                        Tanpa daftar akun
                    </span> --}}
                </div>

                <div class="navbar-nav mx-xl-auto align-items-xl-center">
                    <a
                        href="{{ route('home') }}"
                        class="nav-item nav-link nav-brand-link {{ request()->routeIs('home') ? 'active is-current' : '' }}"
                        @if(request()->routeIs('home')) aria-current="page" @endif
                    >
                        Beranda
                    </a>

                    <div class="nav-item dropdown qs-nav-dropdown">
                        <a
                            href="{{ route('catalog') }}"
                            class="nav-link nav-brand-link dropdown-toggle {{ $isCatalogMenuActive ? 'active is-current' : '' }}"
                            id="catalogDropdown"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >
                            Katalog
                        </a>

                        <div class="dropdown-menu qs-dropdown-menu" aria-labelledby="catalogDropdown">
                            <a
                                href="{{ route('catalog') }}"
                                class="dropdown-item qs-dropdown-item {{ request()->routeIs('catalog') ? 'active' : '' }}"
                                @if(request()->routeIs('catalog')) aria-current="page" @endif
                            >
                                <i class="fa fa-tag" aria-hidden="true"></i>
                                <span>Semua katalog</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            @foreach(\App\Http\Controllers\IndexController::CATALOG_GROUPS as $groupKey => $group)
                                @continue($groupKey === 'skincare')
                                @php
                                    $groupRoute = 'catalog.' . $groupKey;
                                    $groupIsActive = request()->routeIs($groupRoute)
                                        || (request()->routeIs('catalog.category')
                                            && in_array(request()->route('category')?->slug, $group['slugs'], true));
                                    $groupIcon = match ($groupKey) {
                                        'aksesoris' => 'fa-crown',
                                        'rias' => 'fa-wand-magic-sparkles',
                                        default => 'fa-shirt',
                                    };
                                @endphp
                                <a
                                    href="{{ route($groupRoute) }}"
                                    class="dropdown-item qs-dropdown-item {{ $groupIsActive ? 'active' : '' }}"
                                    @if($groupIsActive) aria-current="page" @endif
                                >
                                    <i class="fa {{ $groupIcon }}" aria-hidden="true"></i>
                                    <span>{{ $group['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <a
                        href="{{ route('catalog.skincare') }}"
                        class="nav-item nav-link nav-brand-link {{ $isSkincareMenuActive ? 'active is-current' : '' }}"
                        @if($isSkincareMenuActive) aria-current="page" @endif
                    >
                        L2 Skincare
                    </a>

                    <a
                        href="{{ route('catalog.bundles') }}"
                        class="nav-item nav-link nav-brand-link {{ $isBundleMenuActive ? 'active is-current' : '' }}"
                        @if($isBundleMenuActive) aria-current="page" @endif
                    >
                        Paket Bundling
                    </a>

                    <a
                        href="{{ route('contact') }}"
                        class="nav-item nav-link nav-brand-link {{ request()->routeIs('contact') ? 'active is-current' : '' }}"
                        @if(request()->routeIs('contact')) aria-current="page" @endif
                    >
                        Kontak
                    </a>
                </div>

                <div class="qs-nav-actions d-xl-flex align-items-center gap-2">
                    @if($waGeneralUrl)
                        <a
                            href="{{ $waGeneralUrl }}"
                            class="btn btn-brand qs-nav-cta"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <i class="fab fa-whatsapp me-2" aria-hidden="true"></i>
                            Hubungi Admin
                        </a>
                    @endif
                </div>

                {{-- <div class="qs-mobile-nav-meta d-xl-none">
                    <span class="qs-mobile-nav-meta-item">
                        <i class="fa fa-clock-rotate-left" aria-hidden="true"></i>
                        <span>{{ $openingHours }}</span>
                    </span>
                    <span class="qs-mobile-nav-meta-item">
                        <i class="fa fa-location-dot" aria-hidden="true"></i>
                        <span>{{ $navAddress }}</span>
                    </span>
                </div> --}}
            </div>
        </nav>
    </div>
</header>
