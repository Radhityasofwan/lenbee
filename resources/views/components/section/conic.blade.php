{{-- Lenbee Design: Section wrapper (replaces conic legacy) --}}
@props([
 'variant' => 'default',
 'density' => 'normal',
 'position' => 'top-right',
 'animate' => false,
 'size'  => 'md',
 'surface' => true,
 'ring'  => true,
])

@php
$surfaceClass = $surface
 ? 'bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_3px_16px_rgba(0,0,0,.03)] p-5 sm:p-6'
 : '';
@endphp

<div {{ $attributes->merge(['class' => $surfaceClass]) }}>
 {{ $slot }}
</div>
