{{-- resources/views/components/quick-actions.blade.php --}}
@props([
    'title' => 'Quick actions',
    /**
     * items: [
     *   [
     *     'label'  => 'Buat Tugas',
     *     'route'  => 'teacher.assignments.create',
     *     'params' => [],               // optional
     *     'icon'   => null,             // optional: raw SVG string
     *     'class'  => 'text-accent-500' // optional: icon color utility
     *   ],
     *   ...
     * ]
     */
    'items' => [],
])

@php
    // Filter hanya route yang tersedia
    $resolved = collect($items)
        ->filter(fn($i) => isset($i['route']) && Route::has($i['route']))
        ->values();

    // Helper: render icon (pakai svg default jika tidak ada)
    $renderIcon = function(array $it) {
        if (!empty($it['icon'])) {
            return $it['icon']; // raw svg string
        }
        $cls = 'w-4 h-4 '.($it['class'] ?? 'text-slate-500');
        return <<<SVG
            <svg class="$cls" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6Z"/>
            </svg>
        SVG;
    };
@endphp

<div x-data="{ open:false }" class="relative" @keydown.escape.stop="open=false">
    <button type="button"
            @click="open = !open"
            :aria-expanded="open"
            aria-haspopup="menu"
            class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-brand-500 text-white text-sm font-medium
                   hover:bg-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-400">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11 11V5h2v6h6v2h-6v6h-2v-6H5v-2h6Z"/></svg>
        <span class="hidden sm:inline">New</span>
    </button>

    <div x-cloak x-show="open" x-transition.origin.top.right
         @click.outside="open=false"
         class="absolute right-0 mt-2 w-56 rounded-xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl border border-slate-200/70 dark:border-slate-700/70 shadow-lg overflow-hidden">
        <div class="px-3 py-2 text-xs uppercase tracking-wider text-slate-400">{{ $title }}</div>

        <ul class="py-1 text-sm">
            @forelse ($resolved as $it)
                @php
                    $href = route($it['route'], $it['params'] ?? []);
                @endphp
                <li>
                    <a href="{{ $href }}" class="flex items-center gap-2 px-3 py-2 hover:bg-slate-50/70 dark:hover:bg-slate-800/60">
                        {!! $renderIcon($it) !!}
                        {{ $it['label'] ?? $it['route'] }}
                    </a>
                </li>
            @empty
                <li class="px-3 py-2 text-slate-400">Tidak ada aksi cepat</li>
            @endforelse

            {{-- Slot opsional untuk aksi ekstra khusus halaman --}}
            {{ $slot }}
        </ul>
    </div>
</div>
