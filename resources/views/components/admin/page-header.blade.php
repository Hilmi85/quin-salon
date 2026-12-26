@props([
    'title',
    'eyebrow' => 'Panel administrasi',
    'description' => null,
])

<header {{ $attributes->class(['admin-page-head']) }}>
    <div class="admin-page-head__copy">
        <span class="admin-page-head__eyebrow">{{ $eyebrow }}</span>
        <h1 class="admin-page-head__title">{{ $title }}</h1>
        @if($description)
            <p class="admin-page-head__desc">{{ $description }}</p>
        @endif
    </div>

    @if(trim((string) $slot) !== '')
        <div class="admin-page-head__actions">
            {{ $slot }}
        </div>
    @endif
</header>
