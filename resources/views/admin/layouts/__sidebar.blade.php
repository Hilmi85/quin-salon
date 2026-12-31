<aside id="sidebar" aria-label="Navigasi admin">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header">
            <div class="sidebar-topline">
                <a href="{{ route('dashboard') }}" class="sidebar-brand">
                    <span class="sidebar-brand-mark" aria-hidden="true">Q</span>
                    <span class="sidebar-brand-copy">
                        <span class="sidebar-brand-name">Quin Salon</span>
                        <span class="sidebar-brand-caption">Panel administrasi</span>
                    </span>
                </a>
            </div>

            <p class="sidebar-epigraph">Ruang kerja koleksi &amp; persewaan.</p>

            <div class="sidebar-tools">
                <span class="sidebar-tools-label">Tampilan</span>
                <div class="sidebar-tools-control" role="group" aria-label="Pengaturan tema">
                    <i class="bi bi-sun" aria-hidden="true"></i>
                    <div class="form-check form-switch">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="toggle-dark"
                            aria-label="Aktifkan mode gelap">
                        <label class="form-check-label" for="toggle-dark">Mode gelap</label>
                    </div>
                    <i class="bi bi-moon-stars" aria-hidden="true"></i>
                </div>
            </div>
        </div>

        <nav class="sidebar-menu" aria-label="Menu utama">
            <ul class="menu">
                <li class="sidebar-title">Ringkasan</li>
                <li class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}" class="sidebar-link" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                        <i class="bi bi-grid" aria-hidden="true"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-title">Katalog</li>
                <li class="sidebar-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <a href="{{ route('categories.index') }}" class="sidebar-link" @if(request()->routeIs('categories.*')) aria-current="page" @endif>
                        <i class="bi bi-tags" aria-hidden="true"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('item-types.*') ? 'active' : '' }}">
                    <a href="{{ route('item-types.index') }}" class="sidebar-link" @if(request()->routeIs('item-types.*')) aria-current="page" @endif>
                        <i class="bi bi-collection" aria-hidden="true"></i>
                        <span>Jenis</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('items.*') ? 'active' : '' }}">
                    <a href="{{ route('items.index') }}" class="sidebar-link" @if(request()->routeIs('items.*')) aria-current="page" @endif>
                        <i class="bi bi-bag" aria-hidden="true"></i>
                        <span>Item</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('bundles.*') ? 'active' : '' }}">
                    <a href="{{ route('bundles.index') }}" class="sidebar-link" @if(request()->routeIs('bundles.*')) aria-current="page" @endif>
                        <i class="bi bi-box2-heart" aria-hidden="true"></i>
                        <span>Paket Bundling</span>
                    </a>
                </li>

                <li class="sidebar-title">Konten</li>
                <li class="sidebar-item {{ request()->routeIs('testimonials.*') ? 'active' : '' }}">
                    <a href="{{ route('testimonials.index') }}" class="sidebar-link" @if(request()->routeIs('testimonials.*')) aria-current="page" @endif>
                        <i class="bi bi-card-text" aria-hidden="true"></i>
                        <span>Testimoni</span>
                    </a>
                </li>

                <li class="sidebar-title">Pengaturan</li>
                <li class="sidebar-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <a href="{{ route('settings.edit') }}" class="sidebar-link" @if(request()->routeIs('settings.*')) aria-current="page" @endif>
                        <i class="bi bi-gear" aria-hidden="true"></i>
                        <span>Pengaturan Situs</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <a href="{{ route('users.index') }}" class="sidebar-link" @if(request()->routeIs('users.*')) aria-current="page" @endif>
                        <i class="bi bi-people" aria-hidden="true"></i>
                        <span>Pengguna</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                    <a href="{{ route('roles.index') }}" class="sidebar-link" @if(request()->routeIs('roles.*')) aria-current="page" @endif>
                        <i class="bi bi-person-gear" aria-hidden="true"></i>
                        <span>Role</span>
                    </a>
                </li>

                <li class="sidebar-title">Akun</li>
                <li class="sidebar-item">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="sidebar-link">
                        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                        <span>Lihat Situs</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="sidebar-link">
                            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </li>
            </ul>
        </nav>

        @php
            $sidebarUserName = Auth::user()->fullname ?: Auth::user()->username ?: 'Administrator';
            $sidebarUserRole = Auth::user()->role->role_name ?? 'Admin';
        @endphp
        <div class="sidebar-account">
            <span class="sidebar-account__avatar" aria-hidden="true">{{ strtoupper(mb_substr($sidebarUserName, 0, 1)) }}</span>
            <span class="sidebar-account__copy">
                <strong>{{ $sidebarUserName }}</strong>
                <small>{{ $sidebarUserRole }}</small>
            </span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="sidebar-account__logout" aria-label="Keluar dari akun" title="Keluar">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                </button>
            </form>
        </div>

        <div class="sidebar-foot">
            <span>&copy; {{ now()->year }} Quin Salon. Hak Cipta Dilindungi</span>
        </div>
    </div>

    <a href="#" class="sidebar-edge-toggle burger-btn" aria-label="Tutup navigasi admin">
        <svg class="sidebar-edge-icon sidebar-edge-close" viewBox="0 0 24 24" width="17" height="17" fill="none" aria-hidden="true" focusable="false">
            <path d="M14.5 5.5 8 12l6.5 6.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <svg class="sidebar-edge-icon sidebar-edge-open" viewBox="0 0 24 24" width="17" height="17" fill="none" aria-hidden="true" focusable="false">
            <path d="M9.5 5.5 16 12l-6.5 6.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </a>
</aside>
