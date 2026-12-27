@props([
    'action',
    'paginator',
    'searchPlaceholder' => 'Cari data...',
    'showSearch' => true,
    'filterId' => 'admin-table-filters',
])

@php
    $firstItem = method_exists($paginator, 'firstItem')
        ? $paginator->firstItem()
        : ($paginator->count() > 0 ? 1 : 0);
    $lastItem = method_exists($paginator, 'lastItem')
        ? $paginator->lastItem()
        : $paginator->count();
    $total = method_exists($paginator, 'total')
        ? $paginator->total()
        : $paginator->count();
    $activeFilterCount = collect(
        request()->except([
            'page',
            'per_page',
        ])
    )
        ->filter(fn ($value) => filled($value))
        ->count();
    $hasActiveFilter = $activeFilterCount > 0;
    $selectedPerPage = \App\Support\AdminTable::perPage(request());
@endphp

<div class="admin-table-tools">
    <form action="{{ $action }}" method="GET" class="admin-table-tools__form">
        <div class="admin-table-tools__bar">
            @if($showSearch)
                <div class="admin-table-tools__search">
                    <i class="bi bi-search admin-table-tools__search-icon" aria-hidden="true"></i>
                    <label for="{{ $attributes->get('search-id', 'table-search') }}" class="visually-hidden">
                        Pencarian
                    </label>
                    <input
                        type="search"
                        id="{{ $attributes->get('search-id', 'table-search') }}"
                        name="search"
                        class="form-control"
                        value="{{ \App\Support\AdminTable::search(request()) ?? '' }}"
                        placeholder="{{ $searchPlaceholder }}"
                    >
                </div>
            @endif

            <button
                type="button"
                class="admin-table-tools__toggle"
                data-bs-toggle="collapse"
                data-bs-target="#{{ $filterId }}"
                aria-expanded="{{ $hasActiveFilter ? 'true' : 'false' }}"
                aria-controls="{{ $filterId }}"
            >
                <i class="bi bi-funnel" aria-hidden="true"></i>
                <span>Filter</span>
                @if($hasActiveFilter)
                    <span class="admin-table-tools__toggle-count">{{ $activeFilterCount }}</span>
                @endif
            </button>

            <div class="admin-table-tools__meta">
                <span class="admin-table-tools__count">{{ number_format($total, 0, ',', '.') }} data</span>
                <span class="admin-table-tools__range">
                    Menampilkan {{ $firstItem ?: 0 }}&ndash;{{ $lastItem ?: 0 }} dari {{ number_format($total, 0, ',', '.') }}
                </span>
                @if($hasActiveFilter)
                    <span class="admin-table-tools__badge">{{ $activeFilterCount }} filter aktif</span>
                @endif
            </div>
        </div>

        <div
            id="{{ $filterId }}"
            class="collapse admin-table-tools__more {{ $hasActiveFilter ? 'show' : '' }}"
        >
            <div class="admin-table-filter-fields">
                {{ $slot }}

                <div class="admin-table-filter-field admin-table-filter-per-page">
                    <label
                        for="{{ $attributes->get('per-page-id', 'table-per-page') }}"
                        class="form-label"
                    >
                        Baris per halaman
                    </label>
                    <select
                        id="{{ $attributes->get('per-page-id', 'table-per-page') }}"
                        name="per_page"
                        class="form-select"
                    >
                        @foreach(\App\Support\AdminTable::PER_PAGE_OPTIONS as $option)
                            <option
                                value="{{ $option }}"
                                @selected($selectedPerPage === $option)
                            >
                                {{ $option }} data
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="admin-table-filter-actions">
                    <button type="submit" class="btn btn-primary">
                        Terapkan
                    </button>

                    @if($hasActiveFilter || request()->has('per_page'))
                        <a href="{{ $action }}" class="btn btn-light border">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>
