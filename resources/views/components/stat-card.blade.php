@props([
 'label' => '',
 'value' => '',
 'icon' => null,
 'trend' => null, // e.g. +12%, -3%
 'hint' => null,
 'href' => null,
])

<x-card :href="$href" :clickable="filled($href)" variant="soft" :icon="$icon" class="relative">
 <div class="flex items-center justify-between">
 <div>
  <div class="text-xs uppercase tracking-wide text-slate-600">{{ $label }}</div>
  <div class="mt-1 text-3xl font-bold text-slate-900">{{ $value }}</div>
  @if($hint)
  <div class="mt-1 text-xs text-slate-600">{{ $hint }}</div>
  @endif
 </div>

 @if($trend)
  <div class="text-xs px-2 py-1 rounded-full border {{ str_starts_with($trend,'-') ? 'text-[#C49A72] border-[#E8DFD0]' : 'text-[#6B8A6B] border-[#D4C4B0]' }}">
  {{ $trend }}
  </div>
 @endif
 </div>
</x-card>
