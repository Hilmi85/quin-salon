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

                    <div class="admin-topbar-context">
                        <span class="admin-topbar-overline">Quin Salon</span>
                        <span class="admin-topbar-crumb">@yield('title', 'Panel Administrasi')</span>
                    </div>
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
                        <span class="admin-topbar-avatar" aria-hidden="true">{{ strtoupper(substr($adminDisplayName, 0, 1)) }}</span>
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

    <script>
        // Muat ulang halaman admin bila dipulihkan dari back-forward cache
        // setelah logout/idle timeout agar data admin tidak tampil kembali.
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });

        // Cegah zoom out/pinch pada halaman tabel katalog (Kategori, Jenis,
        // Item, Paket Bundling) tanpa mengganggu gulir halaman dan tabel.
        (function () {
            if (!document.documentElement.classList.contains('admin-lock-zoom')) {
                return;
            }

            if (window.matchMedia && !window.matchMedia('(max-width: 767.98px)').matches) {
                return;
            }

            document.addEventListener('gesturestart', function (event) {
                event.preventDefault();
            }, { passive: false });

            document.addEventListener('touchmove', function (event) {
                if (event.touches && event.touches.length > 1) {
                    event.preventDefault();
                }
            }, { passive: false });
        })();
    </script>

    <script defer src="{{ asset('assets/admin/static/js/components/dark.js') }}"></script>
    <script defer src="{{ asset('assets/admin/compiled/js/app.js') }}"></script>

    <script>
        (function () {
            var sidebar = document.getElementById('sidebar');
            if (!sidebar || !window.matchMedia) {
                return;
            }

            var desktop = window.matchMedia('(min-width: 1200px)');

            function lockSidebar() {
                if (!desktop.matches) {
                    return;
                }

                sidebar.classList.add('active');
                sidebar.classList.remove('inactive');

                var backdrop = document.querySelector('.sidebar-backdrop');
                if (backdrop) {
                    backdrop.remove();
                }
                document.body.style.overflowY = '';
            }

            lockSidebar();
            if (typeof desktop.addEventListener === 'function') {
                desktop.addEventListener('change', lockSidebar);
            } else if (typeof desktop.addListener === 'function') {
                desktop.addListener(lockSidebar);
            }

            sidebar.addEventListener('click', function (event) {
                if (desktop.matches && event.target.closest('.burger-btn')) {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    lockSidebar();
                }
            }, true);
        })();
    </script>

    <script>
        (function () {
            var clock = document.querySelector('.admin-topbar-clock');
            if (!clock || typeof Intl === 'undefined') {
                return;
            }

            var fullEl = clock.querySelector('[data-admin-clock-date-full]');
            var shortEl = clock.querySelector('[data-admin-clock-date-short]');
            var timeEl = clock.querySelector('[data-admin-clock-time]');
            if (!fullEl || !shortEl || !timeEl) {
                return;
            }

            var dateFull, dateShort, timeFormat;
            try {
                dateFull = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', weekday: 'long', day: 'numeric', month: 'long' });
                dateShort = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', weekday: 'short', day: 'numeric', month: 'short' });
                timeFormat = new Intl.DateTimeFormat('en-GB', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' });
            } catch (error) {
                return;
            }

            function render() {
                var now = new Date();
                var hour = '';
                var minute = '';

                timeFormat.formatToParts(now).forEach(function (part) {
                    if (part.type === 'hour') {
                        hour = part.value;
                    }
                    if (part.type === 'minute') {
                        minute = part.value;
                    }
                });

                fullEl.textContent = dateFull.format(now);
                shortEl.textContent = dateShort.format(now);
                timeEl.textContent = hour + ':' + minute;
            }

            render();
            window.setInterval(render, 1000);
        })();
    </script>

    @yield('script')
</body>
</html>
