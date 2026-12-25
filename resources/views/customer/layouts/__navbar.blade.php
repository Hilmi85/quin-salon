@php
    $navCategories = $navCategories ?? collect();
    $site = $site ?? [];
    $waService = $waService ?? app(\App\Services\WhatsappRentalService::class);
    $waGeneralUrl = $waService->generalInquiry();

    $isCatalogMenuActive = request()->routeIs('catalog') || request()->routeIs('catalog.*');
@endphp

<header class="container-fluid fixed-top px-0 brand-navbar">
    <div class="container">
        <nav class="navbar navbar-expand-xl" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="navbar-brand brand-logo d-flex align-items-center gap-3 text-decoration-none">
                <span class="brand-monogram" aria-hidden="true">Q</span>
                <span class="brand-wordmark">
                    <strong class="brand-title d-block">{{ $site['site_name'] ?? 'Quin Salon' }}</strong>
                    <small class="brand-subtitle d-block">Rent · Style · Celebrate</small>
                </span>
            </a>

            <div class="d-flex align-items-center gap-2 d-xl-none ms-auto">
                <button
                    class="navbar-toggler btn-icon-soft border-0 shadow-none rounded-circle"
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
                <div class="navbar-nav mx-xl-auto align-items-xl-center">
                    <a
                        href="{{ route('home') }}"
                        class="nav-item nav-link nav-brand-link {{ request()->routeIs('home') ? 'active is-current' : '' }}"
                        @if(request()->routeIs('home')) aria-current="page" @endif
                    >
                        Beranda
                    </a>

                    <a
                        href="{{ route('catalog') }}"
                        class="nav-item nav-link nav-brand-link {{ request()->routeIs('catalog') ? 'active is-current' : '' }}"
                        @if(request()->routeIs('catalog')) aria-current="page" @endif
                    >
                        Katalog
                    </a>

                    @foreach($navCategories as $category)
                        <a
                            href="{{ route('catalog.category', $category->slug) }}"
                            class="nav-item nav-link nav-brand-link {{ request()->routeIs('catalog.category') && request()->route('category')?->id === $category->id ? 'active is-current' : '' }}"
                        >
                            {{ $category->cat_name }}
                        </a>
                    @endforeach

                    <a href="{{ route('home') }}#kontak" class="nav-item nav-link nav-brand-link">Kontak</a>
                </div>

                <div class="qs-nav-actions d-xl-flex align-items-center gap-2">
                    @if($waGeneralUrl)
                        <a
                            href="{{ $waGeneralUrl }}"
                            class="btn btn-brand qs-nav-cta rounded-pill"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            <i class="fab fa-whatsapp me-2" aria-hidden="true"></i>
                            Hubungi Admin
                        </a>
                    @endif
                </div>
            </div>
        </nav>
    </div>
</header>
