@props([
  // menggunakan public properties dari class: $variant, $title, $subtitle, $icon,
  // $href, $clickable, $loading, $padding, $rounded, $shadow, $border
  // serta variabel turunan dari class: $wrapper, $node
])

<{{ $node }}
  @if($node === 'a') href="{{ $href }}" @endif
  {{ $attributes->merge([
      'class' => $wrapper.' group focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 relative'
  ]) }}
  aria-busy="{{ $loading ? 'true' : 'false' }}"
>

  {{-- Header --}}
  @if($title || $subtitle || isset($header) || isset($actions))
    <div class="flex items-start justify-between {{ $padding }} pb-0">
      <div class="min-w-0">
        @if($title || isset($header))
          <div class="flex items-center gap-2">
            @if($icon)
              <x-icon name="{{ $icon }}" class="w-5 h-5 text-gray-500 dark:text-gray-400" />
            @endif
            <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100 truncate">
              {{ $title ?? $header }}
            </h3>
          </div>
        @endif

        @if($subtitle)
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            {{ $subtitle }}
          </p>
        @endif
      </div>

      @isset($actions)
        <div class="ml-4 flex-shrink-0">
          {{ $actions }}
        </div>
      @endisset
    </div>
  @endif

  {{-- Body --}}
  <div class="{{ $padding }}">
    {{ $slot }}
  </div>

  {{-- Footer --}}
  @isset($footer)
    <div class="border-t border-gray-100 dark:border-gray-900 {{ $padding }} pt-4 -mt-4">
      {{ $footer }}
    </div>
  @endisset

  {{-- Loading overlay --}}
  @if($loading)
    <div class="absolute inset-0 bg-white/60 dark:bg-gray-950/60 backdrop-blur-sm flex items-center justify-center">
      <svg class="animate-spin h-5 w-5 text-gray-600" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
      </svg>
      <span class="sr-only">Loading…</span>
    </div>
  @endif

</{{ $node }}>
