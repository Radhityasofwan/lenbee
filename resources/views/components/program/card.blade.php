@props([
    'id'        => null,
    'title'     => 'Program Tanpa Judul',
    'desc'      => null,
    'thumbnail' => null,
    'route'     => null, // jika null & id tersedia, default ke route student.programs.show
    'meta'      => [],   // contoh: ['modul' => 12, 'durasi' => '6 jam', 'level' => 'Beginner']
])

@php
    $href = $route ?? ($id ? route('student.programs.show', $id) : null);
@endphp

<article
    {{ $attributes->class([
        'group relative h-full overflow-hidden rounded-2xl p-4 sm:p-5 transition',
        'surface-soft ring-1 ring-slate-900/5 dark:ring-white/10 shadow-sm',
        'hover:shadow-md hover:-translate-y-0.5'
    ]) }}
>
    {{-- Thumbnail (opsional) --}}
    @if ($thumbnail)
        <div class="mb-4 overflow-hidden rounded-xl aspect-[16/9] bg-slate-100 dark:bg-slate-800">
            <img src="{{ $thumbnail }}" alt="" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]">
        </div>
    @else
        <div class="mb-4 overflow-hidden rounded-xl aspect-[16/9] grid place-items-center bg-gradient-to-br from-brand-50 to-slate-100 dark:from-slate-800 dark:to-slate-900">
            <svg class="h-8 w-8 text-brand-500/70 dark:text-brand-300/70" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M4 6h16v2H4V6Zm0 5h16v2H4v-2Zm0 5h16v2H4v-2Z"/>
            </svg>
        </div>
    @endif

    <h3 class="font-semibold text-slate-800 dark:text-slate-100 line-clamp-2">
        @if ($href)
            <a href="{{ $href }}" class="outline-none focus-visible:ring-2 focus-visible:ring-brand-400 rounded">
                {{ $title }}
            </a>
        @else
            {{ $title }}
        @endif
    </h3>

    @if ($desc)
        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 line-clamp-3">{{ $desc }}</p>
    @endif

    {{-- Meta ringkas (opsional) --}}
    @if (!empty($meta))
        <div class="mt-3 flex flex-wrap gap-2">
            @foreach ($meta as $label => $value)
                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs surface-soft ring-1 ring-slate-900/5 dark:ring-white/10">
                    <span class="text-slate-500 dark:text-slate-400">{{ ucfirst($label) }}:</span>
                    <span class="ml-1 font-medium text-slate-700 dark:text-slate-200">{{ $value }}</span>
                </span>
            @endforeach
        </div>
    @endif

    {{-- CTA --}}
    @if ($href)
        <div class="mt-4">
            <a href="{{ $href }}"
               class="inline-flex items-center justify-center w-full px-3 py-2 rounded-lg bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
                Lihat Detail
            </a>
        </div>
    @endif
</article>
