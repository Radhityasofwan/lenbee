@props(['action' => Route::has('search') ? route('search') : url('/search'), 'name' => 'q', 'placeholder' => 'Cari program, materi, tugas…', 'suggestions' => []])

<div x-data="{ q:'', open:false }" class="relative">
    <form :action="'{{ $action }}'" method="GET" class="relative" @submit="open=false">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79L20 21.5 21.5 20 15.5 14Zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14Z"/>
            </svg>
        </span>
        <input
            name="{{ $name }}"
            x-model="q"
            @focus="open = true"
            @blur="setTimeout(()=>open=false,120)"
            type="text"
            placeholder="{{ $placeholder }}"
            class="w-full pl-10 pr-12 py-2 rounded-full bg-white/70 dark:bg-slate-800/70 border border-slate-200/70 dark:border-slate-700/70
                   text-sm text-slate-700 dark:text-slate-200 placeholder-slate-400
                   focus:outline-none focus:ring-2 focus:ring-brand-400"
            autocomplete="off"
        />
        <button type="button" x-show="q.length" @click="q=''"
                class="absolute right-2 top-1/2 -translate-y-1/2 p-1 rounded-full text-slate-400 hover:bg-slate-100/70 dark:hover:bg-slate-700/70"
                aria-label="Clear">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M18.3 5.71 12 12l6.3 6.29-1.41 1.42L10.59 13.4 4.3 19.71 2.89 18.3 9.18 12 2.89 5.71 4.3 4.29 10.59 10.6l6.3-6.31 1.41 1.42z"/>
            </svg>
        </button>
    </form>

    {{-- Saran cepat berbasis role --}}
    <div x-cloak x-show="open"
         class="absolute mt-2 w-full rounded-xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl border border-slate-200/60 dark:border-slate-700/60 shadow-lg overflow-hidden">
        <div class="px-3 py-2 text-xs uppercase tracking-wider text-slate-400">Saran cepat</div>
        <ul class="max-h-56 overflow-auto text-sm">
            @foreach($suggestions as $s)
                <li>
                    <a href="{{ $s['href'] }}" class="flex items-center gap-2 px-3 py-2 hover:bg-slate-50/70 dark:hover:bg-slate-800/60">
                        <span class="inline-block w-3.5 h-3.5 rounded-full {{ $s['dot'] }}"></span>
                        {{ $s['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
