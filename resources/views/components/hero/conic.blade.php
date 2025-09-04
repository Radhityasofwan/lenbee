@props([
    'title'    => 'Judul Hero Utama',
    'subtitle' => 'Subtitle yang menjelaskan nilai utama.',

    // Props visual ke section
    'variant'  => 'cool',
    'density'  => 'normal',
    'position' => 'top-left',
    'size'     => 'xl',      // hero cenderung besar
    'surface'  => false,     // >>> hero sebagai latar colorful (bukan card)
    'ring'     => false,     // tidak perlu ring pada latar

    // Tata letak
    'layout'   => 'split',   // 'split' | 'center'
])

@php
    $layoutClasses = [
        'split'  => 'grid gap-8 md:grid-cols-2 items-center',
        'center' => 'flex flex-col items-center text-center max-w-3xl mx-auto',
    ];
    $layoutClass = $layoutClasses[$layout] ?? $layoutClasses['split'];

    // ID aman untuk heading (a11y)
    $titleText = is_string($title) ? $title : 'hero';
    $titleId = 'hero-title-'.\Illuminate\Support\Str::slug($titleText);
@endphp

<x-section.conic
    :variant="$variant"
    :density="$density"
    :position="$position"
    :size="$size"
    :surface="$surface"
    :ring="$ring"
    role="region"
    aria-labelledby="{{ $titleId }}"
    {{ $attributes->class('p-6 sm:p-8 lg:p-10') }}
>
    <div class="{{ $layoutClass }}">
        {{-- Bagian Teks --}}
        <div>
            <h1 id="{{ $titleId }}" class="text-2xl sm:text-3xl lg:text-4xl font-semibold tracking-tight text-slate-900 dark:text-white">
                {{ $title }}
            </h1>
            <p class="mt-2 text-sm sm:text-base text-slate-600 dark:text-slate-300 max-w-prose">
                {{ $subtitle }}
            </p>
            @isset($actions)
                <div class="mt-4 flex flex-wrap gap-2 @if($layout === 'center') justify-center @endif">
                    {{ $actions }}
                </div>
            @endisset
        </div>

        {{-- Visual (hanya layout split) --}}
        @if ($layout === 'split' && $slot->isNotEmpty())
            <div class="md:justify-self-end w-full max-w-md">
                <div class="glass rounded-2xl p-4 sm:p-5 shadow-lg bg-white/60 dark:bg-slate-900/50">
                    {{ $slot }}
                </div>
            </div>
        @endif
    </div>
</x-section.conic>
