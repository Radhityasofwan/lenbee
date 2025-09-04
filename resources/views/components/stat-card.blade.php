@props([
  'label' => '',
  'value' => '',
  'icon' => null,
  'trend' => null,   // e.g. +12%, -3%
  'hint'  => null,
  'href'  => null,
])

<x-card :href="$href" :clickable="filled($href)" variant="soft" :icon="$icon" class="relative">
  <div class="flex items-center justify-between">
    <div>
      <div class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $label }}</div>
      <div class="mt-1 text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $value }}</div>
      @if($hint)
        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $hint }}</div>
      @endif
    </div>

    @if($trend)
      <div class="text-xs px-2 py-1 rounded-full border {{ str_starts_with($trend,'-') ? 'text-red-600 border-red-200 dark:border-red-900' : 'text-green-600 border-green-200 dark:border-green-900' }}">
        {{ $trend }}
      </div>
    @endif
  </div>
</x-card>
