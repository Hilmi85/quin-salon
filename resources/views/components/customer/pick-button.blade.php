@props([
    'pickId',
    'pickType' => 'item',
    'name',
    'price' => 0,
    'unit' => null,
    'url',
    'image' => null,
    'meta' => null,
    'label' => 'Tambah ke daftar',
    'variant' => 'card',
])

<button
    type="button"
    {{ $attributes->class([
        'qs-item-pick' => $variant === 'card',
        'btn btn-brand-outline btn-lg w-100 qs-detail-pick' => $variant === 'detail',
    ]) }}
    data-pick-add
    data-pick-id="{{ $pickId }}"
    data-pick-type="{{ $pickType }}"
    data-pick-name="{{ $name }}"
    data-pick-price="{{ (float) $price }}"
    data-pick-unit="{{ $unit }}"
    data-pick-url="{{ $url }}"
    @if($image) data-pick-image="{{ $image }}" @endif
    @if($meta) data-pick-meta="{{ $meta }}" @endif
    aria-label="Tambahkan {{ $name }} ke daftar pilihan"
>
    <i class="fa fa-bag-shopping" aria-hidden="true"></i>
    <span data-pick-add-label>{{ $label }}</span>
</button>
