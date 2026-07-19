@props([
 'active' => false,
 'href' => '#',
 'title' => '',
 'icon' => null
])

@php
// Kelas dasar untuk layout, spasi, dan transisi
$baseClasses = 'flex items-center justify-start gap-4 rounded-lg px-3 py-2.5 transition-colors duration-200 hover:bg-white/10';

// Kelas dinamis berdasarkan state aktif/tidak aktif
$activeClasses = ($active ?? false)
 ? 'bg-blue-100 text-white ring-1 ring-brand-200/60 font-semibold' // State Aktif
 : 'text-slate-100';      // State Default

$classes = $baseClasses . ' ' . $activeClasses;
@endphp

<a {{ $attributes->merge(['class' => $classes, 'href' => $href, 'title' => $title]) }}>
 {{-- Slot untuk Ikon --}}
 @if(isset($icon))
  {{ $icon }}
 @endif

 {{-- Slot untuk Teks (dengan logika hover) --}}
 <span class="truncate whitespace-nowrap lg:opacity-0 lg:group-hover:opacity-100 lg:group-[.expanded]:opacity-100 transition-opacity duration-200">
  {{ $slot }}
 </span>
</a>
