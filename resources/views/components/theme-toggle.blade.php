{{-- resources/views/components/theme-toggle.blade.php --}}
<div class="px-3 pt-2 pb-3">
    <button
        type="button"
        class="w-full inline-flex items-center gap-3 px-3 py-2 rounded-xl
               bg-white/10 hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/40
               motion-safe:transition"
        :aria-pressed="(theme?.dark === true).toString()"
        @click="theme.dark = !theme.dark"
        title="Toggle tema"
    >
        {{-- Ikon --}}
        <svg x-show="theme?.dark === true" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
        </svg>
        <svg x-show="theme?.dark !== true" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <circle cx="12" cy="12" r="4" stroke-width="1.8"/>
            <path stroke-linecap="round" stroke-width="1.8" d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
        </svg>

        <span class="truncate hidden lg:inline group-hover:inline">
            <span x-show="theme?.dark === true" x-cloak>Mode Gelap</span>
            <span x-show="theme?.dark !== true" x-cloak>Mode Terang</span>
        </span>
        <span class="ml-auto text-xs rounded-full px-2 py-0.5 bg-white/20 hidden lg:inline group-hover:inline"
              x-text="theme?.dark ? 'On' : 'Off'"></span>
    </button>
</div>
