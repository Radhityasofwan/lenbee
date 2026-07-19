@props(['active'])

@php
$classes = ($active ?? false)
   ? 'flex items-center px-3 py-2 rounded-2xl bg-blue-100 text-brand-900 font-semibold'
   : 'flex items-center px-3 py-2 rounded-2xl hover:bg-slate-100 text-slate-800';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
 {{ $slot }}
</a>
