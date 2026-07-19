@props([
 'disabled' => false,
 'icon' => null,
])
<div class="relative">
 @if ($icon)
  <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
   {{ $icon }}
  </div>
 @endif
 <input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge([
  'class' => 'w-full border-slate-200/70 focus:border-brand-500 focus:ring-brand-400 rounded-2xl shadow-sm bg-white/80 placeholder:text-slate-400 text-slate-800' . ($icon ? ' pl-10' : '')
 ]) !!}>
</div>
