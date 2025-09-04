{{-- resources/views/components/toast.blade.php --}}
@props(['class' => ''])

<div
  x-data
  x-cloak
  x-show="$store.toast.open"
  x-transition.opacity.duration.250ms
  x-transition.scale.origin.top.right.duration.250ms
  class="fixed right-3 top-3 sm:right-4 sm:top-4 z-[60] w-[92vw] sm:w-auto max-w-sm pointer-events-none"
  aria-live="polite" aria-atomic="true" role="status"
  @keydown.escape.window="$store.toast.close()"
>
  @php
    $map = [
      'success' => 'bg-gradient-success-soft-26',
      'info'    => 'bg-gradient-info-soft-26',
      'warning' => 'bg-gradient-warning-soft-26',
      'error'   => 'bg-gradient-danger-soft-26',
    ];
  @endphp

  <div
    class="pointer-events-auto glass rounded-2xl shadow-lg backdrop-blur ring-1 ring-slate-900/5 dark:ring-white/10
           px-3 py-3 sm:px-4 sm:py-3 flex items-center gap-3 {{ $class }}"
    :class="{
      '{{$map['success']}} text-slate-900 dark:text-slate-100': $store.toast.type==='success',
      '{{$map['info']}}    text-slate-900 dark:text-slate-100': $store.toast.type==='info',
      '{{$map['warning']}} text-slate-900 dark:text-slate-100': $store.toast.type==='warning',
      '{{$map['error']}}   text-slate-900 dark:text-slate-100': $store.toast.type==='error'
    }"
  >
    <span class="sr-only" x-text="$store.toast.type"></span>

    {{-- ✅ ceklis hitam --}}
    <span x-show="$store.toast.type==='success'" class="shrink-0">
      <x-icon name="check" class="w-5 h-5 text-black dark:text-black" stroke-width="2"/>
    </span>

    {{-- ikon lain (pakai stok yang ada) --}}
    <span x-show="$store.toast.type==='error'" class="shrink-0">
      <x-icon name="x" class="w-5 h-5 text-white/90" stroke-width="2"/>
    </span>
    <span x-show="$store.toast.type==='warning'" class="shrink-0">
      <x-icon name="document-text" class="w-5 h-5 text-white/90" stroke-width="2"/>
    </span>
    <span x-show="$store.toast.type==='info'" class="shrink-0">
      <x-icon name="document-text" class="w-5 h-5 text-white/90" stroke-width="2"/>
    </span>

    <p class="text-sm font-medium break-words flex-1" x-text="$store.toast.text"></p>

    <button
      type="button"
      class="ml-1 inline-flex items-center justify-center rounded-full p-1.5 focus-ring hover-lift"
      @click="$store.toast.close()"
      aria-label="Tutup notifikasi"
    >
      <x-icon name="x" class="w-4 h-4" />
    </button>
  </div>
</div>
