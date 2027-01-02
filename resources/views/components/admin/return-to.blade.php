@props([
    'fallback',
    'tableKey' => null,
])

<input
    type="hidden"
    name="return_to"
    value="{{ old('return_to', \App\Support\AdminTable::returnUrl(request(), $fallback, $tableKey)) }}"
>
