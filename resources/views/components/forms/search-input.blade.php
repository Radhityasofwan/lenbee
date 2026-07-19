@props([
 'name'  => 'q',
 'value'  => '',
 'placeholder' => 'Cari…',
 'resetHref' => null,
 'submitLabel' => 'Cari',
 'clearLabel' => 'Hapus',
])

<div class="flex flex-wrap items-center gap-2">
 <label for="search-input-{{ $name }}" class="sr-only">Pencarian</label>

 <div class="relative">
  <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
   <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
    <path d="M15.5 14h-.79l-.28-.27a6.471 6.471 0 0 0 1.57-4.23C16 6.01 13.99 4 11.5 4S7 6.01 7 9.5 9.01 15 11.5 15c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l4.25 4.25L19.75 18 15.5 14Zm-4 0C9.01 14 7 11.99 7 9.5S9.01 5 11.5 5 16 7.01 16 9.5 13.99 14 11.5 14Z"/>
   </svg>
  </span>
  <input
   id="search-input-{{ $name }}"
   name="{{ $name }}"
   value="{{ $value }}"
   placeholder="{{ $placeholder }}"
   class="pl-10 pr-3 py-2 w-72 sm:w-80 rounded-2xl bg-white/80 border border-slate-200/70 focus:outline-none focus:ring-2 focus:ring-brand-400 text-slate-700 placeholder-slate-400"
   x-data
  />
 </div>

 <button type="submit"
   class="inline-flex items-center gap-2 px-3 py-2 rounded-2xl bg-gradient-to-r from-blue-500 to-sky-400 text-white text-sm font-semibold shadow-sm shadow-brand-soft hover:brightness-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-400 transition">
  {{ $submitLabel }}
 </button>

 @if ($resetHref && filled($value))
  <a href="{{ $resetHref }}"
   class="inline-flex items-center gap-2 px-3 py-2 rounded-2xl bg-white rounded-3xl border-2 border-[#f0ece6] shadow-[0_2px_12px_rgba(0,0,0,.04)] text-sm font-semibold hover:bg-slate-100 transition-colors transition">
   {{ $clearLabel }}
  </a>
 @endif
</div>
