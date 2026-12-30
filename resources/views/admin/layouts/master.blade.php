@include('admin.layouts.__header')

<body>
    <script src="{{ asset('assets/admin/static/js/initTheme.js') }}"></script>

    @php
        $adminDisplayName = Auth::user()->fullname ?: Auth::user()->username ?: 'Administrator';
        $adminNow = now('Asia/Jakarta')->locale('id');
    @endphp

    <div id="app">
        @include('admin.layouts.__sidebar')

        <div id="main" class="@yield('main-class')">
            <header class="admin-topbar">
                <div class="admin-topbar-start">
                    <button
                        type="button"
                        class="admin-topbar-menu burger-btn"
                        aria-label="Buka atau tutup navigasi admin"
                        aria-controls="sidebar"
                    >
                        <svg class="admin-topbar-menu__icon" viewBox="0 0 24 24" width="22" height="22" fill="none" aria-hidden="true" focusable="false">
                            <path d="M4 7h16M4 12h11M4 17h16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </button>

                    {{-- <div class="admin-topbar-context">
                        <span class="admin-topbar-overline">Quin Salon</span>
                        <span class="admin-topbar-crumb">@yield('title', 'Panel Administrasi')</span>
                    </div> --}}
                </div>

                <div class="admin-topbar-user-guest">
                    {{-- <span class="admin-topbar-edition" aria-hidden="true">N° 02 &mdash; Console</span> --}}

                    {{-- <a href="{{ route('home') }}" class="admin-topbar-link d-none d-md-inline-flex" target="_blank" rel="noopener">
                        <span>Lihat situs</span>
                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a> --}}

                    <div class="admin-topbar-clock" role="group" aria-label="Waktu saat ini, WIB (Asia/Jakarta)">
                        <span class="admin-topbar-clock__date">
                            <span class="admin-topbar-clock__date-full" data-admin-clock-date-full>{{ $adminNow->translatedFormat('l, j F') }}</span>
                            <span class="admin-topbar-clock__date-short" data-admin-clock-date-short>{{ $adminNow->translatedFormat('D, j M') }}</span>
                        </span>
                        <span class="admin-topbar-clock__time">
                            <i class="bi bi-clock" aria-hidden="true"></i>
                            <span data-admin-clock-time>{{ $adminNow->format('H:i') }}</span>
                            <span class="admin-topbar-clock__zone">WIB</span>
                        </span>
                    </div>

                    <div class="admin-topbar-user" role="group" aria-label="Akun administrator">
                        <div class="admin-account-menu">
                            <button
                                type="button"
                                class="admin-topbar-avatar admin-account-toggle"
                                id="admin-account-toggle"
                                aria-label="Menu akun administrator"
                                aria-haspopup="true"
                                aria-expanded="false"
                                aria-controls="admin-account-card"
                                aria-hidden="true"
                                disabled
                            >
                                <span aria-hidden="true">{{ strtoupper(substr($adminDisplayName, 0, 1)) }}</span>
                                <span class="admin-account-caret" aria-hidden="true">
                                    <i class="bi bi-chevron-right"></i>
                                </span>
                            </button>

                            <div class="admin-account-card" id="admin-account-card" hidden>
                                <a href="{{ route('settings.edit') }}" class="admin-account-card__item">
                                    <span class="admin-account-card__icon" aria-hidden="true">
                                        <i class="bi bi-gear"></i>
                                    </span>
                                    <span>Setting</span>
                                </a>

                                <form method="POST" action="{{ route('admin.logout') }}" class="admin-account-card__form">
                                    @csrf
                                    <button type="submit" class="admin-account-card__item admin-account-card__item--danger">
                                        <span class="admin-account-card__icon" aria-hidden="true">
                                            <i class="bi bi-box-arrow-right"></i>
                                        </span>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <span class="admin-topbar-user-copy">
                            <span class="admin-topbar-user-name">{{ $adminDisplayName }}</span>
                            <span class="admin-topbar-user-role">{{ Auth::user()->role->role_name ?? 'Admin' }}</span>
                        </span>
                    </div>
                </div>
            </header>

            <main>
                @if(session('session_expired'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="bi bi-clock-history me-1"></i>
                        {{ session('session_expired') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            @include('admin.layouts.__footer')
        </div>
    </div>


    <script defer src="{{ asset('assets/admin/static/js/components/dark.js') }}"></script>
    <script defer src="{{ asset('assets/admin/compiled/js/app.js') }}"></script>
    <script defer src="{{ asset('assets/admin/js/admin-ui.js') }}?v={{ filemtime(public_path('assets/admin/js/admin-ui.js')) }}"></script>

    @yield('script')
</body>
</html>
