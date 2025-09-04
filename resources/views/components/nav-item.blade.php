@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center px-3 py-2 rounded bg-blue-50 text-blue-700 font-semibold'
            : 'flex items-center px-3 py-2 rounded hover:bg-gray-100 text-gray-800';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
