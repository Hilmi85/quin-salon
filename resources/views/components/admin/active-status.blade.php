@props([
    'active',
    'activeDescription' => 'Data digunakan oleh sistem.',
    'inactiveDescription' => 'Data tetap tersimpan, tetapi tidak digunakan oleh sistem.',
])

@php
    $isActive = (bool) $active;
    $label = $isActive ? 'Aktif' : 'Tidak Aktif';
    $description = $isActive ? $activeDescription : $inactiveDescription;
@endphp

<span
    {{ $attributes->class(['admin-state', 'is-active' => $isActive, 'is-inactive' => ! $isActive]) }}
    title="{{ $description }}"
>
    <span class="admin-state__dot" aria-hidden="true"></span>
    {{ $label }}
    <span class="visually-hidden">— {{ $description }}</span>
</span>
