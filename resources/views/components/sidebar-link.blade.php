@props(['active' => false])

@php
$classes = $active
    ? 'flex items-center gap-3 px-3 py-2 rounded-md bg-blue-600 text-white shadow-sm font-medium'
    : 'flex items-center gap-3 px-3 py-2 rounded-md hover:bg-gray-100 transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    @if (isset($icon))
        <span class="shrink-0 text-gray-500">{{ $icon }}</span>
    @endif
    <span class="truncate">{{ $slot }}</span>
</a>
