@props([
 'name',
 'id' => null,
])

@php
 $selectId = $id ?: 'select-' . $name;
@endphp

<select
 id="{{ $selectId }}"
 name="{{ $name }}"
 {{ $attributes->merge([
  'class' => 'w-full rounded-2xl bg-white/80 border border-slate-200/70 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 text-slate-700',
 ]) }}
>
 {{ $slot }}
</select>
