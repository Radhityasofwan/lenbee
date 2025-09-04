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
        'class' => 'w-full border-neutral-300/50 focus:border-brand-500 focus:ring-brand-500 rounded-lg shadow-sm bg-white/50 placeholder:text-neutral-500 text-neutral-800' . ($icon ? ' pl-10' : '')
    ]) !!}>
</div>