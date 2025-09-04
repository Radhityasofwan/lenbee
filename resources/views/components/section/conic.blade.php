@props([
    'variant'  => 'default',
    'density'  => 'normal',
    'position' => 'top-right',
    'animate'  => false,
    'count'    => 2,     // jumlah gumpalan dekoratif
    'size'     => 'md',  // sm | md | lg | xl
    'surface'  => true,  // true = tampil sebagai permukaan/card; false = aksen latar murni
    'ring'     => true,  // tampilkan ring halus di permukaan
])

@php
    // Mapping varian -> utilitas blob statis (aman dari purge)
    $palettes = [
        'default' => ['blob-brand-500-30', 'blob-secondary-500-30', 'blob-accent-500-30'],
        'cool'    => ['blob-sky-500-30', 'blob-cyan-500-30', 'blob-violet-500-30'],
        'warm'    => ['blob-rose-500-30', 'blob-amber-500-30', 'blob-orange-500-30'],
        'success' => ['blob-emerald-500-30', 'blob-lime-500-30', 'blob-green-500-30'],
        'danger'  => ['blob-rose-500-30', 'blob-red-500-30', 'blob-pink-500-30'],
    ];
    $baseColors = $palettes[$variant] ?? $palettes['default'];

    // Blur/intensitas dekorasi
    $densities = [ 'soft' => 'blur-3xl', 'normal' => 'blur-2xl', 'strong' => 'blur-xl' ];
    $blurClass = $densities[$density] ?? $densities['normal'];

    // Ukuran gumpalan
    $sizes = [
        'sm' => 'h-[360px] w-[360px]',
        'md' => 'h-[500px] w-[500px]',
        'lg' => 'h-[640px] w-[640px]',
        'xl' => 'h-[800px] w-[800px]',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];

    // Animasi (motion-safe + prefer-reduced-motion aware)
    $animClass = $animate ? 'motion-safe:animate-[spin_25s_linear_infinite] motion-reduce:animate-none' : '';

    // Posisi pasangan blob
    $positions = [
        'top-right'    => ['top-0 right-0 translate-x-1/2 -translate-y-1/2', 'bottom-0 left-0 -translate-x-1/3 translate-y-1/3'],
        'top-left'     => ['top-0 left-0 -translate-x-1/2 -translate-y-1/2', 'bottom-0 right-0 translate-x-1/3 translate-y-1/3'],
        'bottom-right' => ['bottom-0 right-0 translate-x-1/3 translate-y-1/3', 'top-0 left-0 -translate-x-1/2 -translate-y-1/2'],
        'bottom-left'  => ['bottom-0 left-0 -translate-x-1/3 translate-y-1/3', 'top-0 right-0 translate-x-1/2 -translate-y-1/2'],
        'center'       => ['top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2', 'bottom-0 right-0 translate-x-1/2 translate-y-1/2'],
    ];
    $posClasses = $positions[$position] ?? $positions['top-right'];

    // Kelas permukaan (opsional)
    $surfaceClasses = $surface
        ? 'surface-soft ' . ($ring ? 'ring-1 ring-slate-900/5 dark:ring-white/10 ' : '') . 'shadow-sm'
        : ''; // pure background accent
@endphp

<section {{ $attributes->class([
    'relative overflow-hidden rounded-3xl p-6 sm:p-8',
    $surfaceClasses,
]) }}>
    {{-- Dekorasi conic/blur (non-interaktif) --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 {{ $animClass }}">
        @for ($i = 0; $i < min($count, count($baseColors)); $i++)
            <div class="absolute {{ $sizeClass }} rounded-full
                        {{ $baseColors[$i] }}
                        {{ $blurClass }}
                        {{ $posClasses[$i % count($posClasses)] ?? '' }}">
            </div>
        @endfor
    </div>

    {{-- Konten --}}
    <div class="relative">
        {{ $slot }}
    </div>
</section>
