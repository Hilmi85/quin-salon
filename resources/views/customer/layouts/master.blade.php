@include('customer.layouts.__header')

@php
    $qsRouteName = request()->route()?->getName() ?? 'customer';
    $qsUsesCatalogDetailStyle = in_array($qsRouteName, ['catalog.skincare.detail', 'catalog.treatment'], true);
@endphp

<body
    class="customer-site qs-page-{{ str_replace('.', '-', $qsRouteName) }}{{ $qsUsesCatalogDetailStyle ? ' qs-page-catalog-item' : '' }}"
    data-qs-theme="rose"
>
    <a class="qs-skip-link" href="#main-content">Lewati ke konten utama</a>

    @include('customer.layouts.__navbar')

    <main id="main-content" class="min-vh-content" tabindex="-1">
        @yield('content')
    </main>

    @include('customer.layouts.__footer')

    @include('customer.layouts.__picklist')
    @include('customer.layouts.__lightbox')

    <button type="button" class="btn btn-brand back-to-top" aria-label="Kembali ke atas">
        <i class="fa fa-arrow-up" aria-hidden="true"></i>
    </button>

    @if(session('success') || session('error') || session('session_expired'))
        <div class="toast-container position-fixed end-0 p-3 qs-toast-stack">
            <div id="sessionToast" class="toast qs-toast border-0 shadow-brand" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4500">
                <div class="toast-header {{ session('success') ? 'bg-success text-white' : (session('session_expired') ? 'bg-warning text-dark' : 'bg-danger text-white') }}">
                    <i class="fa {{ session('success') ? 'fa-circle-check' : (session('session_expired') ? 'fa-clock' : 'fa-circle-exclamation') }} me-2" aria-hidden="true"></i>
                    <strong class="me-auto">{{ session('success') ? 'Berhasil' : (session('session_expired') ? 'Sesi diperbarui' : 'Perhatian') }}</strong>
                    <button type="button" class="btn-close {{ session('success') || !session('session_expired') ? 'btn-close-white' : '' }}" data-bs-dismiss="toast" aria-label="Tutup"></button>
                </div>
                <div class="toast-body bg-white text-dark">
                    {{ session('success') ?? session('error') ?? session('session_expired') }}
                </div>
            </div>
        </div>
    @endif

    <script defer src="{{ asset('assets/customer/js/main.min.js') }}?v={{ filemtime(public_path('assets/customer/js/main.min.js')) }}"></script>

    @yield('script')
</body>
</html>
